<?php
return [
    'pages' => <<<EOT
        // PAGE_BEGIN
        {
            "root": "addon/shop_mobile_mgr",
            "pages": [
                {
                    "path": "pages/dashboard/index",
                    "style": {
                        "navigationBarTitleText": "%shop_mobile_mgr.pages.dashboard%"
                    },
                    "needLogin": true
                },
                {
                    "path": "pages/order/list",
                    "style": {
                        "navigationBarTitleText": "%shop_mobile_mgr.pages.order_list%"
                    },
                    "needLogin": true
                },
                {
                    "path": "pages/order/detail",
                    "style": {
                        "navigationBarTitleText": "%shop_mobile_mgr.pages.order_detail%"
                    },
                    "needLogin": true
                },
                {
                    "path": "pages/goods/list",
                    "style": {
                        "navigationBarTitleText": "%shop_mobile_mgr.pages.goods_list%"
                    },
                    "needLogin": true
                }
            ]
        },
        // PAGE_END
EOT
];