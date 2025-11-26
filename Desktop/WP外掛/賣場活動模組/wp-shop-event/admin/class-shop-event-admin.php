<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Admin {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		// [Refactor] 再次更新版本號，確保所有新 JS 檔案都能被瀏覽器載入
		$this->version     = '1.2.0'; 

		$this->load_ajax_handlers();
		
		add_filter( 'post_row_actions', array( $this, 'modify_list_row_actions' ), 10, 2 );
		add_filter( 'admin_url', array( $this, 'modify_add_new_button_url' ), 10, 3 );
		add_filter( 'get_edit_post_link', array( $this, 'modify_edit_post_link' ), 10, 3 );
	}

	private function load_ajax_handlers() {
		require_once plugin_dir_path( __FILE__ ) . 'ajax/class-ajax-device-search.php';
		require_once plugin_dir_path( __FILE__ ) . 'ajax/class-ajax-save-settings.php';
		require_once plugin_dir_path( __FILE__ ) . 'ajax/class-ajax-analytics.php';

		$search    = new Shop_Event_Ajax_Device_Search();
		$save      = new Shop_Event_Ajax_Save_Settings();
		$analytics = new Shop_Event_Ajax_Analytics();

		$search->register();
		$save->register();
		$analytics->register();
	}

	public function enqueue_styles() {
		if ( ! $this->is_plugin_page() ) return;
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . '../assets/css/admin-style.css', array(), $this->version, 'all' );
		wp_enqueue_style( $this->plugin_name . '-dnd', plugin_dir_url( __FILE__ ) . '../assets/css/admin-drag-drop.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'google-material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=drag_pan,sort,arrow_upward,arrow_downward', array(), null );
	}

	public function enqueue_scripts() {
		if ( ! $this->is_plugin_page() ) return;
		
		// 基礎依賴
		wp_enqueue_script( 'jquery-ui-sortable' );

		// 1. [核心] Admin Core
		wp_enqueue_script( 
			$this->plugin_name . '-core', 
			plugin_dir_url( __FILE__ ) . '../assets/js/admin-core.js', 
			array( 'jquery' ), 
			$this->version, 
			true 
		);

		// 2. [模組] 類別管理 (Categories)
		wp_enqueue_script( 
			$this->plugin_name . '-mod-cats', 
			plugin_dir_url( __FILE__ ) . '../assets/js/modules/admin-categories.js', 
			array( $this->plugin_name . '-core', 'jquery-ui-sortable' ), 
			$this->version, 
			true 
		);

		// 3. [模組] 基本設定 (Settings)
		wp_enqueue_script( 
			$this->plugin_name . '-mod-settings', 
			plugin_dir_url( __FILE__ ) . '../assets/js/modules/admin-settings.js', 
			array( $this->plugin_name . '-core' ), 
			$this->version, 
			true 
		);

		// 4. [模組] 排行榜 (Rankings)
		wp_enqueue_script( 
			$this->plugin_name . '-mod-rankings', 
			plugin_dir_url( __FILE__ ) . '../assets/js/modules/admin-rankings.js', 
			array( $this->plugin_name . '-core', 'jquery-ui-sortable' ), 
			$this->version, 
			true 
		);

		// 5. [模組] 行銷活動 (Campaigns: Hot/Special)
		wp_enqueue_script( 
			$this->plugin_name . '-mod-campaigns', 
			plugin_dir_url( __FILE__ ) . '../assets/js/modules/admin-campaigns.js', 
			array( $this->plugin_name . '-core', 'jquery-ui-sortable' ), 
			$this->version, 
			true 
		);

		// 6. [模組] 樣式管理 (Styles)
		wp_enqueue_script( 
			$this->plugin_name . '-mod-styles', 
			plugin_dir_url( __FILE__ ) . '../assets/js/modules/admin-styles.js', 
			array( $this->plugin_name . '-core' ), 
			$this->version, 
			true 
		);

		// 7. [元件] 獨立元件 (Picker & Charts)
		// Picker 雖然獨立，但在拖曳新增時會觸發事件供上述模組監聽
		wp_enqueue_script( $this->plugin_name . '-picker', plugin_dir_url( __FILE__ ) . '../assets/js/admin-picker.js', array( 'jquery' ), $this->version, true );
		wp_enqueue_script( $this->plugin_name . '-charts', plugin_dir_url( __FILE__ ) . '../assets/js/admin-charts.js', array( 'jquery' ), $this->version, true );

		// 8. 傳遞設定給 Core
		wp_localize_script( $this->plugin_name . '-core', 'shopEventConfig', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'shop_event_admin_nonce' ),
			'post_id'  => isset( $_GET['post_id'] ) ? intval( $_GET['post_id'] ) : 0
		) );
	}

	public function add_plugin_admin_menu() {
		remove_submenu_page( 'edit.php?post_type=shop_event', 'post-new.php?post_type=shop_event' );
		remove_submenu_page( 'edit.php?post_type=shop_event', 'edit.php?post_type=shop_event' ); 
		add_submenu_page(
			'edit.php?post_type=shop_event', '賣場活動管理', '賣場活動管理', 'manage_options', 'se_activity_list',
			array( $this, 'display_activity_list_page' )
		);
		add_submenu_page(
			'edit.php?post_type=shop_event', '新增活動', '新增活動', 'manage_options', 'se_add_activity',
			array( $this, 'display_plugin_admin_page' )
		);
	}

	public function display_activity_list_page() {
		$args = array( 'post_type' => 'shop_event', 'posts_per_page' => -1, 'post_status' => 'any' );
		$query = new WP_Query( $args );
		$events = $query->posts;
		include_once plugin_dir_path( __FILE__ ) . 'partials/shop-event-list-display.php';
	}

	public function modify_list_row_actions( $actions, $post ) {
		if ( $post->post_type === 'shop_event' ) {
			$custom_edit_url = admin_url( 'admin.php?page=se_add_activity&post_id=' . $post->ID );
			if ( isset( $actions['edit'] ) ) { $actions['edit'] = '<a href="' . $custom_edit_url . '" aria-label="編輯活動">編輯</a>'; }
		}
		return $actions;
	}

	public function modify_edit_post_link( $url, $id, $context ) {
		if ( get_post_type( $id ) === 'shop_event' ) { return admin_url( 'admin.php?page=se_add_activity&post_id=' . $id ); }
		return $url;
	}

	public function modify_add_new_button_url( $url, $path, $blog_id ) {
		if ( $path == 'post-new.php?post_type=shop_event' ) { return admin_url( 'admin.php?page=se_add_activity' ); }
		return $url;
	}

	public function display_plugin_admin_page() { include_once plugin_dir_path( __FILE__ ) . 'partials/shop-event-admin-display.php'; }

	private function is_plugin_page() {
		$screen = get_current_screen();
		if ( ! $screen ) return false;
		if ( 'shop_event' === $screen->post_type ) return true;
		if ( strpos( $screen->id, 'se_add_activity' ) !== false ) return true;
		return false;
	}
}