/**
 * WP Shop Event - Module: Categories
 * 職責：管理類別樹狀結構、編輯子分類、關聯裝置
 */
(function($) {
    'use strict';

    if (typeof window.ShopEventAdmin === 'undefined') return;

    window.ShopEventAdmin.modules.Categories = {
        data: [], 
        currentEdit: {
            parentId: null,
            childId: null,
            assocDevices: [] 
        },

        init: function(Core) {
            this.config = Core.config;
            this.data = (typeof window.seCategories !== 'undefined') ? window.seCategories : [];
            this.bindEvents();
            this.bindEditChildEvents();
            if ($('#tab-categories').length > 0) {
                this.renderCategoryTable();
            }
        },

        bindEvents: function() {
            var self = this;
            $('#se-btn-to-add-parent').on('click', function() { self.toggleView('add-parent'); });
            $('#se-btn-to-add-child').on('click', function() { 
                self.updateParentSelect('se-new-child-parent-id'); 
                self.toggleView('add-child'); 
            });
            $('.se-back-to-list').on('click', function(e) { 
                e.preventDefault(); 
                self.toggleView('list'); 
            });

            $('.se-btn-save-parent').on('click', function() {
                var name = $('#se-new-parent-name').val();
                var img = $('#se-new-parent-img').val();
                if(!name) return alert('請輸入名稱');
                self.data.push({ id: Date.now(), name: name, type: 'parent', img: img, children: [] });
                self.saveData(); 
                alert('母分類新增成功'); 
                self.toggleView('list');
            });

            $(document).on('click', '.se-btn-edit-parent', function(e) {
                e.preventDefault();
                self.openEditParentView($(this).data('id'));
            });

            $('#se-btn-update-parent').on('click', function() {
                var id = $('#se-edit-parent-id').val();
                var name = $('#se-edit-parent-name').val();
                var img = $('#se-edit-parent-img').val();
                if(!name) return alert('請輸入名稱');
                var parent = self.data.find(function(p) { return p.id == id; });
                if (parent) {
                    parent.name = name;
                    parent.img = img;
                    if (parent.children) { parent.children.forEach(function(c) { c.parent_name = name; }); }
                    self.saveData();
                    alert('母分類更新成功');
                    self.toggleView('list');
                }
            });

            $('.se-btn-save-child').on('click', function() {
                var name = $('#se-new-child-name').val();
                var pid = $('#se-new-child-parent-id').val();
                var imgMob = $('#se-new-child-img-mob').val();
                var imgDesk = $('#se-new-child-img-desk').val();
                if(!name || !pid) return alert('請輸入名稱並選擇母分類');
                var p = self.data.find(function(c){ return c.id == pid; });
                if(p) {
                    p.children.push({ id: Date.now(), name: name, parent_name: p.name, img_mob: imgMob, img_desk: imgDesk, device_ids: [] });
                    self.saveData(); 
                    alert('子分類新增成功'); 
                    self.toggleView('list');
                }
            });

            $(document).on('click', '.se-btn-delete', function(e){
                e.preventDefault();
                if(!confirm('確定刪除？')) return;
                var id = $(this).data('id');
                var type = $(this).data('type');
                var pid = $(this).data('parent');
                if (type === 'parent') {
                    self.data = self.data.filter(function(c){ return c.id != id; });
                } else {
                    var p = self.data.find(function(c){ return c.id == pid; });
                    if(p) p.children = p.children.filter(function(c){ return c.id != id; });
                }
                self.saveData();
            });

            $(document).on('click', '.se-btn-edit-child', function(e){
                e.preventDefault();
                self.openEditChildView($(this).data('parent'), $(this).data('id'));
            });
        },

        bindEditChildEvents: function() {
            var self = this;
            var timeout = null;
            $('#se-picker-search').on('keyup', function() {
                var kw = $(this).val();
                if(timeout) clearTimeout(timeout);
                timeout = setTimeout(function(){ self.doSearch(kw); }, 500);
            });

            $(document).on('click', '.se-btn-add-device', function(e){
                e.preventDefault();
                var id = $(this).data('id');
                var name = $(this).data('name');
                if (self.currentEdit.assocDevices.some(function(d){ return d.id == id; })) return;
                self.currentEdit.assocDevices.push({id: id, name: name});
                self.renderAssociatedList();
                self.renderPickerListState();
            });

            $(document).on('click', '.se-btn-remove-assoc', function(e){
                e.preventDefault();
                var id = $(this).data('id');
                self.currentEdit.assocDevices = self.currentEdit.assocDevices.filter(function(d){ return d.id != id; });
                self.renderAssociatedList();
                self.renderPickerListState();
            });

            if ($.fn.sortable) {
                $('#se-associated-list').sortable({
                    handle: '.se-drag-handle-icon',
                    update: function() {
                        var newOrder = [];
                        $('#se-associated-list li').each(function(){
                            var id = $(this).data('id');
                            var item = self.currentEdit.assocDevices.find(function(d){ return d.id == id; });
                            if(item) newOrder.push(item);
                        });
                        self.currentEdit.assocDevices = newOrder;
                    }
                });
            }

            $('#se-btn-update-child').on('click', function(){
                var pId = self.currentEdit.parentId;
                var cId = self.currentEdit.childId;
                var oldP = self.data.find(function(c){ return c.id == pId; });
                if (!oldP) return;
                var idx = oldP.children.findIndex(function(c){ return c.id == cId; });
                if (idx === -1) return;
                var child = oldP.children[idx];
                var newPId = $('#se-edit-child-parent-id').val();
                child.name = $('#se-edit-child-name').val();
                child.img_mob = $('#se-edit-child-img-mob').val();
                child.img_desk = $('#se-edit-child-img-desk').val();
                child.device_ids = self.currentEdit.assocDevices.map(function(d){ return d.id; });

                if (newPId != pId) {
                    oldP.children.splice(idx, 1);
                    var newP = self.data.find(function(c){ return c.id == newPId; });
                    if(newP) {
                        child.parent_name = newP.name;
                        newP.children.push(child);
                    }
                }
                self.saveData();
                alert('子分類更新成功！');
                self.toggleView('list');
            });
        },

        toggleView: function(view) {
            $('#se-cat-list-view, #se-cat-add-parent-view, #se-cat-edit-parent-view, #se-cat-add-child-view, #se-cat-edit-child-view').hide();
            if (view === 'list') $('#se-cat-list-view').show();
            if (view === 'add-parent') $('#se-cat-add-parent-view').show();
            if (view === 'edit-parent') $('#se-cat-edit-parent-view').show();
            if (view === 'add-child') $('#se-cat-add-child-view').show();
            if (view === 'edit-child') $('#se-cat-edit-child-view').show();
        },

        openEditParentView: function(id) {
            var parent = this.data.find(function(p) { return p.id == id; });
            if (!parent) return;
            this.toggleView('edit-parent');
            $('#se-edit-parent-title').text('編輯母分類 : ' + parent.name);
            $('#se-edit-parent-id').val(parent.id);
            $('#se-edit-parent-name').val(parent.name);
            $('#se-edit-parent-img').val(parent.img || '');
        },

        openEditChildView: function(parentId, childId) {
            var self = this;
            var parent = this.data.find(function(c){ return c.id == parentId; });
            if(!parent) return;
            var child = parent.children.find(function(c){ return c.id == childId; });
            if(!child) return;
            this.currentEdit.parentId = parentId;
            this.currentEdit.childId = childId;
            this.toggleView('edit-child');
            $('#se-edit-child-title').text('編輯子分類 : ' + child.name);
            $('#se-edit-child-name').val(child.name);
            $('#se-edit-child-img-mob').val(child.img_mob || '');
            $('#se-edit-child-img-desk').val(child.img_desk || '');
            this.updateParentSelect('se-edit-child-parent-id');
            $('#se-edit-child-parent-id').val(parentId);
            this.loadAssocDevices(child.device_ids || []);
            $('#se-picker-search').val('');
            this.doSearch('');
        },

        loadAssocDevices: function(ids) {
            var self = this;
            $('#se-associated-list').html('<li style="padding:10px; color:#666; text-align:center;">載入已關聯產品中...</li>');
            if (ids.length === 0) {
                this.currentEdit.assocDevices = [];
                this.renderAssociatedList();
                return;
            }
            $.post(this.config.ajax_url, {
                action: 'se_search_devices',
                nonce: this.config.nonce,
                ids: ids
            }, function(res){
                if(res.success) {
                    var map = {}; 
                    res.data.forEach(function(d){ map[d.id] = d; });
                    self.currentEdit.assocDevices = ids.map(function(id){ return map[id]; }).filter(function(d){ return d; });
                } else {
                    self.currentEdit.assocDevices = [];
                }
                self.renderAssociatedList();
            });
        },

        doSearch: function(keyword) {
            var self = this;
            var $list = $('#se-picker-list');
            $.post(this.config.ajax_url, {
                action: 'se_search_devices', nonce: this.config.nonce, keyword: keyword || ''
            }, function(res){
                if(res.success) { self.renderPickerList(res.data); } 
                else { $list.html('<li style="padding:20px; text-align:center;">找不到裝置</li>'); }
            });
        },

        renderAssociatedList: function() {
            var list = $('#se-associated-list').empty();
            var devices = this.currentEdit.assocDevices;
            if(devices.length === 0) { list.html('<li style="text-align:center; padding:20px; color:#ccc;">尚無關聯產品，請從右側新增。</li>'); return; }
            devices.forEach(function(d){
                // [Fix] 使用 Dashicons 結構，不包含文字
                var html = `
                    <li class="se-assoc-item" data-id="${d.id}">
                        <span class="dashicons dashicons-menu se-drag-handle-icon"></span>
                        <span class="se-assoc-name">${d.name}</span>
                        <a href="#" class="se-link-remove se-btn-remove-assoc" data-id="${d.id}">(移除)</a>
                    </li>`;
                list.append(html);
            });
        },

        renderPickerList: function(devices) {
            var self = this;
            var $list = $('#se-picker-list').empty();
            if(!devices.length) { $list.html('<li style="padding:20px; text-align:center;">無結果</li>'); return; }
            devices.forEach(function(d){
                var isAdded = self.currentEdit.assocDevices.some(function(ad){ return ad.id == d.id; });
                var btn = isAdded 
                    ? '<span class="se-status-added">(已新增)</span>' 
                    : `<a href="#" class="se-btn-add-device" data-id="${d.id}" data-name="${d.name}">+ 新增</a>`;
                var html = `
                    <li class="se-picker-item-row" data-id="${d.id}">
                        <span class="se-picker-name">${d.name}</span>
                        <div class="se-picker-action">${btn}</div>
                    </li>`;
                $list.append(html);
            });
        },

        renderPickerListState: function() {
            var self = this;
            $('#se-picker-list li').each(function(){
                var id = $(this).data('id');
                var name = $(this).find('.se-picker-name').text();
                var isAdded = self.currentEdit.assocDevices.some(function(ad){ return ad.id == id; });
                var btn = isAdded 
                    ? '<span class="se-status-added">(已新增)</span>' 
                    : `<a href="#" class="se-btn-add-device" data-id="${id}" data-name="${name}">+ 新增</a>`;
                $(this).find('.se-picker-action').html(btn);
            });
        },

        renderCategoryTable: function() {
            var $tbody = $('#se-category-list-body').empty();
            if (!this.data || this.data.length === 0) {
                $tbody.html('<tr><td colspan="4" style="text-align:center; padding:20px; color:#999;">目前沒有分類。</td></tr>');
                return;
            }
            this.data.forEach(function(p) {
                var pImg = p.img ? '<span class="se-icon-check">✔</span>' : '<span class="se-icon-cross" style="color:#ddd">●</span>';
                $tbody.append('<tr><td class="se-cat-parent-name">'+p.name+'</td><td>母分類</td><td style="text-align:center;">'+pImg+'</td><td class="se-cat-actions"><a href="#" class="se-btn-edit-parent" data-id="'+p.id+'">編輯</a><span class="separator">|</span><a href="#" class="se-btn-delete" data-id="'+p.id+'" data-type="parent">刪除</a></td></tr>');
                if (p.children) {
                    p.children.forEach(function(c) {
                        var cImg = (c.img_mob || c.img_desk) ? '<span class="se-icon-check">✔</span>' : '<span class="se-icon-cross" style="color:#ddd">●</span>';
                        $tbody.append('<tr><td class="se-cat-child-name">'+c.name+'</td><td>子分類 ('+p.name+')</td><td style="text-align:center;">'+cImg+'</td><td class="se-cat-actions"><a href="#" class="se-btn-edit-child" data-id="'+c.id+'" data-parent="'+p.id+'">編輯 / 關聯</a><span class="separator">|</span><a href="#" class="se-btn-delete" data-id="'+c.id+'" data-parent="'+p.id+'" data-type="child">刪除</a></td></tr>');
                    });
                }
            });
        },

        updateParentSelect: function(domId) {
            var $s = $('#'+domId).html('<option value="">-- 選擇母分類 --</option>');
            this.data.forEach(function(c){ if(c.type === 'parent') $s.append('<option value="'+c.id+'">'+c.name+'</option>'); });
        },

        saveData: function() {
            var self = this;
            $.post(this.config.ajax_url, {
                action: 'se_save_settings', 
                nonce: this.config.nonce,
                post_id: this.config.post_id, 
                tab: 'categories', 
                data: this.data
            }, function(res){ 
                if(!res.success) alert('儲存失敗: ' + (res.data || '未知錯誤')); 
                else self.renderCategoryTable();
            });
        }
    };
})(jQuery);