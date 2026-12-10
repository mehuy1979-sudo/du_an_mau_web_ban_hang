# Hướng dẫn cài đặt

## Yêu cầu
- PHP >= 8.0 (khuyến nghị 8.3)
- MySQL >= 5.7 / MariaDB >= 10.3

## Cài đặt
1. Đặt project vào thư mục web server (vd Laragon: `C:\laragon\www\web_ban_nuoc_hoa`).
2. Sửa thông tin DB trong `commons/env.php` (`DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `BASE_URL`).
3. Import database (**bắt buộc** dùng `--default-character-set=utf8mb4`, nếu không tiếng Việt sẽ lỗi font):
   ```
   mysql -u root --default-character-set=utf8mb4 -e "source database/schema.sql"
   mysql -u root --default-character-set=utf8mb4 -e "source database/seed.sql"
   ```

   > Trên Windows, **không** import bằng cách pipe qua PowerShell
   > (`Get-Content seed.sql | mysql ...`) vì PowerShell sẽ đổi encoding và biến
   > tiếng Việt thành `?`. Hãy dùng `source` như trên, hoặc trong MySQL chạy
   > `SOURCE database/seed.sql;` sau khi đã `SET NAMES utf8mb4;`.
4. Truy cập `http://localhost/web_ban_nuoc_hoa/`.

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
- `database/` – `schema.sql`, `seed.sql`
- `uploads/` – file upload
- `index.php` – router `match ($act)`
- `assets/` – css, js
