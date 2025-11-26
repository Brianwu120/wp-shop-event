<?php

defined( 'ABSPATH' ) || exit;

/**
 * Device Bridge
 * 職責：負責與外部 "Device Manager" (裝置庫) 外掛溝通。
 * 整合模式：Direct Post Type & Meta Access (直接存取)
 */
class Shop_Event_Device_Bridge {

	const CPT_DEVICE = 'device';

	// 對應 Device Manager 的 Meta Keys
	const META_STATUS      = '_status';
	const META_IMAGE_URL   = '_image_url';
	const META_PRICE_ORIG  = '_original_price';
	const META_PRICE_SALE  = '_sale_price';
	const META_SPEC        = '_spec';

	private static function has_real_source() {
		return post_type_exists( self::CPT_DEVICE );
	}

	/**
	 * 搜尋裝置 (供後台 AJAX Picker 使用)
	 * @param string $keyword
	 * @return array
	 */
	public static function search_devices( $keyword ) {
		// 若無真實來源，回傳空
		if ( ! self::has_real_source() ) {
			return [];
		}

		$args = [
			// [修正 2] 強制過濾：只撈取「上架 (active)」的裝置
			'meta_query' => [
				[
					'key'   => self::META_STATUS,
					'value' => 'active', 
				]
			]
		];

		if ( empty( $keyword ) ) {
			// [修正 1] 預設 (無關鍵字)：隨機顯示 5 筆
			$args['posts_per_page'] = 5;
			$args['orderby']        = 'rand';
		} else {
			// 搜尋模式：顯示 20 筆，依關聯度或日期
			$args['s']              = $keyword;
			$args['posts_per_page'] = 20;
			$args['orderby']        = 'date';
			$args['order']          = 'DESC';
		}

		return self::query_real_devices( $args );
	}

	/**
	 * 根據 ID 列表取得裝置詳情
	 * (注意：這裡不過濾狀態，以免已關聯但後來下架的商品在左側列表憑空消失)
	 */
	public static function get_devices_by_ids( $ids ) {
		if ( empty( $ids ) || ! is_array( $ids ) || ! self::has_real_source() ) return [];

		$raw_devices = self::query_real_devices( [
			'post__in'       => $ids,
			'posts_per_page' => -1,
			'orderby'        => 'post__in'
		] );

		$result = [];
		foreach ( $raw_devices as $d ) {
			$result[ $d['id'] ] = $d;
		}
		return $result;
	}

	/**
	 * [核心] 執行 WP_Query
	 */
	private static function query_real_devices( $args ) {
		$defaults = [
			'post_type'   => self::CPT_DEVICE,
			'post_status' => 'publish',
		];

		$query_args = wp_parse_args( $args, $defaults );
		$query = new WP_Query( $query_args );
		$formatted_data = [];

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pid = get_the_ID();

				// 讀取 Meta
				$img_url    = get_post_meta( $pid, self::META_IMAGE_URL, true );
				$price_orig = get_post_meta( $pid, self::META_PRICE_ORIG, true );
				$price_sale = get_post_meta( $pid, self::META_PRICE_SALE, true );
				$spec       = get_post_meta( $pid, self::META_SPEC, true );
				$status     = get_post_meta( $pid, self::META_STATUS, true );

				if ( empty( $img_url ) ) {
					$img_url = ''; 
				}

				// 取得品牌
				$brands = wp_get_object_terms( $pid, 'device_brand', [ 'fields' => 'names' ] );
				$brand_name = ! empty( $brands ) && ! is_wp_error( $brands ) ? $brands[0] . ' ' : '';

				// 標示狀態 (僅供辨識，search_devices 已排除下架，但在 get_devices_by_ids 可能會用到)
				$status_label = ($status !== 'active') ? ' (下架中)' : '';

				// [新功能] 組合名稱：品牌 + 裝置 + 規格 + 狀態
				// 例如: "Apple iPhone 17 128GB"
				$spec_display = ! empty( $spec ) ? ' ' . $spec : '';
				
				$formatted_data[] = [
					'id'         => $pid,
					'name'       => $brand_name . get_the_title() . $spec_display . $status_label,
					'img'        => $img_url,
					'price_orig' => is_numeric( $price_orig ) ? (int)$price_orig : 0,
					'price_sale' => is_numeric( $price_sale ) ? (int)$price_sale : 0,
					'spec'       => $spec,
				];
			}
			wp_reset_postdata();
		}

		return $formatted_data;
	}
}