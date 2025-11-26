<?php

defined( 'ABSPATH' ) || exit;

/**
 * Analytics Recorder
 * 職責：接收前端點擊事件，寫入自定義資料表
 */
class Shop_Event_Analytics_Recorder {

	/**
	 * 記錄點擊
	 * * @param int $event_id 活動 ID
	 * @param string $type 類型 (category, product, ranking)
	 * @param string $target_id 目標 ID
	 * @return bool
	 */
	public static function record_click( $event_id, $type, $target_id ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'shopevent_analytics';
		$today = current_time( 'Y-m-d' );

		// 1. 嘗試更新現有紀錄 (同活動、同類型、同目標、同日期)
		// 這樣可以大幅減少資料庫行數 (Row count)
		$updated = $wpdb->query( $wpdb->prepare(
			"UPDATE $table_name 
			 SET count = count + 1 
			 WHERE event_id = %d AND type = %s AND target_id = %s AND report_date = %s",
			$event_id, $type, $target_id, $today
		) );

		// 2. 如果沒有更新到任何行，表示是今天的第一筆，則執行插入
		if ( $updated === 0 ) {
			$inserted = $wpdb->insert(
				$table_name,
				array(
					'event_id'    => $event_id,
					'type'        => $type,
					'target_id'   => $target_id,
					'report_date' => $today,
					'count'       => 1
				),
				array( '%d', '%s', '%s', '%s', '%d' )
			);
			return false !== $inserted;
		}

		return true;
	}
}