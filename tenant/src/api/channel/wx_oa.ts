import request from '@/utils/request'

// 微信公众号配置保存
export function setOaConfig(params: any) {
    return request.post({ url: '/channel.official_account_setting/setConfig', params })
}

// 微信公众号配置详情
export function getOaConfig() {
    return request.get({ url: '/channel.official_account_setting/getConfig' })
}


