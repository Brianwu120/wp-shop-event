<?php defined( 'ABSPATH' ) || exit; ?>

<div class="se-dashboard-grid">
    
    <div class="postbox se-postbox">
        <h2 class="hndle"><span>1. 類別管理</span></h2>
        <div class="inside">
            <p>管理「母分類」和「子分類」，並設定分類下的關聯產品。</p>
            <a href="#tab-categories" class="button button-primary se-nav-tab-link">前往管理類別</a>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>2. 裝置管理 (產品庫)</span></h2>
        <div class="inside">
            <p>管理此活動的核心產品資料庫。</p>
            <button type="button" class="button button-primary" disabled>已整合外部裝置庫</button>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>3. 排行榜管理</span></h2>
        <div class="inside">
            <p>新增或編輯不同的排行榜。</p>
            <a href="#tab-rankings" class="button button-primary se-nav-tab-link">管理排行榜</a>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>熱門/特惠</span></h2>
        <div class="inside">
            <p>管理「熱門商品」和「本日特惠」。</p>
            <div style="display:flex; gap:10px; flex-direction:column;">
                <a href="#tab-hot-special" class="button button-secondary se-nav-tab-link">管理熱門商品</a>
                <a href="#tab-hot-special" class="button button-secondary se-nav-tab-link">管理特惠</a>
            </div>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>廣告/樣式</span></h2>
        <div class="inside">
            <p>管理彈出式廣告和 CSS 樣式。</p>
            <div style="display:flex; gap:10px; flex-direction:column;">
                <button type="button" class="button button-secondary" disabled>廣告管理 (Coming Soon)</button>
                <a href="#tab-styles" class="button button-secondary se-nav-tab-link">賣場樣式管理</a>
            </div>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>成效管理</span></h2>
        <div class="inside">
            <p>查看所有點擊和轉換的詳細數據。</p>
            <a href="#tab-analytics" class="button button-secondary se-nav-tab-link">查看詳細成效</a>
        </div>
    </div>

</div>

<script>
jQuery(document).ready(function($){
    // 讓儀表板內的按鈕也能觸發主 App 的 Tab 切換
    $('.se-nav-tab-link').click(function(e){
        e.preventDefault();
        var target = $(this).attr('href').substring(1);
        $('.se-nav-tab[href="#'+target+'"]').click();
    });
});
</script>