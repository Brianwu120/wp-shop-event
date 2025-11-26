<?php defined( 'ABSPATH' ) || exit; 

// 判斷是否為新增模式
$is_new_mode = !isset($_GET['post_id']);

// [修正 2] 返回連結指向 "賣場活動管理" (列表頁)
$dashboard_url = admin_url('edit.php?post_type=shop_event');
?>

<div class="se-custom-form-container">
    
    <?php if ( $is_new_mode ) : ?>
    <div class="se-section-header">
        <h2>新增賣場活動</h2>
    </div>
    <?php endif; ?>

    <form id="se-activity-form">
        <input type="hidden" name="post_id" value="<?php echo isset($_GET['post_id']) ? intval($_GET['post_id']) : 0; ?>">

        <div class="se-form-group">
            <label for="se_activity_name" class="se-label">活動名稱 (中文)</label>
            <div>
                <input name="se_activity_name" type="text" id="se_activity_name" class="se-input-full" value="<?php echo $is_new_mode ? '' : get_the_title($_GET['post_id']); ?>">
            </div>
        </div>

        <div class="se-form-group">
            <label for="se_activity_name_en" class="se-label">活動名稱 (英文)</label>
            <div>
                <input name="se_activity_name_en" type="text" id="se_activity_name_en" class="se-input-full" value="<?php echo $is_new_mode ? '' : get_post_meta($_GET['post_id'], '_se_name_en', true); ?>">
            </div>
        </div>

        <div class="se-form-group">
            <label class="se-label">開始日期 / 時間</label>
            <div class="se-date-time-row">
                <input name="se_start_date" type="text" class="se-input-date" placeholder="YYYY/MM/DD" onfocus="(this.type='date')" onblur="(this.type='text')" value="<?php echo $is_new_mode ? '' : get_post_meta($_GET['post_id'], '_se_start_date', true); ?>">
                <input name="se_start_time" type="time" class="se-input-time" value="<?php echo $is_new_mode ? '' : get_post_meta($_GET['post_id'], '_se_start_time', true); ?>">
            </div>
        </div>

        <div class="se-form-group">
            <label class="se-label">結束日期 / 時間</label>
            <div class="se-date-time-row">
                <input name="se_end_date" type="text" class="se-input-date" placeholder="YYYY/MM/DD" onfocus="(this.type='date')" onblur="(this.type='text')" value="<?php echo $is_new_mode ? '' : get_post_meta($_GET['post_id'], '_se_end_date', true); ?>">
                <input name="se_end_time" type="time" class="se-input-time" value="<?php echo $is_new_mode ? '' : get_post_meta($_GET['post_id'], '_se_end_time', true); ?>">
            </div>
        </div>

        <div class="se-form-actions">
            <button type="button" id="se-save-activity-btn" class="button button-primary se-btn-large">儲存活動</button>
            <a href="<?php echo esc_url($dashboard_url); ?>" class="button button-secondary se-btn-large" style="line-height: 2.1 !important;">返回賣場活動管理</a>
            <span class="spinner" style="float:none;"></span>
        </div>

    </form>
</div>