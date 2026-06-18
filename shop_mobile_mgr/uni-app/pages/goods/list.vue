<template>
    <view :style="themeColor()" class="goods-list-container">
        <!-- 搜索 -->
        <view class="search-bar">
            <input v-model="searchText" placeholder="搜索商品名称" class="search-input" @confirm="loadList(1)" />
            <view class="search-btn" @tap="loadList(1)">搜索</view>
        </view>

        <!-- 状态筛选 -->
        <view class="filter-bar">
            <view
                v-for="f in filters"
                :key="f.value"
                class="filter-item"
                :class="{ active: currentFilter === f.value }"
                @tap="switchFilter(f.value)"
            >{{ f.label }}</view>
        </view>

        <!-- 商品列表 -->
        <view class="goods-list">
            <view class="goods-card" v-for="item in goodsList" :key="item.goods_id">
                <image :src="item.goods_cover || item.goods_image || '/static/image/icon.png'" class="goods-img" mode="aspectFill" />
                <view class="goods-info">
                    <view class="goods-name">{{ item.goods_name }}</view>
                    <view class="goods-price">¥{{ item.price }}</view>
                    <view class="goods-meta">
                        <text>已售 {{ item.sale_num }}</text>
                        <text>库存 {{ item.stock }}</text>
                    </view>
                </view>
                <view class="goods-action">
                    <view
                        class="state-tag"
                        :class="item.goods_state == 1 ? 'on' : 'off'"
                        @tap="toggleState(item)"
                    >{{ item.goods_state == 1 ? '已上架' : '已下架' }}</view>
                </view>
            </view>
            <view class="empty-tip" v-if="goodsList.length === 0 && !loading">暂无商品</view>
        </view>

        <view class="load-more" v-if="hasMore" @tap="loadMore">
            <text v-if="!loading">加载更多</text>
            <text v-else>加载中...</text>
        </view>
    </view>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getGoodsList, modifyGoodsState } from '@/addon/shop_mobile_mgr/api'

const filters = [
    { value: '', label: '全部' },
    { value: 1, label: '上架' },
    { value: 0, label: '下架' },
]

const searchText = ref('')
const currentFilter = ref('')
const goodsList = ref<any[]>([])
const page = ref(1)
const hasMore = ref(true)
const loading = ref(false)

onMounted(() => {
    loadList(1)
})

const switchFilter = (v: string) => {
    currentFilter.value = v
    loadList(1)
}

const loadList = async (p: number) => {
    loading.value = true
    page.value = p
    try {
        const res = await getGoodsList({
            page: p,
            limit: 10,
            goods_name: searchText.value,
            goods_state: currentFilter.value,
        })
        if (p === 1) {
            goodsList.value = res.data?.data ?? []
        } else {
            goodsList.value = [...goodsList.value, ...(res.data?.data ?? [])]
        }
        const total = res.data?.total ?? 0
        hasMore.value = goodsList.value.length < total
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

const toggleState = async (item: any) => {
    const newState = item.goods_state == 1 ? 0 : 1
    try {
        await modifyGoodsState({ goods_id: item.goods_id, goods_state: newState })
        item.goods_state = newState
        uni.showToast({ title: newState == 1 ? '已上架' : '已下架', icon: 'success' })
    } catch (e) {
        console.error(e)
    }
}
</script>

<style scoped>
.goods-list-container { background: #f5f5f5; min-height: 100vh; }
.search-bar { display: flex; padding: 20rpx; background: #fff; }
.search-input { flex: 1; height: 64rpx; background: #f5f5f5; border-radius: 32rpx; padding: 0 30rpx; font-size: 26rpx; }
.search-btn { width: 100rpx; line-height: 64rpx; text-align: center; color: #2979ff; font-size: 26rpx; }
.filter-bar { display: flex; background: #fff; padding: 0 20rpx 20rpx; gap: 16rpx; }
.filter-item { padding: 8rpx 24rpx; border-radius: 30rpx; font-size: 24rpx; color: #666; background: #f5f5f5; }
.filter-item.active { background: #2979ff; color: #fff; }
.goods-list { padding: 0 20rpx; }
.goods-card { display: flex; background: #fff; border-radius: 16rpx; padding: 24rpx; margin-top: 16rpx; position: relative; }
.goods-img { width: 160rpx; height: 160rpx; border-radius: 12rpx; background: #f0f0f0; }
.goods-info { flex: 1; margin: 0 20rpx; display: flex; flex-direction: column; justify-content: space-between; }
.goods-name { font-size: 26rpx; color: #333; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.goods-price { font-size: 30rpx; font-weight: 700; color: #e4393c; }
.goods-meta { font-size: 22rpx; color: #999; display: flex; gap: 20rpx; }
.goods-action { display: flex; flex-direction: column; justify-content: center; }
.state-tag { padding: 8rpx 20rpx; border-radius: 20rpx; font-size: 22rpx; }
.state-tag.on { background: #e8f5e9; color: #19be6b; }
.state-tag.off { background: #f5f5f5; color: #999; }
.empty-tip { text-align: center; padding: 100rpx 0; color: #ccc; font-size: 28rpx; }
.load-more { text-align: center; padding: 30rpx; color: #999; font-size: 24rpx; }
</style>
