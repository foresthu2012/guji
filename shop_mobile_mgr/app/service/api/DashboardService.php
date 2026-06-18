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

use app\model\member\Member;
use think\facade\Db;
use core\base\BaseApiService;

/**
 * 数据概览 Service
 */
class DashboardService extends BaseApiService
{
    /**
     * 获取核心统计数据
     * @return array
     */
    public function getStat()
    {
        $today_start = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
        $today_end = $today_start + 86399;
        $yesterday_start = $today_start - 86400;
        $yesterday_end = $today_end - 86400;

        // 会员总数
        $member_count = ( new Member() )->count();

        // 今日新增会员
        $today_member = ( new Member() )->where([ [ 'create_time', '>=', $today_start ], [ 'create_time', '<=', $today_end ] ])->count();

        // 订单统计 - 从 shop 插件取数据（如果安装了 shop）
        $today_order_amount = 0;
        $today_order_count = 0;
        $total_order_count = 0;
        $total_sale_money = 0;

        if ($this->shopOrderExists()) {
            // 今日订单金额和数量
            $today_order = Db::name('shop_order')
                ->where('pay_time', '>=', $today_start)
                ->where('pay_time', '<=', $today_end)
                ->where('order_status', '>=', 10)
                ->fieldRaw('COUNT(*) as order_count, IFNULL(SUM(order_money), 0) as order_amount')
                ->find();
            $today_order_count = (int)($today_order['order_count'] ?? 0);
            $today_order_amount = (float)($today_order['order_amount'] ?? 0);

            // 累计
            $total = Db::name('shop_order')
                ->where('order_status', '>=', 10)
                ->fieldRaw('COUNT(*) as order_count, IFNULL(SUM(order_money), 0) as sale_money')
                ->find();
            $total_order_count = (int)($total['order_count'] ?? 0);
            $total_sale_money = (float)($total['sale_money'] ?? 0);
        }

        return [
            'member_count' => $member_count,
            'today_member' => $today_member,
            'today_order_amount' => $today_order_amount,
            'today_order_count' => $today_order_count,
            'total_order_count' => $total_order_count,
            'total_sale_money' => $total_sale_money,
        ];
    }

    /**
     * 获取今日明细数据
     * @return array
     */
    public function getTodayData()
    {
        $today_start = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
        $today_end = $today_start + 86399;

        // 各状态订单数
        $order_status_stat = [];

        if ($this->shopOrderExists()) {
            $list = Db::name('shop_order')
                ->where('create_time', '>=', $today_start)
                ->where('create_time', '<=', $today_end)
                ->fieldRaw('order_status, COUNT(*) as count')
                ->group('order_status')
                ->select()
                ->toArray();
            foreach ($list as $item) {
                $order_status_stat[(int)$item['order_status']] = (int)$item['count'];
            }
        }

        return [
            'order_status_stat' => $order_status_stat,
            'today_time' => date('Y-m-d'),
        ];
    }

    /**
     * 获取趋势数据
     * @param array $params
     * @return array
     */
    public function getTrend($params = [])
    {
        $days = (int)($params['days'] ?? 7);

        $trend = [];
        $shop_order_exists = $this->shopOrderExists();

        for ($i = $days - 1; $i >= 0; $i--) {
            $day_start = mktime(0, 0, 0, date('m'), date('d') - $i, date('Y'));
            $day_end = $day_start + 86399;
            $date_label = date('m-d', $day_start);

            $order_amount = 0;
            $order_count = 0;

            if ($shop_order_exists) {
                $day_data = Db::name('shop_order')
                    ->where('pay_time', '>=', $day_start)
                    ->where('pay_time', '<=', $day_end)
                    ->where('order_status', '>=', 10)
                    ->fieldRaw('COUNT(*) as count, IFNULL(SUM(order_money), 0) as amount')
                    ->find();
                $order_count = (int)($day_data['count'] ?? 0);
                $order_amount = (float)($day_data['amount'] ?? 0);
            }

            $trend[] = [
                'date' => $date_label,
                'order_count' => $order_count,
                'order_amount' => $order_amount,
            ];
        }

        return $trend;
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