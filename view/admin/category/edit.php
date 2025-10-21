
<?php require './view/layout/header.php'; ?>
<h2>Sửa danh mục</h2>
<form method="post">
    <input class="form-control mb-2" name="tendm" value="<?= $danhmuc['tendm'] ?>" placeholder="Tên danh mục"
        required>
    <button class="btn btn-primary">Cập nhật</button>
</form>

<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<?php require './view/layout/footer.php'; ?>