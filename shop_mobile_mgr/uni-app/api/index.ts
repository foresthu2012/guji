import request from '@/utils/request'

/***************************************************** 数据概览 ****************************************************/

/**
 * 获取数据统计
 */
export function getStat() {
    return request.get('shop_mobile_mgr/dashboard/stat')
}

/**
 * 获取今日数据
 */
export function getTodayData() {
    return request.get('shop_mobile_mgr/dashboard/today')
}

/**
 * 获取趋势数据
 * @param params { days }
 */
export function getTrend(params: Record<string, any>) {
    return request.get('shop_mobile_mgr/dashboard/trend', { params })
}

/***************************************************** 订单管理 ****************************************************/

/**
 * 获取订单列表
 */
export function getOrderList(params: Record<string, any>) {
    return request.get('shop_mobile_mgr/order', { params })
}

/**
 * 获取订单详情
 */
export function getOrderDetail(order_id: number) {
    return request.get(`shop_mobile_mgr/order/${ order_id }`)
}

/**
 * 订单发货
 */
export function deliveryOrder(data: Record<string, any>) {
    return request.post('shop_mobile_mgr/order/delivery', data, { showSuccessMessage: true })
}

/**
 * 关闭订单
 */
export function closeOrder(data: Record<string, any>) {
    return request.post('shop_mobile_mgr/order/close', data, { showSuccessMessage: true })
}

/**
 * 获取订单状态列表
 */
export function getOrderStatus() {
    return request.get('shop_mobile_mgr/order/status')
}

/**
 * 获取订单统计
 */
export function getOrderStat() {
    return request.get('shop_mobile_mgr/order/stat')
}

/***************************************************** 商品管理 ****************************************************/

/**
 * 获取商品列表
 */
export function getGoodsList(params: Record<string, any>) {
    return request.get('shop_mobile_mgr/goods', { params })
}

/**
 * 获取商品详情
 */
export function getGoodsDetail(goods_id: number) {
    return request.get(`shop_mobile_mgr/goods/${ goods_id }`)
}

/**
 * 修改商品上下架状态
 */
export function modifyGoodsState(data: Record<string, any>) {
    return request.put('shop_mobile_mgr/goods/state', data, { showSuccessMessage: true })
}
