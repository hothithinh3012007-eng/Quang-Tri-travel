<section class="banner">
    <img
        src="public/images/du-lich-thanh-co-quang-tri-noi-mau-xuong-hoa-vao-dat-me-phan-van-travel-2.webp"
        alt="Quảng Trị mảnh đất anh hùng"
        class="banner-img"
    >
    <h1 class="banner-title">Quảng Trị mảnh đất anh hùng</h1>
</section>

<section class="section featured-places" id="featured-places">
    <div class="section-header">
        <div>
            <p class="eyebrow">KHÁM PHÁ QUẢNG TRỊ</p>
            <h2>Địa điểm nổi bật</h2>
        </div>
        <a href="<?= e(url('/locations')) ?>">Xem thêm</a>
    </div>

    <div class="cards">
        <article class="card">
            <img
                src="public/images/du-lich-thanh-co-quang-tri-noi-mau-xuong-hoa-vao-dat-me-phan-van-travel-2.webp"
                alt="Thành cổ Quảng Trị"
            >
            <div class="card-body">
                <h3>Thành cổ Quảng Trị</h3>
                <p>Di tích lịch sử ghi dấu những sự kiện quan trọng trong cuộc kháng chiến năm 1972.</p>
            </div>
        </article>

        <article class="card">
            <img src="public/images/images.jpg" alt="Địa đạo Vịnh Mốc">
            <div class="card-body">
                <h3>Địa đạo Vịnh Mốc</h3>
                <p>Hệ thống địa đạo gắn với cuộc sống và tinh thần kiên cường của người dân Vĩnh Linh.</p>
            </div>
        </article>

        <article class="card">
            <img src="public/images/images%20%283%29.jpg" alt="Di tích sân bay Tà Cơn">
            <div class="card-body">
                <h3>Di tích sân bay Tà Cơn</h3>
                <p>Di tích lịch sử tại Hướng Hóa, gắn liền với chiến trường Khe Sanh.</p>
            </div>
        </article>
    </div>
</section>

<?php
$anh = [
    'du-lich-thanh-co-quang-tri-noi-mau-xuong-hoa-vao-dat-me-phan-van-travel-2.webp',
    'images (1).jpg',
    'images (2).jpg',
    'images (3).jpg',
    'images.jpg',
    'nha-tu-lao-bao-dia-nguc-tran-gian-khamphadisan-4.jpg'
];

function layAnh($tenTour, $anh) {
    if ($tenTour == 'Thành cổ Quảng Trị') {
        return asset('images/' . $anh[0]);
    }

    if ($tenTour == 'Địa đạo Vịnh Mốc') {
        return asset('images/' . $anh[4]);
    }

    if ($tenTour == 'Cầu Hiền Lương - Sông Bến Hải') {
        return asset('images/' . $anh[1]);
    }

    if ($tenTour == 'Khe Sanh') {
        return asset('images/' . $anh[2]);
    }

    if ($tenTour == 'Di tích sân bay Tà Cơn') {
        return asset('images/' . $anh[3]);
    }

    if ($tenTour == 'Nhà tù Lao Bảo') {
        return asset('images/' . $anh[5]);
    }

    return asset('images/' . $anh[0]);
}
?>

<?php if ($searchQuery !== ''): ?>
<section class="section search-results">
    <h2>Kết quả tìm kiếm: <?= e($searchQuery) ?></h2>
    <div class="cards">
        <?php foreach ($searchResults as $result): ?>
        <article class="card">
            <img src="<?= e(layAnh($result['tour_name'], $anh)) ?>" alt="<?= e($result['tour_name']) ?>">
            <div class="card-body">
                <h3><?= e($result['tour_name']) ?></h3>
                <p>Địa điểm: <?= e($result['location']) ?></p>
                <p class="price">
                    Giá:
                    <?= $result['price']
                        ? number_format($result['price'], 0, ',', '.') . 'đ'
                        : 'Liên hệ' ?>
                </p>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php if (empty($searchResults)): ?>
        <p>Không tìm thấy tour phù hợp.</p>
    <?php endif; ?>
</section>
<?php else: ?>
<section class="section featured-tours" id="featured-tours">
    <div class="section-header">
        <h2>Những tour nổi bật</h2>
        <a href="#featured-tours">Xem thêm</a>
    </div>
    <div class="cards">
        <?php foreach ($featuredTours as $tour): ?>
        <article class="card">
            <img src="<?= e(layAnh($tour['tour_name'], $anh)) ?>" alt="<?= e($tour['tour_name']) ?>">
            <div class="card-body">
                <h3><?= e($tour['tour_name']) ?></h3>
                <p>Địa chỉ: <?= e($tour['location']) ?></p>
                <p class="price">
                    Giá:
                    <?= $tour['price']
                        ? number_format($tour['price'], 0, ',', '.') . 'đ'
                        : 'Liên hệ' ?>
                </p>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
