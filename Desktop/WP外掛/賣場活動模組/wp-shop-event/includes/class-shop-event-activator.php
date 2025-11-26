<?php

defined( 'ABSPATH' ) || exit;

class WP_Shop_Event_Activator {

	public static function activate() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'shopevent_analytics';
		$charset_collate = $wpdb->get_charset_collate();

		// 建立成效分析表
		// event_id: 關聯的 Post ID
		// type: 點擊類型 (category, product, ranking)
		// target_id: 被點擊的對象 ID
		// report_date: 日期 (用於每日報表)
		$sql = "CREATE TABLE $table_name (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			event_id bigint(20) NOT NULL,
			type varchar(50) NOT NULL,
			target_id varchar(50) NOT NULL,
			report_date date NOT NULL,
			count mediumint(9) DEFAULT 0,
			PRIMARY KEY  (id),
			KEY event_id (event_id),
			KEY type (type),
			KEY report_date (report_date)
		) $charset_collate;";

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( $sql );

		// 觸發重寫規則刷新 (確保 CPT URL 生效)
		flush_rewrite_rules();
	}
}