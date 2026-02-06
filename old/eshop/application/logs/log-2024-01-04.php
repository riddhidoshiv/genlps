<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2024-01-04 11:28:12 --> Query error: Unknown column 'o.delivery_boy_id' in 'on clause' - Invalid query: SELECT COUNT(DISTINCT(o.id)) as `total`
FROM `orders` `o`
LEFT JOIN `users` `u` ON `u`.`id`= `o`.`user_id`
LEFT JOIN `order_items` `oi` ON `oi`.`order_id`= `o`.`id`
LEFT JOIN `order_tracking` `ot` ON `ot`.`order_id` = `o`.`id`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `db` ON `db`.`id` = `o`.`delivery_boy_id`
ERROR - 2024-01-04 11:34:33 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 11:34:33 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 11:34:56 --> Query error: Unknown column 'o.delivery_boy_id' in 'on clause' - Invalid query: SELECT COUNT(DISTINCT(o.id)) as `total`
FROM `orders` `o`
LEFT JOIN `users` `u` ON `u`.`id`= `o`.`user_id`
LEFT JOIN `order_items` `oi` ON `oi`.`order_id`= `o`.`id`
LEFT JOIN `order_tracking` `ot` ON `ot`.`order_id` = `o`.`id`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `db` ON `db`.`id` = `o`.`delivery_boy_id`
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 06:21:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 06:22:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:58:56 --> Query error: Unknown column 'o.status' in 'field list' - Invalid query: SELECT `oi`.*, `a`.`name` as `user_name`, `a`.`mobile` as `recipient_contact`, `oi`.`id` as `order_item_id`, `p`.*, `v`.`product_id`, `o`.*, `o`.`id` as `order_id`, `o`.`total` as `order_total`, `o`.`wallet_balance`, `oi`.`active_status` as `oi_active_status`, `u`.`email`, `u`.`username` as `uname`, `o`.`status` as `order_status`, `p`.`name` as `pname`, `p`.`slug` as `product_slug`, `p`.`type`, `p`.`image` as `product_image`, `p`.`is_prices_inclusive_tax`, (SELECT username FROM users db where db.id=o.delivery_boy_id ) as delivery_boy, (SELECT status FROM orders o where o.id=oi.order_id  ) as order_status
FROM `order_items` `oi`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `u` ON `u`.`id` = `oi`.`user_id`
LEFT JOIN `orders` `o` ON `o`.`id`=`oi`.`order_id`
LEFT JOIN `addresses` `a` ON `a`.`id`=`o`.`address_id`
WHERE `o`.`id` = '9568'
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 07:09:34 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 13:09:52 --> Query error: Unknown column 'o.delivery_boy_id' in 'on clause' - Invalid query: SELECT COUNT(DISTINCT(o.id)) as `total`
FROM `orders` `o`
LEFT JOIN `users` `u` ON `u`.`id`= `o`.`user_id`
LEFT JOIN `order_items` `oi` ON `oi`.`order_id`= `o`.`id`
LEFT JOIN `order_tracking` `ot` ON `ot`.`order_id` = `o`.`id`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `db` ON `db`.`id` = `o`.`delivery_boy_id`
ERROR - 2024-01-04 13:10:00 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:10:00 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:10:06 --> Query error: Unknown column 'o.delivery_boy_id' in 'on clause' - Invalid query: SELECT COUNT(DISTINCT(o.id)) as `total`
FROM `orders` `o`
LEFT JOIN `users` `u` ON `u`.`id`= `o`.`user_id`
LEFT JOIN `order_items` `oi` ON `oi`.`order_id`= `o`.`id`
LEFT JOIN `order_tracking` `ot` ON `ot`.`order_id` = `o`.`id`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `db` ON `db`.`id` = `o`.`delivery_boy_id`
ERROR - 2024-01-04 13:11:42 --> Query error: Unknown column 'o.status' in 'field list' - Invalid query: SELECT `oi`.*, `a`.`name` as `user_name`, `a`.`mobile` as `recipient_contact`, `oi`.`id` as `order_item_id`, `p`.*, `v`.`product_id`, `o`.*, `o`.`id` as `order_id`, `o`.`total` as `order_total`, `o`.`wallet_balance`, `oi`.`active_status` as `oi_active_status`, `u`.`email`, `u`.`username` as `uname`, `o`.`status` as `order_status`, `p`.`name` as `pname`, `p`.`slug` as `product_slug`, `p`.`type`, `p`.`image` as `product_image`, `p`.`is_prices_inclusive_tax`, (SELECT username FROM users db where db.id=o.delivery_boy_id ) as delivery_boy, (SELECT status FROM orders o where o.id=oi.order_id  ) as order_status
FROM `order_items` `oi`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `u` ON `u`.`id` = `oi`.`user_id`
LEFT JOIN `orders` `o` ON `o`.`id`=`oi`.`order_id`
LEFT JOIN `addresses` `a` ON `a`.`id`=`o`.`address_id`
WHERE `o`.`id` = '9568'
ERROR - 2024-01-04 13:16:12 --> Query error: Unknown column 'o.delivery_boy_id' in 'where clause' - Invalid query: SELECT `oi`.*, `a`.`name` as `user_name`, `a`.`mobile` as `recipient_contact`, `oi`.`id` as `order_item_id`, `p`.*, `v`.`product_id`, `o`.*, `o`.`id` as `order_id`, `o`.`total` as `order_total`, `o`.`wallet_balance`, `oi`.`active_status` as `oi_active_status`, `u`.`email`, `u`.`username` as `uname`, `o`.`status` as `order_status`, `p`.`name` as `pname`, `p`.`slug` as `product_slug`, `p`.`type`, `p`.`image` as `product_image`, `p`.`is_prices_inclusive_tax`, (SELECT username FROM users db where db.id=o.delivery_boy_id ) as delivery_boy, (SELECT status FROM orders o where o.id=oi.order_id  ) as order_status
FROM `order_items` `oi`
LEFT JOIN `product_variants` `v` ON `oi`.`product_variant_id` = `v`.`id`
LEFT JOIN `products` `p` ON `p`.`id` = `v`.`product_id`
LEFT JOIN `users` `u` ON `u`.`id` = `oi`.`user_id`
LEFT JOIN `orders` `o` ON `o`.`id`=`oi`.`order_id`
LEFT JOIN `addresses` `a` ON `a`.`id`=`o`.`address_id`
WHERE `o`.`id` = '9568'
ERROR - 2024-01-04 13:17:36 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:17:36 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:17:36 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:17:36 --> Could not find the language line "Text.send_mail"
ERROR - 2024-01-04 13:39:46 --> Severity: Warning --> file_get_contents(assets/front_end/js/fcm_settings.js): Failed to open stream: No such file or directory /home3/genlacnb/public_html/eshop/application/controllers/admin/Web_setting.php 248
ERROR - 2024-01-04 13:39:46 --> Severity: Warning --> file_get_contents(assets/front_end/js/fcm_config.js): Failed to open stream: No such file or directory /home3/genlacnb/public_html/eshop/application/controllers/admin/Web_setting.php 260
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:10:23 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:10:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:10:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:10:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:16:46 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:17:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:17:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:17:19 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:17:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:17:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:17:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:21:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:46:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:47:25 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 08:48:17 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 08:48:17 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 08:48:17 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:27:02 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:29:15 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:30:09 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 09:32:58 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 09:32:58 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 09:32:58 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 10:47:45 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 10:52:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 10:54:38 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 10:54:38 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 10:54:38 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:02:03 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:04:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:06:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:06:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:06:30 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:08:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:08:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:08:31 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:11:00 --> 404 Page Not Found: app/v1/Api/update_fcm%20%7Bfcm_id:%20cQ8ZZWIPRTS_RGSEf_6VOm:APA91bELHr1XkJFtwXK0XNOVtscHiS_kYGPdPoiu4jgpPQmYU8zG74smTcfKn6qdEWxALyXy5Lapdoq_HZ45LPZJEDxkfFXD2HrV_OoVwUnhzJQFlHXFpI_BKk1yG71UmwD09rbzH6VF%7D
ERROR - 2024-01-04 11:11:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:11:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:11:52 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:12:07 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:12:07 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:12:07 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:12:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:12:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:12:26 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 11:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 37
ERROR - 2024-01-04 11:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 49
ERROR - 2024-01-04 11:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /home3/genlacnb/public_html/eshop/application/libraries/Paypal_lib.php 54
ERROR - 2024-01-04 18:14:17 --> Query error: Table 'genlacnb_eshop.popup_offers' doesn't exist - Invalid query: select  * from popup_offers where status=1
ERROR - 2024-01-04 18:16:56 --> Query error: Table 'genlacnb_eshop.popup_offers' doesn't exist - Invalid query: select  * from popup_offers where status=1
ERROR - 2024-01-04 21:29:00 --> Query error: Table 'genlacnb_eshop.popup_offers' doesn't exist - Invalid query: select  * from popup_offers where status=1
