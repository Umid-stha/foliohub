<?php
/**
 * Title: Hero — Profile Card & Intro
 * Slug: foliohub/hero
 * Categories: foliohub-sections
 * Description: Two-panel hero with a profile card (avatar, name, nav shortcuts, socials) beside a bold introduction panel with call-to-action buttons.
 * Keywords: hero, intro, profile
 * Viewport width: 1400
 */
?>
<!-- wp:group {"anchor":"home","align":"full","style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div id="home" class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:2rem;padding-bottom:2rem">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"1.5rem"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column {"width":"30%","className":"fh-card","style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"2rem","right":"2rem"}}}} -->
		<div class="wp-block-column fh-card" style="padding-top:2.5rem;padding-right:2rem;padding-bottom:2.5rem;padding-left:2rem;flex-basis:30%">

			<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
			<div class="wp-block-group">

				<!-- wp:group {"className":"fh-avatar-ring"} -->
				<div class="wp-block-group fh-avatar-ring">
					<!-- wp:image {"sizeSlug":"thumbnail"} -->
					<figure class="wp-block-image size-thumbnail"><img src="https://placehold.co/144x144/4a55e1/ffffff.png?text=%F0%9F%99%82" alt="Portrait photo"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:group -->

				<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"1rem","bottom":"0.1rem"}}},"fontSize":"large"} -->
				<h3 class="wp-block-heading" style="margin-top:1rem;margin-bottom:0.1rem;font-size:var(--wp--preset--font-size--large)">Alex Rivera</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"body-text","style":{"typography":{"fontSize":"0.85rem"}}} -->
				<p class="has-body-text-color has-text-color" style="font-size:0.85rem">Product Designer &amp; Front-End Developer</p>
				<!-- /wp:paragraph -->

			</div>
			<!-- /wp:group -->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"1.5rem","bottom":"1.5rem"}}},"backgroundColor":"border"} -->
			<hr class="wp-block-separator has-text-color has-border-color has-alpha-channel-opacity has-border-background-color has-background" style="margin-top:1.5rem;margin-bottom:1.5rem"/>
			<!-- /wp:separator -->

			<!-- wp:list {"style":{"typography":{"fontSize":"0.9rem"},"spacing":{"blockGap":"0.6rem"}}} -->
			<ul class="wp-block-list" style="font-size:0.9rem">
				<!-- wp:list-item --><li><a href="#home">Home</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="#about">About</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="#services">Services</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="#experience">Resume</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="#portfolio">Works</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="#contact">Contact</a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"1.5rem","bottom":"1.5rem"}}},"backgroundColor":"border"} -->
			<hr class="wp-block-separator has-text-color has-border-color has-alpha-channel-opacity has-border-background-color has-background" style="margin-top:1.5rem;margin-bottom:1.5rem"/>
			<!-- /wp:separator -->

			<!-- wp:social-links {"iconColor":"ink","iconColorValue":"#181a2e","className":"is-style-default fh-social","style":{"spacing":{"blockGap":{"left":"0.5rem"}}}} -->
			<ul class="wp-block-social-links has-icon-color is-style-default fh-social">
				<!-- wp:social-link {"url":"#","service":"facebook"} /-->
				<!-- wp:social-link {"url":"#","service":"twitter"} /-->
				<!-- wp:social-link {"url":"#","service":"instagram"} /-->
				<!-- wp:social-link {"url":"#","service":"linkedin"} /-->
			</ul>
			<!-- /wp:social-links -->

		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"70%","verticalAlignment":"center","backgroundColor":"primary","textColor":"white","className":"fh-hero-panel","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"3rem","right":"3rem"}}}} -->
		<div class="wp-block-column is-vertically-aligned-center fh-hero-panel has-white-color has-primary-background-color has-text-color has-background" style="padding-top:3rem;padding-right:3rem;padding-bottom:3rem;padding-left:3rem;flex-basis:70%">

			<!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontWeight":"600","fontSize":"0.9rem","letterSpacing":"0.04em"},"color":{"text":"#ffffffcc"}}} -->
			<p class="has-white-color has-text-color" style="font-size:0.9rem;font-weight:600;letter-spacing:0.04em">WELCOME TO MY PORTFOLIO</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"textColor":"white","fontSize":"huge"} -->
			<h1 class="wp-block-heading has-white-color has-text-color has-huge-font-size">I'm Alex Rivera.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"white","style":{"spacing":{"margin":{"top":"1rem","bottom":"2rem"}},"typography":{"fontSize":"1.05rem","lineHeight":"1.7"},"color":{"text":"#ffffffe0"}}} -->
			<p class="has-white-color has-text-color" style="margin-top:1rem;margin-bottom:2rem;font-size:1.05rem;line-height:1.7">I design and build clean, purposeful digital products — from early concept sketches to fully shipped, production-ready interfaces.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"white","textColor":"primary"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background wp-element-button" href="#portfolio">View Portfolio</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"fh-btn-outline-white"} -->
				<div class="wp-block-button fh-btn-outline-white"><a class="wp-block-button__link wp-element-button" href="#contact">Hire Me</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
