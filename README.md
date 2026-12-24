# StudentHub

StudentHub giúp sinh viên tìm lớp và đăng ký học phần, giảng viên xem danh sách lớp phụ trách, quản trị viên quản lý học kỳ, học phần, lớp và tài khoản.

**Chạy được hiện nay** — [Form thêm học phần F07](public/course_create.php) kiểm tra mã, tên và số tín chỉ bằng PHP. Form mở trực tiếp, chưa yêu cầu đăng nhập và chưa ghi dữ liệu vào MySQL. Nhóm đã phác thảo [10 màn hình](docs/wireframes.html) cho toàn bộ hệ thống.

[Danh sách công việc](https://github.com/dangducthai/studenthub/issues) · [Bảng tiến độ nội bộ](https://github.com/users/dangducthai/projects/1) · [Hướng dẫn đóng góp](CONTRIBUTING.md) · [Ca kiểm thử](docs/test-cases.md)

## Chạy trên máy cá nhân

Dùng PHP 8.2 trở lên với `mbstring` và `session`. Chọn một trong hai cách dưới đây. Chỉ cần MySQL/MariaDB và `pdo_mysql` khi thử kết nối cơ sở dữ liệu.

### XAMPP

1. Clone kho vào `C:\xampp\htdocs\laptrinhwebdemo_2026\studenthub` hoặc mở bản đã có.
2. Bật Apache trong XAMPP Control Panel.
3. Mở [trang chủ](http://localhost/laptrinhwebdemo_2026/studenthub/public/), chọn **Thêm học phần**. Có thể xem thêm [bản phác thảo giao diện](http://localhost/laptrinhwebdemo_2026/studenthub/docs/wireframes.html).

### Máy chủ PHP tích hợp

Tại thư mục gốc dự án, mở PowerShell và chạy lệnh sau.

```powershell
C:\xampp\php\php.exe -d "session.save_path=$env:TEMP" -S 127.0.0.1:8765 -t .
```

Mở [StudentHub](http://127.0.0.1:8765/public/). Cho phép cookie để duy trì phiên. Nhấn Ctrl+C để dừng máy chủ.

### Thử nhanh F07

Nhập `web101`, `Lập trình Web` và `11` rồi bấm **Kiểm tra thông tin**. Sửa tín chỉ thành `3` và gửi lại. Kết quả phải hiện `WEB101`, tên học phần và 3 tín chỉ. Tải lại trang để kiểm tra kết quả chỉ hiện một lần.

Form tạo token CSRF trong phiên khi nhận GET. Với POST, PHP kiểm tra token, chuẩn hóa ba trường và báo lỗi dưới từng ô. Nếu hợp lệ, PHP chuyển hướng để hiển thị kết quả. Dữ liệu được xử lý bằng `htmlspecialchars()` trước khi đưa vào HTML.

## Phạm vi và trạng thái

| Mã | Người dùng dự kiến | Chức năng | Trạng thái |
|---|---|---|---|
| F01 | Mọi vai trò | Đăng nhập và đăng xuất | Đã thiết kế |
| F02 | Sinh viên | Tìm lớp học phần và xem số chỗ | Đã thiết kế |
| F03 | Sinh viên | Xem chi tiết và đăng ký lớp | Đã thiết kế |
| F04 | Sinh viên | Xem lịch sử và hủy đăng ký | Đã thiết kế |
| F05 | Giảng viên | Xem sinh viên trong lớp phụ trách | Đã thiết kế |
| F06 | Quản trị viên | Quản lý học kỳ và thời hạn đăng ký | Đã thiết kế |
| F07 | Quản trị viên | Quản lý danh mục học phần | Đã có form và kiểm tra dữ liệu khi thêm |
| F08 | Quản trị viên | Quản lý lớp học phần | Đã thiết kế |
| F09 | Quản trị viên | Quản lý tài khoản | Đã thiết kế |

Các mục đã thiết kế có mô tả nghiệp vụ và giao diện minh họa. Hiện chưa có tài khoản demo hoặc bộ định tuyến MVC.

## Đội ngũ phát triển

| Thành viên | Trách nhiệm chính | Phần việc ban đầu |
|---|---|---|
| Đặng Đức Thái | Nhóm trưởng, tích hợp, đăng nhập và phân quyền | Tích hợp hệ thống và README |
| Nguyễn Đức Tài | Giao diện dùng chung và trải nghiệm sinh viên | Wireframe và giao diện form |
| Nguyễn Văn Dương | Cơ sở dữ liệu, học kỳ, lớp và quy tắc nghiệp vụ | Danh sách form và quy tắc kiểm tra |
| Nguyễn Tiến Dũng | Đăng ký, hủy đăng ký và kiểm thử | Đường dẫn và ca kiểm thử |
| Trần Nguyên Vũ | Xử lý phía máy chủ và quản lý học phần | Form PHP, kiểm tra dữ liệu và CSRF |

Người phụ trách từng nhiệm vụ được ghi trong GitHub Issues. Các thành viên kiểm tra chéo qua Pull Request.

## Cơ sở dữ liệu mẫu

Xem [sơ đồ ERD dự kiến và các bước chuyển sang MVC](docs/implementation-plan.md) để đối chiếu với phiên bản hiện tại.

[Schema hiện tại](database/schema.sql) có ba bảng `users`, `courses` và `enrollments`. Bản mẫu gắn đăng ký trực tiếp với học phần và có hai vai trò. Nhóm theo dõi việc tách lớp học phần, thêm học kỳ, lịch học và vai trò giảng viên tại [Issue #6](https://github.com/dangducthai/studenthub/issues/6).

1. Bật Apache và MySQL. Nếu chưa có `config/database.php`, sao chép [cấu hình mẫu](config/database.example.php) thành tệp đó rồi chỉnh theo máy.
2. Trên cơ sở dữ liệu thử nghiệm mới, dùng [phpMyAdmin](http://localhost/phpmyadmin) nhập [schema.sql](database/schema.sql) rồi [seed.sql](database/seed.sql). Sao lưu trước khi nhập lại vì dữ liệu mẫu có thể cập nhật học phần trùng mã.
3. Mở [trang kiểm tra kết nối cục bộ](http://localhost/laptrinhwebdemo_2026/studenthub/public/db_test.php). Trang này chỉ dùng trong môi trường phát triển.

## Cấu trúc và tài liệu

| Thư mục | Nội dung |
|---|---|
| `public/` | Trang chủ, giới thiệu nhóm, form học phần và công cụ kiểm tra MySQL |
| `assets/` | CSS cho các trang và form |
| `includes/` | [Hàm chuẩn hóa và kiểm tra dữ liệu](includes/course_validation.php) |
| `config/` | Cấu hình mẫu và cấu hình riêng của từng máy |
| `database/` | Cấu trúc bảng và dữ liệu mẫu |
| `docs/` | [Các form](docs/forms.md), [quy tắc nghiệp vụ](docs/validation-rules.md), [đường dẫn](docs/routes.md), [wireframe](docs/wireframes.html) và [kiểm thử](docs/test-cases.md) |
| `storage/uploads/` | Tệp tải lên trên máy, được Git bỏ qua |

## Tham gia phát triển

Chọn một [Issue](https://github.com/dangducthai/studenthub/issues), tạo nhánh theo nhiệm vụ từ `main` và gửi Pull Request kèm kết quả kiểm thử. Xem [quy ước Git và quy trình review](CONTRIBUTING.md).
