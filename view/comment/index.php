<?php require './view/layout/header.php'; ?>

<h2>Quản lý bình luận</h2>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Sản phẩm</th>
      <th>Khách hàng</th>
      <th>Nội dung</th>
      <th>Ngày</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($comments as $c): ?>
            <tr>
                <td><?= $c['mabl'] ?></td>
                <td><?= htmlspecialchars($c['tensp']) ?></td>
                <td><?= htmlspecialchars($c['tentv']) ?></td>
                <td><?= nl2br(htmlspecialchars($c['binhluan'])) ?></td>
                <td><?= $c['ngay'] ?></td>
                <td>
                    <a href="index.php?controller=comment&action=edit&id=<?= $c['mabl'] ?>"
                        class="btn btn-warning btn-sm">Sửa</a>
                    <a href="index.php?controller=comment&action=delete&id=<?= $c['mabl'] ?>"
                        onclick="return confirm('Bạn có chắc chắn muốn xoá?')" class="btn btn-danger btn-sm">Xoá</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require './view/layout/footer.php'; ?>