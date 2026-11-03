import { existsSync } from 'node:fs'
import { resolve } from 'node:path'

import { build } from 'vite'

// auto-imports.d.ts / components.d.ts / .eslintrc-auto-import.json 是 unplugin 生成的产物且不入 git；
// 干净检出里它们不存在，vue-tsc 会把所有自动导入报成 TS2304，eslint 也会因 extends 不到
// .eslintrc-auto-import.json 直接崩。这里用 write:false 走完整个模块图（只起 dev server 补不全
// ElementPlusResolver 按需生成的那批类型），产物落盘但不输出 dist。
const GENERATED = ['auto-imports.d.ts', 'components.d.ts', '.eslintrc-auto-import.json']

function missingFiles() {
    return GENERATED.filter((file) => !existsSync(resolve(process.cwd(), file)))
}

async function main() {
    // 本地日常开发这三份文件通常已由 vite dev/build 生成，整轮 build 要两三分钟，缺了才补
    if (!process.argv.includes('--force') && !missingFiles().length) {
        return
    }
    await build({
        logLevel: 'error',
        build: { write: false }
    })
    const missing = missingFiles()
    if (missing.length) {
        console.error(`::error::vite 构建后仍未生成 ${missing.join(', ')}`)
        process.exit(1)
    }
}

main().catch((error) => {
    console.error(`::error::生成 unplugin 产物失败：${error.message}`)
    process.exit(1)
})
