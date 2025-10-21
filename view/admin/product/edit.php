<?php require './view/layout/header.php'; ?>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<form method="post" enctype="multipart/form-data">
    <input class="form-control mb-2" name="tensp" value="<?= htmlspecialchars($sp['tensp'] ?? '') ?>" placeholder="Tên sản phẩm" required>
    <input class="form-control mb-2" name="gia" value="<?= htmlspecialchars($sp['gia'] ?? '') ?>" type="number" placeholder="Giá" required>
    <select class="form-control mb-2" name="madm" required>
        <?php foreach ($danhmucs as $dm): ?>
            <option value="<?= $dm['madm'] ?>" <?= ($dm['madm'] == ($sp['madm'] ?? '')) ? 'selected' : '' ?>>
                <?= htmlspecialchars($dm['tendm']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" name="hinh_old" value="<?= htmlspecialchars($sp['hinh'] ?? '') ?>">
    <input class="form-control mb-2" name="hinh" type="file">
    <button class="btn btn-primary">Cập nhật</button>
</form>
<?php require './view/layout/footer.php'; ?>
