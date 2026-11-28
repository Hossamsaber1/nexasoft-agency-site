<?php
/**
 * Title: Selected work
 * Slug: nexasoft/dishes
 * Categories: nexasoft-sections
 * Description: Three portfolio case cards.
 *
 * @package NexaSoft
 */
?>
<!-- wp:group {"className":"ns-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group ns-section" id="work">
	<div class="ns-wrap">
		<div class="ns-section__head ns-section__head--center">
			<span class="ns-eyebrow">Selected work</span>
			<h2 class="ns-section-title">Products that <em>made money</em> for their owners</h2>
			<p class="ns-section-lead">A sample of recent launches. Full case studies available on a call.</p>
		</div>
		<div class="ns-work__grid">
			<article class="ns-case">
				<div class="ns-case__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/ns-work1.jpg" alt="Qamra Retail e-commerce platform" loading="lazy" />
					<span class="ns-case__tag">E-commerce</span>
				</div>
				<div class="ns-case__body">
					<h3>Qamra Retail</h3>
					<p>Full e-commerce replatform: 3x faster pages and a 41% lift in checkout completion in the first quarter.</p>
					<div class="ns-case__stack"><span>Next.js</span><span>Stripe</span><span>AWS</span></div>
				</div>
			</article>
			<article class="ns-case">
				<div class="ns-case__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/ns-work2.jpg" alt="Fatura+ mobile banking app" loading="lazy" />
					<span class="ns-case__tag">Mobile app</span>
				</div>
				<div class="ns-case__body">
					<h3>Fatura+</h3>
					<p>Invoicing and payments app for small businesses — 25k downloads and a 4.8 store rating in six months.</p>
					<div class="ns-case__stack"><span>Flutter</span><span>Firebase</span><span>REST API</span></div>
				</div>
			</article>
			<article class="ns-case">
				<div class="ns-case__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/ns-work3.jpg" alt="Logix Gulf cloud operations platform" loading="lazy" />
					<span class="ns-case__tag">Cloud migration</span>
				</div>
				<div class="ns-case__body">
					<h3>Logix Gulf</h3>
					<p>Legacy ERP moved to Docker on AWS with zero-downtime deploys. Hosting costs down 38%, incidents down 80%.</p>
					<div class="ns-case__stack"><span>Docker</span><span>Terraform</span><span>Grafana</span></div>
				</div>
			</article>
		</div>
	</div>
</section>
<!-- /wp:group -->
