ALTER TABLE `leads`
ADD COLUMN `email` varchar(100) DEFAULT NULL AFTER `mobile`,
ADD COLUMN `address` text DEFAULT NULL AFTER `email`,
ADD COLUMN `vehicle_brand` varchar(50) DEFAULT NULL AFTER `area_id`,
ADD COLUMN `vehicle_model` varchar(50) DEFAULT NULL AFTER `vehicle_brand`,
ADD COLUMN `vehicle_year` varchar(4) DEFAULT NULL AFTER `vehicle_model`,
ADD COLUMN `vehicle_color` varchar(20) DEFAULT NULL AFTER `vehicle_year`,
ADD COLUMN `vehicle_reg_number` varchar(20) DEFAULT NULL AFTER `vehicle_color`;
