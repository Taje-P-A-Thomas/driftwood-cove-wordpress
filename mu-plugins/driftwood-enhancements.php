<?php
/**
 * Plugin Name: Driftwood Cove enhancements
 * Description: Green-season label on "From" prices, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.0.0
 * Author: Taje Thomas
 */
if (!defined('ABSPATH')) { exit; }

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter('option_drift_biz', function ($biz) {
  if (!is_array($biz)) { return $biz; }
  foreach (array('instagram', 'facebook', 'tiktok') as $net) {
    if (!empty($biz[$net]) && preg_match('#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[$net])) { $biz[$net] = ''; }
  }
  return $biz;
});

// "From" prices are green-season rates, so say so wherever they appear; high-season nights cost more.
add_action('template_redirect', function () {
  if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) { return; }
  ob_start(function ($html) {
    if (stripos($html, '<html') === false) { return $html; }
    $html = preg_replace('#(<p class="drift-card__price"><span>From</span> [^<]+ <span>)a night(</span></p>)#', '$1a night in green season$2', $html);
    $html = preg_replace('#(<option value="\d+"[^>]*>[^<]*· from US\$[\d,]+)(</option>)#u', '$1 (green season)$2', $html);
    return $html;
  });
}, 1);
add_action('wp_enqueue_scripts', function () {
  wp_add_inline_script('cw-site', "(function(){var fix=function(el){var p=el.querySelector('.drift-quote__hint');if(p&&p.innerHTML.indexOf(' a night. ')>-1&&p.innerHTML.indexOf('green season')<0){p.innerHTML=p.innerHTML.replace(' a night. ',' a night in green season (Apr 16 to Dec 14). ');}};document.querySelectorAll('[data-drift-quote]').forEach(function(el){fix(el);new MutationObserver(function(){fix(el);}).observe(el,{childList:true,subtree:true});});})();");
}, 30);
