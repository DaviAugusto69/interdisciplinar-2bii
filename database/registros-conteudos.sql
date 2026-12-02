CREATE TABLE IF NOT EXISTS lesson_archive_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    lesson_title VARCHAR(150) NOT NULL,
    admin_id INT NOT NULL,
    action ENUM('deleted', 'restored') NOT NULL,
    recorded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
