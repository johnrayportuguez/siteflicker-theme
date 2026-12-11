<?php
/**
 * Settings → SiteFlicker: GA4 ID and the "Open to work" switch.
 *
 * @package siteflicker
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		register_setting(
			'siteflicker',
			'sf_ga4_id',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					$v = strtoupper( trim( (string) $v ) );
					return preg_match( '/^G-[A-Z0-9]{4,}$/', $v ) ? $v : '';
				},
				'default'           => '',
			)
		);
		register_setting(
			'siteflicker',
			'sf_color_mode',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					return in_array( $v, array( 'dark', 'light', 'system' ), true ) ? $v : 'dark';
				},
				'default'           => 'dark',
			)
		);
		register_setting(
			'siteflicker',
			'sf_open_to_work',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 1,
			)
		);
		register_setting(
			'siteflicker',
			'sf_page_cache',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 0,
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( 'SiteFlicker', 'SiteFlicker', 'manage_options', 'siteflicker', 'sf_settings_page' );
	}
);

/** Settings screen. */
function sf_settings_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SiteFlicker settings', 'siteflicker' ); ?></h1>
		<p><?php esc_html_e( 'Everything visible on the site (text, images, links, contact details) is edited directly in the block editor. Only these behind-the-scenes options live here.', 'siteflicker' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'siteflicker' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="sf_ga4_id"><?php esc_html_e( 'Google Analytics 4 ID', 'siteflicker' ); ?></label></th>
					<td>
						<input name="sf_ga4_id" id="sf_ga4_id" type="text" class="regular-text" placeholder="G-XXXXXXXXXX" value="<?php echo esc_attr( get_option( 'sf_ga4_id', '' ) ); ?>">
						<p class="description"><?php esc_html_e( 'Leave empty to disable. Loads only for logged-out visitors, after the page is idle.', 'siteflicker' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="sf_color_mode"><?php esc_html_e( 'Default color mode', 'siteflicker' ); ?></label></th>
					<td>
						<?php $sf_mode = get_option( 'sf_color_mode', 'dark' ); ?>
						<select name="sf_color_mode" id="sf_color_mode">
							<option value="dark" <?php selected( $sf_mode, 'dark' ); ?>><?php esc_html_e( 'Dark (Terminal Glass)', 'siteflicker' ); ?></option>
							<option value="light" <?php selected( $sf_mode, 'light' ); ?>><?php esc_html_e( 'Light', 'siteflicker' ); ?></option>
							<option value="system" <?php selected( $sf_mode, 'system' ); ?>><?php esc_html_e( 'Match the visitor\'s device setting', 'siteflicker' ); ?></option>
						</select>
						<p class="description"><?php esc_html_e( 'What first-time visitors see. Everyone can switch with the sun/moon button in the header, and their choice is remembered.', 'siteflicker' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Open to work', 'siteflicker' ); ?></th>
					<td>
						<label><input name="sf_open_to_work" type="checkbox" value="1" <?php checked( (int) get_option( 'sf_open_to_work', 1 ), 1 ); ?>> <?php esc_html_e( 'Show the "open to work" badges and availability cards', 'siteflicker' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Page cache', 'siteflicker' ); ?></th>
					<td>
						<label><input name="sf_page_cache" type="checkbox" value="1" <?php checked( (int) get_option( 'sf_page_cache', 0 ), 1 ); ?>> <?php esc_html_e( 'Save finished pages so visitors get them faster', 'siteflicker' ); ?></label>
						<p class="description"><?php esc_html_e( 'Clears itself whenever you change anything. It needs these lines at the very top of .htaccess, above "# BEGIN WordPress":', 'siteflicker' ); ?></p>
						<textarea class="large-text code" rows="5" readonly onclick="this.select()"><?php echo esc_textarea( sf_cache_rules() ); ?></textarea>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
