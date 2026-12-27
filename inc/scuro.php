<?php
/**
 * Modalita' scura (0.11.0): pulsante sole/luna accanto alla ricerca.
 * 0.11.1: solo per gli utenti loggati, in prova; per aprirla a tutti togliere i due controlli is_user_logged_in().
 * Il sito parte sempre chiaro; la scelta resta nel browser (localStorage "bn_tema").
 * I CSS scuri li scarica solo chi usa lo scuro. Si generano con tools/scuro.py di betnero-core.
 *
 * @package betnero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Script nella testata, in linea: lo scuro si applica prima che la pagina si veda (niente lampo bianco)
 * e il pulsante risponde subito, senza aspettare gli altri script. document.write perche' il foglio
 * di stile deve bloccare il disegno della pagina in tutti i browser.
 */
add_action( 'wp_head', function () {
	if ( ! is_user_logged_in() ) {
		return;
	}
	$css = apply_filters( 'betnero_scuro_css', array( get_theme_file_uri( 'assets/css/scuro.css' ) . '?ver=' . BETNERO_THEME_VERSION ) );
	?>
<script id="bn-tema-js">(function(d,css){var h=d.documentElement,K='bn_tema',pronto=false;
function leggi(){try{return localStorage.getItem(K)==='scuro';}catch(e){return false;}}
function segna(){var s=h.classList.contains('bn-dark'),b=d.querySelectorAll('.bn-tema'),i;for(i=0;i<b.length;i++){b[i].setAttribute('aria-pressed',s?'true':'false');b[i].title=s?'Passa alla modalità chiara':'Passa alla modalità scura';}}
function metti(s){h.classList.toggle('bn-dark',s);segna();}
if(leggi()){pronto=true;h.classList.add('bn-dark');d.write(css.map(function(u){return '<link rel="stylesheet" href="'+u+'">';}).join(''));}
d.addEventListener('DOMContentLoaded',segna);
d.addEventListener('click',function(e){if(!e.target.closest||!e.target.closest('.bn-tema')){return;}
var s=!h.classList.contains('bn-dark'),n=css.length;try{localStorage.setItem(K,s?'scuro':'chiaro');}catch(err){}
if(!s||pronto){metti(s);return;}
pronto=true;css.forEach(function(u){var l=d.createElement('link');l.rel='stylesheet';l.href=u;l.onload=l.onerror=function(){if(!--n){metti(leggi());}};d.head.appendChild(l);});
});})(document,<?php echo wp_json_encode( array_values( $css ) ); ?>);</script>
	<?php
}, 2 );

// Velox Optimizer: lo script deve girare subito, non alla prima interazione.
add_filter( 'velox_delay_js_extra_exclusions', function ( $list ) {
	$list   = (array) $list;
	$list[] = 'bn_tema';
	return $list;
} );

/** Pulsanti accanto alla ricerca dell'header: quelli aggiunti da betnero-core (0.12.0, la schedina) e la modalita' scura. */
add_filter( 'render_block_core/search', function ( $html, $block ) {
	if ( false === strpos( isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '', 'bn-search' ) ) {
		return $html;
	}
	$b = apply_filters( 'betnero_azioni', '' );
	if ( is_user_logged_in() ) {
		$b .= '<button type="button" class="bn-tema" aria-label="Modalità scura" aria-pressed="false" title="Passa alla modalità scura">'
			. '<svg class="bn-tema-luna" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11z"/></svg>'
			. '<svg class="bn-tema-sole" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>'
			. '</button>';
	}
	return '' === $b ? $html : '<div class="bn-azioni">' . $b . $html . '</div>';
}, 10, 2 );
