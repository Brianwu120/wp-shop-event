/**
 * WP Shop Event - Module: Campaigns
 * 職責：管理熱門商品 (Hot) 與本日特惠 (Special)
 */
(function($) {
    'use strict';

    if (typeof window.ShopEventAdmin === 'undefined') return;

    window.ShopEventAdmin.modules.Campaigns = {
        
        init: function(Core) {
            this.config = Core.config;
            this.bindEvents();
            this.initDragDrop();
        },

        bindEvents: function() {
            var self = this;

            // --- 熱門商品 ---
            $('input[name="se_hot_mode"]').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('#se-hot-custom-zone').slideDown();
                } else {
                    $('#se-hot-custom-zone').slideUp();
                }
            });

            $('#se-save-hot-btn').on('click', function(e) {
                e.preventDefault();
                self.saveHot();
            });

            // --- 特惠活動 ---
            $('#se-save-special-btn').on('click', function(e) {
                e.preventDefault();
                self.saveSpecial();
            });

            // 移除項目 (共用)
            $(document).on('click', '.se-camp-remove-item', function(e) {
                e.preventDefault();
                $(this).closest('tr, li').remove();
            });
        },

        initDragDrop: function() {
            var self = this;
            if ($.fn.sortable) {
                // 更新 Handle 選擇器
                $('.se-hot-dropzone').sortable({
                    handle: '.se-drag-handle-icon'
                });
                $('#se-special-list').sortable({ items: 'tr' }); // 表格列排序維持預設
            }

            // 接收 Drop (熱門區)
            $('.se-hot-dropzone').on('dragover', function(e){ e.preventDefault(); })
            .on('drop', function(e) {
                e.preventDefault();
                var data = self.parseDropData(e);
                if(data) self.addHotItem(data);
            });

            // 接收 Drop (特惠區)
            $('.se-special-dropzone').on('dragover', function(e){ e.preventDefault(); })
            .on('drop', function(e) {
                e.preventDefault();
                var data = self.parseDropData(e);
                if(data) self.addSpecialItem(data);
            });

            // 監聽 Picker 點擊新增
            $(document).on('se:device-added', function(e, device) {
                if ($('#tab-hot-special').is(':visible')) {
                    if ($('#se-hot-custom-zone').is(':visible')) {
                        self.addHotItem(device);
                    } else {
                        self.addSpecialItem(device); 
                    }
                }
            });
        },

        parseDropData: function(e) {
            try {
                return JSON.parse(e.originalEvent.dataTransfer.getData('application/json'));
            } catch(err) { return null; }
        },

        addHotItem: function(device) {
            var $zone = $('.se-hot-dropzone');
            // 檢查重複
            if ($zone.find(`li[data-id="${device.id}"]`).length > 0) return;
            
            // [Fix] 使用 Dashicons 結構，不包含文字
            var html = `
                <li class="se-assoc-item" data-id="${device.id}">
                    <span class="dashicons dashicons-menu se-drag-handle-icon"></span>
                    <span class="se-assoc-name">${device.name}</span>
                    <a href="#" class="se-camp-remove-item se-link-remove" style="margin-left:auto;">(移除)</a>
                </li>`;
            $zone.append(html);
        },

        addSpecialItem: function(device) {
            var $tbody = $('#se-special-list');
            if ($tbody.find(`tr[data-id="${device.id}"]`).length > 0) return;

            // 特惠區是 Table 結構，維持 tr/td，但按鈕樣式可微調
            var html = `
                <tr data-id="${device.id}">
                    <td>${device.name}</td>
                    <td>
                        <input type="datetime-local" class="se-special-end-time" style="width:100%;">
                    </td>
                    <td>
                        <input type="text" class="se-special-tags" placeholder="例如: 贈品, 下殺" style="width:100%;">
                    </td>
                    <td><button class="button button-small se-camp-remove-item">移除</button></td>
                </tr>`;
            $tbody.append(html);
        },

        saveHot: function() {
            var mode = $('input[name="se_hot_mode"]:checked').val();
            var items = [];
            $('.se-hot-dropzone li').each(function() {
                items.push({ id: $(this).data('id') });
            });

            $.post(this.config.ajax_url, {
                action: 'se_save_settings',
                nonce: this.config.nonce,
                post_id: this.config.post_id,
                tab: 'hot',
                data: { mode: mode, items: items }
            }, function(res) {
                alert(res.success ? '熱門設定已儲存' : '儲存失敗');
            });
        },

        saveSpecial: function() {
            var items = [];
            $('#se-special-list tr').each(function() {
                var $row = $(this);
                var endTimeStr = $row.find('.se-special-end-time').val();
                var ts = endTimeStr ? new Date(endTimeStr).getTime() / 1000 : 0;
                
                var tagsVal = $row.find('.se-special-tags').val();
                var tags = tagsVal ? tagsVal.split(',').map(function(s){ return s.trim(); }) : [];

                items.push({
                    id: $row.data('id'),
                    end: ts,
                    tags: tags
                });
            });

            $.post(this.config.ajax_url, {
                action: 'se_save_settings',
                nonce: this.config.nonce,
                post_id: this.config.post_id,
                tab: 'special',
                data: { items: items }
            }, function(res) {
                alert(res.success ? '特惠設定已儲存' : '儲存失敗');
            });
        }
    };

})(jQuery);