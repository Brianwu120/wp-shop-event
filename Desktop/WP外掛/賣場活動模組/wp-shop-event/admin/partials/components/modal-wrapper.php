<?php defined( 'ABSPATH' ) || exit; ?>

<div id="se-generic-modal" class="se-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div class="se-modal-content" style="background: #fff; width: 500px; max-width: 90%; padding: 20px; border-radius: 5px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); position: relative;">
        
        <button type="button" class="se-modal-close" onclick="jQuery('#se-generic-modal').hide();" style="position: absolute; top: 10px; right: 10px; border: none; background: none; cursor: pointer; font-size: 20px;">&times;</button>
        
        <h2 id="se-modal-title" style="margin-top: 0;">標題</h2>
        <div id="se-modal-body">
            <p>載入中...</p>
        </div>
        
        <div class="se-modal-footer" style="margin-top: 20px; text-align: right; border-top: 1px solid #eee; padding-top: 15px;">
            <button type="button" class="button button-secondary" onclick="jQuery('#se-generic-modal').hide();">取消</button>
            <button type="button" class="button button-primary" id="se-modal-confirm-btn">確定</button>
        </div>
    </div>
</div>