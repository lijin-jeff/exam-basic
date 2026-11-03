#!/usr/bin/env node
/**
 * 构建产物新鲜度检查：源码比产物新 → 判定产物过期
 * ------------------------------------------------------------------
 * 用法：
 *   node scripts/check-build-fresh.js                       # 检查默认产物目录
 *   node scripts/check-build-fresh.js --projectPath=<dir>    # 指定产物目录
 * 退出码：0 新鲜 / 1 过期或产物缺失
 */

const path = require('path')
const fs = require('fs')

const PROJECT_DIR = path.resolve(__dirname, '..')

const SOURCE_DIRS = [
  'pages', 'subpages', 'components', 'uni_modules', 'tuniao-ui',
  'libs', 'scss', 'static', 'store', 'util'
]

const SOURCE_FILES = [
  'pages.json', 'manifest.json', 'main.js', 'App.vue',
  'uni.scss', 'index.html', 'sitemap.json'
]

// 这些目录下的改动不参与小程序编译，不该把产物判成过期
const SKIP_DIRS = new Set(['node_modules', 'unpackage', 'dist', '.git', '.hbuilderx', '__tests__', 'scripts'])

function walk(dir, out) {
  let entries
  try {
    entries = fs.readdirSync(dir, { withFileTypes: true })
  } catch (e) {
    return out
  }
  for (const entry of entries) {
    if (entry.isDirectory() && SKIP_DIRS.has(entry.name)) continue
    const full = path.join(dir, entry.name)
    if (entry.isDirectory()) {
      walk(full, out)
    } else if (entry.isFile()) {
      out.push(full)
    }
  }
  return out
}

function newestSource(files) {
  let newest = null
  for (const rel of files) {
    const full = path.join(PROJECT_DIR, rel)
    let stat
    try {
      stat = fs.statSync(full)
    } catch (e) {
      continue
    }
    if (stat.isDirectory()) {
      for (const child of walk(full, [])) {
        const cs = fs.statSync(child)
        if (!newest || cs.mtimeMs > newest.mtimeMs) {
          newest = { file: path.relative(PROJECT_DIR, child), mtimeMs: cs.mtimeMs }
        }
      }
    } else if (!newest || stat.mtimeMs > newest.mtimeMs) {
      newest = { file: rel, mtimeMs: stat.mtimeMs }
    }
  }
  return newest
}

function checkBuildFresh(buildDir) {
  const appJson = path.join(buildDir, 'app.json')
  if (!fs.existsSync(appJson)) {
    return { ok: false, reason: 'missing-build', appJson }
  }
  const builtAt = fs.statSync(appJson).mtimeMs
  const newest = newestSource([...SOURCE_DIRS, ...SOURCE_FILES])
  if (!newest) {
    return { ok: false, reason: 'no-source', appJson }
  }
  return {
    ok: newest.mtimeMs <= builtAt,
    builtAt,
    newest,
    newestAt: newest.mtimeMs,
    appJson
  }
}

function formatTime(ms) {
  return new Date(ms).toLocaleString('zh-CN', { hour12: false })
}

function parseArg(argv, name) {
  const hit = argv.slice(2).find((a) => a.startsWith(`--${name}=`))
  return hit ? hit.split('=').slice(1).join('=') : undefined
}

function main() {
  const buildDir = path.resolve(
    PROJECT_DIR,
    parseArg(process.argv, 'projectPath') || path.join('unpackage', 'dist', 'build', 'mp-weixin')
  )
  const result = checkBuildFresh(buildDir)

  if (result.reason === 'missing-build') {
    console.error('[build-fresh] 找不到构建产物：' + result.appJson)
    console.error('  请先在 HBuilderX 执行「发行 → 小程序-微信」，或 --projectPath 指定产物目录。')
    process.exit(1)
  }
  if (result.reason === 'no-source') {
    console.error('[build-fresh] 未找到参与编译的源码文件，无法判定新鲜度（目录被移动？）')
    process.exit(1)
  }

  const newer = (result.newestAt - result.builtAt) / 60000
  if (!result.ok) {
    console.error('\n[build-fresh] ❌ 构建产物已过期，直接上传会把旧代码发上线')
    console.error(`  源码最新改动：${result.newest.file}  ${formatTime(result.newestAt)}`)
    console.error(`  产物 app.json：              ${formatTime(result.builtAt)}  （落后 ${newer.toFixed(1)} 分钟）`)
    console.error('  处理：在 HBuilderX 重新「发行 → 小程序-微信」后再上传。\n')
    process.exit(1)
  }

  console.log(`[build-fresh] OK: 产物不早于源码（app.json ${formatTime(result.builtAt)}）`)
}

if (require.main === module) main()

module.exports = { checkBuildFresh, formatTime }
