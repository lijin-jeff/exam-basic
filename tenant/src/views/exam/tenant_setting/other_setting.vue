<template>
    <div>
        <el-card class="!border-none" shadow="never" v-loading="loading">
            <el-tabs v-model="activeIndex" @tab-change="handleSelect">
                <el-tab-pane label="基础设置" name="1">
                    <el-form ref="formRef" :model="formData" label-width="110px" :rules="formRules" class="mt-4">
                    <el-divider content-position="left">
                        <span class="text-base font-semibold">客服配置</span>
                    </el-divider>

                    <!-- 上传客服图片 -->
                    <el-form-item label="客服二维码">
                        <div style="width: 100%">
                            <material-picker v-model="formData.customer_qrcode" :limit="1" />
                            <div class="form-tips mt-1">
                                建议尺寸：178 x 178 像素，支持 JPG/PNG 格式，不超过 2MB
                            </div>
                        </div>
                    </el-form-item>
                    <el-form-item label="客服信息" prop="customer_name">
                        <div style="width: 100%">
                            <el-row :gutter="16">
                                <el-col :span="8">
                                    <el-input v-model="formData.customer_name" placeholder="客服姓名" clearable />
                                </el-col>
                                <el-col :span="8">
                                    <el-input v-model="formData.customer_wechat" placeholder="微信号" clearable />
                                </el-col>
                                <el-col :span="8">
                                    <el-input v-model="formData.customer_company" placeholder="所在公司" clearable />
                                </el-col>
                            </el-row>
                            <el-row :gutter="16" class="mt-3">
                                <el-col :span="8">
                                    <el-input v-model="formData.customer_position" placeholder="客服职位" clearable />
                                </el-col>
                                <el-col :span="8">
                                    <el-input v-model="formData.customer_mobile" placeholder="手机号" clearable />
                                </el-col>
                            </el-row>
                        </div>
                    </el-form-item>

                    <el-divider content-position="left">
                        <span class="text-base font-semibold">平台配置</span>
                    </el-divider>

                    <!-- 版权信息 -->
                    <el-form-item label="版权信息" prop="copyright">
                        <div style="width: 100%">
                            <el-input
                                v-model="formData.copyright"
                                :rows="2"
                                type="textarea"
                                placeholder="请输入版权信息"
                                clearable
                            />
                            <div class="form-tips">
                                版权信息会显示在考试平台的底部，如：Copyright © 2025 考试平台
                            </div>
                        </div>
                    </el-form-item>

                    <!-- 小程序订阅模板 -->
                    <el-form-item label="订阅模板ID" prop="template_id">
                        <div style="width: 100%">
                            <!-- 操作按钮区 -->
                            <div class="flex justify-between items-center mb-4">
                                <div class="form-tips">
                                    <el-alert type="info" :closable="false" show-icon>
                                        <template #title>
                                            <div class="flex items-center gap-2">
                                                <span
                                                    >温馨提示：获取前请先确认您已获得订阅消息的使用权限，并且订阅消息中没有任何数据。获取后请不要到小程序后台删除相应的订阅消息，否则会影响订阅消息正常使用。</span
                                                >
                                                <el-button
                                                    type="primary"
                                                    link
                                                    @click="showPreview = true"
                                                >
                                                    查看订阅消息示例
                                                </el-button>
                                            </div>
                                        </template>
                                    </el-alert>
                                </div>
                                <el-button type="primary" @click="openAddTemplateDialog">
                                    <el-icon><Plus /></el-icon>
                                    添加模板
                                </el-button>
                            </div>

                            <!-- 模板列表 -->
                            <el-table
                                :data="formData.template_id"
                                style="width: 100%"
                                border
                                stripe
                                empty-text="暂无模板ID，点击'添加模板'按钮添加"
                            >
                                <el-table-column prop="name" label="模板名称" min-width="140" />
                                <el-table-column
                                    prop="template_id"
                                    label="模板ID"
                                    min-width="220"
                                >
                                    <template #default="scope">
                                        <span class="font-mono text-xs">{{ scope.row.template_id }}</span>
                                    </template>
                                </el-table-column>
                                <el-table-column prop="type" label="类型" width="110">
                                    <template #default="scope">
                                        <el-tag size="small">{{ templateTypeMap[scope.row.type] || scope.row.type }}</el-tag>
                                    </template>
                                </el-table-column>
                                <el-table-column label="字段映射" min-width="200">
                                    <template #default="scope">
                                        <span v-if="scope.row.fields && Object.keys(scope.row.fields).length" class="font-mono text-xs text-gray-500">
                                            {{ Object.keys(scope.row.fields).join(', ') }}
                                        </span>
                                        <span v-else class="text-gray-400 text-xs">无（默认透传）</span>
                                    </template>
                                </el-table-column>
                                <el-table-column prop="is_default" label="默认" width="70">
                                    <template #default="scope">
                                        <el-tag v-if="scope.row.is_default" size="small" type="success">是</el-tag>
                                        <span v-else class="text-gray-400">否</span>
                                    </template>
                                </el-table-column>
                                <el-table-column label="操作" width="120" fixed="right">
                                    <template #default="scope">
                                        <el-button type="primary" text size="small" @click="openEditTemplateDialog(scope.$index)">
                                            编辑
                                        </el-button>
                                        <el-button type="danger" text size="small" @click="deleteTemplate(scope.$index)">
                                            删除
                                        </el-button>
                                    </template>
                                </el-table-column>
                            </el-table>

                            <!-- 预览图片 -->
                            <el-image-viewer
                                v-if="showPreview"
                                :url-list="srcList"
                                :initial-index="0"
                                @close="showPreview = false"
                            />
                        </div>
                    </el-form-item>

                    <!-- 模板编辑对话框 -->
                    <el-dialog
                        v-model="templateDialogVisible"
                        :title="isEditMode ? '编辑模板' : '添加模板'"
                        width="600px"
                        destroy-on-close
                    >
                        <el-form
                            ref="templateFormRef"
                            :model="templateFormData"
                            :rules="templateFormRules"
                            label-width="100px"
                        >
                            <el-form-item label="模板名称" prop="name">
                                <el-input
                                    v-model="templateFormData.name"
                                    placeholder="请输入模板名称"
                                />
                            </el-form-item>
                            <el-form-item label="模板ID" prop="template_id">
                                <el-input
                                    v-model="templateFormData.template_id"
                                    placeholder="请输入小程序订阅模板ID"
                                />
                            </el-form-item>
                            <el-form-item label="模板类型" prop="type">
                                <el-select
                                    v-model="templateFormData.type"
                                    placeholder="请选择模板类型"
                                    style="width: 100%"
                                >
                                    <el-option label="考试提醒" value="exam" />
                                    <el-option label="倒计时提醒" value="countdown" />
                                    <el-option label="版本更新提醒" value="version_update" />
                                </el-select>
                            </el-form-item>
                            <el-form-item label="字段映射">
                                <div style="width: 100%">
                                    <div class="form-tips mb-2">
                                        <el-icon><InfoFilled /></el-icon>
                                        Command 业务字段名 → 微信模板实际字段名。两者一致时保持默认即可
                                    </div>
                                    <div
                                        v-for="(field, idx) in templateFormData.fields"
                                        :key="idx"
                                        class="flex items-center gap-2 mb-2"
                                    >
                                        <el-input
                                            v-model="field.key"
                                            placeholder="业务字段 (thing1 / time3)"
                                            style="width: 45%"
                                        />
                                        <span class="text-gray-400">→</span>
                                        <el-input
                                            v-model="field.value"
                                            placeholder="微信模板字段"
                                            style="width: 45%"
                                        />
                                        <el-button
                                            type="danger"
                                            text
                                            :icon="Delete"
                                            @click="removeFieldMapping(idx)"
                                        />
                                    </div>
                                    <el-button
                                        type="primary"
                                        text
                                        :icon="Plus"
                                        @click="addFieldMapping"
                                    >添加字段</el-button>
                                </div>
                            </el-form-item>
                            <el-form-item label="设为默认">
                                <el-switch v-model="templateFormData.is_default" />
                            </el-form-item>
                        </el-form>
                        <template #footer>
                            <span class="dialog-footer">
                                <el-button @click="templateDialogVisible = false">取消</el-button>
                                <el-button type="primary" @click="saveTemplate">确定</el-button>
                            </span>
                        </template>
                    </el-dialog>

                    <el-divider content-position="left">
                        <span class="text-base font-semibold">功能开关</span>
                    </el-divider>

                    <el-form-item label="免广告设置" prop="adConfig">
                        <div style="width: 100%">
                            <el-radio-group v-model="formData.adConfig">
                                <el-radio label="1">仅会员免广告</el-radio>
                                <el-radio label="2">全部用户免广告</el-radio>
                            </el-radio-group>
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                选择免广告用户组：仅开通会员的用户免广告或全部用户免广告
                            </div>
                        </div>
                    </el-form-item>

                    <el-form-item label="首页重定向" prop="homeRedirect">
                        <div style="width: 100%">
                            <el-radio-group v-model="formData.homeRedirect">
                                <el-radio label="1">开启</el-radio>
                                <el-radio label="2">关闭</el-radio>
                            </el-radio-group>
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                首页重定向：用于微信审核期间将首页重定向到其他页面
                            </div>
                        </div>
                    </el-form-item>

                    <el-form-item label="举一反三题量" prop="extension_question_count">
                        <div style="width: 100%">
                            <el-input-number
                                v-model="formData.extension_question_count"
                                :min="1"
                                :max="10"
                                :step="1"
                                controls-position="right"
                            />
                            <span class="ml-2 text-sm">道（1-10）</span>
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                答题页"举一反三"每次抽取的同知识点练习题数量上限；该功能仅会员可用
                            </div>
                        </div>
                    </el-form-item>
                </el-form>
                </el-tab-pane>

                <el-tab-pane label="会员设置" name="3">
                <el-form
                    ref="memberFormRef"
                    :model="memberFormData"
                    label-width="110px"
                    :rules="memberFormRules"
                    class="mt-4"
                >
                    <el-divider content-position="left">
                        <span class="text-base font-semibold">激活方式</span>
                    </el-divider>

                    <el-form-item label="会员激活方式" prop="activation_type">
                        <div style="width: 100%">
                            <el-checkbox-group
                                v-model="memberFormData.activation_type"
                                @change="handleActivationTypeChange"
                            >
                                <el-checkbox label="1" string-value>
                                    <span class="flex items-center gap-1">
                                        <el-tag type="success" size="small">{{ integralName }}</el-tag>
                                        {{ integralName }}兑换模式
                                    </span>
                                </el-checkbox>
                                <el-checkbox label="2" string-value>
                                    <span class="flex items-center gap-1">
                                        <el-tag type="warning" size="small">激活码</el-tag>
                                        激活码验证模式
                                    </span>
                                </el-checkbox>
                                <el-checkbox label="3" string-value>
                                    <span class="flex items-center gap-1">
                                        <el-tag type="danger" size="small">支付</el-tag>
                                        支付金额开通模式
                                    </span>
                                </el-checkbox>
                            </el-checkbox-group>
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                提示：可同时选择多种激活方式，用户将根据可用方式进行会员激活
                            </div>
                        </div>
                    </el-form-item>

                    <template v-if="memberFormData.activation_type.includes('3')">
                        <el-divider content-position="left">
                            <span class="text-base font-semibold">虚拟支付配置</span>
                        </el-divider>

                        <el-form-item label="启用虚拟支付">
                            <el-switch
                                v-model="memberFormData.virtual_pay.enabled"
                                active-text="启用"
                                inactive-text="停用"
                                inline-prompt
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                开启后会员"支付金额开通"走微信小程序虚拟支付（道具直购），需在 MP
                                后台开通虚拟支付并为每个套餐配置道具ID
                            </div>
                        </el-form-item>
                        <el-form-item label="支付环境">
                            <el-select v-model="memberFormData.virtual_pay.env" class="w-40">
                                <el-option label="现网" :value="0"></el-option>
                                <el-option label="沙箱" :value="1"></el-option>
                            </el-select>
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                个人主体仅支持现网；沙箱用于测试（AppKey 需与所选环境一致）
                            </div>
                        </el-form-item>
                        <el-form-item label="OfferID">
                            <el-input
                                v-model="memberFormData.virtual_pay.offer_id"
                                placeholder="虚拟支付商户号 OfferID"
                                clearable
                            />
                        </el-form-item>
                        <el-form-item label="现网AppKey">
                            <el-input
                                v-model="memberFormData.virtual_pay.app_key_prod"
                                type="password"
                                show-password
                                placeholder="现网环境 AppKey"
                            />
                        </el-form-item>
                        <el-form-item label="沙箱AppKey">
                            <el-input
                                v-model="memberFormData.virtual_pay.app_key_sandbox"
                                type="password"
                                show-password
                                placeholder="沙箱环境 AppKey"
                            />
                        </el-form-item>
                        <el-form-item label="消息推送Token">
                            <el-input
                                v-model="memberFormData.virtual_pay.push_token"
                                placeholder="MP 后台【消息推送】配置的 Token，用于发货推送验签"
                                clearable
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                必填：发货推送按此 Token 验签，未配置将拒绝发货以防伪造。需与 MP 后台
                                【开发与服务-消息推送】Token 一致，推送模式选“明文模式”
                            </div>
                        </el-form-item>
                    </template>

                    <el-divider content-position="left">
                        <span class="text-base font-semibold">套餐管理</span>
                    </el-divider>

                    <el-form-item label="会员套餐设置">
                        <el-card
                            v-for="(pkg, index) in memberFormData.packages"
                            :key="index"
                            class="mb-4"
                            shadow="hover"
                        >
                            <template #header>
                                <div class="card-header">
                                    <div class="flex items-center gap-2">
                                        <el-tag
                                            :type="pkg.is_enabled ? 'success' : 'info'"
                                            size="small"
                                        >
                                            {{ pkg.is_enabled ? '已启用' : '已禁用' }}
                                        </el-tag>
                                        <span class="font-semibold">{{ pkg.name }}套餐</span>
                                    </div>
                                    <el-button
                                        type="danger"
                                        text
                                        @click="removePackage(index)"
                                        v-if="memberFormData.packages.length > 1"
                                    >
                                        删除
                                    </el-button>
                                </div>
                            </template>
                            <div class="package-form">
                                <el-row :gutter="16" class="mb-3">
                                    <el-col :span="24">
                                        <el-input
                                            v-model="pkg.name"
                                            placeholder="套餐名称（如：月度会员）"
                                        >
                                            <template #prepend>套餐名称</template>
                                        </el-input>
                                    </el-col>
                                </el-row>
                                <el-row :gutter="16" class="mb-3">
                                    <el-col :span="12">
                                        <el-input-number
                                            v-model="pkg.duration"
                                            :min="1"
                                            placeholder="时长"
                                            class="w-full"
                                            controls-position="right"
                                        />
                                    </el-col>
                                    <el-col :span="12">
                                        <el-select
                                            v-model="pkg.duration_unit"
                                            placeholder="时长单位"
                                            class="w-full"
                                        >
                                            <el-option label="天" value="day"></el-option>
                                            <el-option label="月" value="month"></el-option>
                                            <el-option label="年" value="year"></el-option>
                                        </el-select>
                                    </el-col>
                                </el-row>
                                <el-row :gutter="16" class="mb-3">
                                    <el-col :span="8">
                                        <el-input-number
                                            v-model="pkg.price"
                                            :min="0.01"
                                            :precision="2"
                                            placeholder="现价"
                                            class="w-full"
                                            controls-position="right"
                                        >
                                            <template #prepend>¥</template>
                                        </el-input-number>
                                    </el-col>
                                    <el-col :span="8">
                                        <el-input v-model="pkg.old_price" placeholder="原价">
                                            <template #prepend>¥</template>
                                        </el-input>
                                    </el-col>
                                    <el-col :span="8">
                                        <el-input-number
                                            v-model="pkg.integral_required"
                                            :min="0"
                                            :placeholder="integralName"
                                            class="w-full"
                                            controls-position="right"
                                        >
                                            <template #append>{{ integralName }}</template>
                                        </el-input-number>
                                    </el-col>
                                </el-row>
                                <el-row v-if="memberFormData.activation_type.includes('3')" :gutter="16" class="mb-3">
                                    <el-col :span="24">
                                        <el-input
                                            v-model="pkg.product_id"
                                            placeholder="虚拟支付道具ID（MP 后台配置的 productId，需与本套餐价格一致）"
                                            clearable
                                        >
                                            <template #prepend>道具ID</template>
                                        </el-input>
                                    </el-col>
                                </el-row>
                                <el-row>
                                    <el-col :span="24">
                                        <el-switch
                                            v-model="pkg.is_enabled"
                                            active-text="启用此套餐"
                                            inactive-text="禁用此套餐"
                                            inline-prompt
                                        ></el-switch>
                                    </el-col>
                                </el-row>
                            </div>
                        </el-card>
                        <el-button type="primary" @click="addPackage" :icon="Plus">
                            添加新套餐
                        </el-button>
                    </el-form-item>

                    <el-divider content-position="left">
                        <span class="text-base font-semibold">权限配置</span>
                    </el-divider>

                    <el-form-item label="会员权限设置">
                        <el-table
                            :data="memberFormData.privileges"
                            style="width: 100%"
                            class="mb-4"
                            stripe
                            border
                        >
                            <el-table-column label="权限名称" width="200" align="center">
                                <template #default="integral">
                                    <el-input
                                        v-model="integral.row.name"
                                        placeholder="请输入权限名称"
                                    ></el-input>
                                </template>
                            </el-table-column>
                            <el-table-column label="普通用户" align="center">
                                <template #default="integral">
                                    <el-input
                                        v-model="integral.row.normal_value"
                                        placeholder="普通用户权限值"
                                    ></el-input>
                                </template>
                            </el-table-column>
                            <el-table-column label="VIP用户" align="center">
                                <template #default="integral">
                                    <el-input
                                        v-model="integral.row.vip_value"
                                        placeholder="VIP用户权限值"
                                    ></el-input>
                                </template>
                            </el-table-column>
                            <el-table-column label="操作" width="100" align="center" fixed="right">
                                <template #default="integral">
                                    <el-button
                                        type="danger"
                                        text
                                        @click="removePrivilege(integral.$index)"
                                        >删除</el-button
                                    >
                                </template>
                            </el-table-column>
                        </el-table>
                        <el-button type="primary" @click="addPrivilege" :icon="Plus">
                            添加新权限
                        </el-button>
                    </el-form-item>
                </el-form>
                </el-tab-pane>

                <el-tab-pane label="AI 配置" name="2">
                <el-form ref="aiFormRef" :model="aiFormData" label-width="110px" :rules="aiFormRules" class="mt-4">
                    <el-divider content-position="left">
                        <span class="text-base font-semibold">AI 试题识别配置</span>
                    </el-divider>

                    <el-form-item label="启用 AI 识别" prop="enabled">
                        <div style="width: 100%">
                            <el-switch
                                v-model="aiFormData.enabled"
                                :active-value="1"
                                :inactive-value="0"
                                active-text="已启用"
                                inactive-text="已禁用"
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                启用后，管理后台和小程序的"AI 识别录入试题"功能将使用下面配置的 AI 提供商
                            </div>
                        </div>
                    </el-form-item>

                    <el-form-item label="AI 提供商" prop="provider">
                        <el-select
                            v-model="aiFormData.provider"
                            placeholder="请选择 AI 提供商"
                            style="width: 100%"
                            @change="handleProviderChange"
                        >
                            <el-option
                                v-for="(p, key) in aiProviders"
                                :key="key"
                                :label="p.label"
                                :value="key"
                            />
                        </el-select>
                    </el-form-item>

                    <el-form-item label="API 密钥" prop="api_key">
                        <div style="width: 100%">
                            <el-input
                                v-model="aiFormData.api_key"
                                type="password"
                                show-password
                                placeholder="请输入 API Key"
                                @blur="testAiConnection"
                            />
                            <div class="form-tips mt-2" v-if="aiTestResult">
                                <el-alert
                                    :type="aiTestResult.success ? 'success' : 'error'"
                                    :closable="false"
                                    show-icon
                                    :title="aiTestResult.msg"
                                />
                            </div>
                        </div>
                    </el-form-item>

                    <el-form-item label="API 地址" prop="api_url">
                        <div style="width: 100%">
                            <el-input
                                v-model="aiFormData.api_url"
                                placeholder="默认使用推荐地址"
                                clearable
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                豆包使用官方 responses API；通义千问 / DeepSeek / OpenAI 使用 /chat/completions 兼容接口
                            </div>
                        </div>
                    </el-form-item>

                    <el-form-item label="模型名称" prop="model">
                        <div style="width: 100%">
                            <el-input
                                v-model="aiFormData.model"
                                placeholder="默认使用推荐模型"
                                clearable
                            />
                        </div>
                    </el-form-item>

                    <el-form-item label=" ">
                        <el-button :loading="aiTesting" @click="testAiConnection">
                            <el-icon style="margin-right: 4px"><Connection /></el-icon>测试连接
                        </el-button>
                        <span class="form-tips ml-3">
                            不保存配置，仅验证 API Key、模型和接口地址是否可用
                        </span>
                    </el-form-item>

                    <el-form-item label="自定义提示词">
                        <div style="width: 100%">
                            <el-input
                                v-model="aiFormData.prompt"
                                type="textarea"
                                :rows="4"
                                placeholder="留空则使用系统默认提示词"
                                maxlength="2000"
                                show-word-limit
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                用于指导 AI 如何识别图片中的试题。通常无需修改，除非你有特殊的识别要求
                            </div>
                        </div>
                    </el-form-item>
                </el-form>
                </el-tab-pane>

                <el-tab-pane label="每日一练" name="5">
                    <el-form ref="dailyFormRef" :model="formData" label-width="110px" class="mt-4">
                        <!-- 功能开关 -->
                        <el-form-item label="功能开关" class="switch-form-item">
                            <el-switch
                                v-model="formData.daily_practice_enabled"
                                :active-value="1"
                                :inactive-value="0"
                                active-text="已启用"
                                inactive-text="已禁用"
                            />
                            <div class="form-tips mt-2">
                                <el-icon><InfoFilled /></el-icon>
                                关闭后，小程序端每日一练入口将无法使用
                            </div>
                        </el-form-item>

                        <!-- 每日题量配置（卡片式布局） -->
                        <el-form-item label="每日题量">
                            <div class="daily-config-block">
                                <div class="daily-config-title">每日一练的题目数量，每次从中随机抽题</div>
                                <div class="daily-quantity-btns">
                                    <el-button
                                        v-for="cnt in [5, 10, 20, 30, 50]"
                                        :key="cnt"
                                        :type="formData.daily_practice_question_count === cnt ? 'primary' : 'default'"
                                        plain
                                        @click="formData.daily_practice_question_count = cnt"
                                    >
                                        {{ cnt }} 题
                                    </el-button>
                                </div>
                                <div class="form-tips mt-2">
                                    用户每天可练习的题目总数，修改后次日生效
                                </div>
                            </div>
                        </el-form-item>

                        <!-- 出题策略配置（4 张卡片） -->
                        <el-form-item label="出题策略">
                            <div class="daily-config-block">
                                <div class="daily-config-title">可多选，系统将按权重混合出题</div>
                                <el-row :gutter="16" class="daily-strategy-row">
                                    <el-col :span="12" v-for="s in dailyStrategyOptions" :key="s.value">
                                        <div
                                            class="daily-strategy-card"
                                            :class="{ active: formData.daily_practice_strategy === s.value }"
                                            @click="formData.daily_practice_strategy = s.value"
                                        >
                                            <div class="strategy-icon" :style="{ background: s.bg }">
                                                <el-icon :size="24" :color="s.color">
                                                    <component :is="s.icon" />
                                                </el-icon>
                                            </div>
                                            <div class="strategy-info">
                                                <div class="strategy-name">
                                                    {{ s.name }}
                                                    <el-tag v-if="s.value === 0" size="small" type="success" effect="plain">免费</el-tag>
                                                    <el-tag v-else-if="formData.daily_practice_vip_strategies.includes(s.value)" size="small" type="warning" effect="plain">会员</el-tag>
                                                </div>
                                                <div class="strategy-desc">{{ s.desc }}</div>
                                            </div>
                                            <el-icon v-if="formData.daily_practice_strategy === s.value" class="strategy-check" :size="18" color="#fff">
                                                <CircleCheckFilled />
                                            </el-icon>
                                        </div>
                                    </el-col>
                                </el-row>
                            </div>
                        </el-form-item>

                        <!-- 会员选题策略配置 -->
                        <el-form-item label="会员策略">
                            <div class="daily-config-block">
                                <div class="daily-config-title">勾选的策略仅会员可设置使用；"随机抽取"固定为免费策略，不可勾选</div>
                                <el-checkbox-group v-model="formData.daily_practice_vip_strategies">
                                    <el-checkbox
                                        v-for="s in dailyStrategyOptions.filter((i) => i.value !== 0)"
                                        :key="s.value"
                                        :label="s.value"
                                    >
                                        {{ s.name }}
                                    </el-checkbox>
                                </el-checkbox-group>
                                <div class="form-tips mt-2">
                                    小程序端非会员选择被勾选的策略时会弹窗提示开通会员
                                </div>
                            </div>
                        </el-form-item>

                        <!-- 每日重置时间 -->
                        <el-form-item label="每日重置时间">
                            <el-select
                                v-model="formData.daily_practice_reset_time"
                                placeholder="请选择重置时间"
                                style="width: 200px"
                            >
                                <el-option
                                    v-for="h in 24"
                                    :key="h"
                                    :value="String(h).padStart(2, '0') + ':00'"
                                    :label="String(h).padStart(2, '0') + ':00'"
                                />
                            </el-select>
                            <div class="form-tips mt-2">
                                每日一练的刷新时间点，建议设置在凌晨
                            </div>
                        </el-form-item>
                    </el-form>
                </el-tab-pane>

                <el-tab-pane label="通知开关" name="4">
                <div class="mt-4">
                <div class="mb-4">
                    <el-alert type="info" :closable="false" show-icon>
                        <template #title>
                            <span>关闭后，对应的业务事件将不再向用户发送站内信通知（不影响微信订阅消息推送）。</span>
                        </template>
                    </el-alert>
                </div>
                <div v-for="(groupItems, groupName) in notificationSwitchesGrouped" :key="groupName" class="mb-6">
                    <el-divider content-position="left">
                        <div class="flex items-center gap-2">
                            <span class="text-base font-semibold">{{ groupName }}</span>
                            <span class="form-tips !mt-0 leading-none">共 {{ groupItems.length }} 项</span>
                        </div>
                    </el-divider>
                    <el-table :data="groupItems" border stripe style="width: 100%">
                        <el-table-column prop="name" label="场景名称" min-width="200" />
                        <el-table-column prop="key" label="场景标识" width="180">
                            <template #default="scope">
                                <span class="font-mono text-xs text-gray-500">{{ scope.row.key }}</span>
                            </template>
                        </el-table-column>
                        <el-table-column label="状态" width="110">
                            <template #default="scope">
                                <el-switch
                                    v-model="scope.row.enabled"
                                    active-text="开启"
                                    inactive-text="关闭"
                                    inline-prompt
                                />
                            </template>
                        </el-table-column>
                    </el-table>
                </div>
                </div>
                </el-tab-pane>
            </el-tabs>
        </el-card>

        <el-card class="!border-none mt-4" shadow="never">
            <footer-btns v-perms="['exam.tenant_other_settings/apiTenantOtherSettingsEdit']">
                <el-button type="primary" @click="handleSubmit">保存</el-button>
            </footer-btns>
        </el-card>
    </div>
</template>

<script lang="ts" setup name="tenantOtherSettingsEdit">
import { CircleCheckFilled, Connection, Delete, InfoFilled, Plus } from '@element-plus/icons-vue'
import type { CheckboxValueType, FormInstance } from 'element-plus'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { PropType } from 'vue'
import { computed, reactive, ref, shallowRef } from 'vue'

import { apiTenantIntegralSettingsDetail, apiTenantIntegralSettingsEdit } from '@/api/exam/tenant_integral_settings'
import {
    apiTenantOtherSettingsDetail,
    apiTenantOtherSettingsEdit,
    apiTenantOtherSettingsTestAi
} from '@/api/exam/tenant_other_settings'
import FooterBtns from '@/components/footer-btns/index.vue'
import Popup from '@/components/popup/index.vue'
import useIntegralName from '@/hooks/useIntegralName'

const { integralName } = useIntegralName()

defineProps({
    dictData: {
        type: Object as PropType<Record<string, any[]>>,
        default: () => ({})
    }
})
const emit = defineEmits(['success', 'close'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const mode = ref('add')

const srcList = ['../../src/assets/images/reply_form_tpl.png']

const showPreview = ref(false)
const loading = ref(false)

// 定义模板ID类型
interface FieldMapping {
    key: string
    value: string
}

interface TemplateItem {
    template_id: string
    name: string
    type: string
    is_default: boolean
    fields?: Record<string, string>
}

// 模板类型字典
const templateTypeMap: Record<string, string> = {
    exam: '考试提醒',
    countdown: '倒计时提醒',
    version_update: '版本更新提醒',
}

// 表单数据
const formData = reactive({
    id: '',
    update_time: '',
    customer_qrcode: '',
    customer_wechat: '',
    copyright: '',
    customer_name: '',
    customer_company: '',
    customer_position: '',
    customer_mobile: '',
    template_id: [] as TemplateItem[], // 改为对象数组，支持多模板ID管理
    adConfig: '1', // 免广告配置：1-仅会员，2-全部用户（字符串类型以匹配el-radio的label）
    homeRedirect: '2',
    extension_question_count: 3, // 举一反三题目数量上限（1-10）
    member_settings: {},
    notification_switches: {} as Record<string, { name: string; group: string; enabled: boolean }>,
    // 每日一练设置（存入 tenant_integral_settings 表，在系统设置里单独管理）
    daily_practice_enabled: 1,
    daily_practice_question_count: 10,
    daily_practice_strategy: 0,
    daily_practice_reset_time: '00:00',
    // 需 VIP 的策略（value 数组）；0-随机抽取恒为免费策略，不可配置
    daily_practice_vip_strategies: [1, 2, 3] as number[],
    // 积分配置表版本（乐观锁用，随页面加载记录，不写入 other_settings）
    integral_update_time: '',
})

// 出题策略卡片配置
const dailyStrategyOptions = [
    { value: 0, name: '随机抽取模式', desc: '从已选题库中完全随机抽取题目，适合日常综合练习', icon: 'Connection', bg: 'linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%)', color: '#6366f1' },
    { value: 1, name: '错题优先模式', desc: '优先抽取用户做错的题目，强化薄弱点', icon: 'TrendCharts', bg: 'linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)', color: '#d97706' },
    { value: 2, name: '收藏优先模式', desc: '优先抽取用户收藏的题目，集中复习重要考点', icon: 'Plus', bg: 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)', color: '#059669' },
    { value: 3, name: '错题+收藏混合', desc: '错题和收藏题一起抽取，覆盖所有薄弱环节', icon: 'DataAnalysis', bg: 'linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%)', color: '#db2777' },
]

// 通知开关：按 group 分组
const notificationSwitchesGrouped = computed(() => {
    const grouped: Record<string, Array<{ key: string; name: string; group: string; enabled: boolean }>> = {}
    for (const [key, meta] of Object.entries(formData.notification_switches)) {
        const g = (meta as any).group || '其他'
        if (!grouped[g]) grouped[g] = []
        grouped[g].push({ key, ...(meta as any) })
    }
    return grouped
})

// 模板管理相关变量
const templateDialogVisible = ref(false)
const templateFormRef = ref<FormInstance>()
const currentTemplateIndex = ref(-1)
const isEditMode = ref(false)

// 模板表单数据
const templateFormData = reactive({
    template_id: '',
    name: '',
    type: '',
    is_default: false,
    fields: [] as FieldMapping[]
})

// 模板表单验证规则
const templateFormRules = reactive<any>({
    template_id: [
        { required: true, message: '请输入模板ID', trigger: 'blur' },
        { pattern: /^[a-zA-Z0-9_-]{32,}$/, message: '模板ID格式不正确', trigger: 'blur' },
        {
            validator: (rule: any, value: string, callback: (error?: Error) => void) => {
                if (!value) return callback()
                // 检查模板ID是否重复
                const isDuplicate = formData.template_id.some((item: any, index: number) => {
                    return item.template_id === value && index !== currentTemplateIndex.value
                })
                if (isDuplicate) {
                    callback(new Error('模板ID已存在'))
                } else {
                    callback()
                }
            },
            trigger: 'blur'
        }
    ],
    name: [
        { required: true, message: '请输入模板名称', trigger: 'blur' },
        { min: 1, max: 20, message: '模板名称长度在 1 到 20 个字符', trigger: 'blur' }
    ],
    type: [
        { required: true, message: '请输入模板类型', trigger: 'blur' },
        { min: 1, max: 20, message: '模板类型长度在 1 到 20 个字符', trigger: 'blur' }
    ]
})

// 表单验证
const formRules = reactive<any>({})

const activeIndex = ref('1')

const handleSelect = (key: string | number) => {
    activeIndex.value = String(key)
}

// =============================================================
// AI 配置相关
// =============================================================

const aiProviders: Record<string, { label: string; api_url: string; model: string }> = {
    doubao: {
        label: '豆包（火山引擎）',
        api_url: 'https://ark.cn-beijing.volces.com/api/v3',
        model: 'doubao-vision-pro-32k-250115',
    },
    qwen: {
        label: '阿里云通义千问',
        api_url: 'https://dashscope.aliyuncs.com/compatible-mode/v1',
        model: 'qwen-vl-plus',
    },
    deepseek: {
        label: 'DeepSeek',
        api_url: 'https://api.deepseek.com/v1',
        model: '', // DeepSeek 官方暂无可视模型，需手动填中转的视觉模型
    },
    openai: {
        label: 'OpenAI / 中转兼容',
        api_url: 'https://api.openai.com/v1',
        model: 'gpt-4o-mini',
    },
    custom: {
        label: '自定义',
        api_url: '',
        model: '',
    },
}

const aiFormRef = ref<FormInstance>()
const aiTestResult = ref<{ success: boolean; msg: string } | null>(null)

const aiFormData = reactive({
    enabled: 0 as number,
    provider: 'doubao' as string,
    api_key: '' as string,
    api_url: '' as string,
    model: '' as string,
    prompt: '' as string,
})

const aiFormRules = reactive<any>({
    provider: [{ required: true, message: '请选择 AI 提供商', trigger: 'change' }],
    api_key: [
        {
            validator: (_rule: any, value: string, callback: (error?: Error) => void) => {
                if (aiFormData.enabled && !value) {
                    callback(new Error('启用后 API Key 不能为空'))
                } else {
                    callback()
                }
            },
            trigger: 'blur',
        },
    ],
})

const handleProviderChange = () => {
    const preset = aiProviders[aiFormData.provider]
    if (preset) {
        aiFormData.api_url = preset.api_url
        aiFormData.model = preset.model
    }
    aiTestResult.value = null
    if (aiFormData.provider === 'deepseek') {
        ElMessage.warning('DeepSeek 官方暂无可视模型，请手动填写支持图像识别的中转模型（如 deepseek-v3-vision 类）')
    }
}

const aiTesting = ref(false)

const testAiConnection = async () => {
    aiTestResult.value = null
    if (!aiFormData.api_key) {
        aiTestResult.value = { success: false, msg: '请先填写 API Key' }
        return
    }
    if (!aiFormData.model) {
        aiTestResult.value = { success: false, msg: '请先填写模型名称' }
        return
    }
    aiTesting.value = true
    try {
        // 本项 request 拦截器：成功直接返回已解包的 data，失败会 reject 并全局弹出真实 msg
        await apiTenantOtherSettingsTestAi({
            provider: aiFormData.provider,
            api_key: aiFormData.api_key,
            api_url: aiFormData.api_url,
            model: aiFormData.model,
        })
        aiTestResult.value = { success: true, msg: '连接成功，API Key 和模型可用' }
    } catch (e: any) {
        // reject 载荷为已解包的 data（可能不带 msg），真实原因已由全局弹层提示，此处取能取到的
        aiTestResult.value = {
            success: false,
            msg: e?.msg || e?.message || '连接失败，详见错误提示',
        }
    } finally {
        aiTesting.value = false
    }
}

// 将 ai_settings 从后端数据写入 aiFormData
const applyAiSettingsFromData = (data: any) => {
    const settings = data.ai_settings
    if (settings && typeof settings === 'object') {
        aiFormData.enabled = (settings.enabled ?? 0) ? 1 : 0
        aiFormData.provider = settings.provider ?? 'doubao'
        aiFormData.api_key = settings.api_key ?? ''
        aiFormData.api_url = settings.api_url ?? ''
        aiFormData.model = settings.model ?? ''
        aiFormData.prompt = settings.prompt ?? ''
    }
    // 校验 provider 默认值
    if (!aiFormData.api_url && aiProviders[aiFormData.provider]) {
        aiFormData.api_url = aiProviders[aiFormData.provider].api_url
    }
    if (!aiFormData.model && aiProviders[aiFormData.provider]) {
        aiFormData.model = aiProviders[aiFormData.provider].model
    }
}

// fields JSON 对象 → [{key,value}] 数组（对话框编辑用）
const fieldsJsonToArr = (fields: Record<string, string> | undefined): FieldMapping[] => {
    if (!fields) return []
    return Object.entries(fields).map(([key, value]) => ({ key, value }))
}

// [{key,value}] 数组 → fields JSON 对象（提交 DB 用）
const fieldsArrToJson = (arr: FieldMapping[]): Record<string, string> => {
    const result: Record<string, string> = {}
    for (const item of arr) {
        if (item.key && item.value) result[item.key.trim()] = item.value.trim()
    }
    return result
}

const addFieldMapping = () => {
    templateFormData.fields.push({ key: '', value: '' })
}
const removeFieldMapping = (idx: number) => {
    templateFormData.fields.splice(idx, 1)
}

// 打开添加模板对话框
const openAddTemplateDialog = () => {
    isEditMode.value = false
    currentTemplateIndex.value = -1
    templateFormData.template_id = ''
    templateFormData.name = ''
    templateFormData.type = ''
    templateFormData.is_default = false
    templateFormData.fields = []
    templateDialogVisible.value = true
}

// 打开编辑模板对话框
const openEditTemplateDialog = (index: number) => {
    isEditMode.value = true
    currentTemplateIndex.value = index
    const template = formData.template_id[index]
    templateFormData.template_id = template.template_id
    templateFormData.name = template.name
    templateFormData.type = template.type
    templateFormData.is_default = template.is_default
    templateFormData.fields = fieldsJsonToArr(template.fields)
    templateDialogVisible.value = true
}

// 保存模板
const saveTemplate = async () => {
    if (!templateFormRef.value) return

    try {
        await templateFormRef.value.validate()

        const templateData: TemplateItem = {
            template_id: templateFormData.template_id,
            name: templateFormData.name,
            type: templateFormData.type,
            is_default: templateFormData.is_default,
            fields: fieldsArrToJson(templateFormData.fields),
        }

        if (isEditMode.value && currentTemplateIndex.value >= 0) {
            formData.template_id[currentTemplateIndex.value] = templateData
        } else {
            formData.template_id.push(templateData)
        }

        if (templateData.is_default) {
            setDefaultTemplate(
                isEditMode.value ? currentTemplateIndex.value : formData.template_id.length - 1
            )
        }

        templateDialogVisible.value = false
        ElMessage.success(isEditMode.value ? '模板更新成功' : '模板添加成功')
    } catch (error) {
        console.error('保存模板失败:', error)
    }
}

// 设置默认模板
const setDefaultTemplate = (index: number) => {
    // 将所有模板设为非默认
    formData.template_id.forEach((item: any) => {
        item.is_default = false
    })
    // 将当前模板设为默认
    if (formData.template_id[index]) {
        formData.template_id[index].is_default = true
    }
}

// 删除模板
const deleteTemplate = (index: number) => {
    ElMessageBox.confirm('确定要删除此模板吗？', '删除确认', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
    })
        .then(() => {
            formData.template_id.splice(index, 1)
            ElMessage.success('模板删除成功')
        })
        .catch(() => {
            // 取消删除
        })
}

// 会员设置表单数据
const memberFormRef = ref<FormInstance>()
const dailyFormRef = ref<FormInstance>()
const memberFormData = reactive({
    // 激活方式：1-积分兑换，2-激活码，3-支付，数组支持多选
    activation_type: ['1'],
    // 会员套餐
    packages: [
        {
            name: '月度',
            duration: 1,
            duration_unit: 'month',
            price: 10,
            old_price: 40,
            integral_required: 1000,
            is_enabled: true,
            product_id: ''
        },
        {
            name: '季度',
            duration: 3,
            duration_unit: 'month',
            price: 32,
            old_price: 99,
            integral_required: 3000,
            is_enabled: true,
            product_id: ''
        },
        {
            name: '年度',
            duration: 12,
            duration_unit: 'month',
            price: 99,
            old_price: 198,
            integral_required: 10000,
            is_enabled: true,
            product_id: ''
        }
    ],
    // 会员权限
    privileges: [
        {
            name: '常规题库',
            normal_value: '1',
            vip_value: '1'
        },
        {
            name: '精品题库',
            normal_value: '0',
            vip_value: '1'
        },
        {
            name: '题库折扣',
            normal_value: '0',
            vip_value: '1'
        },
        {
            name: '常规资源',
            normal_value: '1',
            vip_value: '1'
        },
        {
            name: '精品资源',
            normal_value: '0',
            vip_value: '1'
        },
        {
            name: '广告限制',
            normal_value: '0',
            vip_value: '1'
        },
        {
            name: '存储空间',
            normal_value: '不限',
            vip_value: '不限'
        },
        {
            name: '答题历史',
            normal_value: '最近一个月',
            vip_value: '永久'
        }
    ],
    // 激活码设置
    activation_code_length: 16,
    activation_code_prefix: 'VIP',
    // 积分兑换设置
    integral_exchange_enabled: true,
    // 支付设置
    payment_enabled: true,
    payment_method: 'wechat',
    // 小程序虚拟支付配置（道具直购）
    virtual_pay: {
        enabled: false,
        env: 0,
        offer_id: '',
        app_key_prod: '',
        app_key_sandbox: '',
        currency_type: 'CNY',
        push_token: ''
    }
})

// 会员设置表单验证
const memberFormRules = reactive<any>({
    activation_type: [
        { required: true, message: '请选择至少一种会员激活方式', trigger: 'change' },
        { type: 'array', min: 1, message: '请选择至少一种会员激活方式', trigger: 'change' }
    ]
})

// 处理激活方式变更
const handleActivationTypeChange = (value: CheckboxValueType[]) => {
    console.log('激活方式变更为:', value)
}

// 添加会员套餐
const addPackage = () => {
    memberFormData.packages.push({
        name: '新套餐',
        duration: 1,
        duration_unit: 'month',
        price: 0,
        old_price: 0,
        integral_required: 0,
        is_enabled: true,
        product_id: ''
    })
}

// 删除会员套餐
const removePackage = (index: number) => {
    if (memberFormData.packages.length > 1) {
        memberFormData.packages.splice(index, 1)
    }
}

// 添加会员权限
const addPrivilege = () => {
    memberFormData.privileges.push({
        name: '新权限',
        normal_value: '0',
        vip_value: '1'
    })
}

// 删除会员权限
const removePrivilege = (index: number) => {
    memberFormData.privileges.splice(index, 1)
}

// 获取详情
const setFormData = (data: Record<any, any>) => {
    for (const key in formData) {
        if (data[key] != null && data[key] != undefined) {
            if (key === 'template_id') {
                // 特殊处理template_id，确保为对象数组格式
                let templateData = data[key]
                try {
                    if (typeof templateData === 'string') {
                        // 如果是字符串，解析为JSON
                        templateData = JSON.parse(templateData)
                    }

                    if (Array.isArray(templateData)) {
                        // 如果是数组，直接使用
                        formData.template_id = templateData
                    } else if (templateData && typeof templateData === 'object') {
                        // 如果是单个对象，转换为数组
                        formData.template_id = [templateData]
                    } else if (templateData) {
                        // 如果是字符串ID，转换为对象数组
                        formData.template_id = [
                            {
                                template_id: templateData,
                                name: '',
                                type: '',
                                is_default: false
                            }
                        ]
                    } else {
                        // 其他情况，设为空数组
                        formData.template_id = []
                    }
                } catch (error) {
                    console.error('解析模板ID数据失败:', error)
                    // 解析失败时，设为空数组
                    formData.template_id = []
                }
            } else {
                //@ts-ignore
                formData[key] = data[key]
            }
        }
    }

    // 处理会员设置数据，将JSON字符串解析为对象并赋值给memberFormData
    if (data.member_settings) {
        try {
            // 如果是字符串，解析为对象；如果已经是对象，直接使用
            const memberSettings =
                typeof data.member_settings === 'string'
                    ? JSON.parse(data.member_settings)
                    : data.member_settings

            // 将memberSettings中的属性赋值给memberFormData
            Object.assign(memberFormData, memberSettings)

            // virtual_pay 深合并默认，避免老数据缺字段导致绑定/提交异常
            memberFormData.virtual_pay = Object.assign(
                {
                    enabled: false,
                    env: 0,
                    offer_id: '',
                    app_key_prod: '',
                    app_key_sandbox: '',
                    currency_type: 'CNY',
                    push_token: ''
                },
                memberSettings.virtual_pay || {}
            )
            // 套餐补齐 product_id（老数据无该字段时兜底为空串）
            if (Array.isArray(memberFormData.packages)) {
                memberFormData.packages.forEach((p: any) => {
                    if (p && p.product_id === undefined) p.product_id = ''
                })
            }
        } catch (error) {
            console.error('解析会员设置数据失败:', error)
        }
    }

    // 确保adConfig是字符串类型
    if (data.adConfig !== undefined && data.adConfig !== null) {
        formData.adConfig = String(data.adConfig)
    }
    if (data.homeRedirect !== undefined && data.homeRedirect !== null) {
        formData.homeRedirect = String(data.homeRedirect)
    }
    if (data.extension_question_count !== undefined && data.extension_question_count !== null) {
        const cnt = parseInt(String(data.extension_question_count), 10)
        formData.extension_question_count = isNaN(cnt) ? 3 : Math.max(1, Math.min(10, cnt))
    }

    // AI 配置（后端已在 detail 里反序列化为对象）
    applyAiSettingsFromData(data)
}

const getDetail = async () => {
    loading.value = true
    try {
        const data = await apiTenantOtherSettingsDetail({})
        setFormData(data)
        // 额外加载每日一练设置（来自积分配置表）
        try {
            const integralData = await apiTenantIntegralSettingsDetail({})
            if (integralData) {
                formData.daily_practice_enabled = integralData.daily_practice_enabled ?? 1
                formData.daily_practice_question_count = integralData.daily_practice_question_count ?? 10
                formData.daily_practice_strategy = integralData.daily_practice_strategy ?? 0
                formData.daily_practice_reset_time = integralData.daily_practice_reset_time ?? '00:00'
                // 记录页面加载时的版本，保存时用于并发冲突检测
                formData.integral_update_time = integralData.update_time || ''
                const vipStrategies = integralData.daily_practice_vip_strategies
                formData.daily_practice_vip_strategies = Array.isArray(vipStrategies)
                    ? vipStrategies.filter((v: number) => v !== 0)
                    : [1, 2, 3]
            }
        } catch {
            // 积分配置拉取失败时保留表单默认值，不阻断其他设置的编辑
        }
    } finally {
        loading.value = false
    }
}

// 会员套餐保存前校验：启用的套餐时长必须 >0；开启支付时价格必须 >0
const validateMemberPackages = (): string => {
    const payEnabled = memberFormData.activation_type.includes('3')
    for (let i = 0; i < memberFormData.packages.length; i++) {
        const pkg: any = memberFormData.packages[i]
        if (!pkg.is_enabled) continue
        const label = pkg.name ? `「${pkg.name}」` : `第${i + 1}个套餐`
        if (!(Number(pkg.duration) > 0)) {
            return `${label}的时长必须大于 0`
        }
        if (payEnabled && !(Number(pkg.price) > 0)) {
            return `${label}的价格必须大于 0（已开启支付购买）`
        }
    }
    return ''
}

// 提交按钮
const handleSubmit = async () => {
    loading.value = true
    try {
        if (activeIndex.value === '2') {
            // AI 配置
            await aiFormRef.value?.validate()
            const submitData = {
                ...formData,
                ai_settings: JSON.stringify(aiFormData),
                template_id: JSON.stringify(formData.template_id),
            } as any
            await apiTenantOtherSettingsEdit(submitData)
            ElMessage.success('AI 配置保存成功')
            aiTestResult.value = null
            emit('success')
            await getDetail()
        } else if (activeIndex.value === '3') {
            // 提交会员设置
            const memberError = validateMemberPackages()
            if (memberError) {
                ElMessage.error(memberError)
                return
            }
            await memberFormRef.value?.validate()
            const submitData = {
                ...formData,
                member_settings: JSON.stringify(memberFormData),
                template_id: JSON.stringify(formData.template_id),
            } as any
            await apiTenantOtherSettingsEdit(submitData)
            ElMessage.success('会员设置保存成功')
            emit('success')
            // 刷新 update_time，避免同一页面连续保存时被乐观锁判成并发冲突
            await getDetail()
        } else if (activeIndex.value === '4') {
            // 通知开关
            const submitData = {
                ...formData,
                template_id: JSON.stringify(formData.template_id),
                notification_switches: JSON.stringify(formData.notification_switches),
            } as any
            await apiTenantOtherSettingsEdit(submitData)
            ElMessage.success('通知开关保存成功')
            emit('success')
            await getDetail()
        } else if (activeIndex.value === '5') {
            // 每日一练 → 存积分配置表
            await dailyFormRef.value?.validate()
            const integralData = await apiTenantIntegralSettingsDetail({})
            if (!integralData) {
                ElMessage.error('获取积分配置失败，请稍后重试')
                return
            }
            integralData.daily_practice_enabled = formData.daily_practice_enabled
            integralData.daily_practice_question_count = formData.daily_practice_question_count
            integralData.daily_practice_strategy = formData.daily_practice_strategy
            integralData.daily_practice_reset_time = formData.daily_practice_reset_time
            integralData.daily_practice_vip_strategies = JSON.stringify(formData.daily_practice_vip_strategies)
            // 用页面加载时记录的版本做乐观锁，若期间他人已保存则拒绝覆盖
            integralData.update_time = formData.integral_update_time || integralData.update_time
            await apiTenantIntegralSettingsEdit(integralData)
            ElMessage.success('每日一练设置保存成功')
            emit('success')
            getDetail()
        } else {
            // 提交基础设置
            await formRef.value?.validate()
            const data = {
                ...formData,
                adConfig: String(formData.adConfig),
                homeRedirect: String(formData.homeRedirect),
                template_id: JSON.stringify(formData.template_id)
            } as any

            mode.value = await apiTenantOtherSettingsEdit(data)
            popupRef.value?.close()
            emit('success')
            ElMessage.success('基础设置保存成功')
        }
    } catch (error) {
        console.error('保存失败:', error)
    } finally {
        loading.value = false
    }
}

getDetail()

defineExpose({
    setFormData,
    getDetail
})
</script>

<style scoped lang="scss">
/* 基础布局 */
.grid-layout {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    width: 100%;

    .el-input {
        flex: 1;
        min-width: 280px;
    }
}

/* 表单提示样式 */
.form-tips {
    font-size: 13px;
    color: var(--el-text-color-secondary);
    line-height: 1.6;
    display: flex;
    align-items: center;
    gap: 6px;

    .el-icon {
        font-size: 14px;
    }
}

/* 头像上传样式 */
.avatar-uploader {
    :deep(.el-upload) {
        border: 2px dashed var(--el-border-color);
        border-radius: 8px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: var(--el-transition-duration-fast);

        &:hover {
            border-color: var(--el-color-primary);
        }
    }
}

.avatar-uploader-icon {
    font-size: 32px;
    color: var(--el-text-color-placeholder);
    width: 178px;
    height: 178px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar {
    width: 178px;
    height: 178px;
    display: block;
    object-fit: cover;
}

/* 会员套餐样式 */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    .flex {
        display: flex;
        align-items: center;
    }
}

.package-form {
    padding: 16px 0;

    .el-row {
        margin-bottom: 0;
    }

    .mb-3 {
        margin-bottom: 16px;
    }
}

/* 分割线样式 */
:deep(.el-divider) {
    margin: 32px 0 24px;

    .el-divider__text {
        padding: 0 16px;
        background-color: var(--el-bg-color);
    }
}

/* Tabs 样式 */
:deep(.el-tabs) {
    .el-tabs__nav-wrap {
        padding: 0;
    }
}

/* 工具类 */
.flex {
    display: flex;
}

.items-center {
    align-items: center;
}

.justify-between {
    justify-content: space-between;
}

.gap-1 {
    gap: 4px;
}

.gap-2 {
    gap: 8px;
}

/* 模板管理样式 */
.mb-4 {
    margin-bottom: 16px;
}

/* 表格样式优化 */
:deep(.el-table) {
    .el-table__header-wrapper {
        .el-table__header {
            th {
                background-color: var(--el-color-primary-light-9);
                font-weight: 600;
            }
        }
    }

    .el-table__body-wrapper {
        .el-table__body {
            td {
                padding: 12px 0;
            }
        }
    }

    .el-switch {
        margin: 0;
    }
}

/* 对话框样式优化 */
:deep(.el-dialog) {
    .el-dialog__header {
        border-bottom: 1px solid var(--el-border-color);
        padding: 20px 24px;
    }

    .el-dialog__title {
        font-size: 16px;
        font-weight: 600;
    }

    .el-dialog__body {
        padding: 24px;
    }

    .el-dialog__footer {
        border-top: 1px solid var(--el-border-color);
        padding: 16px 24px;
    }
}

/* 表单样式优化 */
:deep(.el-form) {
    .el-form-item {
        margin-bottom: 20px;
    }

    .el-form-item__label {
        font-weight: 500;
    }
}

/* 按钮样式优化 */
:deep(.el-button) {
    margin-left: 8px;

    &:first-child {
        margin-left: 0;
    }
}

.w-full {
    width: 100%;
}

.text-base {
    font-size: 14px;
}

.font-semibold {
    font-weight: 600;
}

.mt-2 {
    margin-top: 8px;
}

.mt-4 {
    margin-top: 16px;
}

.mb-3 {
    margin-bottom: 12px;
}

.mb-4 {
    margin-bottom: 16px;
}

/* 响应式设计 */
@media (max-width: 768px) {
    .grid-layout {
        grid-template-columns: 1fr;
    }

    :deep(.el-form-item__label) {
        text-align: left !important;
    }

    .package-form {
        :deep(.el-col) {
            margin-bottom: 12px;
        }
    }
}

// 每日一练卡片样式
.daily-config-block {
    width: 100%;
}

.daily-config-title {
    font-size: 13px;
    color: #909399;
    margin-bottom: 12px;
}

.daily-quantity-btns {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.daily-strategy-row {
    row-gap: 14px;
}

.switch-form-item {
    :deep(.el-form-item__content) {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
}

.daily-strategy-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    border: 2px solid #ebeef5;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #fff;
    height: 100%;

    &:hover {
        border-color: #c0c4cc;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    &.active {
        border-color: #409eff;
        background: #ecf5ff;
        box-shadow: 0 2px 12px rgba(64, 158, 255, 0.15);
    }

    .strategy-icon {
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .strategy-info {
        flex: 1;
        min-width: 0;
    }

    .strategy-name {
        font-size: 15px;
        font-weight: 600;
        color: #303133;
        margin-bottom: 4px;
    }

    .strategy-desc {
        font-size: 12px;
        color: #909399;
        line-height: 1.5;
    }

    .strategy-check {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #409eff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
}
</style>
