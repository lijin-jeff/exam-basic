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

namespace app\api\controller;

use app\api\logic\IntegralLogic;
use app\api\validate\CommonValidate;

class IntegralController extends BaseApiController
{
    /**
     * 用户积分明细
     * @return \think\response\Json
     */
    public function integralList(): \think\response\Json
    {
        (new CommonValidate())->get()->goCheck('page');
        $params = $this->request->param();
        $params['user_id'] = $this->userId;
        return $this->success('积分查询成功', IntegralLogic::integralList($params));
    }
    
    
    /**
     * 获取用户积分信息
     * @return \think\response\Json
     */
    public function userIntegral(): \think\response\Json
    {
        try {
            $userIntegral = IntegralLogic::userIntegral($this->userId);
            return $this->success('获取用户积分成功', [
                'integral' => $userIntegral
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage() ?: '获取用户积分失败');
        }
    }

    // 从用户表查询用户积分列表（用于积分排行榜）
    public function userIntegralRanking(): \think\response\Json
    {
        return $this->success('用户积分排行榜查询成功', IntegralLogic::userIntegralRanking($this->userId));
    }
}