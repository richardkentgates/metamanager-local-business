<?php
/**
 * Template Name: Directory
 *
 * Automated directory page: links to every industry CPT archive,
 * in the same order as the Directory screen in wp-admin.
 *
 * @package Metamanager_Local_Business
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<h1 class="entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
	</header>

	<div class="entry-content">
		<ul class="mmlb-directory-list">
			<?php
			$labels = array();
			foreach ( MM_Local_Business_Fields::GROUPS as $config ) {
				$labels[ $config[0] ] = $config[1];
			}
			foreach ( MM_Local_Business_Fields::LISTING_CPTS as $slug => $config ) {
				$labels[ $slug ] = $config[1];
			}
			foreach ( MM_Local_Business_Fields::all_cpts() as $slug ) :
				$url = get_post_type_archive_link( $slug );
				if ( ! $url ) {
					continue;
				}
				?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $labels[ $slug ] ?? $slug ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</article>
<?php
get_footer();
