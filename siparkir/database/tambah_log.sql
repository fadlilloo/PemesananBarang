USE db_parkir;
CREATE TABLE IF NOT EXISTS log_aktivitas(id_log INT AUTO_INCREMENT PRIMARY KEY,id_user INT,aktivitas VARCHAR(200),waktu DATETIME);
