#!/usr/bin/env node
/**
 * 版本号单一来源：package.json 的 version
 * ------------------------------------------------------------------
 * 同步到：
 *   - package-lock.json      （根 version 与 packages[""].version）
 *   - manifest.json          （versionName / versionCode）
 *   - ci.config.example.json （version）
 *   - ci.config.json         （存在才同步，本地文件，不入库）
 *
 * 用法：
 *   node scripts/release-version.mjs --set=3.8.74    # 写入指定版本
 *   node scripts/release-version.mjs --bump=patch    # patch/minor/major 自增后写入
 *   node scripts/release-version.mjs --check         # 只校验，漂移则退出码 1（CI 用）
 *
 * versionCode 取版本号数字拼接（1.0.6 → 106，3.8.73 → 3873），与历史上传口径一致。
 * 脚本只做定向正则替换，不 JSON.parse：manifest.json 含注释，重排会引入无关 diff。
 */

import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const PACKAGE_FILE = path.join(ROOT, 'package.json')
const LOCK_FILE = path.join(ROOT, 'package-lock.json')
const MANIFEST_FILE = path.join(ROOT, 'manifest.json')
const EXAMPLE_CI_FILE = path.join(ROOT, 'ci.config.example.json')
const LOCAL_CI_FILE = path.join(ROOT, 'ci.config.json')

const SEMVER = /^(\d+)\.(\d+)\.(\d+)$/

function parseArgs(argv) {
  const args = {}
  for (const raw of argv.slice(2)) {
    const m = /^--([^=]+)(?:=(.*))?$/.exec(raw)
    if (m) args[m[1]] = m[2] === undefined ? true : m[2]
  }
  return args
}

function readJson(file) {
  return JSON.parse(fs.readFileSync(file, 'utf8'))
}

function readPackageVersion() {
  const version = readJson(PACKAGE_FILE).version
  if (!SEMVER.test(String(version))) {
    fail(`package.json 的 version 不是 x.y.z：${version}`)
  }
  return String(version)
}

function versionCodeOf(version) {
  const code = Number(version.replace(/\./g, ''))
  if (!Number.isSafeInteger(code) || code > 2147483647) {
    fail(`version 无法折算为合理的 versionCode：${version}`)
  }
  return String(code)
}

function bump(version, type) {
  const [major, minor, patch] = version.split('.').map(Number)
  if (type === 'major') return `${major + 1}.0.0`
  if (type === 'minor') return `${major}.${minor + 1}.0`
  if (type === 'patch') return `${major}.${minor}.${patch + 1}`
  fail(`--bump 只支持 patch/minor/major：${type}`)
}

function replaceOnce(content, pattern, replacement, label, file) {
  if (!pattern.test(content)) {
    fail(`${path.basename(file)} 中找不到 ${label}，脚本已中止（请先确认文件结构）`)
  }
  return content.replace(pattern, replacement)
}

function syncManifest(version) {
  let content = fs.readFileSync(MANIFEST_FILE, 'utf8')
  const versionCode = versionCodeOf(version)
  content = replaceOnce(content, /("versionName"\s*:\s*")[^"]*(")/, `$1${version}$2`, 'versionName', MANIFEST_FILE)
  content = replaceOnce(content, /("versionCode"\s*:\s*")[^"]*(")/, `$1${versionCode}$2`, 'versionCode', MANIFEST_FILE)
  fs.writeFileSync(MANIFEST_FILE, content)
}

function syncPackage(version) {
  let content = fs.readFileSync(PACKAGE_FILE, 'utf8')
  content = replaceOnce(content, /("version"\s*:\s*")[^"]*(")/, `$1${version}$2`, 'version', PACKAGE_FILE)
  fs.writeFileSync(PACKAGE_FILE, content)
}

function syncLock(version) {
  const lock = readJson(LOCK_FILE)
  const changed = []
  if (lock.version !== version) changed.push('version')
  if (lock.packages && lock.packages[''] && lock.packages[''].version !== version) {
    changed.push('packages[""].version')
  }
  if (changed.length === 0) return
  if (lock.version !== version) lock.version = version
  if (lock.packages && lock.packages['']) lock.packages[''].version = version
  fs.writeFileSync(LOCK_FILE, JSON.stringify(lock, null, 2) + '\n')
  console.log(`  已同步 package-lock.json (${changed.join(', ')})`)
}

function syncCiConfig(file, version) {
  if (!fs.existsSync(file)) return
  let content = fs.readFileSync(file, 'utf8')
  const next = replaceOnce(content, /("version"\s*:\s*")[^"]*(")/, `$1${version}$2`, 'version', file)
  if (next !== content) {
    fs.writeFileSync(file, next)
    console.log(`  已同步 ${path.basename(file)}`)
  }
}

function expectedAppid() {
  if (!fs.existsSync(EXAMPLE_CI_FILE)) return ''
  const appid = readJson(EXAMPLE_CI_FILE).appid
  return appid && appid !== 'touristappid' ? String(appid) : ''
}

function manifestSection(content, key) {
  const start = content.indexOf(`"${key}"`)
  if (start === -1) return ''
  return content.slice(start)
}

function mpWeixinAppid(content) {
  const section = manifestSection(content, 'mp-weixin')
  const m = /("appid"\s*:\s*)(null|"[^"]*")/.exec(section)
  if (!m) return null
  return m[2] === 'null' ? '' : m[2].slice(1, -1)
}

function collectVersionIssues(version) {
  const issues = []
  const code = versionCodeOf(version)

  if (fs.existsSync(LOCK_FILE)) {
    const lock = readJson(LOCK_FILE)
    if (lock.version !== version) issues.push(`package-lock.json version=${lock.version}，应为 ${version}`)
    const rootPkg = lock.packages && lock.packages['']
    if (rootPkg && rootPkg.version !== version) {
      issues.push(`package-lock.json packages[""].version=${rootPkg.version}，应为 ${version}`)
    }
  }

  const manifest = fs.readFileSync(MANIFEST_FILE, 'utf8')
  const nameMatch = /"versionName"\s*:\s*"([^"]*)"/.exec(manifest)
  const codeMatch = /"versionCode"\s*:\s*"([^"]*)"/.exec(manifest)
  if (!nameMatch || nameMatch[1] !== version) {
    issues.push(`manifest.json versionName=${nameMatch ? nameMatch[1] : '<缺失>'}，应为 ${version}`)
  }
  if (!codeMatch || codeMatch[1] !== code) {
    issues.push(`manifest.json versionCode=${codeMatch ? codeMatch[1] : '<缺失>'}，应为 ${code}`)
  }

  for (const file of [EXAMPLE_CI_FILE, LOCAL_CI_FILE]) {
    if (!fs.existsSync(file)) continue
    const cfg = readJson(file)
    if (cfg.version !== version) {
      issues.push(`${path.basename(file)} version=${cfg.version}，应为 ${version}`)
    }
  }

  return issues
}

function collectReleaseConfigIssues() {
  const issues = []
  const manifest = fs.readFileSync(MANIFEST_FILE, 'utf8')
  const appid = mpWeixinAppid(manifest)
  const expected = expectedAppid()

  if (appid === null) {
    issues.push('manifest.json mp-weixin 缺少 appid')
  } else if (!appid || appid === 'touristappid') {
    issues.push('manifest.json mp-weixin.appid 为空/游客态，无法构建与上传')
  } else if (expected && appid !== expected) {
    issues.push(`manifest.json mp-weixin.appid=${appid} 与 ci.config.example.json=${expected} 不一致`)
  }

  const urlCheck = /"urlCheck"\s*:\s*(true|false)/.exec(manifestSection(manifest, 'mp-weixin'))
  if (!urlCheck || urlCheck[1] !== 'true') {
    issues.push('manifest.json mp-weixin.setting.urlCheck 必须为 true（上线需走域名白名单校验）')
  }

  const privacy = /"__usePrivacyCheck__"\s*:\s*(true|false)/.exec(manifestSection(manifest, 'mp-weixin'))
  if (!privacy || privacy[1] !== 'true') {
    issues.push('manifest.json mp-weixin.__usePrivacyCheck__ 必须为 true（隐私接口需用户授权）')
  }

  return issues
}

function fixAppid() {
  const expected = expectedAppid()
  if (!expected) {
    fail('ci.config.example.json 未配置有效 appid，无法修复 manifest')
  }
  let content = fs.readFileSync(MANIFEST_FILE, 'utf8')
  const start = content.indexOf('"mp-weixin"')
  if (start === -1) fail('manifest.json 缺少 mp-weixin 段')
  const head = content.slice(0, start)
  const tail = content.slice(start)
  if (!/"appid"\s*:\s*(null|"[^"]*")/.test(tail)) {
    fail('manifest.json mp-weixin 段内找不到 appid')
  }
  const nextTail = tail.replace(/("appid"\s*:\s*)(null|"[^"]*")/, `$1"${expected}"`)
  if (nextTail !== tail) {
    fs.writeFileSync(MANIFEST_FILE, head + nextTail)
    console.log(`  已修复 manifest.json mp-weixin.appid=${expected}`)
  }
}

function report(title, issues) {
  if (issues.length === 0) {
    console.log(`OK: ${title}无漂移`)
    return true
  }
  console.error(`FAIL: ${title}存在 ${issues.length} 处问题`)
  for (const issue of issues) console.error(`  - ${issue}`)
  return false
}

function fail(message) {
  console.error(`[release-version] ${message}`)
  process.exit(1)
}

function main() {
  const args = parseArgs(process.argv)
  const current = readPackageVersion()

  if (args.set !== undefined || args.bump !== undefined) {
    const version = args.bump !== undefined ? bump(current, String(args.bump)) : String(args.set)
    if (!SEMVER.test(version)) fail(`版本号必须形如 x.y.z：${version}`)
    if (version === current) {
      console.log(`版本号已是 ${version}，仅复核发布配置`)
    } else {
      console.log(`[release-version] ${current} → ${version}（versionCode=${versionCodeOf(version)}）`)
    }

    syncPackage(version)
    syncManifest(version)
    syncLock(version)
    syncCiConfig(EXAMPLE_CI_FILE, version)
    syncCiConfig(LOCAL_CI_FILE, version)
    fixAppid()
  }

  const version = readPackageVersion()
  console.log(`[release-version] 基准版本 ${version}（versionCode=${versionCodeOf(version)}）`)

  const versionOk = report('版本号', collectVersionIssues(version))
  const configOk = report('发布配置', collectReleaseConfigIssues())

  if (!versionOk || !configOk) {
    console.error('\n修复：node scripts/release-version.mjs --set=' + version)
    process.exit(1)
  }
  console.log('PASS: 版本号与发布配置一致')
}

main()
