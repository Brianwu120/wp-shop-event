<?php defined( 'ABSPATH' ) || exit; ?>

<div style="padding-bottom: 100px;">
    <div class="se-sticky-header">
        <button type="button" data-route="home" style="background:none; border:none; cursor:pointer; margin-right:10px;">
            <i data-lucide="chevron-left"></i>
        </button>
        <h1 class="se-font-bold se-text-lg" style="flex:1; text-align:center;">排行榜</h1>
        <div style="width:24px;"></div>
    </div>

    <div class="se-p-4">
        <div class="se-flex se-justify-center se-gap-2 se-mb-6">
            <?php foreach($ranks as $idx => $rank): ?>
            <button class="se-rank-tab-btn" 
                    style="padding:5px 15px; border-radius:999px; border:1px solid #eee; background:<?php echo $idx==0?'#dc2626':'#f9fafb'; ?>; color:<?php echo $idx==0?'#fff':'#374151'; ?>;">
                <?php echo isset($rank['name'])?$rank['name']:'榜單'; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="se-flex se-flex-col se-gap-3">
             <div style="text-align:center; padding:20px; color:#999;">
                 <p>排行榜資料載入中...</p>
                 </div>
        </div>
    </div>
</div>