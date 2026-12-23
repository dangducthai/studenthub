# Kiểm thử Buổi 3 · Thêm học phần

Mở form từ trang chủ. Dữ liệu gốc là mã WEB101, tên Lập trình Web, 3 tín chỉ. Mỗi dòng chỉ thay phần được ghi trong cột dữ liệu. Nhấn **Kiểm tra thông tin**. Không cần MySQL. Dùng nút **Nhập lại** để mở form trống.

| Mã | Dữ liệu hoặc thao tác | Kết quả mong đợi |
|---|---|---|
| 01 | Dữ liệu gốc | Hiện đúng mã, tên, tín chỉ và thông báo hợp lệ |
| 02 | Mã viết thường có khoảng trắng hai bên, tên có nhiều khoảng trắng liên tiếp | WEB101, Lập trình Web |
| 03 | Để trống cả ba trường | Ba thông báo, mỗi ô một lỗi, HTTP 422 |
| 04 | Mã AB hoặc 21 chữ A | Lỗi độ dài mã |
| 05 | Mã A12 hoặc 20 chữ A | Hợp lệ ở hai biên |
| 06 | Mã 12A hoặc WEB-1 | Lỗi định dạng mã |
| 07 | Tên trống hoặc chỉ chứa khoảng trắng | Báo thiếu tên |
| 08 | Tên gồm 2 hoặc 201 chữ cái | Báo lỗi độ dài tên |
| 09 | Tên C++ hoặc 200 chữ Á | Hiển thị đúng, không mất dấu |
| 10 | Tên chỉ có 123 | Yêu cầu ít nhất một chữ cái |
| 11 | Tên A & B "PHP" | Giữ nguyên ký tự khi hiển thị, mã nguồn HTML đã escape |
| 12 | Tên chứa `<script>alert(1)</script>` | Báo lỗi tên, hiển thị dưới dạng chữ trong ô nhập, không chạy mã |
| 13 | Tín chỉ 1 hoặc 10 | Chấp nhận hai biên |
| 14 | Tín chỉ 0, -1 hoặc 11 | Báo lỗi tín chỉ, giữ mã và tên |
| 15 | Tín chỉ 3.5, 03 hoặc 1e1 | Từ chối định dạng không đúng |
| 16 | Tín chỉ trống | Báo thiếu tín chỉ |
| 17 | Tải lại sau khi xem kết quả hợp lệ | Không gửi lại POST, kết quả cũ không hiển thị lần hai |
| 18 | Gửi thiếu hoặc sai token ẩn _csrf | Từ chối với HTTP 403, không hiện dữ liệu gửi lên |
| 19 | Đổi tên trường code thành code[] trước khi gửi | PHP từ chối dữ liệu mảng và báo lỗi mã, không phát cảnh báo PHP |

Hai tình huống cuối dùng công cụ phát triển của trình duyệt trên bản chạy local để sửa thuộc tính của trường trước khi gửi. Sau khi thử, tải lại trang để lấy form gốc.

## Kịch bản trình bày

1. Mở wireframe 07, sau đó vào form thật từ trang chủ.
2. Nhập sai tín chỉ và chỉ ra thông báo dưới ô, hai trường còn lại vẫn có dữ liệu.
3. Thử trường hợp 12 rồi sửa tên thành Lập trình Web. Gửi lại với 3 tín chỉ.
4. Giải thích nơi xử lý POST, kiểm tra CSRF, chuẩn hóa và escape HTML. Tải lại để minh họa dữ liệu chỉ dùng cho lần xem kết quả.
