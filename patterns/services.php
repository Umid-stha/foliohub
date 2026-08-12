<?php
/**
 * Title: Services
 * Slug: foliohub/services
 * Categories: foliohub-sections
 * Description: A 3x2 grid of service cards, each with an icon, title and short description.
 * Keywords: services, offerings
 * Viewport width: 1400
 */

$foliohub_services = array(
	array( '🧩', 'Product Design', 'Wireframes, prototypes and polished UI kits designed around real user goals.' ),
	array( '💻', 'Development', 'Fast, accessible, standards-based front-end and WordPress builds.' ),
	array( '🚀', 'SEO', 'On-page structure and performance tuning that helps the right people find you.' ),
	array( '✍️', 'Copywriting', 'Clear, conversion-minded copy that matches your brand voice.' ),
	array( '📣', 'Marketing', 'Launch plans and content strategy across search and social.' ),
	array( '🛠️', 'Support', 'Ongoing maintenance, updates and priority troubleshooting.' ),
);
?>
<!-- wp:group {"anchor":"services","align":"wide","style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div id="services" class="wp-block-group alignwide" style="margin-top:2rem">

	<!-- wp:paragraph {"className":"fh-eyebrow","align":"center"} -->
	<p class="has-text-align-center fh-eyebrow">Services</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"spacing":{"margin":{"top":"0.5rem","bottom":"2.5rem"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-top:0.5rem;margin-bottom:2.5rem">What I can help you with</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.5rem","top":"1.5rem"}}}} -->
	<div class="wp-block-columns">
		<?php foreach ( array_slice( $foliohub_services, 0, 3 ) as $service ) : ?>
		<!-- wp:column {"className":"fh-card","style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"1.75rem","right":"1.75rem"}}}} -->
		<div class="wp-block-column fh-card" style="padding-top:2rem;padding-right:1.75rem;padding-bottom:2rem;padding-left:1.75rem">
			<!-- wp:html --><div class="fh-service-icon" aria-hidden="true"><?php echo esc_html( $service[0] ); ?></div><!-- /wp:html -->
			<!-- wp:heading {"level":3,"fontSize":"medium"} --><h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $service[1] ); ?></h3><!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"body-text","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-body-text-color has-text-color" style="font-size:0.9rem"><?php echo esc_html( $service[2] ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.5rem","top":"1.5rem"},"margin":{"top":"1.5rem"}}}} -->
	<div class="wp-block-columns" style="margin-top:1.5rem">
		<?php foreach ( array_slice( $foliohub_services, 3, 3 ) as $service ) : ?>
		<!-- wp:column {"className":"fh-card","style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"1.75rem","right":"1.75rem"}}}} -->
		<div class="wp-block-column fh-card" style="padding-top:2rem;padding-right:1.75rem;padding-bottom:2rem;padding-left:1.75rem">
			<!-- wp:html --><div class="fh-service-icon" aria-hidden="true"><?php echo esc_html( $service[0] ); ?></div><!-- /wp:html -->
			<!-- wp:heading {"level":3,"fontSize":"medium"} --><h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $service[1] ); ?></h3><!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"body-text","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-body-text-color has-text-color" style="font-size:0.9rem"><?php echo esc_html( $service[2] ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
