<?php
/**
 * SEO essentials: meta description, Open Graph / Twitter tags, robots
 * rules, canonical URLs for the catalog, structured data (JSON-LD) and
 * sitemap tidy-up.
 *
 * Plugin-friendly: when an SEO plugin (Yoast SEO, Rank Math, All in One SEO,
 * SEOPress, The SEO Framework) is active, the theme stops printing its own
 * descriptions, social tags, titles and schema so nothing is duplicated.
 * Robots, canonical and sitemap rules use core APIs that those plugins
 * also respect.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a dedicated SEO plugin handles meta tags and schema.
 *
 * @return bool
 */
function matech_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' );

	/**
	 * Filters whether the theme leaves meta tags and schema to a plugin.
	 *
	 * @param bool $active Whether an SEO plugin was detected.
	 */
	return (bool) apply_filters( 'matech_seo_plugin_active', $active );
}

/**
 * Shortens text to a meta-description length at a word boundary.
 *
 * @param string $text  Raw text (may contain HTML/shortcodes/blocks).
 * @param int    $limit Maximum characters.
 * @return string
 */
function matech_seo_trim( $text, $limit = 160 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( (string) $text ) ) ) ) );

	if ( mb_strlen( $text ) <= $limit ) {
		return $text;
	}

	$cut = mb_substr( $text, 0, $limit - 1 );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );

	return rtrim( $cut, ' ,;:—–-' ) . '…';
}

/**
 * Meta description for the current request.
 *
 * Order: the excerpt (editable on every page, product and project), then
 * the page hero intro, then the content, then the company introduction.
 *
 * @return string Empty when the page should not have one (search, 404).
 */
function matech_seo_description() {
	if ( is_search() || is_404() ) {
		return '';
	}

	$text = '';

	if ( is_front_page() ) {
		$front = (int) get_option( 'page_on_front' );
		$text  = $front && has_excerpt( $front ) ? get_the_excerpt( $front ) : (string) matech_theme_option( 'company.intro' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();

		if ( has_excerpt( $post ) ) {
			$text = get_the_excerpt( $post );
		} elseif ( 'page' === $post->post_type && function_exists( 'matech_page_intro' ) ) {
			$text = (string) matech_page_intro( $post->ID );

			// Solution domain pages lead with their "Core focus" text.
			if ( '' === trim( $text ) ) {
				$text = (string) matech_page_field( 'core_focus', $post->ID );
			}
		}

		if ( '' === trim( $text ) ) {
			$text = (string) $post->post_content;
		}
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$text = term_description();
	}

	if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
		$text = (string) matech_theme_option( 'company.intro' );
	}

	/**
	 * Filters the meta description.
	 *
	 * @param string $description Plain-text description.
	 */
	return (string) apply_filters( 'matech_seo_description', matech_seo_trim( $text ) );
}

/**
 * Share image (Open Graph): the featured image, then the custom logo,
 * then the site icon.
 *
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function matech_seo_image() {
	$id = 0;

	if ( is_singular() ) {
		$id = (int) get_post_thumbnail_id( get_queried_object_id() );
	}
	if ( ! $id ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	if ( ! $id ) {
		$id = (int) get_option( 'site_icon' );
	}

	$src = $id ? wp_get_attachment_image_src( $id, 'large' ) : false;

	if ( ! $src ) {
		return null;
	}

	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}

/**
 * Canonical URL of the current request (null when none applies).
 *
 * @return string|null
 */
function matech_seo_canonical() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_singular() ) {
		$canonical = wp_get_canonical_url( get_queried_object_id() );

		return $canonical ? $canonical : null;
	}

	return null;
}

/**
 * Prints the meta description and social tags.
 *
 * @return void
 */
function matech_seo_meta_tags() {
	if ( matech_seo_plugin_active() || is_feed() ) {
		return;
	}

	$description = matech_seo_description();
	$url         = matech_seo_canonical();
	$image       = matech_seo_image();
	$title       = wp_get_document_title();
	$type        = is_singular( array( 'mt_product', 'mt_project' ) ) || is_singular( 'post' ) ? 'article' : 'website';

	$tags = array();

	if ( $description ) {
		$tags[] = array( 'name', 'description', $description );
	}

	$tags[] = array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) );
	$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );
	$tags[] = array( 'property', 'og:type', $type );
	$tags[] = array( 'property', 'og:title', $title );

	if ( $description ) {
		$tags[] = array( 'property', 'og:description', $description );
	}
	if ( $url ) {
		$tags[] = array( 'property', 'og:url', $url );
	}
	if ( $image ) {
		$tags[] = array( 'property', 'og:image', $image['url'] );
		$tags[] = array( 'property', 'og:image:width', (string) $image['width'] );
		$tags[] = array( 'property', 'og:image:height', (string) $image['height'] );
		if ( $image['alt'] ) {
			$tags[] = array( 'property', 'og:image:alt', $image['alt'] );
		}
	}

	$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );

	foreach ( $tags as $tag ) {
		printf( '<meta %1$s="%2$s" content="%3$s" />' . "\n", esc_attr( $tag[0] ), esc_attr( $tag[1] ), esc_attr( $tag[2] ) );
	}

	// Core prints rel=canonical for singular views only; the front page is
	// rendered by front-page.php without a static page assigned.
	if ( is_front_page() && ! is_singular() && ! is_paged() ) {
		printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( home_url( '/' ) ) );
	}
}
add_action( 'wp_head', 'matech_seo_meta_tags', 1 );

/**
 * Front page title: "Site name – company tagline" when the WordPress
 * tagline (Settings → General) is empty.
 *
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function matech_seo_title_parts( $parts ) {
	if ( is_front_page() && empty( $parts['tagline'] ) && ! matech_seo_plugin_active() ) {
		$tagline = (string) matech_theme_option( 'company.tagline' );

		if ( '' !== $tagline ) {
			$parts['tagline'] = $tagline;
		}
	}

	return $parts;
}
add_filter( 'document_title_parts', 'matech_seo_title_parts' );

/**
 * Whether the request is a filtered or searched catalog view.
 *
 * @return bool
 */
function matech_seo_is_filtered_catalog() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check of public filter keys.
	return is_page() && ( ! empty( $_GET['category'] ) || ! empty( $_GET['brand'] ) || ! empty( $_GET['q'] ) );
}

/**
 * Robots rules: no indexing of search results, 404s, filtered catalog
 * views, or form status pages (links are still followed).
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function matech_seo_robots( $robots ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check.
	$form_state = isset( $_GET['inquiry'] ) || isset( $_GET['inquiry_token'] );

	if ( is_search() || is_404() || matech_seo_is_filtered_catalog() || $form_state ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'matech_seo_robots' );

/**
 * Catalog pagination (?pg=2) is canonical to itself, not to page 1.
 *
 * @param string  $canonical Canonical URL.
 * @param WP_Post $post      Queried post.
 * @return string
 */
function matech_seo_catalog_canonical( $canonical, $post ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only paging parameter.
	$page_num = isset( $_GET['pg'] ) ? absint( $_GET['pg'] ) : 0;

	if ( $page_num > 1 && is_page( $post->ID ) && ! matech_seo_is_filtered_catalog() ) {
		return add_query_arg( 'pg', $page_num, $canonical );
	}

	return $canonical;
}
add_filter( 'get_canonical_url', 'matech_seo_catalog_canonical', 10, 2 );

/**
 * Structured data graph for the current page.
 *
 * Organization + WebSite on every page, BreadcrumbList on inner pages.
 * Products are not marked up as schema.org/Product: Google requires a
 * price, review or rating for Product results and the catalog is
 * quote-based, so the markup would be reported as invalid.
 *
 * @return array<int, array<string, mixed>>
 */
function matech_seo_schema_graph() {
	$home    = home_url( '/' );
	$org_id  = $home . '#organization';
	$phone   = (string) matech_theme_option( 'contact.phone' );
	$email   = (string) matech_theme_option( 'contact.email' );
	$address = (string) matech_theme_option( 'contact.address' );

	$organization = array(
		'@type'       => 'Organization',
		'@id'         => $org_id,
		'name'        => (string) matech_theme_option( 'company.name' ),
		'url'         => $home,
		'description' => (string) matech_theme_option( 'company.intro' ),
	);

	$founded = (string) matech_theme_option( 'company.founded' );
	if ( '' !== $founded ) {
		$organization['foundingDate'] = $founded;
	}

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;
	if ( $logo ) {
		$organization['logo'] = array(
			'@type'  => 'ImageObject',
			'url'    => $logo[0],
			'width'  => (int) $logo[1],
			'height' => (int) $logo[2],
		);
	}

	if ( $address ) {
		$organization['address'] = array(
			'@type'          => 'PostalAddress',
			'streetAddress'  => $address,
			'addressCountry' => 'EG',
		);
	}

	if ( $phone || ( $email && is_email( $email ) ) ) {
		$contact = array(
			'@type'       => 'ContactPoint',
			'contactType' => 'sales',
		);
		if ( $phone ) {
			$contact['telephone']      = $phone;
			$organization['telephone'] = $phone;
		}
		if ( $email && is_email( $email ) ) {
			$contact['email']      = $email;
			$organization['email'] = $email;
		}
		$organization['contactPoint'] = array( $contact );
	}

	$same_as = array_values( array_filter( wp_list_pluck( matech_get_social_links(), 'url' ) ) );
	if ( $same_as ) {
		$organization['sameAs'] = $same_as;
	}

	$graph = array(
		$organization,
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => get_bloginfo( 'name' ),
			'publisher'  => array( '@id' => $org_id ),
			'inLanguage' => get_bloginfo( 'language' ),
		),
	);

	$trail = is_front_page() || is_404() || is_search() ? array() : matech_get_breadcrumbs();
	if ( count( $trail ) > 1 ) {
		$items    = array();
		$position = 0;
		$current  = matech_seo_canonical();

		foreach ( $trail as $crumb ) {
			$url = $crumb['url'] ? $crumb['url'] : $current;
			$row = array(
				'@type'    => 'ListItem',
				'position' => ++$position,
				'name'     => wp_strip_all_tags( $crumb['label'] ),
			);
			if ( $url ) {
				$row['item'] = $url;
			}
			$items[] = $row;
		}

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => ( $current ? $current : $home ) . '#breadcrumb',
			'itemListElement' => $items,
		);
	}

	/**
	 * Filters the JSON-LD graph (e.g. to add LocalBusiness opening hours).
	 *
	 * @param array $graph Schema.org nodes.
	 */
	return (array) apply_filters( 'matech_seo_schema_graph', $graph );
}

/**
 * Prints the JSON-LD block.
 *
 * @return void
 */
function matech_seo_print_schema() {
	if ( matech_seo_plugin_active() || is_feed() ) {
		return;
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => matech_seo_schema_graph(),
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
	);

	if ( $json ) {
		wp_print_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
	}
}
add_action( 'wp_head', 'matech_seo_print_schema', 20 );

/**
 * Sitemap: drop the users list (author archives are not used and would
 * expose login names).
 *
 * @param WP_Sitemaps_Provider|false $provider Provider instance.
 * @param string                     $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function matech_seo_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'matech_seo_sitemap_providers', 10, 2 );

/**
 * Author archives are not part of the site: send them to the home page
 * (also stops ?author=N user enumeration).
 *
 * @return void
 */
function matech_seo_redirect_author_archives() {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
// Before redirect_canonical() (priority 10), which would first send
// ?author=N to /author/{login}/ and reveal the login name.
add_action( 'template_redirect', 'matech_seo_redirect_author_archives', 5 );

/**
 * The site has no comments: drop the comments feed link from <head>.
 */
add_filter( 'feed_links_show_comments_feed', '__return_false' );
