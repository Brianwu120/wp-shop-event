<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Ajax_Device_Search {

	public function register() {
		add_action( 'wp_ajax_se_search_devices', array( $this, 'handle' ) );
	}

	public function handle() {
		check_ajax_referer( 'shop_event_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( '權限不足' );
		}

		// 模式 1: 根據 ID 列表取得
		if ( isset( $_POST['ids'] ) && is_array( $_POST['ids'] ) ) {
			$ids = array_map( 'intval', $_POST['ids'] );
			$results = Shop_Event_Device_Bridge::get_devices_by_ids( $ids );
			$response_data = array_values( $results );
			wp_send_json_success( $response_data );
			return;
		}

		// 模式 2: 關鍵字搜尋 (支援空字串，代表列出最近項目)
		$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( $_POST['keyword'] ) : '';
		
		// 呼叫 Bridge
		$results = Shop_Event_Device_Bridge::search_devices( $keyword );

		// 成功回傳 (即使是空陣列也是成功的一種結果)
		wp_send_json_success( $results );
	}
}