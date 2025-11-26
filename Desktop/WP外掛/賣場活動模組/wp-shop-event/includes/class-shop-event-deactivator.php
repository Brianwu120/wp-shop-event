<?php

defined( 'ABSPATH' ) || exit;

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 */
class WP_Shop_Event_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// 刷新重寫規則，確保原本被 'shop_event' CPT 佔用的網址規則被移除
		flush_rewrite_rules();
	}

}