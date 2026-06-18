<?php
// +----------------------------------------------------------------------
// | Niucloud-admin 企业快速开发的多应用管理平台
// +----------------------------------------------------------------------
// | 官方网址：https://www.niucloud.com
// +----------------------------------------------------------------------
// | niucloud团队 版权所有 开源版本可自由商用
// +----------------------------------------------------------------------
// | Author: Niucloud Team
// +----------------------------------------------------------------------

namespace addon\shop_mobile_mgr\app\api\controller;

use addon\shop_mobile_mgr\app\service\api\GoodsService;
use core\base\BaseApiController;
use think\Response;

class Goods extends BaseApiController
{
    /**
     * 商品列表
     * @return Response
     */
    public function lists()
    {
        $data = $this->request->params([
            [ 'goods_name', '' ],
            [ 'category_id', 0 ],
            [ 'goods_state', '' ],  // 上下架状态
            [ 'create_time', '' ],
        ]);
        return success(( new GoodsService() )->getPage($data));
    }

    /**
     * 商品详情
     * @param int $goods_id
     * @return Response
     */
    public function detail(int $goods_id)
    {
        return success(( new GoodsService() )->getDetail($goods_id));
    }

    /**
     * 修改商品状态（上下架）
     * @return Response
     */
    public function modifyState()
    {
        $data = $this->request->params([
            [ 'goods_id', 0 ],
            [ 'goods_state', 1 ],
        ]);
        ( new GoodsService() )->modifyState($data);
        return success('SUCCESS');
    }
}
