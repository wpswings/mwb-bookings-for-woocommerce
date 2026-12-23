<?php
/**
 * The common functionality of the plugin.
 *
 * @link       https://wpswings.com/
 * @since      1.0.0
 *
 * @package    Mwb_Bookings_For_Woocommerce
 * @subpackage Mwb_Bookings_For_Woocommerce/common
 */

/**
 * The common functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the common stylesheet and JavaScript.
 * namespace mwb_bookings_for_woocommerce_common.
 *
 * @package    Mwb_Bookings_For_Woocommerce
 * @subpackage Mwb_Bookings_For_Woocommerce/common
 */
class Mwb_Bookings_For_Woocommerce_Common {
	/**
	 * The ID of this plugin.
	 *
	 * @var   string    $plugin_name    The ID of this plugin.
	 * @since 2.0.0
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    2.0.0
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * When true, the direct-add block filter lets the handler's programmatic add_to_cart through.
	 *
	 * @var bool
	 */
	private static $bypass_cart_validation = false;

	/**
	 * Allow or restore the direct-add block filter.
	 *
	 * @param bool $bypass True to bypass, false to restore.
	 */
	public static function set_bypass_cart_validation( $bypass ) {
		self::$bypass_cart_validation = (bool) $bypass;
	}

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since 2.0.0
	 * @param string $plugin_name       The name of the plugin.
	 * @param string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the common side of the site.
	 *
	 * @since 2.0.0
	 */
	public function mbfw_common_enqueue_styles() {
		wp_enqueue_style( $this->plugin_name . 'common', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'common/css/mwb-bookings-for-woocommerce-common.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'mwb-mbfw-common-custom-css', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'common/css/mwb-common.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'mwb-mbfw-time-picker-css', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/user-friendly-time-picker/dist/css/timepicker.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'jquery-ui', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/jquery-ui-css/jquery-ui.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'datetime-picker-css', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/datetimepicker-master/build/jquery.datetimepicker.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( 'mwb-bfwp-multi-date-picker-css', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/multiple-datepicker/jquery-ui.multidatespicker.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the common side of the site.
	 *
	 * @since 2.0.0
	 */
	public function mbfw_common_enqueue_scripts() {
		wp_register_script( $this->plugin_name . 'common', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'common/js/mwb-bookings-for-woocommerce-common.js', array( 'jquery' ), $this->version, false );
		wp_localize_script( $this->plugin_name . 'common', 'mbfw_common_param', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ) ) );
		wp_enqueue_script( $this->plugin_name . 'common' );
		wp_enqueue_script( 'mwb-mbfw-common-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'common/js/mwb-common.js', array(), $this->version, true );
		// database error connection issue fixed.
		$is_single_cal = '';
		if ( is_single() ) {
			global $post;
			$booking_type = wps_booking_get_meta_data( $post->ID, 'wps_mbfw_booking_type', true );
			if ( 'single_cal' == $booking_type ) {

				$is_single_cal = 'yes';
			}
		}
		wp_localize_script(
			'mwb-mbfw-common-js',
			'mwb_mbfw_common_obj',
			array(
				'ajax_url'             => admin_url( 'admin-ajax.php' ),
				'nonce'                => wp_create_nonce( 'mbfw_common_nonce' ),
				'minDate'              => current_time( 'd-m-Y H:m' ),
				'minTime'              => current_time( 'H:m' ),
				'maxTime'              => gmdate( 'd/m/Y', strtotime( current_time( 'mysql' ) . '+1 days' ) ) . '00:00',
				'date_time_format'     => __( 'Please choose the dates from calendar with correct format, wrong format can not be entered', 'mwb-bookings-for-woocommerce' ),
				'date_format'          => get_option( 'date_format' ),
				'is_single_cal'        => $is_single_cal,
				'cancel_booking_order' => __( 'Are you sure to cancel Booking order?', 'mwb-bookings-for-woocommerce' ),
				'holiday_alert'        => __( 'It looks like some dates are not available in between the dates choosen by you! , please select available dates!', 'mwb-bookings-for-woocommerce' ),
			)
		);

		if ( is_admin() ) {

			$screen = get_current_screen();

			if ( isset( $screen->id ) && 'toplevel_page_theme-general-settings' !== $screen->id && 'page' !== $screen->id ) {

				wp_enqueue_script( 'jquery-ui-datepicker' );
				if ( 'wp-swings_page_mwb_bookings_for_woocommerce_menu' == $screen->id ) {
					wp_enqueue_script( 'mwb-mbfw-time-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/user-friendly-time-picker/dist/js/timepicker.min.js', array( 'jquery' ), $this->version, true );
				}
				wp_enqueue_script( 'moment' );
				wp_enqueue_script( 'datetime-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/datetimepicker-master/build/jquery.datetimepicker.full.js', array( 'jquery', 'moment', 'wp-date' ), $this->version, true );
				wp_enqueue_script( 'jquery-ui-core' );
				wp_enqueue_script( 'mwb-bfwp-multi-date-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/multiple-datepicker/jquery-ui.multidatespicker.js', array( 'jquery-ui-core', 'jquery', 'jquery-ui-datepicker' ), time(), true );
			}
		} else {
			wp_enqueue_script( 'jquery-ui-datepicker' );
				wp_enqueue_script( 'mwb-mbfw-time-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/user-friendly-time-picker/dist/js/timepicker.min.js', array( 'jquery' ), $this->version, true );
				wp_enqueue_script( 'moment' );
				wp_enqueue_script( 'datetime-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/datetimepicker-master/build/jquery.datetimepicker.full.js', array( 'jquery', 'moment', 'wp-date' ), $this->version, true );
				wp_enqueue_script( 'jquery-ui-core' );
				wp_enqueue_script( 'mwb-bfwp-multi-date-picker-js', MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL . 'package/lib/multiple-datepicker/jquery-ui.multidatespicker.js', array( 'jquery-ui-core', 'jquery', 'jquery-ui-datepicker' ), time(), true );
		}
		$asset_file = include MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_PATH . 'build/index.asset.php';

		wp_enqueue_script(
			'mwb-bookings-build',
			MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL.'build/index.js',
			$asset_file['dependencies'],
			$asset_file['version'],
			true
		);

		// 🔹 Get WooCommerce order statuses.
		$order_statuses = wc_get_order_statuses();

		// 🔹 Localize data for React.
		wp_localize_script(
			'mwb-bookings-build', // MUST match enqueue handle.
			'wpsBfwData',         // JS global variable.
			[
				'orderStatuses' => $order_statuses,
				'shopPageUrl'   => get_permalink( wc_get_page_id( 'shop' ) ),
				'nobookingmsg'  => __( 'Looks Like you have no bookings yet.', 'mwb-bookings-for-woocommerce' ),
				'dashboardMsgl1'     => __( 'Manage your bookings effortlessly.','mwb-bookings-for-woocommerce' ),
				'dashboardMsgl2' => __('View, Cancel or Add your bookings to Google calendar with ease.', 'mwb-bookings-for-woocommerce' ),
				'noBookingFilterMsg' => __( 'No order found with the following status.', 'mwb-bookings-for-woocommerce' ),
				'addToCalendarText' => __( 'Add to Google Calendar', 'mwb-bookings-for-woocommerce' ),
				'viewOrderText' => __( 'View Order', 'mwb-bookings-for-woocommerce' ),
				'cancelBookingText' => __( 'Cancel Booking', 'mwb-bookings-for-woocommerce' ),
				'orderIdText' => __( 'Order ID', 'mwb-bookings-for-woocommerce' ),
				'statusText' => __( 'Status', 'mwb-bookings-for-woocommerce' ),
				'paymentMethodText' => __( 'Payment Method', 'mwb-bookings-for-woocommerce' ),
				'bookNowText' => __( 'Book now', 'mwb-bookings-for-woocommerce' ),
				'loadMoreText' => __( 'Load more', 'mwb-bookings-for-woocommerce' ),
				'listText' => __( 'List', 'mwb-bookings-for-woocommerce' ),
				'gridText' => __( 'Grid', 'mwb-bookings-for-woocommerce' ),
				'allOrdersText' => __( 'All orders', 'mwb-bookings-for-woocommerce' ),
				
			]
		);

		if ( file_exists( plugin_dir_path( __FILE__ ) . 'build/index.css' ) ) {
			wp_enqueue_style(
				'mwb-bookings-style',
				MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_URL.'build/index.css',
				[],
				$asset_file['version']
			);
		}
	}

	/**
	 * Registering custom taxonomy for mwb_booking product type.
	 *
	 * @return void
	 */
	public function mbfw_custom_taxonomy_for_products() {
		$labels = array(
			'name'          => __( 'Additional Costs', 'mwb-bookings-for-woocommerce' ),
			'singular_name' => __( 'Booking Costs', 'mwb-bookings-for-woocommerce' ),
			'search_items'  => __( 'Search Booking Cost', 'mwb-bookings-for-woocommerce' ),
			'all_items'     => __( 'All Booking Costs', 'mwb-bookings-for-woocommerce' ),
			'view_item'     => __( 'View Booking Cost', 'mwb-bookings-for-woocommerce' ),
			'edit_item'     => __( 'Edit Booking Cost', 'mwb-bookings-for-woocommerce' ),
			'update_item'   => __( 'Update Booking Cost', 'mwb-bookings-for-woocommerce' ),
			'add_new_item'  => __( 'Add New Booking Cost', 'mwb-bookings-for-woocommerce' ),
			'new_item_name' => __( 'New Booking Cost Name', 'mwb-bookings-for-woocommerce' ),
			'not_found'     => __( 'No Booking Cost Found', 'mwb-bookings-for-woocommerce' ),
			'back_to_items' => __( 'Back to Booking Costs', 'mwb-bookings-for-woocommerce' ),
			'menu_name'     => __( 'Booking Costs', 'mwb-bookings-for-woocommerce' ),
		);

		$args = array(
			'labels'            => $labels,
			'description'       => __( 'This setting tab allows you to create different types of additional booking costs for your booking products i.e. the part of your booking product’s additional resources or addons.', 'mwb-bookings-for-woocommerce' ),
			'public'            => true,
			'show_ui'           => true,
			'query_var'         => true,
			'show_in_menu'      => false,
			'show_in_nav_menus' => false,
			'show_admin_column' => false,
			'menu_position'     => 10,
			'rewrite'           => array( 'slug' => 'mwb_booking_cost' ),
			'show_in_rest'      => true,
		);
		register_taxonomy( 'mwb_booking_cost', 'product', $args );
		$labels = array(
			'name'          => __( 'Additional Services', 'mwb-bookings-for-woocommerce' ),
			'singular_name' => __( 'Booking Services', 'mwb-bookings-for-woocommerce' ),
			'search_items'  => __( 'Search Booking Service', 'mwb-bookings-for-woocommerce' ),
			'all_items'     => __( 'All Booking Services', 'mwb-bookings-for-woocommerce' ),
			'view_item'     => __( 'View Booking Service', 'mwb-bookings-for-woocommerce' ),
			'edit_item'     => __( 'Edit Booking Service', 'mwb-bookings-for-woocommerce' ),
			'update_item'   => __( 'Update Booking Service', 'mwb-bookings-for-woocommerce' ),
			'add_new_item'  => __( 'Add New Booking Service', 'mwb-bookings-for-woocommerce' ),
			'new_item_name' => __( 'New Booking Service Name', 'mwb-bookings-for-woocommerce' ),
			'not_found'     => __( 'No Booking Service Found', 'mwb-bookings-for-woocommerce' ),
			'back_to_items' => __( 'Back to Booking Services', 'mwb-bookings-for-woocommerce' ),
			'menu_name'     => __( 'Booking Services', 'mwb-bookings-for-woocommerce' ),
		);

		$args = array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => false,
			'show_in_nav_menus' => false,
			'show_admin_column' => false,
			'menu_position'     => 10,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'mwb_booking_service' ),
			'show_in_rest'      => true,
		);
		register_taxonomy( 'mwb_booking_service', 'product', $args );
	}

	/**
	 * Registering custom product type.
	 *
	 * @return void
	 */
	public function mbfw_registering_custom_product_type() {
		require_once MWB_BOOKINGS_FOR_WOOCOMMERCE_DIR_PATH . 'includes/class-wc-product-mwb-booking.php';
	}

	/**
	 * Cost taxonomy description.
	 *
	 * @return void
	 */
	public function mbfw_booking_cost_add_description() {
		echo wp_kses(
			wpautop( __( 'This setting tab allows you to create different types of additional booking costs for your booking products i.e. the part of your booking product’s additional resources or addons.', 'mwb-bookings-for-woocommerce' ) ),
			array( 'span' => array() )
		);
	}

	/**
	 * Service taxonomy description.
	 *
	 * @return void
	 */
	public function mbfw_booking_services_add_description() {
		echo wp_kses(
			wpautop( __( 'This setting tab allows you to create different types of additional booking services for your booking products i.e. the part of your booking product’s additional resources or addons.', 'mwb-bookings-for-woocommerce' ) ),
			array( 'span' => array() )
		);
	}

	/**
	 * Adding Bookings menu on admin bar.
	 *
	 * @param object $admin_bar object to add custom menu items.
	 * @return void
	 */
	public function mbfw_add_admin_menu_custom_tab( $admin_bar ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$order_count   = count(
			wc_get_orders(
				array(
					'status'   => array( 'wc-processing', 'wc-on-hold', 'wc-pending' ),
					'return'   => 'ids',
					'limit'    => -1,
					'meta_key' => 'mwb_order_type', // phpcs:ignore WordPress
					'meta_val' => 'booking',
				)
			)
		);
		$booking_title = _n( 'Booking', 'Bookings', $order_count, 'mwb-bookings-for-woocommerce' );
		$admin_bar->add_menu(
			array(
				'id'     => 'mwb-mbfw-custom-admin-menu-bookings',
				'parent' => null,
				'group'  => null,
				'title'  => sprintf(
					/* translators: 1- Booking text, 2- Booking count, 3- Booking count, 4- Booking text for screeen readers. */
					'<span class="mwb-admin-bar-booking-icon">%1$s</span>
					<span class="mwb-mbfw-booking-count">%2$s</span>
					<span class="screen-reader-text">%3$s %4$s</span>',
					$booking_title,
					$order_count,
					$order_count,
					$booking_title
				),
				'href'   => admin_url( 'edit.php?post_status=all&post_type=shop_order&filter_booking=booking&filter_action=Filter' ),
				'meta'   => array(
					'title' => __( 'List All Bookings', 'mwb-bookings-for-woocommerce' ),
				),
			)
		);
	}

	/**
	 * Resolve the server-side price of a global calendar booking.
	 *
	 * The price is derived only from the calendar's stored configuration and the
	 * validated booking dates; nothing from the request is trusted as a price.
	 *
	 * @param int    $calendar_id  Global booking calendar post ID.
	 * @param string $booking_date Comma separated list of Y-m-d dates.
	 * @return array|false Array with 'dates' and 'price' keys, or false if the calendar or dates are invalid.
	 */
	public static function mwb_mbfw_get_global_calendar_booking_price( $calendar_id, $booking_date ) {
		$calendar_id = absint( $calendar_id );
		if ( ! $calendar_id || 'wps_global_booking' !== get_post_type( $calendar_id ) || 'publish' !== get_post_status( $calendar_id ) ) {
			return false;
		}

		$dates = array_unique( array_filter( array_map( 'trim', explode( ',', (string) $booking_date ) ) ) );
		if ( empty( $dates ) ) {
			return false;
		}
		foreach ( $dates as $date ) {
			$parsed = DateTime::createFromFormat( '!Y-m-d', $date );
			if ( ! $parsed || $parsed->format( 'Y-m-d' ) !== $date ) {
				return false;
			}
		}

		$price_meta = get_post_meta( $calendar_id, '_booking_default_price', true );
		if ( '' === $price_meta ) {
			// Price not configured for this calendar; reject to prevent free bookings of unconfigured services.
			return false;
		}
		$price_per_day = (float) $price_meta;

		return array(
			'dates' => array_values( $dates ),
			'price' => max( 0, $price_per_day ) * count( $dates ),
		);
	}

	/**
	 * Check whether a product is the private global calendar booking product.
	 *
	 * @param int $product_id Product ID.
	 * @return bool
	 */
	public static function mwb_mbfw_is_global_calendar_product( $product_id ) {
		return 'yes' === get_post_meta( $product_id, '_is_calendar_booking_product', true );
	}

	/**
	 * Block the global calendar product from being added through the regular add-to-cart flow.
	 *
	 * It may only enter the cart through the validated calendar booking handler.
	 *
	 * @param bool $passed     Whether validation passed.
	 * @param int  $product_id Product ID.
	 * @return bool
	 */
	public function mwb_mbfw_block_direct_global_calendar_add_to_cart( $passed, $product_id ) {
		if ( self::$bypass_cart_validation ) {
			return $passed;
		}
		if ( self::mwb_mbfw_is_global_calendar_product( $product_id ) ) {
			wc_add_notice( __( 'Please book this service from its booking calendar.', 'mwb-bookings-for-woocommerce' ), 'error' );
			return false;
		}
		return $passed;
	}

	/**
	 * Set the price of global calendar bookings in the cart from server-side data.
	 *
	 * Items that do not resolve to a valid booking calendar and dates are removed.
	 *
	 * @param WC_Cart $cart_object Cart object.
	 * @return void
	 */
	public function mwb_mbfw_enforce_global_calendar_cart_price( $cart_object ) {
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}
		foreach ( $cart_object->get_cart() as $cart_item_key => $cart ) {
			if ( ! self::mwb_mbfw_is_global_calendar_product( $cart['product_id'] ) ) {
				continue;
			}
			$resolved = self::mwb_mbfw_get_global_calendar_booking_price(
				isset( $cart['calendar_id'] ) ? $cart['calendar_id'] : 0,
				isset( $cart['booking_date'] ) ? $cart['booking_date'] : ''
			);
			if ( false === $resolved ) {
				$cart_object->remove_cart_item( $cart_item_key );
				continue;
			}
			$cart['data']->set_price( $resolved['price'] );
		}
	}

	/**
	 * Showing extra charges on cart listing total(calculate total on cart page).
	 *
	 * @param object $cart_object cart object.
	 * @return void
	 */
	public function mwb_mbfw_show_extra_charges_in_total( $cart_object ) {
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}
		if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 ) {
			return;
		}
		$unit      = 0;
		$cart_data = $cart_object->get_cart();
		foreach ( $cart_data as $cart ) {
			if ( 'mwb_booking' === $cart['data']->get_type() && isset( $cart['mwb_mbfw_booking_values'] ) ) {
				$new_price        = (float) $cart['data']->get_price();
				$base_price       = 0;
				$product_id       = $cart['data']->get_id();
				$custom_cart_data = wps_mbfw_get_booking_values_for_price( $cart['mwb_mbfw_booking_values'] );
				$people_number    = isset( $custom_cart_data['people_number'] ) && ( $custom_cart_data['people_number'] > 0 ) ? (int) $custom_cart_data['people_number'] : 1;
				$hide_base_cost   = wps_booking_get_meta_data( $cart['product_id'], 'mwb_mbfw_booking_base_cost_hide', true );
				$hide_general_cost = wps_booking_get_meta_data( $cart['product_id'], 'mwb_mbfw_booking_general_cost_hide', true );

				$booking_type      = wps_booking_get_meta_data( $product_id, 'wps_mbfw_booking_type', true );
				$booking_dates     = array_key_exists( 'single_cal_booking_dates', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['single_cal_booking_dates'] ) ) : '';
				$wps_general_price = '';

				if ( 'single_cal' === $booking_type ) {

					if ( 'day' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {
						$booking_dates = explode( ' | ', $booking_dates );

						$unit = count( $booking_dates );

						$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_day_single', $new_price, $cart['product_id'], $booking_dates, $unit );
					} else {
						if ( ! empty( $booking_dates ) ) {
							$booking_dates = explode( ' ', $booking_dates );
						}

						$date_time_from = array_key_exists( 'single_cal_date_time_from', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['single_cal_date_time_from'] ) ) : '';
						$date_time_to   = array_key_exists( 'single_cal_date_time_to', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['single_cal_date_time_to'] ) ) : '';
						if ( 'd/m/Y' === wc_date_format() ) {
							// DD/MM/YYYY → DD-MM-YYYY so strtotime() parses day-first correctly.
							$date_time_from = str_replace( '/', '-', $date_time_from );
							$date_time_to   = str_replace( '/', '-', $date_time_to );
						} elseif ( 'm/d/Y' === wc_date_format() ) {
							// MM/DD/YYYY: ensure slashes so strtotime() reads it as month-first.
							$date_time_from = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_time_from );
							$date_time_to   = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_time_to );
						}
						$from_timestamp = strtotime( $date_time_from );
						$to_timestamp   = strtotime( $date_time_to );
						if ( $to_timestamp < $from_timestamp ) {
							$to_time = $to_timestamp + 86400; // Add 24 hours (86400 seconds).
						} else {
									$to_time = $to_timestamp;
						}
						$unit_timestamp    = $to_time - $from_timestamp;
						$unit              = $unit_timestamp / 3600;
						$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_hour', $new_price, $cart['product_id'], $date_time_from, $date_time_to, $unit );
					}
				} else {

					if ( 'day' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {
						$date_from = array_key_exists( 'date_time_from', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['date_time_from'] ) ) : '';
						$date_to   = array_key_exists( 'date_time_to', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['date_time_to'] ) ) : '';
						if ( 'd/m/Y' === wc_date_format() ) {
							// DD/MM/YYYY → DD-MM-YYYY so strtotime() parses day-first correctly.
							$date_from = str_replace( '/', '-', $date_from );
							$date_to   = str_replace( '/', '-', $date_to );
						} elseif ( 'm/d/Y' === wc_date_format() ) {
							// MM/DD/YYYY: ensure slashes so strtotime() reads it as month-first.
							$date_from = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_from );
							$date_to   = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_to );
						}
						$date_from         = gmdate( 'd-m-Y', strtotime( $date_from ) );
						$date_to           = gmdate( 'd-m-Y', strtotime( $date_to ) );
						$from_timestamp    = strtotime( $date_from );
						$to_timestamp      = strtotime( $date_to );
						$unit_timestamp    = $to_timestamp - $from_timestamp;
						$unit              = $unit_timestamp / 86400;
						$new_price = $this->mwb_mbfw_wps_mbfw_set_per_day_price_day( $new_price, $unit, $product_id );
				
						
						$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_day', $new_price, $cart['product_id'], $date_from, $date_to, $unit );
					} elseif ( 'hour' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {
						$date_time_from = array_key_exists( 'date_time_from', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['date_time_from'] ) ) : '';
						$date_time_to   = array_key_exists( 'date_time_to', $custom_cart_data ) ? sanitize_text_field( wp_unslash( $custom_cart_data['date_time_to'] ) ) : '';
						if ( 'd/m/Y' === wc_date_format() ) {
							// DD/MM/YYYY → DD-MM-YYYY so strtotime() parses day-first correctly.
							$date_time_from = str_replace( '/', '-', $date_time_from );
							$date_time_to   = str_replace( '/', '-', $date_time_to );
						} elseif ( 'm/d/Y' === wc_date_format() ) {
							// MM/DD/YYYY: ensure slashes so strtotime() reads it as month-first.
							$date_time_from = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_time_from );
							$date_time_to   = preg_replace( '/^(\d{2})-(\d{2})-(\d{4})/', '$1/$2/$3', $date_time_to );
						}
						$from_timestamp = strtotime( $date_time_from );
						$to_timestamp   = strtotime( $date_time_to );
						if ( $to_timestamp < $from_timestamp ) {
							$to_time = $to_timestamp + 86400; // Add 24 hours (86400 seconds).
						} else {
									$to_time = $to_timestamp;
						}
						$unit_timestamp    = $to_time - $from_timestamp;
						$unit              = abs( $unit_timestamp ) / 3600;
						$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_hour', $new_price, $cart['product_id'], $date_time_from, $date_time_to, $unit );
					}
				}

				if ( 'yes' == $hide_general_cost ) {
					$wps_general_price = '';
				}

				$unit_price = 0;
				if ( $wps_general_price ) {

					if ( $wps_general_price === $new_price ) {

						if ( $unit ) {
							$unit_price = (float) $new_price * $unit;
						}
					} else {
						$unit_price = (float) $wps_general_price;
					}
				} else {
					if ( $unit ) {
						$unit_price = (float) $new_price * $unit;
					}
				}

				$regular_price__ = $unit_price;
				/**
				 * Filter is for unit cost global cost.
				 *
				 * @since 1.0.0
				 */

				$unit_price = apply_filters( 'mwb_mbfw_vary_product_unit_price', ( ! empty( $unit_price ) ? (float) $unit_price : 0 ), $custom_cart_data, $cart_object, $cart, $booking_dates, $unit );
				// Price calculation logic.
				if ( 'yes' == $hide_general_cost ) {
					$unit_price = '';
				}	
				// adding unit cost.
				if ( 'yes' === wps_booking_get_meta_data( $cart['product_id'], 'mwb_mbfw_is_booking_unit_cost_per_people', true ) ) {
					$new_price = (float) $unit_price * (int) $people_number;
				} else {
					$new_price = (float) $unit_price;
				}
				if ( 'yes' != $hide_base_cost ) {

					$base_price = wps_booking_get_meta_data( $cart['product_id'], 'mwb_mbfw_booking_base_cost', true );
					/**
					 * Filter is for base price global rule.
					 *
					 * @since 1.0.0
					 */
					$base_price = apply_filters( 'mwb_mbfw_vary_product_base_price', ( ! empty( $base_price ) ? (float) $base_price : 0 ), $custom_cart_data, $cart_object, $cart, $booking_dates, $unit );
				}
				// adding base cost.
				if ( 'yes' === wps_booking_get_meta_data( $cart['product_id'], 'mwb_mbfw_is_booking_base_cost_per_people', true ) ) {
					$new_price = $new_price + (float) $base_price * (int) $people_number;
				} else {

					$new_price = $new_price + (float) $base_price;
				}

				$service_option_checked = isset( $custom_cart_data['service_option'] ) ? $custom_cart_data['service_option'] : array();
				$service_option_count   = isset( $custom_cart_data['service_quantity'] ) ? $custom_cart_data['service_quantity'] : array();
				$new_price             += $this->mbfw_extra_service_charge( $cart['product_id'], $service_option_checked, $service_option_count, $people_number, $unit );
				$new_price             += $this->mbfw_extra_charges_calculation( $cart['product_id'], $people_number, $unit );

				$new_price =
				/**
				 * Filter is for returning something.
				 *
				 * @since 1.0.0
				 */
				apply_filters( 'mbfw_set_price_individually_during_adding_in_cart', $new_price, $custom_cart_data, $cart_object );
				// setting the new price.
				$additionalu_price = intval( $new_price ) - intval( $regular_price__ );
				$cart['data']->set_regular_price( $additionalu_price );
				$cart['data']->set_price( $new_price );

			}
		}
	}


	/**
	 * Set per day price based on the number of days.
	 * @since 1.0.0
	 * @param float $product_price The base price	 of the product.
	 * @param int $days The number of days for which the price is being calculated.
	 * @param int $product_id The ID of the product.
	 * @return float The calculated price per day based on the pricing rules.
	 */
	public function mwb_mbfw_wps_mbfw_set_per_day_price_day(  $product_price, $days , $product_id) {
		// Get pricing rules from the product meta.
		$pricing_rules = get_post_meta($product_id, '_wps_booking_pricing_rules', true);

		if (empty($pricing_rules)) {
			return $product_price; // No pricing rules defined.
		}
		$days = intval($days);
		

		// Loop through the rules and find the matching rule based on the day range.
		foreach ($pricing_rules as $rule) {
			if ( $rule['min'] <= $days && $rule['max'] >= $days ) {
				if ( 'fixed' === $rule['type'] ) {
					// Return the fixed price per day.
					return floatval($rule['value']);
				} elseif ( 'percent' === $rule['type']) {
					// Calculate the percentage-based price per day.
					$percent = floatval($rule['value']);
					return $product_price * (1 - ($percent / 100)); // Apply percentage discount to base price.
				}
			}
		}

		// Default price (no matching rule found, use base price).
		return $product_price;
	}

	/**
	 * Validate the slot posted for an hourly single-calendar booking.
	 *
	 * The widget posts "d-m-Y H:i - H:i" (or "d-m-Y g:i A - g:i A" for the 12-hour
	 * format). The value is parsed strictly, matched against the slots configured
	 * for the product (day-wise slots from the pro plugin first, as the widget does),
	 * and the slot string is rebuilt from the configured times.
	 *
	 * @param int    $product_id Booking product id.
	 * @param string $posted     Posted slot value.
	 * @return array|false Parsed slot, or false when it is not a valid slot.
	 */
	public static function wps_mbfw_get_valid_hourly_slot( $product_id, $posted ) {
		$time = '(\d{1,2}:\d{2}(?:\s?[AaPp][Mm])?)';
		if ( ! preg_match( '/^(\d{2})-(\d{2})-(\d{4})\s+' . $time . '\s+-\s+' . $time . '$/', trim( (string) $posted ), $m ) ) {
			return false;
		}
		if ( ! checkdate( (int) $m[2], (int) $m[1], (int) $m[3] ) ) {
			return false;
		}
		$start_24 = self::wps_mbfw_time_to_24( $m[4] );
		$end_24   = self::wps_mbfw_time_to_24( $m[5] );
		if ( false === $start_24 || false === $end_24 ) {
			return false;
		}

		$slot_date = $m[1] . '-' . $m[2] . '-' . $m[3];
		$slots     = array();
		$product   = wc_get_product( $product_id );
		if ( $product ) {
			foreach ( $product->get_meta_data() as $meta ) {
				if ( 0 !== strpos( $meta->key, 'wps_bfwp_daywise_slot_field_' ) || empty( $meta->value ) ) {
					continue;
				}
				$meta_date = strtotime( str_replace( 'wps_bfwp_daywise_slot_field_', '', $meta->key ) );
				if ( $meta_date && gmdate( 'd-m-Y', $meta_date ) === $slot_date ) {
					$daywise = json_decode( $meta->value, true );
					if ( ! empty( $daywise ) && is_array( $daywise ) ) {
						$slots = $daywise;
					}
					break;
				}
			}
		}
		if ( empty( $slots ) ) {
			$slots = wps_booking_get_meta_data( $product_id, 'wps_mbfw_time_slots', true );
		}
		if ( empty( $slots ) || ! is_array( $slots ) ) {
			return false;
		}

		$twelve_hour = ( 'twelve_hour' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_time_fromat', true ) );
		foreach ( $slots as $slot ) {
			if ( ! is_array( $slot ) || ! isset( $slot['_from'], $slot['_to'] ) ) {
				continue;
			}
			$from_24 = self::wps_mbfw_time_to_24( $slot['_from'] );
			$to_24   = self::wps_mbfw_time_to_24( $slot['_to'] );
			if ( false === $from_24 || false === $to_24 || $from_24 !== $start_24 || $to_24 !== $end_24 ) {
				continue;
			}
			// Same display strings the widget builds, so the stored slot keeps matching booked slots.
			if ( $twelve_hour ) {
				$start = gmdate( 'g:i A', strtotime( '2000-01-01 ' . $from_24 ) );
				$end   = gmdate( 'g:i A', strtotime( '2000-01-01 ' . $to_24 ) );
			} else {
				$start = trim( $slot['_from'] );
				$end   = trim( $slot['_to'] );
			}
			return array(
				'date'     => $m[3] . '-' . $m[2] . '-' . $m[1],
				'start'    => $start,
				'end'      => $end,
				'start_24' => $start_24,
				'end_24'   => $end_24,
				'slot'     => $slot_date . ' ' . $start . ' - ' . $end,
			);
		}
		return false;
	}

	/**
	 * Convert "H:i" or "g:i A" to "H:i".
	 *
	 * @param string $time Time string.
	 * @return string|false
	 */
	public static function wps_mbfw_time_to_24( $time ) {
		if ( ! preg_match( '/^(\d{1,2}):(\d{2})(?:\s?([AaPp])[Mm])?$/', trim( (string) $time ), $t ) ) {
			return false;
		}
		$hour   = (int) $t[1];
		$minute = (int) $t[2];
		if ( $minute > 59 ) {
			return false;
		}
		if ( ! empty( $t[3] ) ) {
			if ( $hour < 1 || $hour > 12 ) {
				return false;
			}
			$hour = $hour % 12 + ( 'p' === strtolower( $t[3] ) ? 12 : 0 );
		} elseif ( $hour > 24 ) {
			return false;
		}
		return sprintf( '%02d:%02d', $hour, $minute );
	}

	/**
	 * Retrieve total cost at single booking.
	 *
	 * @return void
	 */
	public function mbfw_retrieve_booking_total_single_page() {
		check_ajax_referer( 'mbfw_common_nonce', 'nonce' );
		$product_id = array_key_exists( 'mwb_mbfw_booking_product_id', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['mwb_mbfw_booking_product_id'] ) ) : '';
		if ( ! $product_id ) {
			wp_die();
		}
		$user_selected_dates =  (array_key_exists( 'mwb_mbfw_booking_to_time', $_POST ) && 
                     array_key_exists( 'mwb_mbfw_booking_from_time', $_POST ))||array_key_exists( 'wps_booking_single_calendar_form', $_POST );

		$services_checked = array_key_exists( 'mwb_mbfw_service_option_checkbox', $_POST ) ? map_deep( wp_unslash( $_POST['mwb_mbfw_service_option_checkbox'] ), 'sanitize_text_field' ) : array();
		$service_quantity = array_key_exists( 'mwb_mbfw_service_quantity', $_POST ) ? map_deep( wp_unslash( $_POST['mwb_mbfw_service_quantity'] ), 'sanitize_text_field' ) : array();
		$people_number    = array_key_exists( 'mwb_mbfw_people_number', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['mwb_mbfw_people_number'] ) ) : 1;
		$people_number    = $people_number > 0 ? $people_number : 1;
		$quantity         = array_key_exists( 'quantity', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : 1;
		$quantity         = $quantity > 0 ? $quantity : 1;
		$date_time_from   = array_key_exists( 'mwb_mbfw_booking_from_time', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['mwb_mbfw_booking_from_time'] ) ) : '';
		$date_time_to     = array_key_exists( 'mwb_mbfw_booking_to_time', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['mwb_mbfw_booking_to_time'] ) ) : '';
		if('Invalid date' == $date_time_from ){
			$date_time_from = '';
		}
		if('Invalid date' == $date_time_to ){
			$date_time_to = '';
		}

		$date_from = gmdate( 'd-m-Y', strtotime( ! empty( $date_time_from ) ? $date_time_from : current_time( 'd-m-Y H:i' ) ) );

		$date_to           = gmdate( 'd-m-Y', strtotime( ! empty( $date_time_to ) ? $date_time_to : current_time( 'd-m-Y H:i' ) ) );
		$time_from         = gmdate( 'H:i', strtotime( ! empty( $date_time_from ) ? $date_time_from : current_time( 'H:i' ) ) );
		$time_to           = gmdate( 'H:i', strtotime( ! empty( $date_time_to ) ? $date_time_to : current_time( 'H:i' ) ) );
		$booking_type      = wps_booking_get_meta_data( $product_id, 'wps_mbfw_booking_type', true );
		$booking_dates     = array_key_exists( 'wps_booking_single_calendar_form', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['wps_booking_single_calendar_form'] ) ) : '';
		$unit              = 1;
		$product_price     = wps_booking_get_meta_data( $product_id, '_price', true );
		$wps_general_price = '';

		if ( 'single_cal' === $booking_type ) {

			if ( 'day' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {
				$booking_dates     = explode( ',', $booking_dates );
				$unit              = count( $booking_dates );
				$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_day_single', $product_price, $product_id, $booking_dates, $unit );
			} else {
				// Price only one of the product's configured slots, built from the parsed parts
				// rather than from the raw POST value.
				if ( ! empty( $booking_dates ) ) {
					$slot = self::wps_mbfw_get_valid_hourly_slot( $product_id, $booking_dates );
					if ( false === $slot ) {
						echo 'fail';
						wp_die();
					}
					$slot_date      = gmdate( 'd-m-Y', strtotime( $slot['date'] ) );
					$booking_dates  = explode( ' ', $slot['slot'] );
					$date_time_from = $slot_date . ' ' . $slot['start_24'];
					$date_time_to   = $slot_date . ' ' . $slot['end_24'];
				}
				$from_timestamp = strtotime( $date_time_from );
				$to_timestamp   = strtotime( $date_time_to );
				if ( $to_timestamp < $from_timestamp ) {
					$to_time = $to_timestamp + 86400; // Add 24 hours (86400 seconds).
				} else {
					$to_time = $to_timestamp;
				}
				$unit_timestamp    = $to_time - $from_timestamp;
				$unit              = $unit_timestamp / 3600;
				$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_hour', $product_price, $product_id, $date_time_from, $date_time_to, $unit );
			}
		} else {
			$wps_unv_day = wps_booking_get_meta_data( $product_id, 'mwb_mbfw_choose_holiday', true );
			if ( strtotime( $date_time_from ) < strtotime( $wps_unv_day ) && strtotime( $date_time_to ) > strtotime( $wps_unv_day ) ) {
				echo 'fail';
				wp_die();
			}


			if ( 'day' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) && ! empty( $date_time_to ) && ! empty( $date_time_from ) ) {
				$from_timestamp    = strtotime( $date_from );
				$to_timestamp      = strtotime( $date_to );
				$unit_timestamp    = $to_timestamp - $from_timestamp;
				$unit              = $unit_timestamp / 86400;
				$product_price = $this->mwb_mbfw_wps_mbfw_set_per_day_price_day( $product_price, $unit, $product_id );
				
				$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_day', $product_price, $product_id, $date_time_from, $date_time_to, $unit );
			
			
			} elseif ( 'hour' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) && ! empty( $date_time_to ) && ! empty( $date_time_from ) ) {

				$from_timestamp    = strtotime( $date_time_from );
				$to_timestamp      = strtotime( $date_time_to );
				$unit_timestamp    = $to_timestamp - $from_timestamp;
				$unit              = $unit_timestamp / 3600;
				$wps_general_price = apply_filters( 'wps_mbfw_set_unit_cost_price_hour', $product_price, $product_id, $date_time_from, $date_time_to, $unit );
			}
		}
		$wps_bfwp_msg = apply_filters( 'wps_mbfw_check_availablity', $product_id, $date_time_from, $date_time_to );

		if ( 'fail' === $wps_bfwp_msg ) {
			echo 'fail';
			wp_die();
		}
		$services_cost = $this->mbfw_extra_service_charge( $product_id, $services_checked, $service_quantity, $people_number, $unit );
		$extra_charges = $this->mbfw_extra_charges_calculation( $product_id, $people_number, $unit );
							/**
							 * Filter is for returning something.
							 *
							 * @since 1.0.0
							 */
		$product_price = apply_filters(
			'mwb_mbfw_change_price_ajax_global_rule',
			( ! empty( $product_price ) ? $product_price : 0 ),
			array(
				'date_from'     => $date_from,
				'date_to'       => $date_to,
				'time_from'     => $time_from,
				'time_to'       => $time_to,
				'quantity'      => $quantity,
				'people_number' => $people_number,
				'cost_type'     => 'unit_cost',
				'booking_dates'  => $booking_dates,
				'booking_unit'    => wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ),
			)
		); 

		$base_cost     = wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_base_cost', true );
		if ( $user_selected_dates ) {
							/**
							 * Filter is for returning something.
							 *
							 * @since 1.0.0
							 */
		$global_base_cost = apply_filters(
			'mwb_mbfw_change_price_ajax_global_rule',
			( ! empty( $base_cost ) ? (float) $base_cost : 0 ),
			array(
				'date_from'     => $date_from,
				'date_to'       => $date_to,
				'time_from'     => $time_from,
				'time_to'       => $time_to,
				'quantity'      => $quantity,
				'people_number' => $people_number,
				'cost_type'     => 'base_cost',
				'booking_dates'  => $booking_dates,
				'booking_unit'    => wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ),
			)
		);
			if ($global_base_cost !== $base_cost) {
				$base_cost = (float) $global_base_cost;
			}
		}
		if ( $product_price === $wps_general_price ) {

			$product_price = (float) $product_price * (float) $unit;
		} else {
			$product_price = (float) $wps_general_price;
		}


		if ( $user_selected_dates ) {
			$global_product_price = apply_filters(
				'mwb_mbfw_change_price_ajax_global_rule',
				( ! empty( $product_price ) ? (float) $product_price : 0 ),
				array(
					'date_from'     => $date_from,
					'date_to'       => $date_to,
					'time_from'     => $time_from,
					'time_to'       => $time_to,
					'quantity'      => $quantity,
					'people_number' => $people_number,
					'cost_type'     => 'unit_cost',
					'booking_dates'  => $booking_dates,
					'booking_unit'    => wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ),
				)
			);

			if ((float)$global_product_price != $product_price) {
				$product_price = (float) $global_product_price * (float) $unit;
			}
		}

		if ( 'yes' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_is_booking_unit_cost_per_people', true ) ) {
			$product_price = (float) $product_price * (int) $people_number;
		}
		if ( 'yes' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_is_booking_base_cost_per_people', true ) ) {
			$base_cost = (float) $base_cost * (int) $people_number;
		}

		$charges__ = array();
		if ( 'yes' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_is_add_extra_services', true ) ) {
			$service_items = $this->mbfw_extra_service_charge_items( $product_id, $services_checked, $service_quantity, $people_number, $unit );
			$charges__ = array(
				'service_cost' => array(
					'title' => __( 'Service Cost', 'mwb-bookings-for-woocommerce' ),
					'value' => $services_cost,
					'items' => $service_items,
				),

			);

		}

		$charges_other = array(

			'base_cost'    => array(
				'title' => __( 'Base Cost', 'mwb-bookings-for-woocommerce' ),
				'value' => $base_cost,
			),
			'general_cost' => array(
				'title' => __( 'General Cost', 'mwb-bookings-for-woocommerce' ),
				'value' => $product_price,
			),

		);
		$charges = array_merge( $charges__, $charges_other );

		// check additional cost.
		$mfw_additional_cost_check = array(
			'additional_charge' => array(
				'title' => __( 'Additional Costs', 'mwb-bookings-for-woocommerce' ),
				'value' => $extra_charges,
			),
		);
		if ( $extra_charges > 0 ) {
			$charges = array_merge( $charges, $mfw_additional_cost_check );
		}

		// Collect all booking dates into one array for hooks that need them
		// (e.g. dynamic pricing). Covers single-cal (array) and dual-cal (from/to).
		$dp_booking_dates = is_array( $booking_dates ) ? $booking_dates : ( ! empty( $booking_dates ) ? array( $booking_dates ) : array() );
		// Only add the derived $date_from when $date_time_from was actually submitted;
		// for single_cal+day bookings $date_time_from is empty and $date_from would
		// resolve to the Unix epoch string ('01-01-1970'), corrupting the date list.
		if ( ! empty( $date_time_from ) ) {
			$dp_booking_dates[] = $date_from;
		}
		if ( ! empty( $date_time_from ) && ! in_array( $date_time_from, $dp_booking_dates, true ) ) {
			$dp_booking_dates[] = $date_time_from;
		}

		$charges =
		/**
		 * Filter is for returning something.
		 *
		 * @since 1.0.0
		 */
		apply_filters( 'mbfw_ajax_load_total_booking_charge_individually', $charges, $product_id, $dp_booking_dates, (float) $unit, (int) $people_number );
		$this->mbfw_booking_total_listing_single_page( $charges, $quantity, $product_id );
		wp_die();

	}

	/**
	 * Convert a booking amount to the price shown to the customer.
	 *
	 * Applies the product's tax status and tax class together with the WooCommerce
	 * "Prices entered with tax" and "Display prices in the shop" settings, so the
	 * booking form shows the same amounts as the cart.
	 *
	 * @param int   $product_id Product ID.
	 * @param float $amount     Amount as entered in the booking settings.
	 * @return float
	 */
	public function mbfw_get_price_to_display( $product_id, $amount ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! wc_tax_enabled() ) {
			return (float) $amount;
		}
		return (float) wc_get_price_to_display(
			$product,
			array(
				'price' => (float) $amount,
				'qty'   => 1,
			)
		);
	}

	/**
	 * Booking total listing on single product page.
	 *
	 * @param array $charges array containing all the charges.
	 * @param int   $quantity quantity of booked product.
	 * @param int   $product_id is the id of product.
	 * @return void
	 */
	public function mbfw_booking_total_listing_single_page( $charges, $quantity, $product_id ) {
		$general_price                   = wps_booking_get_meta_data( $product_id, '_price', true );
		$mwb_mbfw_booking_base_cost_hide = wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_base_cost_hide', true );
		$mwb_mbfw_booking_genral_cost_hide = wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_general_cost_hide', true );

		?>
		<div class="mbfw-total-listing-single-page__wrapper-parent">
			<?php
			$total = 0;
			foreach ( $charges as $types ) {

				$price = $types['value'];
				$title = $types['title'];
				if ( 'Base Cost' == $title ) {
					if ( 'yes' == $mwb_mbfw_booking_base_cost_hide ) {
						continue;
					}
				}
				if ( 'General Cost' == $title ) {
					if ( 'yes' == $mwb_mbfw_booking_genral_cost_hide ) {
						continue;
					}
				}
				$total += (float) $price * (int) $quantity;
				?>
				<div class="mbfw-total-listing-single-page__wrapper">
					<div class="mbfw-total-listing-single-page">
						<?php
						if ( 'Additional Costs' == $title ) {
							if ( get_post_meta( $product_id, 'mwb_mbfw_show_additional_cost_details', true ) ){
								

							echo '<strong>'.wp_kses_post( $title ).'</strong>';
							} else {
								echo wp_kses_post( $title );
							}
						} elseif ( 'Service Cost' == $title && ! empty( $types['items'] ) ) {
							echo '<strong>' . wp_kses_post( $title ) . '</strong>';
						} else {
							echo wp_kses_post( $title );
						}
							
						if ( 'General Cost' == $title ) {
							?>
							<strong>( 
							<?php
							if ( 'day' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {

								// for general unit cost.
								echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, $general_price ) ) );
								esc_html_e( '/day', 'mwb-bookings-for-woocommerce' );

							} elseif ( 'hour' === wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_unit', true ) ) {
								echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, $general_price ) ) );
								esc_html_e( '/hour', 'mwb-bookings-for-woocommerce' );
							}
							?>
							)</strong>
							<?php
						}
						if ( 'Base Cost' == $title ) {
							?>
							<strong>( 
								<?php
								$base_cost = wps_booking_get_meta_data( $product_id, 'mwb_mbfw_booking_base_cost', true );
								echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, $base_cost ) ) );
								?>
							)</strong>
							<?php
						}
						if ( 'Additional Costs' == $title ) {
							if ( get_post_meta( $product_id, 'mwb_mbfw_show_additional_cost_details', true ) ){
								$this->mwb_mbfw_show_additional_booking_cost_details_on_form( $product_id );

							}
						}
						if ( 'Service Cost' == $title && ! empty( $types['items'] ) ) {
							$this->mwb_mbfw_show_service_cost_details_inline( $types['items'], $product_id );
						}
							
						?>
					</div>
					<div class="mbfw-total-listing-single-page <?php if ( 'Additional Costs' == $title ) {echo 'addditional_cost';};?>">

						<?php 
						if ( 'General Cost' == $title ) {
							echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, $price ) ) ) . ' x ' . wp_kses_post( $quantity ); // phpcs:ignore WordPress

						} else {
							echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, $price ) ) );
						}

						?>
					</div>
				</div>
				<?php
			}
			?>
			<div class="mbfw-total-listing-single-page__wrapper mbfw-total-cost__wrapper">
				<div class="mbfw-total-listing-single-page">
					<?php esc_html_e( 'Total', 'mwb-bookings-for-woocommerce' ); ?>
				</div>
				<div class="mbfw-total-listing-single-page">
					<?php
					// Convert the summed total once so it matches the tax the cart applies to the line.
					$display_total = $this->mbfw_get_price_to_display( $product_id, $total );
					$product       = wc_get_product( $product_id );
					echo wp_kses_post( wc_price( $display_total ) . ( $product ? $product->get_price_suffix( $total ) : '' ) );
					?>
				</div>
			</div>
			<?php
			/**
			 * Filter is for returning something.
			 *
			 * @since 1.0.0
			 */
			do_action( 'mbfw_show_booking_policy' );
			?>
		</div>
		
		<?php
	}

	/**
	 * Extra charges calculation.
	 *
	 * @param int $product_id current product id.
	 * @param int $people_number number of people in the booking.
	 * @param int $unit is used for pricing.
	 * @return float
	 */
	public function mbfw_extra_charges_calculation( $product_id, $people_number, $unit ) {
		$extra_charges = 0;
		$terms         = get_the_terms( $product_id, 'mwb_booking_cost' );

		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$cost = get_term_meta( $term->term_id, 'mwb_mbfw_booking_cost', true );
				$cost = ! empty( $cost ) ? (float) $cost : 0;
				if ( 'yes' == get_term_meta( $term->term_id, 'mwb_mbfw_is_booking_cost_multiply_duration', true ) ) {
					$cost = $cost * $unit;
				}
				if ( 'yes' === get_term_meta( $term->term_id, 'mwb_mbfw_is_booking_cost_multiply_people', true ) ) {
					$extra_charges += $cost * $people_number;
				} else {
					$extra_charges += $cost;
				}
			}
		}

		return $extra_charges;
	}

	/**
	 * Quantity of a service to charge, clamped to the service's configured range.
	 *
	 * The posted quantity comes from the booking form and cannot be trusted: a negative or oversized value would change the price.
	 *
	 * @param int   $term_id          Service term ID.
	 * @param array $service_quantity Posted quantities keyed by term ID.
	 * @param bool  $is_optional      Whether the service is optional.
	 * @return int
	 */
	private function mbfw_service_count( $term_id, $service_quantity, $is_optional ) {
		if ( ! get_term_meta( $term_id, 'mwb_mbfw_is_service_has_quantity', true ) ) {
			return 1;
		}
		$count = is_array( $service_quantity ) && array_key_exists( $term_id, $service_quantity ) ? (int) $service_quantity[ $term_id ] : 1;
		$min   = max( $is_optional ? 0 : 1, (int) get_term_meta( $term_id, 'mwb_mbfw_service_minimum_quantity', true ) );
		$max   = (int) get_term_meta( $term_id, 'mwb_mbfw_service_maximum_quantity', true );
		$count = max( $min, $count );
		return $max > 0 ? min( $max, $count ) : $count;
	}

	/**
	 * Optional services of a product among the posted checked ones.
	 *
	 * @param int   $product_id       Product ID.
	 * @param array $services_checked Posted service term IDs.
	 * @return array
	 */
	private function mbfw_valid_optional_services( $product_id, $services_checked ) {
		$terms = get_the_terms( $product_id, 'mwb_booking_service' );
		if ( ! is_array( $services_checked ) || ! is_array( $terms ) ) {
			return array();
		}
		$valid = array();
		foreach ( $terms as $term ) {
			if ( 'yes' === get_term_meta( $term->term_id, 'mwb_mbfw_is_service_optional', true ) && in_array( (string) $term->term_id, array_map( 'strval', $services_checked ), true ) ) {
				$valid[] = $term->term_id;
			}
		}
		return $valid;
	}

	/**
	 * Extra service charges calculation.
	 *
	 * @param int   $product_id current product id.
	 * @param array $services_checked array containing optional services checked by user.
	 * @param array $service_quantity quantity array containing services and there count.
	 * @param int   $people_number number of people.
	 * @param int   $unit is for pricing.
	 * @return float
	 */
	public function mbfw_extra_service_charge( $product_id, $services_checked, $service_quantity, $people_number, $unit ) {
		$services_cost = 0;

		$services_checked = $this->mbfw_valid_optional_services( $product_id, $services_checked );
		if ( is_array( $services_checked ) ) {
			foreach ( $services_checked as $term_id ) {
				$service_count = $this->mbfw_service_count( $term_id, $service_quantity, true );
				$service_price = get_term_meta( $term_id, 'mwb_mbfw_service_cost', true );
				$service_price = ( ! empty( $service_price ) && $service_price > 0 ) ? (float) $service_price : 0;
				if ( 'yes' == get_term_meta( $term_id, 'mwb_mbfw_is_service_cost_multiply_duration', true ) ) {
					$service_price = $service_price * $unit;
				}
				if ( ! empty( $service_count ) ) {

					if ( 'yes' === get_term_meta( $term_id, 'mwb_mbfw_is_service_cost_multiply_people', true ) ) {
						$services_cost += $service_count * $service_price * $people_number;
					} else {
						$services_cost += $service_count * $service_price;
					}
				}
			}
		}
		$terms = get_the_terms( $product_id, 'mwb_booking_service' );
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'yes' !== get_term_meta( $term->term_id, 'mwb_mbfw_is_service_optional', true ) ) {
					$service_count = $this->mbfw_service_count( $term->term_id, $service_quantity, false );
					$service_price = (float) get_term_meta( $term->term_id, 'mwb_mbfw_service_cost', true );
					$service_price = ! empty( $service_price ) ? (float) $service_price : 0;
					if ( 'yes' == get_term_meta( $term->term_id, 'mwb_mbfw_is_service_cost_multiply_duration', true ) ) {

							$service_price = $service_price * $unit;

					}
					if ( 'yes' === get_term_meta( $term->term_id, 'mwb_mbfw_is_service_cost_multiply_people', true ) ) {
						$services_cost += $service_count * $service_price * $people_number;

					} else {
						$services_cost += (float)$service_count * (float)$service_price;

					}
				}
			}
		}

		return $services_cost;
	}

	/**
	 * Get individual service charge items for display.
	 *
	 * @param int   $product_id product id.
	 * @param array $services_checked checked optional service term ids.
	 * @param array $service_quantity quantities keyed by term id.
	 * @param int   $people_number number of people.
	 * @param float $unit booking unit (hours/days).
	 * @return array Array of ['name' => string, 'cost' => float].
	 */
	public function mbfw_extra_service_charge_items( $product_id, $services_checked, $service_quantity, $people_number, $unit ) {
		$items = array();

		$services_checked = $this->mbfw_valid_optional_services( $product_id, $services_checked );
		if ( is_array( $services_checked ) ) {
			foreach ( $services_checked as $term_id ) {
				$term = get_term( $term_id, 'mwb_booking_service' );
				if ( ! $term || is_wp_error( $term ) ) {
					continue;
				}
				$service_count = $this->mbfw_service_count( $term_id, $service_quantity, true );
				$service_price = get_term_meta( $term_id, 'mwb_mbfw_service_cost', true );
				$service_price = ( ! empty( $service_price ) && $service_price > 0 ) ? (float) $service_price : 0;
				if ( 'yes' == get_term_meta( $term_id, 'mwb_mbfw_is_service_cost_multiply_duration', true ) ) {
					$service_price = $service_price * $unit;
				}
				if ( ! empty( $service_count ) ) {
					$cost = 'yes' === get_term_meta( $term_id, 'mwb_mbfw_is_service_cost_multiply_people', true )
						? $service_count * $service_price * $people_number
						: $service_count * $service_price;
					$items[] = array(
						'name' => $term->name,
						'cost' => $cost,
					);
				}
			}
		}

		$terms = get_the_terms( $product_id, 'mwb_booking_service' );
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( 'yes' !== get_term_meta( $term->term_id, 'mwb_mbfw_is_service_optional', true ) ) {
					$service_count = $this->mbfw_service_count( $term->term_id, $service_quantity, false );
					$service_price = (float) get_term_meta( $term->term_id, 'mwb_mbfw_service_cost', true );
					$service_price = ! empty( $service_price ) ? (float) $service_price : 0;
					if ( 'yes' == get_term_meta( $term->term_id, 'mwb_mbfw_is_service_cost_multiply_duration', true ) ) {
						$service_price = $service_price * $unit;
					}
					$cost = 'yes' === get_term_meta( $term->term_id, 'mwb_mbfw_is_service_cost_multiply_people', true )
						? $service_count * $service_price * $people_number
						: (float) $service_count * (float) $service_price;
					$items[] = array(
						'name' => $term->name,
						'cost' => $cost,
					);
				}
			}
		}

		return $items;
	}

	/**
	 * Display individual service cost breakdown on the booking form.
	 *
	 * @param array $items      Array of ['name' => string, 'cost' => float].
	 * @param int   $product_id Product ID, used to show the cost with or without tax.
	 * @return void
	 */
	public function mwb_mbfw_show_service_cost_details_inline( $items, $product_id = 0 ) {
		?>
		<div class="mbfw-additionl-detail-listing-section__wrapper mbfw-additionl-detail-listing-section__wrapper_costs">
			<?php foreach ( $items as $item ) { ?>
				<div class="mwb_mbfw_detail-listing-wrap mwb_mbfw_detail-listing-wrap-costs">
					<div class="mbfw-additionl-detail-listing-section-cost mbfw-additionl-detail-listing-section">
						<?php echo esc_html( $item['name'] ); ?>
					</div>
					<div class="mbfw-additionl-detail-listing-section-cost mbfw-additionl-detail-listing-section">
						<?php echo wp_kses_post( wc_price( $product_id ? $this->mbfw_get_price_to_display( $product_id, $item['cost'] ) : $item['cost'] ) ); ?>
					</div>
				</div>
			<?php } ?>
			<?php esc_html_e( 'Service Cost Subtotal : ', 'mwb-bookings-for-woocommerce' ); ?>
		</div>
		<?php
	}

	/**
	 * Set order as booking type.
	 *
	 * @param int    $order_id current order id.
	 * @param object $order current order object.
	 * @return void
	 */
	public function mwb_bfwp_set_order_as_mwb_booking( $order_id, $order ) {
		$order_items = $order->get_items();

		$midnight_next_day = strtotime( 'tomorrow' );
		$current_time      = gmdate( 'H:i:s' );
		$midnight_n_day    = strtotime( $current_time );
		$data              = $midnight_next_day - $midnight_n_day;
		foreach ( $order_items as $item ) {
			$product = $item->get_product();
			$global_product = get_post_meta($product->get_id(), '_is_calendar_booking_product', 'no');

			if ( ('mwb_booking' === $product->get_type() || ( 'yes' == $global_product)) ) {
				$order->update_meta_data( 'mwb_order_type', 'booking' );
				$order->save();
				break;
			}
		}
	}

	/**
	 * Change order status.
	 *
	 * @param integer $order_id current order id.
	 * @return void
	 */
	public function mwb_bfwp_change_order_status( $order_id ) {
		if ( ! $order_id ) {
			return;
		}
		$order = wc_get_order( $order_id );

		// The thank-you page can be reloaded; act only on the first view so an order the admin has already confirmed is not put back on hold.
		if ( ! $order || 'yes' === $order->get_meta( '_mbfw_thankyou_processed', true ) ) {
			return;
		}
		$order->update_meta_data( '_mbfw_thankyou_processed', 'yes' );
		$order->save();

		if ( 'on-hold' === $order->get_status() ) {
			return;
		}
		$items = $order->get_items();
		foreach ( $items as $item ) {
			if ( 'yes' === wps_booking_get_meta_data( $item->get_product_id(), 'mwb_mbfw_admin_confirmation', true ) ) {
				$order->update_status( 'on-hold', __( 'confirmation required from admin.', 'mwb-bookings-for-woocommerce' ) );
				break;
			}

			// send email to customer and admin.
			$booking_date = wc_get_order_item_meta($item->get_id(), 'Booking Date', true);
			if ($booking_date) {
				

				$product_name = $item->get_name();
				$customer_email = $order->get_billing_email();
				$admin_email = get_option('admin_email');

				// Email subject & body.
				$subject = "Booking Confirmed: {$product_name} on {$booking_date}";
				$message = "Hi " . $order->get_billing_first_name() . ",\n\n";
				$message .= "Your booking for *{$product_name}* has been confirmed on:\n";
				$message .= "**Date:** {$booking_date}\n\n";
				$message .= "Thank you for your purchase!\n\n";
				$message .= get_bloginfo('name');

				// Send email to customer.
				wp_mail($customer_email, $subject, $message);

				// Optional: send notification to admin.
				wp_mail($admin_email, "[Booking Notification] {$product_name}", $message);
			}
		}
	}

	/**
	 * Create cancel order link.
	 *
	 * @param array  $statuses array containing order statuses on which to triger cancel button.
	 * @param object $order current order object.
	 * @return array
	 */
	public function mwb_mbfw_set_cancel_order_link_order_statuses( $statuses, $order ) {
		$items = $order->get_items();
		foreach ( $items as $item ) {
			if ( 'yes' === wps_booking_get_meta_data( $item->get_product_id(), 'mwb_mbfw_cancellation_allowed', true ) ) {

				$order_statuses = wps_booking_get_meta_data( $item->get_product_id(), 'mwb_bfwp_order_statuses_to_cancel', true );
				$order_statuses = is_array( $order_statuses ) ? map_deep(
					$order_statuses,
					function ( $status ) {
						return preg_replace( '/wc-/', '', $status );
					}
				) : array();
				if ( in_array( $order->get_status(), $order_statuses, true ) ) {

					return array( $order->get_status() );
				}
			}
		}
		return $statuses;
	}

	/**
	 * Undocumented function.
	 *
	 * @return void
	 */
	public function wps_bfw_cancelled_booked_order() {
		check_ajax_referer( 'mbfw_common_nonce', 'nonce' );

		$product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
		$order_id   = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;
		$reason     = isset($_POST['reason']) ? sanitize_text_field( wp_unslash( $_POST['reason'] ) ) : 'Cancelled by customer';

		if ( ! $product_id || ! $order_id ) {
			wp_die();
		}

		$order = wc_get_order( $order_id );

		if ( ! $order ) {
			wp_die();
		}
		if ( (int) $order->get_customer_id() !== get_current_user_id() && ! current_user_can( 'edit_shop_order', $order_id ) ) { 
			wp_die();
		}
		if ( 'yes' !== wps_booking_get_meta_data( $product_id, 'mwb_mbfw_cancellation_allowed', true ) ) {
			wp_die();
		}
		// Empty string when no statuses were saved for the product; then no status allows cancelling.
		$order_statuses = wps_booking_get_meta_data( $product_id, 'mwb_bfwp_order_statuses_to_cancel', true );
		$order_statuses = is_array( $order_statuses ) ? preg_replace( '/^wc-/', '', $order_statuses ) : array();

		if ( ! in_array( $order->get_status(), $order_statuses, true ) ) {
			wp_die();
		}

		foreach ( $order->get_items() as $item_id => $item ) {

			if ( $item->get_product_id() == $product_id ) {

				// Prevent double cancellation.
				if ( wc_get_order_item_meta( $item_id, '_item_cancelled', true ) === 'yes' ) {
					continue;
				}

				if ( $order->is_paid() ) {
					// The customer has paid: give the money back with a real refund of this line, which also frees its seats.
					$refund_qty    = $item->get_quantity() + $order->get_qty_refunded_for_item( $item_id );
					$refund_total  = $item->get_total() - $order->get_total_refunded_for_item( $item_id );
					$refund_taxes  = array();
					$item_taxes    = $item->get_taxes();
					foreach ( isset( $item_taxes['total'] ) ? $item_taxes['total'] : array() as $tax_id => $tax_total ) {
						$refund_taxes[ $tax_id ] = (float) $tax_total - $order->get_tax_refunded_for_item( $item_id, $tax_id );
					}
					$refund_amount = wc_format_decimal( $refund_total + array_sum( $refund_taxes ), wc_get_price_decimals() );
					if ( $refund_amount > 0 ) {
						$payment_gateway = wc_get_payment_gateway_by_order( $order );
						$refund          = wc_create_refund(
							array(
								'order_id'       => $order_id,
								'amount'         => $refund_amount,
								'reason'         => $reason,
								'line_items'     => array(
									$item_id => array(
										'qty'          => max( 0, $refund_qty ),
										'refund_total' => $refund_total,
										'refund_tax'   => $refund_taxes,
									),
								),
								'refund_payment' => $payment_gateway && $payment_gateway->supports( 'refunds' ),
								'restock_items'  => false,
							)
						);
						if ( is_wp_error( $refund ) ) {
							$order->add_order_note( sprintf( 'Booking cancellation by the customer failed: %s', $refund->get_error_message() ) );
							wp_send_json_error( array( 'message' => $refund->get_error_message() ) );
						}
						if ( ! $payment_gateway || ! $payment_gateway->supports( 'refunds' ) ) {
							/* translators: %s: refund amount. */
							$order->add_order_note( sprintf( __( 'Booking cancelled by the customer. Refund of %s recorded; the payment method cannot refund automatically, so return the money manually.', 'mwb-bookings-for-woocommerce' ), wc_price( $refund_amount, array( 'currency' => $order->get_currency() ) ) ) );
						}
					}
					$item = $order->get_item( $item_id );
					$item->add_meta_data( '_item_cancelled', 'yes', true );
					$item->add_meta_data( '_cancel_reason', $reason, true );
					$item->save();
					continue;
				}

				// Not paid yet: nothing to refund, take the line out of what is owed.
				$item->add_meta_data( '_item_cancelled', 'yes', true );
				$item->add_meta_data( '_cancel_reason', $reason, true );
				$item->set_subtotal( 0 );
				$item->set_total( 0 );
				$item->set_subtotal_tax( 0 );
				$item->set_total_tax( 0 );
				$item->set_taxes( array() );
				$item->save();
				$order->calculate_totals( false );
				$order->save();
			}
		}
		$order = wc_get_order( $order_id );
		// A fully refunded paid order is moved to Refunded by WooCommerce; an unpaid order with nothing left owed is cancelled.
		if ( ! $order->is_paid() && $order->get_total() <= 0 ) {
			$order->update_status( 'cancelled' );
		}
		wp_die();
	}

	/**
	 * Show additional order details to user account page.
	 *
	 * @param int    $item_id item id.
	 * @param object $item current item object.
	 * @param object $order current order object.
	 * @return void
	 */
	public function mbfw_show_booking_details_on_my_account_page_user( $item_id, $item, $order ) {

		if ( 'mwb_booking' === $item->get_product()->get_type() ) {
			$cancelled = wc_get_order_item_meta( $item_id, '_item_cancelled', true );

			if ( 'yes' === $cancelled ) {

				$reason = wc_get_order_item_meta( $item_id, '_cancel_reason', true );

				echo '<p style="color:red;"><strong>Cancelled</strong><br>Reason: ' . esc_html($reason) . '</p>';
					return;
			}
			?>
			
			<span class="mwb-mbfw-ser-booking-toggler"></span>
			<table class="mwb-mbfw-user-booking-meta-data-listing">
				<?php
				$people_number = $item->get_meta( '_mwb_mbfw_people_number', true );
				if ( ! empty( $people_number ) ) {
					?>
					<tr>
						<th><?php esc_html_e( 'People', 'mwb-bookings-for-woocommerce' ); ?></th>
					</tr>
					<tr>
						<td><?php echo esc_attr( $people_number ); ?></td>
					</tr>
					<?php
				} else {
					/**
					 * Filter is for returning something.
					 *
					 * @since 1.0.0
					 */
					do_action( 'mwb_mbfw_people_user_booking_my_account', $item_id, $item, $order );
				}

				$services_and_count = $item->get_meta( '_mwb_mbfw_service_and_count', true );
				$product_id         = $item->get_product_id();

				if ( ! empty( $services_and_count ) && is_array( $services_and_count ) ) {
					?>
					<tr>
						<th>
							<?php esc_html_e( 'Service(s)', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
					</tr>
					<?php
					foreach ( $services_and_count as $term_id => $count ) {
						$term = get_term( $term_id, 'mwb_booking_service' );
						?>
						<tr>
							<td>
							   <?php echo esc_html( isset( $term->name ) ? $term->name : '' ); ?>
							</td>
						</tr>
						<?php
					}
				}
				$date_time_from     = $item->get_meta( '_mwb_bfwp_date_time_from', true );
				$date_time_to       = $item->get_meta( '_mwb_bfwp_date_time_to', true );
				$wps_date_time_from = $item->get_meta( '_wps_single_cal_date_time_from', true );
				$wps_date_time_to   = $item->get_meta( '_wps_single_cal_date_time_to', true );
				$wps_booking_dates  = $item->get_meta( '_wps_single_cal_booking_dates', true );

				if ( ! empty( $date_time_from ) && ! empty( $date_time_to ) ) {
					?>
					<tr>
						<th>
							<?php esc_html_e( 'From', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
						<th>
							<?php esc_html_e( 'To', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
					</tr>
					<tr>
						<td>
							<?php echo esc_html( $date_time_from ); ?>
						</td>
						<td>
							<?php echo esc_html( $date_time_to ); ?>
						</td>
					</tr>
					<tr>
						<td>
							<?php
							/**
							 * Filter is for returning something.
							 *
							 * @since 1.0.0
							 */
							do_action( 'mwb_mbfw_reschedule_user_booking_my_account', $item_id, $item, $order );
							?>
						</td>
						<td></td>
					</tr>
					<?php
				} elseif ( ! empty( $wps_date_time_from ) && ! empty( $wps_date_time_to ) ) {
					?>
					<tr>
						<th>
							<?php esc_html_e( 'From', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
						<th>
							<?php esc_html_e( 'To', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
					</tr>
					<tr>
						<td>
							<?php echo esc_html( $wps_date_time_from ); ?>
						</td>
						<td>
							<?php echo esc_html( $wps_date_time_to ); ?>
						</td>
					</tr>
					<tr>
						<td>
							<?php
							/**
							 * Filter is for returning something.
							 *
							 * @since 1.0.0
							 */
							do_action( 'mwb_mbfw_reschedule_user_booking_my_account', $item_id, $item, $order );
							?>
						</td>
						<td></td>
					</tr>
					<?php
				} else {
					?>
					<tr>
						<th>
							<?php esc_html_e( 'Booking Dates', 'mwb-bookings-for-woocommerce' ); ?>
						</th>
					</tr>
					<tr>
						<td>
							<?php echo esc_html( $wps_booking_dates ); ?>
						</td>
					</tr>
					<tr>
						<td>
							<?php
							/**
							 * Filter is for returning something.
							 *
							 * @since 1.0.0
							 */
							do_action( 'mwb_mbfw_reschedule_user_booking_my_account', $item_id, $item, $order );
							?>
						</td>
						<td></td>
					</tr>
					<?php
				}
				?>
			</table>
			<?php
		}
		if ( 'yes' === get_post_meta($item->get_product()->get_id(), '_is_calendar_booking_product', 'no')){
			$form_data = $item->get_meta( 'Form Data', true );
			?><ul class="wc-item-meta"><?php

			if ( empty($form_data)||! is_array( $form_data )) {
					return;
			}
				foreach ( $form_data as $field) {
					if (!empty($field['value'])) {
						if ('add-to-cart' == $field['name'])continue;
						// Make label human-readable (replace -/_ and capitalize).

						$label = ucwords(str_replace(['-', '_', '[]'], ' ', $field['name']));?>
						<li>
								<strong><?php echo esc_html( $label );?> :</strong> <?php echo esc_html( $field['value'] ); ?>
					</li><?php

					}
				}?></ul><?php

		}
	}

	/**
	 * Hide reorder button on the my account page.
	 *
	 * @param array $order_statuses array containing the order statuses.
	 * @since 2.0.2
	 * @return array
	 */
	public function mwb_mbfw_hide_reorder_button_my_account_orders( $order_statuses ) {
		return array();
	}

	/**
	 * Get cart items for max booking slot.
	 *
	 * @return void
	 */
	public function mwb_mbfw_get_cart_items() {
		check_ajax_referer( 'mbfw_common_nonce', 'nonce' );
		$product_id    = array_key_exists( 'product_id', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['product_id'] ) ) : '';
		$slot_selected = array_key_exists( 'slot_selected', $_POST ) ? sanitize_text_field( wp_unslash( $_POST['slot_selected'] ) ) : '';
		$slot_left     = isset( $_POST['slot_left'] ) && is_array( $_POST['slot_left'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['slot_left'] ) ) : array();
		$cart          = WC()->cart->get_cart();
		$max           = '';
		$max           = ! empty( get_post_meta( $product_id, 'mwb_mbfw_booking_max_limit_for_hour', true ) ) ? get_post_meta( $product_id, 'mwb_mbfw_booking_max_limit_for_hour', true ) : '';

		if ( ! empty( $max ) ) {
			if ( ! empty( $cart ) ) {
				foreach ( $cart as $cart_item ) {
					if ( ( $cart_item['product_id'] == $product_id ) && ( $cart_item['mwb_mbfw_booking_values']['wps_booking_slot'] == $slot_selected ) ) {
						if ( ! empty( $slot_left ) && array_key_exists( $slot_selected, $slot_left ) ) {
							$max_limit = $slot_left[ $slot_selected ] - $cart_item['quantity'];
							break;
						} elseif ( $cart_item['mwb_mbfw_booking_values']['wps_booking_slot'] == $slot_selected ) {

							$max_limit = $max - $cart_item['quantity'];
							break;
						} else {
							$max_limit = $max - $cart_item['quantity'];
							break;
						}
					} else {
						if ( ! empty( $slot_left ) && array_key_exists( $slot_selected, $slot_left ) ) {

							$max_limit = $slot_left[ $slot_selected ];

						} else {
							$max_limit = $max;
						}
					}
				}
			} else {
				if ( ! empty( $slot_left ) && array_key_exists( $slot_selected, $slot_left ) ) {

					$max_limit = $slot_left[ $slot_selected ];
				} else {
					$max_limit = $max;

				}
			}
		} else {
			$max_limit = 'no';
		}

		echo esc_html( $max_limit );

		wp_die();

	}

	/**
	 * Function to sanitize associative array.
	 *
	 * @param array $array Array to sort the data.
	 * @return array
	 */
	public function sanitize_text_associative_array( $array ) {
		$sanitized_array = array();
		if ( empty( $array ) ) {
			return $sanitized_array;
		}

		foreach ( $array as $key => $value ) {

			// Sanitize text fields.
			$sanitized_array[ $key ] = sanitize_text_field( $value );
		}

		return $sanitized_array;
	}


	/**
	 * Rewnel order for subscription.
	 *
	 * @param [type] $target_order_id is the order type.
	 * @return bool
	 */
	public function wps_sfw_compatible_with_subscription( $target_order_id ) {

		$source_order_id = wps_booking_get_meta_data( $target_order_id, 'wps_sfw_parent_order_id', true );
		$source_order = wc_get_order( $source_order_id );
		if ( ! $source_order ) {
			return false;
		}

		// Get the target order.
		$target_order = wc_get_order( $target_order_id );
		if ( ! $target_order ) {
			return false;
		}

		// Loop through source order items.
		foreach ( $source_order->get_items() as $item_id => $item ) {
			// Get item meta.
			$line_item_meta = array(
				'_mwb_mbfw_service_and_count'    => wc_get_order_item_meta( $item_id, '_mwb_mbfw_service_and_count', true ),
				'_mwb_bfwp_date_time_from'       => wc_get_order_item_meta( $item_id, '_mwb_bfwp_date_time_from', true ),
				'_mwb_bfwp_date_time_to'         => wc_get_order_item_meta( $item_id, '_mwb_bfwp_date_time_to', true ),
				'_wps_single_cal_date_time_from' => wc_get_order_item_meta( $item_id, '_wps_single_cal_date_time_from', true ),
				'_wps_single_cal_date_time_to'   => wc_get_order_item_meta( $item_id, '_wps_single_cal_date_time_to', true ),
				'_wps_single_cal_booking_dates'  => wc_get_order_item_meta( $item_id, '_wps_single_cal_booking_dates', true ),
				'_wps_booking_slot'              => wc_get_order_item_meta( $item_id, '_wps_booking_slot', true ),
			);

			// Find matching product in the target order.
			foreach ( $target_order->get_items() as $target_item_id => $target_item ) {
				if ( $target_item->get_product_id() === $item->get_product_id() ) {
					// Copy meta to the existing target item.
					foreach ( $line_item_meta as $meta_key => $meta_value ) {
						if ( ! empty( $meta_value ) ) {
							wc_update_order_item_meta( $target_item_id, $meta_key, $meta_value );
						}
					}
				}
			}
		}

		$order_type = wps_booking_get_meta_data( $source_order_id, 'mwb_order_type', true );
		if ( ! empty( $order_type ) ) {
			wps_booking_update_meta_data( $target_order_id, 'mwb_order_type', 'booking' );
		}

	}

	/**
	 * Booking confirmation in case of subscription.
	 *
	 * @param [type] $wps_new_order new recurring order.
	 * @param [type] $subscription_id subscription id.
	 * @param [type] $payment_method payment method used.
	 * @return void
	 */
	public function wps_bfw_after_renewal_payment( $wps_new_order, $subscription_id, $payment_method ) {

		if ( ! $wps_new_order ) {
			return;
		}

		if ( 'on-hold' === $wps_new_order->get_status() ) {
			return;
		}
		$is_confirmation_allowed = 'false';
		$items = $wps_new_order->get_items();
		foreach ( $items as $item ) {
			if ( 'yes' === wps_booking_get_meta_data( $item->get_product_id(), 'mwb_mbfw_admin_confirmation', true ) ) {
				$wps_new_order->update_status( 'on-hold', __( 'confirmation required from admin.', 'mwb-bookings-for-woocommerce' ) );
				$is_confirmation_allowed = 'true';
				break;
			}
		}
	}

	// EXPORT code.
	/**
	 * Export booking data as iCal.
	 *
	 * @return void
	 */
	public function wps_bfw_export_booking_data() {


		if ('1' ==(get_query_var('export_airbnb_ical')) && !empty(get_query_var('calendar_id'))) {
		$post_id = get_query_var('calendar_id');
			if (!get_post($post_id)) {
				status_header(404);
				exit('Invalid calendar ID');
			}

			// Set iCal headers.
			header('Content-Type: text/calendar; charset=utf-8');
			header("Content-Disposition: inline; filename=calendar-$post_id.ics");

			echo "BEGIN:VCALENDAR\r\n";
			echo "VERSION:2.0\r\n";
			echo "PRODID:-//YourSite//WooCommerce Airbnb Export//EN\r\n";

			// 🔄 Fetch unavailable dates for this specific post.
			$unavailable_dates = get_post_meta($post_id, '_non_available_days', true);
			if ( empty($unavailable_dates)) {
				$unavailable_dates = '';
			}
			$i=0;
			$site_domain = wp_parse_url( home_url(), PHP_URL_HOST );

			foreach ($unavailable_dates as $date) {
				$start = gmdate('Ymd', strtotime($date));
				$end   = gmdate('Ymd', strtotime($date . ' +1 day'));
				$uid   = $start . '-' . ($i+1).'@' . $site_domain; // Unique ID per event.
				$dtstamp = gmdate('Ymd\THis\Z'); // Timestamp in UTC.

				echo esc_attr( "BEGIN:VEVENT\r\n" );// phpcs:ignore
				echo esc_attr( "SUMMARY:Booking Unavailable\r\n" );// phpcs:ignore
				echo esc_attr( "DTSTART;VALUE=DATE:$start\r\n" );// phpcs:ignore
				echo esc_attr( "DTEND;VALUE=DATE:$end\r\n" );// phpcs:ignore
				echo esc_attr( "DTSTAMP:$dtstamp\r\n" );// phpcs:ignore
				echo esc_attr( "UID:$uid\r\n" );// phpcs:ignore

				echo esc_attr( "END:VEVENT\r\n" );// phpcs:ignore
			}

			echo esc_attr( "END:VCALENDAR\r\n" );
			exit;
		}
	}

	/**
	 * Add rewrite rules for exporting data.
	 *
	 * @return void
	 */
	public function wps_rewite_rules_for_export_data() {
			

		add_rewrite_rule(
			'^wps_global_calendar/([0-9]+)\.ics$',
			'index.php?export_airbnb_ical=1&calendar_id=$matches[1]',
			'bottom'
		);
		// /ical/92
		add_rewrite_rule(
			'^export/ical/([0-9]+)/?$',
			'index.php?export_airbnb_ical=1&calendar_id=$matches[1]',
			'bottom'
		);

		add_rewrite_endpoint('wps-mybookings-tab', EP_ROOT | EP_PAGES);

		flush_rewrite_rules();
	}
	/**
	 * Add query vars for iCal data.
	 *
	 * @param array $vars existing query vars.
	 * @return array
	 */
	public function wps_bfw_add_query_vars_for_ical_data($vars) {
		
		$vars[] = 'export_airbnb_ical';
		$vars[] = 'calendar_id';
		return $vars;
	}

	/**
	 * Change query vars for iCal attachment.
	 *
	 * @param array $query_vars existing query vars.
	 * @return array
	 */
	public function wps_bfw_change_query_vars_for_ics_attachment($query_vars) {
		if (isset($query_vars['attachment']) && preg_match('/^([0-9]+)\.ics$/', $query_vars['attachment'], $m)) {
			$query_vars['export_airbnb_ical'] = 1;
			$query_vars['calendar_id'] = $m[1];
			unset($query_vars['attachment']);
		}
		return $query_vars;
	}

	/**
	 * Show additional booking cost details on the form.
	 *
	 * @param int $product_id is the id of product.
	 * @return void
	 */
	public function mwb_mbfw_show_additional_booking_cost_details_on_form( $product_id ) {
			$mbfw_booking_service = get_the_terms( $product_id, 'mwb_booking_cost' );
			
			if ( $mbfw_booking_service && is_array( $mbfw_booking_service ) ) {
				?>
				<div class="mbfw-additionl-detail-listing-section__wrapper mbfw-additionl-detail-listing-section__wrapper_costs">
					<?php
					foreach ( $mbfw_booking_service as $custom_term ) {
							?>
							<div class="mwb_mbfw_detail-listing-wrap mwb_mbfw_detail-listing-wrap-costs">
								<div class="mbfw-additionl-detail-listing-section-cost mbfw-additionl-detail-listing-section">
									
									
										
										<?php echo esc_html( $custom_term->name ); ?>
									</span>
								</div>
								<div class="mbfw-additionl-detail-listing-section-cost mbfw-additionl-detail-listing-section">
									<?php echo wp_kses_post( wc_price( $this->mbfw_get_price_to_display( $product_id, (float) get_term_meta( $custom_term->term_id, 'mwb_mbfw_booking_cost', true ) ) ) ); ?>
								</div>
								
							</div>
							<?php
					}
					echo esc_html__( 'Additional Cost Subtotal : ', 'mwb-bookings-for-woocommerce' );
					?>
				</div>
				<?php
			}
	}

	/**
	 * Check service max quantity ajax callback.
	 *
	 * @return void
	 */
	public function mwb_check_service_max_qty_cb(){
		check_ajax_referer( 'mbfw_common_nonce', 'nonce' );

		$term_id = isset($_POST['term_id']) ? (int) $_POST['term_id'] : 0;
		$qty     = isset($_POST['qty']) ? (int) $_POST['qty'] : 0;

		if ( ! $term_id || $qty < 0 ) {
			wp_send_json_error( array(
				'message' => __( 'Invalid request.', 'mwb-bookings-for-woocommerce' ),
			) );
		}


		$min = get_term_meta( $term_id, 'mwb_mbfw_service_minimum_quantity', true );
		$max = get_term_meta( $term_id, 'mwb_mbfw_service_maximum_quantity', true );

		$min = ( '' === $min ) ? null : (int) $min;
		$max = ( '' === $max || 0 === (int) $max ) ? null : (int) $max;

		if ( null !== $min && $qty < $min ) {
			wp_send_json_error( array(
				/* translators: %d: minimum allowed quantity. */
				'message' => sprintf( __( 'Minimum allowed quantity is %d.', 'mwb-bookings-for-woocommerce' ), $min ),
				'allowed' => array( 'min' => $min, 'max' => $max ),
			) );
		}

		if ( null !== $max && $qty > $max ) {
			wp_send_json_error( array(
				/* translators: %d: maximum allowed quantity. */
				'message' => sprintf( __( 'Maximum allowed quantity is %d.', 'mwb-bookings-for-woocommerce' ), $max ),
				'allowed' => array( 'min' => $min, 'max' => $max ),
			) );
		}
		wp_send_json_success();
	}

	/**
	 * Check whether every item in an order is a booking product.
	 *
	 * @param WC_Order $order The WooCommerce order object.
	 * @return bool True if all items are booking products, false otherwise.
	 */
	public function mwb_mbfw_order_is_all_bookings( $order ) {
		$items = $order->get_items();
		if ( empty( $items ) ) {
			return false;
		}
		foreach ( $items as $item ) {
			$product = $item->get_product();
			if ( ! $product ) {
				return false;
			}
			$is_mwb_booking      = $product->is_type( 'mwb_booking' );
			$is_calendar_booking = 'yes' === get_post_meta( $product->get_id(), '_is_calendar_booking_product', 'no' );
			if ( ! $is_mwb_booking && ! $is_calendar_booking ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Automatically move a booking-only order from "processing" to "completed".
	 *
	 * Runs at a late priority on woocommerce_order_status_changed so the normal
	 * processing flow (New Order / Processing Order emails, invoice attachments,
	 * third-party processing hooks) finishes first, then the order is completed
	 * and the Completed Order email fires as a separate transition.
	 *
	 * Only runs when "Enable auto status change to completion after the payment is
	 * processed" (mwb_mbfw_auto_complete_processing_order) is switched on in the
	 * General settings tab. It is off by default.
	 *
	 * Hooked to: woocommerce_order_status_changed
	 *
	 * @param int      $order_id The order ID.
	 * @param string   $from     Previous status.
	 * @param string   $to       New status.
	 * @param WC_Order $order    The order object.
	 * @return void
	 */
	public function mwb_mbfw_autocomplete_processing_booking_order( $order_id, $from, $to, $order ) {
		
		if ( 'yes' !== get_option( 'mwb_mbfw_auto_complete_processing_order' ) ) {
			return;
		}
		
		if ( 'processing' !== $to || ! $order instanceof WC_Order ) {
			return;
		}
		if ( ! $this->mwb_mbfw_order_is_all_bookings( $order ) ) {
			return;
		}
		// Orders that need admin confirmation must not be completed automatically.
		foreach ( $order->get_items() as $item ) {
			if ( 'yes' === wps_booking_get_meta_data( $item->get_product_id(), 'mwb_mbfw_admin_confirmation', true ) ) {
				return;
			}
		}
		$order->update_status( 'completed', __( 'Booking order completed automatically after processing.', 'mwb-bookings-for-woocommerce' ) );
	}

	/**
	 * Print booking order item meta as plain text.
	 *
	 * WooCommerce only runs these values through wp_kses_post(), which lets markup
	 * from the visitor-supplied booking dates through to the order screen and emails.
	 *
	 * @param string $display_value Value to display.
	 * @param object $meta          Meta object.
	 * @param object $item          Order item.
	 * @return string
	 */
	public function mbfw_escape_booking_order_item_meta_value( $display_value, $meta, $item ) {
		$keys = array(
			'_wps_single_cal_booking_dates',
			'_wps_booking_slot',
			'_wps_single_cal_date_time_from',
			'_wps_single_cal_date_time_to',
			'_mwb_bfwp_date_time_from',
			'_mwb_bfwp_date_time_to',
			'_mwb_mbfw_people_number',
		);
		if ( isset( $meta->key ) && in_array( $meta->key, $keys, true ) && is_scalar( $meta->value ) ) {
			return esc_html( $meta->value );
		}
		return $display_value;
	}
}
