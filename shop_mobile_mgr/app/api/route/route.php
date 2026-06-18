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

use app\api\middleware\ApiChannel;
use app\api\middleware\ApiCheckToken;
use app\api\middleware\ApiLog;
use think\facade\Route;

/**
 * 移动端店铺管理 - API 路由
 */
Route::group('shop_mobile_mgr', function() {

    /***************************************************** 数据概览 *************************************************/
    Route::get('dashboard/stat', 'addon\shop_mobile_mgr\app\api\controller\Dashboard@stat');
    Route::get('dashboard/today', 'addon\shop_mobile_mgr\app\api\controller\Dashboard@today');
    Route::get('dashboard/trend', 'addon\shop_mobile_mgr\app\api\controller\Dashboard@trend');

    /***************************************************** 订单管理 *************************************************/
    Route::get('order', 'addon\shop_mobile_mgr\app\api\controller\Order@lists');
    Route::get('order/status', 'addon\shop_mobile_mgr\app\api\controller\Order@status');
    Route::get('order/stat', 'addon\shop_mobile_mgr\app\api\controller\Order@stat');
    Route::get('order/:order_id', 'addon\shop_mobile_mgr\app\api\controller\Order@detail');
    Route::post('order/delivery', 'addon\shop_mobile_mgr\app\api\controller\Order@delivery');
    Route::post('order/close', 'addon\shop_mobile_mgr\app\api\controller\Order@close');

    /***************************************************** 商品管理 *************************************************/
    Route::get('goods', 'addon\shop_mobile_mgr\app\api\controller\Goods@lists');
    Route::get('goods/:goods_id', 'addon\shop_mobile_mgr\app\api\controller\Goods@detail');
    Route::put('goods/state', 'addon\shop_mobile_mgr\app\api\controller\Goods@modifyState');

})->middleware(ApiChannel::class)
    ->middleware(ApiCheckToken::class, true)
    ->middleware(ApiLog::class);
