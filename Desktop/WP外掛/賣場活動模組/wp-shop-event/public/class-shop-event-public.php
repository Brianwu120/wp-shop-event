<?php

defined( 'ABSPATH' ) || exit;

/**
 * Public Controller
 * 負責前台 Shortcode 註冊與資源載入
 */
class Shop_Event_Public {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * 註冊樣式與腳本
	 */
	public function enqueue_styles() {
		// 載入前台樣式 (Tailwind-like)
		wp_enqueue_style( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . '../assets/css/public-style.css', array(), $this->version, 'all' );
		// 載入 Lucide Icons (Mockup 使用)
		wp_enqueue_script( 'lucide', 'https://unpkg.com/lucide@latest', array(), null, true );
	}

	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . '../assets/js/public-app.js', array( 'jquery' ), $this->version, true );
	}

	/**
	 * 註冊 Shortcode [shop_event id="123"]
	 */
	public function register_shortcodes() {
		add_shortcode( 'shop_event', array( $this, 'render_shortcode' ) );
	}

	/**
	 * 渲染 Shortcode
	 */
	public function render_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'id' => 0,
		), $atts, 'shop_event' );

		$post_id = intval( $atts['id'] );
		if ( ! $post_id ) return '<p style="color:red;">錯誤：未指定活動 ID</p>';

		// 1. 取得聚合資料
		// 確保已載入 Aggregator (在 wp-shop-event.php 已載入)
		$aggregator = new Shop_Event_Data_Aggregator( $post_id );
		$data = $aggregator->get_frontend_data();

		// 2. 將資料傳遞給 JS
		// 注意：因為一個頁面可能有多個 shortcode (雖然不常見)，這裡使用特定 ID 綁定變數
		// 為了簡化 SPA 邏輯，我們假設單頁只有一個主要活動
		wp_localize_script( $this->plugin_name . '-public', 'shopEventPublicConfig', $data );

		// 3. 載入視圖
		ob_start();
		
		// 設定 CSS 變數 (Inline Styles)
		$styles = isset($data['styles']) ? $data['styles'] : [];
		$style_str = '';
		foreach($styles as $k => $v) {
			$style_str .= esc_attr($k) . ':' . esc_attr($v) . ';'; 
		}
		
		echo '<div class="se-app-wrapper" style="' . $style_str . '">';
		include plugin_dir_path( __FILE__ ) . 'partials/shop-event-container.php';
		echo '</div>';

		return ob_get_clean();
	}
}