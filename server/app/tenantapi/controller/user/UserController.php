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
namespace app\tenantapi\controller\user;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\user\UserLists;
use app\tenantapi\logic\user\UserLogic;
use app\common\service\MobileMaskService;
use app\tenantapi\validate\user\AdjustUserMoney;
use app\tenantapi\validate\user\UserValidate;

/**
 * 用户控制器
 * Class TenantController
 * @package app\tenantapi\controller\user
 */
class UserController extends BaseAdminController
{

    /**
     * @notes 用户列表
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/9/22 16:16
     */
    public function lists()
    {
        return $this->dataLists(new UserLists());
    }


    /**
     * @notes 获取用户详情
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/9/22 16:34
     */
    public function detail()
    {
        $params = (new UserValidate())->goCheck('detail');
        // B7：详情逐条翻页即可绕开列表脱敏，因此明文只在 user.user/mobile 节点下打开
        $detail = UserLogic::detail($params['id'], MobileMaskService::canView($this->adminInfo));
        return $this->success('', $detail);
    }


    /**
     * @notes 查看学员手机号
     * @return \think\response\Json
     */
    public function mobile()
    {
        $params = (new UserValidate())->post()->goCheck('detail');
        if (!MobileMaskService::canView($this->adminInfo)) {
            return $this->fail('无“查看手机号”权限，请联系超级管理员分配权限');
        }
        $mobile = UserLogic::getPlainMobile((int)$params['id']);
        if (false === $mobile) {
            return $this->fail('学员不存在');
        }
        return $this->success('获取成功', ['mobile' => $mobile]);
    }


    /**
     * @notes 编辑用户信息
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/9/22 16:34
     */
    public function edit()
    {
        $params = (new UserValidate())->post()->goCheck('setInfo');
        UserLogic::setUserInfo($params);
        return $this->success('操作成功', [], 1, 1);
    }


    /**
     * @notes 调整用户余额
     * @return \think\response\Json
     * @author 段誉
     * @date 2023/2/23 14:33
     */
    public function adjustMoney()
    {
        $params = (new AdjustUserMoney())->post()->goCheck();
        $res = UserLogic::adjustUserMoney($params);
        if (true === $res) {
            return $this->success('操作成功', [], 1, 1);
        }
        return $this->fail($res);
    }

}