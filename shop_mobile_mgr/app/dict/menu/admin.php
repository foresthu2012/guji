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

return [
    [
        'menu_name'       => '移动端店铺管理',
        'menu_key'        => 'shop_mobile_mgr',
        'menu_short_name' => '移动端店铺',
        'parent_key'      => '',
        'menu_type'       => '0',
        'icon'            => 'iconfont iconcellphone',
        'api_url'         => '',
        'router_path'     => 'shop_mobile_mgr',
        'view_path'       => '',
        'methods'         => '',
        'sort'            => '80',
        'status'          => '1',
        'is_show'         => '1',
        'children' => [
            [
                'menu_name'   => '插件配置',
                'menu_key'    => 'shop_mobile_mgr_config',
                'menu_type'   => '1',
                'icon'        => 'iconfont iconsetup',
                'api_url'     => 'shop_mobile_mgr/config',
                'router_path' => 'shop_mobile_mgr/config',
                'view_path'   => 'config/index',
                'methods'     => 'get',
                'sort'        => '100',
                'status'      => '1',
                'is_show'     => '1',
            ],
        ],
    ],
];
