<?php

defined( 'ABSPATH' ) || exit;

class Shop_Event_Post_Type_Registrar {

	public function register() {
		$labels = array(
			'name'                  => '賣場活動', // 母分類名稱
			'singular_name'         => '賣場活動',
			'menu_name'             => '賣場活動',
			'all_items'             => '賣場活動管理', // 這裡的名稱會被 WP 使用
			'add_new'               => '新增活動',
			'add_new_item'          => '新增賣場活動',
			'edit_item'             => '編輯活動',
			'new_item'              => '新活動',
			'view_item'             => '檢視活動',
			'search_items'          => '搜尋活動',
			'not_found'             => '找不到活動',
			'not_found_in_trash'    => '回收桶中無活動',
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true, // [修正] 改回 true，讓我們可以掛載子選單
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'shop-event' ),
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-store',
			'supports'           => array( 'title' ),
			'show_in_rest'       => false,
		);

		register_post_type( 'shop_event', $args );
	}
}