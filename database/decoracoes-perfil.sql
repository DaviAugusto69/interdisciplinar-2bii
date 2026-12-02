-- Importe após loja-recompensas.sql.
ALTER TABLE rewards
    MODIFY COLUMN kind ENUM('badge', 'avatar', 'frame') NOT NULL DEFAULT 'badge';

INSERT INTO rewards (name, description, required_points, kind, icon) VALUES
    ('Explorador Digital', 'Uma bússola para celebrar suas primeiras descobertas no celular.', 10, 'badge', 'compass'),
    ('Prática em Dia', 'Um marcador para quem continua aprendendo um pouco de cada vez.', 20, 'badge', 'bookmark-star'),
    ('Craque Digital', 'Um troféu para celebrar sua prática nas aulas digitais.', 40, 'badge', 'trophy'),
    ('Aurora', 'Um aro azul e violeta ao redor da sua foto ou avatar.', 15, 'frame', 'stars'),
    ('Esmeralda', 'Um aro verde e turquesa ao redor da sua foto ou avatar.', 25, 'frame', 'shield-check'),
    ('Luz Dourada', 'Um aro dourado ao redor da sua foto ou avatar.', 35, 'frame', 'lightbulb')
ON DUPLICATE KEY UPDATE id = rewards.id;
