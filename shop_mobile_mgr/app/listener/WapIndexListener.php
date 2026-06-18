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

declare(strict_types=1);

namespace addon\shop_mobile_mgr\app\listener;

use think\facade\Log;

/**
 * 手机端首页加载事件
 */
class WapIndexListener
{
    public function handle()
    {
        try {
            return [
                [
                    'key' => 'shop_mobile_mgr',
                    "title" => get_lang("dict_wap_index.shop_mobile_mgr"),
                    'desc' => get_lang("dict_wap_index.shop_mobile_mgr_desc"),
                    "url" => "/addon/shop_mobile_mgr/pages/dashboard/index",
                    'icon' => 'addon/shop_mobile_mgr/resource/icon.png'
                ],
            ];
        } catch (\Exception $e) {
            Log::write('shop_mobile_mgr WapIndexListener 失败: ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine());
            return [];
        }
    }
}