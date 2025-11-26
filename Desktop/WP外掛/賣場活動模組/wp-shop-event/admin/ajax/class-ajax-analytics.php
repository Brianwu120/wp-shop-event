<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Ajax_Analytics {

	public function register() {
		add_action( 'wp_ajax_se_get_analytics', array( $this, 'handle' ) );
	}

	public function handle() {
		check_ajax_referer( 'shop_event_admin_nonce', 'nonce' );

		$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
		if ( ! $post_id ) wp_send_json_error( 'Invalid ID' );

		// 呼叫 Reporter 取得數據
		$summary = Shop_Event_Analytics_Reporter::get_summary_stats( $post_id );
		$top_cats = Shop_Event_Analytics_Reporter::get_top_items( $post_id, 'category', 5 );
		$top_products = Shop_Event_Analytics_Reporter::get_top_items( $post_id, 'product', 5 );

		wp_send_json_success( array(
			'summary'      => $summary,
			'top_cats'     => $top_cats,
			'top_products' => $top_products
		) );
	}
}