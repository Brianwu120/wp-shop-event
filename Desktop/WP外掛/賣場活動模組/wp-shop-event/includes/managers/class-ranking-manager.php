<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Ranking_Manager {

	public static function get_rankings( $post_id ) {
		$data = get_post_meta( $post_id, '_se_rankings', true );
		
		// [正式版] 若無資料，回傳空陣列，不再自動產生 Mockup
		if ( empty( $data ) || ! is_array( $data ) ) {
			return [];
		}
		return $data;
	}

	public static function save_rankings( $post_id, $rankings ) {
		foreach ( $rankings as &$rank ) {
			if ( isset( $rank['device_ids'] ) && is_array( $rank['device_ids'] ) ) {
				$rank['device_ids'] = array_slice( $rank['device_ids'], 0, 10 );
			}
		}
		return update_post_meta( $post_id, '_se_rankings', $rankings );
	}
}