<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
    :root {
        --primary-gold: #D4AF37;
        --deep-red: #8B0000;
        --dark-bg: #121212;
    }

    body { background-color: #f4f1ea; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    /* ===== HERO SECTION ===== */
    .hero { 
        position: relative; 
        height: 80vh; 
        clip-path: polygon(0 0, 100% 0, 100% 90%, 50% 100%, 0 90%);
    }
    .hero-video { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6); }
    .hero-overlay { 
        position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(18,18,18,0.9));
        display: flex; align-items: center; justify-content: center;
    }
    .hero-content h1 { 
        font-family: 'Times New Roman', serif; 
        letter-spacing: 5px; 
        color: var(--primary-gold);
        text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    }

    /* ===== CATEGORY BOXES ===== */
    .category-link { text-decoration: none; color: inherit; }
    .category-box {
        background: white;
        border: 1px solid var(--primary-gold);
        padding: 20px;
        transition: 0.4s;
    }
    /* Hiệu ứng khi rê chuột hoặc khi thể loại đang được chọn */
    .category-box:hover, .category-box.active {
        background: var(--deep-red);
        color: var(--primary-gold) !important;
        transform: translateY(-5px);
    }

    /* ===== COMIC GRID ===== */
    .section-title {
        border-bottom: 2px solid var(--primary-gold);
        display: inline-block;
        padding-bottom: 5px;
        color: var(--deep-red);
        font-family: serif;
    }
    .comic-card {
        background: white;
        padding: 10px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: 0.3s;
    }
    .comic-img-wrapper {
        width: 100%; padding-top: 140%;
        position: relative; overflow: hidden;
    }
    .comic-img {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover; border: 1px solid #eee;
    }
    .comic-title {
        font-weight: bold; color: #333;
        display: block; height: 2.8em; overflow: hidden;
    }
    .comic-price { color: var(--deep-red); font-size: 1.1rem; font-weight: 700; }
    .btn-gold {
        background: var(--primary-gold); color: black;
        font-weight: bold; border-radius: 0; padding: 10px 30px;
    }
</style>

<section class="hero shadow-lg">
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="/Webtruyentranh/public/videos/bia.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay">
        <div class="hero-content text-center">
            <h1 class="display-2 fw-bold mb-0">THÁNH ĐỊA TRUYỆN TRANH</h1>
            <p class="text-white fs-4 mb-4" style="letter-spacing: 2px;">TINH HOA VĂN HÓA TRUNG HOA</p>
            <a href="index.php" class="btn btn-gold btn-lg">XEM TẤT CẢ TRUYỆN</a>
        </div>
    </div>
</section>

<div class="container my-5 pt-4">
    <div class="row g-4 text-center">
        <?php 
            // Lấy ID hiện tại từ URL để đánh dấu nút đang chọn
            $current_cat = $_GET['category_id'] ?? ''; 
        ?>
        <div class="col-6 col-md-3">
            <a href="index.php?category_id=1#collection" class="category-link">
                <div class="category-box <?= ($current_cat == '1') ? 'active' : '' ?>">
                    <h5 class="mb-0">🗡️ TIÊN HIỆP</h5>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="index.php?category_id=2#collection" class="category-link">
                <div class="category-box <?= ($current_cat == '2') ? 'active' : '' ?>">
                    <h5 class="mb-0">💖 NGÔN TÌNH</h5>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="index.php?category_id=3#collection" class="category-link">
                <div class="category-box <?= ($current_cat == '3') ? 'active' : '' ?>">
                    <h5 class="mb-0">🔥 HUYỀN HUYỄN</h5>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="index.php?category_id=4#collection" class="category-link">
                <div class="category-box <?= ($current_cat == '4') ? 'active' : '' ?>">
                    <h5 class="mb-0">⚔️ KIẾM HIỆP</h5>
                </div>
            </a>
        </div>
    </div>
</div>

<section class="container mb-5" id="collection">
    <div class="mb-5 text-center">
        <h2 class="section-title fw-bold">
            <?php 
                if($current_cat == '1') echo "TRUYỆN TIÊN HIỆP";
                elseif($current_cat == '2') echo "TRUYỆN NGÔN TÌNH";
                elseif($current_cat == '3') echo "TRUYỆN HUYỀN HUYỄN";
                elseif($current_cat == '4') echo "TRUYỆN KIẾM HIỆP";
                else echo "DANH TÁC TRUYỆN TRANH";
            ?>
        </h2>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
        <?php if (!empty($stories)): ?>
            <?php foreach ($stories as $story): ?>
                <div class="col">
                    <div class="comic-card h-100 shadow-sm border-0">
                        <div class="comic-img-wrapper">
                            <a href="index.php?controller=story&action=detail&id=<?= $story['id'] ?>">
                                <img src="/Webtruyentranh/public/images/<?= $story['image'] ?>" class="comic-img" alt="<?= $story['title'] ?>">
                            </a>
                        </div>
                        <div class="card-body text-center p-3">
                            <a href="index.php?controller=story&action=detail&id=<?= $story['id'] ?>" class="comic-title text-decoration-none">
                                <?= htmlspecialchars($story['title']) ?>
                            </a>
                            <div class="comic-price mb-3"><?= number_format($story['price'], 0, ',', '.') ?>đ</div>
                            
                            <a href="index.php?controller=cart&action=add&id=<?= $story['id'] ?>" class="btn btn-sm btn-outline-dark w-100 rounded-0">
                                <i class="fas fa-cart-plus me-1"></i> MUA NGAY
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <p class="fs-5">Chưa có tác phẩm nào thuộc thể loại này.</p>
                <a href="index.php" class="btn btn-outline-primary">Quay lại xem tất cả</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>