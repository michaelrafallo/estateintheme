/**
 * ============================================
 * ESTATEIN
 * Real Estate Website - Interactive Features
 * ============================================
 */

(() => {
  'use strict';

  // ============================================
  // Configuration & Constants
  // ============================================
  const CONFIG = {
    scroll: {
      stickyThreshold: 100,
      scrollToTopThreshold: 300,
      debounceDelay: 10,
    },
    animation: {
      counterDuration: 2500,
      counterStagger: 100,
      sliderTransition: 500,
      sliderAutoDelay: 5000,
      sliderPauseAfterManual: 10000,
    },
    intersection: {
      threshold: 0.3,
      rootMargin: '0px',
    },
    resize: {
      debounceDelay: 250,
    },
  };

  // ============================================
  // Utility Functions
  // ============================================
  
  /**
   * Debounce function to limit function execution frequency
   * @param {Function} func - Function to debounce
   * @param {number} wait - Wait time in milliseconds
   * @param {boolean} immediate - Execute immediately on first call
   * @returns {Function} Debounced function
   */
  const debounce = (func, wait, immediate = false) => {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        timeout = null;
        if (!immediate) func.apply(this, args);
      };
      const callNow = immediate && !timeout;
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
      if (callNow) func.apply(this, args);
    };
  };

  /**
   * Throttle function to limit function execution rate
   * @param {Function} func - Function to throttle
   * @param {number} limit - Time limit in milliseconds
   * @returns {Function} Throttled function
   */
  const throttle = (func, limit) => {
    let inThrottle;
    return function(...args) {
      if (!inThrottle) {
        func.apply(this, args);
        inThrottle = true;
        setTimeout(() => (inThrottle = false), limit);
      }
    };
  };

  /**
   * Request Animation Frame wrapper for better performance
   * @param {Function} callback - Callback function
   * @returns {number} Request ID
   */
  const raf = (callback) => {
    return requestAnimationFrame(callback);
  };

  /**
   * Get scroll position with cross-browser support
   * @returns {number} Scroll position
   */
  const getScrollTop = () => {
    return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
  };

  /**
   * Smooth scroll to top
   */
  const scrollToTop = () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth',
    });
  };

  // ============================================
  // DOM Cache - Single query for reusable elements
  // ============================================
  const DOM = {
    announcement: null,
    siteHeader: null,
    scrollToTopBtn: null,
    menuToggle: null,
    siteNav: null,
    heroSection: null,
    heroStats: null,
    propertySlider: null,
    prevBtn: null,
    nextBtn: null,
    currentPageEl: null,
    totalPagesEl: null,
  };

  // Initialize DOM cache
  const initDOMCache = () => {
    DOM.announcement = document.querySelector('.announcement');
    DOM.siteHeader = document.querySelector('.site-header');
    DOM.scrollToTopBtn = document.querySelector('.scroll-to-top');
    DOM.menuToggle = document.querySelector('.menu-toggle');
    DOM.siteNav = document.querySelector('.site-nav');
    DOM.heroSection = document.querySelector('.hero');
    DOM.heroStats = document.querySelectorAll('.hero__stats strong[data-target]');
    DOM.propertySlider = document.getElementById('propertySlider');
    DOM.prevBtn = document.querySelector('.pagination-btn--prev');
    DOM.nextBtn = document.querySelector('.pagination-btn--next');
    DOM.currentPageEl = document.getElementById('currentPage');
    DOM.totalPagesEl = document.getElementById('totalPages');
  };

  // ============================================
  // Announcement Bar Handler
  // ============================================
  const initAnnouncement = () => {
    if (!DOM.announcement) return;

    const closeButton = DOM.announcement.querySelector('.announcement__close');
    if (!closeButton) return;

    const handleClose = () => {
      DOM.announcement.classList.add('announcement--dismissed');
      DOM.announcement.addEventListener(
        'transitionend',
        () => DOM.announcement?.remove(),
        { once: true }
      );
    };

    closeButton.addEventListener('click', handleClose, { passive: true });
  };

  // ============================================
  // Sticky Header Handler (Optimized with RAF)
  // ============================================
  const initStickyHeader = () => {
    if (!DOM.siteHeader) return;

    let ticking = false;
    let isSticky = false;

    const updateHeader = () => {
      const scrollTop = getScrollTop();
      const shouldBeSticky = scrollTop > CONFIG.scroll.stickyThreshold;

      if (shouldBeSticky !== isSticky) {
        isSticky = shouldBeSticky;
        DOM.siteHeader.classList.toggle('sticky', isSticky);
      }

      ticking = false;
    };

    const onScroll = () => {
      if (!ticking) {
        raf(updateHeader);
        ticking = true;
      }
    };

    // Use passive listener for better scroll performance
    window.addEventListener('scroll', onScroll, { passive: true });
    updateHeader(); // Initial check
  };

  // ============================================
  // Scroll to Top Button Handler
  // ============================================
  const initScrollToTop = () => {
    if (!DOM.scrollToTopBtn) return;

    let ticking = false;
    let isVisible = false;

    const updateVisibility = () => {
      const scrollTop = getScrollTop();
      const shouldBeVisible = scrollTop > CONFIG.scroll.scrollToTopThreshold;

      if (shouldBeVisible !== isVisible) {
        isVisible = shouldBeVisible;
        DOM.scrollToTopBtn.classList.toggle('visible', isVisible);
      }

      ticking = false;
    };

    const onScroll = () => {
      if (!ticking) {
        raf(updateVisibility);
        ticking = true;
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    DOM.scrollToTopBtn.addEventListener('click', scrollToTop, { passive: true });
    updateVisibility(); // Initial check
  };

  // ============================================
  // Mobile Menu Handler
  // ============================================
  const initMobileMenu = () => {
    if (!DOM.menuToggle || !DOM.siteNav) return;

    let isOpen = false;

    const toggleMenu = (open) => {
      isOpen = open;
      DOM.menuToggle.setAttribute('aria-expanded', open);
      DOM.siteNav.classList.toggle('menu-open', open);
      DOM.siteNav.setAttribute('aria-expanded', open);
    };

    const closeMenu = () => {
      if (isOpen) toggleMenu(false);
    };

    // Toggle on button click
    DOM.menuToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      toggleMenu(!isOpen);
    }, { passive: true });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (
        isOpen &&
        !DOM.menuToggle.contains(e.target) &&
        !DOM.siteNav.contains(e.target)
      ) {
        closeMenu();
      }
    }, { passive: true });

    // Close on nav link click
    const navLinks = DOM.siteNav.querySelectorAll('a');
    navLinks.forEach((link) => {
      link.addEventListener('click', closeMenu, { passive: true });
    });
  };

  // ============================================
  // Hero Stats Counter Animation
  // ============================================
  const initHeroStats = () => {
    if (!DOM.heroSection || DOM.heroStats.length === 0) return;

    /**
     * Format number with suffix and formatting
     * @param {number} value - Number to format
     * @param {string} format - Format type ('k' for thousands)
     * @param {string} suffix - Suffix to append
     * @returns {string} Formatted number
     */
    const formatNumber = (value, format, suffix) => {
      let displayValue = value;

      if (format === 'k' && value >= 1000) {
        displayValue = Math.floor(value / 1000) + 'k';
      } else {
        displayValue = Math.floor(value).toString();
      }

      return displayValue + (suffix || '');
    };

    /**
     * Easing function for smooth animation
     * @param {number} t - Progress (0-1)
     * @returns {number} Eased progress
     */
    const easeInOutCubic = (t) => {
      return t < 0.5
        ? 4 * t * t * t
        : 1 - Math.pow(-2 * t + 2, 3) / 2;
    };

    /**
     * Animate counter with smooth easing
     * @param {HTMLElement} element - Element to animate
     * @param {number} delay - Delay in milliseconds
     */
    const animateCounter = (element, delay = 0) => {
      const target = parseFloat(element.getAttribute('data-target')) || 0;
      const suffix = element.getAttribute('data-suffix') || '';
      const format = element.getAttribute('data-format');
      const duration = CONFIG.animation.counterDuration;
      const startTime = performance.now() + delay;
      const startValue = 0;
      let lastValue = -1;

      // Initial fade-in setup
      element.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      element.style.opacity = '0';
      element.style.transform = 'translateY(10px)';

      setTimeout(() => {
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
      }, delay);

      const updateCounter = (currentTime) => {
        const elapsed = Math.max(0, currentTime - startTime);
        const progress = Math.min(elapsed / duration, 1);
        const easedProgress = easeInOutCubic(progress);
        const currentValue = startValue + (target - startValue) * easedProgress;
        const roundedValue = Math.floor(currentValue);

        // Only update DOM if value changed (performance optimization)
        if (roundedValue !== lastValue || progress >= 1) {
          element.textContent = formatNumber(currentValue, format, suffix);
          lastValue = roundedValue;
        }

        if (progress < 1) {
          raf(updateCounter);
        } else {
          // Ensure final value is exact
          element.textContent = formatNumber(target, format, suffix);
          element.style.transition = '';
          element.style.opacity = '';
          element.style.transform = '';
        }
      };

      raf(updateCounter);
    };

    // Intersection Observer for performance
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            DOM.heroStats.forEach((stat, index) => {
              if (!stat.classList.contains('counted')) {
                stat.classList.add('counted');
                animateCounter(stat, index * CONFIG.animation.counterStagger);
              }
            });
            observer.unobserve(entry.target);
          }
        });
      },
      {
        threshold: CONFIG.intersection.threshold,
        rootMargin: CONFIG.intersection.rootMargin,
      }
    );

    observer.observe(DOM.heroSection);
  };

  // ============================================
  // Property Slider (Advanced & Optimized)
  // ============================================
  const initPropertySlider = () => {
    if (!DOM.propertySlider || !DOM.prevBtn || !DOM.nextBtn) return;

    // Slider state
    const state = {
      originalCards: Array.from(DOM.propertySlider.querySelectorAll('.property-card')),
      cardsPerPage: 3,
      currentIndex: 0,
      isTransitioning: false,
      autoSlideInterval: null,
      resizeTimeout: null,
      pauseTimeout: null,
    };

    state.totalCards = state.originalCards.length;
    state.totalPages = Math.ceil(state.totalCards / state.cardsPerPage);

    if (state.totalCards === 0) return;

    /**
     * Get computed gap value
     * @returns {number} Gap in pixels
     */
    const getGap = () => {
      const computedStyle = window.getComputedStyle(DOM.propertySlider);
      return parseFloat(computedStyle.gap) || 24;
    };

    /**
     * Calculate slide distance
     * @returns {number} Distance in pixels
     */
    const getSlideDistance = () => {
      const cardWidth = state.originalCards[0]?.offsetWidth || 0;
      return (cardWidth + getGap()) * state.cardsPerPage;
    };

    /**
     * Update slider position
     * @param {number} translateX - X translation in pixels
     * @param {boolean} useTransition - Use CSS transition
     */
    const setSliderPosition = (translateX, useTransition = true) => {
      DOM.propertySlider.style.transition = useTransition
        ? `transform ${CONFIG.animation.sliderTransition}ms ease`
        : 'none';
      DOM.propertySlider.style.transform = `translateX(${translateX}px)`;
    };

    /**
     * Update page indicator
     */
    const updatePageIndicator = () => {
      const displayPage = ((state.currentIndex % state.totalPages + state.totalPages) % state.totalPages) + 1;
      if (DOM.currentPageEl) {
        DOM.currentPageEl.textContent = String(displayPage).padStart(2, '0');
      }
    };

    /**
     * Handle seamless loop transitions
     * @param {number} direction - Direction of movement (1 = next, -1 = prev)
     */
    const handleLoop = (direction) => {
      const slideDist = getSlideDistance();

      if (direction === 1 && state.currentIndex >= state.totalPages) {
        // Jump to start
        state.currentIndex = 0;
        setSliderPosition(-slideDist, false);
        setTimeout(() => {
          setSliderPosition(-slideDist, true);
          state.isTransitioning = false;
        }, 50);
      } else if (direction === -1 && state.currentIndex < 0) {
        // Jump to end
        state.currentIndex = state.totalPages - 1;
        setSliderPosition(-(state.currentIndex + 1) * slideDist, false);
        setTimeout(() => {
          setSliderPosition(-(state.currentIndex + 1) * slideDist, true);
          state.isTransitioning = false;
        }, 50);
      } else {
        state.isTransitioning = false;
      }
    };

    /**
     * Update slider position and state
     * @param {number} direction - Direction of movement
     */
    const updateSlider = (direction = 0) => {
      if (state.isTransitioning || state.originalCards.length === 0) return;

      const slideDist = getSlideDistance();
      state.isTransitioning = true;

      const translateX = -(state.currentIndex + 1) * slideDist;
      setSliderPosition(translateX, true);
      updatePageIndicator();

      // Handle loop after transition
      setTimeout(() => {
        handleLoop(direction);
      }, CONFIG.animation.sliderTransition);
    };

    /**
     * Navigate to next slide
     */
    const goToNext = () => {
      if (state.isTransitioning) return;
      state.currentIndex++;
      updateSlider(1);
    };

    /**
     * Navigate to previous slide
     */
    const goToPrev = () => {
      if (state.isTransitioning) return;
      state.currentIndex--;
      updateSlider(-1);
    };

    /**
     * Start auto-slide
     */
    const startAutoSlide = () => {
      stopAutoSlide();
      state.autoSlideInterval = setInterval(() => {
        if (!state.isTransitioning) {
          goToNext();
        }
      }, CONFIG.animation.sliderAutoDelay);
    };

    /**
     * Stop auto-slide
     */
    const stopAutoSlide = () => {
      if (state.autoSlideInterval) {
        clearInterval(state.autoSlideInterval);
        state.autoSlideInterval = null;
      }
    };

    /**
     * Pause auto-slide on manual navigation
     */
    const pauseOnManualNav = () => {
      stopAutoSlide();
      if (state.pauseTimeout) clearTimeout(state.pauseTimeout);
      state.pauseTimeout = setTimeout(() => {
        startAutoSlide();
      }, CONFIG.animation.sliderPauseAfterManual);
    };

    // Initialize slider
    const initSlider = () => {
      // Clone cards for infinite loop
      const cloneCardsAtStart = state.originalCards
        .slice(-state.cardsPerPage)
        .map((card) => card.cloneNode(true));
      const cloneCardsAtEnd = state.originalCards
        .slice(0, state.cardsPerPage)
        .map((card) => card.cloneNode(true));

      // Insert clones
      cloneCardsAtStart.forEach((card) =>
        DOM.propertySlider.insertBefore(card, DOM.propertySlider.firstChild)
      );
      cloneCardsAtEnd.forEach((card) => DOM.propertySlider.appendChild(card));

      // Set initial position
      const initialOffset = getSlideDistance();
      setSliderPosition(-initialOffset, false);

      // Update total pages display
      if (DOM.totalPagesEl) {
        DOM.totalPagesEl.textContent = String(state.totalPages).padStart(2, '0');
      }

      // Enable transitions after initialization
      setTimeout(() => {
        setSliderPosition(-initialOffset, true);
        startAutoSlide();
      }, 100);
    };

    // Event listeners
    DOM.nextBtn.addEventListener('click', () => {
      goToNext();
      pauseOnManualNav();
    }, { passive: true });

    DOM.prevBtn.addEventListener('click', () => {
      goToPrev();
      pauseOnManualNav();
    }, { passive: true });

    // Pause on hover
    const sliderContainer = DOM.propertySlider.closest('.property-slider');
    if (sliderContainer) {
      sliderContainer.addEventListener('mouseenter', stopAutoSlide, { passive: true });
      sliderContainer.addEventListener('mouseleave', startAutoSlide, { passive: true });
    }

    // Handle window resize with debounce
    const handleResize = debounce(() => {
      const newSlideDistance = getSlideDistance();
      const newTranslateX = -(state.currentIndex + 1) * newSlideDistance;
      setSliderPosition(newTranslateX, false);
      setTimeout(() => {
        setSliderPosition(newTranslateX, true);
      }, 50);
    }, CONFIG.resize.debounceDelay);

    window.addEventListener('resize', handleResize, { passive: true });

    // Initialize
    initSlider();
  };

  // ============================================
  // Initialization
  // ============================================
  const init = () => {
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
      return;
    }

    // Initialize DOM cache
    initDOMCache();

    // Initialize all features
    initAnnouncement();
    initStickyHeader();
    initScrollToTop();
    initMobileMenu();
    initHeroStats();
    initPropertySlider();
  };

  // Start initialization
  init();
})();
