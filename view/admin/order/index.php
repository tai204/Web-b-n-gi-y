<?php require './view/layout/header.php'; ?>

<h2>Quản lý đơn hàng</h2>
<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>
<table border="1" class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Địa chỉ</th>
            <th>SĐT</th>
            <th>Ngày đặt</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= $order['tenkh'] ?></td>
                <td><?= $order['diachi'] ?></td>
                <td><?= $order['sdt'] ?></td>
                <td><?= $order['ngaydat'] ?></td>
                <td>
                    <a href="index.php?controller=order&action=detail&id=<?= $order['id'] ?>"
                        class="btn btn-info btn-sm">Chi tiết</a>
                    <a href="index.php?controller=order&action=delete&id=<?= $order['id'] ?>"
                        onclick="return confirm('Xoá?')" class="btn btn-danger btn-sm">Xoá</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require './view/layout/footer.php'; ?>