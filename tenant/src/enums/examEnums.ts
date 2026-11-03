// 知识点免费类型（与知识点新增/编辑页的单选项一致）
export enum KnowledgeFreeTypeEnum {
    FREE = 1,
    TRIAL = 2,
    MEMBER = 3
}

// 免费类型展示配置：label 文案 + el-tag 风格
export const KnowledgeFreeTypeMap: Record<
    number,
    { label: string; type: 'success' | 'warning' | 'danger' }
> = {
    [KnowledgeFreeTypeEnum.FREE]: { label: '免费', type: 'success' },
    [KnowledgeFreeTypeEnum.TRIAL]: { label: '试学', type: 'warning' },
    [KnowledgeFreeTypeEnum.MEMBER]: { label: '会员', type: 'danger' }
}

// 免费类型安全取值：脏数据（1/2/3 之外）或空值回退为“免费”，避免模板读取 undefined.type 报错
export const getKnowledgeFreeType = (value: number | string) =>
    KnowledgeFreeTypeMap[Number(value)] ?? KnowledgeFreeTypeMap[KnowledgeFreeTypeEnum.FREE]

// 知识点标签类型（标签字典 la_tenant_exam_knowledge_tag.type）
export enum KnowledgeTagTypeEnum {
    DIFFICULTY = 1,
    FREQ = 2,
    NATURE = 3
}

export const KnowledgeTagTypeMap: Record<number, string> = {
    [KnowledgeTagTypeEnum.DIFFICULTY]: '难度',
    [KnowledgeTagTypeEnum.FREQ]: '考频',
    [KnowledgeTagTypeEnum.NATURE]: '性质'
}

// 试卷类型（la_tenant_exam_paper.paper_type）：考试自身不存类型，历年真题/模拟考试由绑定试卷决定
export enum PaperTypeEnum {
    MOCK = 1,
    REAL = 2
}

export const PaperTypeMap: Record<number, { label: string; type: 'info' | 'warning' } | undefined> = {
    [PaperTypeEnum.MOCK]: { label: '模拟考试', type: 'info' },
    [PaperTypeEnum.REAL]: { label: '历年真题', type: 'warning' }
}
