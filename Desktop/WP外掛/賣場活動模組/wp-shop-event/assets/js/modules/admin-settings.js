/**
 * WP Shop Event - Module: Settings
 * 職責：處理基本資料 (標題、時間) 的儲存
 */
(function($) {
    'use strict';

    // 確保 Core 已經載入
    if (typeof window.ShopEventAdmin === 'undefined') return;

    window.ShopEventAdmin.modules.Settings = {
        
        init: function(Core) {
            this.config = Core.config;
            this.bindEvents();
        },

        bindEvents: function() {
            var self = this;

            // 監聽儲存按鈕
            $('#se-save-activity-btn').on('click', function(e) {
                e.preventDefault();
                self.saveBasicInfo();
            });
        },

        saveBasicInfo: function() {
            var self = this;
            var $btn = $('#se-save-activity-btn');
            var $spinner = $btn.next('.spinner');
            var form = $('#se-activity-form');
            var rawData = {};

            // 簡單收集表單資料
            form.find('input').each(function() {
                rawData[this.name] = $(this).val();
            });

            // UI Loading 狀態
            $btn.prop('disabled', true);
            $spinner.addClass('is-active');

            $.post(this.config.ajax_url, {
                action: 'se_save_settings',
                nonce: this.config.nonce,
                post_id: this.config.post_id,
                tab: 'basic_info',
                data: {
                    title: rawData.se_activity_name,
                    name_en: rawData.se_activity_name_en,
                    start_date: rawData.se_start_date,
                    start_time: rawData.se_start_time,
                    end_date: rawData.se_end_date,
                    end_time: rawData.se_end_time
                }
            }, function(res) {
                $btn.prop('disabled', false);
                $spinner.removeClass('is-active');

                if (res.success) {
                    alert('儲存成功');
                    // 如果是新增模式，需要跳轉到編輯頁
                    if (res.data.redirect_url) {
                        window.location.href = res.data.redirect_url;
                    }
                } else {
                    alert('儲存失敗：' + (res.data || '未知錯誤'));
                }
            }).fail(function() {
                $btn.prop('disabled', false);
                $spinner.removeClass('is-active');
                alert('連線錯誤，請稍後再試');
            });
        }
    };

})(jQuery);