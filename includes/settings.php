<?php
/**
 * Settings: defaults, sanitizing, the admin page and the one-time import.
 *
 * @package HoverPinButton
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings.
 *
 * @return array
 */
function hvrpb_defaults() {
	return array(
		'position'    => 'top-left',
		'margin'      => 12,
		'label'       => 'Save',
		'color'       => '#e60023',
		'shape'       => 'pill',
		'selector'    => '.entry-content img, .wp-block-post-content img',
		'exclude'     => 'nopin, wp-smiley, avatar, custom-logo',
		'min_width'   => 200,
		'min_height'  => 200,
		'description' => 'alt',
		'touch'       => 'show',
		'show_on'     => array( 'front', 'home', 'single', 'page', 'archive', 'search' ),
	);
}

/**
 * Current settings merged over defaults.
 *
 * @return array
 */
function hvrpb_settings() {
	$saved = get_option( HVRPB_OPTION, array() );
	return array_merge( hvrpb_defaults(), is_array( $saved ) ? $saved : array() );
}

/**
 * Choices for the select fields.
 *
 * @return array
 */
function hvrpb_choices() {
	return array(
		'position'    => array(
			'top-left'     => __( 'Top left', 'hover-pin-button' ),
			'top-right'    => __( 'Top right', 'hover-pin-button' ),
			'bottom-left'  => __( 'Bottom left', 'hover-pin-button' ),
			'bottom-right' => __( 'Bottom right', 'hover-pin-button' ),
			'center'       => __( 'Center', 'hover-pin-button' ),
		),
		'shape'       => array(
			'pill'  => __( 'Pill with label', 'hover-pin-button' ),
			'round' => __( 'Round icon only', 'hover-pin-button' ),
		),
		'description' => array(
			'alt'        => __( 'Image alt text, then title, then post title', 'hover-pin-button' ),
			'title'      => __( 'Image title, then alt text, then post title', 'hover-pin-button' ),
			'post_title' => __( 'Always the post title', 'hover-pin-button' ),
		),
		'touch'       => array(
			'show' => __( 'Show the button on every matching image', 'hover-pin-button' ),
			'off'  => __( 'Hide on touch screens', 'hover-pin-button' ),
		),
		'show_on'     => array(
			'front'   => __( 'Front page', 'hover-pin-button' ),
			'home'    => __( 'Blog index', 'hover-pin-button' ),
			'single'  => __( 'Posts', 'hover-pin-button' ),
			'page'    => __( 'Pages', 'hover-pin-button' ),
			'archive' => __( 'Archives', 'hover-pin-button' ),
			'search'  => __( 'Search results', 'hover-pin-button' ),
		),
	);
}

/**
 * Sanitize the settings array.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function hvrpb_sanitize( $input ) {
	$input   = is_array( $input ) ? $input : array();
	$d       = hvrpb_defaults();
	$choices = hvrpb_choices();
	$out     = $d;

	foreach ( array( 'position', 'shape', 'description', 'touch' ) as $key ) {
		if ( isset( $input[ $key ] ) && isset( $choices[ $key ][ $input[ $key ] ] ) ) {
			$out[ $key ] = $input[ $key ];
		}
	}
	foreach ( array( 'margin', 'min_width', 'min_height' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			$out[ $key ] = min( 4000, absint( $input[ $key ] ) );
		}
	}
	foreach ( array( 'label', 'selector', 'exclude' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			// Selectors may contain ">" so sanitize_text_field (which encodes "<") is safe here.
			$out[ $key ] = sanitize_text_field( $input[ $key ] );
		}
	}
	if ( '' === $out['label'] ) {
		$out['label'] = $d['label'];
	}
	if ( '' === $out['selector'] ) {
		$out['selector'] = $d['selector'];
	}
	if ( isset( $input['color'] ) && sanitize_hex_color( $input['color'] ) ) {
		$out['color'] = sanitize_hex_color( $input['color'] );
	}
	$show           = isset( $input['show_on'] ) && is_array( $input['show_on'] ) ? $input['show_on'] : array();
	$out['show_on'] = array_values( array_intersect( array_keys( $choices['show_on'] ), $show ) );

	return $out;
}

/**
 * Map the settings of "jQuery Pin It Button for Images" onto ours.
 *
 * @param array $selection Its jpibfi_selection_options.
 * @param array $visual    Its jpibfi_visual_options.
 * @return array
 */
function hvrpb_map_legacy( array $selection, array $visual ) {
	$out = hvrpb_defaults();

	$position = isset( $visual['button_position'] ) ? (string) $visual['button_position'] : '';
	if ( 'middle' === $position ) {
		$position = 'center';
	}
	$out['position'] = $position;

	if ( isset( $visual['button_margin_top'] ) ) {
		$out['margin'] = $visual['button_margin_top'];
	}
	if ( ! empty( $selection['min_image_width'] ) ) {
		$out['min_width'] = $selection['min_image_width'];
	}
	if ( ! empty( $selection['min_image_height'] ) ) {
		$out['min_height'] = $selection['min_image_height'];
	}
	if ( ! empty( $selection['disabled_classes'] ) ) {
		$classes        = array_filter( array_map( 'trim', explode( ';', $selection['disabled_classes'] . ';avatar;custom-logo' ) ) );
		$out['exclude'] = implode( ', ', array_unique( $classes ) );
	}
	if ( ! empty( $selection['show_on'] ) ) {
		preg_match_all( '/\[(\w+)\]/', (string) $selection['show_on'], $m );
		$out['show_on'] = array_map(
			static function ( $v ) {
				return 'category' === $v ? 'archive' : $v;
			},
			$m[1]
		);
	}
	return hvrpb_sanitize( $out );
}

/**
 * On activation, carry over settings from the older plugin if we have none yet.
 */
function hvrpb_activate() {
	if ( false !== get_option( HVRPB_OPTION ) ) {
		return;
	}
	$selection = get_option( 'jpibfi_selection_options' );
	$visual    = get_option( 'jpibfi_visual_options' );
	if ( is_array( $selection ) || is_array( $visual ) ) {
		add_option( HVRPB_OPTION, hvrpb_map_legacy( (array) $selection, (array) $visual ) );
	}
}

add_action(
	'admin_init',
	static function () {
		register_setting(
			'hvrpb',
			HVRPB_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'hvrpb_sanitize',
				'default'           => hvrpb_defaults(),
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_options_page(
			__( 'Hover Pin Button', 'hover-pin-button' ),
			__( 'Hover Pin Button', 'hover-pin-button' ),
			'manage_options',
			'hover-pin-button',
			'hvrpb_render_page'
		);
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( HVRPB_FILE ),
	static function ( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=hover-pin-button' ) ), esc_html__( 'Settings', 'hover-pin-button' ) )
		);
		return $links;
	}
);

/**
 * Print the settings page.
 */
function hvrpb_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s       = hvrpb_settings();
	$choices = hvrpb_choices();
	$name    = HVRPB_OPTION;
	$select  = static function ( $key, $label ) use ( $s, $choices, $name ) {
		printf( '<tr><th scope="row"><label for="hvrpb-%1$s">%2$s</label></th><td><select id="hvrpb-%1$s" name="%3$s[%1$s]">', esc_attr( $key ), esc_html( $label ), esc_attr( $name ) );
		foreach ( $choices[ $key ] as $value => $text ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $s[ $key ], $value, false ), esc_html( $text ) );
		}
		echo '</select></td></tr>';
	};
	$input   = static function ( $key, $label, $type, $help = '' ) use ( $s, $name ) {
		$class = 'number' === $type ? 'small-text' : ( 'color' === $type ? '' : 'large-text' );
		printf(
			'<tr><th scope="row"><label for="hvrpb-%1$s">%2$s</label></th><td><input type="%3$s" id="hvrpb-%1$s" name="%4$s[%1$s]" value="%5$s" class="%6$s">',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $type ),
			esc_attr( $name ),
			esc_attr( $s[ $key ] ),
			esc_attr( $class )
		);
		if ( $help ) {
			printf( '<p class="description">%s</p>', esc_html( $help ) );
		}
		echo '</td></tr>';
	};
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hover Pin Button', 'hover-pin-button' ); ?></h1>
		<form action="options.php" method="post" style="max-width:760px">
			<?php settings_fields( 'hvrpb' ); ?>
			<h2><?php esc_html_e( 'Button', 'hover-pin-button' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$select( 'shape', __( 'Style', 'hover-pin-button' ) );
				$input( 'label', __( 'Label', 'hover-pin-button' ), 'text' );
				$input( 'color', __( 'Color', 'hover-pin-button' ), 'color' );
				$select( 'position', __( 'Position', 'hover-pin-button' ) );
				$input( 'margin', __( 'Distance from edge (px)', 'hover-pin-button' ), 'number' );
				$select( 'touch', __( 'Touch screens', 'hover-pin-button' ) );
				?>
			</table>
			<h2><?php esc_html_e( 'Images', 'hover-pin-button' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$input( 'selector', __( 'Image selector (CSS)', 'hover-pin-button' ), 'text', __( 'Which images get the button. If your theme uses other class names, adjust this.', 'hover-pin-button' ) );
				$input( 'exclude', __( 'Skip these classes', 'hover-pin-button' ), 'text', __( 'Comma separated. Applies to the image or any element around it.', 'hover-pin-button' ) );
				$input( 'min_width', __( 'Minimum width (px)', 'hover-pin-button' ), 'number' );
				$input( 'min_height', __( 'Minimum height (px)', 'hover-pin-button' ), 'number' );
				$select( 'description', __( 'Description source', 'hover-pin-button' ) );
				?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show on', 'hover-pin-button' ); ?></th>
					<td><fieldset>
						<?php
						foreach ( $choices['show_on'] as $value => $text ) {
							printf(
								'<label><input type="checkbox" name="%s[show_on][]" value="%s"%s> %s</label><br>',
								esc_attr( $name ),
								esc_attr( $value ),
								checked( in_array( $value, $s['show_on'], true ), true, false ),
								esc_html( $text )
							);
						}
						?>
					</fieldset></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<?php if ( ! defined( 'HVRPBPRO_VERSION' ) ) : ?>
			<p>
				<?php esc_html_e( 'Want a separate tall image and its own description for each picture? See the optional add-on:', 'hover-pin-button' ); ?>
				<a href="https://saarinen7.gumroad.com/l/hover-pin-pro" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Hover Pin Button Pro', 'hover-pin-button' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
	<?php
}
