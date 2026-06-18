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

use addon\shop_mobile_mgr\app\service\api\OrderService;
use core\base\BaseApiController;
use think\Response;

class Order extends BaseApiController
{
    /**
     * 订单列表
     * @return Response
     */
    public function lists()
    {
        $data = $this->request->params([
            [ 'order_status', '' ],
            [ 'order_type', '' ],
            [ 'search', '' ],
            [ 'create_time', '' ],
        ]);
        return success(( new OrderService() )->getPage($data));
    }

    /**
     * 订单详情
     * @param int $order_id
     * @return Response
     */
    public function detail(int $order_id)
    {
        return success(( new OrderService() )->getDetail($order_id));
    }

    /**
     * 订单发货
     * @return Response
     */
    public function delivery()
    {
        $data = $this->request->params([
            [ 'order_id', 0 ],
            [ 'delivery_type', 'express' ],
            [ 'express_company_id', 0 ],
            [ 'express_company_name', '' ],
            [ 'express_no', '' ],
        ]);
        ( new OrderService() )->delivery($data);
        return success('SUCCESS');
    }

    /**
     * 订单关闭
     * @return Response
     */
    public function close()
    {
        $data = $this->request->params([
            [ 'order_id', 0 ],
            [ 'close_reason', '' ],
        ]);
        ( new OrderService() )->close($data);
        return success('SUCCESS');
    }

    /**
     * 订单状态列表
     * @return Response
     */
    public function status()
    {
        return success(( new OrderService() )->getStatus());
    }

    /**
     * 订单统计
     * @return Response
     */
    public function stat()
    {
        return success(( new OrderService() )->getStat());
    }
}
