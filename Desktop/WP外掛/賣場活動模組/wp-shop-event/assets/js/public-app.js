/**
 * WP Shop Event - Public App
 * Handles SPA routing, countdowns, and interactions for the frontend.
 */
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // 取得由 PHP wp_localize_script 傳入的設定 (包含 JSON 聚合資料)
    // const config = shopEventPublicConfig; 

    const App = {
        state: {
            currentPage: 'home',
            scrollProgress: {},
            timers: []
        },

        init: function() {
            this.setupRouter();
            this.setupScrollListeners();
            this.setupCountdown();
            this.setupPopup();
            this.setupTabs();
        },

        /**
         * 簡易路由處理 (切換顯示的 DIV)
         */
        setupRouter: function() {
            const self = this;
            
            // 監聽帶有 data-route 的按鈕點擊
            document.querySelectorAll('[data-route]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetPage = this.dataset.route; // e.g., 'category', 'ranking'
                    const params = this.dataset.params ? JSON.parse(this.dataset.params) : null;
                    
                    self.navigateTo(targetPage, params);
                });
            });

            // 預設顯示首頁
            this.navigateTo('home');
        },

        navigateTo: function(pageId, params) {
            // 1. 隱藏所有頁面
            document.querySelectorAll('.se-page-view').forEach(el => el.classList.remove('active'));
            
            // 2. 顯示目標頁面
            const targetEl = document.getElementById('se-view-' + pageId);
            if (targetEl) {
                targetEl.classList.add('active');
                window.scrollTo(0, 0);
            }

            // 3. 如果有參數 (例如點擊了特定分類)，在這裡處理內容更新
            // 實際專案中，這裡會搭配 PHP 預先渲染的 hidden blocks 或動態 DOM 操作
            if (pageId === 'category' && params && params.category) {
                this.updateCategoryView(params.category);
            }
            
            // 4. 觸發 Analytics (PageView)
            // this.trackEvent('page_view', pageId);
        },

        /**
         * 更新分類頁面的內容 (模擬 React State 改變)
         */
        updateCategoryView: function(categoryName) {
            // 更新標題
            const titleEl = document.querySelector('#se-view-category .se-page-title');
            if (titleEl) titleEl.textContent = categoryName;
            
            // 簡單實作：切換分類內容的顯示
            // 假設 PHP 已經輸出了所有分類的 block，只是隱藏起來
            document.querySelectorAll('.se-category-content').forEach(el => el.style.display = 'none');
            const targetContent = document.getElementById('se-cat-content-' + categoryName);
            if (targetContent) targetContent.style.display = 'block';
        },

        /**
         * 處理水平捲動進度條
         */
        setupScrollListeners: function() {
            const containers = document.querySelectorAll('.se-scroll-container');
            
            containers.forEach(container => {
                const sectionId = container.dataset.section;
                const indicator = document.querySelector(`.se-progress-bar[data-section="${sectionId}"]`);
                
                if (container && indicator) {
                    container.addEventListener('scroll', () => {
                        const scrollLeft = container.scrollLeft;
                        const scrollWidth = container.scrollWidth - container.clientWidth;
                        const progress = scrollWidth > 0 ? (scrollLeft / scrollWidth) : 0;
                        
                        // 計算指示器的位置 (假設容器寬度減去指示器寬度)
                        // 這裡做一個簡化的視覺效果
                        const maxLeft = 100 - 20; // 假設 bar 寬度佔 20%
                        const leftPos = Math.min(progress * 100, 90); // 限制最大值
                        
                        indicator.style.left = leftPos + '%';
                    });
                }
            });
        },

        /**
         * 處理倒數計時
         */
        setupCountdown: function() {
            const timerElements = document.querySelectorAll('[data-endtime]');
            
            if (timerElements.length === 0) return;

            const updateTimers = () => {
                timerElements.forEach(el => {
                    let timeLeft = parseInt(el.dataset.endtime, 10);
                    
                    if (timeLeft > 0) {
                        timeLeft--;
                        el.dataset.endtime = timeLeft;
                        
                        const h = Math.floor(timeLeft / 3600).toString().padStart(2, '0');
                        const m = Math.floor((timeLeft % 3600) / 60).toString().padStart(2, '0');
                        const s = (timeLeft % 60).toString().padStart(2, '0');
                        
                        el.textContent = `${h}:${m}:${s}`;
                    } else {
                        el.textContent = "00:00:00";
                    }
                });
            };

            // 每秒執行一次
            setInterval(updateTimers, 1000);
        },

        /**
         * 彈出視窗控制
         */
        setupPopup: function() {
            const popup = document.getElementById('se-popup-ad');
            const closeBtn = document.getElementById('se-popup-close');
            
            if (popup && closeBtn) {
                closeBtn.addEventListener('click', () => {
                    popup.style.display = 'none';
                });
            }
        },

        /**
         * Tab 切換 (子分類 Tabs)
         */
        setupTabs: function() {
            document.querySelectorAll('.se-tab-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // 移除同層級的 active
                    const parent = this.parentElement;
                    parent.querySelectorAll('.se-tab-btn').forEach(b => b.classList.remove('active', 'se-bg-red-600', 'se-text-white'));
                    parent.querySelectorAll('.se-tab-btn').forEach(b => b.classList.add('se-bg-gray-50', 'se-text-gray-600')); // Reset style
                    
                    // 加上 active
                    this.classList.add('active', 'se-bg-red-600', 'se-text-white');
                    this.classList.remove('se-bg-gray-50', 'se-text-gray-600');
                    
                    // 這裡可以加入切換內容的邏輯
                });
            });
        }
    };

    App.init();
});