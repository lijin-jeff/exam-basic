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

namespace app\tenantapi\controller\setting;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\logic\setting\StorageLogic;
use app\tenantapi\validate\setting\StorageValidate;
use think\response\Json;

/**
 * 租户存储设置控制器
 * Class StorageController
 * @package app\tenantapi\controller\setting
 */
class StorageController extends BaseAdminController
{

    /**
     * @notes 获取存储配置模式（1=系统预设，0=自行配置）
     * @return Json
     */
    public function mode()
    {
        return $this->data(StorageLogic::getMode());
    }


    /**
     * @notes 设置存储配置模式
     * @return Json
     */
    public function setMode()
    {
        $params = $this->request->post();
        StorageLogic::setMode($params);
        return $this->success('操作成功', [], 1, 1);
    }


    /**
     * @notes 获取存储引擎列表
     * @return Json
     */
    public function lists()
    {
        // 预设态是常态而非错误，show=0 让前端不弹红色提示；内容仍不返回
        if (StorageLogic::isUseSystem()) {
            return $this->fail('当前使用系统预设存储，不可查看', [], 0, 0);
        }
        return $this->success('获取成功', StorageLogic::lists());
    }


    /**
     * @notes 存储配置信息
     * @return Json
     */
    public function detail()
    {
        if (StorageLogic::isUseSystem()) {
            return $this->fail('当前使用系统预设存储，不可查看', [], 0, 0);
        }
        $param = (new StorageValidate())->get()->goCheck('detail');
        $result = StorageLogic::detail($param);
        if (false === $result) {
            return $this->fail(StorageLogic::getError());
        }
        return $this->success('获取成功', $result);
    }


    /**
     * @notes 设置存储参数
     * @return Json
     */
    public function setup()
    {
        if (StorageLogic::isUseSystem()) {
            return $this->fail('当前使用系统预设存储，不可编辑');
        }
        $params = (new StorageValidate())->post()->goCheck('setup');
        $result = StorageLogic::setup($params);
        if (true === $result) {
            return $this->success('配置成功', [], 1, 1);
        }
        return $this->fail(StorageLogic::getError());
    }


    /**
     * @notes 切换存储引擎
     * @return Json
     */
    public function change()
    {
        if (StorageLogic::isUseSystem()) {
            return $this->fail('当前使用系统预设存储，不可编辑');
        }
        $params = (new StorageValidate())->post()->goCheck('change');
        $result = StorageLogic::change($params);
        if (true === $result) {
            return $this->success('切换成功', [], 1, 1);
        }
        return $this->fail(StorageLogic::getError());
    }
}
