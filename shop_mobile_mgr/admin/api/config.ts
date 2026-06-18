import request from '@/utils/request'

/**
 * 获取插件配置
 */
export function getConfig() {
    return request.get(`shop_mobile_mgr/config`)
}

/**
 * 保存插件配置
 */
export function setConfig(data: Record<string, any>) {
    return request.post(`shop_mobile_mgr/config`, data, { showSuccessMessage: true })
}
