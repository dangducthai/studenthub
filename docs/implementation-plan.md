# Lộ trình dữ liệu và MVC

## Mô hình dự kiến cho Issue #6

[Schema đang chạy](../database/schema.sql) có ba bảng. Sơ đồ dưới đây là phương án để nhóm đối chiếu với [Issue #6](https://github.com/dangducthai/studenthub/issues/6) trước khi thay đổi SQL. Mỗi học phần có thể mở nhiều lớp. Mỗi lớp thuộc một học kỳ và có giảng viên, sĩ số, lịch học riêng.

```mermaid
erDiagram
    users ||--o{ sections : teaches
    semesters ||--o{ sections : contains
    courses ||--o{ sections : offers
    sections ||--o{ class_meetings : schedules
    users ||--o{ enrollments : registers
    sections ||--o{ enrollments : receives
    users {
        int id PK
        string name
        string email UK
        string password_hash
        string role
        string status
    }
    semesters {
        int id PK
        string name UK
        datetime opens_at
        datetime closes_at
        string status
    }
    courses {
        int id PK
        string code UK
        string title
        int credits
    }
    sections {
        int id PK
        int semester_id FK
        int course_id FK
        int teacher_id FK
        string code
        int capacity
        string status
    }
    class_meetings {
        int id PK
        int section_id FK
        datetime starts_at
        datetime ends_at
        string room
    }
    enrollments {
        int id PK
        int user_id FK
        int section_id FK
        datetime enrolled_at
        datetime cancelled_at
    }
```

### Quy tắc để đối chiếu trước khi viết SQL

- **F01, F05, F09** — Thêm vai trò `teacher` và trạng thái tài khoản. Chỉ giao lớp cho giảng viên đang hoạt động. Chỉ sinh viên mới có thể đăng ký.
- **F06, F08** — Mã lớp duy nhất trong từng học kỳ. Thời điểm mở đăng ký phải trước khi đóng. Mỗi lần học có giờ bắt đầu trước giờ kết thúc. Thống nhất giờ Việt Nam khi nhập và hiển thị.
- **F07** — Giữ mã học phần duy nhất và giới hạn 1–10 tín chỉ. Chuyển sĩ số sang lớp. Điều chỉnh truy vấn trong `public/db_test.php` và dữ liệu mẫu cùng lúc.
- **F02–F04** — Lượt đăng ký còn hiệu lực có `cancelled_at IS NULL`. Mỗi cặp sinh viên và lớp chỉ có tối đa một lượt còn hiệu lực. Khi hủy, ghi thời điểm hủy để giữ lịch sử. Đăng ký lại tạo lượt mới. Khóa bản ghi lớp trong giao dịch trước khi kiểm tra trùng, hạn đăng ký và chỗ trống. Xem [quy tắc và ví dụ](validation-rules.md).
- Giữ các khóa ngoại cùng kiểu với khóa được tham chiếu. Chặn xóa bản ghi có lịch sử cần giữ. Dùng `utf8mb4` cho dữ liệu tiếng Việt.

### Kiểm tra chuyển đổi

1. Sao lưu dữ liệu hiện có. Thử trên bản sao và một CSDL trống. Lệnh `CREATE TABLE IF NOT EXISTS` không cập nhật bảng đã tồn tại.
2. Giữ ID người dùng và học phần. Lập bảng đối chiếu từng đăng ký cũ với lớp và học kỳ thật. Nếu thiếu thông tin, giữ nguyên bản ghi gốc và yêu cầu đối chiếu trước khi chuyển.
3. So sánh tổng số bản ghi trước và sau. Thử ràng buộc khóa ngoại, mã lớp trùng trong một kỳ, hủy rồi đăng ký lại và hai người đăng ký chỗ cuối cùng.
4. Cập nhật sơ đồ, SQL, dữ liệu mẫu, trang kiểm tra và hướng dẫn cài đặt trong cùng Pull Request. Ghi rõ cách khôi phục nếu chuyển đổi thất bại.

## Chuyển sang MVC khi nhóm bắt đầu tích hợp

Giữ các đường dẫn PHP hiện có cho tới khi nhóm chọn triển khai MVC. Thử chuyển F07 trước vì đã có [19 nhóm kiểm thử](test-cases.md).

| Bước | Phần việc | Điều kiện chuyển tiếp |
|---|---|---|
| 1 | Dùng `public/index.php` làm điểm vào và khai báo các đường dẫn trong `routes/` | Các liên kết cũ vẫn mở được, tài nguyên CSS tải đúng |
| 2 | Tách xử lý GET, POST vào `app/Controllers/` và HTML vào `app/Views/` | Giữ token CSRF, lỗi từng ô, mã HTTP và kết quả một lần |
| 3 | Đưa truy vấn PDO vào `app/Models/` và cấu hình kết nối dùng chung | Có kiểm thử trên dữ liệu mẫu, kiểm tra quyền trước khi ghi |
| 4 | Chuyển từng chức năng tiếp theo, cập nhật [danh sách đường dẫn](routes.md) | Mỗi Pull Request có cách chạy thử và có thể hoàn tác riêng |
