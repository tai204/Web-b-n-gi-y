<?php require './view/layout/header.php'; ?>
<h2>Thêm danh mục mới</h2>
<form method="post" class="mb-3">
    <input class="form-control mb-2" name="tendm" placeholder="Tên danh mục" required>
    <button class="btn btn-success">Thêm</button>
</form>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<?php require './view/layout/footer.php'; ?>