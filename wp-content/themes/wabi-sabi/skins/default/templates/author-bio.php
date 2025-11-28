<?php
/**
 * The template to display the Author bio
 *
 * @package WABI SABI
 * @since WABI SABI 1.0
 */
?>

<div class="author_info author vcard"<?php
	if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ) ) {
		?> itemprop="author" itemscope="itemscope" itemtype="<?php echo esc_attr( wabi_sabi_get_protocol( true ) ); ?>//schema.org/Person"<?php
	}
?>>

	<div class="author_avatar"<?php
		if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ) ) {
			?> itemprop="image"<?php
	}
	?>>
		<a class="author_avatar_link" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
			<?php
			$wabi_sabi_mult = wabi_sabi_get_retina_multiplier();
			echo get_avatar( get_the_author_meta( 'user_email' ), 120 * $wabi_sabi_mult );
			?>
		</a>
	</div>

	<div class="author_description">
		<h5 class="author_title"<?php
			if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="name"<?php
			}
		?>><a class="author_link fn" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" rel="author"><?php
			the_author();
		?></a></h5>
		<div class="author_label"><?php esc_html_e( 'About Author', 'wabi-sabi' ); ?></div>
		<div class="author_bio"<?php
			if ( wabi_sabi_is_on( wabi_sabi_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="description"<?php
			}
		?>>
			<?php echo wp_kses( wpautop( get_the_author_meta( 'description' ) ), 'wabi_sabi_kses_content' ); ?>
			<div class="author_links">
				<?php do_action( 'wabi_sabi_action_user_meta', 'author-bio' ); ?>
			</div>
		</div>

	</div>

</div>
