<?php require './view/layout/header.php'; ?>

<h2>Giỏ hàng của bạn</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $tong = 0;
        if (!empty($cartProducts)):
            foreach ($cartProducts as $sp):
                $thanhtien = $sp['gia'] * $sp['quantity'];
                $tong += $thanhtien;
        ?>
            <tr>
                <td><?= htmlspecialchars($sp['tensp']) ?></td>
                <td><?= number_format($sp['gia']) ?> đ</td>
                <td><?= $sp['quantity'] ?></td>
                <td><?= number_format($thanhtien) ?> đ</td>
                <td>
                    <a href="index.php?controller=home&action=removeFromCart&id=<?= $sp['id'] ?>" class="btn btn-danger btn-sm">Xoá</a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="5">Giỏ hàng trống.</td></tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Tổng cộng</th>
            <th colspan="2"><?= number_format($tong) ?> đ</th>
        </tr>
    </tfoot>
</table>

<a href="index.php?controller=home" class="btn btn-secondary">Tiếp tục mua hàng</a>

<!-- Bình luận sản phẩm -->
<h4>Bình luận sản phẩm</h4>
<div class="mb-3">
    <?php if (isset($_SESSION['user'])): ?>
        <form method="post" action="index.php?controller=comment&action=create&product_id=<?= $product['id'] ?>">
            <div class="mb-2">
                <textarea name="noidung" class="form-control" rows="3" placeholder="Nhập bình luận..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Gửi bình luận</button>
        </form>
    <?php else: ?>
        <div class="alert alert-info">Bạn cần <a href="index.php?controller=user&action=login">đăng nhập</a> để bình luận.</div>
    <?php endif; ?>
</div>

<ul class="list-group">
    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $c): ?>
            <li class="list-group-item">
                <strong><?= htmlspecialchars($c['tentv']) ?>:</strong>
                <?= htmlspecialchars($c['noidung']) ?>
                <span class="text-muted float-end" style="font-size:0.9em;"><?= $c['ngaybinhluan'] ?></span>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <li class="list-group-item">Chưa có bình luận nào.</li>
    <?php endif; ?>
</ul>

<form method="post" action="index.php?controller=home&action=addToCart&id=<?= $product['id'] ?>">
    <input type="number" name="quantity" value="1" min="1" class="form-control d-inline-block" style="width:80px;"
    <button type="submit" class="btn btn-success">Thêm vào giỏ hàng</button>
</form>

<?php require './view/layout/footer.php'; ?>