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

namespace addon\shop_mobile_mgr\app\dict;

/**
 * 移动端管理字典
 * Class MobileMgrDict
 * @package addon\shop_mobile_mgr\app\dict
 */
class MobileMgrDict
{
    // 权限类型
    const PERM_ORDER_VIEW = 'order_view';
    const PERM_ORDER_PROCESS = 'order_process';
    const PERM_GOODS_VIEW = 'goods_view';
    const PERM_GOODS_EDIT = 'goods_edit';
    const PERM_DASHBOARD = 'dashboard';

    /**
     * 获取权限列表
     * @param string $type
     * @return array|array[]|string
     */
    public static function getPermissions($type = '')
    {
        $data = [
            self::PERM_DASHBOARD => [
                'name' => '数据概览',
                'key' => self::PERM_DASHBOARD,
            ],
            self::PERM_ORDER_VIEW => [
                'name' => '订单查看',
                'key' => self::PERM_ORDER_VIEW,
            ],
            self::PERM_ORDER_PROCESS => [
                'name' => '订单处理',
                'key' => self::PERM_ORDER_PROCESS,
            ],
            self::PERM_GOODS_VIEW => [
                'name' => '商品查看',
                'key' => self::PERM_GOODS_VIEW,
            ],
            self::PERM_GOODS_EDIT => [
                'name' => '商品编辑',
                'key' => self::PERM_GOODS_EDIT,
            ],
        ];
        if ($type == '') return $data;
        return $data[$type] ?? '';
    }
}
