<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Campaign_Manager {

	public static function save_hot_config( $post_id, $config ) {
		return update_post_meta( $post_id, '_se_hot_config', $config );
	}

	public static function save_special_config( $post_id, $config ) {
		return update_post_meta( $post_id, '_se_special_config', $config );
	}

	public static function get_hot_products( $post_id ) {
		$config = get_post_meta( $post_id, '_se_hot_config', true );
		$items = isset( $config['items'] ) ? $config['items'] : [];

		// [正式版] 移除自動補齊 (Auto-fill) 邏輯
		// 僅回傳實際設定的項目
		return $items;
	}

	public static function get_special_products( $post_id ) {
		$config = get_post_meta( $post_id, '_se_special_config', true );
		$items = isset( $config['items'] ) ? $config['items'] : [];

		$now = time();
		$active_items = [];

		foreach ( $items as $item ) {
			if ( isset($item['end']) && $item['end'] > $now ) {
				$active_items[] = $item;
			}
		}

		return $active_items;
	}
}