<?php
/**
 * Front page template for The TM Crew.
 *
 * Keeps the page editor content active so existing Instagram embeds and shortcodes still render.
 */
get_header();
?>

<section class="tm-home-hero">
	<div class="container">
		<div class="tm-home-hero-grid">
			<div class="tm-home-intro">
				<p class="tm-home-kicker"><?php esc_html_e( 'Senior Dog Sanctuary', 'the-tm-crew' ); ?></p>
				<h1><?php esc_html_e( 'Helping Senior Dogs Feel Safe, Loved, and Home Again', 'the-tm-crew' ); ?></h1>
				<p><?php esc_html_e( 'The TM Crew is a rescue and sanctuary for senior dogs who deserve comfort, care, and another chance. We help dogs heal, settle in, and, when the match is right, find families who understand what makes them special.', 'the-tm-crew' ); ?></p>
				<div class="tm-home-actions">
					<a class="tm-home-button" href="<?php echo esc_url( home_url( '/adopt/available-dogs/' ) ); ?>"><?php esc_html_e( 'Meet the Dogs', 'the-tm-crew' ); ?></a>
					<a class="tm-home-link" href="<?php echo esc_url( home_url( '/how-to-help/' ) ); ?>"><?php esc_html_e( 'How to Help', 'the-tm-crew' ); ?></a>
				</div>
			</div>

			<div class="tm-home-featured-dog-wrap">
				<?php
				if ( shortcode_exists( 'crew_featured_dog' ) ) {
					echo do_shortcode( '[crew_featured_dog terms="adoptable,settling-in,healing-hopeful"]' );
				} elseif ( shortcode_exists( 'random_transition_dog' ) ) {
					echo do_shortcode( '[random_transition_dog terms="adoptable,settling-in,healing-hopeful"]' );
				}
				?>
			</div>
		</div>
	</div>
</section>

<section class="tm-home-action-cards" aria-labelledby="tm-home-action-cards-title">
	<div class="container">
		<h2 id="tm-home-action-cards-title" class="visually-hidden"><?php esc_html_e( 'Ways to Help', 'the-tm-crew' ); ?></h2>
		<div class="tm-home-action-grid">
			<article class="tm-home-action-card">
				<span class="tm-home-action-icon" aria-hidden="true"><i class="fa-solid fa-dog"></i></span>
				<h3><?php esc_html_e( 'Adopt a Senior Dog', 'the-tm-crew' ); ?></h3>
				<p><?php esc_html_e( 'Give a senior dog a safe, loving home and a softer next chapter.', 'the-tm-crew' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/adopt/available-dogs/' ) ); ?>"><?php esc_html_e( 'Meet Our Dogs', 'the-tm-crew' ); ?></a>
			</article>

			<article class="tm-home-action-card">
				<span class="tm-home-action-icon" aria-hidden="true"><i class="fa-solid fa-house-chimney"></i></span>
				<h3><?php esc_html_e( 'Become a Foster', 'the-tm-crew' ); ?></h3>
				<p><?php esc_html_e( 'Open your home so a senior dog can decompress, heal, and be loved.', 'the-tm-crew' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/foster/foster-application/' ) ); ?>"><?php esc_html_e( 'Start Fostering', 'the-tm-crew' ); ?></a>
			</article>

			<article class="tm-home-action-card">
				<span class="tm-home-action-icon" aria-hidden="true"><i class="fa-solid fa-heart"></i></span>
				<h3><?php esc_html_e( 'Support the Sanctuary', 'the-tm-crew' ); ?></h3>
				<p><?php esc_html_e( 'Help cover medical care, food, supplies, and everyday comfort.', 'the-tm-crew' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/how-to-help/' ) ); ?>"><?php esc_html_e( 'How to Help', 'the-tm-crew' ); ?></a>
			</article>
		</div>
	</div>
</section>

<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="tm-home-page-content">
			<div class="container">
				<?php the_content(); ?>
			</div>
		</section>
	<?php endwhile; ?>
<?php endif; ?>

<?php
get_footer();
