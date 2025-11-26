<?php defined( 'ABSPATH' ) || exit; 

// 取得目前的 Post ID 與現有排行榜資料
$post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
$current_rankings = [];
if ($post_id && class_exists('Shop_Event_Ranking_Manager')) {
    $current_rankings = Shop_Event_Ranking_Manager::get_rankings($post_id);
}
?>

<div class="se-rankings-wrap">

    <div id="se-rank-list-view">
        <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 24px; font-weight: 600; margin: 0; color: #1d2327;">排行榜管理</h2>
            <button type="button" class="button button-primary" id="se-btn-add-rank">新增排行榜</button>
        </div>

        <div class="postbox se-postbox">
            <h2 class="hndle" style="padding: 15px 20px;"><span>管理現有排行榜</span></h2>
            <div class="inside" style="padding: 20px;">
                <p class="description" style="margin: 0 0 20px 0; font-size: 14px;">點擊「編輯排行榜」來調整產品排序。</p>
                
                <div id="se-ranking-cards-container">
                    <p style="color:#999; padding: 20px 0; text-align:center;">載入中...</p>
                </div>
            </div>
        </div>
    </div>

    <div id="se-rank-edit-view" style="display: none;">
        <div class="se-view-nav">
            <a href="#" class="se-back-to-rank-list" style="text-decoration:none;">&larr; 返回排行榜管理</a>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 id="se-edit-rank-title" style="font-size: 24px; font-weight: 600; margin: 0;">新增排行榜</h2> <button type="button" class="button-link-delete se-btn-delete-current-rank" style="display:none; color: #b32d2e; text-decoration: underline; background: none; border: none; cursor: pointer;">刪除此榜單</button>
        </div>
        
        <div style="margin-bottom: 20px;">
            <button type="button" class="button button-primary" id="se-btn-save-current-rank">儲存變更</button>
        </div>

        <input type="hidden" id="se-edit-rank-id">

        <div class="postbox se-postbox" style="padding: 20px; margin-bottom: 20px;">
            <h3 class="hndle" style="margin:0 0 15px 0; padding:0; background:none; border:none; color:#1d2327; font-size: 16px;">編輯排行榜資訊</h3>
            <hr style="margin: 0 0 20px 0; border-bottom: 1px solid #eee;">
            
            <div class="se-form-group">
                <label class="se-label">排行榜名稱</label>
                <input type="text" id="se-rank-name-input" class="se-input-full" placeholder="例如：旗艦機排行">
            </div>
            <div class="se-form-group">
                <label class="se-label">排行榜圖示 (連結)</label>
                <div>
                    <input type="text" id="se-rank-icon-input" class="se-input-full" placeholder="https://...">
                    <p class="description">允許新增圖片連結。</p>
                </div>
            </div>
        </div>

        <div class="se-edit-grid">
            <div class="postbox se-postbox">
                <h3 class="hndle"><span>已選產品 (拖曳排序) (<span id="se-rank-count">0</span>/10)</span></h3>
                <div class="inside">
                    <p class="description" style="margin-bottom: 10px;">請拖曳以下項目來排序 (最多10個)：</p>
                    <div class="se-drop-zone se-ranking-dropzone" style="background:#f9f9f9; padding: 10px; min-height: 200px; border:1px dashed #ccc;">
                        <ul id="se-current-rank-list" class="se-sortable-list"></ul>
                    </div>
                </div>
            </div>

            <div class="postbox se-postbox">
                <h3 class="hndle"><span>從裝置庫新增 (點擊加入)</span></h3>
                <div class="inside se-inside-top">
                    <input type="search" id="se-picker-search" placeholder="搜尋裝置..." class="se-input-full" style="width:100%; margin-bottom: 0;">
                    <ul id="se-picker-list" class="se-picker-list-scroll">
                        <li style="text-align:center; color:#999; padding:20px;">請輸入關鍵字搜尋...</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    window.seRankings = <?php echo json_encode($current_rankings); ?>;
</script>