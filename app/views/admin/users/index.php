<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<style>
    /* Giữ nguyên các style cũ của bạn */
    .table thead { background-color: #343a40; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.85rem; }
    .user-name { color: #2c3e50; font-weight: 600; }
    .badge { padding: 0.5em 0.8em; font-weight: 500; border-radius: 30px; }
    .btn-action { border-radius: 6px; transition: all 0.2s; margin: 0 2px; }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .card-custom { border: none; border-radius: 12px; overflow: hidden; }
</style>

<div class="container-fluid mt-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0 text-dark">
            <i class="fas fa-users-cog me-2 text-primary"></i>Quản lý người dùng
        </h3>
        
        <div class="d-flex gap-3 align-items-center col-md-7 justify-content-end">
            <form action="index.php" method="GET" class="input-group shadow-sm w-50">
                <input type="hidden" name="controller" value="user">
                <input type="hidden" name="action" value="index">
                
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm tên hoặc email..." 
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
                <a href="index.php?controller=user&action=index" class="btn btn-outline-secondary">
                    <i class="fas fa-undo"></i>
                </a>
            </form>

            <a href="index.php?controller=user&action=create" class="btn btn-success px-4 shadow-sm fw-bold">
                <i class="fas fa-user-plus me-2"></i>Thêm
            </a>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th style="width: 150px;">Vai trò</th>
                        <th style="width: 200px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="text-center text-muted fw-bold">#<?= $u['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-light rounded-circle text-center" style="width:35px; height:35px; line-height:35px;">
                                        <i class="fas fa-user text-secondary"></i>
                                    </div>
                                    <span class="user-name"><?= htmlspecialchars($u['fullname']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td class="text-center">
                                <?php if ($u['role'] == 'admin'): ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-shield-alt me-1"></i>Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-primary">
                                        <i class="fas fa-user me-1"></i>User
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="index.php?controller=user&action=edit&id=<?= $u['id'] ?>" 
                                   class="btn btn-sm btn-warning btn-action text-white" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <a href="index.php?controller=user&action=delete&id=<?= $u['id'] ?>" 
                                   class="btn btn-sm btn-danger btn-action" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')" title="Xóa">
                                    <i class="fas fa-trash-alt"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                                Không tìm thấy người dùng phù hợp.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>