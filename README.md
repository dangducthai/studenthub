# StudentHub

Ứng dụng quản lý khóa học và đăng ký học phần, xây dựng bằng PHP 8.x, MySQL, PDO và MVC.

## Thành viên và phân công

| # | Họ tên | Vai trò | Nhánh |
|---|--------|---------|-------|
| 1 | Đặng Đức Thái | Nhóm trưởng – Kiến trúc MVC & tích hợp | `feature/mvc-core` |
| 2 | Nguyễn Đức Tài | Cơ sở dữ liệu (ERD, SQL, Model/PDO) | `feature/database` |
| 3 | Nguyễn Văn Dương | CRUD thực thể chính & giao diện | `feature/course-crud` |
| 4 | Nguyễn Tiến Dũng | Đăng nhập, phân quyền, bảo mật (CSRF) | `feature/auth` |
| 5 | Trần Nguyên Vũ | Fetch API/JSON & kiểm thử | `feature/live-search` |

## Yêu cầu môi trường
- PHP 8.2 trở lên; MySQL/MariaDB; Git.
- Web root: `C:\xampp\htdocs` (hoặc `C:\wamp64\www` nếu dùng WampServer).

## Cài đặt
1. Clone repository vào `C:\xampp\htdocs\laptrinhwebdemo_2026\studenthub`.
2. Sao chép `config/database.example.php` thành `config/database.php` và sửa cấu hình local.
3. Mở phpMyAdmin (http://localhost/phpmyadmin), Import `database/schema.sql`, sau đó `database/seed.sql`.
4. Truy cập `http://localhost/laptrinhwebdemo_2026/studenthub/public/`.
5. Kiểm tra CSDL tại `http://localhost/laptrinhwebdemo_2026/studenthub/public/db_test.php`.

## Quy ước Git
- Không làm trực tiếp trên `main`; tạo nhánh `feature/<ten-chuc-nang>`.
- Mỗi commit chỉ chứa một thay đổi có ý nghĩa.
- Tạo Pull Request để thành viên khác kiểm tra trước khi merge.
