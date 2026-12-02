ALTER TABLE user_rewards
    ADD COLUMN redeemed_in_shop TINYINT(1) NOT NULL DEFAULT 0;
