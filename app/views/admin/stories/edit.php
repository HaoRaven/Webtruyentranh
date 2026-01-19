<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">📝 Chỉnh sửa truyện</h4>
        </div>
        <div class="card-body">
            <form action="index.php?controller=story&action=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $story['id'] ?>">

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên truyện</label>
                            <input type="text" name="title" class="form-control" value="<?= $story['title'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mô tả</label>
                            <textarea name="description" class="form-control" rows="5"><?= $story['description'] ?></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Giá bán (VNĐ)</label>
                            <input type="number" name="price" class="form-control" value="<?= $story['price'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Danh mục</label>
                            <select name="category_id" class="form-select">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $story['category_id'] ? 'selected' : '' ?>>
                                        <?= $cat['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ảnh hiện tại</label><br>
                            <img src="public/images/<?= $story['image'] ?>" width="100" class="mb-2 img-thumbnail">
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Để trống nếu không muốn đổi ảnh</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-end">
                    <a href="index.php?controller=story&action=index" class="btn btn-secondary">Quay lại</a>
                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>