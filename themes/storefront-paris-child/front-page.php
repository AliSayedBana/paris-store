<?php
/**
 * Paris Store - Front Page Template v3.2
 * تحديث شريط الأقسام السريعة والبطاقات والفلاتر وشريط المزايا السفلي
 */
defined('ABSPATH') || exit;

get_header();

$shop_url = get_permalink(wc_get_page_id('shop'));
$cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0]);

// Determine if visitor explicitly chose a mall (?mall=clothes or ?mall=home) or a category filter
$requested_mall = isset($_GET['mall']) ? sanitize_key(wp_unslash($_GET['mall'])) : '';
$requested_filter = isset($_GET['filter']) ? sanitize_key(wp_unslash($_GET['filter'])) : '';
$has_explicit_mall = in_array($requested_mall, ['clothes', 'home'], true) || !empty($requested_filter);

$home_filters = ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'organization', 'cleaning'];
if ($requested_mall === 'home' || in_array($requested_filter, $home_filters, true)) {
    $current_mall = 'home';
} else {
    $current_mall = 'clothes';
}

$clothes_hero_img = 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900&auto=format&fit=crop&q=80';
$home_hero_img    = 'https://images.unsplash.com/photo-1556911220-bff31c812dba?w=900&auto=format&fit=crop&q=80';
?>

<!-- ===================== 1. HERO SECTION (Balanced Split Portal on Default Landing Only) ===================== -->
<section class="paris-hero-section" id="paris-hero-section" style="<?php echo $has_explicit_mall ? 'display:none;' : ''; ?>">

  <!-- Default Balanced Split Portal (50/50 Clothes vs Home) -->
  <div class="paris-split-hero-grid" id="paris-hero-split">

    <!-- Right Card: Clothes Mall -->
    <a href="<?php echo esc_url(home_url('/?mall=clothes')); ?>" class="paris-split-card split-clothes" data-choose-mall="clothes">
      <img src="<?php echo esc_url($clothes_hero_img); ?>"
           alt="مول باريس للملابس - أناقة الملابس لكل العائلة"
           class="paris-split-bg"
           loading="eager">
      <div class="paris-split-overlay"></div>
      <div class="paris-split-content">
        <span class="paris-split-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path></svg>
          <span>مول باريس للملابس</span>
        </span>
        <h1 class="paris-split-title">أناقتك اليومية..<br>لكل العائلة</h1>
        <p class="paris-split-sub">ملابس رجالية • ملابس نسائية • أطفال</p>
        <span class="paris-split-cta">
          <span>دخول قسم الملابس</span>
          <span class="btn-arrow">&larr;</span>
        </span>
      </div>
    </a>

    <!-- Left Card: Home & Living Mall -->
    <a href="<?php echo esc_url(home_url('/?mall=home')); ?>" class="paris-split-card split-home" data-choose-mall="home">
      <img src="<?php echo esc_url($home_hero_img); ?>"
           alt="مول باريس للأدوات المنزلية - بيتك يستاهل خيارات تجمّله"
           class="paris-split-bg"
           loading="eager">
      <div class="paris-split-overlay"></div>
      <div class="paris-split-content">
        <span class="paris-split-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          <span>مول باريس للأدوات المنزلية</span>
        </span>
        <h2 class="paris-split-title">بيتك يستاهل..<br>خيارات تجمّله</h2>
        <p class="paris-split-sub">أدوات المطبخ • ديكورات • مفروشات • تنظيم</p>
        <span class="paris-split-cta">
          <span>دخول الأدوات المنزلية</span>
          <span class="btn-arrow">&larr;</span>
        </span>
      </div>
    </a>

  </div>

</section>
<!-- ===================== / HERO SECTION ===================== -->

<!-- ===================== 2A. QUICK CATEGORY CARDS (4 Cards - Home Mall) ===================== -->
<section class="paris-quick-cards-section" id="paris-quick-cards-home" style="<?php echo ($has_explicit_mall && $current_mall === 'home') ? '' : 'display:none;'; ?>">
  <div class="paris-quick-cards-grid">

    <!-- Card 1: احتياجات البيت -->
    <a href="<?php echo home_url('/product-category/home/'); ?>" class="quick-card-item" data-quick-filter="home">
      <div class="quick-card-text">
        <strong class="quick-card-title">احتياجات البيت</strong>
        <span class="quick-card-sub">في مكان واحد</span>
      </div>
      <div class="quick-card-icon icon-home">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
          <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
      </div>
    </a>

    <!-- Card 2: مستلزمات مطبخ -->
    <a href="<?php echo home_url('/product-category/home/kitchen/'); ?>" class="quick-card-item" data-quick-filter="kitchen">
      <div class="quick-card-text">
        <strong class="quick-card-title">مستلزمات مطبخ</strong>
        <span class="quick-card-sub">لاستخدام كل يوم</span>
      </div>
      <div class="quick-card-icon icon-kitchen">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#133e29" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </div>
    </a>

    <!-- Card 3: ديكور وتنظيم -->
    <a href="<?php echo home_url('/product-category/home/decor/'); ?>" class="quick-card-item" data-quick-filter="decor">
      <div class="quick-card-text">
        <strong class="quick-card-title">ديكور وتنظيم</strong>
        <span class="quick-card-sub">لمسات لكل ركن</span>
      </div>
      <div class="quick-card-icon icon-decor">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2a5 5 0 0 1 5 5c0 5-5 9-5 9s-5-4-5-9a5 5 0 0 1 5-5z"></path>
          <path d="M7 17l5 5 5-5"></path>
        </svg>
      </div>
    </a>

    <!-- Card 4: سلة سهلة (مع لمسة برتقالي مرجاني) -->
    <a href="javascript:void(0);" class="quick-card-item quick-card-cart paris-open-cart">
      <div class="quick-card-text">
        <strong class="quick-card-title">سلة سهلة</strong>
        <span class="quick-card-sub">اختار طلبك براحتك</span>
      </div>
      <div class="quick-card-icon icon-cart-coral">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#eb6b47" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
      </div>
    </a>

  </div>
</section>

<!-- ===================== 2B. QUICK CATEGORY CARDS (4 Cards - Clothes Mall) ===================== -->
<section class="paris-quick-cards-section" id="paris-quick-cards-clothes" style="<?php echo ($has_explicit_mall && $current_mall === 'clothes') ? '' : 'display:none;'; ?>">
  <div class="paris-quick-cards-grid">

    <!-- Card 1: ملابس رجالية -->
    <a href="<?php echo home_url('/product-category/clothes/men/'); ?>" class="quick-card-item" data-quick-filter="men">
      <div class="quick-card-text">
        <strong class="quick-card-title">ملابس رجالية</strong>
        <span class="quick-card-sub">إطلالة عصرية وأنيقة</span>
      </div>
      <div class="quick-card-icon icon-home">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
        </svg>
      </div>
    </a>

    <!-- Card 2: ملابس نسائية -->
    <a href="<?php echo home_url('/product-category/clothes/women/'); ?>" class="quick-card-item" data-quick-filter="women">
      <div class="quick-card-text">
        <strong class="quick-card-title">ملابس نسائية</strong>
        <span class="quick-card-sub">تشكيلة لكل مناسبة</span>
      </div>
      <div class="quick-card-icon icon-kitchen">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#133e29" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
        </svg>
      </div>
    </a>

    <!-- Card 3: أزياء الأطفال -->
    <a href="<?php echo home_url('/product-category/clothes/kids/'); ?>" class="quick-card-item" data-quick-filter="kids">
      <div class="quick-card-text">
        <strong class="quick-card-title">أزياء الأطفال</strong>
        <span class="quick-card-sub">راحة وألوان مبهجة</span>
      </div>
      <div class="quick-card-icon icon-decor">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
          <line x1="9" y1="9" x2="9.01" y2="9"></line>
          <line x1="15" y1="9" x2="15.01" y2="9"></line>
        </svg>
      </div>
    </a>

    <!-- Card 4: سلة سهلة (مع لمسة برتقالي مرجاني) -->
    <a href="javascript:void(0);" class="quick-card-item quick-card-cart paris-open-cart">
      <div class="quick-card-text">
        <strong class="quick-card-title">سلة سهلة</strong>
        <span class="quick-card-sub">اختار طلبك براحتك</span>
      </div>
      <div class="quick-card-icon icon-cart-coral">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#eb6b47" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
      </div>
    </a>

  </div>
</section>
<!-- ===================== / QUICK CATEGORY CARDS ===================== -->

<!-- ===================== 3. PRODUCTS SECTION ===================== -->
<section class="paris-products-section" id="paris-products-section" style="<?php echo $has_explicit_mall ? '' : 'display:none;'; ?>">

  <!-- Header: Title & Subtitle & All Link -->
  <div class="paris-section-header">
    <div class="paris-section-title-wrap" id="paris-section-title-clothes" style="<?php echo ($current_mall === 'clothes') ? '' : 'display:none;'; ?>">
      <h2 class="paris-section-title">أناقة تليق بك وبكل العائلة.</h2>
      <p class="paris-section-subtitle">تشكيلة مختارة من أرقى الملابس الرجالية والنسائية والأطفال.</p>
    </div>
    <div class="paris-section-title-wrap" id="paris-section-title-home" style="<?php echo ($current_mall === 'home') ? '' : 'display:none;'; ?>">
      <h2 class="paris-section-title">كل ركن في بيتك، له اختيار.</h2>
      <p class="paris-section-subtitle">أدوات منزلية ومستلزمات عملية لحياة يومية أسهل.</p>
    </div>
    <a href="<?php echo $shop_url; ?>" class="paris-section-link">
      <span>تصفح كل المنتجات</span>
      <span class="link-arrow">&larr;</span>
    </a>
  </div>

  <!-- Products Grid (Modern Elegant Cards - 3 Columns Match + Fast AJAX Pagination) -->
  <?php
  $active_cat_slug = !empty($requested_filter) ? $requested_filter : $current_mall;
  $args = [
      'post_type'           => 'product',
      'posts_per_page'      => 24,
      'paged'               => 1,
      'post_status'         => 'publish',
      'ignore_sticky_posts' => true,
      'orderby'             => [
          'menu_order' => 'ASC',
          'date'       => 'DESC',
      ],
      'tax_query'           => [
          [
              'taxonomy' => 'product_cat',
              'field'    => 'slug',
              'terms'    => [$active_cat_slug],
          ],
      ],
  ];
  $products = new WP_Query($args);
  $total_found = (int) $products->found_posts;
  $shown_now   = min($total_found, 24);
  $has_more    = $products->max_num_pages > 1;

  if ($products->have_posts()) :
      echo '<div class="woocommerce">';
      echo '<ul class="products columns-3 paris-products-grid" id="paris-home-products-grid" data-category="' . esc_attr($active_cat_slug) . '" data-page="1">';
      while ($products->have_posts()) : $products->the_post();
          wc_get_template_part('content', 'product');
      endwhile;
      wp_reset_postdata();
      echo '</ul>';
      echo '</div>'; // .woocommerce
  else:
      echo '<div class="woocommerce"><ul class="products columns-3 paris-products-grid" id="paris-home-products-grid" data-category="' . esc_attr($active_cat_slug) . '" data-page="1"></ul></div>';
      echo '<div id="paris-empty-msg" style="text-align:center;padding:40px 20px;color:#888;"><p>لا توجد منتجات في هذا القسم حالياً.</p></div>';
  endif;
  ?>

  <!-- Fast Pagination / Load More Controls -->
  <div class="paris-load-more-wrap" id="paris-load-more-wrap" style="<?php echo ($total_found > 0) ? '' : 'display:none;'; ?>">
    <div class="paris-products-count-info" id="paris-products-count-info">
      عرض <strong><?php echo number_format($shown_now); ?></strong> من أصل <strong><?php echo number_format($total_found); ?></strong> منتج
    </div>
    <button type="button" class="paris-load-more-btn" id="paris-load-more-btn" style="<?php echo $has_more ? '' : 'display:none;'; ?>">
      <span>عرض المزيد من المنتجات</span>
      <span class="load-more-arrow">&darr;</span>
    </button>
  </div>
</section>
<!-- ===================== / PRODUCTS SECTION ===================== -->

<!-- ===================== 4. SERVICE FEATURES BAR (Footer Bar) ===================== -->
<section class="paris-features-bar-section">
  <div class="paris-features-bar">

    <!-- Feature 1 -->
    <div class="feature-bar-item">
      <span class="feature-bar-icon icon-check">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
          <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
      </span>
      <span class="feature-bar-text">تنوع وجودة مضمونة</span>
    </div>

    <!-- Feature 2 -->
    <div class="feature-bar-item">
      <span class="feature-bar-icon icon-chat">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#133e29" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
      </span>
      <span class="feature-bar-text">تأكيد فوري عبر واتساب</span>
    </div>

    <!-- Feature 3 -->
    <div class="feature-bar-item">
      <span class="feature-bar-icon icon-truck">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c59b27" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="1" y="3" width="15" height="13"></rect>
          <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
          <circle cx="5.5" cy="18.5" r="2.5"></circle>
          <circle cx="18.5" cy="18.5" r="2.5"></circle>
        </svg>
      </span>
      <span class="feature-bar-text">توصيل سريع وبأقل تكلفة</span>
    </div>

    <!-- WhatsApp Direct Order CTA -->
    <div class="feature-bar-action">
      <a href="https://wa.me/<?php echo get_option('paris_whatsapp_number', '201065968425'); ?>" class="paris-btn-wa-action" target="_blank" rel="noopener">
        <span class="wa-action-icon">💬</span>
        <span>تواصل معنا / اطلب الآن</span>
      </a>
    </div>

  </div>
</section>
<!-- ===================== / SERVICE FEATURES BAR ===================== -->

<?php get_footer(); ?>
