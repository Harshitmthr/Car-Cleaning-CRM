ALTER TABLE `users`
ADD COLUMN `supervisor_id` int(11) DEFAULT NULL AFTER `role_id`,
ADD COLUMN `area_id` int(11) DEFAULT NULL AFTER `supervisor_id`;
