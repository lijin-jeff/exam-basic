<?php
/**
 * This file is part of exam-basic.
 *
 * (c) exam-basic Contributors
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */
namespace app\common\service;

/**
 * 富文本入库净化
 *
 * 后台编辑器写入的 HTML 会被 tenant 端 v-html、小程序 rich-text 直接渲染，
 * 入库前不净化就是存储型 XSS：题库管理员往题目标题/解析里塞一段脚本，
 * 就能在所有查看该题的后台会话里执行。
 *
 * 这里做的是"黑名单剥离"而非白名单重建（项目未引入 HTMLPurifier），
 * 目的是挡住可执行向量，同时不破坏公式图片、表格等既有排版内容。
 *
 * 已接入的写入入口登记在 .github/content-sanitize.txt，由 CI 门禁校验其存续。
 */
class ContentSecurityService
{
    /** 需要连同内容一起删除的双标签 */
    private const BLOCK_TAGS = ['script', 'style'];

    /** 整标签删除（含内容）的单标签：能加载外部脚本或改变文档上下文 */
    private const EMBED_TAGS = ['iframe', 'object', 'embed', 'applet', 'form', 'base', 'link', 'meta', 'frame', 'frameset'];

    /** 可能被当作 URL 解析的属性 */
    private const URL_ATTRS = ['href', 'src', 'xlink:href', 'action', 'formaction', 'data', 'poster', 'background'];

    /** 危险协议：整段值命中即替换 */
    private const DANGEROUS_URI = '/^(?:javascript|vbscript|livescript|file|blob):|^data:(?:text\/html|application|text\/xml|image\/svg\+xml)/i';

    /**
     * @notes 净化一段 HTML（保留正常排版标签，只剥可执行向量）
     * @param mixed $html
     * @return mixed
     */
    public static function sanitizeHtml($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }

        // 空字节常被用来绕过后面的正则
        $html = str_replace("\0", '', $html);

        foreach (self::BLOCK_TAGS as $tag) {
            $html = preg_replace('/<\s*' . $tag . '\b[^>]*>.*?<\s*\/\s*' . $tag . '\s*>/is', '', $html);
            // 未闭合的残留开标签
            $html = preg_replace('/<\s*\/?\s*' . $tag . '\b[^>]*>/i', '', $html);
        }

        foreach (self::EMBED_TAGS as $tag) {
            $html = preg_replace('/<\s*' . $tag . '\b[^>]*>.*?<\s*\/\s*' . $tag . '\s*>/is', '', $html);
            $html = preg_replace('/<\s*' . $tag . '\b[^>]*\/?>/i', '', $html);
        }

        // 事件处理器：onclick="..." / onerror= ... / ONFOCUS=xxx
        $html = preg_replace('/\s+on[a-z-]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]*)/i', '', $html);

        // URL 属性里的危险协议；属性值可能是实体编码过的（&#106;avascript:），解码后再判定
        $attrPattern = '/(?:' . implode('|', array_map(
            static fn(string $a): string => preg_quote($a, '/'),
            self::URL_ATTRS
        )) . ')\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i';

        $html = preg_replace_callback($attrPattern, static function (array $m): string {
            $raw = $m[1];
            $quote = $raw[0] ?? '';
            $inner = (($quote === '"' || $quote === "'") && strlen($raw) > 1) ? substr($raw, 1, -1) : $raw;
            // 属性值可能是实体编码或夹带空白/换行的（&#106;ava\tscript:），先还原成可比对的纯值
            $probe = html_entity_decode($inner, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $probe = str_replace(["\0", "\t", "\n", "\r", ' '], '', $probe);
            if (preg_match(self::DANGEROUS_URI, $probe)) {
                // 保留属性名，把值换成安全占位，避免整段被删后样式错位
                return substr($m[0], 0, strlen($m[0]) - strlen($raw)) . '"#"';
            }
            return $m[0];
        }, $html);

        // style 里的表达式与外链脚本
        $html = preg_replace('/expression\s*\(/i', '/* removed */ (', $html);
        // CSS url() 里的危险协议（老浏览器会执行，统一打掉）；data:image/png 等正常内嵌图不受影响
        $html = preg_replace('/url\s*\(\s*["\']?\s*(?:javascript|vbscript|livescript|data:text\/html|data:application|data:image\/svg\+xml)[^)]*\)/i', 'url(#)', $html);

        // preg_* 在极端输入下可能返回 null，宁可不净化也不要返回 null 让上游报错
        return is_string($html) ? $html : '';
    }

    /**
     * @notes 批量净化请求参数里的富文本字段
     * @param array $params 请求参数（按引用修改）
     * @param array $htmlFields 直接存 HTML 的字段
     * @param array $jsonFields 以 JSON 字符串入库、内部仍含 HTML 的字段（如 option/answer）
     * @return void
     */
    public static function sanitizeParams(array &$params, array $htmlFields, array $jsonFields = []): void
    {
        foreach ($htmlFields as $field) {
            if (isset($params[$field])) {
                $params[$field] = self::sanitizeHtml($params[$field]);
            }
        }
        foreach ($jsonFields as $field) {
            if (isset($params[$field])) {
                $params[$field] = self::sanitizeJson($params[$field]);
            }
        }
    }

    /**
     * @notes 净化 JSON 结构里所有字符串值（数组/对象递归）
     * @param mixed $value
     * @return mixed
     */
    public static function sanitizeJson($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return self::sanitizeHtml($value);
            }
            return json_encode(self::sanitizeJson($decoded), JSON_UNESCAPED_UNICODE);
        }
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = self::sanitizeJson($v);
            }
        }
        return $value;
    }
}
