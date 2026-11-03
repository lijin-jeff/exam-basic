import { defineStore } from 'pinia'
import type { RouteRecordRaw } from 'vue-router'

import { getUserInfo, login, logout } from '@/api/user'
import { TOKEN_KEY } from '@/enums/cacheEnums'
import { PageEnum } from '@/enums/pageEnum'
import router, { filterAsyncRoutes } from '@/router'
import { clearAuthInfo, getToken } from '@/utils/auth'
import cache from '@/utils/cache'

export interface UserState {
    token: string
    userInfo: Record<string, any>
    routes: RouteRecordRaw[]
    perms: string[]
}

const useUserStore = defineStore({
    id: 'user',
    state: (): UserState => ({
        token: getToken() || '',
        // 用户信息
        userInfo: {},
        // 路由
        routes: [],
        // 权限
        perms: []
    }),
    getters: {},
    actions: {
        resetState() {
            this.token = ''
            this.userInfo = {}
            this.perms = []
        },
        login(playload: any) {
            const { account, password } = playload
            return login({
                account: account.trim(),
                password
            }).then((data: any) => {
                this.token = data.token
                cache.set(TOKEN_KEY, data.token)
                return data
            })
        },
        logout() {
            return logout()
                .then(async (data: any) => {
                    clearAuthInfo()
                    this.resetState()
                    await router.push(PageEnum.LOGIN)
                    return data
                })
                .catch(async (error) => {
                    clearAuthInfo()
                    this.resetState()
                    await router.push(PageEnum.LOGIN)
                    return Promise.reject(error)
                })
        },
        getUserInfo() {
            return getUserInfo().then((data: any) => {
                this.userInfo = data.user
                this.perms = data.permissions
                this.routes = filterAsyncRoutes(data.menu)
                return data
            })
        }
    }
})

export default useUserStore
