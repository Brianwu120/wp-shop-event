<?php defined( 'ABSPATH' ) || exit; ?>

<div style="padding-bottom: 100px;">
    <div class="se-sticky-header">
        <button type="button" data-route="home" style="background:none; border:none; cursor:pointer; margin-right:10px;">
            <i data-lucide="chevron-left"></i>
        </button>
        <h1 class="se-page-title se-font-bold se-text-lg" style="flex:1; text-align:center;">分類名稱</h1>
        <div style="width:24px;"></div> </div>

    <div class="se-p-4 se-text-center" style="margin-top: 50px; color: #666;">
        <i data-lucide="shopping-bag" style="width:48px; height:48px; margin-bottom:10px; color:#ddd;"></i>
        <p>請點擊首頁分類進入瀏覽</p>
    </div>
    
    <?php 
    if(isset($data['categories']['child'])): 
        foreach($data['categories']['child'] as $parentName => $children):
    ?>
    <div id="se-cat-content-<?php echo esc_attr($parentName); ?>" class="se-category-content" style="display:none;">
        <div class="se-hide-scrollbar se-flex se-gap-2 se-p-4" style="background:#fff; border-bottom:1px solid #eee;">
            <button class="se-tab-btn active se-bg-red-600 se-text-white" style="padding:5px 15px; border-radius:999px; border:1px solid #eee;">全部</button>
            <?php foreach($children as $childName => $products): ?>
                <button class="se-tab-btn se-bg-gray-50 se-text-gray-600" style="padding:5px 15px; border-radius:999px; border:1px solid #eee; white-space:nowrap;"><?php echo esc_html($childName); ?></button>
            <?php endforeach; ?>
        </div>
        
        <div class="se-p-4">
            <p style="text-align:center; color:#999;">此分類暫無商品資料 (模擬資料未串接完全)</p>
        </div>
    </div>
    <?php 
        endforeach; 
    endif;
    ?>

</div>