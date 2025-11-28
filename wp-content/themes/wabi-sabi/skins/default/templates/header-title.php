<?php
/**
 * The template to display the page title and breadcrumbs
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */

// Page (category, tag, archive, author) title

if ( wabi_sabi_need_page_title() ) {
	wabi_sabi_sc_layouts_showed( 'title', true );
	wabi_sabi_sc_layouts_showed( 'postmeta', true );
	?>
	<div class="top_panel_title sc_layouts_row sc_layouts_row_type_normal">
		<div class="content_wrap">
			<div class="sc_layouts_column sc_layouts_column_align_center">
				<div class="sc_layouts_item">
					<div class="sc_layouts_title sc_align_center">
						<?php
						// Post meta on the single post
						if ( is_single() ) {
							?>
							<div class="sc_layouts_title_meta">
							<?php
								wabi_sabi_show_post_meta(
									apply_filters(
										'wabi_sabi_filter_post_meta_args', array(
											'components' => join( ',', wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'meta_parts' ) ) ),
											'counters'   => join( ',', wabi_sabi_array_get_keys_by_value( wabi_sabi_get_theme_option( 'counters' ) ) ),
											'seo'        => wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ),
										), 'header', 1
									)
								);
							?>
							</div>
							<?php
						}

						// Blog/Post title
						?>
						<div class="sc_layouts_title_title">
							<?php
							$wabi_sabi_blog_title           = wabi_sabi_get_blog_title();
							$wabi_sabi_blog_title_text      = '';
							$wabi_sabi_blog_title_class     = '';
							$wabi_sabi_blog_title_link      = '';
							$wabi_sabi_blog_title_link_text = '';
							if ( is_array( $wabi_sabi_blog_title ) ) {
								$wabi_sabi_blog_title_text      = $wabi_sabi_blog_title['text'];
								$wabi_sabi_blog_title_class     = ! empty( $wabi_sabi_blog_title['class'] ) ? ' ' . $wabi_sabi_blog_title['class'] : '';
								$wabi_sabi_blog_title_link      = ! empty( $wabi_sabi_blog_title['link'] ) ? $wabi_sabi_blog_title['link'] : '';
								$wabi_sabi_blog_title_link_text = ! empty( $wabi_sabi_blog_title['link_text'] ) ? $wabi_sabi_blog_title['link_text'] : '';
							} else {
								$wabi_sabi_blog_title_text = $wabi_sabi_blog_title;
							}
							?>
							<h1 class="sc_layouts_title_caption<?php echo esc_attr( $wabi_sabi_blog_title_class ); ?>"<?php
								if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ) ) {
									?> itemprop="headline"<?php
								}
							?>>
								<?php
								$wabi_sabi_top_icon = wabi_sabi_get_term_image_small();
								if ( ! empty( $wabi_sabi_top_icon ) ) {
									$wabi_sabi_attr = wabi_sabi_getimagesize( $wabi_sabi_top_icon );
									?>
									<img src="<?php echo esc_url( $wabi_sabi_top_icon ); ?>" alt="<?php esc_attr_e( 'Site icon', 'wabi-sabi' ); ?>"
										<?php
										if ( ! empty( $wabi_sabi_attr[3] ) ) {
											wabi_sabi_show_layout( $wabi_sabi_attr[3] );
										}
										?>
									>
									<?php
								}
								echo wp_kses_data( $wabi_sabi_blog_title_text );
								?>
							</h1>
							<?php
							if ( ! empty( $wabi_sabi_blog_title_link ) && ! empty( $wabi_sabi_blog_title_link_text ) ) {
								?>
								<a href="<?php echo esc_url( $wabi_sabi_blog_title_link ); ?>" class="theme_button theme_button_small sc_layouts_title_link"><?php echo esc_html( $wabi_sabi_blog_title_link_text ); ?></a>
								<?php
							}

							// Category/Tag description
							if ( ! is_paged() && ( is_category() || is_tag() || is_tax() ) ) {
								the_archive_description( '<div class="sc_layouts_title_description">', '</div>' );
							}

							?>
						</div>
						<?php

						// Breadcrumbs
						ob_start();
						do_action( 'wabi_sabi_action_breadcrumbs' );
						$wabi_sabi_breadcrumbs = ob_get_contents();
						ob_end_clean();
						wabi_sabi_show_layout( $wabi_sabi_breadcrumbs, '<div class="sc_layouts_title_breadcrumbs">', '</div>' );
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
