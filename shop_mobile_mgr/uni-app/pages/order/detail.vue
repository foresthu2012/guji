<template>
    <view :style="themeColor()" class="order-detail-container">
        <view class="card" v-if="order.order_id">
            <view class="card-header">订单信息</view>
            <view class="info-row"><text class="label">订单编号</text><text class="value">{{ order.order_no }}</text></view>
            <view class="info-row"><text class="label">订单状态</text><text class="value status-text">{{ order.order_status_name }}</text></view>
            <view class="info-row"><text class="label">订单金额</text><text class="value price">¥{{ order.order_money }}</text></view>
            <view class="info-row"><text class="label">创建时间</text><text class="value">{{ formatTime(order.create_time) }}</text></view>
            <view class="info-row" v-if="order.pay_time"><text class="label">支付时间</text><text class="value">{{ formatTime(order.pay_time) }}</text></view>
        </view>

        <!-- 商品列表 -->
        <view class="card" v-if="order.items && order.items.length">
            <view class="card-header">商品信息</view>
            <view class="goods-item" v-for="item in order.items" :key="item.order_item_id">
                <image :src="item.item_image || '/static/image/icon.png'" class="goods-img" mode="aspectFill" />
                <view class="goods-info">
                    <view class="goods-name">{{ item.item_name }}</view>
                    <view class="goods-sku">¥{{ item.price }} x {{ item.num }}</view>
                </view>
                <text class="goods-money">¥{{ item.item_money }}</text>
            </view>
        </view>

        <!-- 会员信息 -->
        <view class="card" v-if="order.member_info">
            <view class="card-header">买家信息</view>
            <view class="info-row"><text class="label">昵称</text><text class="value">{{ order.member_info.nickname || '-' }}</text></view>
            <view class="info-row"><text class="label">手机号</text><text class="value">{{ order.member_info.mobile || '-' }}</text></view>
        </view>

        <!-- 操作 -->
        <view class="action-bar" v-if="order.order_status == 10">
            <button class="btn btn-primary" @tap="openDeliveryDialog">立即发货</button>
            <button class="btn btn-default" @tap="handleClose">关闭订单</button>
        </view>

        <!-- 发货弹窗 -->
        <uni-popup ref="deliveryPopup" type="bottom">
            <view class="delivery-form">
                <view class="form-title">填写发货信息</view>
                <view class="form-item">
                    <text>物流公司</text>
                    <input v-model="deliveryData.express_company_name" placeholder="请输入物流公司" />
                </view>
                <view class="form-item">
                    <text>物流单号</text>
                    <input v-model="deliveryData.express_no" placeholder="请输入快递单号" />
                </view>
                <view class="form-btns">
                    <button class="btn btn-default" @tap="closeDeliveryDialog">取消</button>
                    <button class="btn btn-primary" @tap="submitDelivery">确认发货</button>
                </view>
            </view>
        </uni-popup>
    </view>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getOrderDetail, deliveryOrder, closeOrder } from '@/addon/shop_mobile_mgr/api'

const order = ref<any>({})
const deliveryPopup = ref()
const deliveryData = ref({
    express_company_name: '',
    express_no: '',
})

const openDeliveryDialog = () => {
    deliveryData.value = { express_company_name: '', express_no: '' }
    deliveryPopup.value?.open()
}

const closeDeliveryDialog = () => {
    deliveryPopup.value?.close()
}

onMounted(() => {
    const pages = getCurrentPages()
    const page = pages[pages.length - 1] as any
    const orderId = page.options?.order_id
    if (orderId) loadDetail(Number(orderId))
})

const loadDetail = async (id: number) => {
    try {
        const res = await getOrderDetail(id)
        order.value = res.data ?? {}
    } catch (e) {
        console.error(e)
    }
}

const submitDelivery = async () => {
    if (!deliveryData.value.express_no) {
        uni.showToast({ title: '请填写物流单号', icon: 'none' })
        return
    }
    try {
        await deliveryOrder({
            order_id: order.value.order_id,
            delivery_type: 'express',
            express_company_name: deliveryData.value.express_company_name,
            express_no: deliveryData.value.express_no,
        })
        uni.showToast({ title: '发货成功', icon: 'success' })
        deliveryPopup.value?.close()
        loadDetail(order.value.order_id)
    } catch (e) {
        console.error(e)
    }
}

const handleClose = async () => {
    uni.showModal({
        title: '提示',
        content: '确定要关闭该订单吗？',
        success: async (res) => {
            if (res.confirm) {
                try {
                    await closeOrder({
                        order_id: order.value.order_id,
                        close_reason: '商家关闭订单',
                    })
                    uni.showToast({ title: '关闭成功', icon: 'success' })
                    loadDetail(order.value.order_id)
                } catch (e) {
                    console.error(e)
                }
            }
        }
    })
}

const formatTime = (t: number) => {
    if (!t) return ''
    const d = new Date(t * 1000)
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0') + ' ' + String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0')
}
</script>

<style scoped>
.order-detail-container { background: #f5f5f5; min-height: 100vh; padding-bottom: 120rpx; }
.card { background: #fff; margin: 20rpx; border-radius: 16rpx; padding: 30rpx; }
.card-header { font-size: 28rpx; font-weight: 600; color: #333; margin-bottom: 20rpx; padding-bottom: 16rpx; border-bottom: 2rpx solid #f0f0f0; }
.info-row { display: flex; justify-content: space-between; padding: 12rpx 0; font-size: 26rpx; }
.info-row .label { color: #999; }
.info-row .value { color: #333; }
.info-row .price { color: #e4393c; font-weight: 700; font-size: 30rpx; }
.goods-item { display: flex; align-items: center; padding: 16rpx 0; border-bottom: 2rpx solid #f5f5f5; }
.goods-item:last-child { border-bottom: none; }
.goods-img { width: 120rpx; height: 120rpx; border-radius: 8rpx; background: #f0f0f0; }
.goods-info { flex: 1; margin: 0 20rpx; }
.goods-name { font-size: 26rpx; color: #333; }
.goods-sku { font-size: 22rpx; color: #999; margin-top: 8rpx; }
.goods-money { font-size: 28rpx; color: #e4393c; font-weight: 600; }
.action-bar { position: fixed; bottom: 0; left: 0; right: 0; display: flex; gap: 20rpx; padding: 20rpx; background: #fff; box-shadow: 0 -2rpx 10rpx rgba(0,0,0,.05); }
.btn { flex: 1; height: 80rpx; line-height: 80rpx; border-radius: 12rpx; font-size: 28rpx; text-align: center; }
.btn-primary { background: #2979ff; color: #fff; }
.btn-default { background: #f5f5f5; color: #333; }
.delivery-form { padding: 40rpx; background: #fff; border-radius: 20rpx 20rpx 0 0; }
.form-title { font-size: 32rpx; font-weight: 700; margin-bottom: 30rpx; }
.form-item { margin-bottom: 24rpx; }
.form-item text { display: block; font-size: 26rpx; color: #666; margin-bottom: 10rpx; }
.form-item input { height: 72rpx; border: 2rpx solid #eee; border-radius: 12rpx; padding: 0 20rpx; font-size: 26rpx; }
.form-btns { display: flex; gap: 20rpx; margin-top: 30rpx; }
</style>
