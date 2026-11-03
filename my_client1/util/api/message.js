import request from "@/util/request"

export default {
	/**
	 * 统一订阅消息函数
	 * @param {Object} params - 请求参数
	 * @param {string} params.type - 订阅类型：'countdown'（倒计时）, 'version_update'（版本更新）
	 * @param {number} params.related_id - 关联ID，如倒计时ID
	 * @param {number} [params.subscribe_status] - 订阅状态：1-订阅 0-取消订阅
	 * @param {Object} [params.subscribe_results] - 订阅结果，包含模板ID和订阅状态
	 * @param {Object} [params.template_data] - 模板数据
	 * @returns {Promise} 订阅结果Promise
	 */
	apiSubscribe(params) {
		if (!params || typeof params !== 'object' || !params.type) {
			return Promise.reject({ code: 0, msg: '参数错误：缺少必要的订阅类型' });
		}
		return request.post("api/subscribe", params).catch(error => {
			console.error('apiSubscribe 异常:', error);
			throw { code: 0, msg: '订阅请求失败', error };
		});
	},
	
	/**
	 * 获取订阅状态
	 * @param {Object} params - 请求参数
	 * @param {string} params.type - 订阅类型：'countdown'（倒计时）, 'version_update'（版本更新）
	 * @param {number} params.related_id - 关联ID，如倒计时ID
	 * @returns {Promise} 订阅状态Promise
	 */
	apiGetSubscribeStatus(params) {
		if (!params || typeof params !== 'object' || !params.type || !params.related_id) {
			return Promise.reject({ code: 0, msg: '参数错误：缺少必要的订阅类型或关联ID' });
		}
		return request.get("api/subscribe/status", params).catch(error => {
			console.error('apiGetSubscribeStatus 异常:', error);
			throw { code: 0, msg: '获取订阅状态失败', error };
		});
	},
	
	/**
	 * 记录订阅授权状态
	 * @param {Object} params - 请求参数
	 * @param {string} params.template_id - 模板ID
	 * @param {number} params.subscribe_time - 订阅时间戳
	 * @param {string} params.type - 订阅类型：'countdown'（倒计时）, 'version_update'（版本更新）, 'exam'（考试）
	 * @param {number} params.related_id - 关联ID
	 * @returns {Promise} 记录结果Promise
	 */
	apiRecordSubscribe(params) {
		if (!params || typeof params !== 'object' || !params.template_id || !params.subscribe_time || !params.type || !params.related_id) {
			console.error('apiRecordSubscribe 参数校验失败:', params);
			return Promise.resolve({ code: 0, msg: '参数错误，已跳过' });
		}
		delete params.openid;
		return request.post("api/userSubscribe/recordSubscribe", params).catch(error => {
			console.error('apiRecordSubscribe 异常:', error);
			return { code: 0, msg: '记录订阅授权状态失败', error };
		});
	},
	
	/**
	 * 模板消息订阅函数
	 * @param {Object} params - 请求参数
	 * @param {string} params.code - 模板代码
	 * @param {string} [params.type] - 订阅类型：'wechat_mini'（微信小程序）
	 * @param {string} [params.openid] - 用户openid，某些场景下需要
	 * @returns {Promise} 订阅结果Promise
	 */
	apiTemplateSubscribe(params) {
		if (!params || typeof params !== 'object' || !params.code) {
			return Promise.reject({ code: 0, msg: '参数错误：缺少必要的模板代码' });
		}
		const requestParams = { code: params.code, ...params };
		return request.post("api/index/templateSubscribe", requestParams).catch(error => {
			console.error('apiTemplateSubscribe 异常:', error);
			throw { code: 0, msg: '订阅请求失败', error };
		});
	},

	/**
	 * 获取消息列表
	 * @param {Object} params - 请求参数
	 * @param {number} [params.type] - 消息类型: 1-评论回复 2-评论点赞 3-评论赞赏 4-系统通知
	 * @param {number} [params.page_no=1] - 页码
	 * @param {number} [params.page_size=20] - 每页数量
	 * @returns {Promise}
	 */
	apiMessageList(params = {}) {
		return  request.get('api/message/lists', {  params: params }).catch(error => {
			console.error('获取消息列表失败:', error)
			return { code: 0, msg: '获取消息列表失败', data: null }
		})
	
	},

	/**
	 * 获取未读消息数量
	 * @returns {Promise}
	 */
	apiMessageUnreadCount() {
		return request.get('api/message/unreadCount')
	},

	/**
	 * 标记消息为已读
	 * @param {Object} params - 请求参数
	 * @param {Array|null} params.message_ids - 消息ID数组，null表示全部已读
	 * @returns {Promise}
	 */
	apiMessageMarkRead(params = {}) {
		return request.post('api/message/markRead', params)
	},

	/**
	 * 删除消息
	 * @param {Object} params - 请求参数
	 * @param {Array} params.message_ids - 消息ID数组
	 * @returns {Promise}
	 */
	apiMessageDelete(params) {
		return request.post('api/message/delete', params)
	},

	/**
	 * 评论赞赏
	 * @param {Object} params - 请求参数
	 * @param {number} params.comment_id - 评论ID
	 * @param {number} params.integral - 赞赏积分数量
	 * @param {string} [params.remark] - 赞赏留言
	 * @returns {Promise}
	 */
	apiCommentReward(params) {
		return request.post('api/message/rewardComment', params)
	}
}