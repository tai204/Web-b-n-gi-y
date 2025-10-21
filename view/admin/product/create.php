<?php require './view/layout/header.php'; ?>
<h2>Thêm sản phẩm</h2>
<form method="post" enctype="multipart/form-data">
    <input class="form-control mb-2" name="tensp" placeholder="Tên sản phẩm" required>
    <input class="form-control mb-2" name="gia" type="number" placeholder="Giá" required>
    <select class="form-control mb-2" name="madm" required>
    <option value="">-- Chọn danh mục --</option>
    <?php foreach ($danhmucs as $dm): ?>
        <option value="<?= $dm['madm'] ?>"><?= $dm['tendm'] ?></option>
      <?php endforeach; ?>
    </select>
    <input class="form-control mb-2" name="hinh" type="file" required>
    <button class="btn btn-success">Thêm sản phẩm</button>
</form>

<!-- Thêm modal xác nhận xóa vào footer -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Xác nhận xoá</h5></div>
      <div class="modal-body">Bạn có chắc chắn muốn xoá?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huỷ</button>
        <a href="#" id="deleteLink" class="btn btn-danger">Xoá</a>
      </div>
    </div>
  </div>
</div>
<script>
$(function(){
    $('.btn-danger[data-delete]').click(function(e){
        e.preventDefault();
        $('#deleteLink').attr('href', $(this).attr('href'));
        var modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    });
});
</script>

<a href="index.php?controller=product&action=delete&id=<?= $sp['id'] ?>"
   class="btn btn-danger btn-sm" data-delete>Xoá</a>

<!-- Thêm nút quay lại trang -->
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    Quay lại trang
</a>

<?php require './view/layout/footer.php'; ?>