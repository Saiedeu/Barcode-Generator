-- Add remember token fields to admin_users table
ALTER TABLE `admin_users` 
ADD COLUMN `remember_token` VARCHAR(100) NULL DEFAULT NULL AFTER `last_login`,
ADD COLUMN `token_expires` DATETIME NULL DEFAULT NULL AFTER `remember_token`,
ADD COLUMN `last_attempt` DATETIME NULL DEFAULT NULL AFTER `token_expires`,
ADD COLUMN `last_ip` VARCHAR(45) NULL DEFAULT NULL AFTER `last_attempt`,
ADD INDEX `idx_remember_token` (`remember_token`);

-- Update existing records if needed
UPDATE `admin_users` SET 
    `last_attempt` = CURRENT_TIMESTAMP,
    `last_ip` = 'unknown'
WHERE `last_attempt` IS NULL;
