import Request from '@/tuniao-ui/libs/luch-request'
import { getToken, buildCurrentPageUrl, setLoginRedirectTarget } from './userStore'
import appConfig from './appConfig'
import { getPlatformDeviceInfo } from './platformInfo'

let _isRedirectingToLogin = false

const http = new Request({
	baseURL: appConfig.baseUrl,
	timeout: 300000,
})

http.interceptors.request.use((config) => {
	// 合并而非整体覆盖，保留调用方单请求自定义头
	const header = { ...(config.header || {}) }
	// 未登录不下发 Authorization，避免服务端收到 "Bearer null"
	const token = getToken()
	if (token) {
		header.Authorization = 'Bearer ' + token
	}
	header.PlatformInfo = encodeURI(JSON.stringify(getPlatformDeviceInfo() || {}))
	header['User-Code'] = appConfig.userCode
	header.tenantId = appConfig.tenantId
	config.header = header
	return config
})
// 请求层错误的统一文案：优先后端 msg，其次状态码兜底
function resolveErrorMessage(response) {
	const data = response && response.data
	const msg = (data && (data.msg || data.message)) || ''
	if (msg) return msg
	const statusText = {
		400: '请求参数错误',
		403: '无访问权限',
		404: '接口不存在',
		422: '数据校验失败',
		500: '服务器错误'
	}
	if (response && statusText[response.statusCode]) return statusText[response.statusCode]
	if (response && response.errMsg === 'request:fail timeout') return '网络请求超时'
	return '网络异常，请检查网络后重试'
}

// 同一时刻只展示一个错误弹窗，避免并发请求连续弹窗
let errorModalVisible = false

/**
 * 统一错误提示：失败原因 + 重试
 * 返回的 Promise 会挂起，直到用户选择重试（重试成功则原调用链继续拿到数据）或取消（走 reject）
 */
function presentRequestError(response) {
	return new Promise((resolve, reject) => {
		const config = (response && response.config) || {}
		// 仅 GET 提供重试，避免 POST 超时重发改造成重复下单/重复提交
		const canRetry = !!config.url && String(config.method || 'GET').toUpperCase() === 'GET'
		if (errorModalVisible) {
			reject(response)
			return
		}
		errorModalVisible = true
		uni.showModal({
			title: '请求失败',
			content: resolveErrorMessage(response),
			showCancel: canRetry,
			confirmText: canRetry ? '重试' : '知道了',
			cancelText: '取消',
			success(modalRes) {
				errorModalVisible = false
				if (canRetry && modalRes.confirm) {
					resolve(http.request(config))
					return
				}
				reject(response)
			},
			fail() {
				errorModalVisible = false
				reject(response)
			}
		})
	})
}

http.interceptors.response.use((response) => {
	return response.data
}, (response) => {
	const statusCode = response && response.statusCode
	const msg = (response && response.data && response.data.msg) || ''
	if (statusCode === 302) {
		const url = response.data && response.data.data && response.data.data.url
		if (url) {
			uni.navigateTo({
				url,
				success() {
					uni.showToast({
						title: msg || '正在跳转',
						icon: 'none',
						duration: 5000,
						mask: true
					})
				}
			})
		}
		return Promise.reject(response)
	} else if (statusCode === 401) {
		// 静默请求（如冷启动刷新用户信息）标记 custom.noAuthRedirect：只清掉已过期的
		// 本地登录态，不跳登录页，避免用户一进首页就被甩到登录页
		if (response.config && response.config.custom && response.config.custom.noAuthRedirect) {
			uni.removeStorageSync('login')
		} else {
			// 内存标记 + 页面栈双重保护，避免并发 401 多次跳转
			if (!_isRedirectingToLogin) {
				const pages = getCurrentPages();
				const loginPageIndex = pages.findIndex(page => page.route === 'subpages/user/login');
				// 登录页已在栈中时不再重复跳转
				if (loginPageIndex === -1) {
					_isRedirectingToLogin = true
					// 记录来源页，登录成功后定向回跳（栈满走 redirectTo 时原页面会被销毁，必须靠它回目标页）
					const redirectTarget = buildCurrentPageUrl()
					if (redirectTarget) setLoginRedirectTarget(redirectTarget)
					const navOptions = {
						url: '/subpages/user/login',
						complete: () => {
							// 不立即重置，延迟 3 秒以覆盖所有并发 401 请求窗口
							// 登录页 onShow 时会主动 resetLoginRedirectFlag() 提前解锁
							setTimeout(() => { _isRedirectingToLogin = false }, 3000)
						}
					}
					// navigateTo 保留发起页实例，登录后能回到原页面而不是被销毁页的上一层；
					// 微信页面栈上限 10 层，到顶时才退回 redirectTo 兜底
					if (pages.length >= 10) {
						uni.redirectTo(navOptions)
					} else {
						uni.navigateTo(navOptions)
					}
				}
			}
		}
		return Promise.reject(response)
	}
	// 标记为请求层错误：页面 catch 里用 $func.isRequestError 判断，避免二次 toast
	if (response && typeof response === 'object') {
		response.__requestError = true
	}
	// 静默请求（首屏并发接口等）由页面自行渲染内联错误态 + 重试，不弹模态打断用户
	if (response && response.config && response.config.custom && response.config.custom.silentError) {
		return Promise.reject(response)
	}
	return presentRequestError(response)
})

// 登录页 onShow 主动调用，提前解锁内存标记
export function resetLoginRedirectFlag() {
	_isRedirectingToLogin = false
}

export default http
