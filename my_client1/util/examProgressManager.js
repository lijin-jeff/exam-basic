/**
 * 答题进度管理工具
 * 统一管理所有题型的答题进度保存和恢复
 *
 * 进度作用域（scope）：userId + questionsType + libraryUid/paperUid + chapterUid
 * 题库维度必须参与缓存 key，否则 A 题库的进度会被恢复到 B 题库。
 */

import { getUserInfoSync } from './userStore.js'

// 防抖计时器（避免频繁保存）
let autoSaveTimer = null;
// 最近一次待落盘的进度数据（供 flushExamProgress 同步写入）
let pendingProgressData = null;
// 等待中的 autoSave 回调：flush 取消防抖时必须兑现，否则调用方的 await 永久挂住
let pendingResolvers = [];
const AUTO_SAVE_DELAY = 500; // 500ms防抖延迟
const CACHE_EXPIRY_TIME = 30 * 24 * 60 * 60 * 1000; // 30天过期时间（毫秒）
const MAX_CACHE_SIZE = 5 * 1024 * 1024; // 5MB 最大缓存大小限制
const CACHE_KEY_PREFIX = 'exam_progress_';
// 不参与进度持久化的题型（沿用旧版口径，改动需同步恢复入口）：6=收藏练习、4
const NON_PERSIST_TYPES = [4, 6];

/**
 * 从用户信息对象取进度用的用户标识
 * 各端历史字段命名不一致（id / uid / user_id），必须统一口径：
 * 同一个作用域在两处取到不同标识会写成两个 key，恢复时永远读不到。
 * @param {Object} userInfo - 用户信息对象
 * @returns {string} - 用户标识；取不到时返回空串
 */
export function pickUserId(userInfo) {
	if (!userInfo || typeof userInfo !== 'object') return '';
	return String(userInfo.id || userInfo.uid || userInfo.user_id || '');
}

/**
 * 同步取当前进度用户标识
 * @returns {string} - 用户标识；未取到时返回空串
 */
export function getProgressUserId() {
	return pickUserId(getUserInfoSync());
}

/**
 * 归一化进度作用域
 * @param {Object} scope - { userId, questionsType, libraryUid, paperUid, chapterUid }
 * @returns {Object} - 字段齐全且类型统一的作用域对象
 */
function normalizeScope(scope = {}) {
	return {
		userId: String(scope.userId || ''),
		questionsType: Number(scope.questionsType) || 0,
		libraryUid: String(scope.libraryUid || ''),
		paperUid: String(scope.paperUid || ''),
		chapterUid: String(scope.chapterUid || '')
	};
}

/**
 * 生成缓存键名
 * @param {Object} scope - 进度作用域
 * @returns {string} - 缓存键名；作用域不完整时返回空串（拒绝读写）
 */
function generateCacheKey(scope) {
	const s = normalizeScope(scope);
	// 用户维度缺失时所有匿名会话会共用一个 key，宁可丢进度也不跨账号串进度
	if (!s.userId) return '';
	// 没有题库维度就无法保证进度归属于正确的库，宁可丢进度也不串库
	if (!s.libraryUid && !s.paperUid) return '';

	const dims = [s.userId, s.questionsType];
	if (s.libraryUid) dims.push(`L${s.libraryUid}`);
	if (s.paperUid) dims.push(`P${s.paperUid}`);
	if (s.chapterUid) dims.push(`C${s.chapterUid}`);
	return CACHE_KEY_PREFIX + dims.join('_');
}

/**
 * 校验缓存记录的作用域与请求作用域完全一致
 * @param {Object} progress - 缓存中的进度记录
 * @param {Object} scope - 请求作用域
 * @returns {boolean} - 是否匹配
 */
function isScopeMatch(progress, scope) {
	if (!progress) return false;
	const a = normalizeScope(progress);
	const b = normalizeScope(scope);
	return a.userId === b.userId &&
		a.questionsType === b.questionsType &&
		a.libraryUid === b.libraryUid &&
		a.paperUid === b.paperUid &&
		a.chapterUid === b.chapterUid;
}

/**
 * 检查缓存大小是否超出限制
 * @param {Object} data - 要存储的数据
 * @returns {boolean} - 是否超出限制
 */
function isCacheSizeExceeded(data) {
	try {
		const dataString = JSON.stringify(data);
		// 在小程序环境中，使用字符串长度估算大小
		// 每个字符大约 2 字节（UTF-16）
		const dataSize = dataString.length * 2;
		return dataSize > MAX_CACHE_SIZE;
	} catch (error) {
		console.error('[答题进度] 检查缓存大小失败:', error);
		return false; // 出错时默认返回未超出限制，确保功能正常
	}
}

/**
 * 从进度数据构建落盘记录
 * @param {Object} progressData - 进度数据
 * @returns {Object|null} - 落盘记录；作用域不完整时返回 null
 */
function buildProgressRecord(progressData) {
	const scope = normalizeScope(progressData);
	const cacheKey = generateCacheKey(scope);
	if (!cacheKey) return null;

	const now = Date.now();
	const elapsedSeconds = Number(
		progressData.elapsedSeconds !== undefined ? progressData.elapsedSeconds : progressData.totalTime
	) || 0;

	return Object.assign({}, scope, {
		questionList: progressData.questionList || [],
		currentQuestionIndex: Number(progressData.currentQuestionIndex) || 0,
		// elapsedSeconds 供增量比对，totalTime 是答题页恢复倒计时读取的字段名
		elapsedSeconds,
		totalTime: elapsedSeconds,
		examDeadlineTs: Number(progressData.examDeadlineTs) || 0,
		examSettings: progressData.examSettings || {},
		savedAt: now,
		expiresAt: now + CACHE_EXPIRY_TIME,
		cacheKey
	});
}

/**
 * 保存答题进度
 * @param {Object} progressData - 进度数据（含作用域字段与 elapsedSeconds/deadlineTs）
 * @param {boolean} isSync - 是否同步保存（默认异步）
 * @returns {Promise<boolean>|boolean} - 是否保存成功
 */
export function saveExamProgress(progressData, isSync = false) {
	try {
		const questionsType = Number(progressData && progressData.questionsType) || 0;

		// 收藏类练习(4/6)不保存进度
		if (NON_PERSIST_TYPES.indexOf(questionsType) !== -1) {
			return isSync ? false : Promise.resolve(false);
		}

		// 验证必要参数
		if (!questionsType || !progressData.questionList || progressData.questionList.length === 0) {
			return isSync ? false : Promise.resolve(false);
		}

		const progress = buildProgressRecord(progressData);
		if (!progress) {
			console.warn('[答题进度] 作用域不完整（缺用户或题库/试卷维度），已跳过保存');
			return isSync ? false : Promise.resolve(false);
		}

		const { cacheKey } = progress;

		// 单条记录超限：淘汰其他进度并不能让这条记录变小，只会白删别的题库进度，直接拒存
		if (isCacheSizeExceeded(progress)) {
			console.error('[答题进度] 单条进度超出大小限制，保存失败');
			return isSync ? false : Promise.resolve(false);
		}

		const storageProgress = Object.assign({}, progress);
		delete storageProgress.cacheKey;

		if (isSync) {
			uni.setStorageSync(cacheKey, storageProgress);
			updateProgressIndex(progress.questionsType, progress.userId, cacheKey);
			return true;
		}

		// 异步保存到本地存储
		return new Promise((resolve) => {
			uni.setStorage({
				key: cacheKey,
				data: storageProgress,
				success: () => {
					updateProgressIndex(progress.questionsType, progress.userId, cacheKey);
					resolve(true);
				},
				fail: (err) => {
					console.error('[答题进度] 异步保存失败:', err);
					resolve(false);
				}
			});
		});
	} catch (error) {
		console.error('[答题进度] 保存过程出错:', error);
		return isSync ? false : Promise.resolve(false);
	}
}

/**
 * 获取答题进度
 * @param {Object} scope - 进度作用域
 * @returns {Object|null} - 进度数据或null
 */
export function getExamProgress(scope) {
	try {
		const s = normalizeScope(scope);

		// 收藏类练习(4/6)不读取进度
		if (NON_PERSIST_TYPES.indexOf(s.questionsType) !== -1) {
			return null;
		}

		const cacheKey = generateCacheKey(s);
		if (!cacheKey) return null;

		const cacheData = uni.getStorageSync(cacheKey);

		// 关键：miss 时不回落旧格式 key，否则又会把别的题库进度捞回来
		if (!cacheData) {
			return null;
		}

		const progress = typeof cacheData === 'string' ? JSON.parse(cacheData) : cacheData;

		// 作用域不一致说明 key 碰撞或脏数据，直接作废
		if (!isScopeMatch(progress, s)) {
			console.warn('[答题进度] 缓存作用域不匹配，已清除');
			uni.removeStorageSync(cacheKey);
			removeProgressIndex(s.questionsType, s.userId, cacheKey);
			return null;
		}

		const now = Date.now();

		// 检查是否过期
		if (progress.expiresAt && progress.expiresAt < now) {
			console.warn('[答题进度] 缓存数据已过期，已清除');
			uni.removeStorageSync(cacheKey);
			removeProgressIndex(s.questionsType, s.userId, cacheKey);
			return null;
		}

		// 兼容两种数据结构：questions(旧) 和 questionList(新)
		const questionList = progress.questions || progress.questionList || [];

		// 验证数据完整性
		if (questionList.length === 0) {
			console.warn('[答题进度] 缓存数据不完整，已清除');
			uni.removeStorageSync(cacheKey);
			removeProgressIndex(s.questionsType, s.userId, cacheKey);
			return null;
		}

		return progress;
	} catch (error) {
		console.error('[答题进度] 读取失败:', error);
		return null;
	}
}

/**
 * 检查是否有答题进度
 * @param {Object} scope - 进度作用域
 * @returns {boolean} - 是否有进度
 */
export function hasExamProgress(scope) {
	try {
		const s = normalizeScope(scope);

		// 收藏类练习(4/6)恒为无进度
		if (NON_PERSIST_TYPES.indexOf(s.questionsType) !== -1) {
			return false;
		}

		const progress = getExamProgress(s);
		if (!progress) return false;
		const questionList = progress.questions || progress.questionList || [];
		return questionList.length > 0;
	} catch (error) {
		console.error('[答题进度] 检查失败:', error);
		return false;
	}
}

/**
 * 清除答题进度
 * @param {Object} scope - 进度作用域
 * @returns {boolean} - 是否清除成功
 */
export function clearExamProgress(scope) {
	try {
		const s = normalizeScope(scope);
		const cacheKey = generateCacheKey(s);
		if (cacheKey) {
			uni.removeStorageSync(cacheKey);
			removeProgressIndex(s.questionsType, s.userId, cacheKey);
		}
		return true;
	} catch (error) {
		console.error('[答题进度] 清除失败:', error);
		return false;
	}
}

/**
 * 获取所有章节的进度状态（用于章节练习列表）
 * @param {Object} options - { userId, questionsType, libraryUid, chapterList }
 * @returns {Object} - 章节UID到进度状态的映射
 */
export function getChapterProgressMap(options = {}) {
	try {
		const { chapterList = [] } = options;
		const progressMap = {};

		chapterList.forEach(chapter => {
			const chapterUid = chapter.uid || chapter.id;
			if (chapterUid) {
				progressMap[chapterUid] = hasExamProgress(Object.assign({}, options, { chapterUid }));
			}
		});

		return progressMap;
	} catch (error) {
		console.error('[答题进度] 获取章节进度映射失败:', error);
		return {};
	}
}

/**
 * 一次性取「有进度的章节 uid 集合」（用于章节列表，避免逐章节同步读存储）
 * 依赖保存进度时维护的索引 exam_progress_index_{userId}，全程只读一次 storage。
 * @param {Object} options - { userId, questionsType, libraryUid }
 * @returns {Set<string>|null} - 索引不可用时返回 null，由调用方回退逐个校验
 */
export function getChapterProgressUidSet(options = {}) {
	try {
		const userId = String(options.userId || '');
		const questionsType = Number(options.questionsType) || 0;
		const libraryUid = String(options.libraryUid || '');
		if (!userId || !libraryUid) return null;

		const index = uni.getStorageSync(`exam_progress_index_${userId}`);
		if (!index || typeof index !== 'object') return null;
		const keys = index[`type_${questionsType}`];
		if (!Array.isArray(keys)) return null;

		const set = new Set();
		keys.forEach(key => {
			if (typeof key !== 'string') return;
			const m = /_L([^_]+?)(?:_P([^_]+?))?_C([^_]+)$/.exec(key);
			if (!m || String(m[1]) !== libraryUid) return;
			set.add(m[3]);
		});
		return set;
	} catch (error) {
		console.warn('[答题进度] 读取进度索引失败:', error);
		return null;
	}
}

/**
 * 更新进度索引（用于快速查找所有进度）
 * @param {number} questionsType - 题型类型
 * @param {string} userId - 用户ID
 * @param {string} cacheKey - 缓存键
 */
function updateProgressIndex(questionsType, userId, cacheKey) {
	try {
		const indexKey = `exam_progress_index_${userId}`;
		let index = uni.getStorageSync(indexKey) || {};

		const typeKey = `type_${questionsType}`;
		if (!index[typeKey]) {
			index[typeKey] = [];
		}

		// 避免重复
		if (index[typeKey].indexOf(cacheKey) === -1) {
			index[typeKey].push(cacheKey);
		}

		uni.setStorageSync(indexKey, index);
	} catch (error) {
		console.warn('[答题进度] 更新索引失败:', error);
	}
}

/**
 * 移除进度索引
 * @param {number} questionsType - 题型类型
 * @param {string} userId - 用户ID
 * @param {string} cacheKey - 缓存键
 */
function removeProgressIndex(questionsType, userId, cacheKey) {
	try {
		const indexKey = `exam_progress_index_${userId}`;
		let index = uni.getStorageSync(indexKey) || {};

		const typeKey = `type_${questionsType}`;
		if (index[typeKey]) {
			index[typeKey] = index[typeKey].filter(key => key !== cacheKey);
		}

		uni.setStorageSync(indexKey, index);
	} catch (error) {
		console.warn('[答题进度] 移除索引失败:', error);
	}
}

/**
 * 计算题目数据的哈希值，用于检测变化
 * @param {Object} question - 题目数据
 * @returns {string} - 哈希值
 */
function getQuestionHash(question) {
	try {
		// 只计算与用户答案相关的字段
		const relevantFields = {
			uid: question.uid,
			user_answer: question.user_answer,
			is_submitted: question.is_submitted,
			option: question.option?.map(opt => ({
				uid: opt.uid,
				is_selected: opt.is_selected,
				selectedAnswer: opt.selectedAnswer,
				selectedAnswers: opt.selectedAnswers,
				user_answer: opt.user_answer
			}))
		};
		return JSON.stringify(relevantFields);
	} catch (error) {
		console.error('[答题进度] 计算题目哈希失败:', error);
		return '';
	}
}

/**
 * 增量更新答题进度
 * @param {Object} progressData - 进度数据
 * @returns {Promise<boolean>} - 是否保存成功
 */
export async function incrementalSaveExamProgress(progressData) {
	try {
		const questionsType = Number(progressData && progressData.questionsType) || 0;

		// 收藏类练习(4/6)不保存进度
		if (NON_PERSIST_TYPES.indexOf(questionsType) !== -1) {
			return false;
		}

		// 验证必要参数
		if (!questionsType || !progressData.questionList || progressData.questionList.length === 0) {
			return false;
		}

		const cacheKey = generateCacheKey(progressData);
		if (!cacheKey) {
			console.warn('[答题进度] 作用域不完整（缺用户或题库/试卷维度），已跳过增量保存');
			return false;
		}

		const questionList = progressData.questionList;

		// 获取当前缓存的数据
		const currentCache = uni.getStorageSync(cacheKey);
		const currentData = currentCache ? (typeof currentCache === 'string' ? JSON.parse(currentCache) : currentCache) : null;

		// 计算变化的题目
		let changedQuestions = questionList;
		if (currentData && currentData.questionList) {
			changedQuestions = questionList.filter((question, index) => {
				const currentQuestion = currentData.questionList[index];
				if (!currentQuestion) return true;
				return getQuestionHash(question) !== getQuestionHash(currentQuestion);
			});

			// 题目内容没变化时，索引或计时可能已经变了，仍需要落盘
			if (changedQuestions.length === 0) {
				const sameCursor = Number(currentData.currentQuestionIndex) === Number(progressData.currentQuestionIndex || 0);
				const sameElapsed = Number(currentData.elapsedSeconds) === Number(
					progressData.elapsedSeconds !== undefined ? progressData.elapsedSeconds : progressData.totalTime
				);
				if (sameCursor && sameElapsed) {
					return true;
				}
			}
		}

		// 保存数据
		return await saveExamProgress(progressData, false);
	} catch (error) {
		console.error('[答题进度] 增量保存失败:', error);
		return false;
	}
}

/**
 * 自动保存答题进度（带防抖和性能优化）
 * 用于答题过程中自动保存，避免频繁写入；页面隐藏/卸载时由 flushExamProgress 强制落盘
 * @param {Object} progressData - 进度数据（推荐传入引用，克隆将在防抖结束后进行）
 * @returns {Promise<boolean>} - 是否保存成功
 */
export function autoSaveExamProgress(progressData) {
	// 始终记住最新一份，保证 flush 时不会丢当前题
	pendingProgressData = progressData;

	return new Promise((resolve) => {
		pendingResolvers.push(resolve);

		// 清除之前的计时器
		if (autoSaveTimer) {
			clearTimeout(autoSaveTimer);
		}

		// 设置新的计时器（防抖）
		autoSaveTimer = setTimeout(async () => {
			const resolvers = pendingResolvers;
			pendingResolvers = [];
			autoSaveTimer = null;
			try {
				const data = pendingProgressData;
				pendingProgressData = null;
				// 性能优化：使用增量更新
				const result = data ? await incrementalSaveExamProgress(data) : false;
				resolvers.forEach(item => item(result));
			} catch (error) {
				console.error('[答题进度] 自动保存失败:', error);
				resolvers.forEach(item => item(false));
			}
		}, AUTO_SAVE_DELAY);
	});
}

/**
 * 丢弃待写入的防抖进度（不落盘）
 * 用于交卷成功后：清掉缓存的同时必须丢弃在途的自动保存，否则防抖到点会把已交卷的进度写回来
 * 传入 scope 时只丢弃该作用域的在途数据：pending 是模块级单槽，多页共存时误删别的题库会丢掉那里的进度
 * @param {Object} [scope] - 进度作用域
 * @returns {boolean} - 是否丢弃了在途数据
 */
export function cancelPendingExamProgress(scope = null) {
	if (scope && pendingProgressData) {
		const pendingKey = generateCacheKey(normalizeScope(pendingProgressData));
		const targetKey = generateCacheKey(normalizeScope(scope));
		if (pendingKey && targetKey && pendingKey !== targetKey) {
			return false;
		}
	}

	if (autoSaveTimer) {
		clearTimeout(autoSaveTimer);
		autoSaveTimer = null;
	}

	const hadPending = !!pendingProgressData;
	const resolvers = pendingResolvers;
	pendingProgressData = null;
	pendingResolvers = [];
	resolvers.forEach(item => item(false));
	return hadPending;
}

/**
 * 立即落盘待保存的进度（同步写入，取消防抖）
 * 用于 onHide/onUnload/beforeDestroy，避免杀进程丢当前题
 * @returns {boolean} - 是否写入成功；无待保存数据时返回 false
 */
export function flushExamProgress() {
	if (autoSaveTimer) {
		clearTimeout(autoSaveTimer);
		autoSaveTimer = null;
	}

	const data = pendingProgressData;
	const resolvers = pendingResolvers;
	pendingProgressData = null;
	pendingResolvers = [];

	if (!data) {
		resolvers.forEach(item => item(false));
		return false;
	}

	let result = false;
	try {
		result = saveExamProgress(data, true) === true;
	} catch (error) {
		console.error('[答题进度] 强制保存失败:', error);
	}
	resolvers.forEach(item => item(result));
	return result;
}

/**
 * 清除所有答题进度（谨慎使用）
 * @param {string} userId - 用户ID
 * @returns {boolean} - 是否清除成功
 */
export function clearAllExamProgress(userId = '') {
	try {
		const indexKey = `exam_progress_index_${userId}`;
		const index = uni.getStorageSync(indexKey) || {};

		// 删除所有进度缓存
		Object.keys(index).forEach(typeKey => {
			const cacheKeys = index[typeKey];
			if (Array.isArray(cacheKeys)) {
				cacheKeys.forEach(cacheKey => {
					uni.removeStorageSync(cacheKey);
				});
			}
		});

		// 删除索引
		uni.removeStorageSync(indexKey);

		return true;
	} catch (error) {
		console.error('[答题进度] 清除所有进度失败:', error);
		return false;
	}
}

/**
 * 清理旧版（无题库维度）进度缓存
 * 旧 key 形如 exam_progress_{userId}_{questionsType}[_chapter_{chapterUid}]，
 * 新 key 必带 L{libraryUid} 或 P{paperUid} 段，因此可安全按特征识别删除。
 * @returns {boolean} - 是否清理成功
 */
export function cleanupLegacyExamProgress() {
	try {
		const storageInfo = uni.getStorageInfoSync ? uni.getStorageInfoSync() : null;
		const keys = (storageInfo && storageInfo.keys) || [];
		let removed = 0;

		keys.forEach(key => {
			if (!key || key.indexOf(CACHE_KEY_PREFIX) !== 0) return;
			if (key.indexOf('exam_progress_index_') === 0) return;
			// 新格式带库/试卷段
			if (/_L[^_]+/.test(key) || /_P[^_]+/.test(key)) return;
			uni.removeStorageSync(key);
			removed += 1;
		});

		if (removed > 0) {
			console.info(`[答题进度] 已清理 ${removed} 条无题库维度的旧进度缓存`);
		}
		return true;
	} catch (error) {
		console.warn('[答题进度] 旧缓存清理失败:', error);
		return false;
	}
}

/**
 * 清理过期缓存
 * @param {string} userId - 用户ID
 * @returns {boolean} - 是否清理成功
 */
export function cleanExpiredCache(userId = '') {
	try {
		const indexKey = `exam_progress_index_${userId}`;
		const index = uni.getStorageSync(indexKey) || {};
		const now = Date.now();

		// 遍历所有缓存键，检查是否过期
		Object.keys(index).forEach(typeKey => {
			const cacheKeys = index[typeKey];
			if (!Array.isArray(cacheKeys)) return;
			const validKeys = [];
			cacheKeys.forEach(cacheKey => {
				try {
					const cacheData = uni.getStorageSync(cacheKey);
					if (cacheData) {
						const progress = typeof cacheData === 'string' ? JSON.parse(cacheData) : cacheData;
						// 检查是否过期
						if (progress.expiresAt && progress.expiresAt < now) {
							// 过期，清除缓存
							uni.removeStorageSync(cacheKey);
						} else {
							// 未过期，保留在索引中
							validKeys.push(cacheKey);
						}
					}
				} catch (error) {
					// 解析失败，清除缓存
					uni.removeStorageSync(cacheKey);
				}
			});
			// 更新索引，只保留未过期的键
			index[typeKey] = validKeys;
		});

		// 更新索引
		uni.setStorageSync(indexKey, index);

		return true;
	} catch (error) {
		console.error('[答题进度] 清理过期缓存失败:', error);
		return false;
	}
}

/**
 * 秒数转展示文案
 * @param {number} totalSeconds - 总秒数
 * @returns {string} - 1小时05分 / 05分30秒 / 30秒
 */
function formatDuration(totalSeconds) {
	const s = Math.max(0, Math.floor(Number(totalSeconds) || 0));
	const pad = n => (n < 10 ? '0' + n : String(n));
	const h = Math.floor(s / 3600);
	const m = Math.floor((s % 3600) / 60);
	const sec = s % 60;
	if (h > 0) return `${h}小时${pad(m)}分`;
	if (m > 0) return `${pad(m)}分${pad(sec)}秒`;
	return `${sec}秒`;
}

/**
 * 保存时间转展示文案
 * @param {number} ts - 毫秒时间戳
 * @returns {string} - 今天 14:32 / 昨天 14:32 / 10-23 14:32；无时间戳时返回空串
 */
export function formatProgressSavedAt(ts) {
	if (!ts) return '';
	const d = new Date(ts);
	const pad = n => (n < 10 ? '0' + n : String(n));
	const hm = `${pad(d.getHours())}:${pad(d.getMinutes())}`;
	const now = new Date();
	if (d.toDateString() === now.toDateString()) return `今天 ${hm}`;
	const yesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000);
	if (d.toDateString() === yesterday.toDateString()) return `昨天 ${hm}`;
	return `${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${hm}`;
}

/**
 * 考试时长配置转秒数
 * 与 commonQuestion.parseExamTimeToSeconds 同口径：数字按分钟，字符串按 : 解析
 * @param {number|string} examTime - 考试时长配置
 * @returns {number} - 秒数
 */
function parseExamTimeSeconds(examTime) {
	if (!examTime) return 0;
	if (typeof examTime === 'string') {
		const parts = examTime.split(':').map(Number);
		if (parts.length === 3) return parts[0] * 3600 + parts[1] * 60 + parts[2];
		if (parts.length === 2) return parts[0] * 60 + parts[1];
		return Number(examTime) || 0;
	}
	return Number(examTime) * 60;
}

/**
 * 生成“继续上次”的摘要文案：上次保存时间 + 剩余时长（限时练习才有）+ 已答题数
 * 剩余时长优先按 examDeadlineTs 推导，与进度恢复后倒计时的口径一致
 * @param {Object} progress - getExamProgress 返回的进度记录
 * @returns {string} - 展示文案；无进度时返回空串
 */
export function getProgressResumeText(progress) {
	if (!progress) return '';
	const questionList = progress.questionList || progress.questions || [];
	const total = questionList.length;
	const answered = questionList.filter(q => q && (q.user_answer || q.is_answered)).length;

	const parts = [];
	parts.push(progress.savedAt ? `上次保存 ${formatProgressSavedAt(progress.savedAt)}` : '上次保存时间未知');
	parts.push(`已答 ${answered}/${total} 题`);

	const deadline = Number(progress.examDeadlineTs) || 0;
	const elapsed = Number(
		progress.elapsedSeconds !== undefined ? progress.elapsedSeconds : progress.totalTime
	) || 0;
	const totalSeconds = parseExamTimeSeconds(progress.examSettings && progress.examSettings.exam_time);

	let remaining = -1;
	if (deadline > 0) {
		remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
	} else if (totalSeconds > 0) {
		remaining = Math.max(0, totalSeconds - elapsed);
	}
	if (remaining >= 0) {
		parts.push(remaining > 0 ? `剩余 ${formatDuration(remaining)}` : '已到时，继续将自动交卷');
	}
	return `${parts.join('，')}，是否继续？`;
}

export default {
	saveExamProgress,
	getExamProgress,
	hasExamProgress,
	clearExamProgress,
	getChapterProgressMap,
	getChapterProgressUidSet,
	clearAllExamProgress,
	autoSaveExamProgress,
	incrementalSaveExamProgress,
	flushExamProgress,
	cancelPendingExamProgress,
	cleanupLegacyExamProgress,
	cleanExpiredCache,
	getProgressResumeText,
	formatProgressSavedAt
}
