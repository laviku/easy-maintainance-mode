<?php
/**
 * "Maintenance Page" custom post type and its options meta box.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the emm_page post type, its meta and the page options meta box.
 */
final class EMM_Post_Type {

	const POST_TYPE = 'emm_page';

	const META_TEMPLATE = '_emm_template';
	const META_SOURCE   = '_emm_source';
	const META_HTML     = '_emm_html';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_meta_box' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_filter( 'display_post_states', array( __CLASS__, 'post_states' ), 10, 2 );
		add_filter( 'wp_robots', array( __CLASS__, 'no_index' ) );
	}

	/**
	 * Layout templates a maintenance page can use.
	 *
	 * @return array slug => label
	 */
	public static function templates() {
		return apply_filters(
			'emm_page_templates',
			array(
				'canvas'   => __( 'Canvas — full width, edge to edge', 'easy-maintainance-mode' ),
				'centered' => __( 'Centered — narrow column, vertically centered', 'easy-maintainance-mode' ),
				'boxed'    => __( 'Boxed — content card on a primary-color background', 'easy-maintainance-mode' ),
			)
		);
	}

	/**
	 * Register the post type and its meta.
	 */
	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'               => __( 'Maintenance Pages', 'easy-maintainance-mode' ),
					'singular_name'      => __( 'Maintenance Page', 'easy-maintainance-mode' ),
					'menu_name'          => __( 'Maintenance', 'easy-maintainance-mode' ),
					'add_new'            => __( 'Add New Page', 'easy-maintainance-mode' ),
					'add_new_item'       => __( 'Add New Maintenance Page', 'easy-maintainance-mode' ),
					'edit_item'          => __( 'Edit Maintenance Page', 'easy-maintainance-mode' ),
					'new_item'           => __( 'New Maintenance Page', 'easy-maintainance-mode' ),
					'view_item'          => __( 'Preview Maintenance Page', 'easy-maintainance-mode' ),
					'all_items'          => __( 'All Pages', 'easy-maintainance-mode' ),
					'search_items'       => __( 'Search Maintenance Pages', 'easy-maintainance-mode' ),
					'not_found'          => __( 'No maintenance pages found.', 'easy-maintainance-mode' ),
					'not_found_in_trash' => __( 'No maintenance pages found in Trash.', 'easy-maintainance-mode' ),
				),
				'public'              => false,
				'publicly_queryable'  => true,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-hammer',
				'menu_position'       => 81,
				'capability_type'     => 'page',
				'map_meta_cap'        => true,
				'hierarchical'        => false,
				'has_archive'         => false,
				'rewrite'             => array(
					'slug'       => 'maintenance-page',
					'with_front' => false,
				),
				'supports'            => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields' ),
			)
		);

		$auth = static function () {
			return current_user_can( 'edit_pages' );
		};

		register_post_meta(
			self::POST_TYPE,
			self::META_TEMPLATE,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => 'canvas',
				'show_in_rest'      => true,
				'sanitize_callback' => array( __CLASS__, 'sanitize_template' ),
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_SOURCE,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => 'blocks',
				'show_in_rest'      => true,
				'sanitize_callback' => array( __CLASS__, 'sanitize_source' ),
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_HTML,
			array(
				'type'          => 'string',
				'single'        => true,
				'default'       => '',
				'show_in_rest'  => true,
				'auth_callback' => static function () {
					return current_user_can( 'unfiltered_html' );
				},
			)
		);
	}

	/**
	 * Keep the template value to a known slug.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_template( $value ) {
		return array_key_exists( $value, self::templates() ) ? $value : 'canvas';
	}

	/**
	 * Keep the content source to a known value.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_source( $value ) {
		return 'html' === $value ? 'html' : 'blocks';
	}

	/**
	 * Add the page options meta box.
	 */
	public static function add_meta_box() {
		add_meta_box(
			'emm-page-options',
			__( 'Maintenance Page Options', 'easy-maintainance-mode' ),
			array( __CLASS__, 'render_meta_box' ),
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Meta box markup.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_meta_box( $post ) {
		$template = get_post_meta( $post->ID, self::META_TEMPLATE, true );
		$template = $template ? $template : 'canvas';
		$source   = get_post_meta( $post->ID, self::META_SOURCE, true );
		$source   = $source ? $source : 'blocks';
		$html     = get_post_meta( $post->ID, self::META_HTML, true );

		wp_nonce_field( 'emm_save_page_options', 'emm_page_options_nonce' );
		?>
		<div class="emm-metabox">
			<p>
				<label for="emm-template"><strong><?php esc_html_e( 'Page template', 'easy-maintainance-mode' ); ?></strong></label><br />
				<select id="emm-template" name="emm_template">
					<?php foreach ( self::templates() as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $template, $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>

			<fieldset>
				<legend><strong><?php esc_html_e( 'Content source', 'easy-maintainance-mode' ); ?></strong></legend>
				<label>
					<input type="radio" name="emm_source" value="blocks" <?php checked( $source, 'blocks' ); ?> />
					<?php esc_html_e( 'Blocks & patterns — use the editor above', 'easy-maintainance-mode' ); ?>
				</label><br />
				<label>
					<input type="radio" name="emm_source" value="html" <?php checked( $source, 'html' ); ?> <?php disabled( ! current_user_can( 'unfiltered_html' ) ); ?> />
					<?php esc_html_e( 'Plain HTML — use the code below instead of the editor content', 'easy-maintainance-mode' ); ?>
				</label>
			</fieldset>

			<div class="emm-html-field" <?php echo 'html' === $source ? '' : 'hidden'; ?>>
				<?php if ( current_user_can( 'unfiltered_html' ) ) : ?>
					<p class="description">
						<?php esc_html_e( 'Paste a full HTML document (starting with <!DOCTYPE html>) to output it exactly as written, or an HTML fragment to place it inside the selected page template.', 'easy-maintainance-mode' ); ?>
					</p>
					<textarea id="emm-html" name="emm_html" rows="16" class="widefat code"><?php echo esc_textarea( $html ); ?></textarea>
				<?php else : ?>
					<p><?php esc_html_e( 'Only administrators can edit plain HTML content.', 'easy-maintainance-mode' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Save the meta box values.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public static function save_meta_box( $post_id, $post ) {
		if ( ! isset( $_POST['emm_page_options_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['emm_page_options_nonce'] ), 'emm_save_page_options' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( isset( $_POST['emm_template'] ) ) {
			update_post_meta( $post_id, self::META_TEMPLATE, self::sanitize_template( sanitize_key( $_POST['emm_template'] ) ) );
		}

		if ( isset( $_POST['emm_source'] ) ) {
			$source = self::sanitize_source( sanitize_key( $_POST['emm_source'] ) );

			if ( 'html' === $source && ! current_user_can( 'unfiltered_html' ) ) {
				$source = 'blocks';
			}

			update_post_meta( $post_id, self::META_SOURCE, $source );
		}

		// Raw HTML is only stored for users allowed to post unfiltered HTML.
		if ( isset( $_POST['emm_html'] ) && current_user_can( 'unfiltered_html' ) ) {
			update_post_meta( $post_id, self::META_HTML, wp_unslash( $_POST['emm_html'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
	}

	/**
	 * Meta box script + code editor on the maintenance page edit screen.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public static function admin_assets( $hook_suffix ) {
		$screen = get_current_screen();

		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || ! $screen || self::POST_TYPE !== $screen->post_type ) {
			return;
		}

		$editor_settings = current_user_can( 'unfiltered_html' ) ? wp_enqueue_code_editor( array( 'type' => 'text/html' ) ) : false;

		wp_enqueue_script( 'emm-metabox', EMM_URL . 'assets/js/metabox.js', array( 'jquery' ), EMM_VERSION, true );
		wp_localize_script( 'emm-metabox', 'emmMetabox', array( 'codeEditor' => $editor_settings ) );
	}

	/**
	 * Label the active maintenance page in the post list.
	 *
	 * @param array   $states Post states.
	 * @param WP_Post $post   Post.
	 * @return array
	 */
	public static function post_states( $states, $post ) {
		if ( self::POST_TYPE === $post->post_type && (int) EMM_Plugin::get_settings( 'page_id' ) === $post->ID ) {
			$states['emm_active'] = EMM_Plugin::is_enabled()
				? __( 'Live maintenance page', 'easy-maintainance-mode' )
				: __( 'Selected maintenance page', 'easy-maintainance-mode' );
		}

		return $states;
	}

	/**
	 * Keep maintenance pages out of search engines.
	 *
	 * @param array $robots Robots directives.
	 * @return array
	 */
	public static function no_index( $robots ) {
		if ( is_singular( self::POST_TYPE ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}

		return $robots;
	}
}
