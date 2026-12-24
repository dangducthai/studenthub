# StudentHub · Danh sách route

## Các đường dẫn hiện có

Đường dẫn dưới đây tính từ thư mục public/ trên máy chủ PHP.

| Phương thức | Đường dẫn | Kết quả |
|---|---|---|
| GET | index.php | Trang chủ, liên kết form và wireframe |
| GET | about.php | Giới thiệu nhóm |
| GET | db_test.php | Kiểm tra kết nối MySQL trên máy phát triển |
| GET | course_create.php | Form F07 công khai để thực hành, tạo token phiên |
| POST | course_create.php | Kiểm tra token và ba trường. Sai token trả 403, sai trường trả 422. Đúng trả 303 chuyển sang trang kết quả |
| GET | course_create.php?result=1 | Đọc kết quả một lần từ phiên. Tải lại trở về form trống |

## Dự kiến khi có MVC và cơ sở dữ liệu

Các đường dẫn bên dưới chưa hoạt động. Đường dẫn tính từ gốc ứng dụng. Mỗi {id} là số nguyên dương. Các lựa chọn trong ngoặc tròn là những đường dẫn riêng.

| Form | Quyền | GET | POST |
|---|---|---|---|
| F01 | Khách / đã đăng nhập | /login | /login, /logout |
| F02 | Sinh viên | /classes, /api/classes (JSON), /api/classes/{id}/seats (JSON) | — |
| F03 | Sinh viên | /classes/{id} | /classes/{id}/enroll |
| F04 | Sinh viên | /me/enrollments | /me/enrollments/{id}/cancel |
| F05 | Giảng viên | /teacher/classes, /teacher/classes/{id}/students | — |
| F06 | Admin | /admin/semesters, /admin/semesters/create, /admin/semesters/{id}/edit | /admin/semesters, /admin/semesters/{id}/(update, delete, toggle) |
| F07 | Admin | /admin/courses, /admin/courses/create, /admin/courses/{id}/edit | /admin/courses, /admin/courses/{id}/(update, delete) |
| F08 | Admin | /admin/classes, /admin/classes/create, /admin/classes/{id}/edit | /admin/classes, /admin/classes/{id}/(update, delete, toggle) |
| F09 | Admin | /admin/users, /admin/users/create, /admin/users/{id}/edit | /admin/users, /admin/users/{id}/(update, toggle) |

Ví dụ tìm kiếm dự kiến: GET /api/classes?q=WEB&semester_id=1&page=1. Kết quả gồm mã lớp, tên học phần, giảng viên, trạng thái, số chỗ còn lại và thông tin phân trang. Fetch API cần xử lý cả danh sách rỗng và lỗi HTTP.
