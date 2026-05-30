(function ($) {
	'use strict';

	var editorSyncBound = false;

	function toNumber(value, fallback) {
		var number = parseFloat(value);
		return Number.isFinite(number) ? number : fallback;
	}

	function updateBackgrounds(swiper, backgrounds) {
		if (!backgrounds.length) {
			return;
		}

		var activeSlide = null;
		var bestDistance = Number.POSITIVE_INFINITY;

		swiper.slides.forEach(function (slide) {
			var distance = Math.abs(slide.progress);
			if (distance < bestDistance) {
				bestDistance = distance;
				activeSlide = slide;
			}
		});

		backgrounds.forEach(function (background, index) {
			if (index === 0 && activeSlide) {
				var gradient = activeSlide.getAttribute('data-bg-gradient') || '';
				if (gradient) {
					background.style.background = gradient;
				}
				background.style.opacity = '1';
				return;
			}

			background.style.opacity = '0';
		});
	}

	function applyProgressTransforms(swiper, backgrounds) {
		swiper.slides.forEach(function (slide) {
			var progress = Math.max(-1, Math.min(1, slide.progress));
			var progressAbs = Math.abs(progress);
			var translateX = progress * -90;
			var rotateShoe = progressAbs * 15 - 15;
			var textMaskY = progressAbs * 45;
			var scale = 1 - progressAbs * 0.16;

			var card = slide.querySelector('.co-card');
			var image = slide.querySelector('.co-card__shoe-img');
			var shadow = slide.querySelector('.co-card__shoe-shadow');

			if (card) {
				card.style.transform = 'scale(' + scale + ')';
			}

			if (image) {
				image.style.transform = 'translate3d(' + translateX + 'px, 0, 0) rotate(' + rotateShoe + 'deg)';
			}

			if (shadow) {
				shadow.style.transform = 'translate3d(' + translateX / 2 + 'px, 0, 0)';
			}

			var textMasks = slide.querySelectorAll('.text-mask .co-text-mask-line');
			textMasks.forEach(function (item, index) {
				item.style.transform = 'translate3d(0,' + textMaskY * (index + 1) + 'px,0)';
			});
		});

		updateBackgrounds(swiper, backgrounds);
	}

	function applyTransition(swiper, speed, backgrounds) {
		swiper.slides.forEach(function (slide) {
			var card = slide.querySelector('.co-card');
			var image = slide.querySelector('.co-card__shoe-img');
			var shadow = slide.querySelector('.co-card__shoe-shadow');
			var textMasks = slide.querySelectorAll('.text-mask .co-text-mask-line');

			if (card) {
				card.style.transition = speed + 'ms';
			}
			if (image) {
				image.style.transition = speed + 'ms';
			}
			if (shadow) {
				shadow.style.transition = speed + 'ms';
			}
			textMasks.forEach(function (item) {
				item.style.transition = speed + 'ms';
			});
		});

		backgrounds.forEach(function (background) {
			background.style.transition = speed + 'ms';
		});
	}

	function buildConfig($widget, options) {
		var carousel = $widget.find('.co-carousel')[0];
		var prev = $widget.find('.co-carousel__nav-button.prev')[0];
		var next = $widget.find('.co-carousel__nav-button.next')[0];
		var pagination = $widget.find('.co-carousel__pagination')[0];
		var backgrounds = $widget.find('.co-background').toArray();

		var config = {
			slidesPerView: toNumber(options.slidesPerViewMobile, 1),
			spaceBetween: toNumber(options.spaceBetween, 30),
			speed: toNumber(options.speed, 900),
			loop: !!options.loop,
			centeredSlides: true,
			watchSlidesProgress: true,
			observer: true,
			observeParents: true,
			resizeObserver: true,
			allowTouchMove: !!options.mouseDrag,
			grabCursor: !!options.mouseDrag,
			breakpoints: {
				768: {
					slidesPerView: toNumber(options.slidesPerViewTablet, 1.2)
				},
				1024: {
					slidesPerView: toNumber(options.slidesPerViewDesktop, 1.4)
				}
			},
			on: {
				init: function (swiper) {
					swiper.updateSlidesProgress();
					applyProgressTransforms(swiper, backgrounds);

					// Ensure proper centering after late layout/image calculations on refresh.
					setTimeout(function () {
						swiper.update();
						swiper.updateSlidesProgress();
						if (swiper.params.loop && typeof swiper.slideToLoop === 'function') {
							swiper.slideToLoop(swiper.realIndex, 0, false);
						} else {
							swiper.slideTo(swiper.activeIndex, 0, false);
						}
						applyProgressTransforms(swiper, backgrounds);
					}, 80);
				},
				progress: function (swiper) {
					applyProgressTransforms(swiper, backgrounds);
				},
				setTransition: function (swiper, speed) {
					applyTransition(swiper, speed, backgrounds);
				},
				transitionEnd: function (swiper) {
					swiper.params.speed = toNumber(options.speed, 900);
				}
			}
		};

		if (options.showNavigation && prev && next) {
			config.navigation = {
				prevEl: prev,
				nextEl: next
			};
		}

		if (options.showPagination && pagination) {
			config.pagination = {
				el: pagination,
				clickable: true
			};
		}

		if (options.autoplay) {
			config.autoplay = {
				delay: toNumber(options.autoplayDelay, 3000),
				disableOnInteraction: false,
				pauseOnMouseEnter: true
			};
		}

		if (options.keyboard) {
			config.keyboard = {
				enabled: true,
				onlyInViewport: true
			};
		}

		return {
			element: carousel,
			config: config
		};
	}

	function getWidgetWrap($scope) {
		if (!$scope || !$scope.length) {
			return $();
		}

		if ($scope.hasClass('co-carousel-wrap')) {
			return $scope;
		}

		return $scope.find('.co-carousel-wrap').first();
	}

	function scheduleInit($scope, delay) {
		var $widget = getWidgetWrap($scope);
		if (!$widget.length) {
			return;
		}

		var previousTimer = $widget.data('coInitTimer');
		if (previousTimer) {
			clearTimeout(previousTimer);
		}

		var timer = setTimeout(function () {
			var $targetScope = $widget.closest('.elementor-element');
			if (!$targetScope.length) {
				$targetScope = $widget.parent();
			}
			initCarousel($targetScope);
		}, typeof delay === 'number' ? delay : 70);

		$widget.data('coInitTimer', timer);
	}

	function attachEditorMutationObserver($scope) {
		if (typeof elementorFrontend === 'undefined' || !elementorFrontend.isEditMode()) {
			return;
		}

		if (typeof MutationObserver === 'undefined') {
			return;
		}

		var $widget = getWidgetWrap($scope);
		if (!$widget.length) {
			return;
		}

		var existingObserver = $widget.data('coMutationObserver');
		if (existingObserver && typeof existingObserver.disconnect === 'function') {
			existingObserver.disconnect();
		}

		var observer = new MutationObserver(function (mutations) {
			if ($widget.data('coInitLock')) {
				return;
			}

			var shouldRefresh = false;

			mutations.forEach(function (mutation) {
				if (shouldRefresh) {
					return;
				}

				if (mutation.type === 'childList' || mutation.type === 'characterData') {
					shouldRefresh = true;
					return;
				}

				if (mutation.type === 'attributes') {
					var attr = mutation.attributeName || '';
					if (attr.indexOf('data-') === 0 || attr === 'src') {
						shouldRefresh = true;
					}
				}
			});

			if (shouldRefresh) {
				scheduleInit($widget, 40);
			}
		});

		observer.observe($widget[0], {
			subtree: true,
			childList: true,
			characterData: true,
			attributes: true,
			attributeFilter: ['src', 'data-carousel-options', 'data-bg-gradient', 'data-bg-style']
		});

		$widget.data('coMutationObserver', observer);
	}

	function bindEditorControlSync() {
		if (editorSyncBound) {
			return;
		}

		if (typeof elementorFrontend === 'undefined' || !elementorFrontend.isEditMode()) {
			return;
		}

		if (typeof elementor === 'undefined' || !elementor.hooks) {
			return;
		}

		editorSyncBound = true;

		elementor.hooks.addAction('panel/open_editor/widget', function (panel, model) {
			if (!model || !model.get || model.get('widgetType') !== 'product_carousel_slider') {
				return;
			}

			if (model.__coLiveSyncBound) {
				return;
			}

			model.__coLiveSyncBound = true;

			model.on('change', function () {
				var widgetId = model.get('id');
				if (!widgetId) {
					return;
				}

				var $scope = $('.elementor-element[data-id="' + widgetId + '"]');
				if ($scope.length) {
					scheduleInit($scope, 25);
				}
			});
		});
	}

	function stabilizeAfterMediaLoad($widget, swiper, backgrounds) {
		var $images = $widget.find('.co-card__shoe-img');
		if (!$images.length) {
			return;
		}

		var pending = 0;
		$images.each(function () {
			if (!this.complete) {
				pending++;
			}
		});

		if (!pending) {
			return;
		}

		var run = function () {
			pending--;
			if (pending > 0) {
				return;
			}

			swiper.update();
			swiper.updateSlidesProgress();
			if (swiper.params.loop && typeof swiper.slideToLoop === 'function') {
				swiper.slideToLoop(swiper.realIndex, 0, false);
			} else {
				swiper.slideTo(swiper.activeIndex, 0, false);
			}
			applyProgressTransforms(swiper, backgrounds);
		};

		$images.each(function () {
			if (this.complete) {
				return;
			}
			this.addEventListener('load', run, { once: true });
			this.addEventListener('error', run, { once: true });
		});
	}

	function initCarousel($scope) {
		var $widget = getWidgetWrap($scope);
		if (!$widget.length) {
			return;
		}

		$widget.data('coInitLock', true);

		var existingObserver = $widget.data('coMutationObserver');
		if (existingObserver && typeof existingObserver.disconnect === 'function') {
			existingObserver.disconnect();
		}

		var existing = $widget.data('coSwiperInstance');
		if (existing && typeof existing.destroy === 'function') {
			existing.destroy(true, true);
		}

		var options = $widget.attr('data-carousel-options');
		if (!options) {
			$widget.data('coInitLock', false);
			return;
		}

		try {
			options = JSON.parse(options);
		} catch (error) {
			$widget.data('coInitLock', false);
			return;
		}

		var built = buildConfig($widget, options);
		if (!built.element || typeof Swiper === 'undefined') {
			$widget.data('coInitLock', false);
			return;
		}

		var swiper = new Swiper(built.element, built.config);
		$widget.data('coSwiperInstance', swiper);
		stabilizeAfterMediaLoad($widget, swiper, $widget.find('.co-background').toArray());
		attachEditorMutationObserver($scope);

		setTimeout(function () {
			$widget.data('coInitLock', false);
		}, 0);
	}

	$(window).on('elementor/frontend/init', function () {
		bindEditorControlSync();
		elementorFrontend.hooks.addAction('frontend/element_ready/product_carousel_slider.default', initCarousel);
	});

	$(function () {
		$('.elementor-widget-product_carousel_slider').each(function () {
			initCarousel($(this));
		});
	});
})(jQuery);
