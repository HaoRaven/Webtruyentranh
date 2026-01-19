<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header bg-warning text-dark fw-bold" style="border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Chỉnh sửa người dùng</h4>
                </div>
                <div class="card-body p-4">
                    <form action="index.php?controller=user&action=update" method="POST">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Họ và tên</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                                    <input type="text" name="fullname" class="form-control" value="<?= $user['fullname'] ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Mật khẩu mới</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Để trống nếu giữ nguyên">
                                </div>
                                <small class="text-muted italic">Chỉ nhập khi muốn đổi mật khẩu</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Vai trò hệ thống</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user-shield"></i></span>
                                    <select name="role" class="form-select">
                                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User (Thành viên)</option>
                                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin (Quản trị)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div class="d-flex justify-content-between">
                            <a href="index.php?controller=user&action=index" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại
                            </a>
                            <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm">
                                <i class="fas fa-save me-2"></i>Cập nhật ngay
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>