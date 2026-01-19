<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="fas fa-tags"></i> Quản lý Thể loại</h3>
        
        <div class="col-md-5">
            <form action="index.php" method="GET" class="input-group shadow-sm">
                <input type="hidden" name="controller" value="category">
                <input type="hidden" name="action" value="index">
                
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm tên thể loại..." 
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>

                <a href="index.php?controller=category&action=index" class="btn btn-outline-secondary" title="Làm mới danh sách">
                    <i class="fas fa-undo"></i>
                </a>
            </form>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">Thêm thể loại mới</div>
                <div class="card-body">
                    <form action="index.php?controller=category&action=store" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Tên thể loại</label>
                            <input type="text" name="name" class="form-control" placeholder="Ví dụ: Đô thị..." required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Lưu lại</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-hover table-bordered bg-white shadow-sm text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">ID</th>
                        <th>Tên thể loại</th>
                        <th width="30%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars($cat['name']) ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="index.php?controller=category&action=edit&id=<?= $cat['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="index.php?controller=category&action=delete&id=<?= $cat['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Xóa thể loại này?')">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-muted py-4">Không tìm thấy thể loại nào phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>