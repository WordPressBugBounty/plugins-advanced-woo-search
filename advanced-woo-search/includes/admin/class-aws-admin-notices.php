<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


if ( ! class_exists( 'AWS_Admin_Notices' ) ) :

    /**
     * Class for plugin admin panel
     */
    class AWS_Admin_Notices {

        /**
         * @var AWS_Admin_Notices Active plugins arrray
         */
        public $active_plugins = array();

        /**
         * @var AWS_Admin_Notices The single instance of the class
         */
        protected static $_instance = null;

        /**
         * @var bool Is any other plugin notice displayed on the current page
         */
        private $is_other_notice = false;

        /**
         * Main AWS_Admin_Notices Instance
         *
         * Ensures only one instance of AWS_Admin_Notices is loaded or can be loaded.
         *
         * @static
         * @return AWS_Admin_Notices - Main instance
         */
        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }
            return self::$_instance;
        }

        /*
         * Constructor
         */
        public function __construct() {

            $active_plugins = get_option( 'active_plugins', array() );

            if ( is_multisite() ) {
                $network_active_plugins = get_site_option( 'active_sitewide_plugins', array() );
                $active_plugins = array_merge( $active_plugins, array_keys( $network_active_plugins ) );
            }

            $this->active_plugins = $active_plugins;

            // Welcome notice
            add_action( 'admin_notices', array( $this, 'display_welcome_header' ), 1 );

            // Reindex notice
            add_action( 'admin_notices', array( $this, 'display_reindex_message' ), 1 );

            // Plugins integration notice
            add_action( 'admin_notices', array( $this, 'plugins_integration_notice' ), 1 );

            // Review notice
            add_action( 'admin_notices', array( $this, 'review_notice' ), 3 );
            add_action( 'wp_ajax_aws-reviewNotice', array( $this, 'hide_review_notice' ) );

            // Hide notices
            add_action( 'admin_init', array( $this, 'hide_notices' ) );
            
        }

        /*
         * Show notices about PRO plugin integrations
         */
        public function plugins_integration_notice() {

            if ( ! current_user_can( AWS_Helpers::user_admin_capability() ) ) {
                return;
            }

            if ( ! class_exists( 'WCFMmp' ) && ! class_exists('ACF') && ! class_exists('YITH_WCWL') && ! class_exists( 'WooCommerceWholeSalePrices' ) && ! class_exists( 'UM_Functions' ) && ! defined( 'PWB_PLUGIN_VERSION' )
                && ! defined( 'TINVWL_FVERSION' ) && ! class_exists( 'WeDevs_Dokan' )
                && ! ( defined( 'WCMp_PLUGIN_VERSION' ) || defined( 'MVX_PLUGIN_VERSION' ) )
                && ! class_exists( 'WC_Memberships' )
                && ! ( class_exists('Iconic_WSSV') || class_exists('JCK_WSSV') )
                && ! in_array( 'wc-vendors/class-wc-vendors.php', $this->active_plugins )
                && ! in_array( 'gtranslate/gtranslate.php', $this->active_plugins )
            ) {
                return;
            }
            
            $hide_option = get_option( 'aws_hide_int_notices' );
            $notice_top_message = sprintf( __( 'Hi! Looks like you are using some plugins that have the advanced integration with %s. Please find more details below.', 'advanced-woo-search' ), '<b>Advanced Woo Search PRO</b>' );
            $notice_message = '';
            $notice_id = '';

            if ( class_exists( 'WCFMmp' ) && ( ! $hide_option || array_search( 'wcfm', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'WCFM Multivendor Marketplace plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/wcfm-multivendor-marketplace/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=wcfm">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'wcfm|';
            }

            if ( class_exists('ACF') && ( ! $hide_option || array_search( 'acf', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'Advanced Custom Fields ( ACF ) plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/acf-support/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=acf">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'acf|';
            }

            if ( class_exists( 'YITH_WCWL' ) && ( ! $hide_option || array_search( 'yithwish', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'YITH WooCommerce Wishlist plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/yith-woocommerce-wishlist/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=yithwish">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'yithwish|';
            }

            if ( class_exists( 'WooCommerceWholeSalePrices' ) && ( ! $hide_option || array_search( 'wholesaleprices', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'Wholesale Prices plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/wholesale-prices/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=wholesaleprices">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'wholesaleprices|';
            }

            if ( class_exists( 'UM_Functions' ) && ( ! $hide_option || array_search( 'um', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'Ultimate Member plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/ultimate-member/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=um">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'um|';
            }

            if ( defined( 'PWB_PLUGIN_VERSION' ) && ( ! $hide_option || array_search( 'pwb', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'Perfect Brands for WooCommerce plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/perfect-brands-for-woocommerce/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=pwb">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'pwb|';
            }

            if ( defined( 'TINVWL_FVERSION' ) && ( ! $hide_option || array_search( 'tinvwl', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'TI WooCommerce Wishlist plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/ti-woocommerce-wishlist/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=tinvwl">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'tinvwl|';
            }

            if ( class_exists( 'WeDevs_Dokan' ) && ( ! $hide_option || array_search( 'dokan', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'Dokan – WooCommerce Multivendor Marketplace Solution plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/dokan-woocommerce-multivendor-marketplace/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=dokan">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'dokan|';
            }

            if ( ( defined( 'WCMp_PLUGIN_VERSION' ) || defined( 'MVX_PLUGIN_VERSION' ) ) && ( ! $hide_option || array_search( 'multivendorx', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'MultiVendorX – WooCommerce Multivendor Marketplace plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/multivendorx/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=multivendorx">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'multivendorx|';
            }

            if ( class_exists( 'WC_Memberships' ) && ( ! $hide_option || array_search( 'wcmember', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'WooCommerce Memberships plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/woocommerce-memberships/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=wcmember">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'wcmember|';
            }

            if ( ( class_exists('Iconic_WSSV') || class_exists('JCK_WSSV') ) && ( ! $hide_option || array_search( 'singlevar', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'WooCommerce Show Single Variations by Iconic plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/woocommerce-show-single-variations-by-iconic/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=singlevar">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'singlevar|';
            }

            if ( in_array( 'wc-vendors/class-wc-vendors.php', $this->active_plugins ) && ( ! $hide_option || array_search( 'wcvendors', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'WC Vendors plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/wc-vendors/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=wcvendors">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'wcvendors|';
            }

            if ( in_array( 'gtranslate/gtranslate.php', $this->active_plugins ) && ( ! $hide_option || array_search( 'gtranslate', $hide_option ) === false ) ) {
                $notice_message .= '<li>' . __( 'GTranslate plugin.', 'advanced-woo-search' ) . ' <a target="_blank" href="https://kramakit.com/guide/gtranslate/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=gtranslate">' . __( 'Learn more', 'advanced-woo-search' ) . '</a></li>';
                $notice_id .= 'gtranslate|';
            }

            $notice_id = 'aws_hide_int_notices=' . urlencode( trim( $notice_id, '|' ) );

            if ( $notice_message ) {

                $check_timing = $this->check_activation_time();
                if ( ! $check_timing ) {
                    return;
                }

                $current_page_url = function_exists('wc_get_current_admin_url') ? wc_get_current_admin_url() : esc_url( admin_url('admin.php?page=aws-options'));
                $dismiss_link = strpos( $current_page_url, '?' ) === false ? $current_page_url . '?' : $current_page_url . '&';

                $html = '';

                $html .= '<div class="aws-integration-notice notice notice-success" style="position:relative;display:flex;">';
                    $html .= '<div style="margin: 20px 20px 0 0;" class="aws-integration-notice--logo">';
                        $html .= '<img style="max-width:70px;border-radius:3px;" src="' . AWS_URL . 'assets/img/square-logo.png' . '">';
                    $html .= '</div>';
                    $html .= '<div class="aws-integration-notice--content">';
                        $html .= '<h2>Advanced Woo Search: ' . __( 'Integrations for your plugins', 'advanced-woo-search' ) . '</h2>';
                        $html .= '<p>' . $notice_top_message. '</p>';
                        $html .= '<ul style="list-style:disc;padding-left:20px;margin:15px 0 18px;">' . $notice_message. '</ul>';
                        $html .= '<a href="https://kramakit.com/plugins/advanced-woo-search/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=all_pro" target="_blank" class="button button-primary">' . __( 'All PRO Features', 'advanced-woo-search' ) . '</a>&nbsp;&nbsp;<a href="https://kramakit.com/plugins/advanced-woo-search/?utm_source=wp-plugin&utm_medium=integration_notice&utm_campaign=pricing" target="_blank" class="button button-primary">' . __( 'View Pricing', 'advanced-woo-search' ) . '</a>';
                        $html .= '<div style="margin-bottom:15px;"></div>';
                        $html .= '<a href="' . esc_url( $dismiss_link . $notice_id ) . '" title="' . __( 'Dismiss', 'advanced-woo-search'  ) . '" style="color:#787c82;text-decoration:none;font-size:16px;position:absolute;top:0;right:1px;border:none;margin:0;padding:9px;background:0 0;cursor:pointer;"><span style="font-size:16px;" class="dashicons dashicons-dismiss"></span></a>';
                    $html .= '</div>';
                $html .= '</div>';

                echo $html;

                $this->is_other_notice = true;

            }

        }

        /*
         * Ask for a plugin review
         */
        public function review_notice() {

            if ( $this->is_other_notice || ! $this->is_review_notice_page() || ! $this->is_review_notice_time() ) {
                return;
            }

            // Wait until the products index is completed. Version is saved only at the end of the indexing
            if ( ! AWS()->option_vars->get_reindex_version() ) {
                return;
            }

            // Show only one review notice at a time if Advanced Woo Labels is also used
            if ( did_action( 'awl_review_notice_displayed' ) ) {
                return;
            }

            $review_url = 'https://wordpress.org/support/plugin/advanced-woo-search/reviews/#new-post';
            $contact_url = 'https://kramakit.com/contact/?utm_source=wp-plugin&utm_medium=review_notice&utm_campaign=aws-help';

            /* translators: 1: plugin name, 2: period of time, e.g. "3 months" */
            $message = sprintf( esc_html__( 'Hi! You have been using %1$s for over %2$s now, awesome!', 'advanced-woo-search' ), '<strong>Advanced Woo Search</strong>', esc_html( $this->get_usage_period() ) );

            $message .= ' ' . esc_html__( 'If you have a moment, please consider leaving a review on WordPress.org. It helps other store owners find the plugin and helps us keep improving it.', 'advanced-woo-search' );

            /* translators: 1: opening link tag, 2: closing link tag */
            $message .= ' ' . sprintf( esc_html__( 'If you have any questions or feedback, send us a %1$smessage%2$s.', 'advanced-woo-search' ), '<a href="' . esc_url( $contact_url ) . '" target="_blank" rel="noopener noreferrer">', '</a>' );

            ?>

            <div class="aws-review-notice notice notice-info is-dismissible" style="display:flex;align-items:flex-start;padding:16px;padding-inline-end:38px;">
                <img src="<?php echo esc_url( AWS_URL . 'assets/img/square-logo.png' ); ?>" alt="" style="flex:none;width:64px;height:64px;margin-inline-end:20px;border-radius:3px;">
                <div>
                    <p style="margin:0 0 8px;padding:0;"><?php echo $message; ?></p>
                    <p style="margin:0 0 12px;padding:0;"><em>- <?php esc_html_e( 'Michael, founder of KramaKit', 'advanced-woo-search' ); ?></em></p>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px 18px;">
                        <a href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary" data-aws-review="hide"><?php esc_html_e( 'Leave a review', 'advanced-woo-search' ); ?></a>
                        <span><span class="dashicons dashicons-calendar-alt" aria-hidden="true" style="margin-inline-end:4px;"></span><a href="#" role="button" data-aws-review="later"><?php esc_html_e( 'Maybe later', 'advanced-woo-search' ); ?></a></span>
                        <span><span class="dashicons dashicons-no-alt" aria-hidden="true" style="margin-inline-end:4px;"></span><a href="#" role="button" data-aws-review="hide"><?php esc_html_e( "Don't show again", 'advanced-woo-search' ); ?></a></span>
                    </div>
                </div>
            </div>

            <script>
                jQuery( function( $ ) {
                    $( document ).on( 'click', '.aws-review-notice [data-aws-review], .aws-review-notice .notice-dismiss', function( e ) {
                        if ( $( this ).attr( 'href' ) === '#' ) {
                            e.preventDefault();
                        }
                        $.post( ajaxurl, {
                            action: 'aws-reviewNotice',
                            type: $( this ).data( 'aws-review' ) || 'hide',
                            _ajax_nonce: '<?php echo esc_js( wp_create_nonce( 'aws_review_notice' ) ); ?>'
                        } );
                        $( '.aws-review-notice' ).fadeOut( 200 );
                    } );
                } );
            </script>

            <?php

        }

        /*
         * Ajax hook to hide the review notice for the current user for two weeks or forever
         */
        public function hide_review_notice() {

            check_ajax_referer( 'aws_review_notice' );

            if ( ! current_user_can( AWS_Helpers::user_admin_capability() ) ) {
                wp_send_json_error( 'Insufficient permissions.' );
            }

            $is_later = isset( $_POST['type'] ) && $_POST['type'] === 'later';

            update_user_meta( get_current_user_id(), 'aws_review_notice', $is_later ? time() + 2 * WEEK_IN_SECONDS : 'hide' );

            wp_send_json_success( '1' );

        }

        /*
         * Check if the review notice can be displayed on the current page: dashboard, plugin settings
         */
        private function is_review_notice_page() {

            if ( ! current_user_can( AWS_Helpers::user_admin_capability() ) ) {
                return false;
            }

            if ( isset( $_GET['page'] ) && in_array( $_GET['page'], array( 'aws-options', 'aws-performance' ), true ) ) {
                return true;
            }

            $screen = get_current_screen();

            return $screen && $screen->id === 'dashboard';

        }

        /*
         * Check that the plugin is used for two weeks and the review notice is not hidden by the current user
         */
        private function is_review_notice_time() {

            $activation_time = (int) get_option( 'aws_activation_time' );

            if ( ! $activation_time || time() < $activation_time + 2 * WEEK_IN_SECONDS ) {
                return false;
            }

            $show_after = get_user_meta( get_current_user_id(), 'aws_review_notice', true );

            return $show_after !== 'hide' && time() >= (int) $show_after;

        }

        /*
         * Get for how long the plugin is used: number of full weeks, months or years
         */
        private function get_usage_period() {

            $days = ( time() - (int) get_option( 'aws_activation_time' ) ) / DAY_IN_SECONDS;

            $years = (int) floor( $days / 365.25 );
            $months = (int) floor( $days / 30.44 );
            $weeks = (int) floor( $days / 7 );

            if ( $years ) {
                /* translators: %s: number of years */
                return sprintf( $years > 1 ? __( '%s years', 'advanced-woo-search' ) : __( '%s year', 'advanced-woo-search' ), number_format_i18n( $years ) );
            }

            if ( $months ) {
                /* translators: %s: number of months */
                return sprintf( $months > 1 ? __( '%s months', 'advanced-woo-search' ) : __( '%s month', 'advanced-woo-search' ), number_format_i18n( $months ) );
            }

            /* translators: %s: number of weeks */
            return sprintf( __( '%s weeks', 'advanced-woo-search' ), number_format_i18n( $weeks ) );

        }

        /*
         * Add welcome notice
         */
        public function display_welcome_header() {

            if ( ! isset( $_GET['page'] ) || $_GET['page'] !== 'aws-options' ) {
                return;
            }

            if ( ! current_user_can( AWS_Helpers::user_admin_capability() ) ) {
                return;
            }

            $hide_notice = get_option( 'aws_hide_welcome_notice' );

            if ( ! $hide_notice || $hide_notice === 'true' ) {
                return;
            }

            echo AWS_Admin_Meta_Boxes::get_welcome_notice();

            $this->is_other_notice = true;

        }

        /*
         * Add reindex notice after index options change
         */
        public function display_reindex_message() {

            if ( ! isset( $_GET['page'] ) || $_GET['page'] !== 'aws-options' ) {
                return;
            }

            if ( ! isset( $_POST["Submit"] ) || ! current_user_can( AWS_Helpers::user_admin_capability() ) ) {
                return;
            }

            if ( isset( $_POST["index_variations"] ) || isset( $_POST["search_rule"] ) ) {
                echo AWS_Admin_Meta_Boxes::get_reindex_notice();

                $this->is_other_notice = true;
            }

        }

        /*
         * Hide admin notices
         */
        public function hide_notices() {

            if ( isset( $_GET['aws_hide_int_notices'] ) && $_GET['aws_hide_int_notices'] ) {
                $option = strpos( $_GET['aws_hide_int_notices'], '|' ) !== false ? explode('|', $_GET['aws_hide_int_notices'] ) : array( $_GET['aws_hide_int_notices'] );
                $option_current = get_option( 'aws_hide_int_notices' );
                $option = $option_current ? array_merge( $option_current, $option ) : $option;
                update_option( 'aws_hide_int_notices', $option, false );
            }

        }

        /*
         * Check plugin activation time
         */
        public function check_activation_time() {

            $activation_time = get_option( 'aws_activation_time' );
            $show_notices = false;

            if ( ! $activation_time ) {
                update_option( 'aws_activation_time', time(), 'no' );
            } else {
                $time_pass = time() - $activation_time;
                $days_pass = (int) round((($time_pass/24)/60)/60);
                if ( $days_pass && $days_pass > 7 ) {
                    $show_notices = true;
                }
            }

            return $show_notices;

        }

    }

endif;


add_action( 'init', 'AWS_Admin_Notices::instance' );