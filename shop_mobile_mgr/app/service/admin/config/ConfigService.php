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

namespace addon\shop_mobile_mgr\app\service\admin\config;

use addon\shop_mobile_mgr\app\model\Config;
use core\base\BaseAdminService;

/**
 * 配置 Service
 * Class ConfigService
 * @package addon\shop_mobile_mgr\app\service\admin\config
 */
class ConfigService extends BaseAdminService
{
    public function __construct()
    {
        parent::__construct();
        $this->model = new Config();
    }

    /**
     * 获取配置
     * @return array
     */
    public function getConfig()
    {
        $default = [
            'is_enable' => 1,
            'allow_order_process' => 1,
            'allow_goods_edit' => 1,
        ];

        $list = $this->model->select();
        if ($list->isEmpty()) {
            return $default;
        }

        foreach ($list as $item) {
            $default[$item['config_key']] = $item['config_value'];
        }

        // 类型转换
        $default['is_enable'] = (int)$default['is_enable'];
        $default['allow_order_process'] = (int)$default['allow_order_process'];
        $default['allow_goods_edit'] = (int)$default['allow_goods_edit'];

        return $default;
    }

    /**
     * 保存配置
     * @param array $data
     * @return bool
     */
    public function setConfig(array $data)
    {
        $time = time();
        foreach ($data as $key => $value) {
            $info = $this->model->where('config_key', $key)->find();
            if (!empty($info)) {
                $info->save([
                    'config_value' => (string)$value,
                    'update_time' => $time,
                ]);
            } else {
                $this->model->create([
                    'config_key' => $key,
                    'config_value' => (string)$value,
                    'create_time' => $time,
                    'update_time' => $time,
                ]);
            }
        }
        return true;
    }
}