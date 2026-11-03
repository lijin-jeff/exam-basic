import { defineConfig } from 'vitest/config'
import path from 'path'

export default defineConfig({
  resolve: {
    alias: { '@': path.resolve(__dirname) },
  },
  test: {
    environment: 'node',
    globals: true,
    include: ['__tests__/**/*.test.js'],
    testTimeout: 10000,
    // 完全串行：每个测试一个进程
    pool: 'forks',
    poolOptions: {
      forks: { singleFork: false },
    },
    sequence: {
      shuffle: false,
      concurrent: false,  // 禁用并发
    },
  },
})
