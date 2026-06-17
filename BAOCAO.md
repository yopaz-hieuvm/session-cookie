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
flowchart LR
  subgraph Client[Trình duyệt (Client)]
    Bc[Browser]
    Ck[Cookie Storage]
  end

  subgraph Server[Server (PHP)]
    Srv[PHP App]
    Sess[Session storage (file)]
  end

  Bc -->|Gửi Request (kèm Cookie)| Srv
  Srv -->|Đọc Cookie (ví dụ: PHPSESSID)| Sess
  Srv -->|Trả về Set-Cookie / Set PHPSESSID| Bc
  Bc --> Ck
  Srv --> Sess
  Ck -->|Lưu PHPSESSID trên trình duyệt| Bc

  %% Ghi chú
  classDef note fill:#f9f,stroke:#333,stroke-width:0.5
  note1[Cookie: lưu phía client; Session: lưu phía server]
  note1:::note
  Srv --- note1

```

## Ghi chú thực tế khi kiểm tra

- Kiểm tra Cookie: Mở Chrome DevTools → Application → Cookies để xem cookie theo domain và path.
- Kiểm tra Session file: Sau khi gọi `session_start()` và ghi dữ liệu, lấy `session_id()` và tìm file sess_<id> trong `sys_get_temp_dir()`.
- Lưu ý bảo mật: Không lưu dữ liệu nhạy cảm trong cookie chưa mã hoá; sử dụng session trên server để lưu thông tin quan trọng.
