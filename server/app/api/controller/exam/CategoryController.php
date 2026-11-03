<?php
declare(strict_types=1);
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

namespace app\api\controller\exam;

use app\api\controller\BaseApiController;
use app\api\logic\exam\CategoryLogic;

class CategoryController extends BaseApiController
{
    public array $notNeedLogin = ['category'];

    /**
     * 试题类型列表
     * @return \think\response\Json
     * @date 2025/5/2 23:52
     * @author 精解析答题
     */
    public function category(): \think\response\Json
    {
        return $this->success('分类获取成功', CategoryLogic::categoryTree());
    }
}