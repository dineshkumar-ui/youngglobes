/**
 * Young Globes — front-end behaviours.
 *
 * Progressive enhancement only: nav scroll state, scroll-reveal, animated stat
 * counters and the testimonial slider. Bootstrap's bundle handles dropdowns,
 * the offcanvas drawer and accordions.
 *
 * @package YoungGlobes
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		stickyHeader();
		megaMenuHover();
		scrollReveal();
		statCounters();
		testimonialSliders();
		currentYear();
	} );

	/**
	 * Open primary-nav dropdowns / mega panels on hover (desktop only).
	 *
	 * Click still works for touch and keyboard; this just adds the hover
	 * affordance expected of a marketing mega menu. Uses Bootstrap's Dropdown
	 * instance so Popper keeps the panel positioned under the trigger.
	 */
	function megaMenuHover() {
		var desktop = window.matchMedia( '(min-width: 992px)' );
		if ( ! desktop.matches || ! window.bootstrap ) {
			return;
		}
		var items = document.querySelectorAll( '.primary-nav .nav-item.dropdown' );
		items.forEach( function ( item ) {
			var toggle = item.querySelector( '[data-bs-toggle="dropdown"]' );
			if ( ! toggle ) {
				return;
			}
			var dropdown = window.bootstrap.Dropdown.getOrCreateInstance( toggle );
			item.addEventListener( 'mouseenter', function () {
				dropdown.show();
			} );
			item.addEventListener( 'mouseleave', function () {
				dropdown.hide();
			} );
		} );
	}

	/**
	 * Toggle a class on the header once the page is scrolled.
	 */
	function stickyHeader() {
		var header = document.querySelector( '.site-header' );
		if ( ! header ) {
			return;
		}
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}

	/**
	 * Reveal elements with .yg-reveal as they enter the viewport.
	 */
	function scrollReveal() {
		var nodes = document.querySelectorAll( '.yg-reveal' );
		if ( ! nodes.length ) {
			return;
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			nodes.forEach( function ( n ) {
				n.classList.add( 'is-visible' );
			} );
			return;
		}
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -10% 0px', threshold: 0.12 }
		);
		nodes.forEach( function ( n ) {
			io.observe( n );
		} );
	}

	/**
	 * Animate numbers with a [data-count] target when scrolled into view.
	 */
	function statCounters() {
		var values = document.querySelectorAll( '.yg-stats__value[data-count]' );
		if ( ! values.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var prefersReduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}
					var node = entry.target.querySelector( '.num' );
					var target = parseFloat( entry.target.getAttribute( 'data-count' ) );
					io.unobserve( entry.target );
					if ( prefersReduced || isNaN( target ) || ! node ) {
						return;
					}
					animateNumber( node, target );
				} );
			},
			{ threshold: 0.4 }
		);
		values.forEach( function ( v ) {
			io.observe( v );
		} );
	}

	/**
	 * Tween a number from 0 to its target.
	 *
	 * @param {HTMLElement} node   Element to update.
	 * @param {number}      target Final value.
	 */
	function animateNumber( node, target ) {
		var start = performance.now();
		var duration = 1200;
		var step = function ( now ) {
			var progress = Math.min( ( now - start ) / duration, 1 );
			var eased = 1 - Math.pow( 1 - progress, 3 );
			node.textContent = Math.round( eased * target ).toString();
			if ( progress < 1 ) {
				requestAnimationFrame( step );
			} else {
				node.textContent = target.toString();
			}
		};
		requestAnimationFrame( step );
	}

	/**
	 * Auto-advancing testimonial slider(s).
	 */
	function testimonialSliders() {
		var sliders = document.querySelectorAll( '[data-yg-slider]' );
		sliders.forEach( function ( slider ) {
			var slides = slider.querySelectorAll( '.yg-testimonials__slide' );
			var dots = slider.querySelectorAll( '[data-dot]' );
			if ( slides.length < 2 ) {
				return;
			}
			var index = 0;
			var timer = null;

			var show = function ( i ) {
				index = ( i + slides.length ) % slides.length;
				slides.forEach( function ( s, n ) {
					s.classList.toggle( 'is-active', n === index );
				} );
				dots.forEach( function ( d, n ) {
					d.classList.toggle( 'is-active', n === index );
				} );
			};

			var play = function () {
				timer = window.setInterval( function () {
					show( index + 1 );
				}, 6000 );
			};
			var stop = function () {
				if ( timer ) {
					window.clearInterval( timer );
				}
			};

			dots.forEach( function ( dot, n ) {
				dot.addEventListener( 'click', function () {
					stop();
					show( n );
					play();
				} );
			} );

			slider.addEventListener( 'mouseenter', stop );
			slider.addEventListener( 'mouseleave', play );

			show( 0 );
			play();
		} );
	}

	/**
	 * Fill any [data-current-year] elements (footer copyright).
	 */
	function currentYear() {
		var year = new Date().getFullYear();
		document.querySelectorAll( '[data-current-year]' ).forEach( function ( n ) {
			n.textContent = year;
		} );
	}
} )();
