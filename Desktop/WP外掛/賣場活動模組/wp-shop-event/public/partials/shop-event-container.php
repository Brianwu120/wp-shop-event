<?php defined( 'ABSPATH' ) || exit; ?>

<div class="se-app-container">
    <div class="se-mobile-view">
        
        <div id="se-view-home" class="se-page-view active">
            <?php include plugin_dir_path( __FILE__ ) . 'template-home.php'; ?>
        </div>

        <div id="se-view-category" class="se-page-view">
            <?php include plugin_dir_path( __FILE__ ) . 'template-category.php'; ?>
        </div>

        <div id="se-view-ranking" class="se-page-view">
            <?php include plugin_dir_path( __FILE__ ) . 'template-ranking.php'; ?>
        </div>

        <div id="se-popup-ad" class="se-popup-overlay" style="display:none;"> <div class="se-popup-content">
                <button type="button" id="se-popup-close" style="position:absolute; top:10px; right:10px; border:none; background:#fff; border-radius:50%; width:30px; height:30px; cursor:pointer;">&times;</button>
                <img src="https://placehold.co/400x500/ff6b6b/ffffff?text=限時優惠" style="width:100%; display:block;">
                <div class="se-p-4 se-text-center">
                    <h3 class="se-font-bold se-text-lg se-mb-3">限時特惠中！</h3>
                    <button type="button" onclick="document.getElementById('se-popup-ad').style.display='none';" class="se-bg-red-600" style="color:#fff; padding:10px 20px; border:none; border-radius:5px; width:100%;">立即選購</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // 初始化 Lucide Icons
    if(window.lucide) lucide.createIcons();
</script>