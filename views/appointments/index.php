<?php
/** @var array $items */
?>

<h1>Danh sách lịch hẹn</h1>

<p>
    <a class="btn primary" href="/appointments/create">Tạo lịch hẹn mới</a>
</p>

<p style="color: #64748b; font-size: 14px; margin-bottom: 16px;">
    Refresh trang này chỉ là GET, không tạo lịch hẹn trùng.
</p>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Chuyên khoa</th>
            <th>Triệu chứng</th>
            <th>Trạng thái</th>
            <th>Thời gian tạo</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($items)): ?>
            <tr>
                <td colspan="8" style="text-align: center; color: #64748b;">Chưa có lịch hẹn nào.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>

            <?php
            // Lấy trạng thái, mặc định là Pending
            $status = $item['status'] ?? 'Pending';
            ?>

            <tr>
                <td><?= h($item['id']) ?></td>
                <td><strong><?= h($item['name']) ?></strong></td> 
                <td><?= h($item['email']) ?></td>
                <td><?= h($item['phone']) ?></td>
                <td><?= h($item['specialty']) ?></td> 
                <td><?= h($item['symptoms']) ?></td>

                <td>
                    <span class="status-badge status-<?= strtolower($status) ?>">
                        <?= h($status) ?>
                    </span>
                </td>

                <td><?= h($item['created_at']) ?></td>
            </tr>

        <?php endforeach; ?>
    </tbody>
</table>