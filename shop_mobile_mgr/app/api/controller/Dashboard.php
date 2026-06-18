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

use addon\shop_mobile_mgr\app\service\api\DashboardService;
use core\base\BaseApiController;
use think\Response;

class Dashboard extends BaseApiController
{
    /**
     * 数据概览
     * @return Response
     */
    public function stat()
    {
        return success(( new DashboardService() )->getStat());
    }

    /**
     * 今日数据
     * @return Response
     */
    public function today()
    {
        return success(( new DashboardService() )->getTodayData());
    }

    /**
     * 近期趋势（近7/30天）
     * @return Response
     */
    public function trend()
    {
        $data = $this->request->params([
            [ 'days', 7 ],
        ]);
        return success(( new DashboardService() )->getTrend($data));
    }
}
