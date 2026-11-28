<?php
/**
 * Title: Contact band
 * Slug: nexasoft/info
 * Categories: nexasoft-sections
 * Description: Contact CTA with project inquiry form (Contact Form 7 when seeded, static fallback otherwise).
 *
 * @package NexaSoft
 */

$ns_form_id = (int) get_option( 'nexasoft_reservation_form' );
?>
<!-- wp:group {"className":"ns-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group ns-section" id="contact">
	<div class="ns-wrap">
		<div class="ns-contact">
			<div>
				<span class="ns-eyebrow">Contact</span>
				<h2>Tell us what you're <em class="ns-grad-text">building</em></h2>
				<p>Send the form and get a written proposal with a fixed quote within 48 hours. Prefer email? We answer every message the same business day.</p>
				<div class="ns-contact__mail"><a href="mailto:hello@nexasoft.dev">hello@nexasoft.dev</a></div>
			</div>
			<?php
			if ( $ns_form_id ) {
				echo do_shortcode( sprintf( '[contact-form-7 id="%d" title="Project inquiry"]', $ns_form_id ) );
			} else {
				?>
			<form class="ns-form" action="#" method="post">
				<div class="ns-form__row">
					<input type="text" name="name" placeholder="Full name" required />
					<input type="email" name="email" placeholder="Work email" required />
				</div>
				<div class="ns-form__row">
					<input type="text" name="company" placeholder="Company (optional)" />
					<select name="budget" required>
						<option value="" disabled selected>Budget range</option>
						<option>$500 - $1,000</option>
						<option>$1,000 - $5,000</option>
						<option>$5,000+</option>
						<option>Not sure yet</option>
					</select>
				</div>
				<textarea name="details" rows="4" placeholder="What are you building? A sentence or two is enough."></textarea>
				<button type="submit" class="ns-btn">Send inquiry</button>
			</form>
				<?php
			}
			?>
		</div>
	</div>
</section>
<!-- /wp:group -->
