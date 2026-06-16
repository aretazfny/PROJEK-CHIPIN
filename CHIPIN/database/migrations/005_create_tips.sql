CREATE TABLE tips (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    creator_user_id INT UNSIGNED  NOT NULL,
    overlay_id      INT UNSIGNED  DEFAULT NULL,
    amount          DECIMAL(15,2) NOT NULL,
    currency        VARCHAR(10)   DEFAULT 'IDR',
    sender_name     VARCHAR(100)  DEFAULT 'Anonymous',
    message         TEXT          DEFAULT NULL,
    payment_method  VARCHAR(50)   DEFAULT NULL,
    is_anonymous    TINYINT(1)    DEFAULT 0,
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_tips_creator
        FOREIGN KEY (creator_user_id) REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_tips_overlay
        FOREIGN KEY (overlay_id) REFERENCES overlays(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;