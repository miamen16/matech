<?php
/**
 * Document head and site header.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="c-skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'matech' ); ?></a>

<div id="page-top"></div>
<?php
get_template_part( 'template-parts/global/topbar' );
get_template_part( 'template-parts/global/site-header' );
?>

<main id="main-content" class="site-main" tabindex="-1">
