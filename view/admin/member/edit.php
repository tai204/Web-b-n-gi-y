<?php require './view/layout/header.php'; ?>>

<div class="container mt-4">
    <h2>Sửa thành viên</h2>
    <form method="post">
        <div class="mb-3">
            <label for="tentv" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="tentv" name="tentv" value="<?= htmlspecialchars($member['tentv'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($member['email'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Vai trò</label>
            <select class="form-select" id="role" name="role">
                <option value="user" <?= (isset($member['role']) && $member['role'] == 'user') ? 'selected' : '' ?>>Thành viên</option>
                <option value="admin" <?= (isset($member['role']) && $member['role'] == 'admin') ? 'selected' : '' ?>>Quản trị viên</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a href="index.php?controller=member" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require './view/layout/footer.php'; ?>