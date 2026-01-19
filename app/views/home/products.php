<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
    /* Tông màu đồng bộ với phong cách Trung Hoa */
    :root {
        --primary-gold: #D4AF37;
        --deep-red: #8B0000;
    }

    body { background-color: #f8f5f0; }

    .products-header {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/Webtruyentranh/public/images/bg-products.jpg');
        background-size: cover;
        background-position: center;
        padding: 60px 0;
        color: var(--primary-gold);
        text-align: center;
        margin-bottom: 40px;
        border-bottom: 3px solid var(--primary-gold);
    }

    .comic-card {
        border: none;
        background: white;
        transition: 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .comic-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .comic-img-wrapper {
        position: relative;
        width: 100%;
        padding-top: 140%; /* Tỉ lệ bìa truyện dọc */
        overflow: hidden;
    }

    .comic-img {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover;
    }

    .comic-title {
        font-weight: bold;
        color: #333;
        text-decoration: none;
        height: 2.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        margin: 10px 0;
    }

    .comic-price {
        color: var(--deep-red);
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .btn-buy {
        background-color: var(--primary-gold);
        color: #000;
        font-weight: bold;
        border-radius: 0;
        transition: 0.3s;
    }

    .btn-buy:hover {
        background-color: #b8962d;
        color: #fff;
    }
</style>

<header class="products-header">
    <div class="container">
        <h1 class="display-4 fw-bold text-uppercase">Tàng Kinh Các</h1>
        <p class="lead text-white">Lựa chọn những bộ truyện tinh hoa nhất từ khắp thế gian</p>
    </div>
</header>

<div class="container mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form action="index.php" method="GET" class="d-flex shadow-sm">
                <input type="hidden" name="controller" value="story">
                <input type="hidden" name="action" value="list">
                
                <input type="text" name="keyword" class="form-control rounded-0" 
                       placeholder="Nhập tên truyện cần tìm..." 
                       value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
                
                <button type="submit" class="btn btn-gold rounded-0 px-4">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        <?php if (!empty($stories)): ?>
            <?php foreach ($stories as $story): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card comic-card shadow-sm">
                        <div class="comic-img-wrapper">
                            <a href="index.php?controller=story&action=detail&id=<?= $story['id'] ?>">
                                <img src="/Webtruyentranh/public/images/<?= $story['image'] ?>" class="comic-img" alt="<?= $story['title'] ?>">
                            </a>
                        </div>
                        
                        <div class="card-body text-center d-flex flex-column">
                            <a href="index.php?controller=story&action=detail&id=<?= $story['id'] ?>" class="comic-title">
                                <?= htmlspecialchars($story['title']) ?>
                            </a>
                            <p class="comic-price"><?= number_format($story['price'], 0, ',', '.') ?>đ</p>
                            
                            <div class="mt-auto">
                                <a href="index.php?controller=cart&action=add&id=<?= $story['id'] ?>" class="btn btn-buy w-100 py-2">
                                    <i class="fas fa-cart-plus me-2"></i>MUA NGAY
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-book-open fa-3x mb-3 text-muted"></i>
                <p class="fs-4 text-muted">Hiện chưa có tác phẩm nào trong kho.</p>
                <a href="index.php" class="btn btn-outline-dark">Quay lại trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>