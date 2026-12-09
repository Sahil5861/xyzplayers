create table credit_debit_retailor_amount like credit_debit_reseller_amounts;

create table retailor_plans like reseller_plans;
create table retailor_ads like reseller_ads;

ALTER TABLE `users` ADD `freeze_status` BOOLEAN NOT NULL DEFAULT FALSE AFTER `status`;


-- new queie 17 apr 2026
ALTER TABLE `channels` ADD `sport_flag` BOOLEAN NOT NULL DEFAULT FALSE AFTER `status`;




-- new queries for package plans  



CREATE TABLE enquiries (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);



CREATE TABLE packages_plan (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255) NOT NULL,

    price DECIMAL(10,2) NOT NULL,

    type ENUM('basic','standard','premium') NOT NULL,

    short_desc VARCHAR(255) NULL,

    payment_type ENUM('one_day','monthly','quarterly','half_yearly','yearly') NOT NULL,

    status TINYINT(1) DEFAULT 1,

    deleted_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE package_features (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(255) NOT NULL,

    status TINYINT(1) DEFAULT 1,

    deleted_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE package_features_relation (
    id INT AUTO_INCREMENT PRIMARY KEY,

    package_id INT NOT NULL,

    feature_id INT NOT NULL,

    short_desc TEXT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- 🔗 Foreign Keys (optional but recommended)
    FOREIGN KEY (package_id) REFERENCES packages_plan(id) ON DELETE CASCADE,
    FOREIGN KEY (feature_id) REFERENCES package_features(id) ON DELETE CASCADE
);

CREATE TABLE plan_prices (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    plan_id BIGINT NOT NULL,

    payment_type ENUM('one_day','monthly','quarterly','half_yearly','yearly') NOT NULL,

    price DECIMAL(10,2) NOT NULL,

    paypal_plan_id VARCHAR(255) NULL,

    days INT DEFAULT 30,

    status TINYINT(1) DEFAULT 1,

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE pending_subscriptions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT NOT NULL,
    plan_id BIGINT NOT NULL,
    plan_price_id BIGINT NOT NULL,

    paypal_plan_id VARCHAR(255) NULL,

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE subscriptions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT,

    -- 🔗 Plan Mapping
    plan_id BIGINT,
    plan_price_id BIGINT,

    -- 🔗 PayPal
    paypal_subscription_id VARCHAR(255),
    paypal_plan_id VARCHAR(255),

    -- 📊 Status
    status ENUM('active','cancelled','expired','suspended') DEFAULT 'active',

    -- 💰 Billing Info
    start_date DATETIME,
    next_billing_date DATETIME,
    last_payment_date DATETIME,

    -- 🔁 Renewal tracking
    billing_cycle VARCHAR(50), -- monthly / yearly
    amount DECIMAL(10,2),
    currency VARCHAR(10),

    -- 🔄 Control flags
    is_auto_renew TINYINT DEFAULT 1,

    created_at TIMESTAMP,
    updated_at TIMESTAMP
);  




CREATE TABLE payments (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT,
    subscription_id BIGINT,
    paypal_transaction_id VARCHAR(255),
    amount DECIMAL(10,2),
    currency VARCHAR(10),
    status VARCHAR(50),
    payment_date DATETIME,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);



--  new queris :


ALTER TABLE `subscriptions` ADD `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_at`;

ALTER TABLE `users` ADD `business_countries` TEXT NULL DEFAULT NULL AFTER `country`;

-- 10 june
ALTER TABLE `package_feature_relation` ADD `payment_type` VARCHAR(128) NULL DEFAULT NULL AFTER `feature_id`;
ALTER TABLE `subscriptions` CHANGE `status` `status` ENUM('active','cancelled','expired','suspended', 'upgraded') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;




-- 22 june
update shows_episodes set streaming_type = 'm3u8' where season_id = 364;
update shows_episodes set streaming_type = 'm3u8' where season_id = 363;