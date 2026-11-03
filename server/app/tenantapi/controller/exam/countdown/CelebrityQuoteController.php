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

namespace app\tenantapi\controller\exam\countdown;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\exam\countdown\CelebrityLists;
use app\tenantapi\logic\exam\countdown\CelebrityLogic;
use app\tenantapi\validate\exam\countdown\CelebrityQuoteValidate;

/**
 * 名人名言控制器
 * Class CelebrityQuoteController
 * @package app\tenantapi\controller\exam\countdown
 */
class CelebrityQuoteController extends BaseAdminController
{

    /**
     * @notes  查看名人名言列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function lists()
    {
        return $this->dataLists(new CelebrityLists());
    }

    /**
     * @notes  添加名人名言
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function add()
    {
        $params = (new CelebrityQuoteValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        try {
            CelebrityLogic::add($params);        
            return $this->success('添加成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  编辑名人名言
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function edit()
    {
        $params = (new CelebrityQuoteValidate())->post()->goCheck('edit');
        try {
            CelebrityLogic::edit($params);
            return $this->success('编辑成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  删除名人名言
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function delete()
    {
        $params = (new CelebrityQuoteValidate())->post()->goCheck('delete');
        try {
            CelebrityLogic::delete($params['id']);
            return $this->success('删除成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  名人名言详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function detail()
    {
        $params = (new CelebrityQuoteValidate())->goCheck('detail');
        try {
            $result = CelebrityLogic::detail($params['id']);
            return $this->data($result);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  获取名人名言分类
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function categories()
    {
        $result = CelebrityLogic::getCategories();
        return $this->data($result);
    }

    /**
     * @notes  获取随机名人名言
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function random()
    {
        $result = CelebrityLogic::random();
        return $this->data($result);
    }
}
