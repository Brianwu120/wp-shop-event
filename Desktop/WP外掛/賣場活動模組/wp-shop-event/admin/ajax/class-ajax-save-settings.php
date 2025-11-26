<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Ajax_Save_Settings {

	public function register() {
		add_action( 'wp_ajax_se_save_settings', array( $this, 'handle' ) );
	}

	public function handle() {
		check_ajax_referer( 'shop_event_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( '權限不足' );
		}

		$post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
		$tab     = isset( $_POST['tab'] ) ? sanitize_text_field( $_POST['tab'] ) : '';
		$data    = isset( $_POST['data'] ) ? $_POST['data'] : [];

		$success = false;
		$redirect_url = '';

		switch ( $tab ) {
			case 'basic_info':
				$title = sanitize_text_field($data['title']);
				
				$post_data = array(
					'post_title'  => $title,
					'post_type'   => 'shop_event',
					'post_status' => 'publish'
				);

				if ( $post_id > 0 ) {
					// 更新
					$post_data['ID'] = $post_id;
					$updated = wp_update_post( $post_data );
					if ( is_wp_error( $updated ) ) {
						wp_send_json_error( $updated->get_error_message() );
					}
					$success = true;
				} else {
					// 新增
					$post_id = wp_insert_post( $post_data );
					if ( is_wp_error( $post_id ) ) {
						wp_send_json_error( $post_id->get_error_message() );
					}
					$success = true;
					// 建立成功後，回傳編輯頁網址
					$redirect_url = admin_url( 'admin.php?page=se_add_activity&post_id=' . $post_id );
				}

				if ( $success ) {
					update_post_meta( $post_id, '_se_name_en', sanitize_text_field( $data['name_en'] ) );
					update_post_meta( $post_id, '_se_start_date', sanitize_text_field( $data['start_date'] ) );
					update_post_meta( $post_id, '_se_start_time', sanitize_text_field( $data['start_time'] ) );
					update_post_meta( $post_id, '_se_end_date', sanitize_text_field( $data['end_date'] ) );
					update_post_meta( $post_id, '_se_end_time', sanitize_text_field( $data['end_time'] ) );
				}
				break;

			case 'categories':
				if (!$post_id) wp_send_json_error('Missing ID');
				$success = Shop_Event_Category_Manager::save_categories( $post_id, $data );
				break;

			case 'rankings':
				if (!$post_id) wp_send_json_error('Missing ID');
				$success = Shop_Event_Ranking_Manager::save_rankings( $post_id, $data );
				break;

			case 'hot':
				if (!$post_id) wp_send_json_error('Missing ID');
				$success = Shop_Event_Campaign_Manager::save_hot_config( $post_id, $data );
				break;

			case 'special':
				if (!$post_id) wp_send_json_error('Missing ID');
				$success = Shop_Event_Campaign_Manager::save_special_config( $post_id, $data );
				break;
			
			case 'styles':
				if (!$post_id) wp_send_json_error('Missing ID');
				$success = Shop_Event_Style_Manager::save_styles( $post_id, $data );
				break;

			default:
				wp_send_json_error( '未知的儲存目標' );
				return;
		}

		if ( $success !== false ) {
			wp_send_json_success( array( 'message' => '儲存成功', 'redirect_url' => $redirect_url ) );
		} else {
			wp_send_json_error( '儲存失敗或資料未變更' );
		}
	}
}