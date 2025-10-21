<?php require './view/layout/header.php'; ?>

<h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

<?php if (empty($items)): ?>
    <div class="alert alert-info">Giỏ hàng đang trống. <a href="index.php">Tiếp tục mua sắm</a></div>
<?php else: ?>
    <form method="post" action="index.php?controller=home&action=updateCart">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th width="100">Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $tong = 0;
                foreach ($items as $id => $item):
                    $thanhtien = $item['gia'] * $item['qty'];
                    $tong += $thanhtien;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['ten_sp']) ?></td>
                        <td><?= number_format($item['gia'], 0, ',', '.') ?>₫</td>
                        <td>
                            <input type="number" class="form-control" name="qty[<?= $id ?>]" value="<?= $item['qty'] ?>"
                                min="1">
                        </td>
                        <td><?= number_format($thanhtien, 0, ',', '.') ?>₫</td>
                        <td>
                            <a href="index.php?controller=home&action=removeFromCart&id=<?= $id ?>"
                                onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')"
                                class="btn btn-danger btn-sm">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Tổng cộng:</th>
                    <th colspan="2"><?= number_format($tong, 0, ',', '.') ?>₫</th>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-secondary">⬅ Tiếp tục mua sắm</a>
            <div>
                <button type="submit" class="btn btn-primary">🔄 Cập nhật giỏ</button>
                <a href="index.php?controller=home&action=checkout" class="btn btn-success">💳 Thanh toán</a>
            </div>
        </div>
    </form>
<?php endif; ?>


<?php require './view/layout/footer.php'; ?>