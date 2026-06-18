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

namespace addon\shop_mobile_mgr\app\service\api;

use core\base\BaseApiService;
use think\facade\Db;

/**
 * 商品管理 Service
 */
class GoodsService extends BaseApiService
{
    /**
     * 获取商品列表
     * @param array $where
     * @return array
     */
    public function getPage(array $where = [])
    {
        if (!$this->shopGoodsExists()) {
            return [ 'data' => [], 'total' => 0, 'page' => 1, 'limit' => 10, 'last_page' => 1 ];
        }

        $page = (int)($where['page'] ?? 1);
        $limit = (int)($where['limit'] ?? 10);

        $query = Db::name('shop_goods')
            ->alias('g')
            ->field('g.goods_id, g.goods_name, g.sub_title, g.price, g.market_price, g.sale_num, g.stock, g.goods_state, g.create_time, g.goods_image, g.goods_cover');

        if (!empty($where['goods_name'])) {
            $query->where('g.goods_name', 'like', '%' . $where['goods_name'] . '%');
        }
        if (isset($where['goods_state']) && $where['goods_state'] !== '') {
            $query->where('g.goods_state', $where['goods_state']);
        }
        if (!empty($where['category_id'])) {
            $query->where('g.goods_category', $where['category_id']);
        }

        $total = $query->count();
        $list = $query->order('g.create_time', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();

        foreach ($list as &$item) {
            $item['goods_state_name'] = $item['goods_state'] == 1 ? '上架' : '下架';
        }

        $last_page = max(1, (int)ceil($total / $limit));
        return [ 'data' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit, 'last_page' => $last_page ];
    }

    /**
     * 获取商品详情
     * @param int $goods_id
     * @return array
     */
    public function getDetail(int $goods_id)
    {
        $goods = Db::name('shop_goods')->where('goods_id', $goods_id)->find();
        if (empty($goods)) return [];

        // 商品规格
        $goods['sku_list'] = Db::name('shop_goods_sku')
            ->where('goods_id', $goods_id)
            ->select()
            ->toArray();

        // 商品分类
        $category = Db::name('shop_goods_category')
            ->where('category_id', $goods['goods_category'])
            ->field('category_id, category_name')
            ->find();
        $goods['category_info'] = $category ?? [];

        return $goods;
    }

    /**
     * 修改商品上下架状态
     * @param array $data
     * @return bool
     */
    public function modifyState(array $data)
    {
        $goods_id = $data['goods_id'] ?? 0;
        $state = (int)($data['goods_state'] ?? 1);

        Db::name('shop_goods')->where('goods_id', $goods_id)->update([
            'goods_state' => $state,
            'update_time' => time(),
        ]);

        return true;
    }

    /**
     * 判断 shop 插件的商品表是否存在
     * @return bool
     */
    private function shopGoodsExists(): bool
    {
        $prefix = config('database.connections.mysql.prefix');
        return !empty(Db::query("SHOW TABLES LIKE '{$prefix}shop_goods'"));
    }
}