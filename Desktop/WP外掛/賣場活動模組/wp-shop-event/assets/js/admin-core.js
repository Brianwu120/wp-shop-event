/**
 * WP Shop Event - Admin Core
 * 職責：定義 Namespace、路由 (Tabs)、初始化模組
 */
(function($) {
    'use strict';

    // 定義全域 Namespace，讓其他模組可以掛載
    window.ShopEventAdmin = {
        // 從 PHP 傳來的設定 (wp_localize_script)
        config: (typeof shopEventConfig !== 'undefined') ? shopEventConfig : {},
        
        // 模組註冊區
        modules: {},

        // 核心初始化
        init: function() {
            this.setupTabs();
            this.initModules();
            
            // 處理直接存取特定 Tab 的 Hash (例如重整後)
            if ($('.se-nav-tab-wrapper').length > 0) {
                this.checkHash();
            } else {
                $('.se-standalone-form').show();
            }
        },

        // 初始化所有已註冊的模組
        initModules: function() {
            var self = this;
            Object.keys(this.modules).forEach(function(key) {
                if (typeof self.modules[key].init === 'function') {
                    try {
                        self.modules[key].init(self);
                    } catch (e) {
                        console.error('[ShopEvent] Module Init Error (' + key + '):', e);
                    }
                }
            });
        },

        // --- Tab 路由邏輯 ---
        setupTabs: function() {
            var self = this;
            
            // 點擊 Tab
            $(document).on('click', '.se-nav-tab', function(e) { 
                e.preventDefault(); 
                var target = $(this).attr('href').substring(1);
                self.switchTab(target); 
            });

            // 點擊儀表板內的連結跳轉 Tab
            $(document).on('click', '.se-nav-tab-link', function(e) { 
                e.preventDefault(); 
                var target = $(this).attr('href').substring(1);
                $('.se-nav-tab[href="#' + target + '"]').click(); 
            });

            // 監聽瀏覽器上一頁/下一頁
            $(window).on('hashchange', function() { 
                if ($('.se-nav-tab-wrapper').length) self.checkHash(); 
            });
        },

        checkHash: function() { 
            var hash = window.location.hash.substring(1); 
            this.switchTab(hash || 'tab-dashboard'); 
        },

        switchTab: function(tabId) { 
            var $t = $('#' + tabId); 
            if (!$t.length) return; 

            // UI 切換
            $('.se-nav-tab').removeClass('nav-tab-active'); 
            $('.se-tab-content').removeClass('active').hide(); 
            
            $t.addClass('active').show(); 
            $('.se-nav-tab[href="#' + tabId + '"]').addClass('nav-tab-active');

            // 觸發自定義事件，讓模組知道 Tab 切換了 (例如圖表重繪)
            $(document).trigger('se:tab-changed', [tabId]);
            
            // 更新 URL Hash (不觸發 reload)
            if(history.pushState) {
                history.pushState(null, null, '#' + tabId);
            } else {
                window.location.hash = tabId;
            }
        }
    };

    // 當 DOM 準備好時啟動
    $(document).ready(function() {
        window.ShopEventAdmin.init();
    });

})(jQuery);