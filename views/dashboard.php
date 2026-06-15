<h1>Dashboard</h1>

<!-- Thêm class grid bao quanh 3 thẻ card bên dưới -->
<div class="grid-3">
    <!-- Ô 1: Thông tin User -->
    <div class="card">
        <h2>User</h2>
        <p><?= h($_SESSION['user_name'] ?? 'Clinic Staff') ?></p>
        <p>Role: <strong><?= h($_SESSION['role'] ?? 'staff') ?></strong></p>
    </div>

    <!-- Ô 2: Trạng thái Session -->
    <div class="card">
        <h2>Session Status</h2>
        <p style="color: #166534; font-weight: bold;">Logged In</p>
        <p>Idle timeout: 15 phút</p>
    </div>

    <!-- Ô 3: Kiểm tra bảo mật -->
    <div class="card">
        <h2>Security checks</h2>
        <p>HttpOnly: <span style="color: #166534; font-weight: bold;">on</span></p>
        <p>SameSite: Lax</p>
        <p>User-Agent check: basic</p>
    </div>
</div>

<!-- Nút xem chi tiết và nút Logout đặt ở bên dưới vùng grid -->
<p><a class="btn secondary" href="/session-demo">Xem session debug JSON</a></p>

<div style="margin-top: 24px;">
    <form method="post" action="/logout" class="inline-form">
        <button type="submit" class="btn error" style="background: #dc2626; color: white;">Logout</button>
    </form>
    <span style="color: #64748b; margin-left: 10px;">Logout dùng POST, xóa session và cookie phiên.</span>
</div>