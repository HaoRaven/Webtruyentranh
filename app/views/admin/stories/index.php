<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<style>
    /* Định nghĩa khung hình cố định cho ảnh truyện */
    .story-img-thumb {
        width: 80px;
        height: 110px;
        object-fit: cover;
        object-position: center;
        border-radius: 4px;
        border: 1px solid #ddd;
    }
    .main-content { padding: 20px; }
</style>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="fas fa-book-open"></i> Quản lý truyện</h3>
            <a href="index.php?controller=story&action=create" class="btn btn-primary mt-2">
                <i class="fas fa-plus"></i> Thêm truyện mới
            </a>
        </div>

        <div class="col-md-5">
            <form action="index.php" method="GET" class="input-group shadow-sm">
                <input type="hidden" name="controller" value="story">
                <input type="hidden" name="action" value="index">
                
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm tên truyện hoặc mô tả..." 
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
                <a href="index.php?controller=story&action=index" class="btn btn-outline-secondary">
                    <i class="fas fa-undo"></i>
                </a>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="10%">Ảnh</th>
                        <th width="20%">Tên truyện</th>
                        <th width="10%">Giá</th>
                        <th width="25%">Mô tả</th>
                        <th width="15%">Danh mục</th>
                        <th width="15%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($stories)): ?>
                        <?php foreach ($stories as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td>
                                <img src="public/images/<?= htmlspecialchars($item['image']) ?>" alt="img" class="story-img-thumb">
                            </td>
                            <td class="fw-bold text-start"><?= htmlspecialchars($item['title']) ?></td>
                            <td class="text-danger fw-bold"><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td class="text-start">
                                <small class="text-muted"><?= mb_strimwidth($item['description'], 0, 80, "...") ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark shadow-sm px-3 py-2">
                                    <i class="fas fa-tag me-1"></i>
                                    <?= htmlspecialchars($item['category_name'] ?? 'Chưa phân loại') ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="index.php?controller=story&action=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="index.php?controller=story&action=delete&id=<?= $item['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa truyện này không?')">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted italic">
                                Không tìm thấy truyện nào phù hợp với yêu cầu.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>