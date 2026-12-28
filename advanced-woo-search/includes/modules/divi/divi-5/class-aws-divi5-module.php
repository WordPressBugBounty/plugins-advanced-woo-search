<?php
/**
 * Divi 5 search form module
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! class_exists( 'AWS_Divi5_Module' ) ) :

    /**
     * Native Divi 5 module that shows plugin search form. Divi 4 module 'aws' stays for Divi 4 builder,
     * Divi 5 converts its layouts to this module with conversion-outline.json
     */
    class AWS_Divi5_Module {

        /**
         * @var string Visual Builder script of Divi 5 module
         */
        const SCRIPT = 'advanced-woo-search-divi-module';

        /**
         * @var AWS_Divi5_Module The single instance of the class
         */
        protected static $_instance = null;

        /**
         * Main AWS_Divi5_Module Instance
         *
         * Ensures only one instance of AWS_Divi5_Module is loaded or can be loaded.
         *
         * @static
         * @return AWS_Divi5_Module - Main instance
         */
        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }
            return self::$_instance;
        }

        /**
         * Constructor
         */
        public function __construct() {

            // Divi 5 runs 'divi_module_library_modules_dependency_tree' on init with priority 0, before plugin integrations are loaded,
            // so module is registered on 'init' directly
            add_action( 'init', array( $this, 'register_module' ) );
            add_action( 'divi_visual_builder_assets_before_enqueue_scripts', array( $this, 'register_builder_script' ) );

        }

        /*
         * Register Divi 5 module. Its Visual Builder script gets module metadata from server
         */
        public function register_module() {

            if ( ! class_exists( '\ET\Builder\Packages\ModuleLibrary\ModuleRegistration' ) ) {
                return;
            }

            \ET\Builder\Packages\ModuleLibrary\ModuleRegistration::register_module(
                AWS_DIR . 'includes/modules/divi/divi-5/',
                array(
                    'render_callback' => array( $this, 'module_render' ),
                )
            );

        }

        /*
         * Register Visual Builder script of Divi 5 module. Translated texts are added to module metadata
         */
        public function register_builder_script() {

            if ( ! class_exists( '\ET\Builder\VisualBuilder\Assets\PackageBuildManager' ) ) {
                return;
            }

            $metadata = $this->get_json( 'module.json' );

            $metadata['title'] = __( 'Advanced Woo Search', 'advanced-woo-search' );
            $metadata['titles'] = __( 'Advanced Woo Search', 'advanced-woo-search' );
            $metadata['attributes']['module']['default']['meta']['adminLabel']['desktop']['value'] = __( 'Advanced Woo Search', 'advanced-woo-search' );
            $metadata['settings']['groups']['contentMainContent']['component']['props']['groupLabel'] = __( 'Search Form', 'advanced-woo-search' );

            $placeholder_item = &$metadata['attributes']['placeholder']['settings']['innerContent']['item'];
            $placeholder_item['label'] = __( 'Placeholder', 'advanced-woo-search' );
            $placeholder_item['description'] = __( 'Add placeholder text or leave empty to use default.', 'advanced-woo-search' );
            unset( $placeholder_item );

            \ET\Builder\VisualBuilder\Assets\PackageBuildManager::register_package_build(
                array(
                    'name'    => self::SCRIPT,
                    'version' => AWS_VERSION,
                    'script'  => array(
                        'src'                => AWS_URL . 'includes/modules/divi/divi-5/aws-divi-module.js',
                        'deps'               => array( 'divi-module-library', 'divi-vendor-wp-hooks' ),
                        'enqueue_top_window' => false,
                        'enqueue_app_window' => true,
                        'data_app_window'    => array(
                            'metadata'          => $metadata,
                            'conversionOutline' => $this->get_json( 'conversion-outline.json' ),
                        ),
                    ),
                )
            );

        }

        /*
         * Render Divi 5 module. Visual Builder shows module by its script
         * @param array $attrs Module attributes
         * @param string $content Module content
         * @param WP_Block $block Parsed block
         * @param \ET\Builder\Packages\Module\Options\Element\ModuleElements $elements Module elements
         * @return string
         */
        public function module_render( $attrs, $content, $block, $elements ) {

            if ( ! function_exists( 'aws_get_search_form' ) ) {
                return '';
            }

            $placeholder = isset( $attrs['placeholder']['innerContent']['desktop']['value'] ) ? $attrs['placeholder']['innerContent']['desktop']['value'] : '';
            $args = is_string( $placeholder ) && $placeholder !== '' ? array( 'placeholder' => $placeholder ) : array();

            $search_form = aws_get_search_form( false, $args );

            if ( ! $search_form ) {
                return '';
            }

            $parent = \ET\Builder\FrontEnd\BlockParser\BlockParserStore::get_parent( $block->parsed_block['id'], $block->parsed_block['storeInstance'] );

            // background component shows background video and parallax image of module
            $children = \ET\Builder\Packages\Module\Options\Element\ElementComponents::component(
                array(
                    'attrs'         => isset( $attrs['module']['decoration'] ) ? $attrs['module']['decoration'] : array(),
                    'id'            => $block->parsed_block['id'],
                    'orderIndex'    => $block->parsed_block['orderIndex'],
                    'storeInstance' => $block->parsed_block['storeInstance'],
                )
            );

            return \ET\Builder\Packages\Module\Module::render(
                array(
                    'orderIndex'          => $block->parsed_block['orderIndex'],
                    'storeInstance'       => $block->parsed_block['storeInstance'],
                    'id'                  => $block->parsed_block['id'],
                    'name'                => $block->block_type->name,
                    'moduleCategory'      => $block->block_type->category,
                    'attrs'               => $attrs,
                    'elements'            => $elements,
                    'stylesComponent'     => array( $this, 'module_styles' ),
                    'scriptDataComponent' => array( $this, 'module_script_data' ),
                    'parentAttrs'         => isset( $parent->attrs ) ? $parent->attrs : array(),
                    'parentId'            => isset( $parent->id ) ? $parent->id : '',
                    'parentName'          => isset( $parent->blockName ) ? $parent->blockName : '',
                    'children'            => $children . $search_form,
                )
            );

        }

        /*
         * Divi 5 module styles: module design settings and custom CSS
         * @param array $args Styles arguments
         */
        public function module_styles( $args ) {

            $attrs = isset( $args['attrs'] ) ? $args['attrs'] : array();
            $elements = $args['elements'];
            $settings = isset( $args['settings'] ) ? $args['settings'] : array();
            $default_attrs = isset( $args['defaultPrintedStyleAttrs'] ) ? $args['defaultPrintedStyleAttrs'] : array();

            \ET\Builder\FrontEnd\Module\Style::add(
                array(
                    'id'            => $args['id'],
                    'name'          => $args['name'],
                    'orderIndex'    => $args['orderIndex'],
                    'storeInstance' => $args['storeInstance'],
                    'styles'        => array(
                        $elements->style(
                            array(
                                'attrName'   => 'module',
                                'styleProps' => array(
                                    'defaultPrintedStyleAttrs' => isset( $default_attrs['module']['decoration'] ) ? $default_attrs['module']['decoration'] : array(),
                                    'disabledOn'               => array(
                                        'disabledModuleVisibility' => isset( $settings['disabledModuleVisibility'] ) ? $settings['disabledModuleVisibility'] : null,
                                    ),
                                ),
                            )
                        ),
                        \ET\Builder\Packages\Module\Options\Css\CssStyle::style(
                            array(
                                'selector' => $args['orderClass'],
                                'attr'     => isset( $attrs['css'] ) ? $attrs['css'] : array(),
                            )
                        ),
                    ),
                )
            );

        }

        /*
         * Divi 5 module script data: animation, sticky and scroll effects of module design settings
         * @param array $args Script data arguments
         */
        public function module_script_data( $args ) {

            \ET\Builder\Packages\Module\Options\Element\ElementScriptData::set(
                array(
                    'id'            => isset( $args['id'] ) ? $args['id'] : '',
                    'selector'      => isset( $args['selector'] ) ? $args['selector'] : '',
                    'attrs'         => isset( $args['attrs']['module']['decoration'] ) ? $args['attrs']['module']['decoration'] : array(),
                    'storeInstance' => isset( $args['storeInstance'] ) ? $args['storeInstance'] : null,
                )
            );

        }

        /*
         * Decoded JSON file of Divi 5 module
         * @param string $file File name
         * @return array
         */
        private function get_json( $file ) {
            $data = json_decode( (string) file_get_contents( AWS_DIR . 'includes/modules/divi/divi-5/' . $file ), true );
            return is_array( $data ) ? $data : array();
        }

    }

endif;

AWS_Divi5_Module::instance();
