
<?php require './view/layout/header.php'; ?>

<div class="container mt-4">
    <h2>Thêm thành viên mới</h2>
    <form method="post">
        <div class="mb-3">
            <label for="tentv" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="tentv" name="tentv" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="matkhau" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="matkhau" name="matkhau" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Vai trò</label>
            <select class="form-select" id="role" name="role">
                <option value="user">Thành viên</option>
                <option value="admin">Quản trị viên</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php?controller=member" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require './view/layout/footer.php'; ?>