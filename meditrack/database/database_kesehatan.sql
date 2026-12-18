USE meditrack;
CREATE TABLE kesehatan (
  id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, metrik VARCHAR(8) NOT NULL,
  nilai DECIMAL(6,1) NOT NULL, nilai2 DECIMAL(6,1) NULL, dibuat DATETIME NOT NULL,
  INDEX (user_id, metrik, dibuat), FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
