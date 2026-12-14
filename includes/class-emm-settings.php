<?php
/**
 * Settings › Easy Maintenance Mode admin page.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings page built on the Settings API.
 */
final class EMM_Settings {

	const PAGE  = 'easy-maintenance-mode';
	const GROUP = 'emm_settings_group';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( EMM_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add the page under Settings.
	 */
	public static function menu() {
		add_options_page(
			__( 'Easy Maintenance Mode', 'easy-maintainance-mode' ),
			__( 'Easy Maintenance Mode', 'easy-maintainance-mode' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Register the option, sections and fields.
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			EMM_Plugin::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => EMM_Plugin::defaults(),
			)
		);

		add_settings_section( 'emm_general', __( 'Maintenance mode', 'easy-maintainance-mode' ), '__return_false', self::PAGE );
		add_settings_field( 'enabled', __( 'Status', 'easy-maintainance-mode' ), array( __CLASS__, 'field_enabled' ), self::PAGE, 'emm_general', array( 'label_for' => 'emm-enabled' ) );
		add_settings_field( 'page_id', __( 'Maintenance page', 'easy-maintainance-mode' ), array( __CLASS__, 'field_page' ), self::PAGE, 'emm_general', array( 'label_for' => 'emm-page-id' ) );

		add_settings_section(
			'emm_typography',
			__( 'Typography', 'easy-maintainance-mode' ),
			static function () {
				echo '<p>' . esc_html__( 'Fonts load from Google Fonts on maintenance pages and wherever the plugin’s blocks are used.', 'easy-maintainance-mode' ) . '</p>';
			},
			self::PAGE
		);
		add_settings_field( 'heading_font', __( 'Heading font', 'easy-maintainance-mode' ), array( __CLASS__, 'field_font' ), self::PAGE, 'emm_typography', array( 'key' => 'heading_font', 'label_for' => 'emm-heading_font' ) );
		add_settings_field( 'body_font', __( 'Body font', 'easy-maintainance-mode' ), array( __CLASS__, 'field_font' ), self::PAGE, 'emm_typography', array( 'key' => 'body_font', 'label_for' => 'emm-body_font' ) );

		add_settings_section(
			'emm_colors',
			__( 'Colors', 'easy-maintainance-mode' ),
			static function () {
				echo '<p>' . esc_html__( 'Used by the plugin blocks as background, overlay, button and link colors. Text on each color switches between black and white automatically.', 'easy-maintainance-mode' ) . '</p>';
			},
			self::PAGE
		);

		$colors = array(
			'primary'   => __( 'Primary', 'easy-maintainance-mode' ),
			'secondary' => __( 'Secondary', 'easy-maintainance-mode' ),
			'accent'    => __( 'Accent', 'easy-maintainance-mode' ),
		);

		foreach ( $colors as $key => $label ) {
			add_settings_field( $key, $label, array( __CLASS__, 'field_color' ), self::PAGE, 'emm_colors', array( 'key' => $key, 'label_for' => 'emm-' . $key ) );
		}
	}

	/**
	 * Sanitize the settings array.
	 *
	 * @param array $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input    = (array) $input;
		$defaults = EMM_Plugin::defaults();
		$fonts    = EMM_Plugin::fonts();
		$output   = array();

		$output['enabled'] = empty( $input['enabled'] ) ? 0 : 1;

		$page_id           = isset( $input['page_id'] ) ? absint( $input['page_id'] ) : 0;
		$output['page_id'] = ( $page_id && EMM_Post_Type::POST_TYPE === get_post_type( $page_id ) ) ? $page_id : 0;

		foreach ( array( 'heading_font', 'body_font' ) as $key ) {
			$value          = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
			$output[ $key ] = ( 'system' === $value || isset( $fonts[ $value ] ) ) ? $value : $defaults[ $key ];
		}

		foreach ( array( 'primary', 'secondary', 'accent' ) as $key ) {
			$color          = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
			$output[ $key ] = $color ? $color : $defaults[ $key ];
		}

		if ( $output['enabled'] && ! $output['page_id'] ) {
			add_settings_error( EMM_Plugin::OPTION, 'emm-no-page', __( 'Maintenance mode is on but no page is selected, so visitors see a default message.', 'easy-maintainance-mode' ), 'warning' );
		} elseif ( $output['enabled'] && 'publish' !== get_post_status( $output['page_id'] ) ) {
			add_settings_error( EMM_Plugin::OPTION, 'emm-unpublished', __( 'The selected maintenance page is not published, so visitors see a default message. Publish it to use it.', 'easy-maintainance-mode' ), 'warning' );
		}

		return $output;
	}

	/**
	 * Enable / disable toggle.
	 */
	public static function field_enabled() {
		$enabled = EMM_Plugin::is_enabled();
		?>
		<label class="emm-switch">
			<input type="checkbox" id="emm-enabled" name="<?php echo esc_attr( EMM_Plugin::OPTION ); ?>[enabled]" value="1" <?php checked( $enabled ); ?> />
			<span class="emm-switch__track" aria-hidden="true"></span>
			<span class="emm-switch__label"><?php esc_html_e( 'Enable maintenance mode', 'easy-maintainance-mode' ); ?></span>
		</label>
		<p class="description">
			<?php esc_html_e( 'Visitors get the maintenance page with a 503 “Service Unavailable” status so search engines come back later. Logged-in users who can edit posts still see the regular site.', 'easy-maintainance-mode' ); ?>
		</p>
		<?php
	}

	/**
	 * Maintenance page select.
	 */
	public static function field_page() {
		$current = (int) EMM_Plugin::get_settings( 'page_id' );
		$pages   = get_posts(
			array(
				'post_type'      => EMM_Post_Type::POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		?>
		<?php if ( $pages ) : ?>
			<select id="emm-page-id" name="<?php echo esc_attr( EMM_Plugin::OPTION ); ?>[page_id]">
				<option value="0"><?php esc_html_e( '— Default message —', 'easy-maintainance-mode' ); ?></option>
				<?php foreach ( $pages as $page ) : ?>
					<option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( $current, $page->ID ); ?>>
						<?php
						echo esc_html( $page->post_title ? $page->post_title : __( '(no title)', 'easy-maintainance-mode' ) );
						if ( 'publish' !== $page->post_status ) {
							echo ' — ' . esc_html( get_post_status_object( $page->post_status )->label );
						}
						?>
					</option>
				<?php endforeach; ?>
			</select>
		<?php else : ?>
			<input type="hidden" id="emm-page-id" name="<?php echo esc_attr( EMM_Plugin::OPTION ); ?>[page_id]" value="0" />
			<em><?php esc_html_e( 'No maintenance pages yet.', 'easy-maintainance-mode' ); ?></em>
		<?php endif; ?>

		<p class="emm-page-actions">
			<?php if ( $current && get_post( $current ) ) : ?>
				<a class="button" href="<?php echo esc_url( get_edit_post_link( $current ) ); ?>"><?php esc_html_e( 'Edit page', 'easy-maintainance-mode' ); ?></a>
				<a class="button" href="<?php echo esc_url( get_preview_post_link( $current ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Preview', 'easy-maintainance-mode' ); ?></a>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . EMM_Post_Type::POST_TYPE ) ); ?>"><?php esc_html_e( 'Create new page', 'easy-maintainance-mode' ); ?></a>
			<a class="button-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . EMM_Post_Type::POST_TYPE ) ); ?>"><?php esc_html_e( 'Manage all pages', 'easy-maintainance-mode' ); ?></a>
		</p>
		<p class="description"><?php esc_html_e( 'Only published pages are shown to visitors.', 'easy-maintainance-mode' ); ?></p>
		<?php
	}

	/**
	 * Google Font select.
	 *
	 * @param array $args Field args (key).
	 */
	public static function field_font( $args ) {
		$key     = $args['key'];
		$current = EMM_Plugin::get_settings( $key );
		$groups  = array();

		foreach ( EMM_Plugin::fonts() as $family => $font ) {
			$groups[ $font[0] ][] = $family;
		}

		$group_labels = array(
			'sans-serif' => __( 'Sans serif', 'easy-maintainance-mode' ),
			'serif'      => __( 'Serif', 'easy-maintainance-mode' ),
			'monospace'  => __( 'Monospace', 'easy-maintainance-mode' ),
		);
		?>
		<select id="emm-<?php echo esc_attr( $key ); ?>" class="emm-font-select" name="<?php echo esc_attr( EMM_Plugin::OPTION . '[' . $key . ']' ); ?>" data-preview="<?php echo esc_attr( $key ); ?>">
			<option value="system" <?php selected( $current, 'system' ); ?>><?php esc_html_e( 'System font (no Google Fonts)', 'easy-maintainance-mode' ); ?></option>
			<?php foreach ( $groups as $group => $families ) : ?>
				<optgroup label="<?php echo esc_attr( isset( $group_labels[ $group ] ) ? $group_labels[ $group ] : $group ); ?>">
					<?php foreach ( $families as $family ) : ?>
						<option value="<?php echo esc_attr( $family ); ?>" <?php selected( $current, $family ); ?>><?php echo esc_html( $family ); ?></option>
					<?php endforeach; ?>
				</optgroup>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * Color picker.
	 *
	 * @param array $args Field args (key).
	 */
	public static function field_color( $args ) {
		$key      = $args['key'];
		$defaults = EMM_Plugin::defaults();
		?>
		<input type="text" id="emm-<?php echo esc_attr( $key ); ?>" class="emm-color-field" name="<?php echo esc_attr( EMM_Plugin::OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( EMM_Plugin::get_settings( $key ) ); ?>" data-default-color="<?php echo esc_attr( $defaults[ $key ] ); ?>" data-preview="<?php echo esc_attr( $key ); ?>" />
		<?php
	}

	/**
	 * Page markup.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = EMM_Plugin::get_settings();
		?>
		<div class="wrap emm-settings">
			<h1><?php esc_html_e( 'Easy Maintenance Mode', 'easy-maintainance-mode' ); ?></h1>

			<div class="emm-settings__status emm-settings__status--<?php echo $settings['enabled'] ? 'on' : 'off'; ?>">
				<?php
				echo $settings['enabled']
					? esc_html__( 'Maintenance mode is ON — visitors see the maintenance page.', 'easy-maintainance-mode' )
					: esc_html__( 'Maintenance mode is OFF — your site is live.', 'easy-maintainance-mode' );
				?>
			</div>

			<div class="emm-settings__layout">
				<form action="options.php" method="post" class="emm-settings__form">
					<?php
					settings_fields( self::GROUP );
					do_settings_sections( self::PAGE );
					submit_button();
					?>
				</form>

				<aside class="emm-settings__preview" aria-label="<?php esc_attr_e( 'Style preview', 'easy-maintainance-mode' ); ?>">
					<h2><?php esc_html_e( 'Preview', 'easy-maintainance-mode' ); ?></h2>
					<div class="emm-preview" id="emm-preview">
						<div class="emm-preview__hero">
							<p class="emm-preview__heading"><?php esc_html_e( 'We’ll be back soon', 'easy-maintainance-mode' ); ?></p>
							<p class="emm-preview__body"><?php esc_html_e( 'This is how body text looks with your selected font.', 'easy-maintainance-mode' ); ?></p>
							<span class="emm-preview__button"><?php esc_html_e( 'Notify me', 'easy-maintainance-mode' ); ?></span>
						</div>
						<div class="emm-preview__footer"><?php esc_html_e( 'Footer on primary', 'easy-maintainance-mode' ); ?></div>
					</div>
					<p class="description"><?php esc_html_e( 'Updates as you change fonts and colors. Save to apply.', 'easy-maintainance-mode' ); ?></p>
				</aside>
			</div>
		</div>
		<?php
	}

	/**
	 * Settings page scripts and styles.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public static function assets( $hook_suffix ) {
		if ( 'settings_page_' . self::PAGE !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'emm-admin', EMM_URL . 'assets/css/admin.css', array(), EMM_VERSION );

		$fonts = EMM_Plugin::fonts();
		$all   = array();
		foreach ( $fonts as $family => $font ) {
			$all[] = 'family=' . str_replace( ' ', '+', $family ) . ':wght@400;700';
		}

		// All fonts load on this screen only, so the live preview can switch between them.
		wp_enqueue_style( 'emm-admin-fonts', 'https://fonts.googleapis.com/css2?' . implode( '&', $all ) . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_add_inline_style( 'emm-admin', EMM_Plugin::css_variables( '#emm-preview' ) );

		wp_enqueue_script( 'emm-admin', EMM_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), EMM_VERSION, true );
		wp_localize_script(
			'emm-admin',
			'emmAdmin',
			array(
				'fonts' => array_map(
					static function ( $font ) {
						return $font[0];
					},
					$fonts
				),
			)
		);
	}

	/**
	 * Reminder on other admin screens that maintenance mode is on.
	 */
	public static function notice() {
		if ( ! EMM_Plugin::is_enabled() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( $screen && 'settings_page_' . self::PAGE === $screen->id ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Maintenance mode is on: visitors can’t see your site.', 'easy-maintainance-mode' ),
			esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ),
			esc_html__( 'Change settings', 'easy-maintainance-mode' )
		);
	}

	/**
	 * "Settings" link on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%1$s">%2$s</a>', esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'easy-maintainance-mode' ) )
		);

		return $links;
	}
}
