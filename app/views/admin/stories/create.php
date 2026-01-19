<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Thêm truyện mới</h4>
        </div>
        <div class="card-body">
            <form action="index.php?controller=story&action=store" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên truyện</label>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tên truyện..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mô tả</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="Nhập nội dung tóm tắt..."></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Giá bán (VNĐ)</label>
                            <input type="number" name="price" class="form-control" value="0" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Danh mục truyện</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>">
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ảnh bìa</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-end">
                    <a href="index.php?controller=story&action=index" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-success">Lưu truyện</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>