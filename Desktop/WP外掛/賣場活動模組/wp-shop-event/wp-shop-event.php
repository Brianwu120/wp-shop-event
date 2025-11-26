<?php
/**
 * Plugin Name:       WP Shop Event (賣場活動核心)
 * Description:       建立賣場活動頁面，整合 Device Manager 產品資料，提供類別、排行、熱門與特惠策展功能。
 * Version:           1.0.6
 * Author:            WP Plugin Architect
 * Text Domain:       wp-shop-event
 * Domain Path:       /languages
 * Requires PHP:      7.4
 */

// 1. 安全性檢查
defined( 'ABSPATH' ) || exit;

// 2. 定義外掛常數
define( 'WP_SHOP_EVENT_VERSION', '1.0.0' );
define( 'WP_SHOP_EVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WP_SHOP_EVENT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WP_SHOP_EVENT_BASENAME', plugin_basename( __FILE__ ) );

// 3. 載入核心類別

// 3.1 基礎設施
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/class-shop-event-loader.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/class-shop-event-activator.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/class-shop-event-deactivator.php';

// 3.2 核心與資料處理
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/core/class-post-type-registrar.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/core/class-data-aggregator.php';

// 3.3 外部串接 (Bridge)
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/integration/class-device-bridge.php';

// 3.4 [新增] 商業邏輯 Managers (必須載入，否則 AJAX 會報錯)
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/managers/class-category-manager.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/managers/class-ranking-manager.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/managers/class-campaign-manager.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/managers/class-style-manager.php';

// 3.5 [新增] 數據分析 (Analytics)
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/analytics/class-analytics-recorder.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'includes/analytics/class-analytics-reporter.php';

// 3.6 後台與前台控制器
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'admin/class-shop-event-admin.php';
require_once WP_SHOP_EVENT_PLUGIN_DIR . 'public/class-shop-event-public.php';

/**
 * 4. 執行邏輯
 */

// 註冊啟用/停用 hook
register_activation_hook( __FILE__, array( 'WP_Shop_Event_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WP_Shop_Event_Deactivator', 'deactivate' ) );

/**
 * 啟動外掛主要類別
 */
function run_wp_shop_event() {
    $plugin_name = 'wp-shop-event';
    $version     = WP_SHOP_EVENT_VERSION;
    $loader      = new WP_Shop_Event_Loader();

    // 1. 初始化 CPT
    $cpt = new Shop_Event_Post_Type_Registrar();
    $loader->add_action( 'init', $cpt, 'register' );

    // 2. 初始化 Admin (後台)
    // 注意：只在後台或處理 AJAX 時載入
    if ( is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
        $plugin_admin = new Shop_Event_Admin( $plugin_name, $version );
        $loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
        $loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
        $loader->add_action( 'admin_menu', $plugin_admin, 'add_plugin_admin_menu' );
    }

    // 3. 初始化 Public (前台)
    $plugin_public = new Shop_Event_Public( $plugin_name, $version );
    $loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
    $loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
    
    // 註冊 Shortcode (通常在 init 之後即可)
    $loader->add_action( 'init', $plugin_public, 'register_shortcodes' );

    // 執行所有 Hooks
    $loader->run();
}

// 開始執行
add_action( 'plugins_loaded', 'run_wp_shop_event' );