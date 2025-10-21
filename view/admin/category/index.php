<?php require './view/layout/header.php'; ?>
<h2>Danh sách danh mục</h2>
<a href="index.php?controller=category&action=create" class="btn btn-success mb-3">Thêm danh mục</a>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Mã DM</th>
            <th>Tên danh mục</th>
            <th>Mô tả</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($danhmucs as $dm): ?>
        <tr>
            <td><?= $dm['madm'] ?></td>
            <td><?= $dm['tendm'] ?></td>
            <td><?= htmlspecialchars($dm['mota'] ?? '') ?></td>
            <td>
                <a href="index.php?controller=category&action=edit&id=<?= $dm['madm'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a href="index.php?controller=category&action=delete&id=<?= $dm['madm'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xoá?')">Xoá</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require './view/layout/footer.php'; ?>