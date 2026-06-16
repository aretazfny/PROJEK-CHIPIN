CREATE TABLE wallets (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL UNIQUE,
    total_balance       DECIMAL(15,2) DEFAULT 0.00,
    available_balance   DECIMAL(15,2) DEFAULT 0.00,
    pending_balance     DECIMAL(15,2) DEFAULT 0.00,
    linked_bank_name    VARCHAR(100)  DEFAULT NULL,
    linked_bank_account VARCHAR(50)   DEFAULT NULL,
    created_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_wallets_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;