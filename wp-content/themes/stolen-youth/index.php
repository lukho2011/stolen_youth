<?php
/**
 * Fallback template for archives, pages and the shop archive.
 *
 * WooCommerce overrides this with its own templates when the plugin is
 * active, so the fallback keeps ordinary pages readable either way.
 *
 * @package StolenYouth
 */

get_header();
?>
<main id="primary" class="sy-main">
	<div class="sy-container sy-entry">

		<?php if ( have_posts() ) : ?>

			<header class="sy-entry__header">
				<h1 class="sy-entry__title">
					<?php
					if ( is_archive() ) {
						the_archive_title();
					} elseif ( is_search() ) {
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Results for %s', 'stolen-youth' ),
							esc_html( get_search_query() )
						);
					} else {
						echo esc_html( get_bloginfo( 'name' ) );
					}
					?>
				</h1>
			</header>

			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'sy-post' ); ?>>
					<?php if ( ! is_page() ) : ?>
						<h2 class="sy-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="sy-card__demo-note"><?php echo esc_html( get_the_date() ); ?></p>
					<?php endif; ?>

					<div class="sy-story__body">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;

			the_posts_pagination();
		else :
			?>

			<header class="sy-entry__header">
				<h1 class="sy-entry__title"><?php esc_html_e( 'Nothing here yet', 'stolen-youth' ); ?></h1>
			</header>

			<p class="sy-notice">
				<?php esc_html_e( 'This page has no content published. Add pages in WordPress, or activate WooCommerce to render the store archive.', 'stolen-youth' ); ?>
			</p>

			<a class="sy-btn" href="<?php echo esc_url( sy_shop_url() ); ?>">
				<?php esc_html_e( 'Visit the shop', 'stolen-youth' ); ?>
			</a>

		<?php endif; ?>

	</div>
</main>
<?php
get_footer();
