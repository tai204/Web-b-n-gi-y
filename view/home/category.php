<h2>Sản phẩm theo danh mục</h2>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<div class="row">
    <?php foreach ($products as $sp): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="uploads/<?= $sp['hinh'] ?>" class="card-img-top">
                <div class="card-body">
                    <h5><?= $sp['tensp'] ?></h5>
                    <p><?= number_format($sp['gia']) ?>đ</p>
                    <a href="index.php?controller=home&action=detail&id=<?= $sp['id'] ?>" class="btn btn-info">Chi tiết</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>