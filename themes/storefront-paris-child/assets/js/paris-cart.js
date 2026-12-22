/**
 * Paris Store - Side Cart & UI JavaScript v2.0
 */
(function($) {
    'use strict';

    const $overlay = $('.paris-cart-overlay');
    const $panel   = $('.paris-cart-panel');
    const $body    = $('body');

    function openCart() {
        $overlay.addClass('active');
        $panel.addClass('active');
        $body.css('overflow', 'hidden');
        loadCartContents();
    }

    function closeCart() {
        $overlay.removeClass('active');
        $panel.removeClass('active');
        $body.css('overflow', '');
    }

    function loadCartContents() {
        const $body_panel = $('.paris-cart-panel-body');
        $body_panel.html('<div class="paris-cart-loading" style="text-align:center;padding:40px;"><div class="paris-spinner"></div><p style="margin-top:10px;font-size:13px;color:#888;">جاري تحميل السلة...</p></div>');

        $.post(parisAjax.ajaxurl, {
            action: 'paris_get_cart',
            nonce: parisAjax.nonce
        }, function(response) {
            try {
                const data = (typeof response === 'object') ? response : JSON.parse(response);
                $body_panel.html(data.html);
                updateCartCount(data.count);
                $('.paris-cart-total-value').text(data.total);
            } catch(e) {
                console.error('Cart parse error:', e);
            }
        });
    }

    function updateCartCount(count) {
        $('.paris-cart-count').text(count);
        $('.cart-count-badge').text(count);
        if (count > 0) {
            $('.paris-cart-count').show();
        } else {
            $('.paris-cart-count').hide();
        }
    }

    // Open cart on header button click
    $(document).on('click', '.paris-open-cart', function(e) {
        e.preventDefault();
        openCart();
    });

    // Close on overlay or close button
    $(document).on('click', '.paris-cart-overlay, .paris-cart-close, .paris-cart-continue', closeCart);

    // Escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') closeCart();
    });

    // Quantity controls and item removal inside side cart
    $(document).on('click', '.paris-qty-minus, .paris-qty-plus, .paris-cart-remove', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const key  = $btn.data('key');
        let action_type = '';

        if ($btn.hasClass('paris-qty-minus')) action_type = 'minus';
        else if ($btn.hasClass('paris-qty-plus')) action_type = 'plus';
        else if ($btn.hasClass('paris-cart-remove')) action_type = 'remove';

        $btn.closest('.paris-cart-item').css('opacity', '0.5');

        $.post(parisAjax.ajaxurl, {
            action: 'paris_update_cart',
            action_type: action_type,
            key: key,
            nonce: parisAjax.nonce
        }, function(response) {
            try {
                const data = (typeof response === 'object') ? response : JSON.parse(response);
                $('.paris-cart-panel-body').html(data.html);
                updateCartCount(data.count);
                $('.paris-cart-total-value').text(data.total);
                $(document.body).trigger('wc_fragment_refresh');
            } catch(err) {
                console.error(err);
            }
        });
    });

    // Automatically slide open cart upon adding product
    $(document.body).on('added_to_cart', function(e, fragments, cart_hash, $button) {
        openCart();
    });

    // ============================================================
    // DUAL MALL TABS (Clothes vs Home) & BROWSER HISTORY SUPPORT
    // ============================================================
    function showSplitHero() {
        $('#paris-quick-cards-home, #paris-quick-cards-clothes, #paris-products-section').hide();
        $('#paris-hero-section').fadeIn(220);
        if (window.history && window.history.pushState) {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.delete('mall');
            currentUrl.searchParams.delete('filter');
            window.history.pushState({}, '', currentUrl.toString());
        }
    }

    function switchToMall(mall, pushHistory, focusHero) {
        if (!mall) mall = 'clothes';

        $('.paris-mall-tab').removeClass('active');
        $('.paris-mall-tab[data-mall="' + mall + '"]').addClass('active');

        if (focusHero) {
            $('#paris-hero-section').hide();
            $('#paris-products-section').fadeIn(200);
            if (mall === 'clothes') {
                $('#paris-quick-cards-home').hide();
                $('#paris-quick-cards-clothes').fadeIn(200);
            } else {
                $('#paris-quick-cards-clothes').hide();
                $('#paris-quick-cards-home').fadeIn(200);
            }
        }

        if (mall === 'clothes') {
            $('#subnav-home').removeClass('active').hide();
            $('#subnav-clothes').addClass('active').fadeIn(200);

            // Set 'كل الملابس' as active link in subnav
            $('#subnav-clothes .subnav-link').removeClass('active');
            $('#subnav-clothes .subnav-link').first().addClass('active');

            $('#paris-section-title-home').hide();
            $('#paris-section-title-clothes').fadeIn(200);

            filterProductsByMall('clothes');
        } else if (mall === 'home') {
            $('#subnav-clothes').removeClass('active').hide();
            $('#subnav-home').addClass('active').fadeIn(200);

            // Set 'كل الأدوات المنزلية' as active link in subnav
            $('#subnav-home .subnav-link').removeClass('active');
            $('#subnav-home .subnav-link').first().addClass('active');

            $('#paris-section-title-clothes').hide();
            $('#paris-section-title-home').fadeIn(200);

            filterProductsByMall('home');
        }

        if (pushHistory && window.history && window.history.pushState) {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('mall', mall);
            currentUrl.searchParams.delete('filter');
            window.history.pushState({ mall: mall }, '', currentUrl.toString());
        }
    }

    $(document).on('click', '.paris-mall-tab', function(e) {
        const $tab = $(this);
        const mall = $tab.data('mall');
        const url  = $tab.data('url');

        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            e.preventDefault();
            switchToMall(mall, true, true);
        } else {
            window.location.href = url;
        }
    });

    // Click on Split Hero Portal Card
    $(document).on('click', '.paris-split-card', function(e) {
        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            e.preventDefault();
            const mall = $(this).data('choose-mall');
            switchToMall(mall, true, true);
            $('html, body').animate({ scrollTop: 0 }, 250);
        }
    });

    // Reset Hero back to Split Portal (عرض القسمين معاً)
    $(document).on('click', '.paris-hero-reset-link', function(e) {
        e.preventDefault();
        showSplitHero();
    });

    // Handle browser Back / Forward buttons
    window.addEventListener('popstate', function(event) {
        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            const urlParams = new URLSearchParams(window.location.search);
            const mallParam = urlParams.get('mall');
            const filter = urlParams.get('filter') || (event.state && event.state.filter);
            if (!mallParam && !filter) {
                showSplitHero();
                switchToMall('clothes', false, false);
            } else {
                const mall = mallParam || (event.state && event.state.mall) || 'clothes';
                switchToMall(mall, false, true);
                if (filter) {
                    applyCategoryFilter(filter, false);
                }
            }
        }
    });

    let parisCurrentCat = 'clothes';
    let parisCurrentPage = 1;
    let parisLoadingProducts = false;

    function loadProductsAjax(categorySlug, page, append) {
        const $grid = $('#paris-home-products-grid');
        if (!$grid.length) return;
        if (parisLoadingProducts) return;

        parisLoadingProducts = true;
        parisCurrentCat = categorySlug || 'clothes';
        parisCurrentPage = page || 1;

        const $btn = $('#paris-load-more-btn');
        const $wrap = $('#paris-load-more-wrap');
        const $info = $('#paris-products-count-info');

        if (!append) {
            $grid.css('opacity', '0.45');
        } else {
            $btn.prop('disabled', true).find('span:first').text('جاري تحميل المزيد...');
        }

        $.post(parisAjax.ajaxurl, {
            action: 'paris_load_products',
            category: parisCurrentCat,
            page: parisCurrentPage,
            per_page: 24
        }, function(response) {
            parisLoadingProducts = false;
            $grid.css('opacity', '1');
            $btn.prop('disabled', false).find('span:first').text('عرض المزيد من المنتجات');

            if (response && response.success && response.data) {
                const d = response.data;
                if (append) {
                    $grid.append(d.html);
                } else {
                    if (d.html && d.html.trim().length > 0) {
                        $grid.html(d.html);
                        $('#paris-empty-msg').hide();
                    } else {
                        $grid.html('');
                        if ($('#paris-empty-msg').length) {
                            $('#paris-empty-msg').show();
                        } else {
                            $grid.after('<div id="paris-empty-msg" style="text-align:center;padding:40px 20px;color:#888;"><p>لا توجد منتجات في هذا القسم حالياً.</p></div>');
                        }
                    }
                }

                $grid.attr('data-category', d.category).attr('data-page', d.page);

                if (d.total > 0) {
                    $info.html('عرض <strong>' + Number(d.shown).toLocaleString('en-US') + '</strong> من أصل <strong>' + Number(d.total).toLocaleString('en-US') + '</strong> منتج');
                    $wrap.show();
                    if (d.has_more) {
                        $btn.show();
                    } else {
                        $btn.hide();
                    }
                } else {
                    $wrap.hide();
                }
            }
        }).fail(function() {
            parisLoadingProducts = false;
            $grid.css('opacity', '1');
            $btn.prop('disabled', false).find('span:first').text('عرض المزيد من المنتجات');
        });
    }

    function filterProductsByMall(mall) {
        loadProductsAjax(mall, 1, false);
    }

    // Instant Category Filter driven by the main top subnav or quick cards
    function applyCategoryFilter(filter, pushHistory) {
        const targetSlug = (!filter || filter === 'all') ? 'all' : filter;
        loadProductsAjax(targetSlug, 1, false);

        // Highlight the corresponding link in the top subnav bar
        $('.paris-subnav-list a.subnav-link').each(function() {
            const href = $(this).attr('href') || '';
            if (href.indexOf('/' + filter + '/') !== -1 || href.endsWith('/' + filter) || href.endsWith('/' + filter + '/')) {
                $('.paris-subnav-list a.subnav-link').removeClass('active');
                $(this).addClass('active');
            }
        });

        if (pushHistory && window.history && window.history.pushState) {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('filter', filter);
            window.history.pushState({ filter: filter }, '', currentUrl.toString());
        }
    }

    // Load More button click
    $(document).on('click', '#paris-load-more-btn', function(e) {
        e.preventDefault();
        const $grid = $('#paris-home-products-grid');
        const cat = $grid.attr('data-category') || parisCurrentCat;
        const nextPage = (parseInt($grid.attr('data-page'), 10) || parisCurrentPage) + 1;
        loadProductsAjax(cat, nextPage, true);
    });

    // Top Subnav item click on Homepage: smoothly filter products grid
    $(document).on('click', '.paris-subnav-list a.subnav-link:not(.subnav-discount)', function(e) {
        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            const href = $(this).attr('href') || '';
            let filter = '';
            if (href.indexOf('/clothes/men') !== -1) filter = 'men';
            else if (href.indexOf('/clothes/women') !== -1) filter = 'women';
            else if (href.indexOf('/clothes/kids') !== -1) filter = 'kids';
            else if (href.indexOf('/clothes') !== -1) filter = 'clothes';
            else if (href.indexOf('/home/kitchen') !== -1) filter = 'kitchen';
            else if (href.indexOf('/home/serving') !== -1) filter = 'serving';
            else if (href.indexOf('/home/appliances') !== -1) filter = 'appliances';
            else if (href.indexOf('/home/decor') !== -1) filter = 'decor';
            else if (href.indexOf('/textiles') !== -1) filter = 'textiles';
            else if (href.indexOf('/home/organization') !== -1) filter = 'organization';
            else if (href.indexOf('/home/cleaning') !== -1) filter = 'cleaning';
            else if (href.indexOf('/home') !== -1) filter = 'home';

            if (filter) {
                e.preventDefault();
                $('.paris-subnav-list a.subnav-link').removeClass('active');
                $(this).addClass('active');

                // Determine mall
                const isHome = ['home', 'kitchen', 'serving', 'appliances', 'decor', 'textiles', 'organization', 'cleaning'].indexOf(filter) !== -1;
                const targetMall = isHome ? 'home' : 'clothes';
                
                // Switch mall if different
                const activeMall = $('.paris-mall-tab.active').data('mall');
                if (activeMall !== targetMall) {
                    switchToMall(targetMall, false, true);
                    $('.paris-subnav-list a.subnav-link').removeClass('active');
                    $(this).addClass('active');
                } else {
                    // Hide portal hero & show products + matching quick cards when filtering
                    $('#paris-hero-section').hide();
                    $('#paris-products-section').show();
                    if (targetMall === 'clothes') {
                        $('#paris-quick-cards-home').hide();
                        $('#paris-quick-cards-clothes').fadeIn(200);
                    } else {
                        $('#paris-quick-cards-clothes').hide();
                        $('#paris-quick-cards-home').fadeIn(200);
                    }
                }

                applyCategoryFilter(filter, true);

                // Smooth scroll to products section
                const $productsSec = $('.paris-products-section');
                if ($productsSec.length) {
                    $('html, body').animate({
                        scrollTop: $productsSec.offset().top - 70
                    }, 350);
                }
            }
        }
    });

    // Quick Category Cards instant filter on Homepage
    $(document).on('click', '.paris-quick-cards-section a.quick-card-item[data-quick-filter]', function(e) {
        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            const filter = $(this).data('quick-filter');
            if (filter) {
                e.preventDefault();
                applyCategoryFilter(filter, true);
                const $productsSec = $('.paris-products-section');
                if ($productsSec.length) {
                    $('html, body').animate({
                        scrollTop: $productsSec.offset().top - 70
                    }, 300);
                }
            }
        }
    });

    // Run active filter on load and support direct ?mall= or ?filter= URLs
    $(function() {
        if ($('body').hasClass('home') || $('body').hasClass('paris-home-page')) {
            const urlParams = new URLSearchParams(window.location.search);
            const mallParam = urlParams.get('mall');
            const filterParam = urlParams.get('filter');

            if (mallParam) {
                switchToMall(mallParam, false, true);
                if (filterParam) {
                    applyCategoryFilter(filterParam, false);
                }
            } else if (filterParam) {
                const mall = (['clothes', 'men', 'women', 'kids'].indexOf(filterParam) !== -1) ? 'clothes' : 'home';
                switchToMall(mall, false, true);
                applyCategoryFilter(filterParam, false);
            } else {
                // Default landing: keep Split Hero Portal visible!
                switchToMall('clothes', false, false);
            }
        }
    });

    // Wishlist Heart Toggle
    $(document).on('click', '.paris-heart', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).toggleClass('favorited');
    });

    // ============================================================
    // LIVE INSTANT SEARCH BAR (AJAX Dropdown + Clean Submit)
    // ============================================================
    let parisSearchTimer = null;
    const $searchForm  = $('#paris-search-form');
    const $searchInput = $('#paris-search-input');
    const $searchScope = $('#paris-search-scope');
    const $searchDrop  = $('#paris-live-search-dropdown');

    function runLiveSearch() {
        const q = ($searchInput.val() || '').trim();
        const scope = $searchScope.val() || '';

        if (q.length < 2) {
            $searchDrop.hide().empty();
            return;
        }

        $searchDrop.html('<div class="paris-search-empty">جاري البحث...</div>').show();

        $.post(parisAjax.ajaxurl, {
            action: 'paris_live_search',
            q: q,
            scope: scope
        }, function(res) {
            if (!res || !res.success || !res.data) {
                $searchDrop.hide();
                return;
            }
            const items = res.data.items || [];
            const total = res.data.total || 0;
            const searchUrl = res.data.search_url || '#';

            if (items.length === 0) {
                $searchDrop.html('<div class="paris-search-empty">لا توجد نتائج مطابقة لـ "' + $('<div>').text(q).html() + '"</div>').show();
                return;
            }

            let html = items.map(function(item) {
                return '<a href="' + item.url + '" class="paris-search-result-item">' +
                    '<img src="' + item.img + '" class="paris-search-result-thumb" alt="">' +
                    '<div class="paris-search-result-info">' +
                        '<span class="paris-search-result-title">' + $('<div>').text(item.title).html() + '</span>' +
                        (item.cat ? '<span class="paris-search-result-cat">' + $('<div>').text(item.cat).html() + '</span>' : '') +
                    '</div>' +
                    '<span class="paris-search-result-price">' + item.price + '</span>' +
                '</a>';
            }).join('');

            html += '<a href="' + searchUrl + '" class="paris-search-view-all">عرض كل النتائج (' + Number(total).toLocaleString('en-US') + ' منتج) &larr;</a>';
            $searchDrop.html(html).show();
        });
    }

    $searchInput.on('input', function() {
        clearTimeout(parisSearchTimer);
        parisSearchTimer = setTimeout(runLiveSearch, 240);
    });

    $searchScope.on('change', function() {
        if (($searchInput.val() || '').trim().length >= 2) {
            runLiveSearch();
        }
    });

    // Prevent empty product_cat query param on full form submit
    $searchForm.on('submit', function(e) {
        const q = ($searchInput.val() || '').trim();
        if (!q) {
            e.preventDefault();
            $searchInput.focus();
            return;
        }
        if (!$searchScope.val()) {
            $searchScope.prop('disabled', true);
            setTimeout(function() { $searchScope.prop('disabled', false); }, 100);
        }
    });

    // Close dropdown on outside click or Escape
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#paris-search-form').length) {
            $searchDrop.hide();
        }
    });
    $searchInput.on('keydown', function(e) {
        if (e.key === 'Escape') $searchDrop.hide();
    });

    // ============================================================
    // AMAZON-STYLE CART SELECTION INTERACTION
    // ============================================================
    function updateCartSelectionUI() {
        const $checkboxes = $('.paris-cart-item-checkbox');
        if ($checkboxes.length === 0) return;

        let selectedCount = 0;
        let selectedTotal = 0;
        const totalCount    = $checkboxes.length;
        const selectedKeys = [];

        $checkboxes.each(function() {
            const $cb   = $(this);
            const $row  = $cb.closest('tr.woocommerce-cart-form__cart-item');
            const $tag  = $row.find('.paris-unselected-tag');
            const key   = $cb.data('cart-key');
            const total = parseFloat($cb.data('line-total')) || 0;

            if ($cb.is(':checked')) {
                selectedCount++;
                selectedTotal += total;
                selectedKeys.push(key);
                $row.removeClass('paris-item-unselected');
                $tag.hide();
            } else {
                $row.addClass('paris-item-unselected');
                $tag.show();
            }
        });

        // تحديث أرقام الشريط
        $('.paris-selected-count').text(selectedCount);
        const allSelected = (selectedCount === totalCount);
        $('#paris-select-all-toggle').prop('checked', allSelected);
        $('#paris-btn-toggle-all').text(allSelected ? 'إلغاء تحديد الكل' : 'تحديد الكل');

        // تحديث المجموع الفرعي المعروض
        const formattedTotal = Math.round(selectedTotal) + ' ج.م';
        $('tr.cart-subtotal td').html('<span class="woocommerce-Price-amount amount">' + formattedTotal + '</span>');
        $('tr.order-total td').html('<strong><span class="woocommerce-Price-amount amount">' + formattedTotal + '</span></strong>');

        // تحديث زر إتمام الطلب والتحكم فيه
        const $checkoutBtn = $('.checkout-button');
        if ($checkoutBtn.length) {
            if (selectedCount > 0) {
                $checkoutBtn.removeClass('paris-disabled-checkout');
                $checkoutBtn.css({ 'pointer-events': '', 'opacity': '' });
                let countLabel = selectedCount + ' ' + (selectedCount === 1 ? 'منتج' : (selectedCount === 2 ? 'منتجين' : 'منتجات'));
                $checkoutBtn.html('متابعة الشراء (' + countLabel + ') ←');
                $('#paris-cart-zero-notice').remove();
            } else {
                $checkoutBtn.addClass('paris-disabled-checkout');
                $checkoutBtn.css({ 'pointer-events': 'none', 'opacity': '0.5' });
                $checkoutBtn.html('اختر منتجاً واحداً على الأقل للشراء');
                if ($('#paris-cart-zero-notice').length === 0) {
                    $checkoutBtn.after('<div id="paris-cart-zero-notice" style="color:#d9534f;font-size:13px;font-weight:700;margin-top:8px;text-align:center;">⚠️ يرجى تحديد منتج واحد على الأقل للمتابعة إلى الدفع.</div>');
                }
            }
        }

        // إرسال التحديد في الخلفية عبر AJAX لحفظه في الجلسة
        if (typeof parisAjax !== 'undefined' && parisAjax.ajaxurl) {
            $.post(parisAjax.ajaxurl, {
                action: 'paris_save_cart_selection',
                selected_keys: selectedKeys,
                nonce: parisAjax.nonce
            });
        }
    }

    // تبديل اختيار عنصر واحد
    $(document).on('change', '.paris-cart-item-checkbox', function() {
        updateCartSelectionUI();
    });

    // تبديل اختيار الكل من الـ Checkbox الرئيسي
    $(document).on('change', '#paris-select-all-toggle', function() {
        const isChecked = $(this).is(':checked');
        $('.paris-cart-item-checkbox').prop('checked', isChecked);
        updateCartSelectionUI();
    });

    // تبديل اختيار الكل من زر الأكشن النصي
    $(document).on('click', '#paris-btn-toggle-all', function(e) {
        e.preventDefault();
        const $toggle = $('#paris-select-all-toggle');
        const newState = !$toggle.is(':checked');
        $toggle.prop('checked', newState);
        $('.paris-cart-item-checkbox').prop('checked', newState);
        updateCartSelectionUI();
    });

    // تشغيل التحديث فور تحميل الصفحة
    $(function() {
        if ($('body').hasClass('woocommerce-cart')) {
            updateCartSelectionUI();
        }
    });

    // ============================================================
    // SIDE CART DRAWER SELECTION INTERACTION
    // ============================================================
    function updateDrawerSelectionUI() {
        const $checkboxes = $('.paris-drawer-item-checkbox');
        if ($checkboxes.length === 0) return;

        let selectedCount = 0;
        let selectedTotal = 0;
        const totalCount  = $checkboxes.length;
        const selectedKeys = [];

        $checkboxes.each(function() {
            const $cb   = $(this);
            const $row  = $cb.closest('.paris-cart-item');
            const $note = $row.find('.paris-drawer-unselected-note');
            const key   = $cb.data('key');
            const total = parseFloat($cb.data('line-total')) || 0;

            if ($cb.is(':checked')) {
                selectedCount++;
                selectedTotal += total;
                selectedKeys.push(key);
                $row.removeClass('is-unselected');
                $note.hide();
            } else {
                $row.addClass('is-unselected');
                $note.show();
            }
        });

        $('.paris-drawer-sel-num').text(selectedCount);
        const allSelected = (selectedCount === totalCount);
        $('#paris-drawer-select-all').prop('checked', allSelected);

        const formattedTotal = Math.round(selectedTotal) + ' ج.م';
        $('.paris-cart-total-value').text(formattedTotal);

        const $checkoutBtn = $('.paris-cart-checkout-btn');
        if ($checkoutBtn.length) {
            if (selectedCount > 0) {
                $checkoutBtn.css({ 'pointer-events': '', 'opacity': '' });
                let countLabel = selectedCount + ' ' + (selectedCount === 1 ? 'منتج' : (selectedCount === 2 ? 'منتجين' : 'منتجات'));
                $checkoutBtn.html('كمّل طلبك (' + countLabel + ') &larr;');
                $('#paris-drawer-zero-notice').remove();
            } else {
                $checkoutBtn.css({ 'pointer-events': 'none', 'opacity': '0.5' });
                $checkoutBtn.html('اختر منتجاً واحداً للشراء');
                if ($('#paris-drawer-zero-notice').length === 0) {
                    $checkoutBtn.after('<div id="paris-drawer-zero-notice" style="color:#d9534f;font-size:12.5px;font-weight:700;margin-top:8px;text-align:center;">⚠️ يرجى تحديد منتج واحد على الأقل للشراء.</div>');
                }
            }
        }

        if (typeof parisAjax !== 'undefined' && parisAjax.ajaxurl) {
            $.post(parisAjax.ajaxurl, {
                action: 'paris_save_cart_selection',
                selected_keys: selectedKeys,
                nonce: parisAjax.nonce
            });
        }
    }

    $(document).on('change', '.paris-drawer-item-checkbox', function() {
        updateDrawerSelectionUI();
    });

    $(document).on('change', '#paris-drawer-select-all', function() {
        const isChecked = $(this).is(':checked');
        $('.paris-drawer-item-checkbox').prop('checked', isChecked);
        updateDrawerSelectionUI();
    });

})(jQuery);


