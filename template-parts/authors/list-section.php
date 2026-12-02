<?php
/**
 * Authors directory: the grid of every author who has a published Blog,
 * Article or News story.
 *
 * Split out of authors-layout.php so it can also be placed as its own
 * Elementor section. The grid heading is edited in
 * Appearance > Customize > Authors > Grid heading; each card comes from the
 * author's own user profile.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

$iflynepal_authors = iflynepal_authors_list();
?>
<section class="section authors-list" id="authors" aria-labelledby="authors-title">
	<div class="container">
		<div class="section-head" data-anim>
			<span class="eyebrow"><?php esc_html_e( 'Authors', 'iflynepal' ); ?></span>
			<h2 id="authors-title">
				<?php echo iflynepal_authors_list_heading(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- iflynepal_authors_list_heading() escapes via iflynepal_kses_ink_heading(). ?>
			</h2>
			<?php $iflynepal_list_lead = iflynepal_authors_list_lead(); ?>
			<?php if ( '' !== $iflynepal_list_lead || is_customize_preview() ) : ?>
				<p class="lead" id="authors-list-lead"><?php echo esc_html( $iflynepal_list_lead ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $iflynepal_authors ) ) : ?>
			<div class="authors-grid">
				<?php foreach ( $iflynepal_authors as $iflynepal_author ) : ?>
					<?php
					$iflynepal_author_id  = $iflynepal_author->ID;
					$iflynepal_author_url = get_author_posts_url( $iflynepal_author_id );
					$iflynepal_role       = iflynepal_author_role( $iflynepal_author_id );
					$iflynepal_photo_id   = iflynepal_author_photo_id( $iflynepal_author_id );
					$iflynepal_socials    = iflynepal_author_social_links( $iflynepal_author_id );
					?>
					<article class="author-card" data-anim>

						<?php if ( $iflynepal_photo_id ) : ?>
							<a class="author-card-photo" href="<?php echo esc_url( $iflynepal_author_url ); ?>" tabindex="-1" aria-hidden="true">
								<?php
								echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-escaped markup.
									$iflynepal_photo_id,
									'medium',
									false,
									array( 'loading' => 'lazy' )
								);
								?>
							</a>
						<?php endif; ?>

						<div class="author-card-body">
							<h2><a href="<?php echo esc_url( $iflynepal_author_url ); ?>"><?php echo esc_html( $iflynepal_author->display_name ); ?></a></h2>
							<?php if ( '' !== $iflynepal_role ) : ?>
								<p class="author-card-role"><?php echo esc_html( $iflynepal_role ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $iflynepal_socials ) ) : ?>
							<div class="author-card-socials">
								<?php foreach ( $iflynepal_socials as $iflynepal_social ) : ?>
									<a href="<?php echo esc_url( $iflynepal_social['url'] ); ?>" target="_blank" rel="noopener noreferrer"
										aria-label="<?php echo esc_attr( sprintf( /* translators: 1: author's name, 2: social network. */ __( '%1$s on %2$s', 'iflynepal' ), $iflynepal_author->display_name, $iflynepal_social['label'] ) ); ?>">
										<?php echo $iflynepal_social['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup, no input. ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
