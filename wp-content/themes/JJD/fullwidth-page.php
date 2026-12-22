<?php
/**
 * Template Name: JJD Full Width
 *
 * Template for displaying a page without sidebar even if a sidebar widget is published.
 * Case study pages (see jjd_case_studies() in functions.php) render as:
 * full-bleed cover, sticky meta rail with section links, main column, next-project card.
 *
 * @package understrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
$container = get_theme_mod( 'understrap_container_type' );
$jjd_cs    = function_exists( 'jjd_case_study_nav' ) ? jjd_case_study_nav( get_the_ID() ) : null;
$jjd_study = ( $jjd_cs && function_exists( 'jjd_case_study_parts' ) ) ? jjd_case_study_parts( get_the_ID() ) : null;
?>

<div class="full-width">

<?php if ( $jjd_cs && $jjd_study ) : ?>

	<header class="jj-cs-hero">
		<div class="jj-cs-hero__frame">
			<img class="jj-cs-hero__img" src="<?php echo esc_url( $jjd_cs['current']['img'] ); ?>" alt="" fetchpriority="high" decoding="async">
			<div class="jj-cs-hero__scrim"></div>
			<h1 class="jj-cs-hero__title"><?php echo esc_html( $jjd_cs['current']['title'] ); ?></h1>
		</div>
		<?php if ( $jjd_study['lede'] ) : ?>
			<p class="jj-cs-hero__lede"><?php echo esc_html( $jjd_study['lede'] ); ?></p>
		<?php endif; ?>
		<?php if ( $jjd_study['meta'] ) : ?>
		<dl class="jj-cs-meta">
			<?php foreach ( $jjd_study['meta'] as $item ) : ?>
				<div><dt><?php echo esc_html( $item['label'] ); ?></dt><dd><?php echo wp_kses_post( $item['value'] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<?php endif; ?>
	</header>

	<div class="jj-cs-study" id="content">
		<aside class="jj-cs-rail">
			<?php if ( count( $jjd_study['sections'] ) > 1 ) : ?>
			<nav class="jj-cs-toc" aria-label="<?php esc_attr_e( 'On this page', 'understrap-child' ); ?>">
				<ol>
					<?php foreach ( $jjd_study['sections'] as $id => $label ) : ?>
						<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ol>
			</nav>
			<?php endif; ?>
		</aside>

		<main class="jj-cs-main site-main" id="main">
			<div class="entry-content">
				<?php echo $jjd_study['body']; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered block content. ?>
			</div>
		</main>
	</div>

	<nav class="jj-cs-next" aria-label="<?php esc_attr_e( 'More case studies', 'understrap-child' ); ?>">
		<div class="jj-cs-next__inner">
			<a class="jj-cs-next__card" href="<?php echo esc_url( $jjd_cs['next']['url'] ); ?>">
				<img class="jj-cs-next__img" src="<?php echo esc_url( $jjd_cs['next']['img'] ); ?>" alt="" loading="lazy" decoding="async">
				<span class="jj-cs-next__scrim"></span>
				<span class="jj-cs-next__body">
					<span class="jj-cs-next__title" role="heading" aria-level="2"><?php echo esc_html( $jjd_cs['next']['title'] ); ?></span>
					<span class="jj-cs-next__blurb"><?php echo esc_html( $jjd_cs['next']['blurb'] ); ?></span>
					<span class="jj-cs-next__cta">Next case study <span class="jj-cs-next__arrow" aria-hidden="true">&rarr;</span></span>
				</span>
			</a>
			<a class="jj-cs-prev" href="<?php echo esc_url( $jjd_cs['prev']['url'] ); ?>"><span aria-hidden="true">&larr;</span> Previous: <?php echo esc_html( $jjd_cs['prev']['title'] ); ?></a>
		</div>
	</nav>

<?php else : ?>

	<div class="<?php echo esc_attr( $container ); ?> section" id="content">

		<div class="row">

			<div class="col-md-12 content-area" id="primary">

				<main class="site-main" id="main" role="main">

					<?php while ( have_posts() ) : the_post(); ?>

						<?php get_template_part( 'loop-templates/content', 'page' ); ?>

						<?php
						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :

							comments_template();

						endif;
						?>

					<?php endwhile; // end of the loop. ?>

				</main><!-- #main -->

			</div><!-- #primary -->

		</div><!-- .row end -->

	</div><!-- Container end -->

<?php endif; ?>

</div>

<?php get_footer(); ?>
