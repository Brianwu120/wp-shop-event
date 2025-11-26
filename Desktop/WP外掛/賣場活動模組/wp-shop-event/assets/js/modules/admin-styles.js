/**
 * WP Shop Event - Module: Styles
 * 職責：管理賣場外觀樣式 (CSS 變數設定與預覽)
 */
(function($) {
    'use strict';

    // 確保 Core 已經載入
    if (typeof window.ShopEventAdmin === 'undefined') return;

    window.ShopEventAdmin.modules.Styles = {
        
        init: function(Core) {
            this.config = Core.config;
            this.bindEvents();
        },

        bindEvents: function() {
            var self = this;

            // 即時預覽顏色
            $('.se-color-input').on('input', function() {
                var color = $(this).val();
                $(this).closest('tr').find('.se-color-preview').css('background-color', color);
            });

            // 儲存樣式
            $('#se-save-styles-btn').on('click', function(e) {
                e.preventDefault();
                self.saveStyles();
            });
        },

        saveStyles: function() {
            var self = this;
            var data = {};
            
            // 收集所有 name="styles[...]" 的輸入框
            $('#se-styles-form').find('input').each(function() {
                // 這裡我們需要提取 key，例如 styles[--se-primary-color] -> --se-primary-color
                // 但簡單的做法是直接序列化表單，或者手動組裝
                var nameAttr = $(this).attr('name');
                if (nameAttr && nameAttr.indexOf('styles[') === 0) {
                    var key = nameAttr.replace('styles[', '').replace(']', '');
                    data[key] = $(this).val();
                }
            });

            $.post(this.config.ajax_url, {
                action: 'se_save_settings',
                nonce: this.config.nonce,
                post_id: this.config.post_id,
                tab: 'styles',
                data: data
            }, function(res) {
                if (res.success) {
                    alert('樣式已更新');
                } else {
                    alert('儲存失敗');
                }
            });
        }
    };

})(jQuery);