<?php
/**
 * CLI selftest for cindemir-pi-internal-links.php (no WordPress bootstrap).
 *
 * Usage: php wp-content/mu-plugins/cindemir-pi-internal-links/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/tmp/cindemir-pi-selftest/' );
}

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( ...$args ) {}
	function add_action( ...$args ) {}
	function is_admin() { return false; }
	function is_singular( $type = '' ) { return false; }
	function is_feed() { return false; }
	function is_robots() { return false; }
	function wp_doing_ajax() { return false; }
	function wp_doing_cron() { return false; }
	function wp_parse_url( $url, $component = -1 ) {
		return $component === -1 ? parse_url( $url ) : parse_url( $url, $component );
	}
	function untrailingslashit( $s ) { return rtrim( (string) $s, '/\\' ); }
	function wp_unslash( $s ) { return $s; }
	function sanitize_text_field( $s ) { return is_string( $s ) ? $s : ''; }
	function esc_url( $url ) { return $url; }
	function esc_html( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
	}
}

require_once dirname( __DIR__ ) . '/cindemir-pi-internal-links.php';

$fail = 0;
function expect( $cond, $msg ) {
	global $fail;
	if ( $cond ) {
		echo "PASS $msg\n";
		return;
	}
	$fail++;
	echo "FAIL $msg\n";
}

$articles = cindemir_pi_articles();
expect( count( $articles ) === 25, '25 English hub articles' );
expect( isset( $articles['our-press-statement-regarding-keshia-handa'] ), 'Handa mapped' );
expect( isset( $articles['verdict-rendered-for-the-unbelievable-accident-killing-a-tour-guide-hurriyet-newspaper'] ), 'Avanos mapped' );
expect( isset( $articles['hotel-accident-criminal-liability-turkey'] ), 'Hilton mapped' );
expect( isset( $articles['proving-work-incapacity-turkey-irish-boxer-case'] ), 'Irish tourist mapped' );

$liability = '<p>Personal injury liability is well described under Tort Law.</p><p class="cindemir-tr-fn"><small>Türkçe metin: <a href="https://cindemir.av.tr/x/">TR</a></small></p>';
$out       = cindemir_pi_apply_article_link( $liability, 'personal-injury-liability-in-turkey' );
expect( str_contains( $out, 'cindemir-pi-hub' ), 'wraps first PI phrase' );
expect( str_contains( $out, CINDEMIR_PI_HUB ), 'hub URL present' );
expect( substr_count( $out, 'cindemir-pi-hub' ) === 1, 'one hub link' );
expect( str_contains( $out, 'cindemir-tr-fn' ) && str_contains( $out, 'cindemir.av.tr/x/' ), 'TR footnote kept' );
$again = cindemir_pi_apply_article_link( $out, 'personal-injury-liability-in-turkey' );
expect( substr_count( $again, 'cindemir-pi-hub' ) === 1, 'idempotent wrap' );

$inside_link = '<p><a href="https://example.com/">Personal injury liability</a> stays.</p>';
$skipped     = cindemir_pi_wrap_first( $inside_link, array( 'Personal injury liability' ), CINDEMIR_PI_HUB );
expect( ! str_contains( $skipped, 'cindemir-pi-hub' ), 'does not wrap inside existing anchor' );

$handa = '<div class="entry-content"><p>lack of taking sufficient precautions in order to prevent possible injury ended with unfortunate death</p></div><div class="post_delimiter">';
$handa_out = cindemir_pi_apply_article_link( $handa, 'our-press-statement-regarding-keshia-handa' );
expect( str_contains( $handa_out, 'cindemir-pi-hub' ), 'Handa wrap in entry-content' );
expect( ! str_contains( $handa_out, 'target="_blank"' ), 'same tab' );

$ru = '<p>Уголовное дело о травме ребёнка вследствие удара током в отеле</p>';
$ru_out = cindemir_pi_apply_article_link( $ru, 'doubletree-hilton-istanbul-hotel-injury-case-ru' );
expect( str_contains( $ru_out, 'cindemir-pi-hub' ), 'Hilton RU wrap' );

$zh = '<p>儿童在伊斯坦布尔酒店触电受伤的刑事案件</p>';
$zh_out = cindemir_pi_apply_article_link( $zh, 'doubletree-hilton-istanbul-hotel-injury-case-zh' );
expect( str_contains( $zh_out, 'cindemir-pi-hub' ), 'Hilton ZH wrap' );

$svc = '<section class="cindemir-services__item" id="svc-tort"><h2>Tort law and tourist accidents</h2></section><section id="svc-litigation"></section>';
$svc_out = cindemir_pi_inject_related( $svc );
expect( str_contains( $svc_out, 'Related Case Law and Legal Analysis' ), 'exact related heading' );
expect( substr_count( $svc_out, 'Related Case Law and Legal Analysis' ) === 1, 'heading once' );
expect( str_contains( $svc_out, 'id="related-case-law"' ), 'related id' );
expect( str_contains( $svc_out, 'https://cindemirlaw.com/hotel-accident-criminal-liability-turkey/' ), 'Hilton listed' );
expect( str_contains( $svc_out, 'https://cindemirlaw.com/verdict-rendered-for-the-unbelievable-accident-killing-a-tour-guide-hurriyet-newspaper/' ), 'Avanos listed' );
expect( ! str_contains( $svc_out, 'hukuki destek' ), 'no solicitation' );
expect( ! str_contains( $svc_out, '$150' ), 'no price' );
$svc_again = cindemir_pi_inject_related( $svc_out );
expect( substr_count( $svc_again, 'Related Case Law and Legal Analysis' ) === 1, 'related section idempotent' );

$by = '<span class="fn"><a href="https://cindemirlaw.com/" rel="author">admin</a></span><meta name="author" content="admin" />';
$by_out = cindemir_pi_apply_byline_html( $by );
expect( str_contains( $by_out, 'Gökhan Cindemir, PhD' ), 'byline name' );
expect( str_contains( $by_out, CINDEMIR_PI_BIO ), 'byline links bio' );
expect( ! str_contains( $by_out, 'rel="author">admin' ), 'admin byline gone' );
expect( ! str_contains( $by_out, 'name="author" content="admin"' ), 'meta author updated' );

$hakan = cindemir_pi_other_lawyer_slugs();
expect( in_array( 'hakan-cindemir', $hakan, true ), 'Hakan slug excluded' );

$graph = array(
	array(
		'@type'  => 'Article',
		'author' => array(
			'@id'  => 'https://cindemirlaw.com/#/schema/person/c0c1057ea227ef779979dc9d5a5c4f32',
			'name' => 'Gokhan Cindemir',
		),
	),
	array(
		'@type'  => 'Person',
		'@id'    => 'https://cindemirlaw.com/#/schema/person/c0c1057ea227ef779979dc9d5a5c4f32',
		'name'   => 'Gokhan Cindemir',
		'url'    => 'https://cindemirlaw.com/team/',
		'sameAs' => array( 'https://cindemirlaw.com/team/' ),
	),
);
$patched = cindemir_pi_patch_schema_graph( $graph );
expect( $patched === $graph, 'schema unchanged off article (is_singular stub false)' );

echo $fail ? "RESULT FAIL $fail\n" : "RESULT PASS\n";
exit( $fail ? 1 : 0 );
