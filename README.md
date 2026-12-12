# Hướng dẫn cài đặt

## Yêu cầu
- PHP >= 8.0 (khuyến nghị 8.3)
- MySQL >= 5.7 / MariaDB >= 10.3

## Cài đặt
1. Đặt project vào thư mục web server (vd Laragon: `C:\laragon\www\du_an_mau_web_ban_hang`).
2. Kiểm tra thông tin DB trong `commons/env.php` (`DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`). `BASE_URL` được tính tự động, không cần sửa.
3. Import database (**bắt buộc** dùng `--default-character-set=utf8mb4`, nếu không tiếng Việt sẽ lỗi font):
   ```
   mysql -u root --default-character-set=utf8mb4 -e "source database/install.sql"
   ```
   `install.sql` là file gộp sẵn của `schema.sql` + `seed.sql` + `upgrade_articles_coupons.sql`,
   nên chỉ cần chạy **1 lần**. Cũng có thể mở trang import (phpMyAdmin/HeidiSQL) và chọn
   trực tiếp file `database/install.sql`.

   > File này **DROP và tạo lại toàn bộ bảng** (mất dữ liệu cũ). Nếu chỉ muốn nâng cấp
   > database đang chạy mà giữ dữ liệu, chạy `database/upgrade_articles_coupons.sql`.

   > Nếu PowerShell báo `'mysql' is not recognized`, dùng đường dẫn đầy đủ tới `mysql.exe`
   > trong thư mục cài MySQL (vd `...\laragon\bin\mysql\<phiên-bản>\bin\mysql.exe`)
   > hoặc thêm thư mục `bin` đó vào PATH.

   > Trên Windows, **không** import bằng cách pipe qua PowerShell
   > (`Get-Content seed.sql | mysql ...`) vì PowerShell sẽ đổi encoding và biến
   > tiếng Việt thành `?`. Hãy dùng `source` như trên, hoặc trong MySQL chạy
   > `SOURCE database/install.sql;` sau khi đã `SET NAMES utf8mb4;`.
4. Truy cập `http://localhost/du_an_mau_web_ban_hang/`.

## Tài khoản mẫu
| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin@nh.com | 123456 |
| User  | user@nh.com  | 123456 |

## Cấu trúc thư mục
- `commons/` – file dùng chung (env, function: DB, auth, csrf, flash, paginate)
- `controllers/` – xử lý logic
- `models/` – thao tác CSDL
- `views/` – hiển thị (layout, auth, product, cart, order, admin)
- `database/` – `schema.sql`, `seed.sql`, `install.sql`, `upgrade_articles_coupons.sql`
- `uploads/` – file upload
- `index.php` – router `match ($act)`
- `assets/` – css, js
