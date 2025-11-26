<?php defined( 'ABSPATH' ) || exit; ?>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    
    <div style="flex: 2; min-width: 300px;">
        
        <div class="postbox se-postbox">
            <h2 class="hndle"><span>熱門商品管理</span></h2>
            <div class="inside">
                <p>
                    <label>
                        <input type="radio" name="se_hot_mode" value="auto" checked> 
                        <strong>自動模式</strong> (依點擊數自動排序，不足時隨機補齊)
                    </label>
                </p>
                <p>
                    <label>
                        <input type="radio" name="se_hot_mode" value="custom"> 
                        <strong>自定義模式</strong> (手動指定)
                    </label>
                </p>
                
                <div id="se-hot-custom-zone" style="display:none; margin-top:10px; border-left:2px solid #ddd; padding-left:10px;">
                    <p>拖曳產品至此：</p>
                    <ul class="se-drop-zone se-hot-dropzone" style="min-height:100px;"></ul>
                </div>
                
                <p style="margin-top:15px;">
                    <button type="button" class="button button-primary" id="se-save-hot-btn">儲存熱門設定</button>
                </p>
            </div>
        </div>

        <div class="postbox se-postbox">
            <h2 class="hndle"><span>本日特惠管理 (限時搶購)</span></h2>
            <div class="inside">
                <p class="description">設定特惠商品及其倒數計時結束時間。</p>
                
                <table class="wp-list-table widefat fixed striped">
                    <thead><tr><th>裝置名稱</th><th>結束時間 (秒數或日期)</th><th>標籤</th><th>動作</th></tr></thead>
                    <tbody id="se-special-list">
                        </tbody>
                </table>
                
                <div style="margin-top: 10px; padding: 10px; background: #f9f9f9; border: 1px dashed #ccc;">
                    <strong>新增特惠：</strong><br>
                    從右側拖曳裝置到這裡...
                    <div class="se-drop-zone se-special-dropzone" style="min-height: 60px; margin-top:5px;"></div>
                </div>

                <p style="margin-top:15px;">
                    <button type="button" class="button button-primary" id="se-save-special-btn">儲存特惠設定</button>
                </p>
            </div>
        </div>

    </div>

    <div style="flex: 1; min-width: 250px;">
        <?php include plugin_dir_path( dirname( __FILE__ ) ) . 'components/device-picker-sidebar.php'; ?>
    </div>
</div>