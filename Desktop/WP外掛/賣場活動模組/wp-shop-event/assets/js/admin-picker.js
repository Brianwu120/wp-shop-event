/**
 * WP Shop Event - Device Picker (Sidebar)
 * 負責處理裝置搜尋與拖曳資料來源 (用於 排行榜 & 熱門/特惠 Tab)
 */
jQuery(document).ready(function($) {
    'use strict';

    // 取得全域設定
    // const config = shopEventConfig; 

    var Picker = {
        init: function() {
            this.bindSearch();
            this.initDraggable();
        },

        bindSearch: function() {
            var self = this;
            var timeout = null;

            $('.se-device-search-input').on('keyup', function() {
                var $input = $(this);
                var keyword = $input.val();
                var $targetList = $('.se-picker-list-target'); // 對應 sidebar 的 UL

                if (timeout) clearTimeout(timeout);

                timeout = setTimeout(function() {
                    self.doSearch(keyword, $targetList);
                }, 500); 
            });
        },

        doSearch: function(keyword, $list) {
            // 允許空字串 (顯示預設)
            if (keyword === undefined) keyword = '';

            // Loading 狀態
            $list.html('<li style="padding:20px; text-align:center; color:#999;">搜尋中...</li>');

            $.ajax({
                url: shopEventConfig.ajax_url,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'se_search_devices',
                    nonce: shopEventConfig.nonce,
                    keyword: keyword
                },
                success: function(response) {
                    if (response.success) {
                        Picker.renderList($list, response.data);
                    } else {
                        $list.html('<li style="padding:20px; text-align:center;">' + (response.data || '搜尋失敗') + '</li>');
                    }
                },
                error: function() {
                    $list.html('<li style="padding:20px; text-align:center; color:red;">連線錯誤</li>');
                }
            });
        },

        renderList: function($list, devices) {
            $list.empty();
            if (devices.length === 0) {
                $list.html('<li style="padding:20px; text-align:center;">找不到相關裝置</li>');
                return;
            }

            // [Style Update] 使用新的列表樣式 (.se-picker-item-row)
            devices.forEach(function(device) {
                // data-device 屬性儲存完整 JSON，方便拖曳時讀取
                // 注意：這裡需要轉義引號以免 HTML 屬性破裂
                var deviceJson = JSON.stringify(device).replace(/"/g, '&quot;');
                
                var itemHtml = `
                    <li class="se-picker-item-row se-picker-item" draggable="true" data-device="${deviceJson}">
                        <span class="se-picker-name">${device.name}</span>
                        <div class="se-picker-action">
                            <button type="button" class="button button-small se-add-btn">新增</button>
                        </div>
                    </li>
                `;
                $list.append(itemHtml);
            });

            // 重新綁定拖曳與點擊事件
            this.initDraggable();
        },

        initDraggable: function() {
            // 1. 綁定 HTML5 Drag API (供拖曳到 Dropzone)
            $('.se-picker-item').on('dragstart', function(e) {
                var deviceData = $(this).attr('data-device'); 
                e.originalEvent.dataTransfer.setData('application/json', deviceData);
                e.originalEvent.dataTransfer.effectAllowed = 'copy';
            });

            // 2. 綁定按鈕點擊新增 (觸發全域事件，讓各模組自己去監聽)
            $('.se-add-btn').off('click').on('click', function(e) {
                e.preventDefault();
                var $item = $(this).closest('li');
                var deviceData = JSON.parse($item.attr('data-device'));
                
                // 觸發自定義事件 se:device-added
                // 參數: [event, deviceObject]
                $(document).trigger('se:device-added', [deviceData]);
            });
        }
    };

    Picker.init();
});