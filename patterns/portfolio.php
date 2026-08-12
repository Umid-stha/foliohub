<?php
/**
 * Title: Portfolio Grid
 * Slug: foliohub/portfolio
 * Categories: foliohub-sections
 * Description: A responsive image grid for showcasing project work, with a "view all" button.
 * Keywords: portfolio, projects, gallery, works
 * Viewport width: 1400
 */

$foliohub_projects = array(
	array( 'https://placehold.co/600x600/eef0fa/4a55e1.png?text=Project+01', 'Brand identity for a coffee roastery' ),
	array( 'https://placehold.co/600x600/f5f6fc/fc6767.png?text=Project+02', 'Dashboard UI for a SaaS analytics tool' ),
	array( 'https://placehold.co/600x600/eef0fa/181a2e.png?text=Project+03', 'E-commerce storefront redesign' ),
	array( 'https://placehold.co/600x600/f5f6fc/4a55e1.png?text=Project+04', 'Mobile app onboarding flow' ),
	array( 'https://placehold.co/600x600/eef0fa/fc6767.png?text=Project+05', 'Marketing site for a design studio' ),
	array( 'https://placehold.co/600x600/f5f6fc/181a2e.png?text=Project+06', 'Editorial layout for a print magazine' ),
);
?>
<!-- wp:group {"anchor":"portfolio","align":"wide","style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div id="portfolio" class="wp-block-group alignwide" style="margin-top:2rem">

	<!-- wp:paragraph {"className":"fh-eyebrow","align":"center"} -->
	<p class="has-text-align-center fh-eyebrow">Portfolio</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"spacing":{"margin":{"top":"0.5rem","bottom":"2.5rem"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-top:0.5rem;margin-bottom:2.5rem">Selected work</h2>
	<!-- /wp:heading -->

	<!-- wp:gallery {"columns":3,"linkTo":"none","className":"fh-portfolio-grid","style":{"spacing":{"blockGap":{"top":"1.25rem","left":"1.25rem"}}}} -->
	<figure class="wp-block-gallery has-nested-images columns-3 fh-portfolio-grid">
		<?php foreach ( $foliohub_projects as $project ) : ?>
		<!-- wp:image {"sizeSlug":"large","className":"fh-portfolio-item"} -->
		<figure class="wp-block-image size-large fh-portfolio-item"><img src="<?php echo esc_url( $project[0] ); ?>" alt="<?php echo esc_attr( $project[1] ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $project[1] ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2.5rem"}}}} -->
	<div class="wp-block-buttons" style="margin-top:2.5rem">
		<!-- wp:button {"backgroundColor":"accent"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-background wp-element-button" href="#">View All Work</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
