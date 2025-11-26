<?php defined( 'ABSPATH' ) || exit; ?>

<div class="wrap se-wrap">
    
    <div style="display:flex; align-items:center; margin-bottom:20px;">
        <h1 class="wp-heading-inline se-heading-inline" style="margin-right:15px;">管理賣場活動</h1>
        <a href="<?php echo admin_url('admin.php?page=se_add_activity'); ?>" class="page-title-action se-page-title-action">新增賣場活動</a>
    </div>

    <div class="se-list-table-container">
        <table class="wp-list-table widefat fixed striped table-view-list posts">
            <thead>
                <tr>
                    <th scope="col" class="manage-column column-title" style="width:25%;">活動名稱 (中文)</th>
                    <th scope="col" class="manage-column" style="width:15%;">活動狀態</th>
                    <th scope="col" class="manage-column">開始日期 / 時間</th>
                    <th scope="col" class="manage-column">結束日期 / 時間</th>
                    <th scope="col" class="manage-column">動作</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $events ) ) : ?>
                    <?php foreach ( $events as $post ) : 
                        $start_date = get_post_meta( $post->ID, '_se_start_date', true );
                        $start_time = get_post_meta( $post->ID, '_se_start_time', true );
                        $end_date   = get_post_meta( $post->ID, '_se_end_date', true );
                        $end_time   = get_post_meta( $post->ID, '_se_end_time', true );
                        
                        // 判斷狀態
                        $now_ts = current_time( 'timestamp' );
                        $s_ts = strtotime( "$start_date $start_time" );
                        $e_ts = strtotime( "$end_date $end_time" );
                        
                        $status_html = '<span style="color:#646970;">○ 未設定</span>';
                        if ( $s_ts && $e_ts ) {
                            if ( $now_ts < $s_ts ) {
                                $status_html = '<span style="color:#d63638; font-weight:bold;">○ 未開始</span>';
                            } elseif ( $now_ts >= $s_ts && $now_ts <= $e_ts ) {
                                $status_html = '<span style="color:#00a32a; font-weight:bold;">● 進行中</span>';
                            } else {
                                $status_html = '<span style="color:#646970;">○ 已結束</span>';
                            }
                        }

                        $edit_url = admin_url( 'admin.php?page=se_add_activity&post_id=' . $post->ID );
                        $delete_url = get_delete_post_link( $post->ID ); // WP 原生刪除連結
                    ?>
                    <tr>
                        <td class="title column-title has-row-actions">
                            <strong><a class="row-title" href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( $post->post_title ); ?></a></strong>
                        </td>
                        <td><?php echo $status_html; ?></td>
                        <td><?php echo esc_html( "$start_date / $start_time" ); ?></td>
                        <td><?php echo esc_html( "$end_date / $end_time" ); ?></td>
                        <td class="column-actions">
                            <span class="edit"><a href="<?php echo esc_url( $edit_url ); ?>">管理</a> | </span>
                            <span class="edit"><a href="<?php echo esc_url( $edit_url ); ?>#tab-new-activity">編輯</a> | </span>
                            <span class="trash"><a href="<?php echo esc_url( $delete_url ); ?>" class="submitdelete" onclick="return confirm('確定要刪除嗎？');">刪除</a></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5">目前沒有任何活動。</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>