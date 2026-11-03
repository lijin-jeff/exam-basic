/**
 * 「顶部科目 tab 当前选中科目」→ 题库 uid 解析
 *
 * 背景：租户端装修链接选择器（tenant/src/components/link/mini-exam.vue）只提供
 * path、不采集 query，所以配出去的直链不带题库 uid；而章节练习、答题设置、模拟考场
 * 等页面的接口都以 uid（题库编号）为必填，空值会被后端 QuestionValidate 的
 * uid.require 拦下，表现为「试题不能为空」这类误导提示。
 *
 * 口径与写入方保持一致：首页 tabChange / onShow 会把当前科目的 library_uid 落到
 * storage 键 knowledgeCurrentSubjectUid，错题本、题库编辑、题目搜索、每日一练、
 * 知识点等页面均读同一键。这里沿用同一键与同一取值顺序，不另造第二份状态源。
 */

/** 跨页共享状态键（与首页、知识点模块同名，勿改） */
const KEY_CURRENT_SUBJECT = 'knowledgeCurrentSubjectUid'
const KEY_CATEGORY = 'selectedCategoryUid'
const KEY_MY_LIB_LIST = 'myQuestionLibList' // 实际键为 myQuestionLibList + 科目uid
const KEY_TAB_INDEX = 'selectedTabIndex'    // 实际键为 selectedTabIndex + 科目uid

/** 科目项上的题库 uid：老数据可能只有 id/uid，取值顺序与首页 tabChange 一致 */
function pickLibUid(sub) {
  return (sub && (sub.library_uid || sub.uid || sub.id)) || ''
}

/**
 * 取当前选中科目对应的题库 uid
 * 1) 优先读全局键（首页切 tab、恢复 tab 时写入，最权威）
 * 2) 老数据没写全局键时，按「当前科目 + tab 索引」回退到科目列表项
 * 均取不到返回 ''，由调用方决定提示或降级
 * @returns {String} 题库 uid
 */
export function getCurrentSubjectLibraryUid() {
  try {
    const cur = uni.getStorageSync(KEY_CURRENT_SUBJECT) || ''
    if (cur) return cur
    const catUid = uni.getStorageSync(KEY_CATEGORY) || ''
    const list = uni.getStorageSync(KEY_MY_LIB_LIST + catUid) || []
    if (!Array.isArray(list) || !list.length) return ''
    let idx = parseInt(uni.getStorageSync(KEY_TAB_INDEX + catUid))
    if (isNaN(idx) || idx < 0 || idx >= list.length) idx = 0
    return pickLibUid(list[idx])
  } catch (e) {
    console.warn('[currentSubject] 解析当前科目题库失败:', e)
    return ''
  }
}

/**
 * 解析页面入参里的题库 uid：链上参数优先，缺失时回退当前科目 tab
 * 别名说明：后端题库菜单生成的链接用 uid，装修/分享链路可能用 library_uid、paper_uid
 * @param {Object} [option] onLoad 收到的参数对象
 * @returns {String} 题库 uid，取不到为 ''
 */
export function resolveLibraryUid(option) {
  const o = option || {}
  return o.uid || o.library_uid || o.paper_uid || getCurrentSubjectLibraryUid() || ''
}

export default {
  getCurrentSubjectLibraryUid,
  resolveLibraryUid,
}
