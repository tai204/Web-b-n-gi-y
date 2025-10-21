<?php require './view/layout/header.php'; ?>
<h2>Đăng nhập</h2>
<form method="post">
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
    <input class="form-control mb-2" name="matkhau" type="password" placeholder="Mật khẩu" required>
    <button class="btn btn-primary">Đăng nhập</button>
    <?php if (!empty($error)): ?>
        <div class="text-danger mt-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</form>
<?php require './view/layout/footer.php'; ?>