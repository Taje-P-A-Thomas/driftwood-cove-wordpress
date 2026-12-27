<?php
/**
 * Plugin Name: Driftwood Cove enhancements
 * Description: Green-season label on "From" prices, easier-to-read grey and coral text, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.1.1
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter(
	'option_drift_biz',
	function ( $biz ) {
		if ( ! is_array( $biz ) ) {
			return $biz;
		}
		foreach ( array( 'instagram', 'facebook', 'tiktok' ) as $net ) {
			if ( ! empty( $biz[ $net ] ) && preg_match( '#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[ $net ] ) ) {
				$biz[ $net ] = '';
			}
		}
		return $biz;
	}
);

// "From" prices are green-season rates, so say so wherever they appear; high-season nights cost more.
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		ob_start(
			function ( $html ) {
				if ( stripos( $html, '<html' ) === false ) {
					return $html;
				}
				$html = preg_replace( '#(<p class="drift-card__price"><span>From</span> [^<]+ <span>)a night(</span></p>)#', '$1a night in green season$2', $html );
				$html = preg_replace( '#(<option value="\d+"[^>]*>[^<]*· from US\$[\d,]+)(</option>)#u', '$1 (green season)$2', $html );
				return $html;
			}
		);
	},
	1
);
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_add_inline_script( 'cw-site', "(function(){var fix=function(el){var p=el.querySelector('.drift-quote__hint');if(p&&p.innerHTML.indexOf(' a night. ')>-1&&p.innerHTML.indexOf('green season')<0){p.innerHTML=p.innerHTML.replace(' a night. ',' a night in green season (Apr 16 to Dec 14). ');}};document.querySelectorAll('[data-drift-quote]').forEach(function(el){fix(el);new MutationObserver(function(){fix(el);}).observe(el,{childList:true,subtree:true});});})();" );
	},
	30
);


// Muted grey and the coral labels were slightly too pale on the sand and white backgrounds; deepen them a little, and lift the small footer print.
add_action(
	'wp_head',
	function () {
		echo '<style id="driftwood-enhancements">:root,body{--cw-muted:#56676a;--c-mist:#56676a}.eyebrow:not(.eyebrow--light),.drift-card__tag{color:#a84f33}.section--deep .eyebrow:not(.eyebrow--light){color:#f3c2ad}.site-footer__base{color:#a9bbb9}.site-footer .cw-concept{opacity:1}.site-footer .cw-hours dd,.site-footer .cw-hours__note{opacity:1}</style>';
	},
	30
);
