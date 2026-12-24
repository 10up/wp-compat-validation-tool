<?php
namespace WP_Compat_Validation_Tool;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * This file can be included more than once in a request. A plugin's Composer
 * autoloader can map the original namespace to a copy the plugin has already
 * loaded, and copies whose namespace was not replaced share one class name.
 * Only the first include declares the class.
 *
 * The class has to stay inside this condition. Returning early from the file
 * instead causes a fatal error when opcache has already cached another copy.
 */
if ( ! class_exists( __NAMESPACE__ . '\Validator', false ) ) {

class Validator {
	/**
	 * Array of checks.
	 *
	 * @var array
	 */
	private $checklist = array();

	/**
	 * Array of error messages
	 *
	 * @var string[]
	 */
	private $messages = array();

	/**
	 * Constructor function.
	 */
	public function __construct() {
		$this->checklist = array(
			'plugin_name'              => array(
				'value'    => '',
				'required' => true,
			),
			'php_min_required_version' => array(
				'value'    => '',
				'required' => false,
			),
			'php_max_required_version' => array(
				'value'    => '',
				'required' => false,
			),
			'wp_min_required_version' => array(
				'value'    => '',
				'required' => false,
			),
			'wp_max_required_version' => array(
				'value'    => '',
				'required' => false,
			),
		);
	}

	/**
	 * Sets the plugin name.
	 *
	 * @param string $value Plugin name.
	 * @return Validator
	 */
	public function set_plugin_name( $value = '' ) {
		$this->checklist['plugin_name']['value'] = $value;

		return $this;
	}

	/**
	 * Sets the minimum PHP version supported by a plugin.
	 *
	 * @param string $value Minimum PHP version.
	 * @return Validator
	 */
	public function set_php_min_required_version( $value = '' ) {
		$this->checklist['php_min_required_version']['value'] = $value;

		return $this;
	}

	/**
	 * Sets the maximum PHP version supported by a plugin.
	 *
	 * @param string $value Maximum PHP version.
	 * @return Validator
	 */
	public function set_php_max_required_version( $value = '' ) {
		$this->checklist['php_max_required_version']['value'] = $value;

		return $this;
	}

	/**
	 * Sets the minimum WordPress version supported by a plugin.
	 *
	 * @param string $value Minimum WordPress version.
	 * @return Validator
	 */
	public function set_wordpress_min_required_version( $value = '' ) {
		$this->checklist['wp_min_required_version']['value'] = $value;

		return $this;
	}

	/**
	 * Sets the maximum WordPress version supported by a plugin.
	 *
	 * @param string $value Maximum WordPress version.
	 * @return Validator
	 */
	public function set_wordpress_max_required_version( $value = '' ) {
		$this->checklist['wp_max_required_version']['value'] = $value;

		return $this;
	}

	/**
	 * Returns the current WordPress version.
	 *
	 * Returns an unmodified value of `$wp_version`. Some plugins modify the global
	 * in an attempt to improve security through obscurity. This practice can cause
	 * errors in WordPress, so the ability to get an unmodified version is needed.
	 *
	 * Ports the WordPress function `wp_get_wp_version()` available in WordPress 6.7.0 and later.
	 *
	 * @return string The current WordPress version.
	 */
	public function wp_get_wp_version() {
		static $wp_version;

		if ( ! isset( $wp_version ) ) {
			require ABSPATH . WPINC . '/version.php';
		}

		return $wp_version;
	}

	/**
	 * Returns true if the plugin meets all compatibility checks, false otherwise.
	 *
	 * @return boolean
	 */
	public function is_plugin_compatible() {
		foreach ( $this->checklist as $item_name => $item_details ) {
			if ( $item_details['required'] && empty( $item_details['value'] ) ) {
				return false;
			}

			switch ( $item_name ) {
				case 'php_min_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( phpversion(), $item_details['value'], '<' ) ) {
						// translators: %s: PHP version
						$this->messages[] = sprintf( __( 'The minimum PHP version required is %s', 'wp-compat-validation-tool' ), $item_details['value'] );
					}
					break;

				case 'php_max_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( phpversion(), $item_details['value'], '>' ) ) {
						// translators: %s: PHP version
						$this->messages[] = sprintf( __( 'The maximum PHP version supported is %s', 'wp-compat-validation-tool' ), $item_details['value'] );
					}
					break;

				case 'wp_min_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( $this->wp_get_wp_version(), $item_details['value'], '<' ) ) {
						// translators: %s: WordPress version
						$this->messages[] = sprintf( __( 'The minimum WordPress version required is %s', 'wp-compat-validation-tool' ), $item_details['value'] );
					}
					break;

				case 'wp_max_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( $this->wp_get_wp_version(), $item_details['value'], '>' ) ) {
						// translators: %s: WordPress version
						$this->messages[] = sprintf( __( 'The maximum WordPress version supported is %s', 'wp-compat-validation-tool' ), $item_details['value'] );
					}
					break;

				default:
					break;
			}
		}

		if ( ! empty( $this->messages ) ) {
			add_action( 'admin_notices', array( $this, 'render_php_compat_error' ) );
			return false;
		}

		return true;
	}

	/**
	 * Renders the error messages as notice.
	 */
	public function render_php_compat_error() {
		?>
		<div class="notice notice-error">
			<p>
				<strong>
					<?php
						// translators: %s: Plugin name
						printf( esc_html__( '%s error:', 'wp-compat-validation-tool' ), esc_html( $this->checklist['plugin_name']['value'] ) );
					?>
				</strong>
			</p>
			<?php if ( count( $this->messages ) > 1 ) : ?>
				<ul>
					<?php foreach ( $this->messages as $message ) : ?>
						<li><?php echo esc_html( $message ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ( 1 === count( $this->messages ) ): ?>
				<p>
					<?php echo esc_html( $this->messages[0] ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}
}

} // End of the class_exists() check.
