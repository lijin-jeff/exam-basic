import request from "@/util/request"

export default {
	apiBannerList(params) { // 获取banner图
		return request.get('index/index/banner', {
			params: params
		})
	},
	apiMenuList(params) { // 获取菜单图
		return request.get('index/index/menuList', {
			params: params
		})
	},
	apiPolicyContent(params) { // 获取政策协议
		return request.get("api/index/policy", {
			params: params
		})
	},
	apiUploadImage(fileUrl) { // 图片上传
		return request.upload('api/upload/image', {
			fileType: "image",
			name: "file",
			filePath: fileUrl,
		})
	},
	apiImageConfig(params, custom) { // 图片配置列表
		return request.get('api/index/imageConfig', {
			params: params,
			custom
		})
	},
	apiDecorate(params, custom) { // 页面装修数据（type=1首页 / 2个人中心，免登录）
		return request.get('api/index/decorate', {
			params: params,
			custom
		})
	},
	apiDataSearch(params) { // 数据全局搜索
		return request.get('api/index/dataQuery', {
			params: params
		})
	},
	

}