<template>
    <div class="main-container">
        <el-card class="box-card !border-none" shadow="never">
            <div class="flex justify-between items-center">
                <span class="text-page-title">{{ pageName }}</span>
            </div>
        </el-card>

        <el-card class="box-card mt-[15px] !border-none" shadow="never">
            <el-form :model="formData" label-width="150px" ref="formRef" class="page-form">
                <el-form-item label="启用插件" prop="is_enable">
                    <el-switch v-model="formData.is_enable" :active-value="1" :inactive-value="0" />
                    <span class="ml-[10px] text-gray-400 text-sm">开启后商家可以在手机端访问店铺管理功能</span>
                </el-form-item>

                <el-form-item label="允许订单处理" prop="allow_order_process">
                    <el-switch v-model="formData.allow_order_process" :active-value="1" :inactive-value="0" />
                    <span class="ml-[10px] text-gray-400 text-sm">允许在手机上处理订单（发货、关闭等操作）</span>
                </el-form-item>

                <el-form-item label="允许商品编辑" prop="allow_goods_edit">
                    <el-switch v-model="formData.allow_goods_edit" :active-value="1" :inactive-value="0" />
                    <span class="ml-[10px] text-gray-400 text-sm">允许在手机上修改商品上下架状态</span>
                </el-form-item>
            </el-form>
        </el-card>

        <div class="fixed-footer-wrap">
            <div class="fixed-footer">
                <el-button type="primary" @click="saveConfig">{{ t('save') }}</el-button>
            </div>
        </div>
    </div>
</template>

<script lang="ts" setup>
import { ref, reactive } from 'vue'
import { t } from '@/lang'
import { useRoute } from 'vue-router'
import { getConfig, setConfig } from '@/addon/shop_mobile_mgr/api/config'

const route = useRoute()
const pageName = route.meta.title
const formRef = ref()
const formData = reactive({
    is_enable: 1,
    allow_order_process: 1,
    allow_goods_edit: 1,
})

const loadConfig = () => {
    getConfig().then((res) => {
        if (res.data) {
            Object.assign(formData, res.data)
        }
    })
}

loadConfig()

const saveConfig = () => {
    setConfig({ ...formData }).then(() => { })
}
</script>
