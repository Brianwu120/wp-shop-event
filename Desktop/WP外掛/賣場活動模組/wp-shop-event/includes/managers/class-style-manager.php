<?php

defined( 'ABSPATH' ) || exit;

/**
 * Style Manager
 * 職責：管理 CSS 變數 (Styles)
 */
class Shop_Event_Style_Manager {

	public static function get_styles( $post_id ) {
		$styles = get_post_meta( $post_id, '_se_styles', true );
		if ( ! is_array( $styles ) ) {
			// 預設樣式
			return [
				'--se-primary-color' => '#dc2626', // Red-600
				'--se-bg-color' => '#f3f4f6',
			];
		}
		return $styles;
	}

	public static function save_styles( $post_id, $styles ) {
		// 簡單的 Sanitize
		$clean_styles = [];
		foreach ( $styles as $key => $val ) {
			$clean_styles[ sanitize_text_field( $key ) ] = sanitize_text_field( $val );
		}
		return update_post_meta( $post_id, '_se_styles', $clean_styles );
	}
}