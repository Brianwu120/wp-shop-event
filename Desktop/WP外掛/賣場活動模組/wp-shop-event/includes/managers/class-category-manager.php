<?php

defined( 'ABSPATH' ) || exit;

/**
 * Category Manager
 * 職責：管理活動的分類結構 (母分類 -> 子分類 -> 裝置ID列表)
 * 資料儲存：以 JSON 格式存於 post_meta '_se_categories' 中
 */
class Shop_Event_Category_Manager {

	/**
	 * 取得分類結構
	 * * @param int $post_id 活動 ID
	 * @return array
	 */
	public static function get_categories( $post_id ) {
		$data = get_post_meta( $post_id, '_se_categories', true );
		if ( ! is_array( $data ) ) {
			return []; // 預設空陣列
		}
		return $data;
	}

	/**
	 * 儲存分類結構
	 * * @param int $post_id
	 * @param array $categories 前端傳來的分類陣列
	 * @return int|bool Meta ID or false
	 */
	public static function save_categories( $post_id, $categories ) {
		// 這裡可以加入資料驗證邏輯，例如確保 ID 是數字
		// Sanitize structure recursively if needed
		return update_post_meta( $post_id, '_se_categories', $categories );
	}

	/**
	 * 取得指定分類下的裝置 ID 列表
	 * (供 Data Aggregator 使用)
	 */
	public static function get_device_ids_by_category( $post_id, $cat_id ) {
		$cats = self::get_categories( $post_id );
		
		// 遍歷尋找對應的 category id (假設結構中有 id 欄位)
		foreach ( $cats as $parent ) {
			if ( isset($parent['children']) ) {
				foreach ( $parent['children'] as $child ) {
					if ( isset($child['id']) && $child['id'] == $cat_id ) {
						return isset($child['device_ids']) ? $child['device_ids'] : [];
					}
				}
			}
		}
		return [];
	}
}