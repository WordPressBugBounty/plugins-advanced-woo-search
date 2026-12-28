// Advanced Woo Search module of Divi 5 Visual Builder: shows search form with its placeholder.
// Search form is rendered by server, like preview of gutenberg block
( function( vendor, divi ) {
    'use strict';

    var data = window.AdvancedWooSearchDiviModuleData;

    if ( ! data || ! vendor || ! divi || ! divi.moduleLibrary || ! divi.module || ! divi.rest ) {
        return;
    }

    var React = vendor.React;
    var el = React.createElement;
    var hooks = vendor.wp.hooks;
    var metadata = data.metadata;

    // search icon, like icon of gutenberg block. Modules list and layers draw module icons inside 16x16 box, like Divi module icons, so 24x24 icon is scaled to their size
    hooks.addFilter( 'divi.iconLibrary.icon.map', 'advancedWooSearch', function( icons ) {
        var map = Object.assign( {}, icons );
        map[ metadata.moduleIcon ] = {
            name: metadata.moduleIcon,
            viewBox: '0 0 16 16',
            component: function() {
                return el( 'path', { d: 'M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z', transform: 'translate(1.2 1.2) scale(0.6)' } );
            }
        };
        return map;
    } );

    function getValue( attrs, name ) {
        var value = attrs && attrs[ name ] && attrs[ name ].innerContent && attrs[ name ].innerContent.desktop ? attrs[ name ].innerContent.desktop.value : '';
        return typeof value === 'string' || typeof value === 'number' ? String( value ) : '';
    }

    function SearchEdit( props ) {

        var attrs = props.attrs;
        var elements = props.elements;
        var placeholder = getValue( attrs, 'placeholder' );
        var request = divi.rest.useFetch( null );
        var preview = null;

        React.useEffect( function() {

            var controller = new AbortController();

            // placeholder is typed letter by letter, so form is rendered again after typing pause
            var timer = setTimeout( function() {
                request.fetch( {
                    restRoute: '/wp/v2/block-renderer/advanced-woo-search/search-block?context=edit&attributes%5Bplaceholder%5D=' + encodeURIComponent( placeholder ),
                    method: 'GET',
                    signal: controller.signal
                } ).catch( function() {} );
            }, request.response ? 300 : 0 );

            return function() {
                clearTimeout( timer );
                controller.abort();
            };

        }, [ placeholder ] );

        // previous form is shown while new one is loaded. Search form doesn't work inside the builder
        if ( request.response && request.response.rendered ) {
            preview = el( 'div', { inert: '', dangerouslySetInnerHTML: { __html: request.response.rendered } } );
        }

        return el( divi.module.ModuleContainer, {
                attrs: attrs,
                elements: elements,
                id: props.id,
                name: props.name,
                stylesComponent: SearchStyles,
                scriptDataComponent: SearchScriptData
            },
            elements.styleComponents( { attrName: 'module' } ),
            preview
        );

    }

    // module design settings and custom CSS, like on frontend
    function SearchStyles( props ) {
        return el( divi.module.StyleContainer, { mode: props.mode, state: props.state, noStyleTag: props.noStyleTag },
            props.elements.style( {
                attrName: 'module',
                styleProps: {
                    disabledOn: {
                        disabledModuleVisibility: props.settings ? props.settings.disabledModuleVisibility : undefined
                    }
                }
            } ),
            el( divi.module.CssStyle, { selector: props.orderClass, attr: props.attrs ? props.attrs.css : undefined } )
        );
    }

    function SearchScriptData( props ) {
        return el( React.Fragment, null, props.elements.scriptData( { attrName: 'module' } ) );
    }

    hooks.addAction( 'divi.moduleLibrary.registerModuleLibraryStore.after', 'advancedWooSearch', function() {
        divi.moduleLibrary.registerModule( metadata, {
            conversionOutline: data.conversionOutline,
            renderers: {
                edit: SearchEdit
            }
        } );
    } );

}( window.vendor, window.divi ) );
