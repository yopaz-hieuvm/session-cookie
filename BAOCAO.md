# Báo cáo Cookie & Session

Tìm hiểu cơ chế hoạt động, vị trí lưu trữ và cách sử dụng Session, Cookie trong PHP thông qua chức năng đăng nhập

## 1. Cookie

Cookie là dữ liệu được lưu trên trình duyệt của người dùng (Client).

- Vị trí lưu trữ: Được lưu trên trình duyệt của người dùng.
- Có thể xem trong Developer Tools của trình duyệt: Chrome → F12 → Application → Cookies.
- Dữ liệu Cookie sẽ được trình duyệt gửi lên Server trong mỗi request phù hợp với domain và path đã cấu hình.
- Dữ liệu cookie dễ dàng sửa đổi khi chúng được lưu trữ ở phía khách hàng.
- Dữ liệu cookie có sẵn trong trình duyệt đến khi hết hạn.

## 2. Session

Session là dữ liệu được lưu trên Server.

- Vị trí lưu trữ: Dữ liệu Session được lưu trên Server. PHP tạo một file session để lưu dữ liệu.
- Sau khi tạo Session và lấy `session_id()`, có thể tìm file session trong thư mục tạm của hệ thống, ví dụ:

```
find $(php -r "echo sys_get_temp_dir();") -name "sess_<session_id>"
```

- Trình duyệt chỉ lưu Session ID (`PHPSESSID`) dưới dạng Cookie, còn dữ liệu thực tế nằm trên Server.
- Dữ liệu session không dễ dàng sửa đổi vì chúng được lưu trữ ở phía máy chủ.
- Dữ liệu session có sẵn cho trình duyệt trong phiên (session). Sau khi đóng trình duyệt, thông tin session có thể bị mất (tuỳ cấu hình).

## Sơ đồ luồng hoạt động (Cookie & Session)

```mermaid
sequenceDiagram
    participant U as User
    participant B as Browser
    participant P as PHP App
    participant S as Session Storage

    U->>B: Nhập username/password
    B->>P: POST /?action=login

    P->>P: Kiểm tra tài khoản
    P->>S: Lưu $_SESSION['user']

    P-->>B: Set-Cookie: PHPSESSID
    P-->>B: Set-Cookie: remember=hieu (nếu chọn Remember)

    B->>P: GET /index.php\nkèm PHPSESSID + remember

    P->>S: Đọc session theo PHPSESSID
    S-->>P: Trả về user

    P-->>B: Hiển thị thông tin đăng nhập
```