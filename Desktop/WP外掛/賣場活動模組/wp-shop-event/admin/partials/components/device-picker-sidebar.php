<?php defined( 'ABSPATH' ) || exit; ?>

<div class="postbox se-postbox se-device-picker-component">
    <h2 class="hndle"><span>從裝置庫新增 (拖曳或點擊)</span></h2>
    <div class="inside">
        <p class="description" style="margin-bottom:10px;">輸入關鍵字搜尋，將結果拖曳至左側區域。</p>
        
        <p class="search-box se-search-box">
            <input type="search" 
                   class="se-device-search-input" 
                   placeholder="搜尋裝置 (例如 iPhone)..." 
                   style="width:100%">
        </p>

        <ul class="se-device-library-list se-picker-list-target">
            <li style="padding: 20px; text-align: center; color: #999;">
                <span class="material-symbols-outlined" style="font-size: 48px; color: #ddd;">search</span><br>
                請輸入關鍵字搜尋
            </li>
        </ul>
    </div>
</div>