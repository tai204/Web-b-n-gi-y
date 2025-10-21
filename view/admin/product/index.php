<?php require './view/layout/header.php'; ?>

<h2>Quản lý sản phẩm</h2>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<a href="index.php?controller=product&action=create" class="btn btn-success mb-2">+ Thêm</a>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Loại</th>
            <th>Ảnh</th>
            <th>Bình luận</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $sp): ?>
                <tr>
                    <td><?= $sp['masp'] ?? '' ?></td>
                    <td><?= htmlspecialchars($sp['tensp'] ?? '') ?></td>
                    <td><?= isset($sp['gia']) ? number_format($sp['gia']) . 'đ' : '' ?></td>
                    <td><?= $sp['madm'] ?? '' ?></td>
                    <td>
                        <?php if (!empty($sp['hinh'])): ?>
                            <img src="uploads/<?= htmlspecialchars($sp['hinh']) ?>" style="width:60px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?controller=comment&action=byProduct&masp=<?= $sp['masp'] ?>"
                            class="btn btn-info btn-sm">Xem bình luận</a>
                    </td>
                    <td>
                        <a href="index.php?controller=product&action=edit&id=<?= $sp['masp'] ?? '' ?>"
                            class="btn btn-warning btn-sm">Sửa</a>
                        <a href="index.php?controller=product&action=delete&id=<?= $sp['masp'] ?? '' ?>"
                            onclick="return confirm('Xoá?')" class="btn btn-danger btn-sm">Xoá</a>
                    
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">Không có sản phẩm nào.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require './view/layout/footer.php'; ?>