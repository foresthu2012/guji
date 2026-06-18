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

namespace addon\shop_mobile_mgr\app\validate;

use core\base\BaseValidate;

/**
 * 移动端店铺管理 - 配置验证器
 * Class ConfigValidate
 * @package addon\shop_mobile_mgr\app\validate
 */
class ConfigValidate extends BaseValidate
{
    protected $rule = [
        'is_enable' => 'number|in:0,1',
        'allow_order_process' => 'number|in:0,1',
        'allow_goods_edit' => 'number|in:0,1',
    ];

    protected $message = [
        'is_enable.in' => ['common_validate.in', ['is_enable']],
        'allow_order_process.in' => ['common_validate.in', ['allow_order_process']],
        'allow_goods_edit.in' => ['common_validate.in', ['allow_goods_edit']],
    ];

    protected $scene = [
        'set' => ['is_enable', 'allow_order_process', 'allow_goods_edit'],
    ];
}