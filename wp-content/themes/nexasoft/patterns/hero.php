<?php
/**
 * Title: Hero
 * Slug: nexasoft/hero
 * Categories: nexasoft-sections
 * Description: Two-column hero with product visual and key metrics, plus a trusted-by strip.
 *
 * @package NexaSoft
 */
?>
<!-- wp:group {"className":"ns-hero","layout":{"type":"constrained","contentSize":"100%"}} -->
<section class="wp-block-group ns-hero" id="top">
	<div class="ns-wrap">
		<div class="ns-hero__grid">
			<div>
				<span class="ns-hero__badge ns-anim">Software · Cloud · AI — <b>delivery in weeks, not months</b></span>
				<h1 class="ns-anim ns-anim--d1">We build software that <em class="ns-grad-text">ships fast</em> and scales far.</h1>
				<p class="ns-hero__lead ns-anim ns-anim--d2">From the first landing page to a full platform with CI/CD and cloud infrastructure — one senior team designs, builds, deploys and maintains your product end to end.</p>
				<div class="ns-hero__actions ns-anim ns-anim--d3">
					<a class="ns-btn" href="#contact">Start a project</a>
					<a class="ns-btn ns-btn--ghost" href="#work">See our work</a>
				</div>
				<div class="ns-hero__meta ns-anim ns-anim--d3">
					<div><strong>40+</strong>projects delivered</div>
					<div><strong>12</strong>countries served</div>
					<div><strong>99.9%</strong>production uptime</div>
				</div>
			</div>
			<div class="ns-hero__media ns-anim ns-anim--d2">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/ns-hero.jpg" alt="Analytics platform built by NexaSoft" loading="eager" />
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->

<!-- wp:group {"className":"ns-trusted","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group ns-trusted">
	<div class="ns-wrap">
		<span>Trusted by teams at</span>
		<span>MediServe</span>
		<span>Qamra Retail</span>
		<span>Logix Gulf</span>
		<span>EduSpark</span>
		<span>Fatura+</span>
	</div>
</div>
<!-- /wp:group -->
