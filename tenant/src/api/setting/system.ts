import request from '@/utils/request'

// 清除系统缓存
export function systemCacheClear() {
    return request.post({ url: '/setting.system.cache/clear' })
}
