<?php
/**
 * Plugin Name: Cindemir PI Internal Links
 * Description: Bidirectional personal-injury hub links and Gökhan Cindemir, PhD bylines on cindemirlaw.com.
 * Version: 1.0.0
 * Author: Cindemir Law Office
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_PI_HUB  = 'https://cindemirlaw.com/services/#personal-injury';
const CINDEMIR_PI_BIO  = 'https://cindemirlaw.com/gokhan-cindemir/';
const CINDEMIR_PI_NAME = 'Gökhan Cindemir, PhD';

/**
 * English personal-injury / compensation case-law posts and hotel-accident analysis.
 *
 * needles: first match in the post body is wrapped with one hub link.
 *
 * @return array<string, array{title:string,url:string,needles:array<int,string>}>
 */
function cindemir_pi_articles(): array {
	$h = 'https://cindemirlaw.com';
	return array(
		'our-press-statement-regarding-keshia-handa' => array(
			'title'   => 'Our press statement regarding Keshia Handa',
			'url'     => $h . '/our-press-statement-regarding-keshia-handa/',
			'needles' => array( 'possible injury' ),
		),
		'fatal-hotel-accidents-negligence-turkiye' => array(
			'title'   => 'Fatal Hotel Accidents in Türkiye and the Assessment of Negligence',
			'url'     => $h . '/fatal-hotel-accidents-negligence-turkiye/',
			'needles' => array( 'compensation arising from the same accident' ),
		),
		'verdict-rendered-for-the-unbelievable-accident-killing-a-tour-guide-hurriyet-newspaper' => array(
			'title'   => 'The Avanos Hotel Accident Judgment: Direct Claims Against a Liability Insurer',
			'url'     => $h . '/verdict-rendered-for-the-unbelievable-accident-killing-a-tour-guide-hurriyet-newspaper/',
			'needles' => array( 'after a fatal accident' ),
		),
		'hotel-accident-criminal-liability-turkey' => array(
			'title'   => 'DoubleTree by Hilton Istanbul: Hotel Injury Case Before the Turkish Court of Cassation',
			'url'     => $h . '/hotel-accident-criminal-liability-turkey/',
			'needles' => array( 'child injured by an electric shock' ),
		),
		'proving-work-incapacity-turkey-irish-boxer-case' => array(
			'title'   => 'Proving Work Incapacity in Türkiye with Medical Records from Abroad: The Irish Tourist Case',
			'url'     => $h . '/proving-work-incapacity-turkey-irish-boxer-case/',
			'needles' => array( 'civil claim for damages' ),
		),
		'personal-injury-liability-in-turkey' => array(
			'title'   => 'Personal Injury Liability in Turkey',
			'url'     => $h . '/personal-injury-liability-in-turkey/',
			'needles' => array( 'Personal injury liability' ),
		),
		'personal-injury-and-car-accidents-under-turkish-law' => array(
			'title'   => 'Personal Injury and Car Accidents under Turkish Law',
			'url'     => $h . '/personal-injury-and-car-accidents-under-turkish-law/',
			'needles' => array( 'personal injury compensation' ),
		),
		'car-accident-in-turkey-and-legal-compensation-issues' => array(
			'title'   => 'Car Accident in Turkey and Compensation Issues',
			'url'     => $h . '/car-accident-in-turkey-and-legal-compensation-issues/',
			'needles' => array( 'Compensation and civil law procedure' ),
		),
		'accidents-on-the-road-in-turkey-car-crashes-traffic-accidents' => array(
			'title'   => 'Accidents on the Road in Turkey, Car Crashes, Traffic Accidents',
			'url'     => $h . '/accidents-on-the-road-in-turkey-car-crashes-traffic-accidents/',
			'needles' => array( 'claim against insurance company' ),
		),
		'wrongful-death-claim-in-turkey-under-turkish-law' => array(
			'title'   => 'Wrongful Death Claim in Turkey under Turkish Law',
			'url'     => $h . '/wrongful-death-claim-in-turkey-under-turkish-law/',
			'needles' => array( 'Turkish Tort Law' ),
		),
		'insurance-arbitration-and-compensation-claims-regarding-car-accidents-in-turkey' => array(
			'title'   => 'Insurance Arbitration and Compensation Claims regarding Car Accidents in Turkey',
			'url'     => $h . '/insurance-arbitration-and-compensation-claims-regarding-car-accidents-in-turkey/',
			'needles' => array( 'determination of compensation amount' ),
		),
		'hotel-elevator-accident-turkey-what-to-do' => array(
			'title'   => 'Injured in a Hotel Elevator in Turkey: What to Do',
			'url'     => $h . '/hotel-elevator-accident-turkey-what-to-do/',
			'needles' => array( 'elevator accident during a hotel stay' ),
		),
		'hotel-accident-claims-in-turkey' => array(
			'title'   => 'Hotel Accident Claims in Turkey',
			'url'     => $h . '/hotel-accident-claims-in-turkey/',
			'needles' => array( 'claims against hotels' ),
		),
		'malpractice-cases-in-turkey' => array(
			'title'   => 'Medical Malpractice and Medical Negligence Claims in Turkey',
			'url'     => $h . '/malpractice-cases-in-turkey/',
			'needles' => array( 'malpractice cases in Turkey' ),
		),
		'plastic-surgery-malpractice-in-turkish-law' => array(
			'title'   => 'Plastic Surgery Malpractice in Turkish Law',
			'url'     => $h . '/plastic-surgery-malpractice-in-turkish-law/',
			'needles' => array( 'malpractice cases related to foreigners' ),
		),
		'food-poisoning-hotel-turkey-what-to-do' => array(
			'title'   => 'Ill After Eating at a Hotel in Turkey: What Should You Do?',
			'url'     => $h . '/food-poisoning-hotel-turkey-what-to-do/',
			'needles' => array( 'Illness during a hotel stay' ),
		),
		'slip-and-fall-hotel-turkey-what-to-do' => array(
			'title'   => 'Slipped and Fell at a Hotel in Turkey: What Should You Do?',
			'url'     => $h . '/slip-and-fall-hotel-turkey-what-to-do/',
			'needles' => array( 'slip and fall during a holiday' ),
		),
		'hotel-balcony-fall-turkey-what-to-do' => array(
			'title'   => 'Fell from a Hotel Balcony in Turkey: What Should the Family Do?',
			'url'     => $h . '/hotel-balcony-fall-turkey-what-to-do/',
			'needles' => array( 'fall from a hotel balcony' ),
		),
		'hotel-accident-turkey-evidence-before-returning-home' => array(
			'title'   => 'Injured at a Hotel in Turkey? Evidence to Collect Before Returning Home',
			'url'     => $h . '/hotel-accident-turkey-evidence-before-returning-home/',
			'needles' => array( 'injured at a hotel' ),
		),
		'hotel-tour-operator-insurer-accident-turkey' => array(
			'title'   => 'Hotel, Tour Operator or Insurer: Who Should a Foreign Tourist Contact?',
			'url'     => $h . '/hotel-tour-operator-insurer-accident-turkey/',
			'needles' => array( 'hotel accident in Turkey' ),
		),
		'injured-hotel-water-slide-turkey' => array(
			'title'   => 'Injured on a Water Slide at a Hotel in Turkey?',
			'url'     => $h . '/injured-hotel-water-slide-turkey/',
			'needles' => array( 'accident at a Turkish hotel aquapark' ),
		),
		'hotel-spa-accident-turkey' => array(
			'title'   => 'What to Do After a Hotel Spa Accident in Turkey',
			'url'     => $h . '/hotel-spa-accident-turkey/',
			'needles' => array( 'injured at a hotel spa' ),
		),
		'statute-of-limitations-related-to-personal-injury-cases-in-turkey' => array(
			'title'   => 'Statute of Limitations Related to Personal Injury Cases in Turkey',
			'url'     => $h . '/statute-of-limitations-related-to-personal-injury-cases-in-turkey/',
			'needles' => array( 'personal injury claims' ),
		),
		'turkish-law-of-torts' => array(
			'title'   => 'Turkish Law of Torts',
			'url'     => $h . '/turkish-law-of-torts/',
			'needles' => array( 'usually in the form of compensation' ),
		),
		'proving-the-damage-of-a-victim-by-forensic-hospitals-under-malpractice-law-in-turkey' => array(
			'title'   => 'Proving the Damage of a Victim by Forensic Hospitals under Malpractice Law in Turkey',
			'url'     => $h . '/proving-the-damage-of-a-victim-by-forensic-hospitals-under-malpractice-law-in-turkey/',
			'needles' => array( 'personal injury cases' ),
		),
	);
}

/**
 * WPML / language variants: in-body hub link only (not listed again on the English hub).
 *
 * @return array<string, array{needles:array<int,string>}>
 */
function cindemir_pi_translations(): array {
	return array(
		'doubletree-hilton-istanbul-hotel-injury-case-ru' => array(
			'needles' => array( 'травме ребёнка вследствие удара током', 'травме ребенка вследствие удара током' ),
		),
		'doubletree-hilton-istanbul-hotel-injury-case-zh' => array(
			'needles' => array( '触电受伤' ),
		),
		'avanos-pryamoy-isk-k-strahovshchiku-otelya' => array(
			'needles' => array( 'обратиться напрямую к страховщику' ),
		),
		'avanos-hotel-accident-direct-insurance-claim-zh' => array(
			'needles' => array( '民事赔偿请求' ),
		),
		'dokazatelstvo-utrati-trudosposobnosti-turciya-irlandskiy-bokser' => array(
			'needles' => array( 'гражданском деле о возмещении вреда' ),
		),
	);
}

/**
 * Lawyer profile slugs that must keep their existing byline.
 *
 * @return array<int, string>
 */
function cindemir_pi_other_lawyer_slugs(): array {
	return array(
		'hakan-cindemir',
		'hakan-cindemir-2',
		'hakan-cindemir-attorney-at-law-senior-attorney-of-the-law-office',
		'cenker-degirmenci-legal-advisorgeneral-coordinator',
		'independent-certified-public-accountant-financial-consultant-taner-cevik',
		'independent-certified-public-accountant-financial-consultant-taner-cevik-2',
	);
}

function cindemir_pi_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return untrailingslashit( rawurldecode( $path ) );
}

function cindemir_pi_request_slug(): string {
	return trim( cindemir_pi_request_path(), '/' );
}

function cindemir_pi_is_english_services(): bool {
	if ( cindemir_pi_request_path() !== '/services' ) {
		return false;
	}
	$lang = '';
	if ( defined( 'ICL_LANGUAGE_CODE' ) && is_string( ICL_LANGUAGE_CODE ) ) {
		$lang = strtolower( ICL_LANGUAGE_CODE );
	}
	if ( isset( $_GET['lang'] ) && is_string( $_GET['lang'] ) ) {
		$lang = strtolower( sanitize_text_field( wp_unslash( $_GET['lang'] ) ) );
	}
	return $lang === '' || $lang === 'en';
}

function cindemir_pi_is_pi_article_slug( string $slug ): bool {
	return isset( cindemir_pi_articles()[ $slug ] ) || isset( cindemir_pi_translations()[ $slug ] );
}

function cindemir_pi_is_gokhan_byline_post(): bool {
	if ( is_admin() ) {
		return false;
	}
	if ( ! is_singular( 'post' ) ) {
		return false;
	}
	$slug = '';
	$post = get_queried_object();
	if ( $post instanceof WP_Post ) {
		$slug = (string) $post->post_name;
	}
	if ( $slug === '' ) {
		$slug = cindemir_pi_request_slug();
	}
	if ( $slug === '' || in_array( $slug, cindemir_pi_other_lawyer_slugs(), true ) ) {
		return false;
	}
	return cindemir_pi_is_pi_article_slug( $slug ) || $slug === 'gokhan-cindemir';
}

function cindemir_pi_hub_already_linked( string $html ): bool {
	if ( str_contains( $html, 'cindemir-pi-hub' ) ) {
		return true;
	}
	return (bool) preg_match( '~cindemirlaw\.com/services/#personal-injury~', $html );
}

function cindemir_pi_wrap_first( string $html, array $needles, string $url ): string {
	if ( $html === '' || cindemir_pi_hub_already_linked( $html ) ) {
		return $html;
	}
	$open  = '<a class="cindemir-pi-hub" href="' . esc_url( $url ) . '">';
	$close = '</a>';
	foreach ( $needles as $needle ) {
		if ( $needle === '' || ! str_contains( $html, $needle ) ) {
			continue;
		}
		$parts = explode( $needle, $html, 2 );
		if ( count( $parts ) !== 2 ) {
			continue;
		}
		$before = $parts[0];
		if ( preg_match( '/<a\b[^>]*>(?:(?!<\/a>).)*$/is', $before ) ) {
			continue;
		}
		return $before . $open . $needle . $close . $parts[1];
	}
	return $html;
}

function cindemir_pi_related_section_html(): string {
	$items = '';
	foreach ( cindemir_pi_articles() as $row ) {
		$items .= '<li><a href="' . esc_url( $row['url'] ) . '">' . esc_html( $row['title'] ) . '</a></li>';
	}
	return '<section class="cindemir-services__item cindemir-pi-caselaw" id="related-case-law">'
		. '<div class="cindemir-services__wrap">'
		. '<h2 class="cindemir-services__h2">Related Case Law and Legal Analysis</h2>'
		. '<ul class="cindemir-pi-caselaw__list">' . $items . '</ul>'
		. '</div></section>';
}

function cindemir_pi_inject_related( string $html ): string {
	if ( str_contains( $html, 'Related Case Law and Legal Analysis' ) ) {
		return $html;
	}
	$section = cindemir_pi_related_section_html();
	$updated = preg_replace(
		'/(<section\b[^>]*\bid="svc-tort"[^>]*>.*?<\/section>)/is',
		'$1' . $section,
		$html,
		1,
		$count
	);
	if ( is_string( $updated ) && $count > 0 ) {
		return $updated;
	}
	$updated = preg_replace(
		'/(<h2\b[^>]*\bid="personal-injury"[^>]*>.*?<\/h2>)/is',
		'$1' . $section,
		$html,
		1,
		$count
	);
	return ( is_string( $updated ) && $count > 0 ) ? $updated : $html;
}

function cindemir_pi_replace_in_entry( string $html, callable $callback ): string {
	$updated = preg_replace_callback(
		'/(<div class="entry-content"[^>]*>)(.*?)(<\/div>\s*(?:<div class="(?:post_|single-)|<footer|<!--|$))/is',
		static function ( array $m ) use ( $callback ) {
			return $m[1] . $callback( $m[2] ) . $m[3];
		},
		$html,
		1,
		$count
	);
	if ( is_string( $updated ) && $count > 0 ) {
		return $updated;
	}
	return $callback( $html );
}

function cindemir_pi_apply_article_link( string $html, string $slug ): string {
	$map = cindemir_pi_articles() + cindemir_pi_translations();
	if ( ! isset( $map[ $slug ] ) ) {
		return $html;
	}
	$needles = $map[ $slug ]['needles'];
	return cindemir_pi_replace_in_entry(
		$html,
		static function ( string $chunk ) use ( $needles ) {
			if ( str_contains( $chunk, 'cindemir-tr-fn' ) ) {
				$parts = explode( 'cindemir-tr-fn', $chunk, 2 );
				$parts[0] = cindemir_pi_wrap_first( $parts[0], $needles, CINDEMIR_PI_HUB );
				return $parts[0] . 'cindemir-tr-fn' . $parts[1];
			}
			return cindemir_pi_wrap_first( $chunk, $needles, CINDEMIR_PI_HUB );
		}
	);
}

function cindemir_pi_apply_byline_html( string $html ): string {
	$bio  = esc_url( CINDEMIR_PI_BIO );
	$name = esc_html( CINDEMIR_PI_NAME );
	$html = preg_replace_callback(
		'#<a\b([^>]*)>(admin)</a>#i',
		static function ( array $m ) use ( $bio, $name ) {
			$attrs = $m[1];
			if ( ! preg_match( '/\brel=["\']author["\']/i', $attrs ) ) {
				return $m[0];
			}
			if ( preg_match( '/\bhref=/i', $attrs ) ) {
				$attrs = preg_replace( '/\bhref=["\'][^"\']*["\']/i', 'href="' . $bio . '"', $attrs, 1 );
			} else {
				$attrs .= ' href="' . $bio . '"';
			}
			return '<a' . $attrs . '>' . $name . '</a>';
		},
		$html
	);
	$html = preg_replace(
		'#(<meta\b[^>]*\bname=["\']author["\'][^>]*\bcontent=["\'])admin(["\'])#i',
		'$1' . $name . '$2',
		is_string( $html ) ? $html : ''
	);
	$html = preg_replace(
		'#(<meta\b[^>]*\bname=["\']twitter:data1["\'][^>]*\bcontent=["\'])admin(["\'])#i',
		'$1' . $name . '$2',
		is_string( $html ) ? $html : ''
	);
	return is_string( $html ) ? $html : '';
}

function cindemir_pi_patch_schema_graph( $graph ) {
	if ( ! is_array( $graph ) || ! cindemir_pi_is_gokhan_byline_post() ) {
		return $graph;
	}
	foreach ( $graph as &$node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( in_array( 'Person', $types, true ) ) {
			$node['name'] = CINDEMIR_PI_NAME;
			$node['url']  = CINDEMIR_PI_BIO;
			$same           = isset( $node['sameAs'] ) && is_array( $node['sameAs'] ) ? $node['sameAs'] : array();
			$filtered       = array();
			foreach ( $same as $item ) {
				if ( ! is_string( $item ) ) {
					continue;
				}
				if ( rtrim( $item, '/' ) === 'https://cindemirlaw.com/team' ) {
					continue;
				}
				$filtered[] = $item;
			}
			array_unshift( $filtered, CINDEMIR_PI_BIO );
			$node['sameAs'] = array_values( array_unique( $filtered ) );
		}
		if ( isset( $node['author'] ) && is_array( $node['author'] ) ) {
			$node['author']['name'] = CINDEMIR_PI_NAME;
			if ( ! isset( $node['author']['url'] ) ) {
				$node['author']['url'] = CINDEMIR_PI_BIO;
			} else {
				$node['author']['url'] = CINDEMIR_PI_BIO;
			}
		}
	}
	unset( $node );
	return $graph;
}

add_filter( 'the_content', 'cindemir_pi_filter_content', 20 );
function cindemir_pi_filter_content( $content ) {
	if ( ! is_string( $content ) || is_admin() ) {
		return $content;
	}
	if ( ! is_singular( 'post' ) ) {
		return $content;
	}
	$slug = cindemir_pi_request_slug();
	$post = get_post();
	if ( $post instanceof WP_Post && $post->post_name ) {
		$slug = (string) $post->post_name;
	}
	return cindemir_pi_apply_article_link( $content, $slug );
}

add_filter( 'the_author', 'cindemir_pi_filter_author_name', 20 );
function cindemir_pi_filter_author_name( $name ) {
	if ( cindemir_pi_is_gokhan_byline_post() ) {
		return CINDEMIR_PI_NAME;
	}
	return $name;
}

add_filter( 'the_author_meta', 'cindemir_pi_filter_author_meta', 20, 3 );
function cindemir_pi_filter_author_meta( $value, $field, $user_id ) {
	unset( $user_id );
	if ( ! cindemir_pi_is_gokhan_byline_post() ) {
		return $value;
	}
	if ( $field === 'display_name' || $field === 'nickname' ) {
		return CINDEMIR_PI_NAME;
	}
	if ( $field === 'url' ) {
		return CINDEMIR_PI_BIO;
	}
	return $value;
}

add_filter( 'author_link', 'cindemir_pi_filter_author_link', 20, 3 );
function cindemir_pi_filter_author_link( $link, $author_id, $author_nicename ) {
	unset( $author_id, $author_nicename );
	if ( cindemir_pi_is_gokhan_byline_post() ) {
		return CINDEMIR_PI_BIO;
	}
	return $link;
}

add_filter( 'wpseo_meta_author', 'cindemir_pi_filter_yoast_author' );
function cindemir_pi_filter_yoast_author( $author ) {
	if ( cindemir_pi_is_gokhan_byline_post() ) {
		return CINDEMIR_PI_NAME;
	}
	return $author;
}

add_filter( 'wpseo_schema_graph', 'cindemir_pi_patch_schema_graph', 20 );

add_action( 'template_redirect', 'cindemir_pi_buffer_start', 1 );
function cindemir_pi_buffer_start(): void {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	if ( is_feed() || is_robots() ) {
		return;
	}
	ob_start( 'cindemir_pi_buffer_html' );
}

function cindemir_pi_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	$slug = cindemir_pi_request_slug();
	if ( cindemir_pi_is_english_services() ) {
		$html = cindemir_pi_inject_related( $html );
	}
	if ( cindemir_pi_is_pi_article_slug( $slug ) ) {
		$html = cindemir_pi_apply_article_link( $html, $slug );
	}
	if ( cindemir_pi_is_gokhan_byline_post() ) {
		$html = cindemir_pi_apply_byline_html( $html );
	}
	return $html;
}
