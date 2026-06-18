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
 * 订单管理 Service
 */
class OrderService extends BaseApiService
{
    protected $model;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * 获取订单列表
     * @param array $where
     * @return array
     */
    public function getPage(array $where = [])
    {
        if (!$this->shopOrderExists()) {
            return [ 'data' => [], 'total' => 0, 'page' => 1, 'limit' => 10, 'last_page' => 1 ];
        }

        $page = (int)($where['page'] ?? 1);
        $limit = (int)($where['limit'] ?? 10);

        $query = Db::name('shop_order')
            ->alias('o')
            ->field('o.order_id, o.order_no, o.order_type, o.order_status, o.order_money, o.order_item_money, o.create_time, o.pay_time, o.order_from, o.member_id, o.is_enable_refund');

        if (!empty($where['order_status']) && $where['order_status'] !== '' && $where['order_status'] !== 'all') {
            $query->where('o.order_status', $where['order_status']);
        }
        if (!empty($where['search'])) {
            $query->where('o.order_no', 'like', '%' . $where['search'] . '%');
        }
        if (!empty($where['order_type'])) {
            $query->where('o.order_type', $where['order_type']);
        }

        $total = $query->count();
        $list = $query->order('o.create_time', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();

        // 获取会员信息
        if (!empty($list)) {
            $member_ids = array_unique(array_column($list, 'member_id'));
            $members = Db::name('member')->whereIn('member_id', $member_ids)->column('nickname, headimg', 'member_id');
            foreach ($list as &$item) {
                $item['member_info'] = $members[$item['member_id']] ?? [];
                $item['order_status_name'] = $this->__getStatusName($item['order_status']);
            }
        }

        $last_page = max(1, (int)ceil($total / $limit));
        return [ 'data' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit, 'last_page' => $last_page ];
    }

    /**
     * 获取订单详情
     * @param int $order_id
     * @return array
     */
    public function getDetail(int $order_id)
    {
        $order = Db::name('shop_order')->where('order_id', $order_id)->find();
        if (empty($order)) return [];

        // 订单商品
        $order['items'] = Db::name('shop_order_item')
            ->where('order_id', $order_id)
            ->select()
            ->toArray();

        // 订单日志
        $order['log'] = Db::name('shop_order_log')
            ->where('order_id', $order_id)
            ->order('action_time', 'desc')
            ->select()
            ->toArray();

        // 会员
        $member = Db::name('member')->where('member_id', $order['member_id'])->field('nickname, headimg, mobile')->find();
        $order['member_info'] = $member ?? [];
        $order['order_status_name'] = $this->__getStatusName($order['order_status']);

        return $order;
    }

    /**
     * 订单发货
     * @param array $data
     * @return bool
     */
    public function delivery(array $data)
    {
        $order_id = $data['order_id'] ?? 0;
        $order = Db::name('shop_order')->where('order_id', $order_id)->find();
        if (empty($order)) throw new \core\exception\CommonException('ORDER_NOT_EXIST');

        Db::startTrans();
        try {
            Db::name('shop_order')->where('order_id', $order_id)->update([
                'delivery_type' => $data['delivery_type'] ?? 'express',
                'delivery_status' => 1,
                'delivery_time' => time(),
                'order_status' => 20, // 已发货
            ]);

            // 写入物流信息
            if (!empty($data['express_no'])) {
                Db::name('shop_order_delivery')->insert([
                    'order_id' => $order_id,
                    'order_no' => $order['order_no'],
                    'delivery_type' => 'express',
                    'express_company_id' => (int)($data['express_company_id'] ?? 0),
                    'express_company_name' => $data['express_company_name'] ?? '',
                    'express_no' => $data['express_no'],
                    'create_time' => time(),
                ]);
            }

            // 记录日志
            Db::name('shop_order_log')->insert([
                'order_id' => $order_id,
                'action' => '商家已发货',
                'uid' => $this->member_id,
                'nick_name' => '店主',
                'order_status' => 20,
                'action_way' => 2,
                'order_status_name' => '已发货',
                'action_time' => time(),
            ]);

            Db::commit();
        } catch (\Throwable $e) {
            Db::rollback();
            throw new \core\exception\CommonException('DELIVERY_FAIL');
        }

        return true;
    }

    /**
     * 关闭订单
     * @param array $data
     * @return bool
     */
    public function close(array $data)
    {
        $order_id = $data['order_id'] ?? 0;
        $order = Db::name('shop_order')->where('order_id', $order_id)->find();
        if (empty($order)) throw new \core\exception\CommonException('ORDER_NOT_EXIST');

        Db::name('shop_order')->where('order_id', $order_id)->update([
            'order_status' => -1,
            'close_time' => time(),
            'close_reason' => $data['close_reason'] ?? '商家关闭订单',
        ]);

        Db::name('shop_order_log')->insert([
            'order_id' => $order_id,
            'action' => '商家关闭订单',
            'uid' => $this->member_id,
            'nick_name' => '店主',
            'order_status' => -1,
            'action_way' => 2,
            'order_status_name' => '已关闭',
            'action_time' => time(),
        ]);

        return true;
    }

    /**
     * 获取订单状态列表
     * @return array
     */
    public function getStatus()
    {
        return [
            [ 'status' => 'all', 'name' => '全部' ],
            [ 'status' => 0, 'name' => '待支付' ],
            [ 'status' => 10, 'name' => '已支付' ],
            [ 'status' => 20, 'name' => '已发货' ],
            [ 'status' => 30, 'name' => '已完成' ],
            [ 'status' => -1, 'name' => '已关闭' ],
        ];
    }

    /**
     * 订单统计
     * @return array
     */
    public function getStat()
    {
        if (!$this->shopOrderExists()) {
            return [ 'total' => 0, 'wait_pay' => 0, 'wait_delivery' => 0, 'finish' => 0, 'closed' => 0 ];
        }

        $stat = Db::name('shop_order')
            ->fieldRaw("
                COUNT(*) as total,
                SUM(CASE WHEN order_status = 0 THEN 1 ELSE 0 END) as wait_pay,
                SUM(CASE WHEN order_status = 10 THEN 1 ELSE 0 END) as wait_delivery,
                SUM(CASE WHEN order_status >= 20 THEN 1 ELSE 0 END) as finish,
                SUM(CASE WHEN order_status = -1 THEN 1 ELSE 0 END) as closed
            ")
            ->find();

        return [
            'total' => (int)($stat['total'] ?? 0),
            'wait_pay' => (int)($stat['wait_pay'] ?? 0),
            'wait_delivery' => (int)($stat['wait_delivery'] ?? 0),
            'finish' => (int)($stat['finish'] ?? 0),
            'closed' => (int)($stat['closed'] ?? 0),
        ];
    }

    /**
     * 获取订单状态名称
     * @param int $status
     * @return string
     */
    private function __getStatusName($status)
    {
        $names = [
            0 => '待支付',
            10 => '已支付/待发货',
            20 => '已发货',
            30 => '已完成',
            -1 => '已关闭',
        ];
        return $names[(int)$status] ?? '未知';
    }

    /**
     * 判断 shop 插件的订单表是否存在
     * @return bool
     */
    private function shopOrderExists(): bool
    {
        $prefix = config('database.connections.mysql.prefix');
        return !empty(Db::query("SHOW TABLES LIKE '{$prefix}shop_order'"));
    }
}