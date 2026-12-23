<?php
/**
 * Paris Store - Native WordPress Admin Portal (/paris-login & /paris-admin)
 * Self-hosted inside WordPress (Zero Node.js needed in production!)
 * - Secure HttpOnly session cookies + wp_hash_password
 * - Strict Role-Based Access Control (super_admin, clothes_admin, home_admin)
 * - Fast SQL-backed Arabic-smart search & pagination across 3,260+ products
 * - Direct image upload to WordPress uploads/paris-custom/
 */

defined('ABSPATH') || exit;

// ============================================================
// 1. DEFAULT ADMINS & SESSION MANAGEMENT
// ============================================================
function paris_portal_get_admins() {
    $admins = get_option('paris_portal_admins', []);
    if (empty($admins) || !is_array($admins)) {
        $admins = [
            'super' => [
                'id'             => 'super',
                'email'          => 'admin@paris-store.com',
                'name'           => 'المدير العام لمتجر باريس',
                'role'           => 'super_admin',
                'mall'           => 'all',
                'departmentName' => 'إدارة المول بالكامل',
                'passwordHash'   => wp_hash_password('paris2026'),
            ],
            'clothes' => [
                'id'             => 'clothes',
                'email'          => 'clothes-admin@paris-store.com',
                'name'           => 'مشرف قسم الملابس والأزياء',
                'role'           => 'clothes_admin',
                'mall'           => 'clothes',
                'departmentName' => 'مول باريس للملابس',
                'passwordHash'   => wp_hash_password('clothes2026'),
            ],
            'home' => [
                'id'             => 'home',
                'email'          => 'home-admin@paris-store.com',
                'name'           => 'مشرف قسم الأدوات المنزلية والديكور',
                'role'           => 'home_admin',
                'mall'           => 'home',
                'departmentName' => 'مول باريس للأدوات المنزلية',
                'passwordHash'   => wp_hash_password('home2026'),
            ],
        ];
        update_option('paris_portal_admins', $admins, false);
    }
    return $admins;
}

function paris_portal_find_admin_by_email($email) {
    $email = strtolower(trim((string) $email));
    foreach (paris_portal_get_admins() as $admin) {
        if (strtolower($admin['email']) === $email) {
            return $admin;
        }
    }
    return null;
}

function paris_portal_create_session($admin, $remember = true) {
    $token = bin2hex(random_bytes(32));
    $ttl   = $remember ? (14 * DAY_IN_SECONDS) : DAY_IN_SECONDS;
    $exp   = time() + $ttl;

    $sessions = get_option('paris_portal_sessions', []);
    if (!is_array($sessions)) $sessions = [];

    // Cleanup expired sessions
    $now = time();
    foreach ($sessions as $k => $s) {
        if (empty($s['expires']) || $s['expires'] < $now) {
            unset($sessions[$k]);
        }
    }

    $session = [
        'token'          => $token,
        'adminId'        => $admin['id'],
        'email'          => $admin['email'],
        'name'           => $admin['name'],
        'role'           => $admin['role'],
        'mall'           => $admin['mall'],
        'departmentName' => $admin['departmentName'],
        'expires'        => $exp,
    ];
    $sessions[$token] = $session;
    update_option('paris_portal_sessions', $sessions, false);

    // Set HttpOnly cookie
    $secure = is_ssl();
    setcookie('paris_portal_token', $token, [
        'expires'  => $exp,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $secure,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['paris_portal_token'] = $token;

    return $session;
}

function paris_portal_get_token_from_request($request = null) {
    if (!empty($_COOKIE['paris_portal_token'])) {
        return sanitize_text_field(wp_unslash($_COOKIE['paris_portal_token']));
    }
    if ($request instanceof WP_REST_Request) {
        $hdr = $request->get_header('x-paris-token');
        if ($hdr) return sanitize_text_field($hdr);
    }
    if (!empty($_SERVER['HTTP_X_PARIS_TOKEN'])) {
        return sanitize_text_field(wp_unslash($_SERVER['HTTP_X_PARIS_TOKEN']));
    }
    return '';
}

function paris_portal_get_session($request = null) {
    $token = paris_portal_get_token_from_request($request);
    if (empty($token)) return null;

    $sessions = get_option('paris_portal_sessions', []);
    if (!is_array($sessions) || empty($sessions[$token])) return null;

    $s = $sessions[$token];
    if (empty($s['expires']) || $s['expires'] < time()) {
        unset($sessions[$token]);
        update_option('paris_portal_sessions', $sessions, false);
        return null;
    }
    return $s;
}

function paris_portal_destroy_session($request = null) {
    $token = paris_portal_get_token_from_request($request);
    if ($token) {
        $sessions = get_option('paris_portal_sessions', []);
        if (is_array($sessions) && isset($sessions[$token])) {
            unset($sessions[$token]);
            update_option('paris_portal_sessions', $sessions, false);
        }
    }
    setcookie('paris_portal_token', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'secure'   => is_ssl(),
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE['paris_portal_token']);
}

// ============================================================
// 2. CLEAN URL ROUTER (/paris-login & /paris-admin)
// ============================================================
add_action('template_redirect', function () {
    $req_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    $path    = trim((string) parse_url($req_uri, PHP_URL_PATH), '/');

    if ($path === 'paris-login') {
        $session = paris_portal_get_session();
        if ($session) {
            wp_safe_redirect(home_url('/paris-admin'));
            exit;
        }
        status_header(200);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        include get_stylesheet_directory() . '/inc/paris-login-view.php';
        exit;
    }

    if ($path === 'paris-admin') {
        $session = paris_portal_get_session();
        if (!$session) {
            wp_safe_redirect(home_url('/paris-login'));
            exit;
        }
        status_header(200);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        include get_stylesheet_directory() . '/inc/paris-admin-view.php';
        exit;
    }
}, 1);

// ============================================================
// 3. SECURE REST API ROUTES (paris/v1/*)
// ============================================================
add_action('rest_api_init', function () {
    register_rest_route('paris/v1', '/auth/login', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_login',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('paris/v1', '/auth/logout', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_logout',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('paris/v1', '/auth/check', [
        'methods'             => 'GET',
        'callback'            => 'paris_portal_api_check',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('paris/v1', '/auth/change-credentials', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_change_credentials',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/products', [
        'methods'             => 'GET',
        'callback'            => 'paris_portal_api_get_products',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/sync-product', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_sync_product',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/delete-product', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_delete_product',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/upload-image', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_upload_image',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/studio-images', [
        'methods'             => 'GET',
        'callback'            => 'paris_portal_api_studio_images',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/orders', [
        'methods'             => 'GET',
        'callback'            => 'paris_portal_api_get_orders',
        'permission_callback' => 'paris_portal_require_auth',
    ]);

    register_rest_route('paris/v1', '/orders/status', [
        'methods'             => 'POST',
        'callback'            => 'paris_portal_api_update_order_status',
        'permission_callback' => 'paris_portal_require_auth',
    ]);
});

function paris_portal_require_auth($request) {
    $session = paris_portal_get_session($request);
    if (!$session) {
        return new WP_Error('unauthorized', 'غير مصرح: يرجى تسجيل الدخول أولاً.', ['status' => 401]);
    }
    return true;
}

// --- Auth Endpoints ---
function paris_portal_api_login($request) {
    $params   = $request->get_json_params() ?: $request->get_params();
    $email    = trim((string) ($params['email'] ?? ''));
    $password = (string) ($params['password'] ?? '');
    $remember = !isset($params['rememberMe']) || (bool) $params['rememberMe'];

    $admin = paris_portal_find_admin_by_email($email);
    if (!$admin || !wp_check_password($password, $admin['passwordHash'])) {
        return new WP_REST_Response([
            'ok'      => false,
            'message' => 'البريد الإلكتروني أو الرقم السري غير صحيح. يرجى التأكد وإعادة المحاولة.',
        ], 401);
    }

    $session = paris_portal_create_session($admin, $remember);
    return rest_ensure_response([
        'ok'             => true,
        'token'          => $session['token'],
        'adminId'        => $admin['id'],
        'adminEmail'     => $admin['email'],
        'adminName'      => $admin['name'],
        'role'           => $admin['role'],
        'mall'           => $admin['mall'],
        'departmentName' => $admin['departmentName'],
    ]);
}

function paris_portal_api_logout($request) {
    paris_portal_destroy_session($request);
    return rest_ensure_response(['ok' => true]);
}

function paris_portal_api_check($request) {
    $session = paris_portal_get_session($request);
    if (!$session) {
        return new WP_REST_Response(['authenticated' => false], 401);
    }
    return rest_ensure_response([
        'authenticated'  => true,
        'adminId'        => $session['adminId'],
        'email'          => $session['email'],
        'name'           => $session['name'],
        'role'           => $session['role'],
        'mall'           => $session['mall'],
        'departmentName' => $session['departmentName'],
    ]);
}

function paris_portal_api_change_credentials($request) {
    $session = paris_portal_get_session($request);
    $params  = $request->get_json_params() ?: $request->get_params();
    $admins  = paris_portal_get_admins();

    $target_id = ($session['role'] === 'super_admin' && !empty($params['adminId']) && isset($admins[$params['adminId']]))
        ? sanitize_key($params['adminId'])
        : $session['adminId'];

    if (!isset($admins[$target_id])) {
        return new WP_Error('not_found', 'الحساب غير موجود', ['status' => 404]);
    }

    $new_email = sanitize_email($params['adminEmail'] ?? $params['email'] ?? '');
    $new_pass  = (string) ($params['adminPassword'] ?? $params['newPassword'] ?? $params['password'] ?? '');
    $new_name  = sanitize_text_field($params['adminName'] ?? $params['name'] ?? '');

    if ($new_email) $admins[$target_id]['email'] = $new_email;
    if ($new_name)  $admins[$target_id]['name']  = $new_name;
    if (strlen($new_pass) >= 4) {
        $admins[$target_id]['passwordHash'] = wp_hash_password($new_pass);
    }

    update_option('paris_portal_admins', $admins, false);
    $new_session = paris_portal_create_session($admins[$target_id], true);

    return rest_ensure_response([
        'ok'         => true,
        'adminEmail' => $admins[$target_id]['email'],
        'adminName'  => $admins[$target_id]['name'],
        'message'    => 'تم تحديث بيانات الحساب بنجاح!',
    ]);
}

// --- Helper: Get term_taxonomy_id by product_cat slug ---
function paris_portal_get_cat_tt_id($slug) {
    global $wpdb;
    $term = get_term_by('slug', $slug, 'product_cat');
    if (!$term || is_wp_error($term)) return 0;
    return (int) $wpdb->get_var($wpdb->prepare(
        "SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE term_id = %d AND taxonomy = 'product_cat'",
        (int) $term->term_id
    ));
}

// --- Products List (Paginated + Arabic-smart Search + Live Stats + RBAC) ---
function paris_portal_api_get_products($request) {
    global $wpdb;
    $session = paris_portal_get_session($request);

    $page     = max(1, (int) ($request->get_param('page') ?: 1));
    $per_page = min(100, max(10, (int) ($request->get_param('per_page') ?: 30)));
    $search   = trim((string) ($request->get_param('search') ?: ''));
    $mall     = sanitize_key((string) ($request->get_param('mall') ?: 'all'));
    $status   = sanitize_key((string) ($request->get_param('status') ?: 'all'));

    // Enforce RBAC
    if ($session['mall'] !== 'all') {
        $mall = $session['mall'];
    }

    $clothes_tt = paris_portal_get_cat_tt_id('clothes');
    $home_tt    = paris_portal_get_cat_tt_id('home');

    // Compute live stats scoped to current admin's mall
    $stats_join  = '';
    $stats_where = "p.post_type = 'product' AND p.post_status IN ('publish','draft')";
    if ($session['mall'] === 'clothes' && $clothes_tt > 0) {
        $stats_join  = "INNER JOIN {$wpdb->term_relationships} tr_s ON p.ID = tr_s.object_id";
        $stats_where .= " AND tr_s.term_taxonomy_id = {$clothes_tt}";
    } elseif ($session['mall'] === 'home' && $home_tt > 0) {
        $stats_join  = "INNER JOIN {$wpdb->term_relationships} tr_s ON p.ID = tr_s.object_id";
        $stats_where .= " AND tr_s.term_taxonomy_id = {$home_tt}";
    }

    $stat_total = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p {$stats_join} WHERE {$stats_where}");
    $stat_pub   = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p {$stats_join} WHERE {$stats_where} AND p.post_status = 'publish'");
    $stat_hid   = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p {$stats_join} WHERE {$stats_where} AND p.post_status = 'draft'");

    $stat_clothes = ($session['mall'] === 'home') ? 0 : (
        $clothes_tt > 0
            ? (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id WHERE p.post_type='product' AND p.post_status IN ('publish','draft') AND tr.term_taxonomy_id = {$clothes_tt}")
            : 0
    );
    $stat_home = ($session['mall'] === 'clothes') ? 0 : (
        $home_tt > 0
            ? (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id WHERE p.post_type='product' AND p.post_status IN ('publish','draft') AND tr.term_taxonomy_id = {$home_tt}")
            : 0
    );

    // Filtered query
    $join  = '';
    $where = ["p.post_type = 'product'"];

    if ($status === 'published') {
        $where[] = "p.post_status = 'publish'";
    } elseif ($status === 'hidden') {
        $where[] = "p.post_status = 'draft'";
    } else {
        $where[] = "p.post_status IN ('publish','draft')";
    }

    if ($mall === 'clothes' && $clothes_tt > 0) {
        $join .= " INNER JOIN {$wpdb->term_relationships} tr_m ON p.ID = tr_m.object_id ";
        $where[] = "tr_m.term_taxonomy_id = {$clothes_tt}";
    } elseif ($mall === 'home' && $home_tt > 0) {
        $join .= " INNER JOIN {$wpdb->term_relationships} tr_m ON p.ID = tr_m.object_id ";
        $where[] = "tr_m.term_taxonomy_id = {$home_tt}";
    }

    if ($search !== '') {
        if (function_exists('paris_build_arabic_like_sql')) {
            $where[] = '(' . paris_build_arabic_like_sql($search, $wpdb) . ')';
        } else {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where[] = $wpdb->prepare('p.post_title LIKE %s', $like);
        }
    }

    $where_sql = implode(' AND ', $where);
    $total_filtered = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p {$join} WHERE {$where_sql}");
    $max_pages = max(1, (int) ceil($total_filtered / $per_page));
    $offset = ($page - 1) * $per_page;

    $post_ids = $wpdb->get_col(
        "SELECT DISTINCT p.ID
         FROM {$wpdb->posts} p
         {$join}
         WHERE {$where_sql}
         ORDER BY p.ID DESC
         LIMIT {$per_page} OFFSET {$offset}"
    );

    $home_slugs = ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'cleaning', 'organization'];
    $items = [];

    foreach ($post_ids as $pid) {
        $pid = (int) $pid;
        $p = wc_get_product($pid);
        if (!$p) continue;

        $terms = get_the_terms($pid, 'product_cat');
        $cat_slugs = [];
        $pmall = 'clothes';
        $sub_slug = '';
        if ($terms && !is_wp_error($terms)) {
            foreach ($terms as $t) {
                $cat_slugs[] = $t->slug;
                if (in_array($t->slug, $home_slugs, true)) {
                    $pmall = 'home';
                }
                if (!in_array($t->slug, ['home', 'clothes'], true)) {
                    $sub_slug = $t->slug;
                }
            }
        }

        $img = get_the_post_thumbnail_url($pid, 'woocommerce_thumbnail');
        if (!$img) $img = get_post_meta($pid, '_paris_external_img', true);
        if (!$img) $img = wc_placeholder_img_src('woocommerce_thumbnail');

        $regular = (float) $p->get_regular_price();
        $sale    = (float) $p->get_sale_price();
        $price   = $sale > 0 ? $sale : (float) $p->get_price();
        $badge   = get_post_meta($pid, '_paris_discount_tag', true) ?: '';

        $items[] = [
            'id'            => $pid,
            'wp_id'         => $pid,
            'title'         => $p->get_name(),
            'mall'          => $pmall,
            'category'      => $sub_slug ?: $pmall,
            'chip'          => get_post_meta($pid, '_paris_cat_name', true) ?: ($pmall === 'home' ? 'أدوات منزلية' : 'ملابس'),
            'price'         => $price,
            'regularPrice'  => ($regular > $price) ? $regular : null,
            'badge'         => $badge,
            'discountBadge' => $badge,
            'image'         => $img,
            'published'     => ($p->get_status() === 'publish'),
            'sizes'         => [],
            'permalink'     => get_permalink($pid),
        ];
    }

    return rest_ensure_response([
        'ok'        => true,
        'items'     => $items,
        'total'     => $total_filtered,
        'page'      => $page,
        'per_page'  => $per_page,
        'max_pages' => $max_pages,
        'stats'     => [
            'total'     => $stat_total,
            'published' => $stat_pub,
            'hidden'    => $stat_hid,
            'clothes'   => $stat_clothes,
            'home'      => $stat_home,
        ],
    ]);
}

// --- Sync (Create/Update) Product (Protected + RBAC) ---
function paris_portal_api_sync_product($request) {
    $session = paris_portal_get_session($request);
    $params  = $request->get_json_params() ?: $request->get_params();

    $title = sanitize_text_field($params['title'] ?? '');
    if (empty($title)) {
        return new WP_Error('missing_title', 'اسم المنتج مطلوب', ['status' => 400]);
    }

    $mall = sanitize_key($params['mall'] ?? 'clothes');
    if ($session['mall'] !== 'all') {
        $mall = $session['mall'];
    }

    $product_id = !empty($params['wp_id']) ? (int) $params['wp_id'] : (!empty($params['id']) ? (int) $params['id'] : 0);
    $product = ($product_id > 0) ? wc_get_product($product_id) : null;

    // RBAC check on editing existing product
    if ($product && $session['mall'] !== 'all') {
        $existing_terms = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'slugs']);
        $is_home_prod = is_array($existing_terms) && array_intersect($existing_terms, ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'cleaning', 'organization']);
        if (($session['mall'] === 'home' && !$is_home_prod) || ($session['mall'] === 'clothes' && $is_home_prod)) {
            return new WP_Error('forbidden', 'غير مصرح: لا يمكنك تعديل منتج يتبع قسماً آخر.', ['status' => 403]);
        }
    }

    if (!$product) {
        $product = new WC_Product_Simple();
    }

    $product->set_name($title);
    $is_pub = !isset($params['published']) || ($params['published'] !== false && $params['published'] !== 'false' && $params['published'] !== 0);
    $product->set_status($is_pub ? 'publish' : 'draft');

    $price = isset($params['price']) ? (float) $params['price'] : 0;
    $regular_price = !empty($params['regularPrice']) ? (float) $params['regularPrice'] : $price;

    if ($regular_price > $price && $price > 0) {
        $product->set_regular_price((string) $regular_price);
        $product->set_sale_price((string) $price);
        $product->set_price((string) $price);
    } else {
        $product->set_regular_price((string) $price);
        $product->set_sale_price('');
        $product->set_price((string) $price);
    }

    $saved_id = $product->save();

    if ($regular_price > $price && $price > 0) {
        $pct = round((($regular_price - $price) / $regular_price) * 100);
        update_post_meta($saved_id, '_paris_discount_tag', 'خصم ' . $pct . '%');
    } else {
        delete_post_meta($saved_id, '_paris_discount_tag');
    }

    $cat_slug = sanitize_text_field($params['category_slug'] ?? $params['category'] ?? '');
    if (strpos($cat_slug, ' ') !== false) {
        $parts = explode(' ', $cat_slug);
        $cat_slug = end($parts);
    }

    $cat_ids = [];
    $mall_term = get_term_by('slug', $mall, 'product_cat');
    if ($mall_term) $cat_ids[] = (int) $mall_term->term_id;

    $sub_term = null;
    if (!empty($cat_slug) && $cat_slug !== $mall) {
        $sub_term = get_term_by('slug', $cat_slug, 'product_cat');
        if ($sub_term) $cat_ids[] = (int) $sub_term->term_id;
    }
    if (!empty($cat_ids)) {
        wp_set_post_terms($saved_id, $cat_ids, 'product_cat');
    }

    $parent_label = ($mall === 'clothes') ? 'قسم الملابس' : 'قسم الأدوات المنزلية';
    update_post_meta($saved_id, '_paris_parent_label', $parent_label);
    update_post_meta($saved_id, '_paris_cat_name', $sub_term ? $sub_term->name : $parent_label);
    update_post_meta($saved_id, '_paris_is_new', 'yes');

    $image_url = esc_url_raw($params['image_url'] ?? $params['image'] ?? '');
    if (!empty($image_url)) {
        update_post_meta($saved_id, '_paris_external_img', $image_url);
    }

    return rest_ensure_response([
        'ok'         => true,
        'product_id' => $saved_id,
        'permalink'  => get_permalink($saved_id),
        'title'      => $title,
        'price'      => $price,
        'message'    => 'تم حفظ ومزامنة المنتج بنجاح!',
    ]);
}

// --- Delete Product (Protected + RBAC) ---
function paris_portal_api_delete_product($request) {
    $session = paris_portal_get_session($request);
    $params  = $request->get_json_params() ?: $request->get_params();
    $id      = (int) ($params['id'] ?? $params['wp_id'] ?? 0);

    if ($id <= 0) {
        return new WP_Error('invalid_id', 'معرف المنتج غير صحيح', ['status' => 400]);
    }
    $product = wc_get_product($id);
    if (!$product) {
        return new WP_Error('not_found', 'المنتج غير موجود', ['status' => 404]);
    }

    if ($session['mall'] !== 'all') {
        $existing_terms = wp_get_post_terms($id, 'product_cat', ['fields' => 'slugs']);
        $is_home_prod = is_array($existing_terms) && array_intersect($existing_terms, ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'cleaning', 'organization']);
        if (($session['mall'] === 'home' && !$is_home_prod) || ($session['mall'] === 'clothes' && $is_home_prod)) {
            return new WP_Error('forbidden', 'غير مصرح: لا يمكنك حذف منتج يتبع قسماً آخر.', ['status' => 403]);
        }
    }

    $product->delete(true);
    return rest_ensure_response(['ok' => true, 'message' => 'تم حذف المنتج بنجاح']);
}

// --- Upload Image directly to WordPress uploads/paris-custom/ (Protected) ---
function paris_portal_api_upload_image($request) {
    $params    = $request->get_json_params() ?: $request->get_params();
    $file_data = (string) ($params['data'] ?? $params['image'] ?? '');
    $orig_name = (string) ($params['name'] ?? $params['filename'] ?? 'product.jpg');

    if (empty($file_data) || strpos($file_data, 'base64,') === false) {
        return new WP_Error('invalid_image', 'بيانات الصورة غير صالحة', ['status' => 400]);
    }

    $parts = explode('base64,', $file_data, 2);
    $bin   = base64_decode($parts[1]);
    if ($bin === false || strlen($bin) < 50) {
        return new WP_Error('decode_failed', 'تعذر قراءة ملف الصورة', ['status' => 400]);
    }

    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
        $ext = 'jpg';
    }

    $base = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($orig_name, PATHINFO_FILENAME));
    $base = substr($base ?: 'item', 0, 28);
    $filename = 'product-' . time() . '-' . wp_rand(100, 999) . '-' . $base . '.' . $ext;

    $uploads = wp_upload_dir();
    $dir     = trailingslashit($uploads['basedir']) . 'paris-custom';
    if (!file_exists($dir)) {
        wp_mkdir_p($dir);
    }

    $dest = trailingslashit($dir) . $filename;
    if (file_put_contents($dest, $bin) === false) {
        return new WP_Error('write_failed', 'حدث خطأ أثناء حفظ الصورة على السيرفر', ['status' => 500]);
    }

    $public_url = trailingslashit($uploads['baseurl']) . 'paris-custom/' . $filename;
    return rest_ensure_response([
        'ok'       => true,
        'imageUrl' => $public_url,
        'filename' => $filename,
        'size'     => strlen($bin),
    ]);
}

// --- List Studio Images (Protected) ---
function paris_portal_api_studio_images($request) {
    $uploads = wp_upload_dir();
    $dir     = trailingslashit($uploads['basedir']) . 'paris-custom';
    $baseurl = trailingslashit($uploads['baseurl']) . 'paris-custom/';
    $images  = [];

    if (is_dir($dir)) {
        foreach (scandir($dir) as $f) {
            if (preg_match('/\.(jpg|jpeg|png|webp)$/i', $f) && !preg_match('/-\d+x\d+\./', $f)) {
                $images[] = $baseurl . $f;
            }
        }
    }
    return rest_ensure_response(array_values($images));
}

// --- Orders & Sales Analytics (Protected + RBAC) ---
function paris_portal_api_get_orders($request) {
    $session = paris_portal_get_session($request);
    $status_filter = sanitize_key((string) ($request->get_param('status') ?: 'all'));

    if (!function_exists('wc_get_orders')) {
        return rest_ensure_response([
            'ok'      => true,
            'summary' => ['total_revenue' => 0, 'today_revenue' => 0, 'total_orders' => 0, 'pending_orders' => 0, 'completed_orders' => 0],
            'orders'  => [],
        ]);
    }

    $wc_orders = wc_get_orders([
        'limit'   => 120,
        'orderby' => 'date',
        'order'   => 'DESC',
        'type'    => 'shop_order',
    ]);

    $home_slugs = ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'cleaning', 'organization'];
    $status_labels = [
        'pending'    => 'بانتظار الدفع',
        'processing' => 'قيد التجهيز',
        'on-hold'    => 'قيد الانتظار',
        'completed'  => 'مكتمل ✅',
        'cancelled'  => 'ملغي',
        'refunded'   => 'مسترجع',
        'failed'     => 'فشل',
    ];

    $today_ymd = current_time('Y-m-d');
    $summary = [
        'total_revenue'    => 0.0,
        'today_revenue'    => 0.0,
        'total_orders'     => 0,
        'pending_orders'   => 0,
        'completed_orders' => 0,
    ];
    $list = [];

    foreach ($wc_orders as $order) {
        if (!($order instanceof WC_Order)) continue;

        $items_desc = [];
        $dept_total = 0.0;
        $has_matching_item = ($session['mall'] === 'all');

        foreach ($order->get_items() as $item) {
            $pid = (int) $item->get_product_id();
            $qty = (int) $item->get_quantity();
            $line_total = (float) $item->get_total();

            $is_home = false;
            if ($pid > 0) {
                $terms = wp_get_post_terms($pid, 'product_cat', ['fields' => 'slugs']);
                if (is_array($terms) && array_intersect($terms, $home_slugs)) {
                    $is_home = true;
                }
            }

            if ($session['mall'] === 'all' || ($session['mall'] === 'home' && $is_home) || ($session['mall'] === 'clothes' && !$is_home)) {
                $has_matching_item = true;
                $dept_total += $line_total;
                $items_desc[] = $item->get_name() . ' ×' . $qty;
            }
        }

        if (!$has_matching_item) continue;

        $st = $order->get_status();
        $order_total = ($session['mall'] === 'all') ? (float) $order->get_total() : $dept_total;
        $date_obj = $order->get_date_created();
        $date_str = $date_obj ? $date_obj->date_i18n('Y-m-d H:i') : '';
        $date_ymd = $date_obj ? $date_obj->date_i18n('Y-m-d') : '';

        $summary['total_orders']++;
        if (in_array($st, ['pending', 'processing', 'on-hold'], true)) {
            $summary['pending_orders']++;
        } elseif ($st === 'completed') {
            $summary['completed_orders']++;
        }
        if (!in_array($st, ['cancelled', 'refunded', 'failed'], true)) {
            $summary['total_revenue'] += $order_total;
            if ($date_ymd === $today_ymd) {
                $summary['today_revenue'] += $order_total;
            }
        }

        if ($status_filter !== 'all' && $st !== $status_filter) {
            continue;
        }

        $phone = trim((string) $order->get_billing_phone());
        $wa_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strpos($wa_phone, '0') === 0 && strlen($wa_phone) === 11) {
            $wa_phone = '2' . $wa_phone;
        }

        $customer_name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
        if ($customer_name === '') $customer_name = 'عميل زائر';

        $city = trim($order->get_billing_city() . ($order->get_billing_address_1() ? ' - ' . $order->get_billing_address_1() : ''));

        $list[] = [
            'id'           => $order->get_id(),
            'date'         => $date_str,
            'customer'     => $customer_name,
            'phone'        => $phone ?: '-',
            'wa_phone'     => $wa_phone,
            'city'         => $city ?: '-',
            'items'        => !empty($items_desc) ? implode('، ', array_slice($items_desc, 0, 3)) . (count($items_desc) > 3 ? ' (+' . (count($items_desc) - 3) . ')' : '') : '-',
            'total'        => round($order_total, 2),
            'status'       => $st,
            'status_label' => $status_labels[$st] ?? $st,
        ];
    }

    $summary['total_revenue'] = round($summary['total_revenue'], 2);
    $summary['today_revenue'] = round($summary['today_revenue'], 2);

    return rest_ensure_response([
        'ok'      => true,
        'summary' => $summary,
        'orders'  => $list,
    ]);
}

function paris_portal_api_update_order_status($request) {
    $params = $request->get_json_params() ?: $request->get_params();
    $order_id = (int) ($params['order_id'] ?? 0);
    $new_status = sanitize_key((string) ($params['status'] ?? ''));

    $allowed = ['pending', 'processing', 'on-hold', 'completed', 'cancelled'];
    if ($order_id <= 0 || !in_array($new_status, $allowed, true)) {
        return new WP_Error('invalid_params', 'بيانات الطلب أو الحالة غير صالحة', ['status' => 400]);
    }

    $order = wc_get_order($order_id);
    if (!$order) {
        return new WP_Error('not_found', 'الطلب غير موجود', ['status' => 404]);
    }

    $order->update_status($new_status, 'تم تحديث الحالة من لوحة تحكم مول باريس');
    return rest_ensure_response([
        'ok'      => true,
        'message' => 'تم تحديث حالة الطلب #' . $order_id . ' بنجاح!',
    ]);
}
