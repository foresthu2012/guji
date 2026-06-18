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

namespace addon\shop_mobile_mgr\app\adminapi\controller\config;

use addon\shop_mobile_mgr\app\service\admin\config\ConfigService;
use addon\shop_mobile_mgr\app\validate\ConfigValidate;
use core\base\BaseAdminController;

/**
 * 配置控制器
 * Class Config
 * @package addon\shop_mobile_mgr\app\adminapi\controller\config
 */
class Config extends BaseAdminController
{
    /**
     * 获取插件配置
     * @return \think\Response
     */
    public function getConfig()
    {
        return success(( new ConfigService() )->getConfig());
    }

    /**
     * 保存配置
     * @return \think\Response
     */
    public function setConfig()
    {
        $data = $this->request->params([
            [ 'is_enable', 1 ],
            [ 'allow_order_process', 1 ],
            [ 'allow_goods_edit', 1 ],
        ]);
        validate(ConfigValidate::class)->scene('set')->check($data);
        ( new ConfigService() )->setConfig($data);
        return success('SUCCESS');
    }
}