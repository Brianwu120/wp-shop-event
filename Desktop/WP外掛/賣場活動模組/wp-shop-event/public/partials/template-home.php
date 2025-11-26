<?php defined( 'ABSPATH' ) || exit; ?>

<div class="se-p-4">
    <h1 class="se-text-center se-font-bold se-text-xl se-mb-6">首頁</h1>

    <div class="se-grid-cols-5 se-gap-3 se-mb-6" style="display:grid; grid-template-columns: repeat(5, 1fr); gap: 0.75rem;">
        <?php 
        // $data 在 controller 中被定義
        $mother_cats = isset($data['categories']['mother']) ? $data['categories']['mother'] : [];
        foreach(array_slice($mother_cats, 0, 10) as $cat): 
        ?>
        <button type="button" 
                class="se-flex se-flex-col se-items-center" 
                style="background:none; border:none; cursor:pointer;"
                data-route="category" 
                data-params='{"category": "<?php echo esc_attr($cat); ?>"}'>
            <div style="width:3rem; height:3rem; background:#e0f2fe; border-radius:0.5rem; display:flex; align-items:center; justify-content:center; color:#0284c7; font-weight:bold; font-size:0.75rem; margin-bottom:0.25rem;">
                <?php echo mb_substr($cat, 0, 2, 'UTF-8'); ?>
            </div>
            <span class="se-text-xs" style="color:#374151;"><?php echo esc_html($cat); ?></span>
        </button>
        <?php endforeach; ?>
    </div>

    <section class="se-mb-6">
        <div class="se-flex se-justify-between se-items-center se-mb-3" style="border-bottom:1px solid #e5e7eb; padding-bottom:0.5rem;">
            <div class="se-flex se-items-center se-gap-2">
                <i data-lucide="clock" style="color:#3b82f6;"></i>
                <h2 class="se-font-bold se-text-lg">本日特惠</h2>
            </div>
        </div>
        <div class="se-scroll-container se-hide-scrollbar se-flex se-gap-3" data-section="special" style="overflow-x:auto; padding-bottom:10px;">
            <?php foreach($data['special'] as $product): ?>
            <div class="se-product-card">
                <div class="se-card-img-wrap">
                    <img src="<?php echo esc_url($product['image']); ?>" class="se-card-img">
                    <?php if(!empty($product['tags'])): ?>
                    <div class="se-card-tags">
                        <?php foreach($product['tags'] as $tag): ?>
                            <span class="se-tag <?php echo ($tag=='贈品')?'se-tag-gift':'se-tag-discount'; ?>"><?php echo esc_html($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <div class="se-countdown" data-endtime="<?php echo esc_attr($product['endTime']); ?>">
                        Loading...
                    </div>
                </div>
                <div class="se-p-4">
                    <h3 class="se-font-bold se-text-sm" style="margin:0 0 5px 0;"><?php echo esc_html($product['name']); ?></h3>
                    <div class="se-flex se-items-center se-gap-2">
                        <span class="se-text-red se-font-bold">$<?php echo number_format($product['sale']); ?></span>
                        <span style="text-decoration:line-through; font-size:0.75rem; color:#9ca3af;">$<?php echo number_format($product['original']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="se-progress-container">
            <div class="se-progress-bar" data-section="special"></div>
        </div>
    </section>
    
    <section class="se-mb-6">
        <div class="se-flex se-justify-between se-items-center se-mb-3" style="border-bottom:1px solid #e5e7eb; padding-bottom:0.5rem;">
            <div class="se-flex se-items-center se-gap-2">
                <i data-lucide="trophy" style="color:#eab308;"></i>
                <h2 class="se-font-bold se-text-lg">排行榜</h2>
            </div>
        </div>
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px;">
             <?php 
             $ranks = isset($data['rankings']) ? $data['rankings'] : [];
             foreach($ranks as $idx => $rank): 
             ?>
             <button data-route="ranking" data-params='{"rankId": <?php echo $idx; ?>}' style="background:linear-gradient(to bottom right, #f9fafb, #f3f4f6); border:1px solid #e5e7eb; border-radius:0.5rem; padding:1rem; cursor:pointer;">
                 <div style="font-size:1.5rem; margin-bottom:0.5rem;"><?php echo isset($rank['icon'])?$rank['icon']:'🏆'; ?></div>
                 <div class="se-font-bold se-text-sm"><?php echo isset($rank['name'])?$rank['name']:'榜單'; ?></div>
             </button>
             <?php endforeach; ?>
        </div>
    </section>

</div>