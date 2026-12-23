# StudentHub · Các form chính

Buổi 3 triển khai phần kiểm tra dữ liệu khi thêm học phần (F07). Các form khác là thiết kế dự kiến. Mã F dùng chung với [quy tắc kiểm tra](validation-rules.md) và [danh sách route](routes.md).

| Mã | Người dùng | Màn hình | Dữ liệu gửi | Kết quả |
|---|---|---|---|---|
| F01 | Khách | Đăng nhập | Email, mật khẩu | Vào trang đúng vai trò hoặc báo lỗi chung |
| F02 | Sinh viên | Tra cứu lớp | Từ khóa, học kỳ, giảng viên, trạng thái, trang | Danh sách lớp và số chỗ, có trạng thái không tìm thấy |
| F03 | Sinh viên | Chi tiết lớp | Mã định danh lớp | Xác nhận đăng ký hoặc lý do từ chối |
| F04 | Sinh viên | Lịch sử và hủy | Bộ lọc học kỳ, trạng thái hoặc mã đăng ký cần hủy | Giữ lịch sử và cập nhật chỗ trống |
| F05 | Giảng viên | Lớp phụ trách | Học kỳ, lớp, trang | Danh sách sinh viên thuộc lớp được phân công |
| F06 | Admin | Quản lý học kỳ | Tên, thời điểm bắt đầu và kết thúc đăng ký, trạng thái | Tạo, sửa, mở, khóa hoặc xóa kỳ |
| F07 | Admin (dự kiến) | Danh mục, thêm/sửa học phần | Mã, tên, số tín chỉ | Buổi 3 chỉ xem kết quả hợp lệ hoặc sửa lỗi. Sau này thêm, sửa, xóa trong danh mục |
| F08 | Admin | Quản lý lớp học phần | Mã lớp, học kỳ, học phần, giảng viên, sĩ số, trạng thái | Tạo, sửa, khóa hoặc xóa lớp |
| F09 | Admin | Quản lý tài khoản | Họ tên, email, mật khẩu, vai trò, trạng thái | Tạo, sửa, khóa tài khoản |

## Bố cục và tương tác

Mở [bản phác thảo 10 màn hình](wireframes.html) qua máy chủ PHP hoặc mở tệp HTML trực tiếp để xem bố cục. Trên GitHub, tệp HTML hiển thị dưới dạng mã nguồn.

- Mỗi form có nhãn, hướng dẫn, nút chính và thông báo kết quả. Lỗi nằm sát trường sai. Khi thu hẹp màn hình, các nhóm trường xuống dòng.
- Học phần là môn trong danh mục, ví dụ WEB101. Lớp học phần là một lần mở môn ở một học kỳ, ví dụ WEB101.01. Sĩ số và giảng viên gắn với lớp.
- Tìm và xem dùng GET. Đăng ký, hủy, tạo, sửa, xóa và khóa dùng POST. Hỏi lại trước khi hủy hoặc xóa.
- Đăng ký lấy danh tính từ phiên đăng nhập. Không cho sinh viên tự chọn tài khoản khác để đăng ký.
