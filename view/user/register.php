<?php require './view/layout/header.php'; ?>
<h2>Đăng ký</h2>
<form method="post">
    <input class="form-control mb-2" name="tentv" placeholder="Tên thành viên" required>
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
    <input class="form-control mb-2" name="matkhau" type="password" placeholder="Mật khẩu" required>
    <input class="form-control mb-2" name="matkhau2" type="password" placeholder="Nhập lại mật khẩu" required>
    <select class="form-control mb-2" name="role">
        <option value="user">Thành viên</option>
        <option value="admin">Quản trị viên</option>
    </select>
    <button class="btn btn-success">Đăng ký</button>
    <?php if (!empty($error)): ?>
        <div class="text-danger mt-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</form>
<?php require './view/layout/footer.php'; ?>