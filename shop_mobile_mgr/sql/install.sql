DROP TABLE IF EXISTS `{{prefix}}shop_mobile_mgr_config`;
CREATE TABLE `{{prefix}}shop_mobile_mgr_config` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键',
  `config_key` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '配置键',
  `config_value` TEXT DEFAULT NULL COMMENT '配置值',
  `create_time` INT(11) NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` INT(11) NOT NULL DEFAULT 0 COMMENT '修改时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_config_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_general_ci COMMENT='移动端店铺管理插件配置';

-- 默认配置
INSERT INTO `{{prefix}}shop_mobile_mgr_config` (`config_key`, `config_value`, `create_time`) VALUES
('is_enable', '1', UNIX_TIMESTAMP()),
('allow_order_process', '1', UNIX_TIMESTAMP()),
('allow_goods_edit', '1', UNIX_TIMESTAMP());
