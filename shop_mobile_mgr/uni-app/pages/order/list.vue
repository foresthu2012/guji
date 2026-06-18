<template>
    <view :style="themeColor()" class="order-list-container">
        <!-- 状态选项卡 -->
        <view class="tabs">
            <view
                v-for="tab in tabs"
                :key="tab.status"
                class="tab-item"
                :class="{ active: currentTab === tab.status }"
                @tap="switchTab(tab.status)"
            >{{ tab.name }}</view>
        </view>

        <!-- 搜索栏 -->
        <view class="search-bar">
            <input v-model="searchText" placeholder="搜索订单号" class="search-input" @confirm="loadList(1)" />
            <view class="search-btn" @tap="loadList(1)">搜索</view>
        </view>

        <!-- 订单列表 -->
        <view class="order-list">
            <view class="order-card" v-for="item in orderList" :key="item.order_id" @tap="goDetail(item.order_id)">
                <view class="order-header">
                    <text class="order-no">{{ item.order_no }}</text>
                    <text class="order-status" :class="'status-' + item.order_status">{{ item.order_status_name }}</text>
                </view>
                <view class="order-body">
                    <text class="order-money">¥{{ item.order_money }}</text>
                    <text class="order-time">{{ formatTime(item.create_time) }}</text>
                </view>
            </view>
            <view class="empty-tip" v-if="orderList.length === 0 && !loading">暂无订单</view>
        </view>

        <!-- 加载更多 -->
        <view class="load-more" v-if="hasMore" @tap="loadMore">
            <text v-if="!loading">加载更多</text>
            <text v-else>加载中...</text>
        </view>
    </view>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getOrderList, getOrderStat } from '@/addon/shop_mobile_mgr/api'

const tabs = [
    { status: 'all', name: '全部' },
    { status: 0, name: '待付款' },
    { status: 10, name: '待发货' },
    { status: 20, name: '已发货' },
    { status: 30, name: '已完成' },
]

const currentTab = ref('all')
const searchText = ref('')
const orderList = ref<any[]>([])
const page = ref(1)
const hasMore = ref(true)
const loading = ref(false)

onMounted(() => {
    loadList(1)
})

const switchTab = (status: string) => {
    currentTab.value = status
    loadList(1)
}

const loadList = async (p: number) => {
    loading.value = true
    page.value = p
    try {
        const res = await getOrderList({
            page: p,
            limit: 10,
            order_status: currentTab.value === 'all' ? '' : currentTab.value,
            search: searchText.value,
        })
        if (p === 1) {
            orderList.value = res.data?.data ?? []
        } else {
            orderList.value = [...orderList.value, ...(res.data?.data ?? [])]
        }
        const total = res.data?.total ?? 0
        hasMore.value = orderList.value.length < total
    } catch (e) {
        console.error(e)
    } finally {
        loading.value = false
    }
}

const loadMore = () => {
    if (!hasMore.value || loading.value) return
    loadList(page.value + 1)
}

const goDetail = (orderId: number) => {
    uni.navigateTo({ url: '/addon/shop_mobile_mgr/pages/order/detail?order_id=' + orderId })
}

const formatTime = (t: number) => {
    if (!t) return ''
    const d = new Date(t * 1000)
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0') + ' ' + String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0')
}
</script>

<style scoped>
.order-list-container { background: #f5f5f5; min-height: 100vh; }
.tabs { display: flex; background: #fff; padding: 20rpx; position: sticky; top: 0; z-index: 10; }
.tab-item { flex: 1; text-align: center; font-size: 26rpx; color: #666; padding: 10rpx 0; border-bottom: 4rpx solid transparent; }
.tab-item.active { color: #2979ff; border-bottom-color: #2979ff; font-weight: 600; }
.search-bar { display: flex; padding: 20rpx; background: #fff; border-top: 2rpx solid #f0f0f0; }
.search-input { flex: 1; height: 64rpx; background: #f5f5f5; border-radius: 32rpx; padding: 0 30rpx; font-size: 26rpx; }
.search-btn { width: 100rpx; line-height: 64rpx; text-align: center; color: #2979ff; font-size: 26rpx; }
.order-list { padding: 0 20rpx; }
.order-card { background: #fff; border-radius: 16rpx; padding: 24rpx; margin-top: 16rpx; }
.order-header { display: flex; justify-content: space-between; margin-bottom: 16rpx; }
.order-no { font-size: 24rpx; color: #333; font-weight: 500; }
.order-status { font-size: 24rpx; }
.order-status.status-0 { color: #ff9900; }
.order-status.status-10 { color: #2979ff; }
.order-status.status--1 { color: #999; }
.order-body { display: flex; justify-content: space-between; }
.order-money { font-size: 32rpx; font-weight: 700; color: #e4393c; }
.order-time { font-size: 22rpx; color: #999; }
.empty-tip { text-align: center; padding: 100rpx 0; color: #ccc; font-size: 28rpx; }
.load-more { text-align: center; padding: 30rpx; color: #999; font-size: 24rpx; }
</style>
