#!/usr/bin/env node
/**
 * 微信小程序命令行上传 / 预览（miniprogram-ci）
 * ------------------------------------------------------------------
 * 私钥安全：脚本只引用「私钥文件路径」，绝不读取或写入私钥内容。
 * 私钥路径来源（优先级从高到低）：
 *   1) 命令行 --key=/abs/path/private.xxxx.key
 *   2) 环境变量 WX_PRIVATE_KEY_PATH
 *   3) 本地配置文件 ci.config.json 的 privateKeyPath（该文件已 .gitignore，勿提交）
 *
 * 用法：
 *   node scripts/ci-upload.js --version=1.0.0 --desc="修复知识点编辑"            # 上传
 *   node scripts/ci-upload.js --mode=preview --version=1.0.0                     # 生成预览二维码
 *   node scripts/ci-upload.js --key="D:\\path\\private.xxx.key" --robot=2
 *
 * 可用参数：--appid --key --projectPath --version --desc --robot --mode(upload|preview) --force
 *   --force：跳过「构建产物已过期」拦截（默认会拦，避免把旧产物发上线）
 *   上传前会自动回填 appid：HBuilderX 编译会把 manifest.json 的 mp-weixin.appid 清成 null、
 *   产物 project.config.json 清成 touristappid，此处按上传所用 appid 一并修复（见 mp-appid-guard.js）
 */

const path = require('path')
const fs = require('fs')

function parseArgs(argv) {
  const args = {}
  for (const a of argv.slice(2)) {
    const m = /^--([^=]+)(?:=(.*))?$/.exec(a)
    if (m) args[m[1]] = m[2] === undefined ? true : m[2]
  }
  return args
}

function loadLocalConfig() {
  const p = path.resolve(process.cwd(), 'ci.config.json')
  if (fs.existsSync(p)) {
    try { return JSON.parse(fs.readFileSync(p, 'utf8')) } catch (e) {
      console.error('[ci-upload] 解析 ci.config.json 失败:', e.message)
    }
  }
  return {}
}

function first(...vals) {
  for (const v of vals) {
    if (v !== undefined && v !== null && v !== '' && v !== true) return v
  }
  return undefined
}

async function main() {
  const args = parseArgs(process.argv)
  const cfg = loadLocalConfig()
  const env = process.env

  const appid = first(args.appid, env.WX_APPID, cfg.appid, 'wxe4a9b449d84d37a3')
  const privateKeyPath = first(args.key, env.WX_PRIVATE_KEY_PATH, cfg.privateKeyPath)
  const projectPath = path.resolve(
    first(args.projectPath, env.WX_PROJECT_PATH, cfg.projectPath,
      path.join('unpackage', 'dist', 'build', 'mp-weixin'))
  )
  const pkg = require(path.join(process.cwd(), 'package.json'))
  const version = first(args.version, cfg.version, pkg.version, '1.0.0')
  const desc = first(args.desc, 'miniprogram-ci 上传 ' + new Date().toLocaleString('zh-CN'))
  const robot = Number(first(args.robot, cfg.robot, 1))
  const mode = String(first(args.mode, cfg.mode, 'upload')).toLowerCase()

  if (!privateKeyPath) {
    console.error(
      '\n[ci-upload] 未指定小程序私钥路径。请任选其一：\n' +
      '  1) 命令行：--key="D:\\\\path\\\\private.' + appid + '.key"\n' +
      '  2) 环境变量：WX_PRIVATE_KEY_PATH\n' +
      '  3) 复制 ci.config.example.json 为 ci.config.json 并填 privateKeyPath（该文件勿提交）\n'
    )
    process.exit(1)
  }
  if (!fs.existsSync(privateKeyPath)) {
    console.error('[ci-upload] 私钥文件不存在：' + privateKeyPath)
    process.exit(1)
  }
  if (!fs.existsSync(path.join(projectPath, 'app.json'))) {
    console.error(
      '[ci-upload] 构建产物无效（缺 app.json）：' + projectPath +
      '\n  请先用 HBuilderX 发行/构建到微信小程序，或指定 --projectPath。'
    )
    process.exit(1)
  }

  // 产物比源码旧时拦下：miniprogram-ci 传的是目录内容，不会替你重新编译
  const { checkBuildFresh, formatTime } = require('./check-build-fresh')
  const fresh = checkBuildFresh(projectPath)
  if (!fresh.ok && fresh.newest) {
    if (args.force) {
      console.warn('[ci-upload] ⚠️ 构建产物已过期（源码 ' + fresh.newest.file + ' 晚于 app.json），已用 --force 跳过')
    } else {
      console.error(
        '\n[ci-upload] ❌ 构建产物已过期，请先在 HBuilderX 重新「发行 → 小程序-微信」\n' +
        '  源码最新改动：' + fresh.newest.file + '  ' + formatTime(fresh.newestAt) + '\n' +
        '  产物 app.json：            ' + formatTime(fresh.builtAt) + '\n' +
        '  确认要带旧产物上传：加 --force\n'
      )
      process.exit(1)
    }
  } else if (fresh.ok) {
    console.log('[ci-upload] 构建产物新鲜度检查通过')
  } else {
    console.warn('[ci-upload] ⚠️ 未找到参与编译的源码文件，跳过新鲜度检查')
  }

  // PC 尺度适配（方案 1b）：给产物 wxss 追加 @media(≥750px) 的 rpx→px 覆盖（1rpx = 0.5px），
  // 否则 PC 窗口下 rpx 被同比放大、整页按 375 基准的 2 倍渲染。幂等，重复执行不会叠加。
  const { applyPcScale } = require('./pc-wxss-scale')
  const pcScale = applyPcScale(projectPath)
  console.log(
    `[ci-upload] PC 尺度覆盖：${pcScale.files} 个 wxss / ${pcScale.rules} 条规则，` +
    `wxss ${(pcScale.total / 1024).toFixed(0)}KB（+${(pcScale.addedBytes / 1024).toFixed(0)}KB）`
  )

  // HBuilderX 编译会把 manifest/产物的 appid 降级成游客态，上传前按上传用的 appid 自愈
  const { runGuard } = require('./mp-appid-guard')
  runGuard({ projectPaths: [projectPath], appid })

  let ci
  try { ci = require('miniprogram-ci') } catch (e) {
    console.error('[ci-upload] 未安装 miniprogram-ci，请先执行：npm i -D miniprogram-ci')
    process.exit(1)
  }

  const project = new ci.Project({
    appid,
    type: 'miniProgram',
    projectPath,
    privateKeyPath,
    ignores: ['node_modules/**/*'],
  })

  console.log(`[ci-upload] appid=${appid} mode=${mode} version=${version} robot=${robot}`)
  console.log(`[ci-upload] projectPath=${projectPath}`)

  if (mode === 'preview') {
    const outDir = path.resolve(first(cfg.previewDir, 'unpackage/dist/preview'))
    const info = await ci.preview({
      project, version, desc, robot,
      qrcodeFormat: 'terminal',
      qrcodeOutputDest: path.join(outDir, 'qrcode.jpg'),
      onProgress: () => {},
    })
    console.log('[ci-upload] 预览已生成（终端二维码见上，图片见 qrcode.jpg）', info && info.subPackageInfo ? '(含分包)' : '')
    return
  }

  const result = await ci.upload({
    project,
    version,
    desc,
    robot,
    onProgress: (p) => {
      if (p && typeof p._msg === 'string') process.stdout.write('.')
    },
    // 如需覆盖编译设置，可在此传 setting: { es6, minify, ... }
  })
  console.log('\n[ci-upload] ✅ 上传成功，请到「小程序后台 → 版本管理」查看开发版本。')
  if (result) console.log('[ci-upload] 返回：', JSON.stringify({ appid: result.appid, version: result.version }, null, 0))
}

main().catch((e) => {
  console.error('\n[ci-upload] ❌ 失败：', e && e.message ? e.message : e)
  if (e && e.errCode) console.error('errCode:', e.errCode)
  process.exit(1)
})
