#!/usr/bin/env node
/**
 * 小程序 appid 守卫：修复 HBuilderX 编译对 appid 的游客态降级
 * ------------------------------------------------------------------
 * HBuilderX 发行 mp-weixin 时若拿不到「登录账号 ↔ 基础应用」关联的 appid，
 * 会把 manifest.json 的 mp-weixin.appid 回写成 null，产物 project.config.json
 * 随之变成 touristappid，导致预览异常、release:check 门禁拦截。
 * 本脚本把两处一起回填，真实 appid 取值优先级：
 *   ci.config.example.json > ci.config.json > 环境变量 WX_APPID
 *
 * 用法：
 *   node scripts/mp-appid-guard.js                      # 修复 manifest + 发行/调试两份产物
 *   node scripts/mp-appid-guard.js --check              # 只检查不改动
 *   node scripts/mp-appid-guard.js --projectPath=<dir>  # 只处理指定产物目录
 *
 * 退出码：0 正常（含已修复）/ 1 无法确定真实 appid
 */

const path = require('path')
const fs = require('fs')

const PROJECT_DIR = path.resolve(__dirname, '..')
const MANIFEST_FILE = path.join(PROJECT_DIR, 'manifest.json')

const PLACEHOLDER_APPID = 'touristappid'

function readJsonSafe(file) {
  try {
    return JSON.parse(fs.readFileSync(file, 'utf8'))
  } catch (e) {
    return null
  }
}

// 真实 appid 单一来源：模板 > 本地配置 > 环境变量；游客态与空值一律视为无效
function resolveRealAppid(cwd = PROJECT_DIR) {
  const example = readJsonSafe(path.join(cwd, 'ci.config.example.json'))
  const local = readJsonSafe(path.join(cwd, 'ci.config.json'))
  for (const candidate of [example && example.appid, local && local.appid, process.env.WX_APPID]) {
    if (typeof candidate === 'string' && candidate && candidate !== PLACEHOLDER_APPID) return candidate
  }
  return ''
}

function mpSectionStart(content) {
  const quoted = content.indexOf('"mp-weixin"')
  const bare = content.indexOf('mp-weixin')
  if (quoted === -1 && bare === -1) return -1
  if (quoted === -1) return bare
  if (bare === -1) return quoted
  return Math.min(quoted, bare)
}

// manifest.json 带注释，不能 JSON.parse/stringify，只做定点替换
function patchAppidIn(text, startIdx, appid) {
  const section = text.slice(startIdx)
  const hit = /"appid"\s*:\s*(null|"(?:[^"\\]|\\.)*")/.exec(section)
  if (!hit) return { changed: false, missing: true }
  const raw = hit[1]
  const current = raw === 'null' ? '' : raw.slice(1, -1)
  if (current === appid) return { changed: false, missing: false, current }
  const before = section.slice(0, hit.index + hit[0].indexOf(raw))
  const after = section.slice(hit.index + hit[0].indexOf(raw) + raw.length)
  return { changed: true, missing: false, current, text: text.slice(0, startIdx) + before + `"${appid}"` + after }
}

function repairManifest(appid, { check = false, file = MANIFEST_FILE } = {}) {
  if (!fs.existsSync(file)) return { file, status: 'missing' }
  const content = fs.readFileSync(file, 'utf8')
  const start = mpSectionStart(content)
  if (start === -1) return { file, status: 'no-mp-weixin' }
  const result = patchAppidIn(content, start, appid)
  if (result.missing) return { file, status: 'no-appid-field' }
  if (!result.changed) return { file, status: 'ok', appid: appid }
  if (!check) fs.writeFileSync(file, result.text)
  return { file, status: 'repaired', from: result.current || '<空>', appid }
}

function repairProjectConfig(dir, appid, { check = false } = {}) {
  const file = path.join(dir, 'project.config.json')
  if (!fs.existsSync(file)) return { file, status: 'missing' }
  const content = fs.readFileSync(file, 'utf8')
  const result = patchAppidIn(content, 0, appid)
  if (result.missing) return { file, status: 'no-appid-field' }
  if (!result.changed) return { file, status: 'ok', appid }
  if (!check) fs.writeFileSync(file, result.text)
  return { file, status: 'repaired', from: result.current || '<空>', appid }
}

// 未指定 --projectPath 时，发行与调试两份产物都覆盖，避免开发者工具打开 dev 目录仍是游客态
function defaultProjectPaths(cwd = PROJECT_DIR) {
  return [
    path.join(cwd, 'unpackage', 'dist', 'build', 'mp-weixin'),
    path.join(cwd, 'unpackage', 'dist', 'dev', 'mp-weixin'),
  ]
}

function runGuard({ check = false, projectPaths = defaultProjectPaths(), appid, cwd = PROJECT_DIR, log = console.log } = {}) {
  const realAppid = appid || resolveRealAppid(cwd)
  if (!realAppid) {
    return { ok: false, appid: '', results: [], message: '未能确定真实 appid：请在 ci.config.example.json 填写 appid，或设置环境变量 WX_APPID' }
  }
  const results = [repairManifest(realAppid, { check, file: path.join(cwd, 'manifest.json') })]
  for (const dir of projectPaths.filter((dir) => fs.existsSync(dir))) {
    results.push(repairProjectConfig(dir, realAppid, { check }))
  }
  for (const r of results) {
    const rel = path.relative(cwd, r.file) || path.basename(r.file)
    if (r.status === 'repaired') log(`[appid-guard] ${check ? '待修复' : '已修复'} ${rel}: ${r.from} → ${r.appid}`)
    else if (r.status === 'ok') log(`[appid-guard] OK ${rel} appid=${r.appid}`)
    else log(`[appid-guard] 跳过 ${rel}（${r.status}）`)
  }
  return { ok: true, appid: realAppid, results }
}

function parseArg(argv, name) {
  const hit = argv.slice(2).find((a) => a.startsWith(`--${name}=`))
  return hit ? hit.split('=').slice(1).join('=') : undefined
}

function main() {
  const argv = process.argv
  const single = parseArg(argv, 'projectPath')
  const out = runGuard({
    check: argv.includes('--check'),
    projectPaths: single ? [path.resolve(single)] : defaultProjectPaths(),
  })
  if (!out.ok) {
    console.error(`[appid-guard] ❌ ${out.message}`)
    process.exit(1)
  }
}

if (require.main === module) main()

module.exports = { resolveRealAppid, repairManifest, repairProjectConfig, runGuard, defaultProjectPaths }
