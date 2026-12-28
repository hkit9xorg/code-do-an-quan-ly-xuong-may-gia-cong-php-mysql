# Code đồ án quản lý xưởng may gia công PHP MySQL

Đồ án CNTT quản lý xưởng may gia công PHP MySQL: Kanban 5 công đoạn, nguyên phụ liệu, lương sản phẩm, giao hàng, thanh toán, kèm báo cáo Word và slide.

> Repo giới thiệu đề tài W005. Mã nguồn đầy đủ không công khai tại đây; xem ảnh giao diện, video demo, tài liệu và điều kiện bàn giao tại trang sản phẩm.

## Đề tài giải quyết gì?

Phần mềm hỗ trợ vận hành nghiệp vụ chính trên một giao diện web, có phân quyền, tìm kiếm, lọc, kiểm tra dữ liệu và báo cáo. Đã kiểm thử đầy đủ các chức năng chính, chương trình vận hành ổn định.

## Chức năng chính

- Kanban 5 công đoạn: chờ cắt, đang may, kiểm tra, đóng gói, hoàn thành
- Đơn sản xuất, tiến độ, cảnh báo trễ hạn
- Nguyên phụ liệu, nhập xuất kho, cảnh báo sắp hết
- Ghi sản lượng và tính lương sản phẩm theo công nhân, tổ
- Giao hàng, thanh toán từng đợt và báo cáo còn phải thu

## Công nghệ

- PHP 8+, MySQL 8 hoặc MariaDB, PDO
- Dữ liệu mẫu và hướng dẫn cài đặt nằm trong gói bàn giao.

## Chạy chương trình

Cấu hình MySQL/MariaDB qua biến môi trường rồi chạy bằng XAMPP hoặc `php -S`; hướng dẫn chi tiết nằm trong gói bàn giao.

Tài khoản theo vai trò được ghi trong hướng dẫn cài đặt kèm gói; khi triển khai cần đổi mật khẩu mặc định.

## Tài liệu kèm theo

Báo cáo Word 26 trang, slide 14 trang, 6 sơ đồ, 5 ảnh giao diện và dữ liệu mẫu.

## Xem demo và chi tiết

[W005 trên Hỗ Trợ Lập Trình](https://hotrolaptrinh.github.io/products/w005-quan-ly-xuong-may-gia-cong/)

Từ khóa: code đồ án, đồ án CNTT, source code đồ án, báo cáo đồ án, code đồ án quản lý xưởng may gia công php mysql.

## Code mẫu minh họa

Thư mục [`examples/`](examples/) chứa code mẫu PHP (Laravel, MySQL) minh họa cấu trúc một đồ án quản lý: model/entity, controller, service/repository, route và đăng nhập ở mức khung. Đây là code mẫu để tham khảo cách tổ chức thư mục và đặt tên, không phải source đầy đủ của sản phẩm. Bản đầy đủ kèm báo cáo Word, slide, sơ đồ và hướng dẫn cài đặt xem ở bảng sản phẩm phía trên hoặc tại [hotrolaptrinh.github.io](https://hotrolaptrinh.github.io/).
