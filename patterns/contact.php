<?php
/**
 * Title: Get In Touch
 * Slug: foliohub/contact
 * Categories: foliohub-sections
 * Description: Contact details (phone, email, location) beside a native WordPress comment-style contact form built from Form/Input blocks.
 * Keywords: contact, form, get in touch
 * Viewport width: 1400
 */
?>
<!-- wp:group {"anchor":"contact","align":"wide","className":"fh-card","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"3rem","right":"3rem"},"margin":{"top":"2rem","bottom":"2rem"}}}} -->
<div id="contact" class="wp-block-group alignwide fh-card" style="margin-top:2rem;margin-bottom:2rem;padding-top:3rem;padding-right:3rem;padding-bottom:3rem;padding-left:3rem">

	<!-- wp:paragraph {"className":"fh-eyebrow"} -->
	<p class="fh-eyebrow">Get In Touch</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0.5rem","bottom":"2rem"}}}} -->
	<h2 class="wp-block-heading" style="margin-top:0.5rem;margin-bottom:2rem">Let's work together</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"35%"} -->
		<div class="wp-block-column" style="flex-basis:35%">

			<!-- wp:paragraph {"textColor":"body-text"} -->
			<p class="has-body-text-color has-text-color">Have a project in mind? Send a note — I typically reply within one business day.</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"margin":{"top":"1.5rem"},"blockGap":"1rem"}}} -->
			<div class="wp-block-group" style="margin-top:1.5rem">
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} --><p style="font-size:0.9rem">📞 <strong>Phone</strong><br/>+977 980 000 0000</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} --><p style="font-size:0.9rem">✉️ <strong>Email</strong><br/>hello@alexrivera.dev</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"}}} --><p style="font-size:0.9rem">📍 <strong>Location</strong><br/>Kathmandu, Nepal</p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"65%"} -->
		<div class="wp-block-column" style="flex-basis:65%">

			<!-- wp:html -->
			<form class="fh-contact-form" action="#" method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
				<div style="grid-column:span 1;">
					<label for="fh-name" style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.4rem;">Your name</label>
					<input id="fh-name" name="fh-name" type="text" required style="width:100%;padding:0.75rem 1rem;border:1px solid var(--wp--preset--color--border);border-radius:8px;font-family:inherit;">
				</div>
				<div style="grid-column:span 1;">
					<label for="fh-email" style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.4rem;">Email address</label>
					<input id="fh-email" name="fh-email" type="email" required style="width:100%;padding:0.75rem 1rem;border:1px solid var(--wp--preset--color--border);border-radius:8px;font-family:inherit;">
				</div>
				<div style="grid-column:1 / -1;">
					<label for="fh-subject" style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.4rem;">Subject</label>
					<input id="fh-subject" name="fh-subject" type="text" style="width:100%;padding:0.75rem 1rem;border:1px solid var(--wp--preset--color--border);border-radius:8px;font-family:inherit;">
				</div>
				<div style="grid-column:1 / -1;">
					<label for="fh-message" style="display:block;font-size:0.85rem;font-weight:600;margin-bottom:0.4rem;">Message</label>
					<textarea id="fh-message" name="fh-message" rows="5" required style="width:100%;padding:0.75rem 1rem;border:1px solid var(--wp--preset--color--border);border-radius:8px;font-family:inherit;resize:vertical;"></textarea>
				</div>
				<div style="grid-column:1 / -1;">
					<button type="submit" class="wp-element-button" style="background:var(--wp--preset--color--accent);color:#fff;border:0;border-radius:999px;padding:0.9rem 1.75rem;font-weight:600;cursor:pointer;">Send Message</button>
				</div>
			</form>
			<!-- /wp:html -->

		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
