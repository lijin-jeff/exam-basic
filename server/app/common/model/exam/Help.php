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

namespace app\common\model\exam;

use app\common\enum\YesNoEnum;
use app\common\model\BaseModel;
use think\model\concern\SoftDelete;

/**
 * 帮助管理模型
 * Class Help
 * @package app\common\model\exam;
 */
class Help extends BaseModel
{

    protected $name = 'tenant_exam_help';
    use SoftDelete;

    protected $deleteTime = 'delete_time';


    /**
     * @notes 浏览量
     * @param $value
     * @param $data
     * @return mixed
     * @author 段誉
     * @date 2022/9/15 11:33
     */
    public function getClickAttr($data)
    {
        return $data['click_actual'] + $data['click_virtual'];
    }


    /**
     * @notes 设置图片域名
     * @param $value
     * @param $data
     * @return array|string|string[]|null
     * @author 段誉
     * @date 2022/9/28 10:17
     */
    public function getContentAttr($value)
    {
        return get_file_domain($value);
    }


    /**
     * @notes 清除图片域名
     * @param $value
     * @param $data
     * @return array|string|string[]
     * @author 段誉
     * @date 2022/9/28 10:17
     */
    public function setContentAttr($value, $data)
    {
        return clear_file_domain($value);
    }


    /**
     * @notes 获取帮助中心详情
     * @param $id
     * @return array
     * @author 段誉
     * @date 2022/10/20 15:23
     */
    public static function getHelpDetailArr(int $id)
    {
        $help = Help::where(['id' => $id, 'is_show' => YesNoEnum::YES])
            ->findOrEmpty();

        if ($help->isEmpty()) {
            return [];
        }

        // 增加点击量
        $help->click_actual += 1;
        $help->save();

        return $help->append(['click'])
            ->hidden(['click_virtual', 'click_actual'])
            ->toArray();
    }


    /**
     * @notes 分表情况下软删除重写方法
     * @param $data
     * @param bool $force
     * @return bool
     * @throws \think\db\exception\DbException
     * @author yfdong
     * @date 2025/02/26 23:24
     */
    public static function destroy($data, bool $force = false): bool
    {
        return Help::query()->where('id', $data)->update(['delete_time' => time()]) > 0;
    }


}