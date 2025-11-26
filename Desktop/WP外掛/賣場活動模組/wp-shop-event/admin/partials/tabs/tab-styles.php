<?php defined( 'ABSPATH' ) || exit; ?>

<div class="postbox se-postbox">
    <h2 class="hndle"><span>賣場樣式變數 (CSS Variables)</span></h2>
    <div class="inside">
        <p class="description">管理前台的 CSS 變數，可直接影響顏色與字體大小。</p>
        
        <form id="se-styles-form">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>變數名稱 (Key)</th>
                        <th>樣式值 (Value)</th>
                        <th>預覽</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>--se-primary-color</code></td>
                        <td><input type="text" name="styles[--se-primary-color]" value="#dc2626" class="regular-text se-color-input"></td>
                        <td><div class="se-color-preview" style="width:20px; height:20px; background:#dc2626;"></div></td>
                    </tr>
                    <tr>
                        <td><code>--se-bg-color</code></td>
                        <td><input type="text" name="styles[--se-bg-color]" value="#f3f4f6" class="regular-text se-color-input"></td>
                        <td><div class="se-color-preview" style="width:20px; height:20px; background:#f3f4f6; border:1px solid #ddd;"></div></td>
                    </tr>
                </tbody>
            </table>
            <p class="submit">
                <button type="button" id="se-save-styles-btn" class="button button-primary">儲存樣式</button>
            </p>
        </form>
    </div>
</div>

<script>
jQuery(document).ready(function($){
    $('.se-color-input').on('input', function(){
        $(this).closest('tr').find('.se-color-preview').css('background-color', $(this).val());
    });
});
</script>