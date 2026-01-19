<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Thêm người dùng mới</h4>
        </div>
        <div class="card-body">
            <form action="index.php?controller=user&action=store" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Họ và tên</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Nhập tên người dùng" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Vai trò</label>
                        <select name="role" class="form-select">
                            <option value="user">User (Thành viên)</option>
                            <option value="admin">Admin (Quản trị viên)</option>
                        </select>
                    </div>
                </div>
                <hr>
                <div class="text-end">
                    <a href="index.php?controller=user&action=index" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-primary px-4">Lưu người dùng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>