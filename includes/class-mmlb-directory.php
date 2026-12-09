<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MM_Local_Business_Directory {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'sync_siteorigin_settings' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_flush_rewrites' ) );
		add_action( 'admin_init', array( __CLASS__, 'ensure_sitemap_inclusion' ) );
		add_action( 'customize_register', array( __CLASS__, 'customize_register' ), 40 );
		add_filter( 'siteorigin_panels_post_types', array( __CLASS__, 'add_siteorigin_post_types' ) );
		add_filter( 'template_include', array( __CLASS__, 'load_template' ) );
		add_filter( 'rewrite_rules_array', array( __CLASS__, 'promote_page_rules' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'order_archives' ) );
		add_filter( 'theme_page_templates', array( __CLASS__, 'register_page_template' ) );
	}

	public static function ensure_sitemap_inclusion(): void {
		$slugs = MM_Local_Business_Fields::all_cpts();
		$done  = (array) get_option( 'mmlb_sitemap_registered', array() );
		$todo  = array_values( array_diff( $slugs, $done ) );

		$options = get_option( 'mm_meta_settings', array() );
		if ( ! is_array( $options ) ) {
			$options = array();
		}

		$pts       = ( isset( $options['sitemap']['post_types'] ) && is_array( $options['sitemap']['post_types'] ) )
			? $options['sitemap']['post_types']
			: array();
		$normalized = array();
		foreach ( $pts as $key => $value ) {
			if ( is_int( $key ) && is_string( $value ) && '' !== $value ) {
				$normalized[ $value ] = true;
			} elseif ( is_string( $key ) && '' !== $key ) {
				$normalized[ $key ] = (bool) $value;
			}
		}
		foreach ( $todo as $slug ) {
			if ( ! array_key_exists( $slug, $normalized ) ) {
				$normalized[ $slug ] = true;
			}
		}
		$changed = ( $normalized !== $pts ) || ( $todo !== array() );
		if ( $changed ) {
			$options['sitemap']['post_types'] = $normalized;
		}

		if ( $todo ) {
			$hs     = ( isset( $options['sitemap']['html_sitemap'] ) && is_array( $options['sitemap']['html_sitemap'] ) )
				? $options['sitemap']['html_sitemap']
				: array();
			$stored = ( isset( $hs['post_types'] ) && is_array( $hs['post_types'] ) )
				? array_values( $hs['post_types'] )
				: array();
			$base   = $stored;
			if ( ! $base || array( 'page', 'post' ) === $base ) {
				$base = class_exists( 'MM_Mod_Html_Sitemap' )
					? MM_Mod_Html_Sitemap::effective_post_types( $hs )
					: array( 'page', 'post' );
			}
			$hs['post_types'] = array_values( array_unique( array_merge( $base, $todo ) ) );
			$options['sitemap']['html_sitemap'] = $hs;
			$changed = true;
		}

		if ( ! $changed ) {
			return;
		}

		if ( ! isset( $options['schema'] ) ) {
			$options['schema'] = array();
		}

		update_option( 'mm_meta_settings', $options );
		update_option( 'mmlb_sitemap_registered', array_merge( $done, $todo ) );

		if ( class_exists( 'MM_Mod_Sitemap_Web' ) && class_exists( 'MM_Site_Settings' ) ) {
			( new MM_Mod_Sitemap_Web( MM_Site_Settings::get_instance() ) )->flush_sitemap_cache();
		}
	}

	public static function customize_register( WP_Customize_Manager $wp_customize ): void {
		$section = 'mm_archives';
		if ( ! $wp_customize->get_section( $section ) ) {
			$section = 'mmlb_archives';
			$wp_customize->add_section(
				$section,
				array(
					'title'    => 'Directory Archives',
					'priority' => 35,
				)
			);
		}

		$layouts = array(
			'menu' => 'Menu Layout',
			'grid' => 'Grid Layout',
		);

		foreach ( MM_Local_Business_Fields::GROUPS as $group => $config ) {
			list( $slug, $label ) = $config;

			$wp_customize->add_setting(
				"mm_meta_settings[schema][archive_layouts][{$slug}]",
				array(
					'default'           => 'menu',
					'type'              => 'option',
					'capability'        => 'manage_options',
					'sanitize_callback' => array( __CLASS__, 'sanitize_layout' ),
				)
			);

			$wp_customize->add_control(
				"mmlb_archives_layout_{$slug}",
				array(
					'label'       => "{$label} Archive Layout",
					'section'     => $section,
					'settings'    => array( 'default' => "mm_meta_settings[schema][archive_layouts][{$slug}]" ),
					'type'        => 'select',
					'choices'     => $layouts,
					'description' => 'Choose how ' . strtolower( $label ) . ' archive pages display their listings.',
				)
			);
		}

		foreach ( MM_Local_Business_Fields::LISTING_CPTS as $slug => $config ) {
			$label = $config[1];

			$wp_customize->add_setting(
				"mm_meta_settings[schema][archive_layouts][{$slug}]",
				array(
					'default'           => 'menu',
					'type'              => 'option',
					'capability'        => 'manage_options',
					'sanitize_callback' => array( __CLASS__, 'sanitize_layout' ),
				)
			);

			$wp_customize->add_control(
				"mmlb_archives_layout_{$slug}",
				array(
					'label'       => "{$label} Archive Layout",
					'section'     => $section,
					'settings'    => array( 'default' => "mm_meta_settings[schema][archive_layouts][{$slug}]" ),
					'type'        => 'select',
					'choices'     => $layouts,
					'description' => 'Choose how ' . strtolower( $label ) . ' archive pages display their listings.',
				)
			);
		}
	}

	/**
	 * Pages outrank the listing CPTs at colliding paths. WordPress matches
	 * pages through a catch-all pagename rule at the END of the rewrite
	 * array, so the CPT rewrites (businesses/organizations/...) shadow pages
	 * with the same slug — the Businesses page at /businesses/ and its
	 * Directory child at /businesses/directory/ both 404'd behind the
	 * mm_business rules. Page arrangement is the site owner's; their pages
	 * serve at their slugs. Injects explicit page rules at the front of the
	 * array for every page whose path root collides with one of our CPT
	 * rewrites.
	 *
	 * @param array $rules Rewrite rules.
	 * @return array Rules with matching page rules moved to the front.
	 */
	public static function promote_page_rules( array $rules ): array {
		$collide = array();
		foreach ( MM_Local_Business_Fields::GROUPS as $config ) {
			$collide[ $config[2] ] = true;
		}
		foreach ( MM_Local_Business_Fields::LISTING_CPTS as $config ) {
			$collide[ $config[2] ] = true;
		}

		$promoted = array();
		foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
			$path = get_page_uri( $page );
			if ( ! $path ) {
				continue;
			}
			$first = explode( '/', $path, 2 );
			if ( ! isset( $collide[ $first[0] ] ) ) {
				continue;
			}
			$pattern = str_replace( '/', '/?', $path ) . '/?$';
			if ( ! isset( $rules[ $pattern ] ) ) {
				$promoted[ $pattern ] = 'index.php?pagename=' . $path;
			}
		}

		return $promoted + $rules;
	}

	public static function sanitize_layout( $value ): string {
		return in_array( $value, array( 'menu', 'grid' ), true ) ? $value : 'menu';
	}

	public static function maybe_flush_rewrites(): void {
		if ( get_option( 'mmlb_rewrite_flush' ) === MMLB_VERSION ) {
			return;
		}
		self::register_post_types();
		flush_rewrite_rules();
		update_option( 'mmlb_rewrite_flush', MMLB_VERSION );
	}

	public static function register_post_types(): void {
		foreach ( MM_Local_Business_Fields::GROUPS as $group => $config ) {
			list( $slug, $label, $rewrite, $icon ) = $config;

			register_post_type(
				$slug,
				array(
					'labels'       => array(
						'name'               => $label,
						'singular_name'      => 'Listing',
						'add_new_item'       => 'Add New Listing — ' . $label,
						'edit_item'          => 'Edit Listing',
						'view_item'          => 'View Listing',
						'search_items'       => 'Search ' . $label,
						'not_found'          => 'No ' . $label . ' listings found',
						'not_found_in_trash' => 'No ' . $label . ' listings found in Trash',
					),
					'public'       => true,
					'has_archive'  => true,
					'show_in_nav_menus' => true,
					'rewrite'      => array( 'slug' => $rewrite ),
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
					'menu_icon'    => 'dashicons-' . $icon,
					'show_in_rest' => true,
					'show_in_menu' => 'mmlb-directory',
				)
			);
		}

		// Business-listing CPTs (moved from MetaManager core) — identical
		// registration to the plugin's (rewrite slugs businesses/organizations),
		// so every existing URL keeps working.
		foreach ( MM_Local_Business_Fields::LISTING_CPTS as $slug => $config ) {
			list( $schema_type, $short_label, $rewrite, $icon ) = $config;

			register_post_type(
				$slug,
				array(
					'labels'       => array(
						'name'               => $short_label,
						'singular_name'      => $schema_type,
						'add_new_item'       => 'Add New ' . $schema_type,
						'edit_item'          => 'Edit ' . $schema_type,
						'view_item'          => 'View ' . $schema_type,
						'search_items'       => 'Search ' . $short_label,
						'not_found'          => 'No ' . $short_label . ' found',
						'not_found_in_trash' => 'No ' . $short_label . ' found in Trash',
					),
					'public'       => true,
					'has_archive'  => true,
					'show_in_nav_menus' => true,
					'rewrite'      => array( 'slug' => $rewrite ),
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
					'menu_icon'    => 'dashicons-' . $icon,
					'show_in_rest' => true,
					'show_in_menu' => 'mmlb-directory',
				)
			);
		}
	}

	public static function register_menu(): void {
		add_menu_page(
			'MetaManager Local Business',
			'Local Business',
			'edit_posts',
			'mmlb-directory',
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-location-alt',
			31
		);
		add_submenu_page(
			'mmlb-directory',
			'MetaManager Local Business — Directory',
			'Directory',
			'edit_posts',
			'mmlb-directory',
			array( __CLASS__, 'render_dashboard' )
		);
	}

	public static function render_dashboard(): void {
		echo '<div class="wrap">';
		echo '<h1>MetaManager Local Business — Directory</h1>';
		echo '<p>Local business listings by industry. Each industry is a listing type; entries carry a Business Type (Schema.org LocalBusiness subtype) in their schema fields.</p>';
		echo '<table class="widefat striped"><thead><tr>';
		echo '<th>Industry</th><th>Schema Subtypes</th><th>Listings</th><th>Actions</th>';
		echo '</tr></thead><tbody>';

		foreach ( MM_Local_Business_Fields::GROUPS as $group => $config ) {
			list( $slug, $label, , $icon ) = $config;
			$count    = wp_count_posts( $slug );
			$published = $count->publish ?? 0;
			$subs     = MM_Local_Business_Fields::subtype_options( $group );
			$sub_count = max( 0, count( $subs ) - 1 );
			$edit_link = admin_url( 'edit.php?post_type=' . $slug );
			$new_link  = admin_url( 'post-new.php?post_type=' . $slug );

			printf(
				'<tr><td><span class="dashicons dashicons-%s" style="vertical-align:middle"></span> <strong>%s</strong></td><td>%d</td><td>%d</td><td><a href="%s" class="button button-small">View All</a> <a href="%s" class="button button-small button-primary">Add New</a></td></tr>',
				esc_attr( $icon ),
				esc_html( $label ),
				(int) $sub_count,
				(int) $published,
				esc_url( $edit_link ),
				esc_url( $new_link )
			);
		}

		foreach ( MM_Local_Business_Fields::LISTING_CPTS as $slug => $config ) {
			list( $schema_type, $short_label, , $icon ) = $config;
			$count     = wp_count_posts( $slug );
			$published = $count->publish ?? 0;
			$sub_count = 'mm_business' === $slug
				? max( 0, count( MM_Local_Business_Fields::all_subtype_options() ) - 1 )
				: 4;
			$edit_link = admin_url( 'edit.php?post_type=' . $slug );
			$new_link  = admin_url( 'post-new.php?post_type=' . $slug );

			printf(
				'<tr><td><span class="dashicons dashicons-%s" style="vertical-align:middle"></span> <strong>%s</strong></td><td>%d</td><td>%d</td><td><a href="%s" class="button button-small">View All</a> <a href="%s" class="button button-small button-primary">Add New</a></td></tr>',
				esc_attr( $icon ),
				esc_html( $short_label ),
				(int) $sub_count,
				(int) $published,
				esc_url( $edit_link ),
				esc_url( $new_link )
			);
		}

		echo '</tbody></table>';
		echo '</div>';
	}

	public static function add_siteorigin_post_types( array $post_types ): array {
		foreach ( MM_Local_Business_Fields::all_cpts() as $slug ) {
			if ( ! in_array( $slug, $post_types, true ) ) {
				$post_types[] = $slug;
			}
		}
		return $post_types;
	}

	public static function sync_siteorigin_settings(): void {
		$settings = get_option( 'siteorigin_panels_settings' );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		$current = $settings['post-types'] ?? array( 'page', 'post' );
		if ( ! is_array( $current ) ) {
			$current = array( 'page', 'post' );
		}
		$changed = false;
		foreach ( MM_Local_Business_Fields::all_cpts() as $slug ) {
			if ( ! in_array( $slug, $current, true ) ) {
				$current[] = $slug;
				$changed   = true;
			}
		}
		if ( $changed ) {
			$settings['post-types'] = $current;
			update_option( 'siteorigin_panels_settings', $settings );
		}
	}

	public static function register_page_template( array $templates ): array {
		$templates['mmlb-directory'] = 'Directory';
		return $templates;
	}

	/**
	 * Ensure the Directory page exists with the directory template — the
	 * same non-duplicating pattern as MetaManager's page generator: a page
	 * already owning the template or the slug is left untouched.
	 */
	public static function ensure_directory_page(): int {
		$existing = get_posts( array(
			'post_type'      => 'page',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'mmlb-directory',
			'post_status'    => 'any',
			'numberposts'    => 1,
		) );
		if ( ! empty( $existing ) ) {
			return (int) $existing[0]->ID;
		}

		$by_slug = get_posts( array(
			'post_type'   => 'page',
			'name'        => 'directory',
			'post_status' => 'any',
			'numberposts' => 1,
		) );
		if ( ! empty( $by_slug ) ) {
			return (int) $by_slug[0]->ID;
		}

		$page_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_title'   => 'Directory',
			'post_name'    => 'directory',
			'post_content' => '',
			'post_status'  => 'publish',
		) );
		if ( is_int( $page_id ) && $page_id > 0 ) {
			update_post_meta( $page_id, '_wp_page_template', 'mmlb-directory' );
		}
		return $page_id;
	}

	public static function load_template( string $template ): string {
		if ( is_singular( 'page' ) && 'mmlb-directory' === get_page_template_slug() ) {
			$tpl = MMLB_PATH . 'templates/page-mmlb-directory.php';
			if ( file_exists( $tpl ) ) {
				return $tpl;
			}
		}
		$slugs = MM_Local_Business_Fields::all_cpts();
		foreach ( $slugs as $slug ) {
			if ( is_singular( $slug ) ) {
				$tpl = MMLB_PATH . 'templates/single-mmlb-listing.php';
				if ( file_exists( $tpl ) ) {
					return $tpl;
				}
			}
		}
		foreach ( $slugs as $slug ) {
			if ( is_post_type_archive( $slug ) ) {
				$tpl = MMLB_PATH . 'templates/archive-mmlb-listing.php';
				if ( file_exists( $tpl ) ) {
					return $tpl;
				}
			}
		}
		return $template;
	}

	public static function order_archives( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( ! $query->is_post_type_archive() && ! $query->is_singular() ) {
			return;
		}
		$pt = $query->get( 'post_type' );
		if ( ! is_string( $pt ) || ! MM_Local_Business_Fields::is_our_cpt( $pt ) ) {
			return;
		}
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}

	public static function activate(): void {
		self::register_post_types();
		self::ensure_sitemap_inclusion();
		self::ensure_directory_page();
		flush_rewrite_rules();
	}

	public static function deactivate(): void {
		flush_rewrite_rules();
	}
}
