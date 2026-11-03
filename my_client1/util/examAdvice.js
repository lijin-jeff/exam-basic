/**
 * 答题报告学习建议生成
 * 按正确率档位输出概述与条目，供练习报告页、成绩分析页共用
 */

export function getAccuracyTier(accuracy) {
  const value = Number(accuracy) || 0
  if (value >= 100) return 'S'
  if (value >= 85) return 'A'
  if (value >= 70) return 'B'
  if (value >= 50) return 'C'
  return 'D'
}

/**
 * 学习建议概述
 * @param {Object} params
 * @param {number} params.accuracy 总正确率
 * @param {Array} params.typeAccuracy 各题型正确率 [{ name, accuracy, total }]
 * @param {string[]} params.weakNames 薄弱知识点名称（按薄弱程度排序）
 * @param {number} params.weakKnowledgeCount 薄弱知识点数量
 * @param {number} params.knowledgeTotal 本次涉及知识点总数
 */
export function buildAdviceSummary({ accuracy, typeAccuracy = [], weakNames = [], weakKnowledgeCount = 0, knowledgeTotal = 0 }) {
  const value = Number(accuracy) || 0
  const typeText = (typeAccuracy || [])
    .map(item => `${item.name}正确率${item.accuracy}%`)
    .join('、')
  const typePart = typeText ? `${typeText}，` : ''
  const names = (weakNames || []).filter(Boolean).slice(0, 2).join('、')
  const weakText = names ? `${names}等${weakKnowledgeCount}个知识点` : ''
  switch (getAccuracyTier(value)) {
    case 'S':
      return `${typePart}总体准确率${value}%，本次${knowledgeTotal}个知识点全部掌握，基础扎实，可进入下一阶段。`
    case 'A':
      return `${typePart}总体准确率${value}%，${names ? `${weakText}仍有失分，需小幅巩固。` : '本次无知识点失分，表现稳定。'}`
    case 'B':
      return `${typePart}总体准确率${value}%，${names ? `${weakText}正确率偏低，是主要失分点，需重点强化。` : '个别题目作答不稳，需重点强化。'}`
    case 'C':
      return `${typePart}总体准确率仅${value}%，${names ? `${weakText}掌握不足，基础尚不牢固，需系统复习。` : '知识点掌握不牢，需系统复习。'}`
    default:
      return `${typePart}总体准确率仅${value}%，${names ? `${weakText}未掌握，是当前核心短板，需优先解决。` : '基础薄弱，需从知识点重新学起。'}`
  }
}

/**
 * 学习建议条目
 * @param {Object} params
 * @param {number} params.accuracy 总正确率
 * @param {number} params.errorCount 错题数
 * @param {string} params.weakestName 最薄弱知识点名称
 * @param {Array} params.typeAccuracy 各题型正确率 [{ name, accuracy, total }]
 * @param {number} params.knowledgeTotal 本次涉及知识点总数
 * @param {number} params.weakKnowledgeCount 薄弱知识点数量
 * @returns {string[]} 4 条建议
 */
export function buildAdviceList({ accuracy, errorCount = 0, weakestName = '', typeAccuracy = [], knowledgeTotal = 0, weakKnowledgeCount = 0 }) {
  const tier = getAccuracyTier(accuracy)
  const lowest = (typeAccuracy || [])
    .filter(item => item.total > 0)
    .sort((a, b) => a.accuracy - b.accuracy)[0]
  const typeName = lowest ? lowest.name : '薄弱题型'

  if (tier === 'S') {
    return [
      '直接进入下一章节或更高难度练习，无需重复刷已掌握内容。',
      '合上解析复述本次核心考点，检验是否真正内化。',
      '3天后回看本次知识点，巩固长期记忆。',
      '保持审题与检查习惯，避免因粗心失分。'
    ]
  }

  if (tier === 'A') {
    return [
      errorCount > 0 ? `复盘本次${errorCount}道错题，定位失分知识点并针对性巩固。` : '逐题复核本次作答，确认没有遗漏失分点。',
      weakestName ? `集中攻克「${weakestName}」知识点，整理该考点的关键规则。` : '保持当前答题节奏，稳步提升解题速度。',
      `专项训练${typeName}，将正确率稳定在85%以上。`,
      '3天后回做本次错题，验证是否真正掌握。'
    ]
  }

  if (tier === 'B') {
    return [
      weakestName ? `优先复习「${weakestName}」等${weakKnowledgeCount}个薄弱知识点，结合解析重做错题。` : '系统梳理本次失分题目，归纳共性错因。',
      weakestName ? `集中攻克「${weakestName}」知识点，整理该考点的关键规则。` : '按题型逐项自查，标记仍不熟练的考点。',
      `专项训练${typeName}，梳理同类题型的解题思路与易错点。`,
      errorCount > 0 ? `复盘本次${errorCount}道错题，标注核心考点强化记忆。` : '完成复习后重做本次题目，正确率目标提升至85%以上。'
    ]
  }

  if (tier === 'C') {
    return [
      weakestName ? `系统复习本次${knowledgeTotal}个知识点，优先从「${weakestName}」开始逐个补齐。` : `系统复习本次${knowledgeTotal}个知识点，逐个补齐基础概念。`,
      '对照知识点清单逐一自测，标记仍未掌握的考点。',
      `专项训练${typeName}，先将该题型正确率提升至70%以上。`,
      errorCount > 0 ? `逐题看解析理解错因，再独立重做本次${errorCount}道错题。` : '完成复习后重做本次题目，验证掌握情况。'
    ]
  }

  return [
    `暂停刷新题，先系统学完本次${knowledgeTotal}个知识点。`,
    weakestName ? `优先学习「${weakestName}」知识点，掌握基础概念与关键规则。` : '从基础概念学起，先理解再做题。',
    `从${typeName}基础题练起，先保证单一题型正确率过半。`,
    errorCount > 0 ? `复盘本次${errorCount}道错题，标注核心考点强化记忆。` : '每天固定完成一组基础练习，3天后再测一次。'
  ]
}
