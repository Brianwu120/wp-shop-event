/**
 * WP Shop Event - Admin Charts
 * 負責繪製簡單的橫條圖
 */
jQuery(document).ready(function($) {
    'use strict';

    // 監聽 Tab 切換，當切換到 Analytics 時才執行動畫
    $('.se-nav-tab[href="#tab-analytics"]').on('click', function() {
        renderCharts();
    });

    // 如果重新整理就在該頁面，也要執行
    if (window.location.hash === '#tab-analytics') {
        setTimeout(renderCharts, 500);
    }

    function renderCharts() {
        $('.se-bar-fill').each(function() {
            var $bar = $(this);
            var width = $bar.data('width'); // e.g., "70%"
            if (width) {
                $bar.css('width', width);
            }
        });
    }
});