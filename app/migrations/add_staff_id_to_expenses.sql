ALTER TABLE `expenses` ADD COLUMN `staff_id` int(11) DEFAULT NULL AFTER `description`;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expense_staff` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
