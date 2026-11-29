/**
 * Jabasoo WordPress Theme — Vanilla JS Interactions, Scroll Choreography & WooCommerce PDP
 * Zero dependencies. Mirrors React prototype animations and interactions.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initHeaderScrollMorph();
    initMegaMenu();
    initMobileDrawer();
    initHomeScrollChoreography();
    initFabricTabs();
    initProductCards();
    initSingleProductPage();
    initProductInfoDrawer();
    initDispatchForm();
    initPocToast();
  });

  /* -------------------------------------------------------------
   * 1. Header Scroll Morph (Wordmark -> Shiva Lingam Emblem)
   * ----------------------------------------------------------- */
  function initHeaderScrollMorph() {
    var wordmark = document.getElementById('brand-wordmark');
    var emblem = document.getElementById('brand-emblem');
    if (!wordmark || !emblem) return;

    var isScrolled = false;

    function updateHeaderState() {
      var shouldScroll = window.scrollY > 40;
      if (shouldScroll === isScrolled) return;
      isScrolled = shouldScroll;

      if (isScrolled) {
        wordmark.classList.remove('opacity-100', 'scale-100');
        wordmark.classList.add('opacity-0', 'scale-50', 'pointer-events-none');

        emblem.classList.remove('opacity-0', 'scale-50', 'pointer-events-none');
        emblem.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
      } else {
        wordmark.classList.remove('opacity-0', 'scale-50', 'pointer-events-none');
        wordmark.classList.add('opacity-100', 'scale-100');

        emblem.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
        emblem.classList.add('opacity-0', 'scale-50', 'pointer-events-none');
      }
    }

    window.addEventListener('scroll', updateHeaderState, { passive: true });
    updateHeaderState();
  }

  /* -------------------------------------------------------------
   * 2. Desktop Minimal Mega Menu (Click / Hover + Preview Swap)
   * ----------------------------------------------------------- */
  function initMegaMenu() {
    var header = document.getElementById('site-header');
    var trigger = document.getElementById('mega-menu-trigger');
    var menu = document.getElementById('mega-menu');
    var underline = document.getElementById('shop-active-underline');
    var previewsContainer = document.getElementById('mega-menu-previews');
    var catButtons = document.querySelectorAll('.mega-cat-btn');
    var aboutLink = document.getElementById('nav-about-link');

    if (!header || !trigger || !menu) return;

    var previewsMap = {};
    try {
      previewsMap = JSON.parse(menu.getAttribute('data-previews') || '{}');
    } catch (e) {
      previewsMap = {};
    }

    var isOpen = false;
    var activeCat = 'all';

    function openMenu() {
      if (isOpen) return;
      isOpen = true;
      trigger.setAttribute('aria-expanded', 'true');
      menu.setAttribute('aria-hidden', 'false');
      menu.classList.remove('opacity-0', '-translate-y-2', 'pointer-events-none');
      menu.classList.add('opacity-100', 'translate-y-0');
      if (underline) underline.classList.remove('hidden');
      renderPreviews(activeCat);
    }

    function closeMenu() {
      if (!isOpen) return;
      isOpen = false;
      trigger.setAttribute('aria-expanded', 'false');
      menu.setAttribute('aria-hidden', 'true');
      menu.classList.remove('opacity-100', 'translate-y-0');
      menu.classList.add('opacity-0', '-translate-y-2', 'pointer-events-none');
      if (underline) underline.classList.add('hidden');
    }

    function renderPreviews(catKey) {
      if (!previewsContainer) return;
      var cards = previewsMap[catKey] || previewsMap.all || [];
      var defaultShopUrl = (window.jabasooTheme && window.jabasooTheme.shopUrl) || '#';

      previewsContainer.innerHTML = cards
        .map(function (card) {
          var href = card.url || defaultShopUrl;
          return (
            '<a href="' +
            escapeHtml(href) +
            '" class="group text-left block cursor-pointer w-28 sm:w-32">' +
            '<div class="aspect-[3/4] bg-[#F8F9FA] overflow-hidden mb-2">' +
            '<img src="' +
            escapeHtml(card.img) +
            '" alt="' +
            escapeHtml(card.title) +
            '" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" referrerpolicy="no-referrer" />' +
            '</div>' +
            '<div class="space-y-0.5">' +
            '<h4 class="text-[11px] font-normal text-[#0A0A0A] truncate">' +
            escapeHtml(card.title) +
            '</h4>' +
            '<div class="flex items-center justify-between text-[11px] text-[#71717A]">' +
            '<span class="tabular-nums">' +
            escapeHtml(card.price) +
            '</span>' +
            '<span class="opacity-0 group-hover:opacity-100 transition-opacity text-[#0A0A0A]">' +
            '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>' +
            '</span>' +
            '</div>' +
            '</div>' +
            '</a>'
          );
        })
        .join('');
    }

    function setActiveCategory(catKey) {
      activeCat = catKey;
      catButtons.forEach(function (btn) {
        var btnCat = btn.getAttribute('data-mega-cat');
        if (btnCat === catKey) {
          btn.classList.remove('text-[#52525B]', 'hover:text-[#0A0A0A]');
          btn.classList.add('text-[#0A0A0A]', 'font-medium', 'underline', 'underline-offset-4');
        } else {
          btn.classList.remove('text-[#0A0A0A]', 'font-medium', 'underline', 'underline-offset-4');
          btn.classList.add('text-[#52525B]', 'hover:text-[#0A0A0A]');
        }
      });
      renderPreviews(catKey);
    }

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      if (isOpen) closeMenu();
      else openMenu();
    });

    trigger.addEventListener('mouseenter', openMenu);

    if (aboutLink) {
      aboutLink.addEventListener('mouseenter', closeMenu);
    }

    header.addEventListener('mouseleave', closeMenu);

    catButtons.forEach(function (btn) {
      btn.addEventListener('mouseenter', function () {
        var cat = btn.getAttribute('data-mega-cat') || 'all';
        setActiveCategory(cat);
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });

    document.addEventListener('mousedown', function (e) {
      if (isOpen && !header.contains(e.target)) {
        closeMenu();
      }
    });
  }

  /* -------------------------------------------------------------
   * 3. Mobile Navigation Drawer
   * ----------------------------------------------------------- */
  function initMobileDrawer() {
    var toggleBtn = document.getElementById('mobile-menu-toggle');
    var drawer = document.getElementById('mobile-nav-drawer');
    var iconMenu = document.getElementById('mobile-icon-menu');
    var iconClose = document.getElementById('mobile-icon-close');
    var closeTargets = document.querySelectorAll('[data-mobile-close]');

    if (!toggleBtn || !drawer) return;

    var mobileOpen = false;

    function setMobileOpen(open) {
      mobileOpen = open;
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');

      if (open) {
        drawer.classList.remove('hidden');
        if (iconMenu) iconMenu.classList.add('hidden');
        if (iconClose) iconClose.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      } else {
        drawer.classList.add('hidden');
        if (iconMenu) iconMenu.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
        document.body.style.overflow = '';
      }
    }

    toggleBtn.addEventListener('click', function () {
      setMobileOpen(!mobileOpen);
    });

    closeTargets.forEach(function (el) {
      el.addEventListener('click', function () {
        setMobileOpen(false);
      });
    });
  }

  /* -------------------------------------------------------------
   * 4. Homepage Scroll Choreography
   * ----------------------------------------------------------- */
  function initHomeScrollChoreography() {
    var appShell = document.getElementById('jabasoo-app');
    var heroImg = document.getElementById('hero-zoom-image');
    var timelineSection = document.getElementById('timeline-section');
    var progressPill = document.getElementById('timeline-progress-pill');
    var fibersSection = document.getElementById('fibers-section');
    var phaseButtons = document.querySelectorAll('.timeline-phase-nav');

    if (!timelineSection && !heroImg) return;

    var currentAtmosphere = 'dawn';
    var ticking = false;

    var THEME_CLASSES = {
      app: {
        dawn: ['bg-[#FFFFFF]', 'text-[#0A0A0A]'],
        twilight: ['bg-[#F1F3F7]', 'text-[#0F172A]'],
        midnight: ['bg-[#0A0A0A]', 'text-[#F8FAFC]'],
      },
      surface: {
        dawn: ['bg-[#F8F9FA]', 'border-[#E5E7EB]'],
        twilight: ['bg-[#E2E6EE]', 'border-[#CBD5E1]'],
        midnight: ['bg-[#141414]', 'border-[#27272A]'],
      },
    };

    function applyAtmosphere(theme) {
      if (theme === currentAtmosphere) return;
      currentAtmosphere = theme;

      if (appShell) {
        Object.keys(THEME_CLASSES.app).forEach(function (key) {
          THEME_CLASSES.app[key].forEach(function (cls) {
            appShell.classList.remove(cls);
          });
        });
        THEME_CLASSES.app[theme].forEach(function (cls) {
          appShell.classList.add(cls);
        });
      }

      if (timelineSection) {
        Object.keys(THEME_CLASSES.surface).forEach(function (key) {
          THEME_CLASSES.surface[key].forEach(function (cls) {
            timelineSection.classList.remove(cls);
          });
        });
        THEME_CLASSES.surface[theme].forEach(function (cls) {
          timelineSection.classList.add(cls);
        });
      }
    }

    function updateActivePhaseButton(activeIndex) {
      phaseButtons.forEach(function (btn, idx) {
        if (idx === activeIndex) {
          btn.classList.remove('opacity-40', 'hover:opacity-75');
          btn.classList.add('opacity-100', 'translate-x-1.5');
        } else {
          btn.classList.remove('opacity-100', 'translate-x-1.5');
          btn.classList.add('opacity-40', 'hover:opacity-75');
        }
      });
    }

    phaseButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var phaseId = btn.getAttribute('data-phase-btn');
        var theme = btn.getAttribute('data-phase-theme') || 'dawn';
        applyAtmosphere(theme);
        var target = document.getElementById('phase-' + phaseId);
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      });
    });

    function onScrollFrame() {
      var scrollY = window.scrollY;
      var windowHeight = window.innerHeight;

      if (heroImg) {
        var scale = 1 + Math.min(Math.max(scrollY * 0.0005, 0), 0.25);
        heroImg.style.transform = 'scale(' + scale.toFixed(4) + ')';
      }

      if (timelineSection) {
        var rect = timelineSection.getBoundingClientRect();
        var sectionTop = rect.top;
        var sectionHeight = rect.height;

        if (sectionTop <= windowHeight * 0.75 && rect.bottom >= windowHeight * 0.25) {
          var scrolledAmount = (windowHeight * 0.75 - sectionTop) / (sectionHeight + windowHeight * 0.5);
          var clamped = Math.max(0, Math.min(1, scrolledAmount));

          if (progressPill) {
            var topPct = Math.min(Math.max(clamped * 80, 0), 80);
            progressPill.style.top = topPct.toFixed(2) + '%';
          }

          var activeIdx = clamped < 0.33 ? 0 : clamped < 0.66 ? 1 : 2;
          updateActivePhaseButton(activeIdx);

          if (clamped < 0.33) {
            applyAtmosphere('dawn');
          } else if (clamped < 0.66) {
            applyAtmosphere('twilight');
          } else {
            applyAtmosphere('midnight');
          }
        }
      }

      if (timelineSection && fibersSection) {
        var s4Rect = fibersSection.getBoundingClientRect();
        var enterProgress = (windowHeight - s4Rect.top) / windowHeight;
        var p = Math.max(0, Math.min(1, enterProgress));

        var s3Scale = 1 - p * 0.07;
        var opProgress = Math.max(0, Math.min(1, p / 0.85));
        var s3Opacity = 1 - opProgress * 0.5;
        var s3Radius = p * 32;

        timelineSection.style.transform = 'scale(' + s3Scale.toFixed(4) + ')';
        timelineSection.style.opacity = s3Opacity.toFixed(4);
        timelineSection.style.borderRadius = s3Radius.toFixed(1) + 'px';
      }

      ticking = false;
    }

    window.addEventListener(
      'scroll',
      function () {
        if (!ticking) {
          window.requestAnimationFrame(onScrollFrame);
          ticking = true;
        }
      },
      { passive: true }
    );

    onScrollFrame();
  }

  /* -------------------------------------------------------------
   * 5. Fibers That Breathe Interactive Tabs
   * ----------------------------------------------------------- */
  function initFabricTabs() {
    var section = document.getElementById('fibers-section');
    if (!section) return;

    var fabricsData = {};
    try {
      fabricsData = JSON.parse(section.getAttribute('data-fabrics') || '{}');
    } catch (e) {
      return;
    }

    var tabBtns = section.querySelectorAll('.fabric-tab-btn');
    var imgEl = document.getElementById('fabric-preview-image');
    var titleEl = document.getElementById('fabric-title');
    var specEl = document.getElementById('fabric-spec');
    var descEl = document.getElementById('fabric-desc');
    var originEl = document.getElementById('fabric-origin');

    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-fabric-tab');
        var data = fabricsData[key];
        if (!data) return;

        tabBtns.forEach(function (t) {
          var isMatch = t === btn;
          t.setAttribute('aria-selected', isMatch ? 'true' : 'false');
          if (isMatch) {
            t.classList.remove('text-[#71717A]', 'hover:text-[#0A0A0A]');
            t.classList.add('border-b-2', 'border-[#0A0A0A]', 'font-semibold', 'text-[#0A0A0A]');
          } else {
            t.classList.remove('border-b-2', 'border-[#0A0A0A]', 'font-semibold', 'text-[#0A0A0A]');
            t.classList.add('text-[#71717A]', 'hover:text-[#0A0A0A]');
          }
        });

        if (imgEl) {
          imgEl.src = data.image;
          imgEl.alt = data.name;
        }
        if (titleEl) titleEl.textContent = data.name;
        if (specEl) specEl.textContent = data.spec;
        if (descEl) descEl.textContent = data.whyPriced;
        if (originEl) originEl.textContent = data.origin;
      });
    });
  }

  /* -------------------------------------------------------------
   * Shared Wishlist Storage Helpers
   * ----------------------------------------------------------- */
  var WISHLIST_STORAGE_KEY = 'jabasoo_poc_wishlist';

  function getWishlist() {
    try {
      var list = JSON.parse(localStorage.getItem(WISHLIST_STORAGE_KEY) || '[]');
      return Array.isArray(list) ? list : [];
    } catch (e) {
      return [];
    }
  }

  function toggleWishlistId(productId) {
    var wishlist = getWishlist();
    var idStr = String(productId);
    var idx = wishlist.indexOf(idStr);
    if (idx > -1) {
      wishlist.splice(idx, 1);
    } else {
      wishlist.push(idStr);
    }
    try {
      localStorage.setItem(WISHLIST_STORAGE_KEY, JSON.stringify(wishlist));
    } catch (err) {
      // ignore quota error
    }
    syncWishlistUI();
  }

  function syncWishlistUI() {
    var wishlist = getWishlist();
    var headerCount = document.getElementById('header-wishlist-count');

    if (headerCount) {
      headerCount.textContent = '(' + wishlist.length + ')';
      if (wishlist.length > 0) {
        headerCount.classList.remove('hidden');
      } else {
        headerCount.classList.add('hidden');
      }
    }

    document.querySelectorAll('[data-bookmark-btn]').forEach(function (btn) {
      var pid = String(btn.getAttribute('data-bookmark-btn'));
      var svg = btn.querySelector('.bookmark-svg');
      var isSaved = wishlist.indexOf(pid) !== -1;
      btn.setAttribute('aria-label', isSaved ? 'Remove from wishlist' : 'Save to wishlist');
      if (svg) {
        if (isSaved) {
          svg.classList.add('fill-[#0A0A0A]');
        } else {
          svg.classList.remove('fill-[#0A0A0A]');
        }
      }
      if (btn.id === 'pdp-bookmark-btn') {
        var lbl = document.getElementById('pdp-bookmark-label');
        if (lbl) lbl.textContent = isSaved ? 'Saved' : 'Save';
      }
    });
  }

  /* -------------------------------------------------------------
   * 6. Product Cards (Hover Swap, Color Swatches, Navigation, Bookmark)
   * ----------------------------------------------------------- */
  function initProductCards() {
    syncWishlistUI();

    document.querySelectorAll('.jabasoo-product-card').forEach(function (card) {
      var img = card.querySelector('.product-card-img');
      var bookmarkBtn = card.querySelector('[data-bookmark-btn]');
      var swatchBtns = card.querySelectorAll('[data-swatch-btn]');
      var productUrl = card.getAttribute('data-product-url');

      if (productUrl) {
        card.addEventListener('click', function () {
          window.location.href = productUrl;
        });
      }

      if (img) {
        card.addEventListener('mouseenter', function () {
          var secondary = img.getAttribute('data-secondary-img');
          if (secondary) img.src = secondary;
        });

        card.addEventListener('mouseleave', function () {
          var primary = img.getAttribute('data-primary-img');
          if (primary) img.src = primary;
        });
      }

      if (bookmarkBtn) {
        bookmarkBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          toggleWishlistId(bookmarkBtn.getAttribute('data-bookmark-btn'));
        });
      }

      swatchBtns.forEach(function (swatch) {
        swatch.addEventListener('click', function (e) {
          e.stopPropagation();
          var newPrimary = swatch.getAttribute('data-swatch-primary');
          var newSecondary = swatch.getAttribute('data-swatch-secondary') || newPrimary;

          if (img && newPrimary) {
            img.setAttribute('data-primary-img', newPrimary);
            img.setAttribute('data-secondary-img', newSecondary);
            img.src = newPrimary;
          }

          swatchBtns.forEach(function (s) {
            s.classList.remove('ring-1', 'ring-[#0A0A0A]', 'ring-offset-2', 'border-[#0A0A0A]');
            s.classList.add('border-[#D1D5DB]', 'hover:border-[#6B7280]');
          });
          swatch.classList.remove('border-[#D1D5DB]', 'hover:border-[#6B7280]');
          swatch.classList.add('ring-1', 'ring-[#0A0A0A]', 'ring-offset-2', 'border-[#0A0A0A]');
        });
      });
    });
  }

  /* -------------------------------------------------------------
   * 7. WooCommerce Single Product Detail Page
   *    - Collapsing 3-line description on scroll
   *    - Color swatch gallery switching
   *    - Real WC variation matching (price, stock, max_qty, variation_id)
   *    - Native WooCommerce AJAX Add to Cart
   * ----------------------------------------------------------- */
  function initSingleProductPage() {
    var root = document.querySelector('.jabasoo-single-product');
    if (!root) return;

    var config = {};
    try {
      config = JSON.parse(root.getAttribute('data-product-config') || '{}');
    } catch (e) {
      return;
    }

    var descBox = document.getElementById('pdp-collapsing-desc');
    var galleryCol = document.getElementById('pdp-gallery-column');
    var colorBtns = root.querySelectorAll('[data-pdp-color-btn]');
    var sizeBtns = root.querySelectorAll('[data-pdp-size-btn]');
    var colorInput = document.getElementById('pdp-color-input');
    var sizeInput = document.getElementById('pdp-size-input');
    var variationInput = document.getElementById('pdp-variation-id');
    var colorNameDisplay = document.getElementById('pdp-selected-color-name');
    var priceDisplay = document.getElementById('pdp-price-display');
    var regPriceDisplay = document.getElementById('pdp-regular-price-display');
    var stockStatusEl = document.getElementById('pdp-stock-status');
    var sizeErrorEl = document.getElementById('pdp-size-error');
    var sizeErrorText = document.getElementById('pdp-size-error-text');
    var qtyMinus = document.getElementById('pdp-qty-minus');
    var qtyPlus = document.getElementById('pdp-qty-plus');
    var qtyInput = document.getElementById('pdp-qty-input');
    var qtyDisplay = document.getElementById('pdp-qty-display');
    var addBtn = document.getElementById('pdp-add-to-bag-btn');
    var addBtnLabel = document.getElementById('pdp-add-btn-label');
    var addBtnPrice = document.getElementById('pdp-add-btn-price');
    var cartForm = document.getElementById('pdp-cart-form');
    var cartFeedback = document.getElementById('pdp-cart-feedback');
    var cartFeedbackText = document.getElementById('pdp-cart-feedback-text');
    var viewBagLink = document.getElementById('pdp-view-bag-link');
    var pdpBookmarkBtn = document.getElementById('pdp-bookmark-btn');

    var selectedColorSlug = colorInput ? colorInput.value : '';
    var selectedSizeSlug = sizeInput ? sizeInput.value : '';
    var quantity = 1;
    var activePrice = Number(config.basePrice) || 0;
    var activeMaxQty = null;

    // Collapsing description on scroll
    if (descBox) {
      var descCollapsed = false;
      window.addEventListener(
        'scroll',
        function () {
          var shouldCollapse = window.scrollY > 100;
          if (shouldCollapse === descCollapsed) return;
          descCollapsed = shouldCollapse;
          if (descCollapsed) {
            descBox.classList.remove('max-h-24', 'opacity-100', 'py-1');
            descBox.classList.add('max-h-0', 'opacity-0', 'py-0');
          } else {
            descBox.classList.remove('max-h-0', 'opacity-0', 'py-0');
            descBox.classList.add('max-h-24', 'opacity-100', 'py-1');
          }
        },
        { passive: true }
      );
    }

    // Bookmark toggle on PDP
    if (pdpBookmarkBtn) {
      pdpBookmarkBtn.addEventListener('click', function () {
        toggleWishlistId(pdpBookmarkBtn.getAttribute('data-bookmark-btn'));
      });
      syncWishlistUI();
    }

    function formatPrice(val) {
      var sym = config.currencySymbol || '₹';
      return sym + Math.round(Number(val) || 0).toLocaleString('en-IN');
    }

    function updateGalleryImages(images) {
      if (!galleryCol || !images || !images.length) return;
      var labels = config.viewLabels || ['Campaign Look', 'Tactile Texture', 'Living Drape', 'Atelier Tailoring'];
      galleryCol.innerHTML = images
        .map(function (src, idx) {
          var lbl = labels[idx] || 'View 0' + (idx + 1);
          return (
            '<div class="relative aspect-[3/4] w-full bg-[#F1F3F5] overflow-hidden">' +
            '<img src="' +
            escapeHtml(src) +
            '" alt="' +
            escapeHtml((config.name || 'Product') + ' - ' + lbl) +
            '" class="w-full h-full object-cover object-center" referrerpolicy="no-referrer" />' +
            '<span class="absolute bottom-5 left-5 text-[10px] tracking-[0.2em] uppercase font-medium text-[#0A0A0A] bg-white/90 backdrop-blur-sm px-3 py-1 border border-[#E5E7EB]">' +
            escapeHtml(lbl) +
            '</span>' +
            '</div>'
          );
        })
        .join('');
    }

    function findMatchingVariation(colorSlug, sizeSlug) {
      if (!config.isVariable || !Array.isArray(config.variations)) return null;
      var cKey = config.colorAttrKey;
      var sKey = config.sizeAttrKey;

      return (
        config.variations.find(function (v) {
          var attrs = v.attributes || {};
          var vColor = cKey ? attrs[cKey] || '' : '';
          var vSize = sKey ? attrs[sKey] || '' : '';

          var colorMatch = !cKey || vColor === '' || vColor === colorSlug;
          var sizeMatch = !sKey || vSize === '' || vSize === sizeSlug;
          return colorMatch && sizeMatch;
        }) || null
      );
    }

    function isSizeAvailableForColor(sizeSlug, colorSlug) {
      if (!config.isVariable || !Array.isArray(config.variations)) return true;
      var cKey = config.colorAttrKey;
      var sKey = config.sizeAttrKey;

      return config.variations.some(function (v) {
        var attrs = v.attributes || {};
        var vColor = cKey ? attrs[cKey] || '' : '';
        var vSize = sKey ? attrs[sKey] || '' : '';
        var colorMatch = !cKey || !colorSlug || vColor === '' || vColor === colorSlug;
        var sizeMatch = !sKey || vSize === '' || vSize === sizeSlug;
        return colorMatch && sizeMatch && v.is_in_stock && v.is_purchasable;
      });
    }

    function refreshSizeAvailability() {
      if (!sizeBtns.length) return;
      sizeBtns.forEach(function (btn) {
        var sSlug = btn.getAttribute('data-size-slug');
        var available = isSizeAvailableForColor(sSlug, selectedColorSlug);
        var isSelected = sSlug === selectedSizeSlug;

        btn.disabled = !available;
        btn.classList.remove(
          'border-[#E5E7EB]',
          'text-[#9CA3AF]',
          'bg-[#F9FAFB]',
          'cursor-not-allowed',
          'line-through',
          'border-[#0A0A0A]',
          'bg-[#0A0A0A]',
          'text-white',
          'bg-white',
          'text-[#0A0A0A]',
          'hover:border-[#0A0A0A]'
        );

        if (!available) {
          btn.classList.add('border-[#E5E7EB]', 'text-[#9CA3AF]', 'bg-[#F9FAFB]', 'cursor-not-allowed', 'line-through');
          if (isSelected) {
            selectedSizeSlug = '';
            if (sizeInput) sizeInput.value = '';
          }
        } else if (isSelected) {
          btn.classList.add('border-[#0A0A0A]', 'bg-[#0A0A0A]', 'text-white');
        } else {
          btn.classList.add('border-[#E5E7EB]', 'bg-white', 'text-[#0A0A0A]', 'hover:border-[#0A0A0A]');
        }
      });
    }

    function refreshVariationState() {
      var hasSizes = sizeBtns.length > 0;
      var matched = null;

      if (config.isVariable) {
        if (!hasSizes || selectedSizeSlug) {
          matched = findMatchingVariation(selectedColorSlug, selectedSizeSlug);
        } else if (selectedColorSlug) {
          // Preview price from first in-stock variation for this color if size not chosen yet
          var previewMatch = findMatchingVariation(selectedColorSlug, '');
          if (previewMatch) {
            activePrice = previewMatch.price;
          }
        }
      }

      if (matched) {
        activePrice = matched.price;
        activeMaxQty = matched.max_qty;
        if (variationInput) variationInput.value = matched.variation_id;

        if (priceDisplay) priceDisplay.textContent = formatPrice(matched.price);
        if (regPriceDisplay) {
          if (matched.regular_price > matched.price) {
            regPriceDisplay.textContent = formatPrice(matched.regular_price);
            regPriceDisplay.classList.remove('hidden');
          } else {
            regPriceDisplay.classList.add('hidden');
          }
        }

        if (stockStatusEl) {
          if (!matched.is_in_stock) {
            stockStatusEl.textContent = 'Currently out of stock in this selection.';
            stockStatusEl.classList.add('text-[#DC2626]');
            stockStatusEl.classList.remove('text-[#71717A]');
          } else if (matched.availability_text) {
            stockStatusEl.textContent = matched.availability_text;
            stockStatusEl.classList.remove('text-[#DC2626]');
            stockStatusEl.classList.add('text-[#71717A]');
          } else {
            stockStatusEl.textContent = '';
          }
        }

        if (activeMaxQty && quantity > activeMaxQty) {
          quantity = Math.max(1, activeMaxQty);
          if (qtyInput) qtyInput.value = quantity;
          if (qtyDisplay) qtyDisplay.textContent = quantity;
        }

        if (addBtn) {
          var purchasable = matched.is_in_stock && matched.is_purchasable;
          addBtn.disabled = !purchasable;
          if (addBtnLabel) addBtnLabel.textContent = purchasable ? 'Add to Bag' : 'Out of Stock';
          if (addBtnPrice) {
            addBtnPrice.innerHTML = purchasable ? '&middot; ' + formatPrice(activePrice * quantity) : '';
          }
        }
      } else {
        activeMaxQty = null;
        if (variationInput) variationInput.value = '0';
        if (priceDisplay) priceDisplay.textContent = formatPrice(activePrice);
        if (stockStatusEl) stockStatusEl.textContent = '';
        if (addBtn) {
          var canAdd = Boolean(config.inStock);
          addBtn.disabled = !canAdd;
          if (addBtnLabel) addBtnLabel.textContent = canAdd ? 'Add to Bag' : 'Out of Stock';
          if (addBtnPrice) {
            addBtnPrice.innerHTML = canAdd ? '&middot; ' + formatPrice(activePrice * quantity) : '';
          }
        }
      }
    }

    // Color swatch clicks
    colorBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var idx = parseInt(btn.getAttribute('data-color-index') || '0', 10);
        var slug = btn.getAttribute('data-color-slug') || '';
        var name = btn.getAttribute('data-color-name') || '';

        selectedColorSlug = slug;
        if (colorInput) colorInput.value = slug;
        if (colorNameDisplay) colorNameDisplay.textContent = name;

        colorBtns.forEach(function (b) {
          if (b === btn) {
            b.classList.remove('border-transparent', 'hover:border-[#CBD5E1]');
            b.classList.add('border-[#0A0A0A]', 'scale-110');
          } else {
            b.classList.remove('border-[#0A0A0A]', 'scale-110');
            b.classList.add('border-transparent', 'hover:border-[#CBD5E1]');
          }
        });

        if (config.colors && config.colors[idx] && config.colors[idx].images) {
          updateGalleryImages(config.colors[idx].images);
        }

        refreshSizeAvailability();
        refreshVariationState();
      });
    });

    // Size button clicks
    sizeBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (btn.disabled) return;
        selectedSizeSlug = btn.getAttribute('data-size-slug') || '';
        if (sizeInput) sizeInput.value = selectedSizeSlug;
        if (sizeErrorEl) sizeErrorEl.classList.add('hidden');
        if (cartFeedback) cartFeedback.classList.add('hidden');

        refreshSizeAvailability();
        refreshVariationState();
      });
    });

    // Quantity stepper
    if (qtyMinus) {
      qtyMinus.addEventListener('click', function () {
        quantity = Math.max(1, quantity - 1);
        if (qtyInput) qtyInput.value = quantity;
        if (qtyDisplay) qtyDisplay.textContent = quantity;
        refreshVariationState();
      });
    }

    if (qtyPlus) {
      qtyPlus.addEventListener('click', function () {
        var next = quantity + 1;
        if (activeMaxQty && next > activeMaxQty) {
          next = activeMaxQty;
        }
        quantity = next;
        if (qtyInput) qtyInput.value = quantity;
        if (qtyDisplay) qtyDisplay.textContent = quantity;
        refreshVariationState();
      });
    }

    // Native WooCommerce AJAX Add to Cart
    if (cartForm) {
      cartForm.addEventListener('submit', function (e) {
        if (sizeBtns.length > 0 && !selectedSizeSlug) {
          e.preventDefault();
          if (sizeErrorText) sizeErrorText.textContent = 'Please select a size to continue.';
          if (sizeErrorEl) sizeErrorEl.classList.remove('hidden');
          return;
        }

        if (config.isVariable && (!variationInput || !variationInput.value || variationInput.value === '0')) {
          var matchCheck = findMatchingVariation(selectedColorSlug, selectedSizeSlug);
          if (matchCheck && variationInput) {
            variationInput.value = matchCheck.variation_id;
          } else {
            e.preventDefault();
            if (sizeErrorText) sizeErrorText.textContent = 'This combination is currently unavailable.';
            if (sizeErrorEl) sizeErrorEl.classList.remove('hidden');
            return;
          }
        }

        // If AJAX config exists, add via native WC()->cart endpoint cleanly
        if (window.jabasooTheme && window.jabasooTheme.ajaxUrl && window.jabasooTheme.wcActive) {
          e.preventDefault();

          var origLabel = addBtnLabel ? addBtnLabel.textContent : 'Add to Bag';
          if (addBtn) addBtn.disabled = true;
          if (addBtnLabel) addBtnLabel.textContent = 'Adding...';
          if (cartFeedback) cartFeedback.classList.add('hidden');

          var formData = new FormData(cartForm);
          formData.append('action', 'jabasoo_add_to_cart');
          formData.append('nonce', window.jabasooTheme.nonce);

          fetch(window.jabasooTheme.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
          })
            .then(function (res) {
              return res.json();
            })
            .then(function (payload) {
              if (addBtn) addBtn.disabled = false;
              if (addBtnLabel) addBtnLabel.textContent = origLabel;

              if (payload && payload.success && payload.data) {
                var bagCountEl = document.getElementById('header-bag-count');
                if (bagCountEl && typeof payload.data.cartCount !== 'undefined') {
                  bagCountEl.textContent = '(' + payload.data.cartCount + ')';
                }
                if (cartFeedback && cartFeedbackText) {
                  cartFeedbackText.textContent = payload.data.message || 'Added to your shopping bag.';
                  if (viewBagLink && payload.data.cartUrl) {
                    viewBagLink.href = payload.data.cartUrl;
                    viewBagLink.classList.remove('hidden');
                  }
                  cartFeedback.classList.remove('hidden');
                }
              } else {
                var errMsg = (payload && payload.data && payload.data.message) || 'Could not add this item to your bag.';
                if (cartFeedback && cartFeedbackText) {
                  cartFeedbackText.textContent = errMsg;
                  if (viewBagLink) viewBagLink.classList.add('hidden');
                  cartFeedback.classList.remove('hidden');
                }
              }
            })
            .catch(function () {
              // Fallback to standard form POST if fetch fails
              cartForm.submit();
            });
        }
      });
    }

    refreshSizeAvailability();
    refreshVariationState();
  }

  /* -------------------------------------------------------------
   * 8. Slide-Over Product Info Drawer & Size Guide
   * ----------------------------------------------------------- */
  function initProductInfoDrawer() {
    var drawer = document.getElementById('pdp-info-drawer');
    if (!drawer) return;

    var backdrop = document.getElementById('pdp-info-drawer-backdrop');
    var panel = document.getElementById('pdp-info-drawer-panel');
    var closeBtn = document.getElementById('pdp-info-drawer-close');
    var titleEl = document.getElementById('pdp-info-drawer-title');
    var sections = drawer.querySelectorAll('[data-drawer-section]');
    var openTriggers = document.querySelectorAll('[data-open-drawer]');
    var unitBtns = drawer.querySelectorAll('[data-size-unit]');

    var TITLES = {
      details: 'Garment Details & Construction',
      'size-fit': 'Size & Fit Analysis',
      certificates: 'Certificates & Traceability',
      returns: 'Returns & Exchanges',
      'size-guide': 'Sizing Guide & Measurements',
    };

    var isOpen = false;

    function openDrawer(type) {
      isOpen = true;
      if (titleEl) titleEl.textContent = TITLES[type] || 'Product Information';

      sections.forEach(function (sec) {
        if (sec.getAttribute('data-drawer-section') === type) {
          sec.classList.remove('hidden');
        } else {
          sec.classList.add('hidden');
        }
      });

      drawer.classList.remove('hidden');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';

      window.requestAnimationFrame(function () {
        if (backdrop) {
          backdrop.classList.remove('opacity-0');
          backdrop.classList.add('opacity-100');
        }
        if (panel) {
          panel.classList.remove('translate-x-full');
          panel.classList.add('translate-x-0');
        }
      });
    }

    function closeDrawer() {
      if (!isOpen) return;
      isOpen = false;
      if (backdrop) {
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
      }
      if (panel) {
        panel.classList.remove('translate-x-0');
        panel.classList.add('translate-x-full');
      }
      setTimeout(function () {
        if (!isOpen) {
          drawer.classList.add('hidden');
          drawer.setAttribute('aria-hidden', 'true');
          document.body.style.overflow = '';
        }
      }, 350);
    }

    openTriggers.forEach(function (btn) {
      btn.addEventListener('click', function () {
        openDrawer(btn.getAttribute('data-open-drawer') || 'details');
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (backdrop) backdrop.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isOpen) closeDrawer();
    });

    // Size guide unit toggle (CM / INCHES)
    unitBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var unit = btn.getAttribute('data-size-unit') || 'cm';
        unitBtns.forEach(function (b) {
          if (b === btn) {
            b.classList.add('bg-[#111111]', 'text-white');
            b.classList.remove('text-[#777777]', 'hover:text-[#111111]');
          } else {
            b.classList.remove('bg-[#111111]', 'text-white');
            b.classList.add('text-[#777777]', 'hover:text-[#111111]');
          }
        });

        drawer.querySelectorAll('.size-unit-label').forEach(function (lbl) {
          lbl.textContent = unit;
        });

        drawer.querySelectorAll('td[data-cm][data-in]').forEach(function (cell) {
          cell.textContent = cell.getAttribute('data-' + unit);
        });
      });
    });
  }

  /* -------------------------------------------------------------
   * 9. Footer Atelier Dispatch Email Form
   * ----------------------------------------------------------- */
  function initDispatchForm() {
    var form = document.getElementById('atelier-dispatch-form');
    var input = document.getElementById('atelier-dispatch-email');
    var successMsg = document.getElementById('dispatch-success-msg');

    if (!form || !input || !successMsg) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (input.value && input.value.trim() !== '') {
        input.value = '';
        form.classList.add('hidden');
        successMsg.classList.remove('hidden');
      }
    });
  }

  /* -------------------------------------------------------------
   * 10. Subtle POC Notice Toast for Omitted Routes
   * ----------------------------------------------------------- */
  function initPocToast() {
    var toast = document.getElementById('jabasoo-poc-toast');
    if (!toast) return;

    var timer = null;

    document.addEventListener('click', function (e) {
      var target = e.target.closest('[data-poc-notice]');
      if (!target) return;

      var msg = target.getAttribute('data-poc-notice');
      if (!msg) return;

      toast.textContent = msg;
      toast.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
      toast.classList.add('opacity-100', 'translate-y-0');

      if (timer) clearTimeout(timer);
      timer = setTimeout(function () {
        toast.classList.remove('opacity-100', 'translate-y-0');
        toast.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none');
      }, 3200);
    });
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }
})();
