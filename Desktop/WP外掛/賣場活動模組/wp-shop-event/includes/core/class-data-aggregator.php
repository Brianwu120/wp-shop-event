<?php

defined( 'ABSPATH' ) || exit;

/**
 * Data Aggregator
 * 職責：將 Post Meta (設定) 與 Device Bridge (產品資料) 合併，產出前端需要的 JSON。
 */
class Shop_Event_Data_Aggregator {

	private $event_id;

	public function __construct( $event_id ) {
		$this->event_id = $event_id;
	}

	/**
	 * 取得完整的前端資料結構
	 */
	public function get_frontend_data() {
		return array(
			'categories' => $this->fetch_categories(),
			'rankings'   => $this->fetch_rankings(),
			'hot'        => $this->fetch_hot_products(),
			'special'    => $this->fetch_special_products(),
			'styles'     => $this->fetch_styles(),
		);
	}

	/**
	 * 1. 處理分類 (Categories)
	 */
	private function fetch_categories() {
		// 從 Meta 讀取設定 (由 Category Manager 儲存)
		$cats_meta = get_post_meta( $this->event_id, '_se_categories', true );
		
		if ( empty( $cats_meta ) ) {
			// 預設空結構
			return ['mother' => [], 'child' => []];
		}
		
		// 這裡需要轉換結構給前端 Mockup 使用
		// Mockup 結構: { 'iPhone': ['iPhone 16', ...], ... }
		// 以及對應的產品資料
		
		// 暫時回傳 Meta 原樣，待 Manager 實作確定後微調
		return $cats_meta;
	}

	/**
	 * 2. 處理特惠 (Special) - 需計算倒數與折扣
	 */
	private function fetch_special_products() {
		// 讀取設定: [{id: 101, end_time: timestamp, tags: ['贈品']}]
		$config = get_post_meta( $this->event_id, '_se_special_config', true );
		$items = isset( $config['items'] ) ? $config['items'] : [];
		
		if ( empty( $items ) ) return [];

		// 提取所有 ID 去問 Bridge
		$ids = array_column( $items, 'id' );
		$devices = Shop_Event_Device_Bridge::get_devices_by_ids( $ids );

		$result = [];
		foreach ( $items as $item ) {
			$id = $item['id'];
			if ( isset( $devices[ $id ] ) ) {
				$d = $devices[ $id ];
				
				// 計算折扣 (整數)
				$discount = ($d['price_orig'] > 0) ? round( ($d['price_sale'] / $d['price_orig']) * 100 ) : 0;
				if ($discount > 0 && $discount < 100) $discount = $discount / 10; // 轉成折數 (例如 90 -> 9折) ? 
				// Mockup 是顯示 "93折", 所以應該是 round((sale/orig)*100)
				$discount_display = ($d['price_orig'] > 0) ? round( ($d['price_sale'] / $d['price_orig']) * 100 ) : 0;

				$result[] = [
					'id'        => $id,
					'name'      => $d['name'],
					'image'     => $d['img'],
					'original'  => $d['price_orig'],
					'sale'      => $d['price_sale'],
					'discount'  => $discount_display,
					'endTime'   => isset($item['end']) ? ($item['end'] - time()) : 0, // 剩餘秒數
					'tags'      => isset($item['tags']) ? $item['tags'] : []
				];
			}
		}
		return $result;
	}

	private function fetch_rankings() {
		// 類似邏輯：讀取 _se_rankings -> 呼叫 Bridge -> 組裝
		return get_post_meta( $this->event_id, '_se_rankings', true ) ?: [];
	}

	private function fetch_hot_products() {
		// 類似邏輯：讀取 _se_hot_config -> 呼叫 Bridge -> 組裝
		return [];
	}

	private function fetch_styles() {
		return get_post_meta( $this->event_id, '_se_styles', true ) ?: [];
	}
}