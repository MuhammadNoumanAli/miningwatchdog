INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_IMPORT_PRODUCTS_PAGE_COUNT', '0', '');
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_UPDATE_PRODUCTS_AFTER_MINUTES', '15', '');
INSERT INTO `tbl_cron_schedules` (`cron_id`, `cron_name`, `cron_command`, `cron_duration`, `cron_active`) VALUES (NULL, 'Import products from mining watch dog', 'MinerProduct/import', '20', '1');
INSERT INTO `tbl_cron_schedules` (`cron_id`, `cron_name`, `cron_command`, `cron_duration`, `cron_active`) VALUES (NULL, 'Updates products imported from mining watch dog', 'MinerProduct/updateProducts', '5', '1');
ALTER TABLE `tbl_products` ADD `product_miner_id` INT NOT NULL DEFAULT '0' AFTER `product_updated_on`;
ALTER TABLE `tbl_products` ADD `product_daily_profit` VARCHAR(255) NOT NULL AFTER `product_miner_id`;
ALTER TABLE `tbl_products` ADD `product_sync_on` DATETIME NOT NULL AFTER `product_daily_profit`;

CREATE TABLE `tbl_product_miner_algorithms` (
  `pma_product_id` int(11) NOT NULL,
  `pma_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pma_hashrate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pma_consumption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pma_efficiency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_product_miner_algorithms`
  ADD PRIMARY KEY (`pma_product_id`);

CREATE TABLE `tbl_product_miner_profitability` (
  `pmp_id` int(11) NOT NULL,
  `pmp_product_id` int(11) NOT NULL,
  `pmp_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pmp_per_day` decimal(10,2) DEFAULT NULL,
  `pmp_per_month` decimal(10,2) DEFAULT NULL,
  `pmp_per_year` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_product_miner_profitability`
  ADD PRIMARY KEY (`pmp_id`);

ALTER TABLE `tbl_product_miner_profitability`
  MODIFY `pmp_id` int(11) NOT NULL AUTO_INCREMENT;

CREATE TABLE `tbl_product_miner_graph` (
  `pmg_id` bigint(11) NOT NULL,
  `pmg_product_id` bigint(11) NOT NULL,
  `pmg_graph_id` bigint(11) DEFAULT NULL,
  `pmg_profit` decimal(10,2) DEFAULT NULL,
  `pmg_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_product_miner_graph`
  ADD PRIMARY KEY (`pmg_id`);

ALTER TABLE `tbl_product_miner_graph`
  MODIFY `pmg_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbl_orders` ADD `order_usdt_transaction_fee` DECIMAL(16,8) NULL DEFAULT NULL AFTER `order_usdt_reward_point_value`;
ALTER TABLE `tbl_order_products` ADD `op_usdt_unit_transaction_fee` DECIMAL(16,8) NULL DEFAULT NULL AFTER `op_usdt_actual_shipping_charges`;
INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_USDT_SESSION_TIME_SECOND', '300', '');

ALTER TABLE `tbl_seller_products_lang` ADD `selprod_description` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL AFTER `selprod_tags_string`;

CREATE TABLE `tbl_seller_product_specifications` (
  `selprodspec_id` int(11) NOT NULL,
  `selprodspec_selprod_id` int(11) NOT NULL,
  `selprodspec_prod_specification_id` int(11) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_seller_product_specifications`
  ADD PRIMARY KEY (`selprodspec_id`),
  ADD KEY `selprodspec_selprod_id` (`selprodspec_selprod_id`);

ALTER TABLE `tbl_seller_product_specifications`
  MODIFY `selprodspec_id` int(11) NOT NULL AUTO_INCREMENT;

CREATE TABLE `tbl_seller_product_specifications_lang` (
  `selprodspeclang_selprodspec_id` int(11) NOT NULL,
  `selprodspeclang_lang_id` int(11) NOT NULL,
  `selprodspec_name` varchar(255) CHARACTER SET utf8mb4 NOT NULL,
  `selprodspec_value` varchar(255) CHARACTER SET utf8mb4 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tbl_seller_product_specifications_lang`
  ADD PRIMARY KEY (`selprodspeclang_selprodspec_id`,`selprodspeclang_lang_id`) USING BTREE;

ALTER TABLE `tbl_seller_products` ADD `selprod_admin_specification_sync` TINYINT NOT NULL DEFAULT '0' AFTER `selprod_category_id`;

ALTER TABLE `tbl_seller_products` ADD `selprod_specification_updated` TINYINT NOT NULL DEFAULT '0' AFTER `selprod_admin_specification_sync`;

ALTER TABLE `tbl_orders` ADD `order_usdt_token_type` VARCHAR(255) NULL DEFAULT NULL AFTER `order_usdt_transaction_fee`;

ALTER TABLE `tbl_seller_products_lang` ADD `selprod_youtube_video` VARCHAR(255) NULL AFTER `selprod_description`;

INSERT INTO `tbl_payment_methods` (`pmethod_id`, `pmethod_identifier`, `pmethod_code`, `pmethod_active`, `pmethod_display_order`, `pmethod_type`) VALUES (NULL, 'Paypal', 'Paypal', '1', '20', '-1');

UPDATE `tbl_configurations` SET `conf_val` = '30' WHERE `tbl_configurations`.`conf_name` = 'CONF_UPDATE_PRODUCTS_AFTER_MINUTES';
ALTER TABLE `tbl_product_specifications` CHANGE `prodspec_id` `prodspec_id` BIGINT(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `tbl_product_specifications_lang` CHANGE `prodspeclang_prodspec_id` `prodspeclang_prodspec_id` BIGINT(11) NOT NULL;

INSERT INTO `tbl_configurations` (`conf_name`, `conf_val`, `conf_common`) VALUES ('CONF_MINER_UPDATE_SYNC_PAGE', '0', '');
