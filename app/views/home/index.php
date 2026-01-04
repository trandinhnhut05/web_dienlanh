<?php
// $products, $posts được truyền từ controller
?>

<section class="hero">
  <div class="container hero__grid">
    <div class="slider" data-slider>
      <div class="slider__track" data-track>
        <div class="slide">
          <div class="slide__bg">
            <div class="slide__text">
              <h1>Sang trọng & Đẳng cấp</h1>
              <p>Ưu đãi cực sốc cho thiết bị điện lạnh chính hãng.</p>
              <div class="slide__cta">
                <a class="btn btn--primary" href="#">Mua ngay</a>
                <a class="btn btn--ghost" href="#">Xem khuyến mãi</a>
              </div>
              <div class="perk">
                <div class="perk__item"><b>Quà tặng</b><span class="muted">Giá trị</span></div>
                <div class="perk__item"><b>Bảo hành</b><span class="muted">Chính hãng</span></div>
                <div class="perk__item"><b>Trả góp</b><span class="muted">0%</span></div>
              </div>
            </div>
          </div>
        </div>

        <div class="slide">
          <div class="slide__bg slide__bg--alt">
            <div class="slide__text">
              <h1>Giảm đến 50%</h1>
              <p>Deal hot bùng nổ • Freeship • Hỗ trợ lắp đặt.</p>
              <div class="slide__cta">
                <a class="btn btn--primary" href="#">Xem tất cả</a>
                <a class="btn btn--ghost" href="#">Đặt lịch sửa</a>
              </div>
            </div>
          </div>
        </div>

        <div class="slide">
          <div class="slide__bg slide__bg--alt2">
            <div class="slide__text">
              <h1>Tháng thương hiệu</h1>
              <p>Daikin • Panasonic • LG • Samsung • Toshiba...</p>
              <div class="slide__cta">
                <a class="btn btn--primary" href="#">Khám phá</a>
                <a class="btn btn--ghost" href="#">Tư vấn</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button class="slider__btn slider__btn--prev" data-prev aria-label="Prev">‹</button>
      <button class="slider__btn slider__btn--next" data-next aria-label="Next">›</button>

      <div class="slider__dots" data-dots></div>
    </div>

    <aside class="heroSide">
      <div class="card card--mini">
        <div class="miniRow">
          <div class="miniIcon">🚚</div>
          <div><b>Giao hỏa tốc</b><div class="muted">Nội thành trong 4h</div></div>
        </div>
        <div class="miniRow">
          <div class="miniIcon">🔁</div>
          <div><b>Đổi trả miễn phí</b><div class="muted">Trong 30 ngày</div></div>
        </div>
        <div class="miniRow">
          <div class="miniIcon">🛠️</div>
          <div><b>Hỗ trợ 24/7</b><div class="muted">Tư vấn & sửa chữa</div></div>
        </div>
        <div class="miniRow">
          <div class="miniIcon">⚡</div>
          <div><b>Deal hot bùng nổ</b><div class="muted">Flash sale giảm sâu</div></div>
        </div>
      </div>

      <div class="card promo">
        <div class="promo__title">Mã giảm giá</div>
        <div class="couponGrid">
          <div class="coupon"><b>EGA15</b><span>Giảm 15% đơn từ 500k</span></div>
          <div class="coupon"><b>EGA30</b><span>Giảm 30% đơn từ 1500k</span></div>
          <div class="coupon"><b>FSHIP</b><span>Miễn phí vận chuyển</span></div>
          <div class="coupon coupon--primary"><b>EGA50</b><span>Giảm đến 50%</span></div>
        </div>
      </div>
    </aside>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <h2>Danh mục sản phẩm</h2>
      <a class="link" href="#">Xem tất cả →</a>
    </div>

    <div class="cats">
      <a class="cat" href="#"><div class="cat__img">❄️</div><div class="cat__name">Thiết bị điện lạnh</div></a>
      <a class="cat" href="#"><div class="cat__img">🧺</div><div class="cat__name">Máy giặt</div></a>
      <a class="cat" href="#"><div class="cat__img">🧊</div><div class="cat__name">Tủ lạnh</div></a>
      <a class="cat" href="#"><div class="cat__img">🔥</div><div class="cat__name">Bình nóng lạnh</div></a>
      <a class="cat" href="#"><div class="cat__img">🧹</div><div class="cat__name">Gia dụng</div></a>
      <a class="cat" href="#"><div class="cat__img">📺</div><div class="cat__name">TV - Giải trí</div></a>
      <a class="cat" href="#"><div class="cat__img">🧰</div><div class="cat__name">Sửa chữa</div></a>
    </div>
  </div>
</section>

<section class="section section--gray">
  <div class="container">
    <div class="section__head">
      <h2>Gợi ý cho bạn</h2>
      <div class="tabs">
        <button class="tab is-active" type="button">Điện lạnh</button>
        <button class="tab" type="button">Smart TV</button>
        <button class="tab" type="button">Gia dụng</button>
      </div>
    </div>

    <div class="grid">
      <?php foreach ($products as $p): ?>
        <div class="product">
          <div class="product__img">
            <img src="<?= htmlspecialchars($p['img']) ?>" alt="">
            <span class="product__tag"><?= htmlspecialchars($p['tag']) ?></span>
          </div>
          <div class="product__body">
            <a class="product__name" href="#"><?= htmlspecialchars($p['name']) ?></a>
            <div class="priceRow">
              <span class="price"><?= number_format($p['price'], 0, ',', '.') ?>đ</span>
              <span class="old"><?= number_format($p['old_price'], 0, ',', '.') ?>đ</span>
            </div>
            <div class="product__actions">
              <button class="btn btn--primary btn--sm" type="button">Thêm vào giỏ</button>
              <button class="btn btn--icon btn--sm" type="button" title="Yêu thích">❤</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="banners">
      <div class="banner banner--a">
        <div>
          <b>Trả góp 0%</b>
          <div class="muted">Nhận ưu đãi ngay</div>
        </div>
        <span class="banner__pill">Xem</span>
      </div>
      <div class="banner banner--b">
        <div>
          <b>Khách hàng mới</b>
          <div class="muted">Giảm thêm 1%</div>
        </div>
        <span class="banner__pill">Nhận</span>
      </div>
      <div class="banner banner--c">
        <div>
          <b>Vệ sinh máy lạnh</b>
          <div class="muted">Đặt lịch trong 30s</div>
        </div>
        <span class="banner__pill">Đặt</span>
      </div>
      <div class="banner banner--d">
        <div>
          <b>Freeship</b>
          <div class="muted">Đơn từ 200k</div>
        </div>
        <span class="banner__pill">Dùng</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <h2>Nhãn hiệu tin dùng</h2>
      <a class="link" href="#">Xem tất cả →</a>
    </div>

    <div class="brands">
      <div class="brand">DAIKIN</div>
      <div class="brand">PANASONIC</div>
      <div class="brand">LG</div>
      <div class="brand">SAMSUNG</div>
      <div class="brand">TOSHIBA</div>
      <div class="brand">AQUA</div>
      <div class="brand">SHARP</div>
      <div class="brand">ARISTON</div>
      <div class="brand">ELECTROLUX</div>
      <div class="brand">CASPER</div>
    </div>
  </div>
</section>

<section class="section section--gray">
  <div class="container">
    <div class="section__head">
      <h2>Bảng tin khuyến mãi</h2>
      <a class="link" href="#">Xem tất cả →</a>
    </div>

    <div class="posts">
      <?php foreach ($posts as $post): ?>
        <article class="post">
          <div class="post__img">
            <img src="<?= htmlspecialchars($post['img']) ?>" alt="">
          </div>
          <div class="post__body">
            <h3 class="post__title"><?= htmlspecialchars($post['title']) ?></h3>
            <p class="post__excerpt"><?= htmlspecialchars($post['excerpt']) ?></p>
            <div class="post__foot">
              <span class="muted">📅 <?= htmlspecialchars($post['date']) ?></span>
              <a class="btn btn--ghost btn--sm" href="#">Xem chi tiết</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
