-- Add new columns to site_settings for enhanced admin panel
-- Run this in 1Panel MySQL to upgrade your database

-- Company Information
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `company_short_name` VARCHAR(100) DEFAULT '' AFTER `company_name`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `city` VARCHAR(100) DEFAULT '' AFTER `address`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `website` VARCHAR(255) DEFAULT '' AFTER `email`;

-- Logo Support
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `logo_url` VARCHAR(255) DEFAULT '' AFTER `website`;

-- Social Media
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `facebook_url` VARCHAR(255) DEFAULT '' AFTER `logo_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `instagram_url` VARCHAR(255) DEFAULT '' AFTER `facebook_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `twitter_url` VARCHAR(255) DEFAULT '' AFTER `instagram_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `linkedin_url` VARCHAR(255) DEFAULT '' AFTER `twitter_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `youtube_url` VARCHAR(255) DEFAULT '' AFTER `linkedin_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `zalo_url` VARCHAR(255) DEFAULT '' AFTER `youtube_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `messenger_url` VARCHAR(255) DEFAULT '' AFTER `zalo_url`;

-- Branding
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `primary_color` VARCHAR(7) DEFAULT '#667eea' AFTER `messenger_url`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `secondary_color` VARCHAR(7) DEFAULT '#764ba2' AFTER `primary_color`;

-- SEO & Meta
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `meta_description` TEXT DEFAULT '' AFTER `secondary_color`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `meta_keywords` VARCHAR(255) DEFAULT '' AFTER `meta_description`;

-- Contact & Business
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `contact_hours` VARCHAR(100) DEFAULT '8:00 - 20:00' AFTER `meta_keywords`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `working_days` VARCHAR(100) DEFAULT 'Thứ 2 - Chủ nhật' AFTER `contact_hours`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `tax_id` VARCHAR(50) DEFAULT '' AFTER `working_days`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `business_registration` VARCHAR(100) DEFAULT '' AFTER `tax_id`;

-- Content Pages
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `homepage_banner` LONGTEXT DEFAULT '' AFTER `business_registration`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `about_text` LONGTEXT DEFAULT '' AFTER `homepage_banner`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `footer_text` LONGTEXT DEFAULT '' AFTER `about_text`;
ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `footer_copyright` VARCHAR(255) DEFAULT 'Công ty TNHH Duy Thành Phát' AFTER `footer_text`;
