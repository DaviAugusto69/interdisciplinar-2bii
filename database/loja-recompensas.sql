-- Aplique uma vez após upgrade-eda.sql.
SET @eda_reward_id_sql = IF(
    EXISTS (SELECT 1 FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'rewards'
              AND COLUMN_NAME = 'id' AND EXTRA LIKE '%auto_increment%'),
    'DO 0',
    'ALTER TABLE rewards MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT'
);
PREPARE eda_reward_id_stmt FROM @eda_reward_id_sql;
EXECUTE eda_reward_id_stmt;
DEALLOCATE PREPARE eda_reward_id_stmt;

ALTER TABLE rewards
    ADD COLUMN kind ENUM('badge', 'avatar') NOT NULL DEFAULT 'badge',
    ADD COLUMN icon VARCHAR(32) NOT NULL DEFAULT 'award';

-- Recompensas concedidas antes da loja continuam na coleção com custo zero.
ALTER TABLE user_rewards
    ADD COLUMN points_spent INT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN is_equipped TINYINT(1) NOT NULL DEFAULT 0;

INSERT INTO rewards (name, description, required_points, kind, icon) VALUES
    ('Primeiros Passos', 'Uma insígnia para marcar o início da sua jornada.', 10, 'badge', 'award'),
    ('Guardião Digital', 'Decore seu perfil com um escudo de segurança digital.', 25, 'badge', 'shield-check'),
    ('Robô Curioso', 'Um robô para acompanhar suas descobertas.', 15, 'avatar', 'robot'),
    ('Explorador Espacial', 'Um foguete para seu perfil.', 30, 'avatar', 'rocket-takeoff')
ON DUPLICATE KEY UPDATE id = rewards.id;
