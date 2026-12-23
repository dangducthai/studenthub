# StudentHub · Kiểm tra dữ liệu và quy tắc nghiệp vụ

## F07 · Đã triển khai trong form thêm học phần

Các giới hạn dưới đây là lựa chọn thiết kế của nhóm cho bản thực hành. Ba trường đều bắt buộc. PHP chỉ nhận chuỗi UTF-8 hợp lệ, bỏ khoảng trắng hai đầu và gộp chuỗi khoảng trắng liên tiếp thành một dấu cách.

| Trường | Quy tắc sau chuẩn hóa | Ví dụ |
|---|---|---|
| code | Chuyển chữ thường ASCII sang chữ hoa. 3–20 ký tự, mở đầu A–Z, phần sau chỉ A–Z hoặc 0–9 | web101 thành WEB101. Từ chối 1WEB, WEB-01 |
| title | 3–200 ký tự Unicode, có ít nhất một chữ cái. Không nhận dấu < hoặc > và ký tự điều khiển. Cho phép dấu tiếng Việt, nháy, &, + | Lập trình C++ hợp lệ |
| credits | Chuỗi số nguyên 1–10 theo hệ thập phân, không thêm 0 ở đầu | Nhận 1 và 10. Từ chối 0, 03, 3.5, 1e1, 11 |
| _csrf | Trường ẩn phải là chuỗi khớp token ngẫu nhiên trong phiên | Thiếu hoặc sai trả 403, không dùng dữ liệu gửi lên |

- Nếu sai, báo lỗi ngay dưới từng ô và giữ dữ liệu dạng chuỗi đã chuẩn hóa. Dùng htmlspecialchars khi đưa dữ liệu vào thuộc tính HTML và phần văn bản.
- Nếu đúng, chuyển hướng và hiển thị kết quả một lần. Chưa ghi CSDL, chưa kiểm tra trùng mã hay phân quyền. Sĩ số mặc định trong schema mẫu chưa dùng ở form này.
- Khi có CSDL, kiểm tra mã học phần duy nhất, trừ chính bản ghi đang sửa. Chặn xóa học phần đã có lớp liên kết.

## Các form dự kiến

Quy ước chung: kiểm tra quyền ở máy chủ, đối chiếu CSRF trên POST, không dùng GET để thay đổi dữ liệu. ID phải là số nguyên dương trỏ đến bản ghi tồn tại và thuộc phạm vi quyền. Với thao tác sửa, xóa, khóa, kiểm tra lại ID và trạng thái hiện tại trước khi cập nhật.

| Form | Trường | Quy tắc dự kiến |
|---|---|---|
| F01 | email, password | Email bắt buộc, tối đa 190 ký tự, đúng định dạng. Mật khẩu bắt buộc, giữ nguyên khoảng trắng, không điền lại. Kiểm tra bằng password_verify, từ chối tài khoản khóa |
| F02 | q, semester_id, teacher_id, status, page | Từ khóa tùy chọn 0–100 ký tự, rỗng trả danh sách. ID lọc tùy chọn. Trạng thái bỏ trống hoặc mở/đầy/khóa. Trang là số nguyên dương, mặc định 1 |
| F03 | section_id | Lớp phải tồn tại, đang mở, còn chỗ và trong thời gian đăng ký của kỳ đang mở. Chặn trùng sinh viên và lớp. Kiểm tra lại chỗ trong giao dịch khi ghi |
| F04 | semester_id, status, enrollment_id | Bộ lọc tùy chọn, trạng thái đã đăng ký/đã hủy. Hủy cần đúng chủ sở hữu, còn hạn và đang đăng ký. Ghi trạng thái hủy để giữ lịch sử |
| F05 | semester_id, section_id, page | Học kỳ tùy chọn. Xem danh sách phải chọn lớp do chính giảng viên phụ trách. Trang nguyên dương |
| F06 | name, opens_at, closes_at, status | Tên kỳ 3–80 ký tự, không trùng. Hai mốc thời gian bắt buộc theo giờ Việt Nam, mở trước đóng. Trạng thái mở/khóa. Không xóa kỳ có lớp |
| F08 | code, semester_id, course_id, teacher_id | Mã lớp 3–30 ký tự, chữ Latin, số, dấu chấm hoặc gạch ngang, duy nhất trong kỳ. Chọn đủ kỳ, môn và tài khoản giảng viên đang hoạt động |
| F08 | capacity, status | Sĩ số nguyên 1–500, không thấp hơn số người đã đăng ký. Chỉ Admin đổi trạng thái mở/khóa. Đầy tính từ số đăng ký hiện hành. Không xóa lớp đã có lịch sử |
| F09 | name, email, password | Họ tên 2–100 ký tự. Email như F01 và duy nhất. Khi tạo phải nhập mật khẩu 8–64 ký tự, khi sửa để trống giữ nguyên. Lưu bằng password_hash |
| F09 | role, status | Chỉ nhận sinh viên, giảng viên hoặc quản trị viên. Trạng thái hoạt động/khóa. Chặn tự khóa tài khoản Admin đang dùng |

Mọi lỗi dữ liệu hiển thị sát trường liên quan. Với lỗi nghiệp vụ như lớp vừa đầy, báo ở đầu form và cho phép quay lại danh sách.
cho chỗ cuối cùng, hệ thống chỉ được chấp nhận một người. Sau đó người còn lại nhận thông báo lớp đã đầy.

Khi có CSDL, việc kiểm tra điều kiện và ghi đăng ký phải nằm trong cùng một giao dịch; khóa bản ghi lớp khi kiểm tra sĩ số để các yêu cầu đồng thời không cùng sử dụng một chỗ. Kiểm tra lại đăng ký trùng và các trạng thái cần thiết trước khi ghi; nếu bất kỳ điều kiện nào không đạt, hủy giao dịch. Quy tắc này giúp số sinh viên đã đăng ký không vượt quá sức chứa và dữ liệu không bị mâu thuẫn.
