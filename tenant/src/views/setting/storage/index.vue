<template>
    <div class="storage">
        <el-card class="!border-none" shadow="never">
            <el-alert type="warning" title="温馨提示：" :closable="false" show-icon>
                <template #default>
                    <div>
                        1.使用对象存储，需要将public目录下的资源文件保留原来目录路径传输到对象存储空间。
                    </div>
                    <div>2.请勿随意切换存储方式，可能导致图片无法查看。</div>
                    <div>
                        3.需要在对象存储后台设置域名跨域，否则图片生成场景无法使用，例海报合成等。
                    </div>
                    <div>
                        4.需将对象存储的图片域名添加到微信小程序官方后台request合法域名和downloadFile合法域名。
                    </div>
                    <div>5.自行配置仅支持云存储（七牛云/阿里云/腾讯云），不支持本地存储。</div>
                </template>
            </el-alert>
        </el-card>
        <el-card class="!border-none mt-4" shadow="never">
            <el-form-item label="存储配置来源">
                <div>
                    <el-radio-group
                        v-model="useSystem"
                        :disabled="modeLoading"
                        @change="handleModeChange"
                    >
                        <el-radio :value="1">系统预设</el-radio>
                        <el-radio :value="0">自行配置</el-radio>
                    </el-radio-group>
                    <div class="form-tips">
                        系统预设：使用平台统一配置的存储位置，不可查看和编辑；自行配置：可配置本租户自己的存储位置。
                    </div>
                </div>
            </el-form-item>
            <el-alert
                v-if="useSystem === 1"
                class="mt-2"
                type="info"
                title="当前使用系统预设存储位置，不可查看和编辑"
                :closable="false"
                show-icon
            />
            <el-alert
                v-else-if="!state.loading && state.lists.length > 0 && !hasEnabledEngine"
                class="mt-2"
                type="warning"
                title="尚未开启任何云存储引擎，图片上传将不可用，请在下方列表中点击「设置」开启"
                :closable="false"
                show-icon
            />
        </el-card>
        <el-card
            class="!border-none mt-4"
            :class="{ 'is-preset': useSystem === 1 }"
            :inert="useSystem === 1"
            shadow="never"
            v-loading="state.loading"
        >
            <el-table
                size="large"
                :data="state.lists"
                :empty-text="useSystem === 1 ? '系统预设中，暂不可查看' : '暂无数据'"
            >
                <el-table-column label="储存方式" prop="name" min-width="120" />
                <el-table-column label="储存位置" prop="path" min-width="160" />
                <el-table-column label="状态" min-width="80">
                    <template #default="{ row }">
                        <el-tag :type="row.status == 1 ? 'primary' : 'danger'">
                            {{ row.status == 1 ? '开启' : '关闭' }}
                        </el-tag>
                    </template>
                </el-table-column>
                <el-table-column label="操作" min-width="80" fixed="right">
                    <template #default="{ row }">
                        <el-button
                            v-perms="['setting.storage/setup']"
                            type="primary"
                            link
                            @click="handleSet(row.engine)"
                        >
                            设置
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>
        </el-card>
        <edit-popup ref="editRef" @success="getLists" />
    </div>
</template>
<script lang="ts" setup name="storage">
import { storageLists, storageMode, storageSetMode } from '@/api/setting/storage'
import feedback from '@/utils/feedback'

import EditPopup from './edit.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()

// 列表数据
const state = reactive({
    loading: false,
    lists: []
})

// 配置来源：1=系统预设，0=自行配置
const useSystem = ref(1)
const modeLoading = ref(false)
const hasEnabledEngine = computed(() => state.lists.some((item) => item.status == 1))

const getMode = async () => {
    try {
        modeLoading.value = true
        const data = await storageMode()
        useSystem.value = data?.use_system ?? 1
    } catch (error) {
        useSystem.value = 1
    } finally {
        modeLoading.value = false
    }
}

// 获取存储引擎列表数据
const getLists = async () => {
    try {
        state.loading = true
        state.lists = await storageLists()
        state.loading = false
    } catch (error) {
        state.loading = false
    }
}

const handleModeChange = async (val: number) => {
    try {
        await feedback.confirm(
            val === 0
                ? '确定为自行配置存储位置？切换后需至少开启一个云存储引擎，否则图片上传将不可用。'
                : '确定改回系统预设存储位置？切换后本租户存储配置将不可查看和编辑。'
        )
        await storageSetMode({ use_system: val })
        feedback.msgSuccess('操作成功')
        if (val === 0) {
            await getLists()
        } else {
            // 预设态不保留自行配置的列表，避免切回后仍能看到本租户引擎
            state.lists = []
        }
    } catch (error) {
        // 取消或失败均回到原口径
        await getMode()
    }
}

const handleSet = (engine: string) => {
    editRef.value?.open(engine)
}

const refresh = async () => {
    await getMode()
    if (useSystem.value === 0) {
        await getLists()
    } else {
        state.lists = []
    }
}

let activatedOnce = false
refresh()

onActivated(() => {
    if (activatedOnce) {
        refresh()
    }
    activatedOnce = true
})
</script>
<style lang="scss" scoped>
/* 预设态：配置区域保留但置灰不可点（inert 同时拦截鼠标与键盘），不弹错误提示 */
.is-preset :deep(.el-card__body) {
    user-select: none;
    opacity: 0.55;
    filter: grayscale(1);
}
</style>
