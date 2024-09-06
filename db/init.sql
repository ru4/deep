CREATE DATABASE IF NOT EXISTS deep_test_db;
CREATE USER 'deep_test_user'@'%' IDENTIFIED BY 'test_NUAdQZmqhLTdum5d3yRt';
GRANT ALL PRIVILEGES ON deep_test_db.* TO 'deep_test_user'@'%';
FLUSH PRIVILEGES;