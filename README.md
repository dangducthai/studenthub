# StudentHub

Hệ thống quản lý khóa học và đăng ký học phần cho sinh viên, giảng viên và quản trị viên. Dự án hướng tới PHP 8.x, MySQL, PDO và MVC tự xây dựng.

## Bài tập nhóm Buổi 3 · Form an toàn

**Đã tích hợp:** [Form thêm học phần](public/course_create.php) và [hàm kiểm tra PHP](includes/course_validation.php). Từ trang chủ chọn **Thêm học phần**. Bản demo công khai kiểm tra dữ liệu, chưa lưu vào MySQL và chưa yêu cầu đăng nhập.

| Tài liệu | Nội dung |
|---|---|
| [Các form chính](docs/forms.md) | 9 nhóm thao tác theo vai trò, dữ liệu gửi và kết quả |
| [Wireframe](docs/wireframes.html) | 10 màn hình phác thảo. Mở tệp HTML trên máy để xem bố cục |
| [Kiểm tra dữ liệu](docs/validation-rules.md) | Quy tắc từng trường và nghiệp vụ đăng ký |
| [Danh sách route](docs/routes.md) | Tách đường dẫn PHP hiện có và route MVC dự kiến |
| [Kiểm thử](docs/test-cases.md) | Dữ liệu thử và kết quả mong đợi |

### Chạy nhanh với XAMPP

1. Dùng PHP 8.2 trở lên, bật các phần mở rộng mbstring và session. Đặt dự án trong `C:\xampp\htdocs\laptrinhwebdemo_2026\studenthub`.
2. Mở XAMPP Control Panel, bật Apache. Form Buổi 3 không cần bật MySQL.
3. Mở [trang chủ](http://localhost/laptrinhwebdemo_2026/studenthub/public/), [form](http://localhost/laptrinhwebdemo_2026/studenthub/public/course_create.php) hoặc [wireframe](http://localhost/laptrinhwebdemo_2026/studenthub/docs/wireframes.html).
4. Nhập `web101`, `Lập trình Web`, `11` rồi bấm **Kiểm tra thông tin**. Sửa tín chỉ thành `3` rồi gửi lại. Kết quả hiển thị mã `WEB101`, tên và 3 tín chỉ.

### Chạy bằng PHP khi không bật Apache

Mở PowerShell ở thư mục gốc của dự án, chạy lệnh sau rồi mở [StudentHub trên cổng 8765](http://127.0.0.1:8765/public/). Nhấn Ctrl+C để dừng. Tùy chọn `-d` chỉ đặt nơi lưu phiên cho tiến trình này nếu thư mục phiên mặc định không ghi được. Trình duyệt cần cho phép cookie.

```powershell
C:\xampp\php\php.exe -d "session.save_path=$env:USERPROFILE\AppData\Local\Temp" -S 127.0.0.1:8765 -t .
```

### Luồng xử lý

GET tạo token CSRF trong phiên. POST kiểm tra token, chuẩn hóa và kiểm tra ba trường. Nếu sai, PHP giữ dữ liệu và đặt lỗi dưới từng ô. Nếu đúng, trang chuyển hướng để hiển thị kết quả một lần. Dữ liệu người dùng được mã hóa khi đưa vào HTML bằng `htmlspecialchars()`.

Các màn hình đăng nhập, CRUD, đăng ký, hủy và xem danh sách lớp là thiết kế dự kiến. Bản Buổi 3 chưa triển khai MVC hoặc tài khoản demo.

## Thành viên và phân công Buổi 3

| # | Họ tên | Vai trò | Nhánh |
|---|--------|---------|-------|
| 1 | Đặng Đức Thái | Nhóm trưởng, tích hợp và README | `feature/b03-thai` |
| 2 | Nguyễn Đức Tài | Wireframe và giao diện form | `feature/b03-tai` |
| 3 | Nguyễn Văn Dương | Danh sách form, validation và quy tắc nghiệp vụ | `feature/b03-duong` |
| 4 | Nguyễn Tiến Dũng | Route và kiểm thử | `feature/b03-dung` |
| 5 | Trần Nguyên Vũ | Form PHP, kiểm tra dữ liệu và CSRF | `feature/b03-vu` |

## Môi trường cho phần cơ sở dữ liệu
- PHP 8.2 trở lên; MySQL/MariaDB; Git.
- Web root: `C:\xampp\htdocs` (hoặc `C:\wamp64\www` nếu dùng WampServer).

## Cài đặt cơ sở dữ liệu mẫu (tùy chọn, dành cho máy mới)

Bật Apache và MySQL. Nếu đã có dữ liệu, kiểm tra trước khi nhập lại vì seed có thể cập nhật các học phần trùng mã.
1. Clone repository vào `C:\xampp\htdocs\laptrinhwebdemo_2026\studenthub`.
2. Sao chép `config/database.example.php` thành `config/database.php` và sửa cấu hình local.
3. Mở phpMyAdmin (http://localhost/phpmyadmin), Import `database/schema.sql`, sau đó `database/seed.sql`.
4. Truy cập `http://localhost/laptrinhwebdemo_2026/studenthub/public/`.
5. Kiểm tra CSDL tại `http://localhost/laptrinhwebdemo_2026/studenthub/public/db_test.php`.

## Quy ước Git
- Không làm trực tiếp trên `main`; tạo nhánh `feature/<ten-chuc-nang>`.
- Mỗi commit chỉ chứa một thay đổi có ý nghĩa.
- Tạo Pull Request để thành viên khác kiểm tra trước khi merge.
