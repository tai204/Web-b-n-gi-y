<?php require './view/layout/header.php'; ?>

<div class="row">
    <!-- Main content (left) -->
    <div class="col-lg-9">
        <!-- Banner/Slider -->
        <div id="homeBanner" class="mb-4">
            <?php if (isset($uploaded_image)): ?>
                <img src="uploads/<?= htmlspecialchars($uploaded_image) ?>" class="img-fluid w-100 mb-3" style="height:300px;object-fit:cover;">
            <?php else: ?>
                <img src="uploads/1.png" class="img-fluid w-200 mb-3" style=" width:auto;height:300px;object-fit:cover;">
            <?php endif; ?>
        </div>
        <!-- Upload form -->
        <form method="post" enctype="multipart/form-data" class="mb-4">
            <div class="input-group">
                <input type="file" name="home_image" class="form-control" required>
                <button class="btn btn-primary" type="submit">Upload banner</button>
            </div>
        </form>
        <!-- Product list -->
        <h3 class="mb-3">Sản phẩm mới nhất</h3>
        <div class="row">
            <?php foreach ($products as $sp): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="uploads/<?= htmlspecialchars($sp['hinh'] ?? '') ?>" class="card-img-top" alt="<?= htmlspecialchars($sp['tensp'] ?? '') ?>" style="height:140px;object-fit:cover;">
                    <div class="card-body">
                        <h6 class="card-title"><?= htmlspecialchars($sp['tensp'] ?? '') ?></h6>
                        <p class="card-text text-danger fw-bold"><?= isset($sp['gia']) ? number_format($sp['gia']) . ' VND' : '' ?></p>
                        <a href="index.php?controller=product&action=detail&id=<?= $sp['masp'] ?? '' ?>" class="btn btn-primary btn-sm">Xem chi tiết</a>
                        <a href="index.php?controller=comment&action=byProduct&masp=<?= $sp['masp'] ?? '' ?>" class="btn btn-info btn-sm">Xem bình luận</a>
                        <a href="index.php?controller=home&action=addToCart&id=<?= $sp['masp'] ?>" class="btn btn-success btn-sm w-100">🛒 Thêm
                            vào giỏ</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- Sidebar (right) -->
    <div class="col-lg-3">
        <!-- Tài khoản -->
        <!-- <div class="card mb-3">
            <div class="card-header bg-danger text-white">Tài khoản</div>
            <div class="card-body">
                <form method="post" action="index.php?controller=user&action=login">
                    <input type="text" name="username" class="form-control mb-2" placeholder="Tên đăng nhập">
                    <input type="password" name="password" class="form-control mb-2" placeholder="Mật khẩu">
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ tài khoản?</label>
                    </div>
                    <button class="btn btn-primary w-100">Đăng nhập</button>
                </form>
                <div class="mt-2">
                    <a href="index.php?controller=user&action=register">Đăng ký thành viên</a>
                </div>
            </div>
        </div> -->
        <!-- Danh mục -->
        <div class="card mb-3">
            <div class="card-header bg-info text-white">Danh mục</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($categories as $dm): ?>
                <li class="list-group-item">
                    <a href="index.php?controller=category&id=<?= $dm['madm'] ?>">
                        <?= htmlspecialchars($dm['tendm']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <!-- Tìm kiếm -->
        <div class="card mb-3">
            <div class="card-header bg-secondary text-white">Tìm kiếm</div>
            <div class="card-body">
                <form method="get" action="index.php">
                    <input type="hidden" name="controller" value="product">
                    <input type="text" name="keyword" class="form-control mb-2" placeholder="Từ khoá...">
                    <button class="btn btn-dark w-100">Tìm kiếm</button>
                </form>
            </div>
        </div>
        <!-- Top từ khóa -->
        <div class="card mb-3">
            <div class="card-header bg-success text-white">Top từ khóa tìm kiếm</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><a href="#">Giày Sneaker nam</a></li>
                <li class="list-group-item"><a href="#">Giày Sneaker nữ</a></li>
                <li class="list-group-item"><a href="#">Giày thể thao</a></li>
                <li class="list-group-item"><a href="#">Giày Sneaker nam, Nữ</a></li>
                <!-- <li class="list-group-item"><a href="#">Thời trang</a></li> -->
            </ul>
        </div>
    </div>
</div>

<!-- Thêm nút quay lại trang -->
<!-- <a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a> -->

<?php require './view/layout/footer.php'; ?>