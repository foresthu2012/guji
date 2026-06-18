<template>
    <view :style="themeColor()" class="dashboard-container">
        <!-- 顶部统计卡片 -->
        <view class="stat-grid">
            <view class="stat-card">
                <view class="stat-value">{{ statData.today_order_count }}</view>
                <view class="stat-label">今日订单</view>
            </view>
            <view class="stat-card">
                <view class="stat-value">¥{{ statData.today_order_amount }}</view>
                <view class="stat-label">今日销售额</view>
            </view>
            <view class="stat-card">
                <view class="stat-value">{{ statData.today_member }}</view>
                <view class="stat-label">今日新增会员</view>
            </view>
            <view class="stat-card">
                <view class="stat-value">{{ statData.member_count }}</view>
                <view class="stat-label">会员总数</view>
            </view>
        </view>

        <!-- 订单待处理 -->
        <view class="section">
            <view class="section-header">
                <text class="section-title">订单概览</text>
                <text class="section-more" @tap="navigateTo('/addon/shop_mobile_mgr/pages/order/list')">查看更多 ></text>
            </view>
            <view class="order-stat-grid">
                <view class="order-stat-item" @tap="navigateTo('/addon/shop_mobile_mgr/pages/order/list?status=all')">
                    <view class="order-stat-num">{{ orderStat.total }}</view>
                    <view>全部</view>
                </view>
                <view class="order-stat-item" @tap="navigateTo('/addon/shop_mobile_mgr/pages/order/list?status=0')">
                    <view class="order-stat-num warn">{{ orderStat.wait_pay }}</view>
                    <view>待付款</view>
                </view>
                <view class="order-stat-item" @tap="navigateTo('/addon/shop_mobile_mgr/pages/order/list?status=10')">
                    <view class="order-stat-num primary">{{ orderStat.wait_delivery }}</view>
                    <view>待发货</view>
                </view>
                <view class="order-stat-item" @tap="navigateTo('/addon/shop_mobile_mgr/pages/order/list?status=30')">
                    <view class="order-stat-num success">{{ orderStat.finish }}</view>
                    <view>已完成</view>
                </view>
            </view>
        </view>

        <!-- 近期趋势（折线简化版） -->
        <view class="section">
            <view class="section-header">
                <text class="section-title">近7天销售趋势</text>
            </view>
            <view class="trend-chart" v-if="trendData.length">
                <view class="trend-item" v-for="(item, index) in trendData" :key="index">
                    <view class="trend-bar-wrap">
                        <view class="trend-bar" :style="{ height: getBarHeight(item.order_amount) + 'px' }"></view>
                    </view>
                    <view class="trend-label">{{ item.date }}</view>
                </view>
            </view>
            <view class="empty-tip" v-else>暂无数据</view>
        </view>
    </view>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getStat, getTrend, getOrderStat } from '@/addon/shop_mobile_mgr/api'

const statData = ref({
    today_order_count: 0,
    today_order_amount: 0,
    today_member: 0,
    member_count: 0,
})

const orderStat = ref({
    total: 0,
    wait_pay: 0,
    wait_delivery: 0,
    finish: 0,
    closed: 0,
})

const trendData = ref<any[]>([])

onMounted(() => {
    loadData()
})

const loadData = async () => {
    try {
        const statRes = await getStat()
        statData.value = statRes.data ?? statData.value

        const trendRes = await getTrend({ days: 7 })
        trendData.value = trendRes.data ?? []

        const orderStatRes = await getOrderStat()
        orderStat.value = orderStatRes.data ?? orderStat.value
    } catch (e) {
        console.error(e)
    }
}

const getBarHeight = (amount: number) => {
    const maxAmount = Math.max(...trendData.value.map((i: any) => i.order_amount), 1)
    return Math.max((amount / maxAmount) * 80, 4)
}

const navigateTo = (url: string) => {
    uni.navigateTo({ url })
}
</script>

<style scoped>
.dashboard-container { padding: 20rpx; background: #f5f5f5; min-height: 100vh; }
.stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20rpx; }
.stat-card { background: #fff; border-radius: 16rpx; padding: 30rpx; text-align: center; box-shadow: 0 2rpx 8rpx rgba(0,0,0,.06); }
.stat-value { font-size: 40rpx; font-weight: 700; color: #333; }
.stat-label { font-size: 24rpx; color: #999; margin-top: 10rpx; }
.section { background: #fff; border-radius: 16rpx; padding: 30rpx; margin-top: 20rpx; }
.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20rpx; }
.section-title { font-size: 28rpx; font-weight: 600; color: #333; }
.section-more { font-size: 24rpx; color: #2979ff; }
.order-stat-grid { display: flex; justify-content: space-around; text-align: center; }
.order-stat-num { font-size: 40rpx; font-weight: 700; color: #333; }
.order-stat-num.warn { color: #ff9900; }
.order-stat-num.primary { color: #2979ff; }
.order-stat-num.success { color: #19be6b; }
.trend-chart { display: flex; align-items: flex-end; justify-content: space-around; height: 120rpx; padding-top: 20rpx; }
.trend-item { flex: 1; display: flex; flex-direction: column; align-items: center; }
.trend-bar-wrap { width: 40rpx; height: 100rpx; display: flex; align-items: flex-end; justify-content: center; }
.trend-bar { width: 30rpx; background: linear-gradient(to top, #2979ff, #7cb5ff); border-radius: 8rpx 8rpx 0 0; min-height: 4rpx; }
.trend-label { font-size: 20rpx; color: #999; margin-top: 10rpx; }
.empty-tip { text-align: center; padding: 40rpx; color: #ccc; font-size: 28rpx; }
</style>
