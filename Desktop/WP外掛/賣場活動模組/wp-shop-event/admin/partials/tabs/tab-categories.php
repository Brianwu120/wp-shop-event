<?php defined( 'ABSPATH' ) || exit; 

// 取得目前的 Post ID
$post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;
// 讀取真實分類資料
$current_categories = [];
if ($post_id) {
    if (class_exists('Shop_Event_Category_Manager')) {
        $current_categories = Shop_Event_Category_Manager::get_categories($post_id);
    }
}
?>

<div class="se-categories-wrap">
    
    <div id="se-cat-list-view">
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px;">類別管理</h2>

        <div class="tab-controls" style="margin-bottom: 15px;">
            <button type="button" class="button button-primary" id="se-btn-to-add-parent">新增母分類</button>
            <button type="button" class="button button-primary" id="se-btn-to-add-child" style="margin-left: 5px;">新增子分類</button>
        </div>

        <div class="postbox se-postbox">
            <h2 class="hndle"><span>現有分類</span></h2>
            <div class="inside" style="padding: 0;">
                <table class="wp-list-table widefat fixed striped table-view-list se-category-table">
                    <thead>
                        <tr>
                            <th style="width: 30%;">名稱</th>
                            <th style="width: 20%;">類型</th>
                            <th style="width: 15%; text-align: center;">圖片連結</th>
                            <th>動作</th>
                        </tr>
                    </thead>
                    <tbody id="se-category-list-body">
                        <tr><td colspan="4" style="padding: 20px; text-align: center; color: #999;">載入中...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="se-cat-add-parent-view" style="display: none;">
        <div class="se-view-nav">
            <a href="#" class="se-back-to-list" style="text-decoration:none;">&larr; 返回類別管理</a>
        </div>
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px;">新增母分類</h2>
        
        <div class="postbox se-postbox" style="padding: 20px;">
            <div class="se-form-group">
                <label class="se-label">母分類名稱</label>
                <input type="text" id="se-new-parent-name" class="se-input-full">
            </div>
            <div class="se-form-group">
                <label class="se-label">母分類圖片 (連結)</label>
                <div>
                    <input type="text" id="se-new-parent-img" class="se-input-full">
                    <p class="description">請填入圖片連結。固定方形。</p>
                </div>
            </div>
            <div class="se-form-actions">
                <button type="button" class="button button-primary se-btn-save-parent">新增母分類</button>
            </div>
        </div>
    </div>

    <div id="se-cat-edit-parent-view" style="display: none;">
        <div class="se-view-nav">
            <a href="#" class="se-back-to-list" style="text-decoration:none;">&larr; 返回類別管理</a>
        </div>
        
        <h2 id="se-edit-parent-title" style="font-size: 20px; font-weight: 600; margin-bottom: 20px;">編輯母分類 : ...</h2>
        
        <div class="postbox se-postbox" style="padding: 20px;">
            <input type="hidden" id="se-edit-parent-id">
            <div class="se-form-group">
                <label class="se-label">母分類名稱</label>
                <input type="text" id="se-edit-parent-name" class="se-input-full">
            </div>
            <div class="se-form-group">
                <label class="se-label">母分類圖片 (連結)</label>
                <div>
                    <input type="text" id="se-edit-parent-img" class="se-input-full">
                    <p class="description">請填入圖片連結。固定方形。</p>
                </div>
            </div>
            <div class="se-form-actions">
                <button type="button" class="button button-primary" id="se-btn-update-parent">儲存變更</button>
            </div>
        </div>
    </div>

    <div id="se-cat-add-child-view" style="display: none;">
        <div class="se-view-nav">
            <a href="#" class="se-back-to-list" style="text-decoration:none;">&larr; 返回類別管理</a>
        </div>
        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px;">新增子分類</h2>
        
        <div class="postbox se-postbox" style="padding: 20px;">
            <div class="se-form-group">
                <label class="se-label">子分類名稱</label>
                <input type="text" id="se-new-child-name" class="se-input-full">
            </div>
            
            <div class="se-form-group">
                <label class="se-label">關聯母分類</label>
                <select id="se-new-child-parent-id" class="se-input-full">
                    <option value="">-- 選擇母分類 --</option>
                </select>
            </div>
            
            <div class="se-form-group">
                <label class="se-label">子分類圖片 (行動裝置)</label>
                <div>
                    <input type="text" id="se-new-child-img-mob" class="se-input-full">
                    <p class="description">請填入圖片連結。建議 768x384。</p>
                </div>
            </div>
            
            <div class="se-form-group">
                <label class="se-label">子分類圖片 (桌機)</label>
                <div>
                    <input type="text" id="se-new-child-img-desk" class="se-input-full">
                    <p class="description">請填入圖片連結。建議 1220x480。</p>
                </div>
            </div>
            
            <div class="se-form-actions">
                <button type="button" class="button button-primary se-btn-save-child">新增子分類</button>
            </div>
        </div>
    </div>

    <div id="se-cat-edit-child-view" style="display: none;">
        <div class="se-view-nav">
            <a href="#" class="se-back-to-list" style="text-decoration:none;">&larr; 返回類別管理</a>
        </div>
        
        <h2 id="se-edit-child-title" style="font-size: 20px; font-weight: 600; margin-bottom: 15px;">編輯子分類 : ...</h2>
        
        <div style="margin-bottom: 20px;">
            <button type="button" class="button button-primary" id="se-btn-update-child">儲存變更</button>
        </div>
        
        <div class="postbox se-postbox" style="padding: 20px; margin-bottom: 20px;">
            <h3 class="hndle" style="margin:0 0 15px 0; padding:0; background:none; border:none; color:#1d2327;">編輯類別資訊</h3>
            <hr style="margin: 0 0 20px 0; border-bottom: 1px solid #eee;">
            
            <div class="se-form-group">
                <label class="se-label">子分類名稱</label>
                <input type="text" id="se-edit-child-name" class="se-input-full">
            </div>
            <div class="se-form-group">
                <label class="se-label">關聯母分類</label>
                <select id="se-edit-child-parent-id" class="se-input-full"></select>
            </div>
            <div class="se-form-group">
                <label class="se-label">行動裝置 (連結)</label>
                <input type="text" id="se-edit-child-img-mob" class="se-input-full">
            </div>
            <div class="se-form-group">
                <label class="se-label">桌機 (連結)</label>
                <input type="text" id="se-edit-child-img-desk" class="se-input-full">
            </div>
        </div>

        <div class="se-edit-grid">
            <div class="postbox se-postbox">
                <h3 class="hndle"><span>關聯產品 (拖曳排序)</span></h3>
                <div class="inside">
                    <p class="description" style="margin-bottom: 10px;">從右側裝置庫新增產品到此分類中。</p>
                    <div class="se-drop-zone" style="background:#f9f9f9; padding: 10px; min-height: 200px; border:1px dashed #ccc;">
                        <ul id="se-associated-list" class="se-sortable-list"></ul>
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
    window.seCategories = <?php echo json_encode($current_categories); ?>;
</script>