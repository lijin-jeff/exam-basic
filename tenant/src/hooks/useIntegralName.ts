/**
 * 租户端积分自定义名称 composable
 * 后端 tenantapi ConfigLogic::getConfig() 每次返回 integral_text_custom，
 * 由前端 app store 在登录/刷新配置时注入 app.config.integral_text_custom。
 * 所有需要动态显示"积分"的 UI 组件统一通过本 hook 获取。
 */
import { computed } from 'vue'

import useAppStore from '@/stores/modules/app'

const DEFAULT = '积分'

export function useIntegralName() {
  const appStore = useAppStore()
  const integralName = computed<string>(() => {
    const v = appStore.config?.integral_text_custom
    return (v && typeof v === 'string' && v.trim()) ? v.trim() : DEFAULT
  })
  return { integralName }
}

export default useIntegralName
