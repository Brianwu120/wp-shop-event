<?php
defined( 'ABSPATH' ) || exit;

// 1. 判斷當前模式
$post_id = isset( $_GET['post_id'] ) ? intval( $_GET['post_id'] ) : 0;
$is_edit_mode = ($post_id > 0);

// 2. 設定標題與返回連結
$title = $is_edit_mode ? '正在管理：' . get_the_title( $post_id ) : '新增賣場活動';
// 新增模式下，標題已經內建在 tab-new-activity.php 中，這裡可以簡化
$show_header = $is_edit_mode; 

$back_link = admin_url('admin.php?page=shop_event_dashboard'); // 返回列表
?>

<div class="wrap se-wrap" id="se-admin-app">
	
	<?php if ( $show_header ) : ?>
	<div style="display:flex; align-items:center; margin-bottom:20px;">
		<h1 class="wp-heading-inline se-heading-inline" style="margin-right:15px;">
			<?php echo esc_html( $title ); ?>
		</h1>
		<a href="<?php echo esc_url($back_link); ?>" class="page-title-action se-page-title-action">
			&larr; 返回活動列表
		</a>
	</div>
	<hr class="wp-header-end">
	<?php endif; ?>

	<?php if ( $is_edit_mode ) : ?>
	<h2 class="nav-tab-wrapper se-nav-tab-wrapper">
		<a href="#tab-dashboard" class="nav-tab se-nav-tab nav-tab-active">儀表板</a>
		<a href="#tab-categories" class="nav-tab se-nav-tab">類別管理</a>
		<a href="#tab-rankings" class="nav-tab se-nav-tab">排行榜</a>
		<a href="#tab-hot-special" class="nav-tab se-nav-tab">熱門/特惠</a>
		<a href="#tab-analytics" class="nav-tab se-nav-tab">成效管理</a>
		<a href="#tab-styles" class="nav-tab se-nav-tab">賣場樣式</a>
		<a href="#tab-new-activity" class="nav-tab se-nav-tab">基本設定</a>
	</h2>
	<?php endif; ?>

	<?php if ( $is_edit_mode ) : ?>
		<div id="tab-dashboard" class="se-tab-content active">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-dashboard.php'; ?>
		</div>
		<div id="tab-categories" class="se-tab-content">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-categories.php'; ?>
		</div>
		<div id="tab-rankings" class="se-tab-content">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-rankings.php'; ?>
		</div>
		<div id="tab-hot-special" class="se-tab-content">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-hot-special.php'; ?>
		</div>
		<div id="tab-styles" class="se-tab-content">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-styles.php'; ?>
		</div>
		<div id="tab-analytics" class="se-tab-content">
			<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-analytics.php'; ?>
		</div>
	<?php endif; ?>

	<div id="tab-new-activity" class="<?php echo $is_edit_mode ? 'se-tab-content' : 'se-standalone-form'; ?>">
		<?php include plugin_dir_path( __FILE__ ) . 'tabs/tab-new-activity.php'; ?>
	</div>

	<?php include plugin_dir_path( __FILE__ ) . 'components/modal-wrapper.php'; ?>

</div>