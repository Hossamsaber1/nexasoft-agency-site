<?php
/**
 * Title: About / why us
 * Slug: nexasoft/about
 * Categories: nexasoft-sections
 * Description: Office photo with company story and differentiators, plus a 4-step process.
 *
 * @package NexaSoft
 */
?>
<!-- wp:group {"className":"ns-section ns-section--tinted","layout":{"type":"constrained"}} -->
<section class="wp-block-group ns-section ns-section--tinted" id="about">
	<div class="ns-wrap">
		<div class="ns-hero__grid">
			<div class="ns-hero__media">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/ns-office.jpg" alt="The NexaSoft team at work" loading="lazy" />
			</div>
			<div>
				<span class="ns-eyebrow">Why NexaSoft</span>
				<h2 class="ns-section-title">Senior engineers, <em>zero</em> agency drama</h2>
				<p class="ns-section-lead">You talk directly to the people building your product. Weekly demos, a shared board you can open any time, and a fixed quote before we write a line of code.</p>
				<div class="ns-services__grid" style="grid-template-columns:1fr 1fr; margin-top:1.4rem;">
					<div class="ns-service"><h3>Fixed quotes</h3><p>Scope and price agreed up front. No surprise invoices, ever.</p></div>
					<div class="ns-service"><h3>You own everything</h3><p>Code, designs, servers and accounts are registered in your name.</p></div>
					<div class="ns-service"><h3>DevOps built in</h3><p>Every project ships with CI/CD, backups and monitoring from day one.</p></div>
					<div class="ns-service"><h3>After-launch care</h3><p>30 days of free fixes, then an optional monthly care plan.</p></div>
				</div>
			</div>
		</div>

		<div class="ns-process__grid" style="margin-top:3rem;">
			<div class="ns-step"><span class="ns-step__num">01</span><h3>Discover</h3><p>A focused call to understand your goals, users and budget. You get a written proposal in 48 hours.</p></div>
			<div class="ns-step"><span class="ns-step__num">02</span><h3>Design</h3><p>Wireframes and a clickable prototype you approve before development starts.</p></div>
			<div class="ns-step"><span class="ns-step__num">03</span><h3>Build</h3><p>Weekly demos in your staging link. You watch the product grow every Friday.</p></div>
			<div class="ns-step"><span class="ns-step__num">04</span><h3>Launch &amp; scale</h3><p>Production deploy, training for your team, and monitoring that pages us before you notice.</p></div>
		</div>
	</div>
</section>
<!-- /wp:group -->
