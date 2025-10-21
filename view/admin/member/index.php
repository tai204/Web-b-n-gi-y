<?php require './view/layout/admin_header.php'; ?>

<h2>Quản lý thành viên</h2>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<a href="index.php?controller=member&action=create" class="btn btn-success mb-2">+ Thêm thành viên</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Mã thành viên</th>
            <th>Vai trò</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($members)): ?>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['tentv']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['matkhau']) ?></td>
                    <td><?= htmlspecialchars($m['role']) ?></td>
                    <td>
                        <a href="index.php?controller=member&action=edit&id=<?= $m['id'] ?>"
                            class="btn btn-warning btn-sm">Sửa</a>
                        <a href="index.php?controller=member&action=delete&id=<?= $m['id'] ?>" onclick="return confirm('Xoá?')"
                            class="btn btn-danger btn-sm">Xoá</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Không có thành viên nào.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require './view/layout/admin_footer.php'; ?>