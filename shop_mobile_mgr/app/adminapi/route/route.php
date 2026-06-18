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

use app\adminapi\middleware\AdminCheckRole;
use app\adminapi\middleware\AdminCheckToken;
use app\adminapi\middleware\AdminLog;
use think\facade\Route;

/**
 * 移动端店铺管理 - 后台管理路由
 */
Route::group('shop_mobile_mgr', function() {

    // 获取配置
    Route::get('config', 'addon\shop_mobile_mgr\app\adminapi\controller\config\Config@getConfig');
    // 保存配置
    Route::post('config', 'addon\shop_mobile_mgr\app\adminapi\controller\config\Config@setConfig');

})->middleware([
    AdminCheckToken::class,
    AdminCheckRole::class,
    AdminLog::class
]);
