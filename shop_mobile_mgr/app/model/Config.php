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

namespace addon\shop_mobile_mgr\app\model;

use core\base\BaseModel;

/**
 * 移动端店铺管理插件 - 配置模型
 * Class Config
 * @package addon\shop_mobile_mgr\app\model
 */
class Config extends BaseModel
{
    /**
     * 主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 数据表名（不含框架前缀）
     * @var string
     */
    protected $name = 'shop_mobile_mgr_config';

    /**
     * 搜索器：配置键搜索
     * @param $query
     * @param $value
     * @param $data
     */
    public function searchConfigKeyAttr($query, $value, $data)
    {
        if ($value != '') {
            $query->where('config_key', $value);
        }
    }
}
