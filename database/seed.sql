USE studenthub;

INSERT INTO courses (code, title, credits, capacity) VALUES
('WEB101', 'Lập trình web', 3, 40),
('DBS201', 'Cơ sở dữ liệu', 3, 45),
('AI301', 'Nhập môn trí tuệ nhân tạo', 3, 35)
ON DUPLICATE KEY UPDATE title = VALUES(title), credits = VALUES(credits), capacity = VALUES(capacity);

-- Tài khoản demo nên được tạo bằng PHP password_hash(), không tự gõ mật khẩu thô vào SQL.
