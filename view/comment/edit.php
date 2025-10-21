<?php require './view/layout/header.php'; ?>


<h2>Sửa bình luận</h2>

<form method="post">
  <div class="mb-3">
    <label>Sản phẩm</label>
    <input type="text" class="form-control" value="<?= htmlspecialchars($comment['tensp']) ?>" disabled>
  </div>
  <div class="mb-3">
    <label>Khách hàng</label>
    <input type="text" class="form-control" value="<?= htmlspecialchars($comment['tentv']) ?>" disabled>
  </div>
    <div class="mb-3">
        <label>Nội dung</label>
        <textarea name="binhluan" class="form-control" rows="4"><?= htmlspecialchars($comment['binhluan']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Ngày</label>
        <input type="text" class="form-control" value="<?= $comment['ngay'] ?>" disabled>
    </div>
    <button class="btn btn-primary">Cập nhật</button>
    <a href="index.php?controller=comment&action=index" class="btn btn-secondary">Quay lại</a>
</form>

</form>

<?php require './view/layout/footer.php'; ?>