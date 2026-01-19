<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
    .detail-container { background: #fdfcf0; padding: 50px 0; min-height: 80vh; }
    .book-cover { box-shadow: 0 15px 35px rgba(0,0,0,0.2); border: 8px solid #fff; border-radius: 4px; transition: 0.3s; }
    .book-cover:hover { transform: scale(1.02); }
    .price-tag { color: #8B0000; font-size: 2rem; font-weight: bold; font-family: 'Georgia', serif; }
    .btn-buy { background: #D4AF37; color: #000; font-weight: bold; padding: 12px 40px; border-radius: 0; border: none; }
    .btn-buy:hover { background: #b8962d; color: #fff; }
    .category-badge { background: #eee; color: #555; padding: 5px 15px; font-size: 0.9rem; border-left: 3px solid #D4AF37; }
    
    /* CSS cho phần đánh giá */
    .review-avatar { width: 50px; height: 50px; background: #D4AF37; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; font-size: 1.2rem; }
    .star-rating { color: #ffc107; font-size: 0.9rem; }
    .review-item { border-bottom: 1px solid #e0e0e0; padding-bottom: 20px; margin-bottom: 20px; }
    .avg-rating-box { color: #ffc107; font-size: 1.1rem; }
</style>

<div class="detail-container">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-dark">Trang chủ</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($story['title']) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-md-4">
                <img src="/Webtruyentranh/public/images/<?= $story['image'] ?>" 
                     class="img-fluid book-cover w-100" alt="<?= htmlspecialchars($story['title']) ?>">
            </div>

            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-1" style="font-family: serif; color: #333;">
                    <?= htmlspecialchars($story['title']) ?>
                </h1>

                <div class="avg-rating-box mb-3 d-flex align-items-center">
                    <?php if (isset($ratingStats) && $ratingStats['total_reviews'] > 0): ?>
                        <div class="me-2">
                            <?php 
                            $avg = round($ratingStats['avg_rating'], 1);
                            for($i=1; $i<=5; $i++) {
                                if ($i <= $avg) echo '<i class="fas fa-star"></i>';
                                elseif ($i - 0.5 <= $avg) echo '<i class="fas fa-star-half-alt"></i>';
                                else echo '<i class="far fa-star"></i>';
                            }
                            ?>
                        </div>
                        <span class="text-dark fw-bold me-1"><?= $avg ?>/5</span>
                        <span class="text-muted small">(<?= $ratingStats['total_reviews'] ?> đánh giá)</span>
                    <?php else: ?>
                        <span class="text-muted small"><i class="far fa-star me-1"></i>Chưa có đánh giá</span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-4">
                    <span class="category-badge">
                        <i class="fas fa-tags me-1"></i> Thể loại: <?= htmlspecialchars($story['category_name'] ?? 'Đang cập nhật') ?>
                    </span>
                </div>

                <div class="price-tag mb-4">
                    <?= number_format($story['price'], 0, ',', '.') ?> VNĐ
                </div>

                <div class="mb-5 text-muted lh-lg" style="font-size: 1.1rem; text-align: justify;">
                    <h5 class="text-dark fw-bold border-bottom pb-2 mb-3">Tóm tắt nội dung</h5>
                    <?= nl2br(htmlspecialchars($story['description'] ?? 'Nội dung bộ truyện đang được cập nhật.')) ?>
                </div>

                <div class="d-flex gap-3 mb-5">
                    <a href="index.php?controller=cart&action=add&id=<?= $story['id'] ?>" class="btn btn-buy btn-lg shadow">
                        <i class="fas fa-cart-plus me-2"></i> THÊM VÀO GIỎ HÀNG
                    </a>
                    <button class="btn btn-outline-secondary btn-lg rounded-0">
                        <i class="far fa-heart"></i> Yêu thích
                    </button>
                </div>

                <hr class="my-5">

                <div id="reviews-section">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-comments me-2"></i>Đánh giá từ bạn đọc</h4>

                    <?php if(isset($_SESSION['user'])): ?>
                        <div class="card border-0 shadow-sm mb-5" style="background: #f8f9fa;">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3">Gửi đánh giá của bạn</h6>
                                <form action="index.php?controller=review&action=submit" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $story['id'] ?>">
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Chọn số sao:</label>
                                            <select name="rating" class="form-select border-0 shadow-sm">
                                                <option value="5">⭐⭐⭐⭐⭐ (Tuyệt vời)</option>
                                                <option value="4">⭐⭐⭐⭐ (Rất tốt)</option>
                                                <option value="3">⭐⭐⭐ (Bình thường)</option>
                                                <option value="2">⭐⭐ (Tạm được)</option>
                                                <option value="1">⭐ (Không hay)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="comment" class="form-control border-0 shadow-sm" rows="3" placeholder="Chia sẻ cảm nhận của bạn..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-dark px-4 rounded-0">GỬI ĐÁNH GIÁ</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light border shadow-sm mb-5">
                            <i class="fas fa-info-circle me-2"></i> Vui lòng <a href="index.php?controller=auth&action=login" class="fw-bold text-dark">đăng nhập</a> để bình luận và đánh giá bộ truyện này.
                        </div>
                    <?php endif; ?>

                    <div class="review-list">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach ($reviews as $rev): ?>
                                <div class="review-item d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="review-avatar">
                                            <?= strtoupper(substr($rev['fullname'], 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div class="ms-3 flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($rev['fullname']) ?></span>
                                            <small class="text-muted"><?= date('d/m/Y', strtotime($rev['created_at'])) ?></small>
                                        </div>
                                        <div class="star-rating mb-2">
                                            <?php 
                                            for($i=1; $i<=5; $i++) {
                                                echo ($i <= $rev['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                            }
                                            ?>
                                        </div>
                                        <p class="text-secondary lh-base mb-0">
                                            <?= nl2br(htmlspecialchars($rev['comment'])) ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-feather fa-3x text-light mb-3"></i>
                                <p class="text-muted">Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>