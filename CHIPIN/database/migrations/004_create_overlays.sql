CREATE TABLE overlays (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED  NOT NULL UNIQUE,
    donation_link  VARCHAR(255)  DEFAULT NULL,
    goal_amount    DECIMAL(15,2) DEFAULT 0.00,
    current_amount DECIMAL(15,2) DEFAULT 0.00,
    is_live        TINYINT(1)    DEFAULT 0,
    alert_message  VARCHAR(255)  DEFAULT NULL,
    created_at     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_overlays_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;