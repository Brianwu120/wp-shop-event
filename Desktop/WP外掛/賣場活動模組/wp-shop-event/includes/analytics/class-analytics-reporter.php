<?php

defined( 'ABSPATH' ) || exit;

/**
 * Analytics Reporter
 * 職責：從資料庫撈取數據，提供給後台圖表使用
 */
class Shop_Event_Analytics_Reporter {

	/**
	 * 取得特定類型的排行數據
	 * * @param int $event_id
	 * @param string $type (e.g., 'product_click')
	 * @param int $limit
	 * @return array
	 */
	public static function get_top_items( $event_id, $type, $limit = 5 ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'shopevent_analytics';

		// 聚合查詢：加總所有日期的 count
		$sql = "SELECT target_id, SUM(count) as total_count 
				FROM $table_name 
				WHERE event_id = %d AND type = %s 
				GROUP BY target_id 
				ORDER BY total_count DESC 
				LIMIT %d";

		$results = $wpdb->get_results( $wpdb->prepare( $sql, $event_id, $type, $limit ), ARRAY_A );

		// 這裡通常需要將 target_id (device_id) 轉換為可讀名稱
		// 我們在 Controller 層再呼叫 Bridge 進行轉換，這裡只回傳 ID 與數字
		return $results;
	}

	/**
	 * 取得總覽數據 (用於 Dashboard 頂部卡片)
	 */
	public static function get_summary_stats( $event_id ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'shopevent_analytics';
		
		$sql = "SELECT type, SUM(count) as total FROM $table_name WHERE event_id = %d GROUP BY type";
		$results = $wpdb->get_results( $wpdb->prepare( $sql, $event_id ), ARRAY_A );
		
		$stats = [];
		foreach ($results as $row) {
			$stats[$row['type']] = $row['total'];
		}
		return $stats;
	}
}