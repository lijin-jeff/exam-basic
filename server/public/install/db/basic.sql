-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： localhost
-- 生成日期： 2025-12-26 18:44:21
-- 服务器版本： 5.7.44-log
-- PHP 版本： 7.3.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库：`jpx_basic`（开源基础版结构）
--

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_article`
--

CREATE TABLE `la_article` (
  `id` int(11) NOT NULL COMMENT '文章id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `cid` int(11) NOT NULL COMMENT '文章分类',
  `title` varchar(255) NOT NULL COMMENT '文章标题',
  `desc` varchar(255) DEFAULT '' COMMENT '简介',
  `abstract` text COMMENT '文章摘要',
  `image` varchar(128) DEFAULT NULL COMMENT '文章图片',
  `author` varchar(255) DEFAULT '' COMMENT '作者',
  `content` text COMMENT '文章内容',
  `click_virtual` int(10) DEFAULT '0' COMMENT '虚拟浏览量',
  `click_actual` int(11) DEFAULT '0' COMMENT '实际浏览量',
  `is_show` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否显示:1-是.0-否',
  `sort` int(5) DEFAULT '0' COMMENT '排序',
  `create_time` int(11) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(11) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(11) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_article_cate`
--

CREATE TABLE `la_article_cate` (
  `id` int(11) NOT NULL COMMENT '文章分类id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(90) DEFAULT NULL COMMENT '分类名称',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `is_show` tinyint(1) DEFAULT '1' COMMENT '是否显示:1-是;0-否',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章分类表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_article_collect`
--

CREATE TABLE `la_article_collect` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '用户ID',
  `article_id` int(10) NOT NULL DEFAULT '0' COMMENT '来源ID',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '收藏状态 0-未收藏 1-已收藏',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文章收藏表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_config`
--

CREATE TABLE `la_config` (
  `id` int(11) NOT NULL,
  `type` varchar(30) DEFAULT NULL COMMENT '类型',
  `name` varchar(60) NOT NULL DEFAULT '' COMMENT '名称',
  `value` text COMMENT '值',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='配置表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 替换视图以便查看 `la_data_search`
-- （参见下面的实际视图）
--
CREATE TABLE `la_data_search` (
`uid` varchar(36),
`title` varchar(255),
`image` mediumtext,
`data_type` varchar(12) DEFAULT '' COMMENT '数据类型',
`publish_time` int(11) DEFAULT '0' COMMENT '发布时间'
);

-- --------------------------------------------------------

--
-- 表的结构 `la_decorate_page`
--

CREATE TABLE `la_decorate_page` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(10) NOT NULL COMMENT '租户ID',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '10' COMMENT '页面类型 1=商城首页, 2=个人中心, 3=客服设置 4-PC首页',
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '页面名称',
  `data` text COMMENT '页面数据',
  `meta` text COMMENT '页面设置',
  `is_home` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否生效首页 0否 1是(仅type=1有意义)',
  `is_use` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否生效 0否 1是',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='装修页面配置表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_decorate_tabbar`
--

CREATE TABLE `la_decorate_tabbar` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(10) NOT NULL COMMENT '租户ID',
  `name` varchar(20) NOT NULL DEFAULT '' COMMENT '导航名称',
  `selected` varchar(200) NOT NULL DEFAULT '' COMMENT '未选图标',
  `unselected` varchar(200) NOT NULL DEFAULT '' COMMENT '已选图标',
  `link` varchar(200) DEFAULT NULL COMMENT '链接地址',
  `is_show` tinyint(255) UNSIGNED NOT NULL DEFAULT '1' COMMENT '显示状态',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='装修底部导航表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_dict_data`
--

CREATE TABLE `la_dict_data` (
  `id` int(11) NOT NULL COMMENT 'id',
  `name` varchar(255) NOT NULL COMMENT '数据名称',
  `value` varchar(255) NOT NULL COMMENT '数据值',
  `type_id` int(11) NOT NULL COMMENT '字典类型id',
  `type_value` varchar(255) NOT NULL COMMENT '字典类型',
  `sort` int(10) DEFAULT '0' COMMENT '排序值',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态 0-停用 1-正常',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='字典数据表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_dict_type`
--

CREATE TABLE `la_dict_type` (
  `id` int(11) NOT NULL COMMENT 'id',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '字典名称',
  `type` varchar(255) NOT NULL DEFAULT '' COMMENT '字典类型名称',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态 0-停用 1-正常',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `relation_config` json DEFAULT NULL COMMENT '跨字典关联配置',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='字典类型表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_file`
--

CREATE TABLE `la_file` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键ID',
  `cid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '类目ID',
  `source_id` int(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT '上传者id',
  `source` tinyint(1) NOT NULL DEFAULT '0' COMMENT '来源类型[0-后台,1-用户]',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '10' COMMENT '类型[10=图片, 20=视频]',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '文件名称',
  `uri` varchar(200) NOT NULL COMMENT '文件路径',
  `create_time` int(10) UNSIGNED DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_file_cate`
--

CREATE TABLE `la_file_cate` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键ID',
  `pid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '父级ID',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '10' COMMENT '类型[10=图片，20=视频，30=文件]',
  `name` varchar(32) NOT NULL DEFAULT '' COMMENT '分类名称',
  `create_time` int(10) UNSIGNED DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) UNSIGNED DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件分类表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_hot_search`
--

CREATE TABLE `la_hot_search` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(200) NOT NULL DEFAULT '' COMMENT '关键词',
  `sort` smallint(5) UNSIGNED NOT NULL DEFAULT '0' COMMENT '排序号',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='热门搜索表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_notice_record`
--

CREATE TABLE `la_notice_record` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户id',
  `title` varchar(50) NOT NULL DEFAULT '' COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `scene_id` int(10) UNSIGNED DEFAULT '0' COMMENT '场景',
  `read` tinyint(1) DEFAULT '0' COMMENT '已读状态;0-未读,1-已读',
  `recipient` tinyint(1) DEFAULT '0' COMMENT '通知接收对象类型;1-会员;2-商家;3-平台;4-游客(未注册用户)',
  `send_type` tinyint(1) DEFAULT '0' COMMENT '通知发送类型 1-系统通知 2-短信通知 3-微信模板 4-微信小程序',
  `notice_type` tinyint(1) DEFAULT NULL COMMENT '通知类型 1-业务通知 2-验证码',
  `extra` varchar(255) DEFAULT '' COMMENT '其他',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_notice_setting`
--

CREATE TABLE `la_notice_setting` (
  `id` int(11) NOT NULL,
  `scene_id` int(10) NOT NULL COMMENT '场景id',
  `scene_name` varchar(255) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_desc` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `recipient` tinyint(1) NOT NULL DEFAULT '1' COMMENT '接收者 1-用户 2-平台',
  `type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '通知类型: 1-业务通知 2-验证码',
  `system_notice` text COMMENT '系统通知设置',
  `sms_notice` text COMMENT '短信通知设置',
  `oa_notice` text COMMENT '公众号通知设置',
  `mnp_notice` text COMMENT '小程序通知设置',
  `support` char(10) NOT NULL DEFAULT '' COMMENT '支持的发送类型 1-系统通知 2-短信通知 3-微信模板消息 4-小程序提醒',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知设置表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_operation_log`
--

CREATE TABLE `la_operation_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL COMMENT '管理员ID',
  `admin_name` varchar(16) NOT NULL DEFAULT '' COMMENT '管理员名称',
  `account` varchar(16) NOT NULL DEFAULT '' COMMENT '管理员账号',
  `action` varchar(64) DEFAULT '' COMMENT '操作名称',
  `type` varchar(8) NOT NULL COMMENT '请求方式',
  `url` varchar(600) NOT NULL COMMENT '访问链接',
  `params` text COMMENT '请求数据',
  `result` text COMMENT '请求结果',
  `ip` varchar(39) NOT NULL DEFAULT '' COMMENT 'ip地址',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统日志表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_sms_log`
--

CREATE TABLE `la_sms_log` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `scene_id` int(11) NOT NULL COMMENT '场景id',
  `mobile` varchar(11) NOT NULL COMMENT '手机号码',
  `content` varchar(255) NOT NULL COMMENT '发送内容',
  `code` varchar(32) DEFAULT NULL COMMENT '发送关键字（注册、找回密码）',
  `is_verify` tinyint(1) DEFAULT '0' COMMENT '是否已验证；0-否；1-是',
  `check_num` int(5) DEFAULT '0' COMMENT '验证次数',
  `send_status` tinyint(1) NOT NULL COMMENT '发送状态：0-发送中；1-发送成功；2-发送失败',
  `send_time` int(10) NOT NULL COMMENT '发送时间',
  `results` text COMMENT '短信结果',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='短信记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_tenant`
--

CREATE TABLE `la_tenant` (
  `id` int(11) UNSIGNED NOT NULL COMMENT '主键',
  `sn` varchar(50) NOT NULL COMMENT '编号',
  `name` varchar(32) NOT NULL DEFAULT '' COMMENT '名称',
  `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '租户头像',
  `tel` varchar(30) DEFAULT NULL COMMENT '联系方式',
  `disable` tinyint(1) UNSIGNED DEFAULT '0' COMMENT '是否禁用：0-否；1-是；',
  `tactics` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '分表策略: [0=否, 1=是]',
  `notes` varchar(255) DEFAULT NULL COMMENT '租户备注',
  `domain_alias` varchar(255) DEFAULT NULL COMMENT '域名别名',
  `domain_alias_enable` tinyint(10) NOT NULL DEFAULT '1' COMMENT '启用域名别名：0-启用；1-禁用',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='租户表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_admin`
--

CREATE TABLE `la_tenant_admin` (
  `id` int(11) UNSIGNED NOT NULL,
  `tenant_id` int(10) NOT NULL COMMENT '租户ID',
  `root` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '是否超级管理员 0-否 1-是',
  `name` varchar(32) NOT NULL DEFAULT '' COMMENT '名称',
  `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '用户头像',
  `account` varchar(32) NOT NULL DEFAULT '' COMMENT '账号',
  `password` varchar(32) NOT NULL COMMENT '密码',
  `login_time` int(10) DEFAULT NULL COMMENT '最后登录时间',
  `login_ip` varchar(39) DEFAULT '' COMMENT '最后登录ip',
  `multipoint_login` tinyint(1) UNSIGNED DEFAULT '1' COMMENT '是否支持多处登录：1-是；0-否；',
  `disable` tinyint(1) UNSIGNED DEFAULT '0' COMMENT '是否禁用：0-否；1-是；',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='租户管理员表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_admin_dept`
--

CREATE TABLE `la_tenant_admin_dept` (
  `admin_id` int(10) NOT NULL DEFAULT '0' COMMENT '管理员id',
  `dept_id` int(10) NOT NULL DEFAULT '0' COMMENT '部门id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='部门关联表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_admin_jobs`
--

CREATE TABLE `la_tenant_admin_jobs` (
  `admin_id` int(10) NOT NULL COMMENT '管理员id',
  `jobs_id` int(10) NOT NULL COMMENT '岗位id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='岗位关联表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_admin_role`
--

CREATE TABLE `la_tenant_admin_role` (
  `admin_id` int(10) NOT NULL COMMENT '管理员id',
  `role_id` int(10) NOT NULL COMMENT '角色id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='角色关联表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_admin_session`
--

CREATE TABLE `la_tenant_admin_session` (
  `id` int(11) UNSIGNED NOT NULL,
  `admin_id` int(11) UNSIGNED NOT NULL COMMENT '租户id',
  `terminal` tinyint(1) NOT NULL DEFAULT '1' COMMENT '客户端类型：1-pc管理后台 2-mobile手机管理后台',
  `token` varchar(32) NOT NULL COMMENT '令牌',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `expire_time` int(10) NOT NULL COMMENT '到期时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员会话表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_banner`
--

CREATE TABLE `la_tenant_banner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `position` varchar(255) NOT NULL,
  `client` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_type` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='图片配置管理' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_config`
--

CREATE TABLE `la_tenant_config` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `type` varchar(30) DEFAULT NULL COMMENT '类型',
  `name` varchar(60) NOT NULL DEFAULT '' COMMENT '名称',
  `value` text COMMENT '值',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='配置表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_dept`
--

CREATE TABLE `la_tenant_dept` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(30) NOT NULL DEFAULT '' COMMENT '部门名称',
  `pid` bigint(20) NOT NULL DEFAULT '0' COMMENT '上级部门id',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `leader` varchar(64) DEFAULT NULL COMMENT '负责人',
  `mobile` varchar(16) DEFAULT NULL COMMENT '联系电话',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '部门状态（0停用 1正常）',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='租户部门表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_dict_data`
--

CREATE TABLE `la_tenant_dict_data` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(255) NOT NULL COMMENT '数据名称',
  `value` varchar(255) NOT NULL COMMENT '数据值',
  `type_id` int(11) NOT NULL COMMENT '字典类型id',
  `type_value` varchar(255) NOT NULL COMMENT '字典类型',
  `sort` int(10) DEFAULT '0' COMMENT '排序值',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态 0-停用 1-正常',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='租户字典数据表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_dict_type`
--

CREATE TABLE `la_tenant_dict_type` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '字典名称',
  `type` varchar(255) NOT NULL DEFAULT '' COMMENT '字典类型名称',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态 0-停用 1-正常',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `relation_config` json DEFAULT NULL COMMENT '跨字典关联配置',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='字典类型表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_category`
--

CREATE TABLE `la_tenant_exam_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `parent_uid` varchar(255) NOT NULL DEFAULT '0',
  `exam_time` int(10) DEFAULT NULL COMMENT '考试时间（parent_uid不存在时显示）',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `cover` text,
  `is_recommend` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `icon` varchar(36) DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库分类' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_chapter`
--

CREATE TABLE `la_tenant_exam_chapter` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `parent_uid` varchar(255) NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库章节' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_comment`
--

CREATE TABLE `la_tenant_exam_comment` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'ID',
  `type` tinyint(3) NOT NULL DEFAULT '1' COMMENT '评论类型',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '用户ID',
  `qid` varchar(36) NOT NULL DEFAULT '0' COMMENT '试题/文章ID',
  `pid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '父ID（修改为UNSIGNED，与其他ID类型保持一致）',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `content` longtext COMMENT '内容',
  `comments` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '评论数',
  `likes` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '点赞数',
  `ip` varchar(45) NOT NULL DEFAULT '' COMMENT 'IP地址（IPv6最长45字符，缩减长度）',
  `subscribe` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '订阅',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间（使用int存储时间戳，节省空间）',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '状态（用tinyint替代enum，更高效）'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='试题评论表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_comment_like`
--

CREATE TABLE `la_tenant_exam_comment_like` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT '主键ID',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户ID',
  `comment_id` bigint(20) UNSIGNED NOT NULL COMMENT '评论ID',
  `qid` varchar(36) NOT NULL DEFAULT '0' COMMENT '来源ID（试题ID/文章ID等）',
  `type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '评论类型：1=试题评论，其他=文章评论',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '点赞时间戳',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间戳',
  `ip` varchar(45) NOT NULL DEFAULT '' COMMENT 'IP地址'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='评论点赞记录表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_comment_reward`
--

CREATE TABLE `la_tenant_exam_comment_reward` (
  `id` int(11) UNSIGNED NOT NULL COMMENT '赞赏ID',
  `comment_id` int(11) UNSIGNED NOT NULL COMMENT '评论ID',
  `comment_user_id` int(11) UNSIGNED NOT NULL COMMENT '被赞赏者用户ID(评论作者)',
  `user_id` int(11) UNSIGNED NOT NULL COMMENT '赞赏者用户ID',
  `tenant_id` int(11) UNSIGNED NOT NULL DEFAULT '1' COMMENT '租户ID',
  `qid` int(11) UNSIGNED NOT NULL COMMENT '关联ID(试题ID或文章ID)',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '1' COMMENT '赞赏类型: 1-试题评论 2-文章评论',
  `integral` int(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT '赞赏积分数量',
  `remark` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '赞赏留言',
  `create_time` int(11) UNSIGNED NOT NULL COMMENT '赞赏时间',
  `update_time` int(11) UNSIGNED DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(11) UNSIGNED DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='评论赞赏表';

-- --------------------------------------------------------


-- --------------------------------------------------------


-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_examination`
--

CREATE TABLE `la_tenant_exam_examination` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT '自增主键',
  `uid` varchar(36) NOT NULL COMMENT '唯一标识',
  `library_category_uid` varchar(36)  COMMENT '题库分类唯一标识',
  `library_uid` varchar(36)  COMMENT '题库唯一标识',
  `title` varchar(255) NOT NULL COMMENT '考试标题',
  `score` decimal(6,2) UNSIGNED NOT NULL DEFAULT '60.00' COMMENT '及格分数',
  `content` text COMMENT '考试内容',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '排序权重',
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '1' COMMENT '是否显示(1:显示,0:隐藏)',
  `create_time` int(10) UNSIGNED NOT NULL COMMENT '创建时间戳',
  `update_time` int(10) UNSIGNED NOT NULL COMMENT '更新时间戳',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间戳(软删除)',
  `admin_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建管理员ID',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '租户ID',
  `start_time` datetime NOT NULL COMMENT '开始时间',
  `end_time` datetime NOT NULL COMMENT '结束时间',
  `privilege` tinyint(4) NOT NULL COMMENT '权限(1:公开,2:私有)',
  `exam_time` time NOT NULL COMMENT '考试时长',
  `exam_submit_type` tinyint(3) UNSIGNED NOT NULL DEFAULT '0' COMMENT '答题次数类型',
  `submit_count_value` tinyint(4) NOT NULL COMMENT '答题次数值',
  `login_style` tinyint(3) UNSIGNED NOT NULL COMMENT '登录方式',
  `paper_uid` varchar(36) DEFAULT NULL COMMENT '试卷UID',
  `image` varchar(500) NOT NULL COMMENT '图片地址'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='考试管理' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_examination_history`
--

CREATE TABLE `la_tenant_exam_examination_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `questions_type` tinyint(3) NOT NULL DEFAULT '1' COMMENT '做题类型',
  `is_answer_revealed` tinyint(3) UNSIGNED NOT NULL DEFAULT '0' COMMENT '提交时是否已查看答案/背题：1是',
  `user_score` decimal(6,2) UNSIGNED NOT NULL DEFAULT '1.00' COMMENT '答题得分',
  `user_integral` decimal(6,2) NOT NULL DEFAULT '1.00' COMMENT '答题积分',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  `practice_duration` int(10) UNSIGNED DEFAULT NULL COMMENT '练习时长（秒）',
  `create_time` bigint(13) UNSIGNED DEFAULT NULL COMMENT '创建时间（13位时间戳）',
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `paper_uid` varchar(36) NOT NULL COMMENT '试卷/章节uid',
  `examination_uid` varchar(36) NOT NULL COMMENT '考试/模考/题库uid',
  `title` varchar(255) NOT NULL COMMENT '标题',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid',
  `paper_score` decimal(10,2) NOT NULL COMMENT '试卷总分',
  `submit_time` bigint(13) UNSIGNED DEFAULT NULL COMMENT '提交时间（13位时间戳）',
  `paper_time` time NOT NULL COMMENT '试卷时间',
  `options_count` int(11) NOT NULL COMMENT '答题总数',
  `options` json DEFAULT NULL COMMENT '答题详情（JSON格式，包含题目uid、用户答案、是否正确等）',
  `error_count` int(11) NOT NULL COMMENT '错误题数',
  `correct_count` int(11) NOT NULL COMMENT '正确题数',
  `error_option_uid` json NOT NULL COMMENT '错误试题选项',
  `correct_option_uid` json NOT NULL COMMENT '正确试题选项',
  `basic_score` decimal(10,2) NOT NULL COMMENT '考试及格分数',
  `start_time` datetime DEFAULT NULL COMMENT '考试开始时间',
  `end_time` datetime DEFAULT NULL COMMENT '考试结束时间',
  `is_rand` tinyint(4) NOT NULL DEFAULT '2' COMMENT '随机状态 1 是 2 否',
  `total_count` int(10) UNSIGNED DEFAULT '0' COMMENT '总题数',
  `answered_count` int(10) UNSIGNED DEFAULT '0' COMMENT '已答题数',
  `accuracy_rate` decimal(5,2) DEFAULT '0.00' COMMENT '正确率（%）'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='做题记录' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_help`
--

CREATE TABLE `la_tenant_exam_help` (
  `id` int(11) NOT NULL COMMENT '帮助中心id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `title` varchar(255) NOT NULL COMMENT '帮助中心标题',
  `image` varchar(128) DEFAULT NULL COMMENT '帮助中心图片',
  `author` varchar(255) DEFAULT '' COMMENT '作者',
  `content` text COMMENT '帮助中心内容',
  `click_virtual` int(10) DEFAULT '0' COMMENT '虚拟浏览量',
  `click_actual` int(11) DEFAULT '0' COMMENT '实际浏览量',
  `is_show` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否显示:1-是.0-否',
  `sort` int(5) DEFAULT '0' COMMENT '排序',
  `create_time` int(11) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(11) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(11) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='帮助中心表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_knowledge`
--

CREATE TABLE `la_tenant_exam_knowledge` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `content` text COMMENT '知识点内容',
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `parent_uid` varchar(255) NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `chapter_uid` varchar(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库章节知识点' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_label`
--

CREATE TABLE `la_tenant_exam_label` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库标签' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_library`
--

CREATE TABLE `la_tenant_exam_library` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `image` text,
  `remark` text NOT NULL,
  `category_uid` varchar(36) NOT NULL DEFAULT '',
  `author` varchar(20) NOT NULL DEFAULT 'exam-basic',
  `free_state` varchar(36) NOT NULL DEFAULT '2',
  `money` decimal(10,2) UNSIGNED DEFAULT '0.00',
  `discount` decimal(10,2) DEFAULT '0.00',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `year` int(10) UNSIGNED DEFAULT '0',
  `recommend_state` tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  `hot_state` tinyint(3) UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_mock_examination`
--

CREATE TABLE `la_tenant_exam_mock_examination` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT '主键ID',
  `uid` varchar(36) NOT NULL COMMENT '考试记录唯一标识',
  `questions_type` tinyint(3) NOT NULL DEFAULT '1' COMMENT '考试类型',
  `user_score` decimal(6,2) UNSIGNED NOT NULL DEFAULT '1.00' COMMENT '答题得分',
  `paper_score` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '试卷积分',
  `score` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '及格分数',
  `create_time` int(10) UNSIGNED NOT NULL COMMENT '创建时间戳',
  `update_time` int(10) UNSIGNED NOT NULL COMMENT '更新时间戳',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间戳（软删除）',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '租户ID',
  `exam_time` time NOT NULL COMMENT '考试时间',
  `exam_submit_time` time NOT NULL DEFAULT '00:00:00' COMMENT '答题时间',
  `option_type` tinyint(3) UNSIGNED NOT NULL COMMENT '选项打乱模式 1-随机 2-顺序',
  `checkbox_type` tinyint(3) UNSIGNED NOT NULL DEFAULT '2' COMMENT '多选试题模式 1-全部答对得分 2-答对即可得分',
  `option_type_config` json NOT NULL COMMENT '题型配置',
  `options` json DEFAULT NULL COMMENT '提交试题选项',
  `error_option` json DEFAULT NULL COMMENT '错题选项',
  `correct_option` json DEFAULT NULL COMMENT '正确选项',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '正确题数',
  `error_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '错误题数',
  `library_uid` varchar(36) NOT NULL COMMENT '题库唯一标识',
  `user_uid` varchar(36) NOT NULL COMMENT '用户唯一标识',
  `priority_wrong` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '错题优先(0-关闭,1-开启)',
  `priority_unattempted` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '未做题优先(0-关闭,1-开启)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='模拟考试' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_other_settings`
--

CREATE TABLE `la_tenant_exam_other_settings` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(10) NOT NULL DEFAULT '0',
  `customer_qrcode` text COMMENT '客服二维码容',
  `customer_wechat` varchar(120) DEFAULT NULL COMMENT '客服微信',
  `customer_mobile` varchar(16) DEFAULT NULL COMMENT '客服电话',
  `copyright` varchar(250) DEFAULT NULL COMMENT '版权信息',
  `customer_name` varchar(36) DEFAULT NULL COMMENT '客服名称',
  `customer_company` varchar(56) DEFAULT NULL COMMENT '客服所在公司',
  `customer_position` varchar(56) DEFAULT NULL COMMENT '客服岗位',
  `template_id` varchar(150) DEFAULT NULL,
  `adConfig` tinyint(3) NOT NULL DEFAULT '1' COMMENT '免广告设置。1-会员免广告，2-全部用户免广告',
  `member_settings` json DEFAULT NULL COMMENT '会员设置',
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='基础设置';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_paper`
--

CREATE TABLE `la_tenant_exam_paper` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `paper_type` tinyint(1) UNSIGNED NOT NULL DEFAULT '1' COMMENT '试卷类型：1-模拟考试 2-历年真题',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `is_rand` tinyint(3) UNSIGNED NOT NULL DEFAULT '1' COMMENT '是否随机打乱 1 是 2 否',
  `image` varchar(255) NOT NULL COMMENT '试卷封面',
  `option_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '试题总数',
  `option_score` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '试题总分',
  `option_config` json DEFAULT NULL COMMENT '选项配置，各种题型数量和分数',
  `option_content` json DEFAULT NULL COMMENT '各种题型选项和答案',
  `remark` text COMMENT '试卷描述'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='试卷管理' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question`
--

CREATE TABLE `la_tenant_exam_question` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `library_uid` varchar(36) DEFAULT NULL COMMENT '题库uid',
  `title` text NOT NULL,
  `option` json DEFAULT NULL COMMENT '选项列表（JSON数组）',
  `integral` decimal(6,2) UNSIGNED NOT NULL DEFAULT '1.00' COMMENT '积分',
  `score` decimal(6,2) UNSIGNED NOT NULL DEFAULT '2.00' COMMENT '分值',
  `answer` json DEFAULT NULL COMMENT '正确答案（JSON数组，如["A","B"]）',
  `analysis` text,
  `commentaries` text,
  `exam_type` tinyint(3) UNSIGNED NOT NULL DEFAULT '1' COMMENT '试题题型',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `level` tinyint(3) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `chapter_uid` varchar(128) DEFAULT NULL COMMENT '章节id',
  `knowledge_uid` varchar(128) DEFAULT NULL COMMENT '知识点uid',
  `total_attempts` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总做题人次',
  `total_correct` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总正确次数',
  `like_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '点赞总数',
  `collect_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '收藏总数',
  `easy_mistakes` text COMMENT '易错项',
  `label_uid` varchar(128) DEFAULT NULL COMMENT '标签uid',
  `answer_str` varchar(50) DEFAULT NULL COMMENT '答案字符串（如"A,B"，冗余字段便于展示）',
  `correct_attempts` int(10) UNSIGNED DEFAULT '0' COMMENT '答对次数',
  `accuracy_rate` decimal(5,2) DEFAULT '0.00' COMMENT '正确率（%）',
  `avg_time_spent` int(10) UNSIGNED DEFAULT '0' COMMENT '平均答题时间（秒）'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库试题' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question_collection`
--

CREATE TABLE `la_tenant_exam_question_collection` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL COMMENT '题库 uid',
  `question_uid` varchar(36) NOT NULL COMMENT '题库试题 uid',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '用户ID',
  `exam_type` int(11) DEFAULT NULL COMMENT '题型ID',
  `exam_type_name` varchar(32) NOT NULL DEFAULT '1' COMMENT '题型名称',
  `chapter_uid` varchar(36) DEFAULT NULL COMMENT '章节ID',
  `title` varchar(255) DEFAULT NULL COMMENT '题目标题',
  `level` tinyint(4) DEFAULT NULL COMMENT '题目难度（1-简单，2-中等，3-困难）',
  `score` decimal(10,2) DEFAULT NULL COMMENT '题目分值',
  `correct_answer` text COMMENT '正确答案'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='试题收藏' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question_corrections`
--

CREATE TABLE `la_tenant_exam_question_corrections` (
  `id` int(11) NOT NULL COMMENT '序号',
  `tenant_id` int(10) NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL COMMENT '题库 uid',
  `question_uid` varchar(50) NOT NULL COMMENT '题目ID',
  `question_name` varchar(255) NOT NULL COMMENT '题目名称',
  `exam_type` tinyint(3) NOT NULL DEFAULT '1',
  `correction_type` json NOT NULL COMMENT '纠错类型',
  `correction_reason` text NOT NULL COMMENT '纠错原因',
  `correction_image` varchar(256) DEFAULT NULL COMMENT '纠错图片',
  `user_id` varchar(50) NOT NULL COMMENT '用户ID',
  `user_nickname` varchar(100) NOT NULL COMMENT '用户昵称',
  `platform_feedback` text DEFAULT NULL COMMENT '平台反馈',
  `feedback_time` datetime DEFAULT NULL COMMENT '反馈时间',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '提交时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题目纠错信息表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question_error`
--

CREATE TABLE `la_tenant_exam_question_error` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL COMMENT '题库 uid',
  `question_uid` varchar(36) NOT NULL COMMENT '题库试题 uid',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid',
  `eliminated_status` tinyint(4) DEFAULT '0' COMMENT '消灭状态：0-未消灭，1-已消灭',
  `eliminated_at` datetime DEFAULT NULL COMMENT '消灭时间',
  `eliminated_by` varchar(20) DEFAULT 'manual' COMMENT '消灭方式：manual-手动，auto-自动',
  `questions_type` int(11) DEFAULT NULL COMMENT '做题类型',
  `exam_type` int(11) DEFAULT NULL COMMENT '题型ID',
  `chapter_uid` varchar(36) DEFAULT NULL COMMENT '章节ID',
  `title` varchar(255) DEFAULT NULL COMMENT '题目标题',
  `level` tinyint(4) DEFAULT NULL COMMENT '题目难度（1-简单，2-中等，3-困难）',
  `score` decimal(10,2) DEFAULT NULL COMMENT '题目分值',
  `user_answer` text COMMENT '用户答案',
  `correct_answer` text COMMENT '正确答案',
  `practice_mode` int(11) DEFAULT NULL COMMENT '练习模式',
  `examination_uid` varchar(36) DEFAULT NULL COMMENT '关联考试ID',
  `error_count` int(10) UNSIGNED DEFAULT '1' COMMENT '错误次数',
  `is_high_frequency` tinyint(4) DEFAULT '0' COMMENT '是否高频错题：0-否，1-是',
  `correct_count` int(10) UNSIGNED DEFAULT '0' COMMENT '正确次数'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='错题表' ROW_FORMAT=DYNAMIC;

--
-- 索引 `la_tenant_exam_question_error`
--
ALTER TABLE `la_tenant_exam_question_error`
  ADD INDEX `idx_user_question` (`user_uid`, `question_uid`),
  ADD INDEX `idx_user_high_frequency` (`user_uid`, `is_high_frequency`);

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question_error_eliminate_log`
--

CREATE TABLE `la_tenant_exam_question_error_eliminate_log` (
  `id` int(11) NOT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL,
  `question_error_uid` bigint(20) UNSIGNED NOT NULL COMMENT '错题唯一标识（关联la_tenant_exam_library_remove的id）',
  `user_uid` varchar(32) NOT NULL COMMENT '用户唯一标识',
  `old_status` tinyint(4) NOT NULL COMMENT '旧状态',
  `new_status` tinyint(4) NOT NULL COMMENT '新状态',
  `create_time` datetime NOT NULL COMMENT '操作时间',
  `eliminated_by` varchar(20) NOT NULL COMMENT '操作方式',
  `ip` varchar(45) DEFAULT NULL COMMENT '操作IP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='错题消灭状态变更日志';

-- --------------------------------------------------------

--
-- 替换视图以便查看 `la_tenant_exam_question_error_stats`
-- （参见下面的实际视图）
--
CREATE TABLE `la_tenant_exam_question_error_stats` (
);

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_question_like`
--

CREATE TABLE `la_tenant_exam_question_like` (
  `id` int(10) UNSIGNED NOT NULL,
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `library_uid` varchar(36) NOT NULL COMMENT '题库 uid',
  `question_uid` varchar(36) NOT NULL COMMENT '题库试题 uid',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '用户ID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库试题点赞' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_ranking_daily`
--

CREATE TABLE `la_tenant_exam_ranking_daily` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '自增ID',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户ID',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '当日答对题数',
  `total_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '当日答题总数',
  `accuracy` decimal(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '当日正确率(%)',
  `integral` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '当日获得积分',
  `ranking` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '当日排名',
  `create_date` date NOT NULL COMMENT '统计日期(YYYY-MM-DD)',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '软删除时间(NULL表示未删除)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='每日答题排行榜';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_ranking_monthly`
--

CREATE TABLE `la_tenant_exam_ranking_monthly` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '自增ID',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户ID',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本月答对题数',
  `total_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本月答题总数',
  `accuracy` decimal(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '本月正确率(%)',
  `integral` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本月获得积分',
  `ranking` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本月排名',
  `month` tinyint(3) UNSIGNED NOT NULL COMMENT '月份(1-12)',
  `year` smallint(5) UNSIGNED NOT NULL COMMENT '年份',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '软删除时间(NULL表示未删除)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='每月答题排行榜表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_ranking_settings`
--

CREATE TABLE `la_tenant_exam_ranking_settings` (
  `id` int(11) NOT NULL COMMENT '自增ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `ranking_type` varchar(50) NOT NULL DEFAULT 'total' COMMENT '排行榜类型：day(日榜)、week(周榜)、month(月榜)、total(总榜)',
  `display_top_count` int(11) NOT NULL DEFAULT '30' COMMENT '排行榜展示的前N名数量',
  `ranking_dimension` varchar(50) NOT NULL DEFAULT 'correct_count' COMMENT '显示维度：correct_count(答对题数)、total_count(答题总数)、accuracy(正确率)、integral(积分)',
  `reset_time_day` varchar(50) DEFAULT NULL COMMENT '日榜重置时间，格式：固定值''00:00:00''；',
  `reset_time_week` varchar(50) DEFAULT NULL COMMENT '周榜重置时间，格式：周榜-''1''表示周一；',
  `reset_time_month` varchar(50) DEFAULT NULL COMMENT '月榜重置时间，格式：月榜-''1''表示每月1日；',
  `reset_time_total` varchar(50) DEFAULT NULL COMMENT '总榜重置时间，格式：总榜-固定值''0''',
  `reward_rule` varchar(100) DEFAULT '' COMMENT '奖励规则类型：integral(积分奖励)',
  `integral_count_day` varchar(60) DEFAULT '0' COMMENT '日榜奖励积分配置，格式：1|5,2|3,3|2',
  `integral_count_week` varchar(60) DEFAULT '0' COMMENT '周榜奖励积分配置，格式：1|15,2|13,3|12',
  `integral_count_month` varchar(60) DEFAULT '0' COMMENT '月榜奖励积分配置，格式：1|30,2|25,3|20',
  `integral_count_total` varchar(60) DEFAULT '0' COMMENT '总榜奖励积分配置，格式：1|500,2|300,3|200',
  `is_show` tinyint(1) NOT NULL DEFAULT '1' COMMENT '排行榜是否启用：1(启用)、0(禁用)',
  `desc` text COMMENT '排行榜说明',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='排行榜设置表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_ranking_total`
--

CREATE TABLE `la_tenant_exam_ranking_total` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '自增ID',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户ID',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总答对题数',
  `total_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总答题总数',
  `accuracy` decimal(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '总正确率(%)',
  `integral` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总获得积分',
  `ranking` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总排名',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '软删除时间(NULL表示未删除)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='总答题排行榜表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_ranking_weekly`
--

CREATE TABLE `la_tenant_exam_ranking_weekly` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '自增ID',
  `tenant_id` int(10) UNSIGNED NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户ID',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本周答对题数',
  `total_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本周答题总数',
  `accuracy` decimal(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '本周正确率(%)',
  `integral` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本周获得积分',
  `ranking` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '本周排名',
  `week_start_date` date NOT NULL COMMENT '本周开始日期',
  `week_end_date` date NOT NULL COMMENT '本周结束日期',
  `week_number` tinyint(3) UNSIGNED NOT NULL COMMENT '周数(1-53)',
  `year` smallint(5) UNSIGNED NOT NULL COMMENT '年份',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '软删除时间(NULL表示未删除)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='每周答题排行榜表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_exam_record`
--

CREATE TABLE `la_tenant_exam_record` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT '主键',
  `uid` varchar(36) NOT NULL,
  `questions_type` int(10) NOT NULL COMMENT '做题类型：1章节练习、2试卷考试、3每日一练、4举一反三、5错题练习、6收藏题库',
  `user_score` decimal(6,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '答题得分',
  `paper_score` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '做题积分',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `exam_time` time NOT NULL COMMENT '考试时间',
  `exam_submit_time` time NOT NULL DEFAULT '00:00:00' COMMENT '答题时间',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '正确题数',
  `error_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '错误题数',
  `library_uid` varchar(36) NOT NULL COMMENT '题库 uid',
  `question_uid` varchar(36) NOT NULL COMMENT '题库试题 uid',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='做题记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_file`
--

CREATE TABLE `la_tenant_file` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `cid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '类目ID',
  `source_id` int(11) UNSIGNED NOT NULL DEFAULT '0' COMMENT '上传者id',
  `source` tinyint(1) NOT NULL DEFAULT '0' COMMENT '来源类型[0-后台,1-用户]',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '10' COMMENT '类型[10=图片, 20=视频]',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '文件名称',
  `uri` varchar(200) NOT NULL COMMENT '文件路径',
  `create_time` int(10) UNSIGNED DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_file_cate`
--

CREATE TABLE `la_tenant_file_cate` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `pid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '父级ID',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '10' COMMENT '类型[10=图片，20=视频，30=文件]',
  `name` varchar(32) NOT NULL DEFAULT '' COMMENT '分类名称',
  `create_time` int(10) UNSIGNED DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) UNSIGNED DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='文件分类表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_integral_settings`
--

CREATE TABLE `la_tenant_integral_settings` (
  `id` int(11) NOT NULL COMMENT '主键ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `integral_text_custom` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '积分文字自定义，不超过3个汉字（utf8mb4编码，每个汉字占3个字符长度）',
  `user_integral_rule` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT '用户积分使用规则，可存储较长的文本说明',
  `daily_integral_limit` int(10) NOT NULL DEFAULT '0' COMMENT '每日答题积分上限，0代表无上限',
  `integral_count_rule` tinyint(3) NOT NULL DEFAULT '1' COMMENT '填空题、案例题积分计算规则',
  `login_integral` int(10) NOT NULL DEFAULT '0' COMMENT '登录赠送积分，0表示不赠送',
  `invite_user_integral` int(10) NOT NULL DEFAULT '0' COMMENT '邀请新用户注册赠送积分，0表示不赠送',
  `subscribe_integral` int(10) NOT NULL DEFAULT '0' COMMENT '会员订阅赠送积分，0表示不赠送',
  `share_integral` int(10) NOT NULL DEFAULT '0' COMMENT '分享给好友获得积分，0表示不赠送',
  `download_integral` int(10) NOT NULL DEFAULT '0' COMMENT '下载资源消耗积分，0表示不消耗',
  `register_integral` int(10) NOT NULL DEFAULT '0' COMMENT '注册赠送积分，0表示不赠送',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='积分设置数据表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_jobs`
--

CREATE TABLE `la_tenant_jobs` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(50) NOT NULL COMMENT '岗位名称',
  `code` varchar(64) NOT NULL COMMENT '岗位编码',
  `sort` int(11) DEFAULT '0' COMMENT '显示顺序',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态（0停用 1正常）',
  `remark` varchar(500) DEFAULT NULL COMMENT '备注',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '修改时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='岗位表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_notice_record`
--

CREATE TABLE `la_tenant_notice_record` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT '用户id',
  `title` varchar(50) NOT NULL DEFAULT '' COMMENT '标题',
  `content` text NOT NULL COMMENT '内容',
  `scene_id` int(10) UNSIGNED DEFAULT '0' COMMENT '场景',
  `read` tinyint(1) DEFAULT '0' COMMENT '已读状态;0-未读,1-已读',
  `recipient` tinyint(1) DEFAULT '0' COMMENT '通知接收对象类型;1-会员;2-商家;3-平台;4-游客(未注册用户)',
  `send_type` tinyint(1) DEFAULT '0' COMMENT '通知发送类型 1-系统通知 2-短信通知 3-微信模板 4-微信小程序',
  `notice_type` tinyint(1) DEFAULT NULL COMMENT '通知类型 1-业务通知 2-验证码',
  `extra` varchar(255) DEFAULT '' COMMENT '其他',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_notice_setting`
--

CREATE TABLE `la_tenant_notice_setting` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `scene_id` int(10) NOT NULL COMMENT '场景id',
  `scene_name` varchar(255) NOT NULL DEFAULT '' COMMENT '场景名称',
  `scene_desc` varchar(255) NOT NULL DEFAULT '' COMMENT '场景描述',
  `recipient` tinyint(1) NOT NULL DEFAULT '1' COMMENT '接收者 1-用户 2-平台',
  `type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '通知类型: 1-业务通知 2-验证码',
  `system_notice` text COMMENT '系统通知设置',
  `sms_notice` text COMMENT '短信通知设置',
  `oa_notice` text COMMENT '公众号通知设置',
  `mnp_notice` text COMMENT '小程序通知设置',
  `support` char(10) NOT NULL DEFAULT '' COMMENT '支持的发送类型 1-系统通知 2-短信通知 3-微信模板消息 4-小程序提醒',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='通知设置表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
--


-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_resource`
--

CREATE TABLE `la_tenant_resource` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `image` text,
  `remark` text NOT NULL,
  `category_uid` varchar(36) NOT NULL,
  `exam_category_uid` varchar(36) NOT NULL COMMENT '题库分类uid',
  `author` varchar(20) NOT NULL DEFAULT '平台',
  `free_state` varchar(36) NOT NULL DEFAULT '2',
  `money` decimal(10,2) UNSIGNED DEFAULT '0.00',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `year` int(10) UNSIGNED DEFAULT '0',
  `file_url` varchar(1000) NOT NULL COMMENT '资源链接',
  `view_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '查询量',
  `download_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '下载量'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='题库' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_resource_category`
--

CREATE TABLE `la_tenant_resource_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uid` varchar(36) NOT NULL,
  `title` varchar(32) NOT NULL,
  `is_show` tinyint(3) UNSIGNED NOT NULL DEFAULT '2',
  `sort` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `parent_uid` varchar(255) NOT NULL DEFAULT '0',
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `image` text,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='资源分类' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_resource_collect`
--

CREATE TABLE `la_tenant_resource_collect` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `create_time` int(10) UNSIGNED NOT NULL,
  `update_time` int(10) UNSIGNED NOT NULL,
  `delete_time` int(10) UNSIGNED DEFAULT NULL,
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `user_uid` varchar(36) NOT NULL COMMENT '用户 uid',
  `resource_uid` varchar(36) NOT NULL COMMENT '资源 uid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='资源收藏' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_sms_log`
--

CREATE TABLE `la_tenant_sms_log` (
  `id` int(11) NOT NULL COMMENT 'id',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `scene_id` int(11) NOT NULL COMMENT '场景id',
  `mobile` varchar(11) NOT NULL COMMENT '手机号码',
  `content` varchar(255) NOT NULL COMMENT '发送内容',
  `code` varchar(32) DEFAULT NULL COMMENT '发送关键字（注册、找回密码）',
  `is_verify` tinyint(1) DEFAULT '0' COMMENT '是否已验证；0-否；1-是',
  `check_num` int(5) DEFAULT '0' COMMENT '验证次数',
  `send_status` tinyint(1) NOT NULL COMMENT '发送状态：0-发送中；1-发送成功；2-发送失败',
  `send_time` int(10) NOT NULL COMMENT '发送时间',
  `results` text COMMENT '短信结果',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='租户短信记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_system_menu`
--

CREATE TABLE `la_tenant_system_menu` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `pid` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '上级菜单',
  `type` char(2) NOT NULL DEFAULT '' COMMENT '权限类型: M=目录，C=菜单，A=按钮',
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '菜单名称',
  `icon` varchar(100) DEFAULT '' COMMENT '菜单图标',
  `sort` smallint(5) UNSIGNED NOT NULL DEFAULT '0' COMMENT '菜单排序',
  `perms` varchar(100) NOT NULL DEFAULT '' COMMENT '权限标识',
  `paths` varchar(100) NOT NULL DEFAULT '' COMMENT '路由地址',
  `component` varchar(200) NOT NULL DEFAULT '' COMMENT '前端组件',
  `selected` varchar(200) NOT NULL DEFAULT '' COMMENT '选中路径',
  `params` varchar(200) NOT NULL DEFAULT '' COMMENT '路由参数',
  `is_cache` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '是否缓存: 0=否, 1=是',
  `is_show` tinyint(1) UNSIGNED NOT NULL DEFAULT '1' COMMENT '是否显示: 0=否, 1=是',
  `is_disable` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '是否禁用: 0=否, 1=是',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统菜单表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_system_role`
--

CREATE TABLE `la_tenant_system_role` (
  `id` int(11) UNSIGNED NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `name` varchar(16) NOT NULL DEFAULT '' COMMENT '名称',
  `desc` varchar(128) CHARACTER SET utf8 NOT NULL DEFAULT '' COMMENT '描述',
  `sort` int(11) DEFAULT '0' COMMENT '排序',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='角色表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_system_role_menu`
--

CREATE TABLE `la_tenant_system_role_menu` (
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '角色ID',
  `menu_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '菜单ID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='角色菜单关系表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_user_chapter_statistics`
--

CREATE TABLE `la_tenant_user_chapter_statistics` (
  `id` bigint(20) UNSIGNED NOT NULL COMMENT '主键ID',
  `uid` varchar(36) NOT NULL COMMENT '统计记录唯一标识',
  `tenant_id` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '租户ID',
  `user_uid` int(10) NOT NULL COMMENT '用户UID',
  `library_uid` varchar(36) NOT NULL COMMENT '题库UID',
  `chapter_uid` varchar(36) NOT NULL COMMENT '章节UID',
  `total_questions` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '章节题目总数',
  `attempted_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '已答题目数',
  `correct_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '正确题目数',
  `wrong_count` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '错误题目数',
  `accuracy_rate` decimal(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT '正确率（百分比）',
  `total_time_spent` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '总答题用时（秒）',
  `last_practice_time` int(10) UNSIGNED DEFAULT NULL COMMENT '最后练习时间',
  `first_practice_time` int(10) UNSIGNED DEFAULT NULL COMMENT '首次练习时间',
  `create_time` int(10) UNSIGNED NOT NULL COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL COMMENT '更新时间',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户章节做题统计表' ROW_FORMAT=DYNAMIC;

--
-- 触发器 `la_tenant_user_chapter_statistics`
--
DELIMITER $$
CREATE TRIGGER `update_accuracy_rate_before_insert` BEFORE INSERT ON `la_tenant_user_chapter_statistics` FOR EACH ROW BEGIN
  IF NEW.attempted_count > 0 THEN
    SET NEW.accuracy_rate = ROUND((NEW.correct_count / NEW.attempted_count) * 100, 2);
  ELSE
    SET NEW.accuracy_rate = 0.00;
  END IF;
  
  SET NEW.wrong_count = GREATEST(NEW.attempted_count - NEW.correct_count, 0);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_accuracy_rate_before_update` BEFORE UPDATE ON `la_tenant_user_chapter_statistics` FOR EACH ROW BEGIN
  -- 核心：计算正确率（防除零错误，保留2位小数）
  IF NEW.attempted_count > 0 THEN
    SET NEW.accuracy_rate = ROUND((NEW.correct_count / NEW.attempted_count) * 100, 2);
  ELSE
    SET NEW.accuracy_rate = 0.00;
  END IF;
  
  -- 关键优化：错误题数强制非负（避免数据异常导致负数）
  SET NEW.wrong_count = GREATEST(NEW.attempted_count - NEW.correct_count, 0);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_user_exam_progress`
--

CREATE TABLE `la_tenant_user_exam_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT '用户ID',
  `library_uid` varchar(50) NOT NULL COMMENT '题库UID',
  `questions_type` tinyint(4) NOT NULL COMMENT '练习类型',
  `chapter_uid` varchar(50) DEFAULT NULL COMMENT '章节UID',
  `progress_data` json NOT NULL COMMENT '进度数据（题目列表、当前索引、模式等）',
  `current_index` int(11) DEFAULT '0' COMMENT '当前题目索引',
  `answered_count` int(11) DEFAULT '0' COMMENT '已答题数',
  `elapsed_time` int(11) DEFAULT '0' COMMENT '已用时间（秒）',
  `updated_at` bigint(13) UNSIGNED DEFAULT NULL COMMENT '更新时间',
  `created_at` bigint(13) UNSIGNED DEFAULT NULL COMMENT '创建时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户答题进度表';

-- --------------------------------------------------------

--
-- 表的结构 `la_tenant_user_integral_log`
--

CREATE TABLE `la_tenant_user_integral_log` (
  `id` int(11) UNSIGNED NOT NULL COMMENT '主键ID',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `user_id` int(11) NOT NULL COMMENT '用户ID',
  `action` tinyint(1) NOT NULL DEFAULT '0' COMMENT '动作 1-增加 2-减少',
  `change_amount` decimal(10,2) NOT NULL COMMENT '变动数量',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `extra` json DEFAULT NULL COMMENT '预留扩展字段',
  `create_time` int(10) NOT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间',
  `title` varchar(255) NOT NULL COMMENT '积分名称',
  `change_type` tinyint(3) UNSIGNED NOT NULL DEFAULT '0' COMMENT '变动类型 1-新用户注册 2-用户答题',
  `action_type` tinyint(3) UNSIGNED NOT NULL DEFAULT '2' COMMENT '操作类型 1-平台操作 2-用户操作'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户账户变动记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_user`
--

CREATE TABLE `la_user` (
  `id` int(10) UNSIGNED NOT NULL COMMENT '主键',
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `sn` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '编号',
  `avatar` varchar(200) NOT NULL DEFAULT '' COMMENT '头像',
  `real_name` varchar(32) NOT NULL DEFAULT '' COMMENT '真实姓名',
  `nickname` varchar(32) NOT NULL DEFAULT '' COMMENT '用户昵称',
  `account` varchar(32) NOT NULL DEFAULT '' COMMENT '用户账号',
  `password` varchar(32) NOT NULL DEFAULT '' COMMENT '用户密码',
  `mobile` varchar(32) NOT NULL DEFAULT '' COMMENT '用户电话',
  `sex` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '用户性别: [0=保密, 1=男, 2=女]',
  `channel` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '注册渠道: [1-微信小程序 2-微信公众号 3-手机H5 4-电脑PC 5-苹果APP 6-安卓APP]',
  `is_disable` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '是否禁用: [0=否, 1=是]',
  `login_ip` varchar(200) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `login_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '最后登录时间',
  `is_new_user` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否是新注册用户: [1-是, 0-否]',
  `user_money` decimal(10,2) UNSIGNED DEFAULT '0.00' COMMENT '用户余额',
  `total_recharge_amount` decimal(10,2) UNSIGNED DEFAULT '0.00' COMMENT '累计充值',
  `create_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '更新时间',
  `delete_time` int(10) UNSIGNED DEFAULT NULL COMMENT '删除时间',
  `remark` varchar(255) NOT NULL DEFAULT '这家伙很懒，什么都没留下' COMMENT '用户备注',
  `integral` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '用户积分',
  `vip_state` tinyint(1) NOT NULL DEFAULT '1' COMMENT '会员状态: [1-未激活, 2-已过期, 3-已激活]',
  `vip_endTime` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT '会员到期时间',
  `auto_eliminate_threshold` int(10) UNSIGNED DEFAULT '2' COMMENT '自动消灭错题阈值：1-答对1次自动消灭，2-答对2次自动消灭'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_user_account_log`
--

CREATE TABLE `la_user_account_log` (
  `id` int(11) UNSIGNED NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `sn` varchar(32) NOT NULL DEFAULT '' COMMENT '流水号',
  `user_id` int(11) NOT NULL COMMENT '用户id',
  `change_object` tinyint(1) NOT NULL DEFAULT '0' COMMENT '变动对象',
  `change_type` smallint(5) NOT NULL COMMENT '变动类型',
  `action` tinyint(1) NOT NULL DEFAULT '0' COMMENT '动作 1-增加 2-减少',
  `change_amount` decimal(10,2) NOT NULL COMMENT '变动数量',
  `left_amount` decimal(10,2) NOT NULL DEFAULT '100.00' COMMENT '变动后数量',
  `source_sn` varchar(255) DEFAULT NULL COMMENT '关联单号',
  `remark` varchar(255) DEFAULT '' COMMENT '备注',
  `extra` text COMMENT '预留扩展字段',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(10) DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户账户变动记录表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_user_auth`
--

CREATE TABLE `la_user_auth` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `user_id` int(11) NOT NULL COMMENT '用户id',
  `openid` varchar(128) NOT NULL COMMENT '微信openid',
  `unionid` varchar(128) DEFAULT '' COMMENT '微信unionid',
  `terminal` tinyint(1) NOT NULL DEFAULT '1' COMMENT '客户端类型：1-微信小程序；2-微信公众号；3-手机H5；4-电脑PC；5-苹果APP；6-安卓APP',
  `create_time` int(10) DEFAULT NULL COMMENT '创建时间',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户授权表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 表的结构 `la_user_message`
--

CREATE TABLE `la_user_message` (
  `id` int(11) UNSIGNED NOT NULL COMMENT '消息ID',
  `user_id` int(11) UNSIGNED NOT NULL COMMENT '接收用户ID',
  `type` tinyint(2) UNSIGNED NOT NULL DEFAULT '1' COMMENT '消息类型: 1-评论回复 2-评论点赞 3-评论赞赏 4-系统通知',
  `sub_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '子类型: article_comment-文章评论 question_comment-试题评论 integral_change-积分变化 vip_remind-会员提醒 vip_change-会员变更 weekly_summary-每周总结 resource_add-资料添加 article_add-文章添加 question_add-试题添加',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT '消息标题',
  `content` text COLLATE utf8mb4_unicode_ci COMMENT '消息内容',
  `extra` text COLLATE utf8mb4_unicode_ci COMMENT '扩展数据(JSON格式): 包含发送者信息、相关内容ID等',
  `is_read` tinyint(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '是否已读: 0-未读 1-已读',
  `read_time` int(11) DEFAULT NULL COMMENT '阅读时间',
  `create_time` int(11) UNSIGNED NOT NULL COMMENT '创建时间',
  `update_time` int(11) UNSIGNED DEFAULT NULL COMMENT '更新时间',
  `delete_time` int(11) UNSIGNED DEFAULT NULL COMMENT '删除时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户消息通知表';

-- --------------------------------------------------------

--
-- 表的结构 `la_user_session`
--

CREATE TABLE `la_user_session` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '租户ID',
  `user_id` int(11) NOT NULL COMMENT '用户id',
  `terminal` tinyint(1) NOT NULL DEFAULT '1' COMMENT '客户端类型：1-微信小程序；2-微信公众号；3-手机H5；4-电脑PC；5-苹果APP；6-安卓APP',
  `token` varchar(32) NOT NULL COMMENT '令牌',
  `update_time` int(10) DEFAULT NULL COMMENT '更新时间',
  `expire_time` int(10) NOT NULL COMMENT '到期时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户会话表' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- 视图结构 `la_data_search`
--
DROP TABLE IF EXISTS `la_data_search`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `la_data_search`  AS SELECT `v_src`.`uid` AS `uid`, `v_src`.`title` AS `title`, `v_src`.`image` AS `image`, `v_src`.`data_type` AS `data_type`, `v_src`.`publish_time` AS `publish_time` FROM (select `la_article`.`id` AS `uid`,`la_article`.`title` AS `title`,`la_article`.`image` AS `image`,'article' AS `data_type`,`la_article`.`create_time` AS `publish_time` from `la_article` where (isnull(`la_article`.`delete_time`) and (`la_article`.`is_show` = 1)) union all select `la_tenant_exam_library`.`uid` AS `uid`,`la_tenant_exam_library`.`title` AS `title`,`la_tenant_exam_library`.`image` AS `image`,'exam_library' AS `data_type`,`la_tenant_exam_library`.`create_time` AS `publish_time` from `la_tenant_exam_library` where (isnull(`la_tenant_exam_library`.`delete_time`) and (`la_tenant_exam_library`.`is_show` = 1)) union all select `la_tenant_resource`.`uid` AS `uid`,`la_tenant_resource`.`title` AS `title`,`la_tenant_resource`.`image` AS `image`,'resource' AS `data_type`,`la_tenant_resource`.`create_time` AS `publish_time` from `la_tenant_resource` where (isnull(`la_tenant_resource`.`delete_time`) and (`la_tenant_resource`.`is_show` = 1))) AS `v_src` ;

-- --------------------------------------------------------

--
-- 视图结构 `la_tenant_exam_question_error_stats`
--
DROP TABLE IF EXISTS `la_tenant_exam_question_error_stats`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `la_tenant_exam_question_error_stats`  AS SELECT 
    q.library_uid AS library_uid, 
    q.user_uid AS user_uid, 
    count(q.id) AS total_errors, 
    sum((case when (q.eliminated_status = 1) then 1 else 0 end)) AS eliminated_errors, 
    round(((sum((case when (q.eliminated_status = 1) then 1 else 0 end)) / count(q.id)) * 100),2) AS elimination_rate, 
    COALESCE((SELECT SUM(attempted_count) FROM la_tenant_user_chapter_statistics s 
              WHERE s.user_uid = q.user_uid AND s.library_uid = q.library_uid 
              GROUP BY s.user_uid, s.library_uid), 0) AS total_answers 
FROM `la_tenant_exam_question_error` q 
GROUP BY q.library_uid, q.user_uid ;

--
-- 转储表的索引
--

--
--

--
--

--
--

--
--

--
--

--
-- 表的索引 `la_article`
--
ALTER TABLE `la_article`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_article_cate`
--
ALTER TABLE `la_article_cate`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_article_collect`
--
ALTER TABLE `la_article_collect`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_config`
--
ALTER TABLE `la_config`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
-- 表的索引 `la_decorate_page`
--
ALTER TABLE `la_decorate_page`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `idx_type_use` (`type`,`is_use`);

--
-- 表的索引 `la_decorate_tabbar`
--
ALTER TABLE `la_decorate_tabbar`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
-- 表的索引 `la_dict_data`
--
ALTER TABLE `la_dict_data`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_dict_type`
--
ALTER TABLE `la_dict_type`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_file`
--
ALTER TABLE `la_file`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_file_cate`
--
ALTER TABLE `la_file_cate`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
-- 表的索引 `la_hot_search`
--
ALTER TABLE `la_hot_search`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
-- 表的索引 `la_notice_record`
--
ALTER TABLE `la_notice_record`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_notice_setting`
--
ALTER TABLE `la_notice_setting`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
-- 表的索引 `la_operation_log`
--
ALTER TABLE `la_operation_log`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
--

--
--

--
--

--
-- 表的索引 `la_sms_log`
--
ALTER TABLE `la_sms_log`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
--

--
-- 表的索引 `la_tenant`
--
ALTER TABLE `la_tenant`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_admin`
--
ALTER TABLE `la_tenant_admin`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_admin_dept`
--
ALTER TABLE `la_tenant_admin_dept`
  ADD PRIMARY KEY (`admin_id`,`dept_id`) USING BTREE;

--
-- 表的索引 `la_tenant_admin_jobs`
--
ALTER TABLE `la_tenant_admin_jobs`
  ADD PRIMARY KEY (`admin_id`,`jobs_id`) USING BTREE;

--
-- 表的索引 `la_tenant_admin_role`
--
ALTER TABLE `la_tenant_admin_role`
  ADD PRIMARY KEY (`admin_id`,`role_id`) USING BTREE;

--
-- 表的索引 `la_tenant_admin_session`
--
ALTER TABLE `la_tenant_admin_session`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `admin_id_client` (`admin_id`,`terminal`) USING BTREE COMMENT '一个用户在一个终端只有一个token',
  ADD UNIQUE KEY `token` (`token`) USING BTREE COMMENT 'token是唯一的';

--
-- 表的索引 `la_tenant_banner`
--
ALTER TABLE `la_tenant_banner`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE;

--
-- 表的索引 `la_tenant_config`
--
ALTER TABLE `la_tenant_config`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_dept`
--
ALTER TABLE `la_tenant_dept`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_dict_data`
--
ALTER TABLE `la_tenant_dict_data`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_dict_type`
--
ALTER TABLE `la_tenant_dict_type`
  ADD PRIMARY KEY (`id`);

--
--

--
--

--
--

--
-- 表的索引 `la_tenant_exam_category`
--
ALTER TABLE `la_tenant_exam_category`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE;

--
-- 表的索引 `la_tenant_exam_chapter`
--
ALTER TABLE `la_tenant_exam_chapter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE;

--
-- 表的索引 `la_tenant_exam_comment`
--
ALTER TABLE `la_tenant_exam_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_qid_pid` (`qid`,`pid`) USING BTREE,
  ADD KEY `idx_user_id` (`user_id`) USING BTREE,
  ADD KEY `idx_createtime` (`create_time`) USING BTREE,
  ADD KEY `idx_status_deletetime` (`status`,`delete_time`),
  ADD KEY `idx_tenant_id` (`tenant_id`);

--
-- 表的索引 `la_tenant_exam_comment_like`
--
ALTER TABLE `la_tenant_exam_comment_like`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_comment` (`user_id`,`comment_id`),
  ADD KEY `idx_tenant_id` (`tenant_id`),
  ADD KEY `idx_comment_id` (`comment_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_qid_type` (`qid`,`type`),
  ADD KEY `idx_create_time` (`create_time`) COMMENT '点赞时间索引';

--
-- 表的索引 `la_tenant_exam_comment_reward`
--
ALTER TABLE `la_tenant_exam_comment_reward`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_comment_id` (`comment_id`),
  ADD KEY `idx_comment_user_id` (`comment_user_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_tenant_id` (`tenant_id`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- 表的索引 `la_tenant_exam_diyfields`
--
ALTER TABLE `la_tenant_exam_diyfields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_diyform_id` (`diyform_id`) USING BTREE,
  ADD KEY `idx_diyform` (`diyform`) USING BTREE,
  ADD KEY `idx_status` (`status`) USING BTREE;

--
-- 表的索引 `la_tenant_exam_diyform`
--
ALTER TABLE `la_tenant_exam_diyform`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`) USING BTREE,
  ADD KEY `idx_createtime` (`create_time`) USING BTREE,
  ADD KEY `idx_tenant_id` (`tenant_id`);

--
-- 表的索引 `la_tenant_exam_diyform_cewshi`
--
ALTER TABLE `la_tenant_exam_diyform_cewshi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tenant_user` (`tenant_id`,`user_id`),
  ADD KEY `idx_tenant_create` (`tenant_id`,`create_time`),
  ADD KEY `idx_status_create` (`status`,`create_time`);

--
-- 表的索引 `la_tenant_exam_diyform_dierge`
--
ALTER TABLE `la_tenant_exam_diyform_dierge`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tenant_id` (`tenant_id`),
  ADD KEY `idx_tenant_create` (`tenant_id`,`create_time`),
  ADD KEY `idx_status_create` (`status`,`create_time`);

--
-- 表的索引 `la_tenant_exam_diyform_qq3`
--
ALTER TABLE `la_tenant_exam_diyform_qq3`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tenant_user` (`tenant_id`,`user_id`),
  ADD KEY `idx_tenant_create` (`tenant_id`,`create_time`),
  ADD KEY `idx_status_create` (`status`,`create_time`);

--
-- 表的索引 `la_tenant_exam_examination`
--
ALTER TABLE `la_tenant_exam_examination`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_uid` (`uid`),
  ADD KEY `idx_tenant_id` (`tenant_id`),
  ADD KEY `idx_create_time` (`create_time`),
  ADD KEY `idx_start_end_time` (`start_time`,`end_time`),
  ADD KEY `idx_paper_uid` (`paper_uid`),
  ADD KEY `idx_delete_time` (`delete_time`);

--
-- 表的索引 `la_tenant_exam_examination_history`
--
ALTER TABLE `la_tenant_exam_examination_history`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE,
  ADD KEY `idx_tenant_time_stat` (`tenant_id`,`create_time`,`delete_time`),
  ADD KEY `idx_tenant_user_time` (`tenant_id`,`user_uid`,`create_time`),
  ADD KEY `idx_user_submit` (`user_uid`,`submit_time`),
  ADD KEY `idx_questions_type` (`questions_type`);

--
-- 表的索引 `la_tenant_exam_help`
--
ALTER TABLE `la_tenant_exam_help`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `la_tenant_exam_knowledge`
--
ALTER TABLE `la_tenant_exam_knowledge`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `la_tenant_exam_label`
--
ALTER TABLE `la_tenant_exam_label`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `la_tenant_exam_library`
--
ALTER TABLE `la_tenant_exam_library`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE,
  ADD KEY `cate_uid` (`category_uid`) USING BTREE;

--
-- 表的索引 `la_tenant_exam_mock_examination`
--
ALTER TABLE `la_tenant_exam_mock_examination`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_uid` (`uid`),
  ADD KEY `idx_tenant_user` (`tenant_id`,`user_uid`),
  ADD KEY `idx_question_uid` (`question_uid`),
  ADD KEY `idx_delete_time` (`delete_time`);

--
-- 表的索引 `la_tenant_exam_other_settings`
--
ALTER TABLE `la_tenant_exam_other_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- 表的索引 `la_tenant_exam_paper`
--
ALTER TABLE `la_tenant_exam_paper`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tenant` (`tenant_id`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- 表的索引 `la_tenant_exam_question`
--
ALTER TABLE `la_tenant_exam_question`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE,
  ADD KEY `idx_statistics` (`total_attempts`,`total_correct`),
  ADD KEY `idx_exam_type` (`exam_type`),
  ADD KEY `idx_level` (`level`),
  ADD KEY `idx_accuracy` (`accuracy_rate`);

--
-- 表的索引 `la_tenant_exam_question_collection`
--
ALTER TABLE `la_tenant_exam_question_collection`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uk_user_question_collect` (`user_uid`,`question_uid`,`tenant_id`) COMMENT '用户题目收藏唯一索引，防止重复收藏',
  ADD KEY `library_uid` (`library_uid`,`user_uid`),
  ADD KEY `idx_question_uid_collect` (`question_uid`) COMMENT '题目ID索引，用于查询收藏用户列表',
  ADD KEY `idx_create_time_collect` (`create_time`) COMMENT '收藏时间索引';

--
-- 表的索引 `la_tenant_exam_question_corrections`
--
ALTER TABLE `la_tenant_exam_question_corrections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_question_id` (`question_uid`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- 表的索引 `la_tenant_exam_question_error`
--
ALTER TABLE `la_tenant_exam_question_error`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `library_uid` (`library_uid`,`user_uid`),
  ADD KEY `idx_questions_type` (`questions_type`),
  ADD KEY `idx_exam_type` (`exam_type`),
  ADD KEY `idx_chapter_uid` (`chapter_uid`),
  ADD KEY `idx_level` (`level`);

--
-- 表的索引 `la_tenant_exam_question_error_eliminate_log`
--
ALTER TABLE `la_tenant_exam_question_error_eliminate_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_error_uid` (`question_error_uid`);

--
-- 表的索引 `la_tenant_exam_question_like`
--
ALTER TABLE `la_tenant_exam_question_like`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_question` (`user_uid`,`question_uid`,`tenant_id`) COMMENT '用户题目唯一索引，防止重复点赞',
  ADD KEY `idx_question_uid` (`question_uid`) COMMENT '题目ID索引，用于查询点赞用户列表',
  ADD KEY `idx_create_time` (`create_time`) COMMENT '点赞时间索引';

--
-- 表的索引 `la_tenant_exam_ranking_daily`
--
ALTER TABLE `la_tenant_exam_ranking_daily`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_user_date` (`tenant_id`,`user_id`,`create_date`),
  ADD KEY `idx_tenant_date_ranking` (`tenant_id`,`create_date`,`ranking`),
  ADD KEY `idx_tenant_date_correct` (`tenant_id`,`create_date`,`correct_count`,`total_count`),
  ADD KEY `idx_date_ranking` (`create_date`,`ranking`);

--
-- 表的索引 `la_tenant_exam_ranking_monthly`
--
ALTER TABLE `la_tenant_exam_ranking_monthly`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_user_year_month` (`tenant_id`,`user_id`,`year`,`month`),
  ADD KEY `idx_tenant_year_month_ranking` (`tenant_id`,`year`,`month`,`ranking`),
  ADD KEY `idx_tenant_year_month_correct` (`tenant_id`,`year`,`month`,`correct_count`,`total_count`),
  ADD KEY `idx_year_month_ranking` (`year`,`month`,`ranking`);

--
-- 表的索引 `la_tenant_exam_ranking_settings`
--
ALTER TABLE `la_tenant_exam_ranking_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_type` (`tenant_id`,`ranking_type`);

--
-- 表的索引 `la_tenant_exam_ranking_total`
--
ALTER TABLE `la_tenant_exam_ranking_total`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_user` (`tenant_id`,`user_id`),
  ADD KEY `idx_tenant_ranking` (`tenant_id`,`ranking`),
  ADD KEY `idx_tenant_correct` (`tenant_id`,`correct_count`,`total_count`);

--
-- 表的索引 `la_tenant_exam_ranking_weekly`
--
ALTER TABLE `la_tenant_exam_ranking_weekly`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_user_year_week` (`tenant_id`,`user_id`,`year`,`week_number`),
  ADD KEY `idx_tenant_year_week_ranking` (`tenant_id`,`year`,`week_number`,`ranking`),
  ADD KEY `idx_tenant_year_week_correct` (`tenant_id`,`year`,`week_number`,`correct_count`,`total_count`),
  ADD KEY `idx_year_week_ranking` (`year`,`week_number`,`ranking`);

--
-- 表的索引 `la_tenant_exam_record`
--
ALTER TABLE `la_tenant_exam_record`
  ADD PRIMARY KEY (`id`);

--
--

--
-- 表的索引 `la_tenant_file`
--
ALTER TABLE `la_tenant_file`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_file_cate`
--
ALTER TABLE `la_tenant_file_cate`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_integral_settings`
--
ALTER TABLE `la_tenant_integral_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tenant_id` (`tenant_id`) COMMENT '租户ID唯一索引，确保每个租户只有一条设置记录',
  ADD KEY `idx_updated_at` (`update_time`) COMMENT '更新时间索引，方便按更新时间查询';

--
-- 表的索引 `la_tenant_jobs`
--
ALTER TABLE `la_tenant_jobs`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_notice_record`
--
ALTER TABLE `la_tenant_notice_record`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_notice_setting`
--
ALTER TABLE `la_tenant_notice_setting`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
--

--
--

--
-- 表的索引 `la_tenant_resource`
--
ALTER TABLE `la_tenant_resource`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE,
  ADD KEY `cate_uid` (`category_uid`) USING BTREE;

--
-- 表的索引 `la_tenant_resource_category`
--
ALTER TABLE `la_tenant_resource_category`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uid` (`uid`) USING BTREE;

--
-- 表的索引 `la_tenant_resource_collect`
--
ALTER TABLE `la_tenant_resource_collect`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `idx_ur` (`user_uid`,`resource_uid`) USING BTREE;

--
-- 表的索引 `la_tenant_sms_log`
--
ALTER TABLE `la_tenant_sms_log`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_system_menu`
--
ALTER TABLE `la_tenant_system_menu`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_system_role`
--
ALTER TABLE `la_tenant_system_role`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_tenant_system_role_menu`
--
ALTER TABLE `la_tenant_system_role_menu`
  ADD PRIMARY KEY (`role_id`,`menu_id`) USING BTREE;

--
-- 表的索引 `la_tenant_user_chapter_statistics`
--
ALTER TABLE `la_tenant_user_chapter_statistics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_chapter` (`user_uid`,`chapter_uid`,`library_uid`,`tenant_id`) COMMENT '用户章节唯一索引',
  ADD KEY `idx_user_uid` (`user_uid`) COMMENT '用户索引',
  ADD KEY `idx_chapter_uid` (`chapter_uid`) COMMENT '章节索引',
  ADD KEY `idx_library_uid` (`library_uid`) COMMENT '题库索引',
  ADD KEY `idx_tenant_id` (`tenant_id`) COMMENT '租户索引',
  ADD KEY `idx_last_practice_time` (`last_practice_time`) COMMENT '最后练习时间索引',
  ADD KEY `idx_composite` (`tenant_id`,`library_uid`,`user_uid`) COMMENT '复合索引用于常见查询';

--
-- 表的索引 `la_tenant_user_exam_progress`
--
ALTER TABLE `la_tenant_user_exam_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_library` (`user_id`,`library_uid`,`questions_type`),
  ADD KEY `idx_updated` (`updated_at`);

--
-- 表的索引 `la_tenant_user_integral_log`
--
ALTER TABLE `la_tenant_user_integral_log`
  ADD PRIMARY KEY (`id`) COMMENT '主键索引',
  ADD KEY `idx_tenant_user` (`tenant_id`,`user_id`) COMMENT '租户+用户联合索引，优化查询用户积分记录',
  ADD KEY `idx_create_time` (`create_time`) COMMENT '创建时间索引，优化时间范围查询',
  ADD KEY `idx_tenant_delete` (`tenant_id`,`delete_time`) COMMENT '租户+删除状态索引，优化租户维度的有效记录查询';

--
-- 表的索引 `la_user`
--
ALTER TABLE `la_user`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `sn` (`sn`) USING BTREE COMMENT '编号唯一',
  ADD UNIQUE KEY `account` (`account`) USING BTREE COMMENT '账号唯一';

--
-- 表的索引 `la_user_account_log`
--
ALTER TABLE `la_user_account_log`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- 表的索引 `la_user_auth`
--
ALTER TABLE `la_user_auth`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `openid` (`openid`) USING BTREE;

--
-- 表的索引 `la_user_message`
--
ALTER TABLE `la_user_message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_create_time` (`create_time`);

--
-- 表的索引 `la_user_session`
--
ALTER TABLE `la_user_session`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `admin_id_client` (`user_id`,`terminal`) USING BTREE COMMENT '一个用户在一个终端只有一个token',
  ADD UNIQUE KEY `token` (`token`) USING BTREE COMMENT 'token是唯一的';

--
-- 在导出的表使用AUTO_INCREMENT
--

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_article`
--
ALTER TABLE `la_article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '文章id';

--
-- 使用表AUTO_INCREMENT `la_article_cate`
--
ALTER TABLE `la_article_cate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '文章分类id';

--
-- 使用表AUTO_INCREMENT `la_article_collect`
--
ALTER TABLE `la_article_collect`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_config`
--
ALTER TABLE `la_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
--

--
-- 使用表AUTO_INCREMENT `la_decorate_page`
--
ALTER TABLE `la_decorate_page`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_decorate_tabbar`
--
ALTER TABLE `la_decorate_tabbar`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_dict_data`
--
ALTER TABLE `la_dict_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_dict_type`
--
ALTER TABLE `la_dict_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_file`
--
ALTER TABLE `la_file`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_file_cate`
--
ALTER TABLE `la_file_cate`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_hot_search`
--
ALTER TABLE `la_hot_search`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_notice_record`
--
ALTER TABLE `la_notice_record`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID';

--
-- 使用表AUTO_INCREMENT `la_notice_setting`
--
ALTER TABLE `la_notice_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
--

--
-- 使用表AUTO_INCREMENT `la_operation_log`
--
ALTER TABLE `la_operation_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
--

--
--

--
--

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_sms_log`
--
ALTER TABLE `la_sms_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_tenant`
--
ALTER TABLE `la_tenant`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_tenant_admin`
--
ALTER TABLE `la_tenant_admin`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_admin_session`
--
ALTER TABLE `la_tenant_admin_session`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_banner`
--
ALTER TABLE `la_tenant_banner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_config`
--
ALTER TABLE `la_tenant_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_dept`
--
ALTER TABLE `la_tenant_dept`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_tenant_dict_data`
--
ALTER TABLE `la_tenant_dict_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_tenant_dict_type`
--
ALTER TABLE `la_tenant_dict_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
--

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_category`
--
ALTER TABLE `la_tenant_exam_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_chapter`
--
ALTER TABLE `la_tenant_exam_chapter`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_comment`
--
ALTER TABLE `la_tenant_exam_comment`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_comment_like`
--
ALTER TABLE `la_tenant_exam_comment_like`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_comment_reward`
--
ALTER TABLE `la_tenant_exam_comment_reward`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '赞赏ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_diyfields`
--
ALTER TABLE `la_tenant_exam_diyfields`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_diyform`
--
ALTER TABLE `la_tenant_exam_diyform`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_diyform_cewshi`
--
ALTER TABLE `la_tenant_exam_diyform_cewshi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_diyform_dierge`
--
ALTER TABLE `la_tenant_exam_diyform_dierge`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_diyform_qq3`
--
ALTER TABLE `la_tenant_exam_diyform_qq3`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_examination`
--
ALTER TABLE `la_tenant_exam_examination`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增主键';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_examination_history`
--
ALTER TABLE `la_tenant_exam_examination_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_help`
--
ALTER TABLE `la_tenant_exam_help`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '帮助中心id';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_knowledge`
--
ALTER TABLE `la_tenant_exam_knowledge`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_label`
--
ALTER TABLE `la_tenant_exam_label`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_library`
--
ALTER TABLE `la_tenant_exam_library`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_mock_examination`
--
ALTER TABLE `la_tenant_exam_mock_examination`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_other_settings`
--
ALTER TABLE `la_tenant_exam_other_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_paper`
--
ALTER TABLE `la_tenant_exam_paper`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question`
--
ALTER TABLE `la_tenant_exam_question`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question_collection`
--
ALTER TABLE `la_tenant_exam_question_collection`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question_corrections`
--
ALTER TABLE `la_tenant_exam_question_corrections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '序号';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question_error`
--
ALTER TABLE `la_tenant_exam_question_error`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question_error_eliminate_log`
--
ALTER TABLE `la_tenant_exam_question_error_eliminate_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_question_like`
--
ALTER TABLE `la_tenant_exam_question_like`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_ranking_daily`
--
ALTER TABLE `la_tenant_exam_ranking_daily`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_ranking_monthly`
--
ALTER TABLE `la_tenant_exam_ranking_monthly`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_ranking_settings`
--
ALTER TABLE `la_tenant_exam_ranking_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_ranking_total`
--
ALTER TABLE `la_tenant_exam_ranking_total`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_ranking_weekly`
--
ALTER TABLE `la_tenant_exam_ranking_weekly`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '自增ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_exam_record`
--
ALTER TABLE `la_tenant_exam_record`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
--

--
-- 使用表AUTO_INCREMENT `la_tenant_file`
--
ALTER TABLE `la_tenant_file`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_file_cate`
--
ALTER TABLE `la_tenant_file_cate`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_integral_settings`
--
ALTER TABLE `la_tenant_integral_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_jobs`
--
ALTER TABLE `la_tenant_jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_tenant_notice_record`
--
ALTER TABLE `la_tenant_notice_record`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_notice_setting`
--
ALTER TABLE `la_tenant_notice_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
--

--
--

--
-- 使用表AUTO_INCREMENT `la_tenant_resource`
--
ALTER TABLE `la_tenant_resource`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_resource_category`
--
ALTER TABLE `la_tenant_resource_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_resource_collect`
--
ALTER TABLE `la_tenant_resource_collect`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_sms_log`
--
ALTER TABLE `la_tenant_sms_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id';

--
-- 使用表AUTO_INCREMENT `la_tenant_system_menu`
--
ALTER TABLE `la_tenant_system_menu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_tenant_system_role`
--
ALTER TABLE `la_tenant_system_role`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_user_chapter_statistics`
--
ALTER TABLE `la_tenant_user_chapter_statistics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_tenant_user_exam_progress`
--
ALTER TABLE `la_tenant_user_exam_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_tenant_user_integral_log`
--
ALTER TABLE `la_tenant_user_integral_log`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID';

--
-- 使用表AUTO_INCREMENT `la_user`
--
ALTER TABLE `la_user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键';

--
-- 使用表AUTO_INCREMENT `la_user_account_log`
--
ALTER TABLE `la_user_account_log`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_user_auth`
--
ALTER TABLE `la_user_auth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 使用表AUTO_INCREMENT `la_user_message`
--
ALTER TABLE `la_user_message`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '消息ID';

--
-- 使用表AUTO_INCREMENT `la_user_session`
--
ALTER TABLE `la_user_session`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- 限制导出的表
--

--
--

--
--

--
-- 限制表 `la_tenant_exam_question_error_eliminate_log`
--
ALTER TABLE `la_tenant_exam_question_error_eliminate_log`
  ADD CONSTRAINT `la_tenant_exam_question_error_eliminate_log_ibfk_1` FOREIGN KEY (`question_error_uid`) REFERENCES `la_tenant_exam_question_error` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

--
-- 开源基础版种子数据（单租户 tenant_id=1）
--
INSERT INTO `la_tenant` (`sn`, `name`, `avatar`, `disable`, `tactics`, `domain_alias`, `domain_alias_enable`, `create_time`, `update_time`) VALUES
('', '演示租户', '', 0, 0, '', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- menu / dict / decorate seeds (tenant_id=1, exported from production)
-- seed data: la_tenant_system_menu (190 rows)
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (179,1,0,'M','权限管理','el-icon-Lock',300,'','permission','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (180,1,0,'C','工作台','el-icon-Monitor',1000,'workbench/index','workbench','workbench/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (181,1,0,'M','组织管理','el-icon-OfficeBuilding',400,'','organization','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (182,1,0,'M','系统设置','el-icon-Setting',200,'','setting','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (183,1,0,'M','渠道设置','el-icon-Message',500,'','channel','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (187,1,0,'M','应用管理','el-icon-Postcard',800,'','app','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (189,1,179,'C','菜单','el-icon-Operation',100,'auth.menu/lists','menu','permission/menu/index','','',1,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (190,1,179,'C','管理员','local-icon-shouyiren',80,'auth.admin/lists','admin','permission/admin/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (191,1,179,'C','角色','el-icon-Female',90,'auth.role/lists','role','permission/role/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (192,1,189,'A','新增','',1,'auth.menu/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (193,1,189,'A','编辑','',1,'auth.menu/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (194,1,189,'A','删除','',1,'auth.menu/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (195,1,189,'A','详情','',0,'auth.menu/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (196,1,190,'A','新增','',1,'auth.admin/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (197,1,190,'A','编辑','',1,'auth.admin/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (198,1,190,'A','删除','',1,'auth.admin/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (199,1,190,'A','详情','',0,'auth.admin/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (200,1,191,'A','新增','',1,'auth.role/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (201,1,191,'A','编辑','',1,'auth.role/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (202,1,191,'A','删除','',1,'auth.role/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (203,1,181,'C','部门管理','el-icon-Coordinate',100,'dept.dept/lists','department','organization/department/index','','',1,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (204,1,181,'C','岗位管理','el-icon-PriceTag',90,'dept.jobs/lists','post','organization/post/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (205,1,203,'A','新增','',1,'dept.dept/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (206,1,203,'A','编辑','',1,'dept.dept/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (207,1,203,'A','删除','',1,'dept.dept/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (208,1,203,'A','详情','',0,'dept.dept/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (209,1,204,'A','新增','',1,'dept.jobs/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (210,1,204,'A','编辑','',1,'dept.jobs/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (211,1,204,'A','删除','',1,'dept.jobs/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (212,1,204,'A','详情','',0,'dept.jobs/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (213,1,182,'M','网站设置','el-icon-Basketball',100,'','website','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (214,1,182,'M','系统维护','el-icon-SetUp',50,'','system','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (215,1,182,'C','热门搜索','el-icon-Search',60,'setting.hot_search/getConfig','search','setting/search/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (216,1,182,'M','用户设置','local-icon-keziyuyue',90,'','user','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (218,1,213,'C','网站信息','',1,'setting.web.web_setting/getWebsite','information','setting/website/information','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (219,1,213,'C','网站备案','',1,'setting.web.web_setting/getCopyright','filing','setting/website/filing','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (220,1,213,'C','政策协议','',1,'setting.web.web_setting/getAgreement','protocol','setting/website/protocol','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (221,1,213,'C','站点统计','',0,'setting.web.web_setting/getSiteStatistics','statistics','setting/website/statistics','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (222,1,218,'A','保存','',1,'setting.web.web_setting/setWebsite','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (223,1,219,'A','保存','',1,'setting.web.web_setting/setCopyright','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (224,1,220,'A','保存','',1,'setting.web.web_setting/setAgreement','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (225,1,214,'C','系统缓存','',80,'','cache','setting/system/cache','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (226,1,225,'A','清除系统缓存','',1,'setting.system.cache/clear','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (227,1,281,'C','素材中心','el-icon-PictureRounded',0,'','index','material/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (228,1,282,'C','文章管理','el-icon-ChatDotSquare',0,'article.article/lists','lists','article/lists/index','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (229,1,282,'C','文章添加/编辑','',0,'article.article/add:edit','lists/edit','article/lists/edit','/article/lists','',0,0,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (230,1,282,'C','文章栏目','el-icon-CollectionTag',0,'article.articleCate/lists','column','article/column/index','','',1,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (231,1,228,'A','新增','',0,'article.article/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (232,1,228,'A','详情','',0,'article.article/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (233,1,228,'A','删除','',0,'article.article/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (234,1,228,'A','修改状态','',0,'article.article/updateStatus','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (235,1,228,'A','编辑','',0,'article.article/edit','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (236,1,230,'A','添加','',0,'article.articleCate/add','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (237,1,230,'A','删除','',0,'article.articleCate/delete','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (238,1,230,'A','详情','',0,'article.articleCate/detail','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (239,1,230,'A','修改状态','',0,'article.articleCate/updateStatus','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (240,1,183,'C','h5设置','el-icon-Cellphone',100,'channel.web_page_setting/getConfig','h5','channel/h5','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (241,1,183,'M','微信公众号','local-icon-dingdan',80,'','wx_oa','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (242,1,183,'C','微信小程序','local-icon-weixin',90,'channel.mnp_settings/getConfig','weapp','channel/weapp','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (243,1,183,'C','微信开放平台','local-icon-notice_buyer',70,'channel.open_setting/getConfig','open_setting','channel/open_setting','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (244,1,240,'A','保存','',0,'channel.web_page_setting/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (245,1,241,'C','公众号配置','',0,'channel.official_account_setting/getConfig','config','channel/wx_oa/config','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (250,1,245,'A','保存','',0,'channel.official_account_setting/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (252,1,242,'A','保存','',0,'channel.mnp_settings/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (263,1,215,'A','保存','',0,'setting.hot_search/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (264,1,216,'C','用户设置','',0,'setting.user.user/getConfig','setup','setting/user/setup','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (265,1,216,'C','登录注册','',0,'setting.user.user/getRegisterConfig','login_register','setting/user/login_register','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (266,1,264,'A','保存','',0,'setting.user.user/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (267,1,265,'A','保存','',0,'setting.user.user/setRegisterConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (272,1,243,'A','保存','',0,'channel.open_setting/setConfig','','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (281,1,187,'M','素材管理','el-icon-Picture',0,'','material','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (282,1,187,'M','文章资讯','el-icon-ChatLineSquare',90,'','article','','','',0,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (300,1,221,'A','保存','',0,'setting.web.web_setting/saveSiteStatistics','','','','',1,1,0,1752470401,1752470401);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (301,1,0,'M','刷题管理','el-icon-EditPen',850,'','exam','','','',1,1,0,1752543520,1752543704);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (302,1,301,'C','题库管理','',100,'','library','exam/index','','',0,1,0,1752543687,1754817933);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (303,1,302,'C','考试科目','',0,'exam.exam_category/lists','category','exam/exam_category/index','','',1,1,0,1752543946,1790776062);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (304,1,303,'A','新增','',0,'exam.exam_category/add','','','','',1,1,0,1752543979,1752543979);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (305,1,303,'A','编辑','',0,'exam.exam_category/edit','','','','',1,1,0,1752543991,1752543991);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (306,1,303,'A','删除','',0,'exam.exam_category/delete','','','','',1,1,0,1752544012,1752544012);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (307,1,302,'C','题库列表','',0,'exam.tenant_exam_library/lists','tenant_exam_library','exam/tenant_exam_library/index','','',1,1,0,1752544056,1752561841);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (308,1,301,'C','试卷管理','',90,'exam.tenant_exam_paper/lists','tenant_exam_paper','exam/tenant_exam_paper/index','','',1,1,0,1752544458,1752908309);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (309,1,308,'A','删除','',10,'exam.tenant_exam_paper/delete','','','','',1,1,0,1752544497,1752544497);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (310,1,308,'A','新增','',30,'exam.tenant_exam_paper/add','','','','',1,1,0,1752544518,1752544518);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (311,1,308,'A','编辑','',20,'exam.tenant_exam_paper/edit','','','','',1,1,0,1752544533,1752544533);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (312,1,308,'A','组卷','',0,'exam.tenant_exam_paper/paper','','','','',1,1,0,1752544555,1752544555);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (313,1,301,'C','考试管理','',80,'exam.tenant_exam_examination/lists','tenant_exam_examination','exam/tenant_exam_examination/index','','',1,1,0,1752544596,1752908316);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (314,1,313,'A','添加','',30,'exam.tenant_exam_examination/add','','','','',1,1,0,1752544619,1752544619);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (315,1,313,'A','编辑','',20,'exam.tenant_exam_examination/edit','','','','',1,1,0,1752544635,1752544635);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (316,1,313,'A','删除','',0,'exam.tenant_exam_examination/delete','','','','',1,1,0,1752544649,1752544649);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (317,1,307,'A','添加','',30,'exam.tenant_exam_library/add','','','','',1,1,0,1752544688,1752544688);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (318,1,307,'A','编辑','',20,'exam.tenant_exam_library/edit','','','','',1,1,0,1752544706,1752544706);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (319,1,307,'A','删除','',0,'exam.tenant_exam_library/delete','','','','',1,1,0,1752544718,1752544718);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (320,1,302,'C','试题管理','',0,'exam.tenant_exam_question/lists','question','exam/tenant_exam_question/index','','',0,0,0,1752544789,1752676820);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (321,1,320,'A','试题添加','',0,'exam.tenant_exam_question/add','','','','',1,1,0,1752544820,1752718953);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (322,1,320,'A','编辑','',0,'exam.tenant_exam_question/edit','','','','',1,1,0,1752544857,1752544857);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (323,1,320,'A','删除','',0,'exam.tenant_exam_question/delete','','','','',1,1,0,1752545411,1752545411);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (324,1,301,'C','题库章节','',99,'exam.tenant_exam_chapter/lists','tenant_exam_chapter','exam/tenant_exam_chapter/index','','',1,0,0,1752545495,1752756423);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (325,1,324,'A','新增','',0,'exam.tenant_exam_chapter/add','','','','',1,1,0,1752545522,1752676595);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (326,1,324,'A','编辑','',0,'exam.tenant_exam_chapter/edit','','','','',1,1,0,1752545534,1752545534);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (327,1,324,'A','删除','',0,'exam.tenant_exam_chapter/delete','','','','',1,1,0,1752545548,1752545548);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (332,1,302,'C','试题标签','',98,'exam.tenant_exam_label/lists','tenant_exam_label','exam/tenant_exam_label/index','','',1,1,0,1752545770,1790672560);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (333,1,332,'A','添加','',0,'exam.tenant_exam_label/add','','','','',1,1,0,1752545792,1752545792);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (334,1,332,'A','编辑','',0,'exam.tenant_exam_label/edit','','','','',1,1,0,1752545807,1752545807);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (335,1,332,'A','删除','',0,'exam.tenant_exam_label/delete','','','','',1,1,0,1752545820,1752545820);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (339,1,829,'C','做题记录','',1,'exam.tenant_exam_record/lists','tenant_exam_record','tenant_exam_record/index','','',1,1,0,1752907652,1768525947);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (340,1,339,'A','添加','',1,'exam.tenant_exam_record/add','','','','',0,1,0,1752907652,1752928222);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (341,1,339,'A','编辑','',1,'exam.tenant_exam_record/edit','','','','',0,1,0,1752907652,1752928234);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (342,1,339,'A','删除','',1,'exam.tenant_exam_record/delete','','','','',0,1,0,1752907652,1752928228);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (343,1,301,'C','评论管理','',10,'exam.tenant_exam_comment/lists','tenant_exam_comment','tenant_exam_comment/index','','type=1',1,1,0,1752939045,1757303594);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (344,1,343,'A','添加','',0,'exam.tenant_exam_comment/add','','','','',1,1,0,1752939071,1752939071);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (345,1,343,'A','编辑','',0,'exam.tenant_exam_comment/edit','','','','',1,1,0,1752939080,1752939100);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (346,1,343,'A','删除','',0,'exam.tenant_exam_comment/delete','','','','',1,1,0,1752939092,1752939092);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (363,1,301,'C','题目纠错','',1,'exam.tenant_exam_question_corrections/lists','tenant_exam_question_corrections','tenant_exam_question_corrections/index','','',0,1,0,1754406963,1754442352);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (364,1,363,'A','添加','',1,'exam.tenant_exam_question_corrections/add','','','','',0,1,0,1754406963,1754406963);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (365,1,363,'A','编辑','',1,'exam.tenant_exam_question_corrections/edit','','','','',0,1,0,1754406963,1754406963);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (366,1,363,'A','删除','',1,'exam.tenant_exam_question_corrections/delete','','','','',0,1,0,1754406963,1754406963);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (377,1,301,'M','设置','',0,'','setting','','','',1,1,0,1755565260,1755657773);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (378,1,377,'C','配置管理','',1,'exam.tenant_banner/lists','tenant_banner','tenant_banner/index','','',0,1,0,1755564785,1790231424);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (379,1,378,'A','添加','',1,'exam.tenant_banner/add','','','','',0,1,0,1755564785,1755564785);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (380,1,378,'A','编辑','',1,'exam.tenant_banner/edit','','','','',0,1,0,1755564785,1755564785);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (381,1,378,'A','删除','',1,'exam.tenant_banner/delete','','','','',0,1,0,1755564785,1755564785);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (382,1,301,'M','资源管理','',1,'','resource','','','',1,1,0,1755657792,1755657805);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (383,1,382,'C','资源分类','',0,'resource.tenant_resource_category/lists','category','resource/tenant_resource_category/index','','',1,1,0,1755657855,1755657855);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (384,1,383,'A','新增','',0,'resource.tenant_resource_category/add','','','','',1,1,0,1755657878,1755657878);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (385,1,383,'A','编辑','',0,'resource.tenant_resource_category/edit','','','','',1,1,0,1755657891,1755657891);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (386,1,383,'A','删除','',0,'resource.tenant_resource_category/delete','','','','',1,1,0,1755657906,1755657906);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (387,1,382,'C','资源管理','',0,'resource.tenant_resource/lists','tenant_resource','resource/tenant_resource/index','','',1,1,0,1755657946,1755657946);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (388,1,387,'A','新增','',0,'resource.tenant_resource/add','','','','',1,1,0,1755657965,1755657965);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (389,1,387,'A','编辑','',0,'resource.tenant_resource/edit','','','','',1,1,0,1755657976,1755657976);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (390,1,387,'A','删除','',0,'resource.tenant_resource/delete','','','','',1,1,0,1755657987,1755657987);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (391,1,301,'M','排行榜','',1,'','ranking','','','',1,1,0,1756006481,1756006481);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (392,1,391,'C','每周排行','',6,'exam.tenant_exam_ranking_weekly/lists','tenant_exam_ranking_weekly','tenant_exam_ranking_weekly/index','','',0,1,0,1756003731,1766212900);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (394,1,392,'A','编辑','',1,'exam.tenant_exam_ranking_weekly/edit','','','','',0,1,0,1756003731,1756003731);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (395,1,392,'A','删除','',1,'exam.tenant_exam_ranking_weekly/delete','','','','',0,1,0,1756003731,1756003731);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (396,1,391,'C','每日排行','',8,'exam.tenant_exam_ranking_daily/lists','tenant_exam_ranking_daily','tenant_exam_ranking_daily/index','','',0,1,0,1756003743,1766212905);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (397,1,396,'A','删除','',1,'exam.tenant_exam_ranking_daily/delete','','','','',0,1,0,1756003743,1766212732);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (398,1,396,'A','编辑','',1,'exam.tenant_exam_ranking_daily/edit','','','','',0,1,0,1756003743,1756003743);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (441,1,377,'C','积分设置','',1,'exam.tenant_integral_settings/edit','integral_setting','exam/tenant_setting/integral_setting','','',0,1,0,1756170827,1764859636);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (442,1,377,'C','排行榜设置','',1,'exam.tenant_exam_ranking_settings/edit','rank_setting','exam/tenant_setting/rank_setting','','',0,1,0,1756170827,1756170827);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (443,1,829,'C','积分记录','',1,'exam.tenant_user_integral_log/lists','tenant_user_integral_log','tenant_user_integral_log/index','','',0,1,0,1756170844,1768525958);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (444,1,443,'A','添加','',1,'exam.tenant_user_integral_log/add','','','','',0,1,0,1756170844,1764859667);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (445,1,443,'A','编辑','',1,'exam.tenant_user_integral_log/edit','','','','',0,1,0,1756170844,1764859673);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (446,1,443,'A','删除','',1,'exam.tenant_user_integral_log/delete','','','','',0,1,0,1756170844,1764859678);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (447,1,377,'C','系统设置','',1,'exam.tenant_exam_other_settings/edit','other_setting','exam/tenant_setting/other_setting','','',0,1,0,1756170827,1756170827);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (448,1,453,'C','帮助中心','',1,'exam.help/lists','help','exam/exam_help/index','','',1,1,0,1756911127,1756956602);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (449,1,448,'A','新增','',0,'exam.help/add','','','','',1,1,0,1756911164,1756911164);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (450,1,448,'A','编辑','',0,'exam.help/edit','','','','',1,1,0,1756911178,1756911178);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (451,1,448,'A','删除','',0,'exam.help/delete','','','','',1,1,0,1756911189,1756911189);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (452,1,453,'M','新增/编辑','',0,'exam.help/add:edit','help/edit','exam/exam_help/edit','help','',0,0,0,1756913284,1756956619);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (453,1,301,'M','帮助中心','',1,'','help','','','',1,1,0,1756956565,1756956582);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (454,1,460,'C','字典类型','',1,'setting.dict.dict_type/lists','type','setting/dict/type/index','','',0,1,0,1765963916,1765984480);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (456,1,460,'C','字典数据','',1,'setting.dict.dict_data/lists','data','setting/dict/data/index','','',1,0,0,1765964250,1765984473);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (457,1,456,'A','新增','',0,'setting.dict.dict_data/add','','','','',1,1,0,1765964272,1765964272);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (458,1,456,'A','编辑','',0,'setting.dict.dict_data/edit','','','','',1,1,0,1765964291,1765964291);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (459,1,456,'A','删除','',0,'setting.dict.dict_data/delete','','','','',1,1,0,1765964303,1765964303);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (460,1,182,'M','字典管理','el-icon-CollectionTag',0,'','setting/dict','','','',1,1,0,1765984333,1765984363);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (461,1,391,'C','每月排行','',4,'exam.tenant_exam_ranking_monthly/lists','tenant_exam_ranking_monthly','tenant_exam_ranking_monthly/index','','',0,1,0,1766212847,1766214217);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (462,1,461,'A','删除','',0,'exam.tenant_exam_ranking_monthly/delete','','','','',1,1,0,1766212879,1766214239);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (463,1,461,'A','编辑','',0,'exam.tenant_exam_ranking_monthly/edit','','','','',1,1,0,1766212891,1766214244);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (464,1,391,'C','总排行','',2,'exam.tenant_exam_ranking_total/lists','tenant_exam_ranking_total','tenant_exam_ranking_total/index','','',0,1,0,1766212959,1766212959);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (465,1,464,'A','删除','',0,'exam.tenant_exam_ranking_total/delete','','','','',1,1,0,1766213008,1766213008);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (466,1,464,'A','编辑','',0,'exam.tenant_exam_ranking_total/edit','','','','',1,1,0,1766213020,1766213020);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (816,1,824,'C','倒计时管理','',1,'exam.countdown/lists','countdown','countdown/index','','',0,1,0,1767923504,1767923912);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (817,1,816,'A','新增','',0,'exam.countdown/add','','','','',1,1,0,1767923722,1767923722);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (818,1,816,'A','删除','',0,'exam.countdown/delete','','','','',1,1,0,1767923733,1767923733);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (819,1,816,'A','编辑','',0,'exam.countdown/edit','','','','',1,1,0,1767923744,1767923744);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (820,1,824,'C','名人名言','',0,'exam.celebrity/lists','celebrity','exam/countdown/celebrity/index','','',1,1,0,1767923803,1767923925);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (821,1,820,'A','新增','',0,'exam.celebrity/add','','','','',1,1,0,1767923820,1767923820);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (822,1,820,'A','编辑','',0,'exam.celebrity/edit','','','','',1,1,0,1767923832,1767923832);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (823,1,820,'A','删除','',0,'exam.celebrity/delete','','','','',1,1,0,1767923843,1767923843);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (824,1,301,'M','倒计时管理','',1,'','countdown','','','',1,1,0,1767923893,1767923893);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (825,1,187,'C','版本管理','',0,'exam.version_update/lists','version_update','exam/version_update/index','','',1,1,0,1768292677,1768292677);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (826,1,825,'A','新增','',0,'exam.version_update/add','','','','',1,1,0,1768292694,1768292694);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (827,1,825,'A','编辑','',0,'exam.version_update/edit','','','','',1,1,0,1768292712,1768292712);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (828,1,825,'A','删除','',0,'exam.version_update/delete','','','','',1,1,0,1768292724,1768292724);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (829,1,301,'M','记录管理','',1,'','log','','','',1,1,0,1768525921,1768526304);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (843,1,829,'C','每日一练记录','',2,'exam.tenant_daily_record/lists','tenant_daily_record','exam/tenant_daily_record/index','','',0,1,0,1790907342,1791040115);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (876,1,182,'C','存储设置','el-icon-Coin',70,'setting.storage/lists','storage','setting/storage/index','','',0,1,0,1793003629,1793003629);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (883,1,876,'A','设置','',0,'setting.storage/setup','','','','',0,1,0,1793003629,1793003629);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (918,1,876,'A','配置模式','',0,'setting.storage/mode','','','','',0,1,0,1793062793,1793062793);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (925,1,876,'A','配置模式设置','',0,'setting.storage/setMode','','','','',0,1,0,1793062793,1793062793);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (932,1,876,'A','配置详情','',0,'setting.storage/detail','','','','',0,1,0,1793062793,1793062793);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (939,1,876,'A','切换默认引擎','',0,'setting.storage/change','','','','',0,1,0,1793062793,1793062793);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (952,1,242,'A','读取发布配置','',0,'channel.mnp_release/getConfig','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (953,1,242,'A','发布记录','',0,'channel.mnp_release/lists','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (954,1,242,'A','发布详情','',0,'channel.mnp_release/detail','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (955,1,242,'A','预览二维码','',0,'channel.mnp_release/preview','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (956,1,242,'A','上传构建产物','',0,'channel.mnp_release/uploadBuild','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (957,1,242,'A','上传代码私钥','',0,'channel.mnp_release/uploadKey','','','','',0,1,0,1793255675,1793255675);
INSERT INTO `la_tenant_system_menu` (`id`,`tenant_id`,`pid`,`type`,`name`,`icon`,`sort`,`perms`,`paths`,`component`,`selected`,`params`,`is_cache`,`is_show`,`is_disable`,`create_time`,`update_time`) VALUES (958,1,242,'A','创建发布任务','',0,'channel.mnp_release/create','','','','',0,1,0,1793255675,1793255675);

-- seed data: la_tenant_system_role_menu (2 rows)
INSERT INTO `la_tenant_system_role_menu` (`role_id`,`menu_id`) VALUES (2,187);
INSERT INTO `la_tenant_system_role_menu` (`role_id`,`menu_id`) VALUES (2,825);

-- seed data: la_dict_type (28 rows)
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (1,'显示状态','show_status',1,'',NULL,1656381520,1656381520,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (2,'业务状态','business_status',1,'',NULL,1656381393,1656381393,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (3,'事件状态','event_status',1,'',NULL,1656381075,1656381075,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (4,'禁用状态','system_disable',1,'',NULL,1656311838,1656311838,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (5,'用户性别','sex',1,'',NULL,1656062946,1656380925,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (6,'是否推荐','is_recommend',1,'题库分类用',NULL,1752636128,1752655153,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (7,'是否推荐','recommend_state',1,'题库用',NULL,1752655109,1752655109,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (8,'是否热门','hot_state',1,'题库用',NULL,1752655180,1752655326,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (10,'收费状态','price_typ',1,'题库用',NULL,1752655316,1752656010,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (11,'年份','data_year',1,'题库用',NULL,1752656133,1752656133,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (12,'难度','level',1,'题库',NULL,1752656181,1752656181,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (13,'题型','exam_level',1,'',NULL,1752656297,1752656297,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (14,'排序','paper_rand',1,'',NULL,1752656411,1752656411,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (17,'做题类型','questions_type',1,'章节练习、每日一练、举一反三、试卷考试',NULL,1752889819,1752889839,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (18,'用户筛选模式','usermode',1,'0:all,1:user',NULL,1752984449,1752984449,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (19,'状态筛选模式','statusmode',1,'0:all,1:normal,2:hidden',NULL,1752984478,1752984478,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (20,'状态','status',1,'0否，1是',NULL,1752988844,1752988844,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (21,'字段类型','datatype',1,'',NULL,1753022810,1753022810,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (22,'验证规则','rulelist',1,'',NULL,1753113315,1753113315,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (23,'图片配置客户端平台','client',1,'',NULL,1746031210,1756011582,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (24,'图片配置位置','image_position',1,'',NULL,1746031340,1746036975,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (25,'图片配置类型','image_type',1,'','{"position_mapping": {"image_menu": ["home_menu", "home_menu_top"], "image_banner": ["home_top", "home_tip", "exam_menu_top", "mock_banner"]}}',1746036916,1746036916,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (26,'排行榜类型','rank_type',1,'',NULL,1756011613,1756011613,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (27,'排行榜积分计算','rank_score',1,'',NULL,1756011668,1756011668,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (28,'排行榜奖励规则','rank_rule',1,'',NULL,1756011705,1756011705,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (29,'积分动作','integral_action',1,'增减',NULL,1756169241,1765524676,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (30,'变动类型','integral_change_type',1,'签到答题注册',NULL,1756169353,1765524712,NULL);
INSERT INTO `la_dict_type` (`id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (31,'操作类型','integral_action_type',1,'平台or用户',NULL,1756169796,1765524726,NULL);

-- seed data: la_dict_data (110 rows)
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (1,'隐藏',0,1,'show_status',0,1,'',1656381543,1656381543,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (2,'显示',1,1,'show_status',0,1,'',1656381550,1656381550,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (3,'进行中',0,2,'business_status',0,1,'',1656381410,1656381410,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (4,'成功',1,2,'business_status',0,1,'',1656381437,1656381437,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (5,'失败',2,2,'business_status',0,1,'',1656381449,1656381449,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (6,'待处理',0,3,'event_status',0,1,'',1656381212,1656381212,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (7,'已处理',1,3,'event_status',0,1,'',1656381315,1656381315,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (8,'拒绝处理',2,3,'event_status',0,1,'',1656381331,1656381331,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (9,'禁用',1,4,'system_disable',0,1,'',1656312030,1656312030,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (10,'正常',0,4,'system_disable',0,1,'',1656312040,1656312040,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (11,'未知',0,5,'sex',0,1,'',1656062988,1656062988,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (12,'男',1,5,'sex',0,1,'',1656062999,1656062999,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (13,'女',2,5,'sex',0,1,'',1656063009,1656063009,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (14,'推荐',1,6,'is_recommend',0,1,'',1752636143,1752636143,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (15,'不推荐',0,6,'is_recommend',0,1,'',1752636151,1752636151,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (16,'推荐',1,7,'recommend_state',0,1,'',1752655124,1752655124,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (17,'不推荐',0,7,'recommend_state',0,1,'',1752655134,1752655134,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (18,'是',1,8,'hot_state',0,1,'',1752655207,1752655207,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (19,'否',0,8,'hot_state',0,1,'',1752655215,1752655215,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (20,'免费',1,10,'price_typ',0,1,'',1752655422,1752655422,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (21,'付费',2,10,'price_typ',0,1,'',1752655435,1752655435,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (23,2024,2024,11,'data_year',0,1,'',1752656147,1752656147,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (24,2025,2025,11,'data_year',0,1,'',1752656155,1752656155,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (25,'简单',1,12,'level',0,1,'',1752656194,1752656194,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (26,'中等',2,12,'level',0,1,'',1752656203,1752656203,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (27,'困难',3,12,'level',0,1,'',1752656212,1752656212,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (28,'单选题',1,13,'exam_level',0,1,'',1752656312,1752656312,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (29,'多选题',2,13,'exam_level',0,1,'',1752656319,1752656319,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (30,'判断题',3,13,'exam_level',0,1,'',1752656342,1752656342,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (31,'填空题',4,13,'exam_level',0,0,'',1752656349,1752656349,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (32,'问答题',5,13,'exam_level',0,1,'',1752656368,1752656368,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (33,'随机排序',1,14,'paper_rand',0,1,'',1752656448,1752656448,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (34,'顺序排序',2,14,'paper_rand',0,1,'',1752656456,1752656456,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (35,'章节练习',1,17,'questions_type',40,1,'章节练习',1752889867,1752889867,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (36,'试卷考试',2,17,'questions_type',30,1,'试卷考试',1752889912,1752889912,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (37,'每日一练',3,17,'questions_type',20,1,'每日一练',1752889934,1752889934,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (38,'举一反三',4,17,'questions_type',10,1,'举一反三',1752889968,1752889968,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (39,'全部',0,18,'usermode',0,1,'all',1752984548,1752984548,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (40,'仅用户本人数据',1,18,'usermode',0,1,'user',1752984570,1752984570,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (41,'全部',0,19,'statusmode',0,1,'all',1752984605,1752984605,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (42,'已审核',1,19,'statusmode',0,1,'normal',1752984635,1752984635,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (43,'审核中',2,19,'statusmode',0,1,'hidden',1752984663,1752984663,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (44,'否',0,20,'status',0,1,'',1752988857,1752988857,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (45,'是',1,20,'status',0,1,'',1752988863,1752988863,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (46,'字符','string',21,'datatype',100,1,'',1753022833,1753022833,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (47,'文本','text',21,'datatype',99,1,'',1753022848,1753022848,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (48,'数字','number',21,'datatype',98,1,'',1753022865,1753022865,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (49,'日期','date',21,'datatype',96,1,'',1753022895,1753022895,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (50,'时间','datetime',21,'datatype',95,1,'',1753022913,1753022913,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (51,'日期范围','datetimerange',21,'datatype',92,1,'',1753022940,1753022940,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (52,'图片','image',21,'datatype',90,1,'',1753022954,1753022954,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (53,'图片(多)','images',21,'datatype',88,1,'',1753022992,1753022992,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (54,'文件','file',21,'datatype',85,1,'',1753023005,1753023005,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (55,'文件(多)','files',21,'datatype',82,1,'',1753023029,1753023029,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (56,'列表','select',21,'datatype',80,1,'',1753023059,1753023059,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (57,'列表(多选)','selects',21,'datatype',78,1,'',1753023078,1753023078,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (58,'开关','switch',21,'datatype',76,1,'',1753023096,1753023096,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (59,'单选','radio',21,'datatype',74,1,'',1753023122,1753023122,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (60,'复选','checkbox',21,'datatype',72,1,'',1753023143,1753023143,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (61,'必选','required',22,'rulelist',99,1,'',1753113343,1753113343,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (62,'数字','digits',22,'rulelist',97,1,'',1753113361,1753113361,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (63,'字母','letters',22,'rulelist',95,1,'',1753113375,1753113375,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (64,'日期','date',22,'rulelist',93,1,'',1753113390,1753113390,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (65,'时间','time',22,'rulelist',88,1,'',1753113402,1753113402,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (66,'邮箱','email',22,'rulelist',86,1,'',1753113414,1753113414,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (67,'网址','url',22,'rulelist',83,1,'',1753113423,1753113423,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (68,'QQ号','qq',22,'rulelist',78,1,'',1753113441,1753113441,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (69,'身份证','IDcard',22,'rulelist',77,1,'',1753113452,1753113452,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (70,'座机号','tel',22,'rulelist',75,1,'',1753113478,1753113478,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (71,'手机号','mobile',22,'rulelist',73,1,'',1753113501,1753113501,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (72,'邮编','zipcode',22,'rulelist',70,1,'',1753113517,1753113517,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (73,'中文','chinese',22,'rulelist',68,1,'',1753113531,1753113531,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (74,'中文名','username',22,'rulelist',66,1,'',1753113550,1753113550,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (75,'密码','password',22,'rulelist',50,1,'',1753113561,1753113561,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (76,'关联字段','selectpage',21,'datatype',70,1,'',1753440267,1753440267,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (77,'微信小程序','wechat_mini',23,'client',0,1,'',1746031237,1746031237,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (78,'抖音小程序','dy_mini',23,'client',0,1,'',1746031250,1746031250,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (79,'网页H5','network_h5',23,'client',0,1,'',1746031285,1746031285,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (80,'网页PC','network_pc',23,'client',0,1,'',1746031300,1746031300,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (81,'首页顶部轮播图','home_top',24,'image_position',0,1,'',1746031357,1746031357,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (82,'答题主页轮播图','exam_menu_top',24,'image_position',0,0,'',1746031378,1746031378,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (83,'菜单配置','image_menu',25,'image_type',0,1,'',1746036939,1746036939,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (84,'轮播图/广告','image_banner',25,'image_type',0,1,'',1746036954,1746036954,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (85,'首页中间菜单','home_menu',24,'image_position',0,1,'',1746037505,1746037505,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (86,'错题练习',5,17,'questions_type',9,1,'5错题练习',1755933208,1755933208,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (87,'收藏题库',6,17,'questions_type',8,1,'6收藏题库',1755933229,1755933229,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (88,'模拟考试',7,17,'questions_type',7,1,'7模拟考试',1755933245,1755933245,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (89,'顺序练习',8,17,'questions_type',6,1,'8顺序练习',1755933263,1755933263,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (92,'答题分析广告图','mock_banner',24,'image_position',0,1,'',1756007034,1756007034,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (93,'周榜','weekly',26,'rank_type',0,1,'',1756011755,1756011755,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (94,'月榜','monthly',26,'rank_type',0,1,'',1756011769,1756011769,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (95,'年榜','year',26,'rank_type',0,1,'',1756011784,1756011784,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (96,'总榜','total',26,'rank_type',0,1,'',1756011799,1756011799,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (97,'答题数','answer_total',27,'rank_score',0,1,'',1756011905,1756011905,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (98,'正确数','correctly_total',27,'rank_score',0,1,'',1756012074,1756012074,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (99,'正确率','accuracy_rate',27,'rank_score',0,1,'',1756012111,1756012111,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (100,'积分','rule_score',28,'rank_rule',0,1,'',1756012183,1756012183,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (101,'积分榜','score',26,'rank_type',0,1,'',1756028261,1756028261,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (102,'增加',1,29,'integral_action',0,1,'',1756169291,1756169291,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (103,'减少',2,29,'integral_action',0,1,'',1756169300,1756169300,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (104,'新用户注册',1,30,'integral_change_type',0,1,'',1756169386,1756169386,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (105,'用户答题',2,30,'integral_change_type',0,1,'',1756169465,1756169465,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (106,'用户签到',3,30,'integral_change_type',0,1,'',1756169568,1756169568,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (107,'完成任务',4,30,'integral_change_type',0,1,'',1756169606,1756169606,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (108,'平台操作',1,31,'integral_action_type',0,1,'',1756169835,1756169835,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (109,'用户操作',2,31,'integral_action_type',0,1,'',1756169860,1756169860,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (110,'首页顶部菜单','home_menu_top',24,'image_position',0,0,'',1756796564,1756796564,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (111,'完形填空',7,13,'exam_level',0,0,'',1758679395,1758679395,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (113,'案例题',6,13,'exam_level',0,1,'',1758726097,1758726097,NULL);
INSERT INTO `la_dict_data` (`id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (114,'首页弹窗','home_tip',24,'image_position',0,1,'',1767246651,1767246651,NULL);

-- seed data: la_tenant_dict_type (32 rows)
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (1,1,'显示状态','show_status',1,'',NULL,1656381520,1656381520,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (2,1,'业务状态','business_status',1,'',NULL,1656381393,1656381393,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (3,1,'事件状态','event_status',1,'',NULL,1656381075,1656381075,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (4,1,'禁用状态','system_disable',1,'',NULL,1656311838,1656311838,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (5,1,'用户性别','sex',1,'',NULL,1656062946,1656380925,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (6,1,'是否推荐','is_recommend',1,'题库分类用',NULL,1752636128,1752655153,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (7,1,'是否推荐','recommend_state',1,'题库用',NULL,1752655109,1752655109,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (8,1,'是否热门','hot_state',1,'题库用',NULL,1752655180,1752655326,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (10,1,'收费状态','price_type',1,'题库用',NULL,1752655316,1752656010,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (12,1,'难度','exam_level',1,'题库',NULL,1752656181,1769522915,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (13,1,'题型','exam_type',1,'',NULL,1752656297,1769522909,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (14,1,'排序','paper_rand',1,'',NULL,1752656411,1752656411,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (17,1,'做题类型','questions_type',1,'章节练习、每日一练、举一反三、试卷考试',NULL,1752889819,1752889839,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (18,1,'用户筛选模式','usermode',1,'0:all,1:user',NULL,1752984449,1752984449,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (19,1,'状态筛选模式','statusmode',1,'0:all,1:normal,2:hidden',NULL,1752984478,1752984478,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (20,1,'状态','status',1,'0否，1是',NULL,1752988844,1752988844,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (21,1,'字段类型','datatype',1,'',NULL,1753022810,1753022810,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (22,1,'验证规则','rulelist',1,'',NULL,1753113315,1753113315,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (23,1,'配置客户端平台','client',1,'',NULL,1746031210,1790511052,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (24,1,'配置位置','image_position',1,'',NULL,1746031340,1790511065,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (25,1,'配置类型','image_type',1,'','{"position_mapping": {"image_menu": ["home_menu", "home_menu_top", "user_top"], "image_banner": ["home_top", "home_tip", "exam_menu_top", "mock_banner"]}}',1746036916,1790511059,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (26,1,'排行榜类型','ranking_type',1,'',NULL,1756011613,1766201674,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (27,1,'排行榜前端显示维度','ranking_dimension',1,'',NULL,1756011668,1766201659,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (28,1,'排行榜奖励规则','reward_rule',1,'',NULL,1756011705,1766201697,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (29,1,'积分动作','integral_action',1,'增减',NULL,1756169241,1765524676,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (30,1,'变动类型','integral_change_type',1,'签到答题注册',NULL,1756169353,1765524712,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (31,1,'积分操作类型','integral_action_type',1,'平台or用户',NULL,1756169796,1765524726,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (33,1,'考试权限','exam_privilege',1,'',NULL,1767279268,1767279268,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (34,1,'提交限制','exam_submit_type',1,'',NULL,1767279377,1767279377,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (35,1,'登录方式','exam_login_style',1,'',NULL,1767279503,1767279503,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (36,1,'年份','data_year',1,'',NULL,1768225216,1768225216,NULL);
INSERT INTO `la_tenant_dict_type` (`id`,`tenant_id`,`name`,`type`,`status`,`remark`,`relation_config`,`create_time`,`update_time`,`delete_time`) VALUES (37,1,'答题模式','mode',1,'',NULL,1769055524,1769055524,NULL);

-- seed data: la_tenant_dict_data (132 rows)
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (1,1,'隐藏',0,1,'show_status',0,1,'',1656381543,1656381543,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (2,1,'显示',1,1,'show_status',0,1,'',1656381550,1656381550,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (3,1,'进行中',0,2,'business_status',0,1,'',1656381410,1656381410,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (4,1,'成功',1,2,'business_status',0,1,'',1656381437,1656381437,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (5,1,'失败',2,2,'business_status',0,1,'',1656381449,1656381449,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (6,1,'待处理',0,3,'event_status',0,1,'',1656381212,1656381212,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (7,1,'已处理',1,3,'event_status',0,1,'',1656381315,1656381315,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (8,1,'拒绝处理',2,3,'event_status',0,1,'',1656381331,1656381331,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (9,1,'禁用',1,4,'system_disable',0,1,'',1656312030,1656312030,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (10,1,'正常',0,4,'system_disable',0,1,'',1656312040,1656312040,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (11,1,'未知',0,5,'sex',0,1,'',1656062988,1656062988,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (12,1,'男',1,5,'sex',0,1,'',1656062999,1656062999,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (13,1,'女',2,5,'sex',0,1,'',1656063009,1656063009,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (14,1,'推荐',1,6,'is_recommend',0,1,'',1752636143,1752636143,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (15,1,'不推荐',0,6,'is_recommend',0,1,'',1752636151,1752636151,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (16,1,'推荐',1,7,'recommend_state',0,1,'',1752655124,1752655124,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (17,1,'不推荐',0,7,'recommend_state',0,1,'',1752655134,1752655134,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (18,1,'是',1,8,'hot_state',0,1,'',1752655207,1752655207,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (19,1,'否',0,8,'hot_state',0,1,'',1752655215,1752655215,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (20,1,'免费',1,10,'price_typ',0,1,'全部免费',1752655422,1752655422,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (21,1,'付费',2,10,'price_typ',0,1,'全部付费',1752655435,1752655435,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (25,1,'简单',1,12,'exam_level',0,1,'',1752656194,1752656194,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (26,1,'中等',2,12,'exam_level',0,1,'',1752656203,1752656203,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (27,1,'困难',3,12,'exam_level',0,1,'',1752656212,1752656212,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (28,1,'单选题',1,13,'exam_type',0,1,'',1752656312,1752656312,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (29,1,'多选题',2,13,'exam_type',0,1,'',1752656319,1752656319,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (30,1,'判断题',3,13,'exam_type',0,1,'',1752656342,1752656342,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (31,1,'填空题',4,13,'exam_type',0,0,'',1752656349,1752656349,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (32,1,'问答题',5,13,'exam_type',0,1,'',1752656368,1752656368,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (33,1,'随机排序',1,14,'paper_rand',0,1,'',1752656448,1752656448,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (34,1,'顺序排序',2,14,'paper_rand',0,1,'',1752656456,1752656456,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (35,1,'章节练习',1,17,'questions_type',40,1,'章节练习',1752889867,1752889867,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (36,1,'试卷考试',2,17,'questions_type',30,1,'试卷考试',1752889912,1752889912,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (37,1,'每日一练',3,17,'questions_type',20,1,'每日一练',1752889934,1752889934,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (38,1,'举一反三',4,17,'questions_type',10,1,'举一反三',1752889968,1752889968,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (39,1,'全部',0,18,'usermode',0,1,'all',1752984548,1752984548,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (40,1,'仅用户本人数据',1,18,'usermode',0,1,'user',1752984570,1752984570,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (41,1,'全部',0,19,'statusmode',0,1,'all',1752984605,1752984605,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (42,1,'已审核',1,19,'statusmode',0,1,'normal',1752984635,1752984635,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (43,1,'审核中',2,19,'statusmode',0,1,'hidden',1752984663,1752984663,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (44,1,'否',0,20,'status',0,1,'',1752988857,1752988857,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (45,1,'是',1,20,'status',0,1,'',1752988863,1752988863,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (46,1,'字符','string',21,'datatype',100,1,'',1753022833,1753022833,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (47,1,'文本','text',21,'datatype',99,1,'',1753022848,1753022848,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (48,1,'数字','number',21,'datatype',98,1,'',1753022865,1753022865,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (49,1,'日期','date',21,'datatype',96,1,'',1753022895,1753022895,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (50,1,'时间','datetime',21,'datatype',95,1,'',1753022913,1753022913,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (51,1,'日期范围','datetimerange',21,'datatype',92,1,'',1753022940,1753022940,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (52,1,'图片','image',21,'datatype',90,1,'',1753022954,1753022954,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (53,1,'图片(多)','images',21,'datatype',88,1,'',1753022992,1753022992,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (54,1,'文件','file',21,'datatype',85,1,'',1753023005,1753023005,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (55,1,'文件(多)','files',21,'datatype',82,1,'',1753023029,1753023029,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (56,1,'列表','select',21,'datatype',80,1,'',1753023059,1753023059,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (57,1,'列表(多选)','selects',21,'datatype',78,1,'',1753023078,1753023078,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (58,1,'开关','switch',21,'datatype',76,1,'',1753023096,1753023096,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (59,1,'单选','radio',21,'datatype',74,1,'',1753023122,1753023122,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (60,1,'复选','checkbox',21,'datatype',72,1,'',1753023143,1753023143,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (61,1,'必选','required',22,'rulelist',99,1,'',1753113343,1753113343,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (62,1,'数字','digits',22,'rulelist',97,1,'',1753113361,1753113361,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (63,1,'字母','letters',22,'rulelist',95,1,'',1753113375,1753113375,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (64,1,'日期','date',22,'rulelist',93,1,'',1753113390,1753113390,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (65,1,'时间','time',22,'rulelist',88,1,'',1753113402,1753113402,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (66,1,'邮箱','email',22,'rulelist',86,1,'',1753113414,1753113414,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (67,1,'网址','url',22,'rulelist',83,1,'',1753113423,1753113423,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (68,1,'QQ号','qq',22,'rulelist',78,1,'',1753113441,1753113441,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (69,1,'身份证','IDcard',22,'rulelist',77,1,'',1753113452,1753113452,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (70,1,'座机号','tel',22,'rulelist',75,1,'',1753113478,1753113478,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (71,1,'手机号','mobile',22,'rulelist',73,1,'',1753113501,1753113501,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (72,1,'邮编','zipcode',22,'rulelist',70,1,'',1753113517,1753113517,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (73,1,'中文','chinese',22,'rulelist',68,1,'',1753113531,1753113531,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (74,1,'中文名','username',22,'rulelist',66,1,'',1753113550,1753113550,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (75,1,'密码','password',22,'rulelist',50,1,'',1753113561,1753113561,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (76,1,'关联字段','selectpage',21,'datatype',70,1,'',1753440267,1753440267,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (77,1,'微信小程序','wechat_mini',23,'client',0,1,'',1746031237,1746031237,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (78,1,'抖音小程序','dy_mini',23,'client',0,1,'',1746031250,1746031250,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (79,1,'网页H5','network_h5',23,'client',0,1,'',1746031285,1746031285,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (80,1,'网页PC','network_pc',23,'client',0,1,'',1746031300,1746031300,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (81,1,'首页顶部轮播图','home_top',24,'image_position',0,1,'',1746031357,1746031357,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (82,1,'题库主页轮播图','exam_menu_top',24,'image_position',0,1,'',1746031378,1746031378,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (83,1,'菜单配置','image_menu',25,'image_type',0,1,'',1746036939,1746036939,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (84,1,'轮播图/广告','image_banner',25,'image_type',0,1,'',1746036954,1746036954,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (85,1,'首页中间菜单','home_menu',24,'image_position',0,1,'',1746037505,1746037505,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (86,1,'错题练习',5,17,'questions_type',9,1,'5错题练习',1755933208,1755933208,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (87,1,'收藏练习',6,17,'questions_type',8,1,'6收藏练习',1755933229,1755933229,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (88,1,'模拟考试',7,17,'questions_type',7,1,'7模拟考试',1755933245,1755933245,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (89,1,'顺序练习',8,17,'questions_type',6,1,'8顺序练习',1755933263,1755933263,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (92,1,'答题分析广告图','mock_banner',24,'image_position',0,1,'',1756007034,1756007034,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (93,1,'周榜','week',26,'ranking_type',2,1,'',1756011755,1756011755,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (94,1,'月榜','month',26,'ranking_type',3,1,'',1756011769,1756011769,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (96,1,'总榜','total',26,'ranking_type',1,1,'',1756011799,1756011799,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (97,1,'答题总数','total_count',27,'ranking_dimension',3,1,'',1756011905,1756011905,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (98,1,'答对题数','correct_count',27,'ranking_dimension',4,1,'',1756012074,1756012074,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (99,1,'正确率','accuracy',27,'ranking_dimension',2,1,'',1756012111,1756012111,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (100,1,'积分','integral',28,'reward_rule',0,1,'',1756012183,1756012183,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (102,1,'增加',1,29,'integral_action',0,1,'',1756169291,1756169291,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (103,1,'减少',2,29,'integral_action',0,1,'',1756169300,1756169300,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (104,1,'新用户注册',1,30,'integral_change_type',0,1,'',1756169386,1756169386,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (105,1,'用户答题',3,30,'integral_change_type',0,1,'',1756169465,1756169465,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (106,1,'登录奖励',2,30,'integral_change_type',0,1,'',1756169568,1756169568,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (107,1,'邀请新用户',4,30,'integral_change_type',0,1,'',1756169606,1756169606,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (110,1,'首页顶部菜单','home_menu_top',24,'image_position',0,1,'',1756796564,1756796564,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (111,1,'完形填空',7,13,'exam_type',0,0,'',1758679395,1758679395,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (113,1,'案例题',6,13,'exam_type',0,1,'',1758726097,1758726097,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (115,1,'日榜','day',26,'ranking_type',4,1,'',1766200562,1766200562,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (116,1,'积分','integral',27,'ranking_dimension',1,1,'',1766200821,1766200821,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (117,1,'首页弹窗','home_tip',24,'image_position',0,1,'',1767246907,1767246907,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (118,1,'公开考试',1,33,'exam_privilege',0,1,'所有人都可以参加',1767279298,1767279298,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (119,1,'私有考试(仅会员可参加)',2,33,'exam_privilege',0,1,'仅会员可参加',1767279314,1767279314,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (120,1,'不限制次数',1,34,'exam_submit_type',10,1,'',1767279390,1767279390,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (121,1,'每日限制次数',2,34,'exam_submit_type',9,1,'',1767279411,1767279411,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (122,1,'通用登录方式',1,35,'exam_login_style',0,1,'',1767279516,1767279516,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (123,1,'姓名和手机号',2,35,'exam_login_style',0,1,'',1767279527,1767279527,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (124,1,'姓名和身份证',3,35,'exam_login_style',0,1,'',1767279535,1767279535,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (125,1,'每周限制次数',3,34,'exam_submit_type',2,1,'',1767421869,1767421869,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (126,1,'每月限制次数',4,34,'exam_submit_type',1,1,'',1767421913,1767421913,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (127,1,2025,2025,36,'data_year',1,1,'',1768225236,1768225236,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (128,1,2026,2026,36,'data_year',2,1,'',1768225245,1768225245,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (129,1,2024,2024,36,'data_year',0,1,'',1768225253,1768225253,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (130,1,'个人中心顶部','user_top',24,'image_position',0,1,'',1768797222,1768797222,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (131,1,'考试模式','normal',37,'mode',5,1,'',1769055572,1769055572,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (132,1,'背题模式','reviewOnly',37,'mode',4,1,'',1769055585,1769055585,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (133,1,'学练结合','learnPractice',37,'mode',3,1,'',1769055787,1769055787,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (134,1,'首页中间广告','home_middle_banner',24,'image_position',0,1,'尺寸：1400px*400px。上传前应进行压缩处理',1790514317,1790514317,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (136,1,'首页中间图片菜单','home_middle_image',24,'image_position',0,1,'图1尺寸：750px*540px。
图2图3尺寸：360px*260px。
上传前应进行压缩处理',1790517398,1790517398,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (138,1,'分享小程序',5,30,'integral_change_type',0,1,'',1790834413,1790834413,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (139,1,'订阅消息',6,30,'integral_change_type',0,1,'',1790834413,1790834413,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (140,1,'下载消耗积分',7,30,'integral_change_type',0,1,'',1790834413,1790834413,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (141,1,'兑换会员消耗积分',8,30,'integral_change_type',0,1,'',1790834413,1790834413,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (142,1,'排行榜奖励',9,30,'integral_change_type',0,1,'',1790834413,1790834413,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (154,1,'用户操作',1,31,'integral_action_type',0,1,'用户自主触发（登录/答题/下载等）',1790834803,1790834803,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (155,1,'平台操作',2,31,'integral_action_type',0,1,'管理员手动调整',1790834803,1790834803,NULL);
INSERT INTO `la_tenant_dict_data` (`id`,`tenant_id`,`name`,`value`,`type_id`,`type_value`,`sort`,`status`,`remark`,`create_time`,`update_time`,`delete_time`) VALUES (156,1,'会员免费',3,10,'price_typ',0,1,'仅会员免费',1791292505,1791292505,NULL);

-- seed data: la_decorate_page (6 rows)
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (6,1,1,'商城首页','[{"title":"搜索","name":"search","disabled":1,"content":{},"styles":{}},{"title":"首页轮播图","name":"banner","content":{"enabled":1,"data":[{"image":"/resource/image/tenantapi/default/banner001.png","name":"","link":{"id":6,"name":"来自瓷器的爱","path":"/pages/news_detail/news_detail","query":{"id":6},"type":"article"},"is_show":"1","bg":"/resource/image/tenantapi/default/banner001_bg.png"},{"image":"/resource/image/tenantapi/default/banner002.png","name":"","link":{"id":3,"name":"金山电池公布“沪广深市民绿色生活方式”调查结果","path":"/pages/news_detail/news_detail","query":{"id":3},"type":"article"},"is_show":"1","bg":"/resource/image/tenantapi/default/banner002_bg.png"},{"is_show":"1","image":"/resource/image/tenantapi/default/banner003.png","name":"","link":{"id":1,"name":"让生活更精致！五款居家好物推荐，实用性超高","path":"/pages/news_detail/news_detail","query":{"id":1},"type":"article"},"bg":"/resource/image/tenantapi/default/banner003_bg.png"}],"style":1,"bg_style":1},"styles":{}},{"title":"导航菜单","name":"nav","content":{"enabled":1,"data":[{"image":"/resource/image/tenantapi/default/nav01.png","name":"资讯中心","link":{"path":"/pages/news/news","name":"文章资讯","type":"shop","canTab":true},"is_show":"1"},{"image":"/resource/image/tenantapi/default/nav03.png","name":"个人设置","link":{"path":"/pages/user_set/user_set","name":"个人设置","type":"shop"},"is_show":"1"},{"image":"/resource/image/tenantapi/default/nav02.png","name":"我的收藏","link":{"path":"/pages/collection/collection","name":"我的收藏","type":"shop"},"is_show":"1"},{"image":"/resource/image/tenantapi/default/nav05.png","name":"关于我们","link":{"path":"/pages/as_us/as_us","name":"关于我们","type":"shop"},"is_show":"1"},{"image":"/resource/image/tenantapi/default/nav04.png","name":"联系客服","link":{"path":"/pages/customer_service/customer_service","name":"联系客服","type":"shop"},"is_show":"1"}],"style":2,"per_line":5,"show_line":2},"styles":{}},{"title":"首页中部轮播图","name":"middle-banner","content":{"enabled":1,"data":[{"is_show":"1","image":"/resource/image/tenantapi/default/index_ad01.png","name":"","link":{"path":"/subpages/common/policyContent","name":"隐私政策","query":{"type":"privacy"},"type":"shop"}}]},"styles":{}},{"id":"l84almsk2uhyf","title":"资讯","name":"news","disabled":1,"content":{},"styles":{}}]','[{"title":"页面设置","name":"page-meta","content":{"title":"首页","bg_type":"2","bg_color":"#2F80ED","bg_image":"/resource/image/tenantapi/default/page_meta_bg01.png","text_color":"2","title_type":"2","title_img":"/resource/image/tenantapi/default/page_mate_title.png"},"styles":{}}]',0,0,1752470401,1752470401);
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (7,1,2,'个人中心','[{"title":"用户信息","name":"user-info","disabled":0,"content":{"nickname_fontsize":"30rpx","bg_type":0,"avatar_style":"circle","avatar_size":"90rpx","bg_color":"#42B476","show_nickname":1,"show_settings_icon":1,"show_msg_icon":1,"show_integral":1,"show_member":1,"show_sn":1,"margin_top":"","msg_icon":"message","settings_icon":"set"},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvdm4mnd9gp9u","title":"会员卡片","name":"member-card","content":{"enabled":1,"gradient_color":"#42B476","gradient_color_end":"#0FC18B","desc":"可使用激活码、积分等激活会员","btn_color":"#F1C68E","show_wave":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"title":"我的服务","name":"my-service","content":{"style":1,"title":"我的服务","data":[{"image":"/resource/image/tenantapi/default/user_setting.png","name":"答题历史","link":{"path":"/subpages/examHistory/examinationHistory","name":"答题历史","type":"mini_exam"},"is_show":"1","icon":"empty-history"},{"image":"/resource/image/tenantapi/default/user_collect.png","name":"我的收藏","link":{"path":"/subpages/examCollection/questionCollection","name":"我的收藏","type":"mini_exam"},"is_show":"1","icon":"bookmark"},{"image":"/resource/image/tenantapi/default/user_kefu.png","name":"我的错题","link":{"path":"/subpages/examError/questionError","name":"错题本","type":"mini_exam"},"is_show":"1","icon":"bug"},{"image":"/resource/image/tenantapi/default/wallet.png","name":"我的积分","link":{"path":"/subpages/integral/integralHistory","name":"积分明细","type":"mini_exam"},"is_show":"1","icon":"money"},{"icon":"write-feather","icon_color":"","name":"我的笔记","link":{"path":"/subpages/examOther/myNoteList","name":"笔记列表","type":"mini_exam"},"is_show":"1"},{"icon":"clock","icon_color":"","name":"我的倒计时","link":{"path":"/subpages/countdown/followList","name":"我的倒计时","type":"mini_exam"},"is_show":"1"},{"icon":"close-square","icon_color":"","name":"我的纠错","link":{"path":"/subpages/examOther/myCorrectionList","name":"我的纠错","type":"mini_exam"},"is_show":"1"}],"enabled":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"title":"个人中心广告图","name":"user-banner","content":{"enabled":1,"data":[{"image":"uploads/images/20260928/20260928175614bebf16248.jpg","name":"","link":{"path":"/subpages/knowledge/index","name":"知识点库","type":"mini_exam"},"is_show":"1"}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvdsk27i0fsj3","title":"更多信息列表","name":"user-menu","content":{"enabled":1,"group_filter":1,"data":[{"icon":"edit-write-fill","icon_color":"","title":"试题管理","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":1,"need_login":0,"link":{"path":"/subpages/examEdit/index","query":{"uid":"{questionLibrary}"},"name":"试题管理","type":"shop"},"is_show":"1"},{"icon":"plane-fill","icon_color":"","title":"商务合作","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/serviceQrCode","query":{},"name":"商务合作","type":"shop"},"is_show":"1"},{"icon":"ticket-fill","icon_color":"","title":"在线帮助","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/helpList","query":{},"name":"在线帮助","type":"shop"},"is_show":"1"},{"icon":"message-fill","icon_color":"","title":"更新订阅","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/update","query":{},"name":"更新订阅","type":"shop"},"is_show":"1"},{"icon":"service-fill","icon_color":"","title":"在线客服","right_text":"","dynamic_text":"","action":"contact","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"tip-fill","icon_color":"","title":"问题反馈","right_text":"","dynamic_text":"","action":"feedback","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"tel-circle-fill","icon_color":"","title":"技术热线","right_text":"","dynamic_text":"customer_wechat","action":"copy_wechat","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"my-simple-fill","icon_color":"","title":"退出登录","right_text":"","dynamic_text":"login_state","action":"login","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvdm4mndtxwas","title":"更多信息列表","name":"user-menu","content":{"enabled":1,"data":[{"icon":"edit-write-fill","icon_color":"","title":"试题管理","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":1,"need_login":0,"link":{"path":"/subpages/examEdit/index","query":{"uid":"{questionLibrary}"},"name":"试题管理","type":"shop"},"is_show":"1"},{"icon":"plane-fill","icon_color":"","title":"商务合作","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/serviceQrCode","query":{},"name":"商务合作","type":"shop"},"is_show":"1"},{"icon":"ticket-fill","icon_color":"","title":"在线帮助","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/helpList","query":{},"name":"在线帮助","type":"shop"},"is_show":"1"},{"icon":"message-fill","icon_color":"","title":"更新订阅","right_text":"","dynamic_text":"","action":"link","group":1,"need_admin":0,"need_login":0,"link":{"path":"/subpages/common/update","query":{},"name":"更新订阅","type":"shop"},"is_show":"1"},{"icon":"service-fill","icon_color":"","title":"在线客服","right_text":"","dynamic_text":"","action":"contact","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"tip-fill","icon_color":"","title":"问题反馈","right_text":"","dynamic_text":"","action":"feedback","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"tel-circle-fill","icon_color":"","title":"技术热线","right_text":"","dynamic_text":"customer_wechat","action":"copy_wechat","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"},{"icon":"my-simple-fill","icon_color":"","title":"退出登录","right_text":"","dynamic_text":"login_state","action":"login","group":2,"need_admin":0,"need_login":0,"link":{},"is_show":"1"}],"group_filter":2},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}}]','[{"title":"页面设置","name":"page-meta","content":{"title":"个人中心","bg_type":"3","bg_color":"#01BEFF","bg_image":"","text_color":"1","title_type":"2","title_img":""},"styles":{}}]',0,1,1752470401,1792504592);
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (8,1,3,'客服设置','[{"id":"mvf0zrwqioiut","title":"公告栏","name":"notice","content":{"enabled":1,"click_action":"none","mode":"horizontal","circular":true,"duration":4000,"speed":160,"show_left_icon":true,"left_icon":"sound","show_right_icon":true,"right_icon":"right","bg_color":"#FDF6EC","font_color":"#E6A23C","arrow_color":"auto","popup_title":"公告","popup_button_text":"知道了","popup_button_bg_color":"","popup_button_font_color":"","data":[{"text":"这是一条公告内容","popup_content":"这是一条公告内容","link":{},"is_show":"1"}]},"styles":{"margin_top":10,"margin_bottom":10,"margin_x":0,"radius_top":5,"radius_bottom":5}},{"id":"mvfay772cyqgd","title":"客服二维码","name":"service-qrcode","content":{"title":"添加客服二维码","qrcode":"uploads/images/20260105/2026010517170044e313596.jpg","remark":""},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvfapy06lhqd7","title":"列表","name":"service-list","content":{"row_type":"wechat","row_label":"客服微信","row_value":"pekf2017","row_icon":"","icon_color":"","link":null},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvfapzc1igbnn","title":"列表","name":"service-list","content":{"row_type":"phone","row_label":"服务热线","row_value":"17787939790","row_icon":"","icon_color":"","link":null},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvfaz2sjabfl5","title":"列表","name":"service-list","content":{"row_type":"text","row_label":"服务时间","row_value":"早上8点-晚10点","row_icon":"","icon_color":"","link":null},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvfamicyxbjwj","title":"按钮","name":"service-button","content":{"btn_text":"微信在线客服","btn_action":"contact","btn_style":"solid","btn_icon":"","btn_color":"","link":null},"styles":{"margin_top":10,"margin_bottom":10,"margin_x":10,"radius_top":0,"radius_bottom":5}},{"id":"mvfamk62gq8s1","title":"按钮","name":"service-button","content":{"btn_text":"问题反馈","btn_action":"feedback","btn_style":"ghost","btn_icon":"","btn_color":"","link":null},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":10,"radius_top":5,"radius_bottom":5}}]','[{"id":"mvdbo3n0txrth","title":"页面设置","name":"page-meta","content":{"title_type":1,"title":"","title_img":"","bg_type":"1","bg_color":"#FFFFFF","bg_image":"","text_color":"2"},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}}]',0,1,1752470401,1792504290);
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (9,1,4,'PC设置','[{"id":"lajcn8d0hzhed","title":"首页轮播图","name":"pc-banner","content":{"enabled":1,"data":[{"image":"/resource/image/tenantapi/default/banner003.png","name":"","link":{"path":"/pages/news/news","name":"文章资讯","type":"shop"}},{"image":"/resource/image/tenantapi/default/banner002.png","name":"","link":{"path":"/pages/collection/collection","name":"我的收藏","type":"shop"}},{"image":"/resource/image/tenantapi/default/banner001.png","name":"","link":{}}]},"styles":{"position":"absolute","left":"40","top":"75px","width":"750px","height":"340px"}}]','',0,0,1752470401,1752470401);
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (10,1,5,'系统风格','{"style_mode":1,"theme_id":8,"main_color":"#1677FF","main_btn_color":"#FFFFFF","aux_color":"#4096FF","aux_btn_color":"#FFFFFF","nav_colors":["#31C9E8","#3D7EFF","#3646FF","#8273F4","#6F9FFF","#7FE9FF"],"themeColorId":3,"topTextColor":"white","navigationBarColor":"#A74BFD","themeColor1":"#A74BFD","themeColor2":"#CB60FF","buttonColor":"white"}','',0,0,1752470401,1793103087);
INSERT INTO `la_decorate_page` (`id`,`tenant_id`,`type`,`name`,`data`,`meta`,`is_home`,`is_use`,`create_time`,`update_time`) VALUES (21,1,1,'首页2','[{"title":"搜索","name":"search","disabled":1,"content":{"placeholder":"好想搜点什么","variant":"default"},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlyscnk2c","title":"考试选择与倒计时","name":"exam-card","content":{"enabled":1,"variant":"default","show_countdown":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"title":"首页轮播图","name":"banner","content":{"enabled":0,"data":[{"image":"/resource/image/tenantapi/default/banner001.png","name":"","link":{"id":6,"name":"来自瓷器的爱","path":"/pages/news_detail/news_detail","query":{"id":6},"type":"article"},"is_show":"1","bg":"/resource/image/tenantapi/default/banner001_bg.png"},{"image":"/resource/image/tenantapi/default/banner002.png","name":"","link":{"id":3,"name":"金山电池公布“沪广深市民绿色生活方式”调查结果","path":"/pages/news_detail/news_detail","query":{"id":3},"type":"article"},"is_show":"1","bg":"/resource/image/tenantapi/default/banner002_bg.png"},{"is_show":"1","image":"/resource/image/tenantapi/default/banner003.png","name":"","link":{"id":1,"name":"让生活更精致！五款居家好物推荐，实用性超高","path":"/pages/news_detail/news_detail","query":{"id":1},"type":"article"},"bg":"/resource/image/tenantapi/default/banner003_bg.png"}],"style":1,"bg_style":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"l84almsk2uhyf","title":"资讯","name":"news","disabled":1,"content":{"limit":5,"show_more":1,"title":"最新资讯","enabled":0},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlyscp2hs","title":"科目切换Tabs","name":"subject-tabs","content":{"enabled":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlysm6icv","title":"数据统计卡","name":"stats","content":{"enabled":1,"variant":"default","show_prize":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlysgbjwl","title":"公告栏","name":"notice","content":{"enabled":1,"variant":"card","data":[{"text":"小程序正式上线啦！找到BUG送会员！","link":{"path":"/subpages/common/serviceQrCode","name":"客服二维码","type":"mini_exam"},"is_show":"1","popup_content":"小程序正式上线啦！找到BUG送会员！"}],"click_action":"popup","popup_title":"送会员","show_left_icon":true,"left_icon":"caring-fill","bg_color":"#FFFFFF","font_color":"#E6A23C","arrow_color":"auto","popup_button_text":"知道了","popup_button_bg_color":"#E6A23C","popup_button_font_color":"#FFFFFF","popup_button_width":200,"popup_button_height":44,"popup_button_radius":22,"mode":"horizontal","circular":true,"speed":160,"show_right_icon":false},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"title":"首页中部轮播图","name":"middle-banner","content":{"enabled":1,"data":[{"is_show":"1","image":"uploads/images/20260928/20260928175614bebf16248.jpg","name":"","link":{"path":"/subpages/knowledge/index","name":"知识点库","type":"mini_exam"}}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlysz0v3u","title":"功能菜单列表","name":"menu-list","content":{"enabled":1,"variant":"default","data":[{"icon":"bigbug","icon_color":"#E0A356","title":"顺序练习","desc":"随心练","link":{"path":"/subpages/exam/questionSetting","name":"答题设置","type":"mini_exam"},"is_show":"1"},{"icon":"calendar","icon_color":"#2F80ED","title":"章节练习","desc":"章节定向练习","link":{"path":"/subpages/examChapter/questionChapter","name":"章节练习","type":"mini_exam"},"is_show":"1"},{"icon":"honor-fill","icon_color":"#F7971E","title":"每日一练","desc":"打卡赢积分","link":{"path":"/subpages/exam/dailyStats","name":"打卡统计","type":"mini_exam"},"is_show":"1"},{"icon":"assign-fill","icon_color":"#FA444D","title":"模拟考试","desc":"仿真模拟","link":{"path":"/subpages/examMn/questionMnSetting","name":"模拟设置","type":"mini_exam"},"is_show":"1"}],"gap":5},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlysk5acv","title":"首页中部三图","name":"middle-image","content":{"enabled":1,"data":[{"image":"uploads/images/20260930/20260930151006848763601.png","link":{"path":"/subpages/examination/examinationQuestionLib","name":"真题模考","type":"mini_exam"},"is_show":"1"},{"image":"uploads/images/20260930/202609301207493e7381484.png","link":{"path":"/subpages/examCollection/questionCollection","name":"我的收藏","type":"mini_exam"},"is_show":"1"},{"image":"uploads/images/20260930/2026093015102960bf73438.png","link":{"path":"/subpages/examError/questionError","name":"错题本","type":"mini_exam"},"is_show":"1"}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvaprlysnildi","title":"图标宫格菜单","name":"grid-menu","content":{"enabled":1,"variant":"default","per_line":4,"data":[{"icon":"empty-search","title":"题目搜索","link":{"path":"/subpages/examOther/questionSearch","name":"题目搜索","type":"mini_exam"},"is_show":"1"},{"icon":"empty-message","title":"信息资讯","link":{"path":"/subpages/news/articleList","name":"资讯列表","type":"mini_exam"},"is_show":"1"},{"icon":"folder-add","title":"资源列表","link":{"path":"/subpages/resource/resourceList","name":"资源列表","type":"mini_exam"},"is_show":"1"},{"icon":"count-fill","title":"积分明细","link":{"path":"/subpages/integral/integralHistory","name":"积分明细","type":"mini_exam"},"is_show":"1"},{"icon":"ai","title":"学习交流","link":{"path":"/subpages/common/serviceQrCode","name":"客服二维码","type":"mini_exam"},"is_show":"1"},{"icon":"assign","title":"答题排行","link":{"path":"/subpages/examOther/questionRank","name":"排行榜","type":"mini_exam"},"is_show":"1"},{"icon":"all","title":"答题记录","link":{"path":"/subpages/examHistory/examinationHistory","name":"答题历史","type":"mini_exam"},"is_show":"1"},{"icon":"time","title":"倒计时","link":{"path":"/subpages/countdown/list","name":"倒计时列表","type":"mini_exam"},"is_show":"1"}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvb3b6t27g1rz","title":"首页弹窗","name":"popup","content":{"enabled":0,"image":"","link":{},"show_type":2,"close_position":1},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}},{"id":"mvckiyqkfih03","title":"导航菜单","name":"nav","content":{"enabled":1,"variant":"default","style":1,"per_line":5,"show_line":2,"data":[{"image":"","name":"导航名称","link":{},"is_show":"1"}]},"styles":{"margin_top":5,"margin_bottom":5,"margin_x":5,"radius_top":5,"radius_bottom":5}}]','[{"title":"页面设置","name":"page-meta","content":{"title":"首页","bg_type":"3","bg_color":"#01BEFF","bg_image":"","text_color":"2","title_type":"2","title_img":""},"styles":{}}]',1,1,1792125831,1792502823);

-- seed data: la_decorate_tabbar (3 rows)
INSERT INTO `la_decorate_tabbar` (`id`,`tenant_id`,`name`,`selected`,`unselected`,`link`,`is_show`,`create_time`,`update_time`) VALUES (28,1,'资源','resource/image/tenantapi/default/tabbar_text_sel.png','resource/image/tenantapi/default/tabbar_text.png','{"path":"\\/subpages\\/resource\\/resourceList","name":"\\u8d44\\u6e90\\u5217\\u8868","type":"mini_exam"}',1,1792070319,1792070319);
INSERT INTO `la_decorate_tabbar` (`id`,`tenant_id`,`name`,`selected`,`unselected`,`link`,`is_show`,`create_time`,`update_time`) VALUES (29,1,'首页','resource/image/tenantapi/default/tabbar_home_sel.png','resource/image/tenantapi/default/tabbar_home.png','{"path":"\\/pages\\/index\\/index","name":"\\u9996\\u9875","type":"mini_exam"}',1,1792070319,1792070319);
INSERT INTO `la_decorate_tabbar` (`id`,`tenant_id`,`name`,`selected`,`unselected`,`link`,`is_show`,`create_time`,`update_time`) VALUES (30,1,'我的','resource/image/tenantapi/default/tabbar_me_sel.png','resource/image/tenantapi/default/tabbar_me.png','{"path":"\\/subpages\\/user\\/member","name":"\\u4f1a\\u5458\\u4e2d\\u5fc3","type":"mini_exam"}',1,1792070319,1792070319);

