#!/usr/bin/env node
/**
 * PC 端尺度适配（方案 1b）：给构建产物 wxss 追加 @media (min-width:750px) 覆盖块
 * ------------------------------------------------------------------
 * 背景：小程序 rpx = 窗口宽/750，PC 窗口越宽 1rpx 越大（1024 宽时 1.37px，2056 宽时 2.7px），
 *       在电脑上整页元素被同比放大。这里在 ≥750px 断点下把 1rpx 折成 0.5px：
 *       设计稿 750rpx = 375 逻辑 px，等于按手机视觉尺寸渲染，元素不再随窗口宽度变粗变大。
 *       （按 1:1 折成 1px 只是“封顶”，字号仍是手机的 2 倍，故系数取 0.5。）
 *
 * 只改 unpackage/dist/build/mp-weixin 产物，源码不动；HBuilderX publish 会清空产物，
 * 所以由 ci-upload.js 在上传前调用，也可手动执行：npm run mp:pc-scale
 *
 * 可重复执行：上一次生成的块会先被删除再重建。
 *
 * 覆盖范围：
 *   1) 顶层规则（含 tuniao-ui 组件库）
 *   2) 条件为 px 的 @media 内规则：合并成 `@media <cond> and (min-width:750px)`
 *      （条件本身含 rpx 的 @media 不动：`max-width:375rpx` 恒等于窗口的一半，任何宽度都不成立）
 *   3) @keyframes：按原步骤名复制一份 px 版，包在 @media 里覆盖同名动画
 *   4) 模板静态内联 style（style="font-size:22rpx"）：给该元素追加 `pcpx-<hash>` 类，
 *      覆盖规则写进 app.wxss 的 @media 块并带 !important（只有 !important 能压过内联样式）
 * 仍不处理：JS 动态绑定的 :style（值在运行时拼装，产物里是 {{...}}），需在源码侧用 util/pcScale.js。
 */

const path = require('path')
const fs = require('fs')
const crypto = require('crypto')

const PROJECT_DIR = path.resolve(__dirname, '..')
const MARK_START = '/* pc-rpx-scale:start */'
const MARK_END = '/* pc-rpx-scale:end */'
const INLINE_START = '/* pc-inline:start */'
const INLINE_END = '/* pc-inline:end */'
const RX_RPX = /(-?\d*\.?\d+)rpx/g

function stripGenerated(css) {
  const i = css.indexOf(MARK_START)
  if (i === -1) return css
  const j = css.indexOf(MARK_END, i)
  return j === -1 ? css.slice(0, i) : css.slice(0, i) + css.slice(j + MARK_END.length)
}

/** 扫描顶层块：{ prelude, body }，跳过字符串与注释，@import 之类的语句不算块 */
function parseTopLevel(css) {
  const blocks = []
  let i = 0
  let depth = 0
  let preludeStart = 0
  let bodyStart = -1
  let quote = null
  while (i < css.length) {
    const c = css[i]
    if (quote) {
      if (c === '\\') i++
      else if (c === quote) quote = null
      i++
      continue
    }
    if (c === '/' && css[i + 1] === '*') {
      const end = css.indexOf('*/', i + 2)
      i = end === -1 ? css.length : end + 2
      continue
    }
    if (c === '"' || c === "'") { quote = c; i++; continue }
    if (c === '{') {
      if (depth === 0) bodyStart = i + 1
      depth++
    } else if (c === '}') {
      depth--
      if (depth === 0) {
        blocks.push({
          prelude: css.slice(preludeStart, bodyStart - 1).trim(),
          body: css.slice(bodyStart, i)
        })
        preludeStart = i + 1
      }
    } else if (c === ';' && depth === 0) {
      preludeStart = i + 1
    }
    i++
  }
  return blocks
}

/** 按分号切声明，忽略括号/引号内的分号 */
function splitDeclarations(body) {
  const out = []
  let buf = ''
  let paren = 0
  let quote = null
  for (let i = 0; i < body.length; i++) {
    const c = body[i]
    if (quote) {
      buf += c
      if (c === '\\') { buf += body[++i] || ''; continue }
      if (c === quote) quote = null
      continue
    }
    if (c === '"' || c === "'") { quote = c; buf += c; continue }
    if (c === '(') paren++
    else if (c === ')') paren--
    if (c === ';' && paren === 0) { out.push(buf); buf = ''; continue }
    buf += c
  }
  out.push(buf)
  return out
}

function rpxToPx(value, factor) {
  return value.replace(RX_RPX, (m, num) => {
    const v = Number(num) * factor
    return (Number.isInteger(v) ? v : Math.round(v * 100) / 100) + 'px'
  })
}

/** 取出 body 里需要折成 px 的声明 */
function convertDecls(body, factor) {
  const out = []
  for (const raw of splitDeclarations(body)) {
    const decl = raw.replace(/\/\*[\s\S]*?\*\//g, '').trim()
    if (!decl || !/\d\s*rpx\b/.test(decl)) continue
    out.push(rpxToPx(decl, factor))
  }
  return out
}

const stripComments = (s) => s.replace(/\/\*[\s\S]*?\*\//g, '').trim()

/** 给单个 wxss 文本追加覆盖块，返回 { css, rules, decls } */
function transformCss(css, { minWidth, factor }) {
  const source = stripGenerated(css)
  const overrides = []
  const atBlocks = []
  let decls = 0
  const mediaWrap = '@media (min-width:' + minWidth + 'px)'

  for (const { prelude, body } of parseTopLevel(source)) {
    const bare = stripComments(prelude)
    if (!bare) continue

    // 顶层普通规则
    if (!bare.startsWith('@')) {
      const converted = convertDecls(body, factor)
      if (converted.length) {
        overrides.push(prelude + '{' + converted.join(';') + '}')
        decls += converted.length
      }
      continue
    }

    // @keyframes：整份步骤按 px 重建，媒体查询内同名覆盖
    if (/^@(?:-\w+-)?keyframes\b/.test(bare)) {
      const steps = []
      for (const step of parseTopLevel(body)) {
        steps.push(step.prelude + '{' + splitDeclarations(step.body).map((d) => d.trim()).filter(Boolean).map((d) => rpxToPx(d, factor)).join(';') + '}')
      }
      if (steps.length && /\d\s*rpx\b/.test(body)) {
        atBlocks.push(mediaWrap + '{' + bare + '{' + steps.join('\n') + '}}')
        decls++
      }
      continue
    }

    // @media：条件里带 rpx 的（如 max-width:375rpx）恒不成立，跳过；px 条件的把内层规则合并进断点
    if (/^@media\b/.test(bare)) {
      const cond = bare.slice(6).trim()
      if (/\d\s*rpx\b/.test(cond)) continue
      const inner = []
      for (const rule of parseTopLevel(body)) {
        const ruleBare = stripComments(rule.prelude)
        if (!ruleBare || ruleBare.startsWith('@')) continue
        const converted = convertDecls(rule.body, factor)
        if (converted.length) {
          inner.push(rule.prelude + '{' + converted.join(';') + '}')
          decls += converted.length
        }
      }
      if (inner.length) atBlocks.push('@media ' + cond + ' and (min-width:' + minWidth + 'px){' + inner.join('\n') + '}')
    }
  }

  if (!overrides.length && !atBlocks.length) return { css: source, rules: 0, decls: 0 }

  const parts = []
  if (overrides.length) parts.push(mediaWrap + '{' + overrides.join('\n') + '}')
  for (const b of atBlocks) parts.push(b)
  const block = '\n' + MARK_START + '\n' + parts.join('\n') + '\n' + MARK_END + '\n'
  return { css: source + block, rules: overrides.length + atBlocks.length, decls }
}

function walk(dir, out, ext) {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name)
    if (entry.isDirectory()) walk(full, out, ext)
    else if (entry.isFile() && entry.name.endsWith(ext)) out.push(full)
  }
  return out
}

/** 声明串去掉已有 !important 后补上 */
function withImportant(decls) {
  return decls
    .split(';')
    .map((d) => d.replace(/!\s*important\s*$/i, '').trim())
    .filter(Boolean)
    .map((d) => d + '!important')
    .join(';')
}

/**
 * 模板静态内联 rpx → PC 覆盖类
 * 元素保留原内联样式（移动端零改动），只额外挂 pcpx-<hash> 类；
 * 覆盖规则集中在 app.wxss，且只在 ≥minWidth 生效。
 */
function applyInlineStyles(buildDir, options = {}) {
  const minWidth = Number(options.minWidth) || 750
  const factor = options.factor === undefined ? 0.5 : Number(options.factor)
  const rules = new Map()
  let attrs = 0

  for (const file of walk(buildDir, [], '.wxml')) {
    const src = fs.readFileSync(file, 'utf8')
    const next = src.replace(/<([a-zA-Z][\w:.-]*)((?:"[^"]*"|'[^']*'|[^>"'])*?)(\/?)>/g, (tag, name, rawAttrs, selfClose) => {
      const styleMatch = /(^|\s)style="([^"]*)"/.exec(rawAttrs)
      if (!styleMatch) return tag
      const styleVal = styleMatch[2]
      // 动态拼接的 style（{{...}}）在运行时才有值，构建期无法静态改写
      if (styleVal.includes('{{')) return tag
      const rpxDecls = splitDeclarations(styleVal).map((d) => d.trim()).filter((d) => /\d\s*rpx\b/.test(d))
      if (!rpxDecls.length) return tag

      const pxDecls = rpxDecls.map((d) => rpxToPx(d, factor)).join(';')
      const cls = 'pcpx-' + crypto.createHash('md5').update(pxDecls).digest('hex').slice(0, 8)
      if (!rules.has(cls)) rules.set(cls, pxDecls)
      attrs++

      const classMatch = /(^|\s)class="([^"]*)"/.exec(rawAttrs)
      let attrsOut
      if (classMatch) {
        if (classMatch[2].split(/\s+/).includes(cls)) return tag
        attrsOut = rawAttrs.replace(classMatch[0], classMatch[1] + 'class="' + classMatch[2] + ' ' + cls + '"')
      } else {
        attrsOut = ' class="' + cls + '"' + rawAttrs
      }
      return '<' + name + attrsOut + selfClose + '>'
    })
    if (next !== src) fs.writeFileSync(file, next)
  }

  if (rules.size) {
    const appWxss = path.join(buildDir, 'app.wxss')
    let css = fs.existsSync(appWxss) ? fs.readFileSync(appWxss, 'utf8') : ''
    const start = css.indexOf(INLINE_START)
    if (start !== -1) {
      const end = css.indexOf(INLINE_END, start)
      css = end === -1 ? css.slice(0, start) : css.slice(0, start) + css.slice(end + INLINE_END.length)
    }
    const body = [...rules].map(([cls, decls]) => '.' + cls + '{' + withImportant(decls) + '}').join('\n')
    css += '\n' + INLINE_START + '\n@media (min-width:' + minWidth + 'px){\n' + body + '\n}\n' + INLINE_END + '\n'
    fs.writeFileSync(appWxss, css)
  }

  return { attrs, classes: rules.size }
}

function applyPcScale(buildDir, options = {}) {
  const minWidth = Number(options.minWidth) || 750
  const factor = options.factor === undefined ? 0.5 : Number(options.factor)
  if (!fs.existsSync(buildDir)) {
    throw new Error('产物目录不存在：' + buildDir)
  }
  let files = 0
  let rules = 0
  let decls = 0
  let source = 0
  let total = 0

  for (const file of walk(buildDir, [], '.wxss')) {
    const css = fs.readFileSync(file, 'utf8')
    const result = transformCss(css, { minWidth, factor })
    source += Buffer.byteLength(stripGenerated(css))
    total += Buffer.byteLength(result.css)
    if (result.rules) {
      fs.writeFileSync(file, result.css)
      files++
      rules += result.rules
      decls += result.decls
    } else if (result.css !== css) {
      fs.writeFileSync(file, result.css)
    }
  }

  const inline = applyInlineStyles(buildDir, { minWidth, factor })
  total = 0
  for (const file of walk(buildDir, [], '.wxss')) total += fs.statSync(file).size

  return {
    files, rules, decls, source, total,
    addedBytes: total - source,
    inlineAttrs: inline.attrs,
    inlineClasses: inline.classes,
    minWidth, factor
  }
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
  const r = applyPcScale(buildDir, {
    minWidth: parseArg(process.argv, 'minWidth'),
    factor: parseArg(process.argv, 'factor')
  })
  console.log(
    `[pc-wxss] ${r.files} 个 wxss / ${r.rules} 条规则 / ${r.decls} 条声明，` +
    `1rpx=${r.factor}px @≥${r.minWidth}px，体积 ${(r.source / 1024).toFixed(0)}KB → ${(r.total / 1024).toFixed(0)}KB（+${(r.addedBytes / 1024).toFixed(0)}KB）`
  )
  console.log(
    `[pc-wxss] 静态内联：${r.inlineAttrs} 个 style 属性 → ${r.inlineClasses} 个 pcpx-* 覆盖类（写进 app.wxss）`
  )
}

if (require.main === module) main()

module.exports = { applyPcScale, transformCss, applyInlineStyles }
