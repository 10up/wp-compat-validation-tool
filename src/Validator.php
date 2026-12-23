<?php
namespace WP_Compat_Validation_Tool;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Validator {
	/**
	 * Array of checks.
	 *
	 * @var array
	 */
	private $checklist = array();

	/**
	 * Array of failed checks.
	 *
	 * Each item holds the name of the checklist item that failed and the version
	 * it was compared against. The error messages are built from these when the
	 * notice is rendered: the checks run while plugins are loading, which is too
	 * early to load translations.
	 *
	 * @var array[]
	 */
	private $failed_checks = array();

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
						$this->failed_checks[] = array(
							'check' => $item_name,
							'value' => $item_details['value'],
						);
					}
					break;

				case 'php_max_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( phpversion(), $item_details['value'], '>' ) ) {
						$this->failed_checks[] = array(
							'check' => $item_name,
							'value' => $item_details['value'],
						);
					}
					break;

				case 'wp_min_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( $this->wp_get_wp_version(), $item_details['value'], '<' ) ) {
						$this->failed_checks[] = array(
							'check' => $item_name,
							'value' => $item_details['value'],
						);
					}
					break;

				case 'wp_max_required_version':
					if ( ! empty( $item_details['value'] ) && version_compare( $this->wp_get_wp_version(), $item_details['value'], '>' ) ) {
						$this->failed_checks[] = array(
							'check' => $item_name,
							'value' => $item_details['value'],
						);
					}
					break;

				default:
					break;
			}
		}

		if ( ! empty( $this->failed_checks ) ) {
			add_action( 'admin_notices', array( $this, 'render_php_compat_error' ) );
			return false;
		}

		return true;
	}

	/**
	 * Returns the error messages for the failed checks.
	 *
	 * Called when the notice is rendered, so the messages are translated after
	 * the `init` action.
	 *
	 * @return string[]
	 */
	private function get_error_messages() {
		$messages = array();

		foreach ( $this->failed_checks as $failed_check ) {
			switch ( $failed_check['check'] ) {
				case 'php_min_required_version':
					// translators: %s: PHP version
					$messages[] = sprintf( __( 'The minimum PHP version required is %s', 'wp-compat-validation-tool' ), $failed_check['value'] );
					break;

				case 'php_max_required_version':
					// translators: %s: PHP version
					$messages[] = sprintf( __( 'The maximum PHP version supported is %s', 'wp-compat-validation-tool' ), $failed_check['value'] );
					break;

				case 'wp_min_required_version':
					// translators: %s: WordPress version
					$messages[] = sprintf( __( 'The minimum WordPress version required is %s', 'wp-compat-validation-tool' ), $failed_check['value'] );
					break;

				case 'wp_max_required_version':
					// translators: %s: WordPress version
					$messages[] = sprintf( __( 'The maximum WordPress version supported is %s', 'wp-compat-validation-tool' ), $failed_check['value'] );
					break;

				default:
					break;
			}
		}

		return $messages;
	}

	/**
	 * Renders the error messages as notice.
	 */
	public function render_php_compat_error() {
		$messages = $this->get_error_messages();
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
			<?php if ( count( $messages ) > 1 ) : ?>
				<ul>
					<?php foreach ( $messages as $message ) : ?>
						<li><?php echo esc_html( $message ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php elseif ( 1 === count( $messages ) ): ?>
				<p>
					<?php echo esc_html( $messages[0] ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}
}
