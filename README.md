# 🏥 Clinic Appointment Portal - Lab04

## 📖 Mô tả dự án
Hệ thống **Đặt lịch khám phòng khám (Clinic Appointment Portal)** được xây dựng nhằm mô phỏng luồng xử lý form và session an toàn trong PHP. Dự án đáp ứng các tiêu chuẩn bảo mật cốt lõi:

- **Secure Form:** Đọc input an toàn, escape output chống XSS.
- **Validation & PRG:** Bắt lỗi Server-side, giữ Old Input, sử dụng kỹ thuật PRG (Post-Redirect-Get) sau khi POST thành công để tránh tình trạng submit trùng.
- **Anti-spam:** Tích hợp bẫy Honeypot ẩn và Rate Limiting (giới hạn tần suất gửi 5 giây/lần).
- **Session & Auth:** Quản lý đăng nhập an toàn, tái tạo Session ID (`session_regenerate_id`) sau khi login, cấu hình cookie flags, Timeout tự động và bảo vệ đường dẫn Dashboard.

---

## ⚙️ Hướng dẫn cài đặt và chạy dự án

### 1. Khởi tạo thư viện (Autoload)
Mở terminal tại thư mục gốc của dự án và chạy lệnh sau để nạp các class:
```bash
composer dump-autoload
```

### 2. Khởi động local server
```bash
php -S localhost:8000 -t public
```