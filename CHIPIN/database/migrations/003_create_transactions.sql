CREATE TABLE transactions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    wallet_id   INT UNSIGNED  NOT NULL,
    type        ENUM('donation','payout','withdrawal') NOT NULL,
    amount      DECIMAL(15,2) NOT NULL,
    status      ENUM('pending','completed','failed') DEFAULT 'completed',
    description VARCHAR(255)  DEFAULT NULL,
    reference   VARCHAR(100)  DEFAULT NULL,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_transactions_wallet
        FOREIGN KEY (wallet_id) REFERENCES wallets(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;