<?php
return [
    // 系统版本号（likeadmin 框架基线版本，供 /upgrade 比对用；
    // 本项目发布版本看 git tag 与 my_client1/package.json，勿在此维护）
    'version' => '1.0.5',
    'project_name' => 'exam-basic',

    // 官网
    'website' => [
        'name' => env('project.web_name', 'exam-basic'), // 网站名称
        'url' => env('project.web_url', 'localhost/'), // 网站地址
        'shop_name' => 'exam-basic', // 商城名称
        'shop_logo' => 'resource/image/common/shop_logo.png', // 商城图标
        'pc_logo' => 'resource/image/tenantapi/default/pc_logo.png', // pc_logo
        'pc_ico' => 'resource/image/tenantapi/default/web_favicon.ico', // pc_ico
        'pc_title' => 'exam-basic', // PC网站标题
        'pc_keywords' => '在线答题,后台管理系统', // PC网站关键词
        'pc_desc' => '永久免费开源的通用前后端分离管理后台系统', // PC网站描述
        'h5_favicon' => 'resource/image/tenantapi/default/web_favicon.ico', // 网站图标
    ],

    // 租户端
    'tenant' => [
        'admin_avatar' => 'resource/image/common/shop_logo.png',
        'name' => env('project.web_name', 'SaaS租户端'), // 网站名称
        'url' => env('project.web_url', 'localhost/'), // 网站地址
        'login_image' => 'resource/image/tenantapi/default/login_image.png',
        'web_logo' => 'resource/image/tenantapi/default/web_logo.jpg', // 网站logo
        'web_favicon' => 'resource/image/tenantapi/default/web_favicon.ico', // 网站图标
    ],

    // 平台端
    'platform' => [
        'admin_avatar' => 'resource/image/common/avatar.png',
        'name' => env('project.web_name', 'SaaS平台端'), // 网站名称
        'url' => env('project.web_url', 'localhost/'), // 网站地址
        'login_image' => 'resource/image/platformapi/default/login_image.png',
        'web_logo_light' => 'resource/image/platformapi/default/web_logo_light.png', // 网站logo
        'web_logo_dark' => 'resource/image/platformapi/default/web_logo_dark.png', // 网站logo
        'web_favicon' => 'resource/image/platformapi/default/web_favicon.ico', // 网站图标
    ],

    // 后台登录
    'admin_login' => [
        // 管理后台登录限制 0-不限制 1-需要限制
        'login_restrictions' => 1,
        // 限制密码错误次数
        'password_error_times' => 5,
        // 限制禁止多少分钟不能登录
        'limit_login_time' => 30,
    ],

    // 唯一标识，密码盐、路径加密等
    'unique_identification' => env('project.unique_identification', 'exam-basic'),

    // 默认密码
    'default_password' => env('project.default_password', '123456'),

    //平台端访问路径
    'http_host' => env('project.http_host', ''),

    // 小程序发布执行器：只上传已构建产物，不在服务器编译
    'mnp' => [
        'node_bin' => env('project.mnp_node_bin', '/usr/bin/node'),
        'timeout'  => (int)env('project.mnp_timeout', 900),
    ],

    // 跨域白名单：同域请求无需配置；第三方前端需把域名加入此处（'.example.com' 为后缀匹配）
    'cors' => [
        'allow_hosts' => array_filter(explode(',', (string)env('project.cors_allow_hosts', 'localhost,127.0.0.1'))),
    ],

    // 平台管理员token（登录令牌）配置
    'admin_token' => [
        'expire_duration' => 3600 * 8,//管理后台token过期时长(单位秒）
        'be_expire_duration' => 3600,//管理后台token临时过期前时长，自动续期
    ],

    // 租户后台管理员token（登录令牌）配置
    'tenant_token' => [
        'expire_duration' => 3600 * 8,//管理后台token过期时长(单位秒）
        'be_expire_duration' => 3600,//管理后台token临时过期前时长，自动续期
    ],

    // 商城用户token（登录令牌）配置
    'user_token' => [
        'expire_duration' => 3600 * 24 * 30,//用户token过期时长(单位秒）= 30天
        'be_expire_duration' => 3600 * 24 * 7,//用户token临时过期前时长，自动续期 = 7天
    ],

    // 列表页
    'lists' => [
        'page_size_max' => 25000,//列表页查询数量限制（列表页每页数量、导出每页数量）
        'page_size' => 25, //默认每页数量
    ],

    // 各种默认图片
    'default_image' => [
        'admin_avatar' => 'resource/image/common/avatar.png',
        'user_avatar' => 'static/userinfo_avatar.png',
        'qq_group' => 'resource/image/common/qq_group.png', // qq群
        'customer_service' => 'resource/image/common/customer_service.jpg', // 客服
        'menu_admin' => 'resource/image/common/menu_admin.png',// 首页快捷菜单-管理员
        'menu_role' => 'resource/image/common/menu_role.png', // 首页快捷菜单-角色
        'menu_dept' => 'resource/image/common/menu_dept.png',// 首页快捷菜单-部门
        'menu_dict' => 'resource/image/common/menu_dict.png',// 首页快捷菜单-字典
        'menu_generator' => 'resource/image/common/menu_generator.png',// 首页快捷菜单-代码生成器
        'menu_auth' => 'resource/image/common/menu_auth.png',// 首页快捷菜单-菜单权限
        'menu_web' => 'resource/image/common/menu_web.png',// 首页快捷菜单-网站信息
        'menu_file' => 'resource/image/common/menu_file.png',// 首页快捷菜单-素材中心
    ],

    // 文件上传限制 (图片)
    'file_image' => [
        'jpg', 'png', 'gif', 'jpeg', 'webp', 'ico'
    ],

    // 文件上传限制 (视频)
    'file_video' => [
        'wmv', 'avi', 'mpg', 'mpeg', '3gp', 'mov', 'mp4', 'flv', 'f4v', 'rmvb', 'mkv'
    ],

    //上传文件的格式 (文件)
    'file_file' => [
        'zip','rar','txt','pdf','doc','docx','xls','xlsx','ppt','pptx','csv','txt','ftr','7z','gz'
    ],

    // 登录设置
    'login' => [
        // 登录方式：1-账号密码登录；2-手机短信验证码登录
        'login_way' => ['1', '2'],
        // 注册强制绑定手机 0-关闭 1-开启
        'coerce_mobile' => 1,
        // 第三方授权登录 0-关闭 1-开启
        'third_auth' => 1,
        // 微信授权登录 0-关闭 1-开启
        'wechat_auth' => 1,
        // qq授权登录 0-关闭 1-开启
        'qq_auth' => 0,
        // 登录政策协议 0-关闭 1-开启
        'login_agreement' => 1,
    ],

    // 后台装修
    'decorate' => [
        // 底部导航栏样式设置
        'tabbar_style' => ['default_color' => '#999999', 'selected_color' => '#c455ff'],
    ],

    // 单租户模式：固定租户 ID（>0 生效，跳过域名解析；0 表示按域名/子域名解析多租户）
    'fixed_tenant_id' => (int)env('project.fixed_tenant_id', 1),
    // 固定租户的分表后缀；无分表留空
    'fixed_tenant_sn' => (string)env('project.fixed_tenant_sn', ''),

];
