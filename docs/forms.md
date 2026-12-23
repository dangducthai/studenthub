# StudentHub · Các form chính

Phạm vi Buổi 3 là kiểm tra dữ liệu khi thêm học phần (F07), gồm đúng ba trường nhập liệu: mã học phần, tên học phần và số tín chỉ. Các form khác là thiết kế dự kiến. Mã F dùng chung với [quy tắc kiểm tra](validation-rules.md) và [danh sách route](routes.md).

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

## Chi tiết form F07 – Thêm học phần

| Nhãn hiển thị | Tên trường gửi (POST) | Kiểu nhập | Bắt buộc | Gợi ý |
|---|---|---|---|---|
| Mã học phần | `code` | Văn bản | Có | WEB101 |
| Tên học phần | `title` | Văn bản | Có | Lập trình Web |
| Số tín chỉ | `credits` | Số nguyên | Có | 3 |

Nút chính: **Thêm học phần**. Form gửi kèm trường ẩn `_csrf` để kiểm tra yêu cầu; đây không phải trường nghiệp vụ thứ tư.

Ví dụ nhập đúng: WEB101, Lập trình Web, 3. Nếu hợp lệ, người dùng nhận thông báo kết quả; ở Buổi 3 chưa lưu vào cơ sở dữ liệu. Nếu nhập mã WEB-01, tên trống hoặc số tín chỉ 0 thì hiển thị lỗi tương ứng ngay dưới ô sai và giữ lại dữ liệu hợp lệ đã nhập.

Không đưa học kỳ, giảng viên hoặc sĩ số vào F07; các thông tin đó thuộc form quản lý lớp học phần F08.

## Ví dụ form F06 – Quản lý học kỳ (dự kiến)

Dữ liệu đúng: tên kỳ **Học kỳ 2 - 2026–2027**, bắt đầu đăng ký **01/01/2027 08:00**, kết thúc **15/01/2027 17:00**, trạng thái **mở** (giả sử tên kỳ chưa tồn tại).

Dữ liệu sai: giữ tên kỳ và thời điểm bắt đầu như trên nhưng kết thúc **31/12/2026 17:00**. Form phải báo lỗi tại trường kết thúc vì thời gian kết thúc phải sau thời gian bắt đầu, không lưu dữ liệu sai.
