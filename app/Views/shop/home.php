<?php
/** @var array $sports */
/** @var array $featured */
/** @var array $newArrivals */
$formatPrice = function($p) { return number_format((int)$p, 0, ',', '.') . ' ₫'; };
?>
<!-- Hero Section -->
<section class="hero-section" aria-label="Banner nổi bật" aria-roledescription="băng chuyền">
    <div class="hero-slide is-active" role="group" aria-label="1 / 5" style="background-image:linear-gradient(135deg,rgba(0,0,0,.75),rgba(0,0,0,.35)),url('https://i.pinimg.com/1200x/27/64/68/276468ac7bc7e6b5f2459a499104a478.jpg'),url('/assets/images/sports/poster_chaybo.jpg');">
        <div class="hero-content">
            <h1 class="hero-title">Trang bị cho<br>chiến thắng</h1>
            <p class="hero-subtitle">Đồ thể thao chính hãng — Cầu lông, Bóng đá, Bóng rổ, Chạy bộ & Fitness</p>
            <a href="/search?q=" class="btn btn-outline hero-link">Khám phá ngay</a>
        </div>
    </div>
    <div class="hero-slide hero-slide--video" role="group" aria-label="2 / 5" aria-hidden="true" inert style="background-image:linear-gradient(135deg,rgba(0,0,0,.8),rgba(0,0,0,.35)),url('/assets/images/sports/poster_bongda.jpg');">
        <video class="hero-video" muted playsinline preload="metadata" aria-hidden="true">
            <source src="/assets/videos/bong-da.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h2 class="hero-title">Bứt phá<br>trên sân cỏ</h2>
            <p class="hero-subtitle">Sẵn sàng cho từng trận đấu với đồ bóng đá yêu thích.</p>
            <a href="/sports/bong-da" class="btn btn-outline hero-link">Khám phá bóng đá</a>
        </div>
    </div>
    <div class="hero-slide" role="group" aria-label="3 / 5" aria-hidden="true" inert style="background-image:linear-gradient(135deg,rgba(0,0,0,.8),rgba(0,0,0,.35)),url('/assets/images/sports/poster_caulong.jpg');">
        <div class="hero-content">
            <h2 class="hero-title">Làm chủ<br>từng đường cầu</h2>
            <p class="hero-subtitle">Khám phá trang bị cầu lông cho mỗi buổi tập và trận đấu.</p>
            <a href="/sports/cau-long" class="btn btn-outline hero-link">Khám phá cầu lông</a>
        </div>
    </div>
    <div class="hero-slide hero-slide--video" role="group" aria-label="4 / 5" aria-hidden="true" inert style="background-image:linear-gradient(135deg,rgba(0,0,0,.8),rgba(0,0,0,.35)),url('/assets/images/sports/poster_bongro.jpg');">
        <video class="hero-video" muted playsinline preload="metadata" aria-hidden="true">
            <source src="/assets/videos/bong-ro.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h2 class="hero-title">Bứt tốc<br>trên sân bóng rổ</h2>
            <p class="hero-subtitle">Khám phá trang bị cho những giờ phút trên sân bóng rổ.</p>
            <a href="/sports/bong-ro" class="btn btn-outline hero-link">Khám phá bóng rổ</a>
        </div>
    </div>
    <div class="hero-slide hero-slide--video" role="group" aria-label="5 / 5" aria-hidden="true" inert style="background-image:linear-gradient(135deg,rgba(0,0,0,.8),rgba(0,0,0,.35)),url('/assets/images/sports/poster_chaybo.jpg');">
        <video class="hero-video" muted playsinline preload="metadata" aria-hidden="true">
            <source src="/assets/videos/chay-bo.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h2 class="hero-title">Sẵn sàng<br>cho mỗi bước chạy</h2>
            <p class="hero-subtitle">Tìm trang bị đồng hành cùng bạn trên mỗi cung đường.</p>
            <a href="/sports/chay-bo-fitness" class="btn btn-outline hero-link">Khám phá chạy bộ</a>
        </div>
    </div>
    <div class="hero-controls" hidden>
        <button type="button" class="hero-arrow hero-prev" aria-label="Banner trước">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7" /></svg>
        </button>
        <button type="button" class="hero-arrow hero-next" aria-label="Banner tiếp theo">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
        </button>
        <div class="hero-dots" aria-label="Chọn banner">
            <button type="button" class="hero-dot is-active" aria-label="Banner 1" aria-current="true"></button>
            <button type="button" class="hero-dot" aria-label="Banner 2"></button>
            <button type="button" class="hero-dot" aria-label="Banner 3"></button>
            <button type="button" class="hero-dot" aria-label="Banner 4"></button>
            <button type="button" class="hero-dot" aria-label="Banner 5"></button>
        </div>
    </div>
</section>

<div class="container">
    <!-- Shop by Sport -->
    <section class="section">
        <h2 class="section-title">Mua theo môn thể thao</h2>
        <div class="sport-grid">
            <?php
            $sportImages = [
                'cau-long' => 'poster_caulong.jpg',
                'bong-da' => 'poster_bongda.jpg',
                'bong-ro' => 'poster_bongro.jpg',
                'chay-bo-fitness' => 'poster_chaybo.jpg',
            ];
            ?>
            <?php foreach ($sports as $sport): ?>
            <a href="/sports/<?= htmlspecialchars($sport['slug']) ?>" class="sport-card">
                <?php if (isset($sportImages[$sport['slug']])): ?>
                    <img src="/assets/images/sports/<?= htmlspecialchars($sportImages[$sport['slug']]) ?>" alt="" loading="lazy">
                <?php else: ?>
                    <div class="sport-card-placeholder" aria-hidden="true">🏅</div>
                <?php endif; ?>
                <div class="sport-card-overlay">
                    <span class="sport-card-name"><?= htmlspecialchars($sport['name']) ?></span>
                    <span class="btn btn-outline">Xem ngay</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if (!empty($brands)): ?>
    <section class="section" aria-labelledby="brands-title">
        <h2 class="section-title" id="brands-title">Thương hiệu nổi bật</h2>
        <div class="brand-grid">
            <?php foreach ($brands as $brand): ?>
                <div class="brand-card">
                    <?php if (!empty($brand['logo_path'])): ?>
                        <img src="/<?= htmlspecialchars(ltrim($brand['logo_path'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                             alt="" loading="lazy" onerror="this.hidden=true">
                    <?php endif; ?>
                    <span><?= htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Featured Products -->
    <?php if (!empty($featured)): ?>
    <section class="section">
        <h2 class="section-title">Sản phẩm nổi bật</h2>
        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
            <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="product-card">
                <div class="product-card-image">
                    <?php if ($product['primary_image']): ?>
                        <img src="/<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['primary_image_alt'] ?? $product['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:64px;color:var(--color-hairline);">📦</div>
                    <?php endif; ?>
                    <span class="product-card-badge">Nổi bật</span>
                </div>
                <div class="product-card-info">
                    <?php if (!empty($product['brand_name'])): ?>
                        <div class="product-card-category"><?= htmlspecialchars($product['brand_name']) ?></div>
                    <?php endif; ?>
                    <div class="product-card-name"><?= htmlspecialchars($product['name']) ?></div>
                    <div class="product-card-price">
                        <?php if (!empty($product['has_sale']) && $product['has_sale']): ?>
                            <span class="price-sale"><?= $formatPrice($product['min_effective_price']) ?></span>
                            <span class="price-original"><?= $formatPrice($product['max_price']) ?></span>
                        <?php else: ?>
                            <?= $formatPrice($product['min_effective_price'] ?? 0) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- New Arrivals -->
    <?php if (!empty($newArrivals)): ?>
    <section class="section">
        <h2 class="section-title">Mới nhất</h2>
        <div class="product-grid">
            <?php foreach (array_slice($newArrivals, 0, 6) as $product): ?>
            <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="product-card">
                <div class="product-card-image">
                    <?php if ($product['primary_image']): ?>
                        <img src="/<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:64px;color:var(--color-hairline);">📦</div>
                    <?php endif; ?>
                </div>
                <div class="product-card-info">
                    <?php if (!empty($product['brand_name'])): ?>
                        <div class="product-card-category"><?= htmlspecialchars($product['brand_name']) ?></div>
                    <?php endif; ?>
                    <div class="product-card-name"><?= htmlspecialchars($product['name']) ?></div>
                    <div class="product-card-price">
                        <?php if (!empty($product['has_sale']) && $product['has_sale']): ?>
                            <span class="price-sale"><?= $formatPrice($product['min_effective_price']) ?></span>
                            <span class="price-original"><?= $formatPrice($product['max_price']) ?></span>
                        <?php else: ?>
                            <?= $formatPrice($product['min_effective_price'] ?? 0) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

