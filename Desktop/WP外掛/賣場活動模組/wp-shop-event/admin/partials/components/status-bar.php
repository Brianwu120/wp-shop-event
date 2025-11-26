<?php 
defined( 'ABSPATH' ) || exit; 

// 需要傳入 $start_date, $end_date
$now = current_time( 'timestamp' );
$s_ts = isset($start_date) ? strtotime($start_date) : 0;
$e_ts = isset($end_date) ? strtotime($end_date) : 0;

$status_html = '<span style="color: gray;">○ 未設定</span>';

if ( $s_ts && $e_ts ) {
    if ( $now < $s_ts ) {
        $status_html = '<span style="color: #d63638; font-weight:bold;">○ 未開始 (已排程)</span>';
    } elseif ( $now >= $s_ts && $now <= $e_ts ) {
        $status_html = '<span style="color: #00a32a; font-weight:bold;">● 進行中</span>';
    } else {
        $status_html = '<span style="color: #646970;">● 已結束</span>';
    }
}
?>
<div class="se-status-bar" style="margin-bottom: 15px; padding: 10px; background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #007cba;">
    <strong>活動狀態：</strong> <?php echo $status_html; ?> 
    <span style="margin-left: 15px; color: #666;">
        (期間: <?php echo esc_html( isset($start_date)?$start_date:'--' ); ?> 至 <?php echo esc_html( isset($end_date)?$end_date:'--' ); ?>)
    </span>
</div>