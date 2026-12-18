USE meditrack;
-- Menghapus tabel riwayat percakapan penuh dari versi sebelumnya (isinya ikut terhapus)
DROP TABLE IF EXISTS chat_ai;
CREATE TABLE memori_ai (
  id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, kategori VARCHAR(12) NOT NULL,
  isi VARCHAR(200) NOT NULL, dibuat DATETIME NOT NULL, INDEX (user_id, id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4;
CREATE TABLE target (
  user_id INT PRIMARY KEY, kalori INT NOT NULL, air DECIMAL(3,1) NOT NULL, langkah INT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
