<?php defined( 'ABSPATH' ) || exit; ?>

<div class="se-analytics-header" style="margin-bottom: 20px; padding: 10px; background: #fff; border: 1px solid #c3c4c7;">
    <label>區間查詢：</label>
    <select id="se-analytics-range">
        <option value="7">最近 7 天</option>
        <option value="30">最近 30 天</option>
        <option value="90">最近一季</option>
    </select>
    <button type="button" class="button button-primary" id="se-refresh-analytics">更新報表</button>
</div>

<div class="se-dashboard-grid">
    
    <div class="postbox se-postbox">
        <h2 class="hndle"><span>熱門分類點擊 (Top 5)</span></h2>
        <div class="inside se-bar-chart" id="se-chart-cats">
            <p style="color:#999;">載入數據中...</p>
        </div>
    </div>

    <div class="postbox se-postbox">
        <h2 class="hndle"><span>熱門產品點擊 (Top 5)</span></h2>
        <div class="inside se-bar-chart" id="se-chart-products">
            <p style="color:#999;">載入數據中...</p>
        </div>
    </div>

</div>