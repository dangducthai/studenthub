# Cùng phát triển StudentHub

## Nhận nhiệm vụ

Tìm trong [GitHub Issues](https://github.com/dangducthai/studenthub/issues) trước khi mở việc mới. Mỗi Issue nêu kết quả cần bàn giao, người phụ trách, điều kiện hoàn thành và cách kiểm thử. Dùng mã F01–F09 trong [danh sách chức năng](docs/forms.md) nếu có. Ghi thời hạn do giảng viên yêu cầu trong Issue hoặc milestone của nhóm chức năng.

Trên [bảng tiến độ của nhóm](https://github.com/users/dangducthai/projects/1), cập nhật trạng thái khi công việc chuyển bước. Người chưa có quyền xem bảng vẫn có thể theo dõi trên trang Issues.

| Trạng thái | Khi sử dụng |
|---|---|
| Backlog | Đã ghi nhận, còn chờ ưu tiên hoặc phụ thuộc |
| Todo | Đã rõ phạm vi và có thể bắt đầu |
| In Progress | Thành viên đang thực hiện |
| Review | Đã gửi Pull Request và đang chờ kiểm tra |
| Done | Đã kiểm tra và gộp vào `main` |

## Tạo nhánh cho một nhiệm vụ

Kiểm tra `git status` trước. Nếu còn tệp đang sửa, lưu công việc trên nhánh riêng trước khi đổi nhánh. Kiểm tra tên và email Git trên máy dùng chung để ghi nhận đúng tác giả.

```bash
git status
git config user.name
git config user.email
git switch main
git pull --ff-only origin main
git switch -c feature/course-management
```

Đặt tên ngắn bằng chữ thường và dấu gạch ngang. Chọn tiền tố theo thay đổi chính.

| Loại | Ví dụ |
|---|---|
| Chức năng | `feature/course-management` |
| Sửa lỗi | `fix/course-validation` |
| Tài liệu | `docs/database-design` |
| Tổ chức lại mã | `refactor/database` |
| Giao diện | `style/student-dashboard` |
| Kiểm thử | `test/enrollment` |

## Kiểm tra và gửi thay đổi

1. Chạy theo [README](README.md) và kiểm tra các trường hợp liên quan. Với F07, xem [danh sách kiểm thử](docs/test-cases.md).
2. Nếu thay đổi hành vi, cập nhật trạng thái trong README cùng tài liệu form, route và quy tắc tương ứng. Với SQL, thử trên cơ sở dữ liệu riêng và nêu cách chuyển dữ liệu cũ.
3. Chỉ thêm các tệp thuộc nhiệm vụ. Giữ `config/database.php`, mật khẩu, bản sao lưu, tệp ZIP và dữ liệu tải lên ở máy cá nhân.
4. Kiểm tra nội dung trước mỗi commit. Ví dụ khi chỉnh form học phần và hàm kiểm tra dữ liệu, chạy các lệnh sau.

```bash
git add public/course_create.php includes/course_validation.php
git diff --cached --check
git diff --cached
git commit -m "feat: kiểm tra mã học phần trước khi lưu"
git push -u origin HEAD
```

## Review và gộp

- Mở Pull Request vào `main`, ghi thay đổi, kết quả kiểm thử và phần còn thiếu. Dùng `Closes #N` khi hoàn tất cả Issue hoặc `Refs #N` khi chỉ đóng góp một phần. Thay `N` bằng số Issue.
- Nhờ một thành viên khác đối chiếu điều kiện hoàn thành và thử lại các tình huống chính. Bổ sung commit trên chính nhánh đang review.
- Chọn **Create a merge commit** để giữ nguyên commit và tác giả. Không ghi đè lịch sử nhánh dùng chung.
- Sau khi gộp, cập nhật `main` và kiểm tra `git branch -r --merged origin/main`. Chỉ dọn nhánh khi mọi commit đã có trên `main` và không còn Pull Request nào cần nhánh đó.
