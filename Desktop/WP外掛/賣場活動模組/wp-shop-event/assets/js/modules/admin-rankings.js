/**
 * WP Shop Event - Module: Rankings (Fix: Init & Empty State)
 * 職責：管理動態排行榜列表、預覽與編輯
 */
(function($) {
    'use strict';

    // 確保 Core 已經載入
    if (typeof window.ShopEventAdmin === 'undefined') {
        console.error('[ShopEvent] Core not found');
        return;
    }

    window.ShopEventAdmin.modules.Rankings = {
        data: [],
        deviceCache: {},
        currentEditId: null,

        init: function(Core) {
            try {
                this.config = Core.config;
                // 安全獲取資料，預設為空陣列
                this.data = (typeof window.seRankings !== 'undefined' && Array.isArray(window.seRankings)) 
                            ? window.seRankings 
                            : [];
                
                console.log('[ShopEvent] Rankings Init. Data:', this.data);

                this.bindEvents();
                this.initSortables();
                this.initDroppables();

                // 若在排行榜 Tab，立即刷新列表
                if ($('#tab-rankings').length > 0) {
                    this.refreshList();
                }
            } catch (e) {
                console.error('[ShopEvent] Rankings Init Error:', e);
            }
        },

        bindEvents: function() {
            var self = this;

            // 使用 document 委派，並加入 console.log 方便除錯
            $(document).on('click', '#se-btn-add-rank', function(e) {
                e.preventDefault();
                console.log('[ShopEvent] Add Rank Clicked');
                self.openEditView(null); 
            });

            $(document).on('click', '.se-back-to-rank-list', function(e) { 
                e.preventDefault(); 
                self.toggleView('list'); 
            });

            $(document).on('click', '.se-btn-edit-rank', function() {
                var id = $(this).data('id');
                self.openEditView(id);
            });

            $(document).on('click', '.se-btn-delete-current-rank', function(e) {
                e.preventDefault();
                if(!confirm('確定刪除此排行榜？')) return;
                if(self.currentEditId) {
                    self.data = self.data.filter(function(r){ return r.id != self.currentEditId; });
                    self.saveData();
                    self.toggleView('list');
                }
            });

            $(document).on('click', '#se-btn-save-current-rank', function(e) {
                e.preventDefault(); // 確保不會送出表單
                self.saveCurrentEdit();
            });

            $(document).on('click', '.se-rank-remove-item', function(e) {
                e.preventDefault();
                $(this).closest('li').remove();
                self.updateCount();
            });
        },

        // --- 渲染列表 (Fix: 強制渲染空狀態) ---

        refreshList: function() {
            var self = this;
            var $container = $('#se-ranking-cards-container');
            
            // 清空容器
            $container.empty();

            // 1. 處理空資料狀態
            if (!this.data || this.data.length === 0) {
                console.log('[ShopEvent] No rankings data, rendering empty state.');
                $container.html('<div style="text-align:center; padding:40px; background:#f9f9f9; border:1px solid #eee; color:#999;">目前沒有排行榜，請點擊上方按鈕新增。</div>');
                return;
            }

            // 2. 預載裝置名稱
            var allIds = [];
            this.data.forEach(function(r) {
                if (r.device_ids && Array.isArray(r.device_ids)) {
                    allIds = allIds.concat(r.device_ids.slice(0, 5));
                }
            });
            allIds = [...new Set(allIds)];

            if (allIds.length > 0) {
                var missingIds = allIds.filter(function(id) { return !self.deviceCache[id]; });
                if (missingIds.length > 0) {
                    $container.html('<p style="text-align:center; color:#999;">正在載入排行榜資訊...</p>');
                    $.post(this.config.ajax_url, {
                        action: 'se_search_devices', nonce: this.config.nonce, ids: missingIds
                    }, function(res) {
                        if (res.success && Array.isArray(res.data)) {
                            res.data.forEach(function(d) { self.deviceCache[d.id] = d; });
                        }
                        self.renderListCards();
                    }).fail(function() {
                        $container.html('<p style="color:red; text-align:center;">載入失敗，請重新整理。</p>');
                    });
                } else {
                    self.renderListCards();
                }
            } else {
                self.renderListCards();
            }
        },

        renderListCards: function() {
            var self = this;
            var $container = $('#se-ranking-cards-container').empty();

            this.data.forEach(function(rank) {
                var icon = rank.icon || '🏆'; // 預設圖示
                var name = rank.name || '未命名榜單';
                
                var rowsHtml = '';
                var displayIds = (rank.device_ids || []).slice(0, 5);

                if (displayIds.length === 0) {
                    rowsHtml = '<tr><td colspan="2" style="text-align:center; color:#999; padding:20px;">尚無裝置</td></tr>';
                } else {
                    displayIds.forEach(function(did, idx) {
                        var dName = self.deviceCache[did] ? self.deviceCache[did].name : '載入中...';
                        rowsHtml += `<tr><td>${idx + 1}</td><td>${dName}</td></tr>`;
                    });
                }

                var cardHtml = `
                    <div class="se-ranking-card">
                        <div class="se-rank-card-header">
                            <div class="se-rank-title">
                                <span class="se-rank-icon">${icon}</span> ${name}
                            </div>
                            <div class="se-rank-actions">
                                <button type="button" class="button se-btn-edit-rank" data-id="${rank.id}">編輯排行榜</button>
                            </div>
                        </div>
                        <div class="se-rank-card-body">
                            <table class="se-rank-preview-table">
                                <thead><tr><th>名次</th><th>裝置</th></tr></thead>
                                <tbody>${rowsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                `;
                $container.append(cardHtml);
            });
        },

        // --- 編輯與儲存 ---

        openEditView: function(id) {
            console.log('[ShopEvent] openEditView id:', id);
            var self = this;
            this.currentEditId = id;
            this.toggleView('edit');

            var $ul = $('#se-current-rank-list').empty();
            
            if (id) {
                // [編輯模式]
                // 注意：ID 可能是數字或字串，做寬鬆比較
                var rank = this.data.find(function(r) { return r.id == id; });
                if (!rank) {
                    console.error('Rank not found for id:', id);
                    return;
                }

                $('#se-edit-rank-title').text('編輯排行榜：' + rank.name);
                $('#se-rank-name-input').val(rank.name);
                $('#se-rank-icon-input').val(rank.icon);
                $('.se-btn-delete-current-rank').show(); 

                var ids = rank.device_ids || [];
                var missingIds = ids.filter(function(did){ return !self.deviceCache[did]; });
                
                if(missingIds.length > 0) {
                     $.post(this.config.ajax_url, {
                        action: 'se_search_devices', nonce: this.config.nonce, ids: missingIds
                    }, function(res) {
                        if (res.success && Array.isArray(res.data)) {
                            res.data.forEach(function(d) { self.deviceCache[d.id] = d; });
                        }
                        self.renderSortableItems(ids);
                    });
                } else {
                    self.renderSortableItems(ids);
                }

            } else {
                // [新增模式]
                $('#se-edit-rank-title').text('新增排行榜');
                $('#se-rank-name-input').val('');
                $('#se-rank-icon-input').val('');
                $('.se-btn-delete-current-rank').hide();
                this.updateCount();
            }

            $('#se-picker-search').val('');
            $('.se-device-search-input').val('').trigger('keyup');
        },

        renderSortableItems: function(ids) {
            var self = this;
            var $ul = $('#se-current-rank-list').empty();
            ids.forEach(function(id) {
                var d = self.deviceCache[id];
                var name = d ? d.name : 'Device (' + id + ')';
                self.addDeviceToZone($ul, {id: id, name: name});
            });
            this.updateCount();
        },

        saveCurrentEdit: function() {
            var name = $('#se-rank-name-input').val();
            var icon = $('#se-rank-icon-input').val();
            
            if (!name) return alert('請輸入榜單名稱');

            var ids = [];
            $('#se-current-rank-list li').each(function() {
                ids.push($(this).data('id'));
            });

            if (this.currentEditId) {
                var rank = this.data.find(function(r){ return r.id == this.currentEditId; }.bind(this));
                if (rank) {
                    rank.name = name;
                    rank.icon = icon;
                    rank.device_ids = ids;
                }
            } else {
                this.data.push({ id: Date.now(), name: name, icon: icon, device_ids: ids });
            }

            this.saveData();
            alert('排行榜儲存成功');
            this.toggleView('list');
        },

        saveData: function() {
            var self = this;
            $.post(this.config.ajax_url, {
                action: 'se_save_settings',
                nonce: this.config.nonce,
                post_id: this.config.post_id,
                tab: 'rankings',
                data: this.data
            }, function(res) {
                if(res.success) self.refreshList();
                else alert('儲存失敗');
            });
        },

        toggleView: function(view) {
            if (view === 'list') {
                $('#se-rank-list-view').show();
                $('#se-rank-edit-view').hide();
                this.refreshList(); 
            } else {
                $('#se-rank-list-view').hide();
                $('#se-rank-edit-view').show();
            }
        },

        updateCount: function() {
            var count = $('#se-current-rank-list li').length;
            $('#se-rank-count').text(count);
        },

        // --- 拖曳邏輯 ---

        initSortables: function() {
            if (!$.fn.sortable) return;
            $('.se-ranking-dropzone').sortable({
                handle: '.se-drag-handle-icon',
                placeholder: 'ui-state-highlight'
            });
        },

        initDroppables: function() {
            var self = this;
            $('.se-ranking-dropzone').on('dragover', function(e){ e.preventDefault(); })
            .on('drop', function(e) {
                e.preventDefault();
                var raw = e.originalEvent.dataTransfer.getData('application/json');
                if(raw) {
                    try { self.addDeviceToZone($('#se-current-rank-list'), JSON.parse(raw)); } catch(e){}
                }
            });

            $(document).on('se:device-added', function(e, device) {
                if ($('#se-rank-edit-view').is(':visible')) {
                    self.addDeviceToZone($('#se-current-rank-list'), device);
                }
            });
        },

        addDeviceToZone: function($ul, device) {
            if ($ul.find(`li[data-id="${device.id}"]`).length > 0) return;
            if ($ul.find('li').length >= 10) return alert('最多只能新增 10 個產品');

            // [Fix] Dashicons 結構
            var html = `
                <li class="se-assoc-item" data-id="${device.id}">
                    <span class="dashicons dashicons-menu se-drag-handle-icon"></span>
                    <span class="se-assoc-name">${device.name}</span>
                    <a href="#" class="se-rank-remove-item se-link-remove" style="margin-left:auto;">移除</a>
                </li>
            `;
            $ul.append(html);
            this.updateCount();
        }
    };

})(jQuery);