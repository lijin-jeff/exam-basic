/**
 * 页面装修（DecoratePage）数据映射工具
 * 混合模式：把后台装修 widget 的 content 映射为小程序现有模板所需的数据结构，
 * 通用营销位复用首页/个人中心已渲染好的组件，考试专属逻辑不受影响。
 *
 * 后端 /index/decorate 返回：{ type, name, data, meta }，data 为 widget[] 的 JSON 字符串。
 * 每个 widget：{ id, name, title, content, styles }，content.enabled === 0 表示隐藏。
 */
import appConfig from './appConfig'
import { themeState } from './themeStore'

// likeadmin 出厂默认素材路径（未编辑的种子装修数据均用此占位图，应视为"未配置"）
const STOCK_ASSET = '/resource/image/tenantapi/default/'

// 动画底纹 URL（CSS ::before 层处理，不应作为元素背景覆盖 ::before 动画）
const ANIM_PATTERN_URL = 'animate3.png'

/** 判断图片是否为出厂默认占位素材 */
export function isStockImage(src) {
    return typeof src === 'string' && src.includes(STOCK_ASSET)
}

/** 判断是否为动画底纹 URL（动画背景模式下应过滤，避免 cover 覆盖 ::before 层） */
function isAnimPatternUrl(src) {
    return typeof src === 'string' && src.includes(ANIM_PATTERN_URL)
}

/** 是否为图片路径/URL（含 '/'）；tn-icon 字体图标名不含 '/' 不做域名补全 */
function isImagePath(src) {
    return !!src && String(src).indexOf('/') !== -1
}

/**
 * 文件基域名：优先用后端下发的文件域名（globalData.domain，可能为独立 CDN/OSS 域），
 * 其次回退接口基址 baseUrl。统一去尾斜杠并补 https 协议。
 */
function fileBase() {
    let domain = ''
    try {
        const app = typeof getApp === 'function' ? getApp() : null
        domain = (app && app.globalData && app.globalData.domain) || ''
    } catch (e) {
        domain = ''
    }
    let base = (domain || appConfig.baseUrl || '').trim()
    base = base.replace(/\/+$/, '')
    if (base && !/^https?:\/\//.test(base)) {
        base = 'https://' + base.replace(/^\/+/, '')
    }
    return base
}

/**
 * 图片地址补全域名：
 * - 已是 http(s):// 或 // 开头的绝对地址：原样/补协议返回
 * - 相对路径（后台 material-picker 以 exclude-domain 存的是 /uploads/xxx）：拼接文件域名
 */
export function fullImage(src) {
    if (!src || typeof src !== 'string') return ''
    if (src.includes('://')) return src
    if (src.startsWith('//')) return 'https:' + src
    const base = fileBase()
    const path = src.startsWith('/') ? src : '/' + src
    return base + path
}

/**
 * 把装修链接对象 { path, name, type, query } 拼成 uni.navigateTo 可用的 url。
 * - custom 外链/中转：后台常包成 {path:'/pages/webview/webview', query:{url:'...'}}，
 *   本项目无 webview 承载页，故直接取 query.url（外链或站内路径）。
 * - mini_exam 等：真实参数在 query，拼到 path 后。
 */
export function buildLinkUrl(link) {
    if (!link || typeof link !== 'object') return ''
    const query = link.query || {}
    // query.url 优先（custom / webview 中转约定）
    if (typeof query.url === 'string' && query.url) {
        const u = query.url
        return /^https?:\/\//.test(u) || u.startsWith('/') ? u : '/' + u
    }
    let url = link.path || ''
    const pairs = Object.keys(query)
        .filter((k) => query[k] !== '' && query[k] !== undefined && query[k] !== null)
        .map((k) => `${k}=${encodeURIComponent(query[k])}`)
    if (pairs.length) {
        url += (url.includes('?') ? '&' : '?') + pairs.join('&')
    }
    return url
}

/**
 * 解析 decorate 接口返回值 → 按 widget.name 建索引的 content map。
 * 隐藏（enabled===0）的 widget 会被过滤掉。解析失败返回空对象（触发上层回退）。
 */
export function parseDecorate(res) {
    if (!res || !res.data) return {}
    let widgets = []
    try {
        widgets = typeof res.data === 'string' ? JSON.parse(res.data) : res.data
    } catch (e) {
        return {}
    }
    if (!Array.isArray(widgets)) return {}
    const map = {}
    widgets.forEach((w) => {
        if (!w || !w.name) return
        const content = w.content || {}
        if (Number(content.enabled) === 0) return
        map[w.name] = content
    })
    return map
}

/**
 * banner widget → tn-swiper 的 list 结构 [{ image, title, link }]
 * banner.content.data[] = { is_show, image, name, link }
 * 过滤隐藏项与 likeadmin 出厂默认素材（未编辑的种子数据不应覆盖真实配置）。
 */
export function mapBannerToSwiper(content) {
    const data = (content && content.data) || []
    return data
        .filter((item) => item && String(item.is_show) !== '0' && item.image && !isStockImage(item.image))
        .map((item) => ({
            image: fullImage(item.image),
            title: item.name || '',
            link: item.link || null
        }))
}

/**
 * 渐变图标色号固定映射表（tn-cool-bg-color-1~16，与 tuniao-ui theme.scss 同源）
 * 图标未显式配色时按 index 定色取渐变：小程序端与租户端预览共用此表，
 * 保证「随机渐变色」两端渲染一致（各自 Math.random 永远对不上，且重渲染会闪变）。
 * 租户端 my-service/content.vue 的 COOL_BG_ORDER 必须与此表完全一致。
 */
const COOL_BG_ORDER = [5, 12, 2, 16, 8, 11, 1, 14, 6, 9, 3, 13, 7, 10, 4, 15]

/**
 * 按 index 取固定的酷炫渐变背景类名（tn-cool-bg-color-N）
 */
export function coolBgClass(index) {
    const i = Math.max(0, Math.floor(Number(index) || 0))
    return 'tn-cool-bg-color-' + COOL_BG_ORDER[i % COOL_BG_ORDER.length]
}

/**
 * nav / my-service widget → 宫格菜单结构 [{ image, title, link }]
 * data[] = { image, name, link, is_show }（nav 项带 is_show 开关，需过滤）
 */
export function mapNavToMenu(content) {
    const data = (content && content.data) || []
    return data
        .filter((item) => {
            if (!item) return false
            if (String(item.is_show ?? '1') === '0') return false
            // 图标模式（个人中心"我的服务"）：配了字体图标即可显示
            if (item.icon) return true
            return !!item.image && !isStockImage(item.image)
        })
        .map((item) => ({
            image: item.image ? fullImage(item.image) : '',
            // 字体图标名（tn-icon-{icon}）与图标颜色，留空由上层回退主题色
            icon: item.icon || '',
            iconColor: item.icon_color || '',
            title: item.name || '',
            link: item.link || null
        }))
}

/**
 * middle-banner / user-banner widget → 单图广告结构 { image, title, link }
 * 取第一张可显示且非出厂默认的图，无图返回 null（供上层回退）。
 */
export function mapSingleBanner(content) {
    const data = (content && content.data) || []
    const first = data.find(
        (item) => item && String(item.is_show) !== '0' && item.image && !isStockImage(item.image)
    )
    if (!first) return null
    return {
        image: fullImage(first.image),
        title: first.name || '',
        link: first.link || null
    }
}

/**
 * 装修链接跳转分发（link = { path, name, type, query }）。
 * @param {Object} link 装修链接对象
 * @param {Function} [navigateFn] 站内页面跳转函数（传入可复用带防抖的 navigatorTo）；缺省用 uni.navigateTo
 */
export function navigateDecorate(link, navigateFn) {
    if (!link || typeof link !== 'object') return
    // 跳转其他小程序
    if (link.type === 'mini_program') {
        if (typeof uni.navigateToMiniProgram !== 'function') {
            uni.showToast({ title: '当前环境不支持跳转小程序', icon: 'none' })
            return
        }
        const q = link.query || {}
        const appId = link.appId || q.appId || ''
        if (!appId) {
            uni.showToast({ title: '小程序跳转配置不完整', icon: 'none' })
            return
        }
        uni.navigateToMiniProgram({
            appId,
            path: link.path || q.path || '',
            envVersion: link.env_version || q.env_version || 'release',
            fail: () => uni.showToast({ title: '无法打开该小程序', icon: 'none' })
        })
        return
    }
    const url = buildLinkUrl(link)
    if (!url) return
    // http(s) 外链：小程序无 webview 承载页时兜底为复制链接
    if (/^https?:\/\//.test(url)) {
        uni.setClipboardData({
            data: url,
            success: () => uni.showToast({ title: '链接已复制', icon: 'none' })
        })
        return
    }
    if (typeof navigateFn === 'function') {
        navigateFn(url)
    } else {
        // 后台链接可能配到未注册页面：兜底提示，避免点击后毫无反馈
        uni.navigateTo({
            url,
            fail: () => uni.showToast({ title: '页面不存在或未开放', icon: 'none' })
        })
    }
}

/**
 * api/index/config 下发的底部导航装修配置 → 小程序自绘 tabbar 统一数据结构。
 * 首页与知识点首页为两套独立配置，通过 fields 选择读取的字段名：
 *   首页：{ list: 'tabbar', style: 'style' }（默认）
 *   知识点首页：{ list: 'knowledge_tabbar', style: 'knowledge_style' }
 * 规则（混合模式不变量）：
 * - 仅保留 is_show==1 且 name/双图标/link.path 齐全的有效项；图标为出厂默认占位图的项视为无效；
 * - 有效项 < 2 时返回 null，由页面回退硬编码 tabbar，导航永不空；
 * - style 只原样透出，颜色优先级决策（主题色 > 装修色）留在消费端，避免双通道互相覆盖。
 * @returns {null|{ list: Array, style: Object }}
 */
export function mapTabbarConfig(sysConfig, fields) {
    const f = fields || {}
    const listKey = f.list || 'tabbar'
    const styleKey = f.style || 'style'
    const rawList = sysConfig && Array.isArray(sysConfig[listKey]) ? sysConfig[listKey] : []
    const list = rawList
        .filter((item) => item && Number(item.is_show) === 1)
        .map((item) => {
            const link = item.link && typeof item.link === 'object' ? item.link : null
            let path = link && typeof link.path === 'string' ? link.path.trim() : ''
            if (path && !path.startsWith('/')) path = '/' + path
            return {
                name: item.name || '',
                selected: isImagePath(item.selected) ? fullImage(item.selected) : item.selected || '',
                unselected: isImagePath(item.unselected)
                    ? fullImage(item.unselected)
                    : item.unselected || '',
                path,
                link,
                is_prominent: Number(item.is_prominent) === 1
            }
        })
        .filter(
            (item) =>
                item.name &&
                item.path &&
                item.selected &&
                item.unselected &&
                !isStockImage(item.selected) &&
                !isStockImage(item.unselected)
        )
    if (list.length < 2) return null
    const style = (sysConfig && sysConfig[styleKey]) || {}
    return { list, style }
}

/**
 * 解析 decorate 接口返回值 → 原始有序 widget 数组 [{ name, content }]（不过滤 enabled）。
 * 供 orderedSections / sectionFlags 读取“顺序 + 显隐 + 子开关”，解析失败返回 []（触发上层回退）。
 */
export function parseDecorateList(res) {
    if (!res || !res.data) return []
    let widgets = []
    try {
        widgets = typeof res.data === 'string' ? JSON.parse(res.data) : res.data
    } catch (e) {
        return []
    }
    if (!Array.isArray(widgets)) return []
    return widgets.filter((w) => w && w.name).map((w) => ({ name: w.name, content: w.content || {}, styles: w.styles || {} }))
}

// 首页已知区块的默认视觉顺序（与小程序首页 currentIndex===0 的渲染顺序一致；notice/news 为新增区块）
const HOME_SECTIONS = [
    'search',
    'notice',
    'banner',
    'nav',
    'exam-card',
    'subject-tabs',
    'stats',
    'middle-banner',
    'menu-list',
    'middle-image',
    'grid-menu',
    'news',
    'blank',
    'ad'
]

/**
 * 按装修 widget 数组顺序返回首页区块 key 序列（仅含 enabled!==0 的已知区块）。
 * - 装修为空/解析失败：返回默认全量顺序（零回退回归）；
 * - 装修里存在且 enabled!==0 的区块：按保存顺序渲染；
 * - enabled===0（隐藏）或已从数组物理删除的区块：不渲染（不再自动补回，保证删除持久生效）。
 * @returns {string[]}
 */
export function orderedSections(list) {
    if (!Array.isArray(list) || !list.length) return HOME_SECTIONS.slice()
    const ordered = []
    list.forEach((w) => {
        if (!w || !w.name) return
        const name = w.name
        if (HOME_SECTIONS.indexOf(name) === -1) return
        if (Number((w.content || {}).enabled) === 0) return
        if (ordered.indexOf(name) === -1) ordered.push(name)
    })
    return ordered
}

// 个人中心已知区块的默认视觉顺序（与改造前 user.vue 的渲染顺序一致：
// 用户信息 → 会员卡片 → 我的服务宫格 → 更多信息列表；notice/user-banner/banner 为装修新增营销位）
// 与租户端 USER_WIDGETS 默认清单同序
const USER_SECTIONS = [
    'user-info',
    'member-card',
    'notice',
    'user-banner',
    'banner',
    'my-service',
    'user-menu'
]

// 客服页已知区块默认顺序：客服页已拆为「二维码/列表/按钮」三个独立块（customer-service 为旧版整块，保留兼容），后接可选公告/轮播
// 与租户端 SERVICE_WIDGETS 默认清单同序，保证新建页开箱所见即所得
const SERVICE_SECTIONS = ['service-qrcode', 'service-list', 'service-button', 'customer-service', 'notice', 'banner']

/**
 * 按装修 widget 数组顺序返回页面区块 key 序列（个人中心/客服页公用，与首页 orderedSections 同语义）。
 * 保证「删除=物理移除且持久」与「隐藏=enabled」两条约定不互相冲突：
 * - 列表为空（整页未装修/接口失败/解析失败）：返回默认全量顺序 → 等同改造前原版渲染，零回归；
 * - 列表非空：只渲染列表中存在且 enabled!==0 的区块，按保存顺序；
 *   缺项即用户已删除，不再自动补回；enabled===0 即隐藏，也不渲染。
 * @returns {string[]}
 */
function orderSectionsBy(list, sections) {
    if (!Array.isArray(list) || !list.length) return sections.slice()
    const ordered = []
    list.forEach((w) => {
        if (!w || !w.name) return
        if (sections.indexOf(w.name) === -1) return
        if (Number((w.content || {}).enabled) === 0) return
        if (ordered.indexOf(w.name) === -1) ordered.push(w.name)
    })
    return ordered
}

/** 个人中心区块顺序（多实例 user-menu 归并为一个槽位，实例序由页面侧按数组序处理） */
export function orderedUserSections(list) {
    return orderSectionsBy(list, USER_SECTIONS)
}

/** 客服页区块顺序 */
export function orderedServiceSections(list) {
    return orderSectionsBy(list, SERVICE_SECTIONS)
}

/**
 * 客服页渲染项：[{ name, widget }]，**同名多实例不归并**（按钮/列表组件每次添加=一个独立条目）。
 * 与 orderedServiceSections 同语义但保留重复项，渲染时直接按 sec.widget 取本实例配置与 styles；
 * 整页无装修时返回默认槽位（widget=null，页面走原版回退），零回归。
 */
export function orderedServiceItems(list) {
    if (!Array.isArray(list) || !list.length) {
        return SERVICE_SECTIONS.map((name) => ({ name, widget: null }))
    }
    const items = []
    list.forEach((w) => {
        if (!w || !w.name) return
        if (SERVICE_SECTIONS.indexOf(w.name) === -1) return
        if (w.disabled === 1) return
        if (Number((w.content || {}).enabled) === 0) return
        items.push({ name: w.name, widget: w })
    })
    return items
}

/**
 * 首页各区块的显隐/子开关标志（读原始 widget 数组，可识别 enabled===0）。
 * 缺失的区块默认显示（true），保证存量租户零回归。
 * @returns {{search:boolean, searchPlaceholder:string, examCard:{show:boolean,showCountdown:boolean}, subjectTabs:boolean, stats:{show:boolean,showPrize:boolean}}}
 */
export function sectionFlags(list) {
    const arr = Array.isArray(list) ? list : []
    const find = (name) => arr.find((w) => w && w.name === name)
    const enabledOf = (name) => {
        const w = find(name)
        if (!w) return true
        return Number((w.content || {}).enabled) !== 0
    }
    const subOf = (name, key) => {
        const w = find(name)
        if (!w) return true
        const c = w.content || {}
        if (c[key] === undefined || c[key] === null) return true
        return Number(c[key]) !== 0
    }
    const sw = find('search')
    return {
        search: enabledOf('search'),
        // 搜索框占位文案（后台可配，空值由页面回退默认文案）
        searchPlaceholder: (sw && sw.content && sw.content.placeholder) || '',
        examCard: { show: enabledOf('exam-card'), showCountdown: subOf('exam-card', 'show_countdown') },
        subjectTabs: enabledOf('subject-tabs'),
        stats: { show: enabledOf('stats'), showPrize: subOf('stats', 'show_prize') }
    }
}

/**
 * 解析装修 widget 的样式模板 variant。
 * - 未配置/非法值一律回退 'default'，保证存量旧 JSON 与新版本双向兼容
 * @param {Object} content widget.content
 * @param {String[]} [allowed] 合法变体白名单
 */
export function resolveVariant(content, allowed) {
    const v =
        content && typeof content.variant === 'string' && content.variant
            ? content.variant
            : 'default'
    if (Array.isArray(allowed) && allowed.indexOf(v) === -1) return 'default'
    return v
}

/**
 * 组件 styles（租户端「边距/圆角设置」写入）→ 小程序区块外层样式对象。
 * 语义：上/下/左右为外边距 margin；上/下圆角为区块 border-radius（配 overflow 裁切）。
 * 未设置的字段默认 5px（存量页面打开即生效）；显式设为 0 则按 0。
 * @returns {Object} 可直接用于 :style 绑定
 */
export function buildSectionStyle(styles) {
    const s = styles || {}
    const pick = (k) => {
        const raw = s[k]
        return raw === undefined || raw === null || raw === '' ? 5 : Number(raw) || 0
    }
    const bottom = pick('margin_bottom')
    const x = pick('margin_x')
    const rt = pick('radius_top')
    const rb = pick('radius_bottom')
    // 微信对 :style 绑定方法返回的对象可能不生效；改为拼接成样式字符串（与已生效的 background-image 内联字符串一致）。
    // 竖向间隙只由「下边距」驱动（margin-top 恒 0），避开浏览器折叠与微信不折叠差异；首块顶部由容器 padding-top 提供
    let css = 'margin-top:0px;margin-left:' + x + 'px;margin-right:' + x + 'px;margin-bottom:' + bottom + 'px;'
    css += 'border-top-left-radius:' + rt + 'px;border-top-right-radius:' + rt + 'px;border-bottom-left-radius:' + rb + 'px;border-bottom-right-radius:' + rb + 'px;'
    if (rt || rb) css += 'overflow:hidden;'
    return css
}

/**
 * menu-list widget → 功能菜单列表结构 [{ icon, iconColor, title, desc, link }]
 * data[] = { icon(tn-icon名), icon_color, title, desc, link, is_show }；过滤隐藏项与空项。
 * link 为装修链接对象，点击走 navigateDecorate（与 onBannerClick 兼容）。
 */
export function mapMenuList(content) {
    const data = (content && content.data) || []
    return data
        .filter((item) => item && String(item.is_show ?? '1') !== '0' && (item.icon || item.title))
        .map((item) => ({
            icon: item.icon || '',
            iconColor: item.icon_color || '',
            title: item.title || '',
            desc: item.desc || '',
            link: item.link || null
        }))
}

/**
 * user-menu widget → 「更多信息」列表结构
 * [{ icon, icon_color, title, right_text, action, link, dynamic_text, group }]
 * data[] = { icon, icon_color, title, right_text, dynamic_text, action, group, need_admin, need_login, link, is_show }
 * 过滤：is_show==='0' 隐藏项；need_admin===1 且非管理员；need_login===1 且未登录（用户状态由调用方传入）。
 * @param {Object} content user-menu 的 content
 * @param {Object} [opts] { isAdmin, isLogin } 当前用户状态
 */
export function mapUserMenu(content, opts) {
    const o = opts || {}
    const data = (content && content.data) || []
    return data
        .filter((item) => {
            if (!item) return false
            if (String(item.is_show ?? '1') === '0') return false
            if (Number(item.need_admin) === 1 && !o.isAdmin) return false
            if (Number(item.need_login) === 1 && !o.isLogin) return false
            return !!(item.icon || item.title)
        })
        .map((item) => ({
            icon: item.icon || '',
            icon_color: item.icon_color || '',
            title: item.title || '',
            right_text: item.right_text || '',
            action: item.action || 'link',
            link: item.link || null,
            dynamic_text: item.dynamic_text || '',
            group: Number(item.group) || 1
        }))
}

/**
 * middle-image widget → 中部三图结构 [{ image, link }]（左一大右两小）。
 * 有效图不足 3 张返回 null，触发上层回退 imageConfig middleImageList。
 */
export function mapMiddleImage(content) {
    const data = (content && content.data) || []
    const list = data
        .filter(
            (item) =>
                item && String(item.is_show ?? '1') !== '0' && item.image && !isStockImage(item.image)
        )
        .map((item) => ({ image: fullImage(item.image), link: item.link || null }))
    return list.length >= 3 ? list.slice(0, 3) : null
}

/**
 * notice widget → 公告列表结构 [{ text, popup_content, link }]
 * data[] = { text, popup_content, link, is_show }；过滤隐藏项与空文本，无有效公告返回 []（区块不渲染）。
 */
export function mapNotice(content) {
    const data = (content && content.data) || []
    return data
        .filter((item) => item && String(item.is_show ?? '1') !== '0' && item.text)
        .map((item) => ({
            text: item.text,
            popup_content: item.popup_content || '',
            link: item.link || null
        }))
}

/**
 * grid-menu widget → 图标宫格结构 { perLine, list:[{ icon, title, link }] }。
 * list 为空时上层回退 api home_menu(menuList)。
 */
export function mapGridMenu(content) {
    const data = (content && content.data) || []
    const list = data
        .filter((item) => item && String(item.is_show ?? '1') !== '0' && (item.icon || item.title))
        .map((item) => ({ icon: item.icon || '', title: item.title || '', link: item.link || null }))
    const perLine = Number(content && content.per_line) > 0 ? Number(content.per_line) : 4
    return { perLine, list }
}

/**
 * 解析 decorate 接口返回的 meta 字段 → page-meta widget 的 content 对象。
 * meta 为 JSON 字符串或数组，结构同 data 字段中的 widget[]，找到 name==='page-meta' 的项取其 content。
 * 未配置/解析失败返回 null，由上层回退硬编码默认背景。
 * @returns {null|{ title_type, title, title_img, text_color, bg_type, bg_color, bg_image, share_enabled, share_title, share_desc, share_image }}
 */
export function parseDecorateMeta(res) {
    if (!res) return null
    let metaArr = null
    if (typeof res.meta === 'string') {
        try {
            metaArr = JSON.parse(res.meta)
        } catch (e) {
            metaArr = null
        }
    } else if (Array.isArray(res.meta)) {
        metaArr = res.meta
    }
    if (!Array.isArray(metaArr) || !metaArr.length) return null
    const pageMeta = metaArr.find((w) => w && w.name === 'page-meta')
    if (!pageMeta) return null
    const c = pageMeta.content || {}
    // bg_type 三模式：3=动画背景(默认) / 1=静态颜色 / 2=静态图片
    let bgType = Number(c.bg_type) || 3
    const isAnimated = bgType === 3
    const isBgImageMode = bgType === 2
    // 动画背景：保留 bg_color（底色）+ 可选 bg_image（覆盖图，过滤出厂 default 和 CSS 底纹）
    // 静态图片：保留 bg_image（不过滤 default）
    // 静态颜色：bg_image 没意义时才过滤 default 占位图
    let bgImage = ''
    if (isAnimated) {
        // 动画模式：过滤 CSS 底纹 URL（会覆盖 ::before 动画）和 default 占位图
        bgImage = (c.bg_image && !isStockImage(c.bg_image) && !isAnimPatternUrl(c.bg_image)) ? c.bg_image : ''
    } else if (isBgImageMode) {
        bgImage = c.bg_image || ''
    } else {
        bgImage = (c.bg_image && !isStockImage(c.bg_image)) ? c.bg_image : ''
    }
    // title_type=2（图片标题模式）时保留 title_img
    let titleType = Number(c.title_type) || 1
    const isTitleImageMode = titleType === 2
    const titleImg = isTitleImageMode
        ? (c.title_img || '')
        : ((c.title_img && !isStockImage(c.title_img)) ? c.title_img : '')
    // 静态图片模式但 bg_image 为空 → 回退为动画背景
    if (bgType === 2 && !bgImage) bgType = 3
    return {
        title_type: Number(c.title_type) || 1,
        title: c.title || '',
        title_img: titleImg,
        text_color: c.text_color || '',
        bg_type: bgType,
        bg_color: c.bg_color || (bgType === 3 ? (themeState.mainColor || '#42B476') : ''),
        bg_image: bgImage,
        animated: isAnimated,
        // 分享设置（存量数据无该字段时缺省开启，与改造前原版一致）
        share_enabled: Number(c.share_enabled) === 0 ? 0 : 1,
        share_title: c.share_title || '',
        share_desc: c.share_desc || '',
        share_image: c.share_image || ''
    }
}
