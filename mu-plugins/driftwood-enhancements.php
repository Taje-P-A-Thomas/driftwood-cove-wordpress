<?php
/**
 * Plugin Name: Driftwood Cove enhancements
 * Description: Green-season label on "From" prices, easier-to-read grey and coral text, no footer social icons that lead nowhere, the PayPal test deposit named wherever the 30% deposit is, and a name for every villa photo button. Built by Taje Thomas.
 * Version: 1.2.0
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
				// The deposit can be paid with the PayPal test checkout as soon as an enquiry is sent; say so where the deposit is named.
				$html = strtr(
					$html,
					array(
						'Nothing is charged now. We reply within a day to confirm, then ask for a 30% deposit.' => 'Nothing is charged when you send it. Right after, you can pay the 30% deposit with PayPal’s test sandbox (no real money) to hold the dates, and we reply within a day.',
						'<li>Pay a 30% deposit to secure them.</li>' => '<li>Pay a 30% deposit to secure them. You can pay it right after you send the enquiry with PayPal’s test sandbox, so no real money moves.</li>',
						'hold the dates while you pay a 30% deposit.' => 'hold the dates while you pay a 30% deposit, which you can pay straight away with PayPal’s test sandbox (no real money).',
					)
				);
				// Villa photo buttons whose photo has no description still need a name for screen readers.
				$n    = 0;
				$html = preg_replace_callback(
					'#(<button type="button" class="drift-mosaic__item[^"]*" aria-label=")View photo: (">)#',
					function ( $m ) use ( &$n ) {
						++$n;
						return $m[1] . 'View photo ' . $n . $m[2];
					},
					$html
				);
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
