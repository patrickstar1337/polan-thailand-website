/**
 * Editor side of the POLAN blocks.
 *
 * Plain JavaScript using the packages WordPress already loads in the editor
 * (wp.blocks, wp.element, ...), so there is no build step. Each block shows
 * a live preview rendered by its render.php (ServerSideRender), plus simple
 * settings in the block sidebar.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var be = wp.blockEditor;
	var c = wp.components;
	var useSelect = wp.data.useSelect;
	var ServerSideRender = wp.serverSideRender;

	function preview( name, attributes, extra ) {
		return el( ServerSideRender, Object.assign( { block: name, attributes: attributes }, extra || {} ) );
	}

	/** Published products, for the pickers. */
	function useProducts() {
		return useSelect( function ( select ) {
			return select( 'core' ).getEntityRecords( 'postType', 'polan_product', {
				per_page: 100,
				status: 'publish',
				orderby: 'title',
				order: 'asc',
				_fields: 'id,slug,title,meta',
			} );
		}, [] );
	}

	function productTitle( p ) {
		return ( p.title && ( p.title.rendered || p.title.raw ) ) || p.slug;
	}

	/** Tick boxes to choose several products; order follows the order of ticking. */
	function ProductChecklist( props ) {
		var products = useProducts();
		if ( ! products ) {
			return el( c.Spinner );
		}
		if ( ! products.length ) {
			return el( 'p', null, __( 'No published products yet.', 'polan-thailand-core' ) );
		}
		return el(
			'div',
			{ className: 'polan-editor-checklist' },
			products.map( function ( p ) {
				var checked = props.value.indexOf( p.slug ) !== -1;
				return el( c.CheckboxControl, {
					key: p.id,
					label: productTitle( p ),
					checked: checked,
					__nextHasNoMarginBottom: true,
					onChange: function ( on ) {
						var next = props.value.filter( function ( s ) {
							return s !== p.slug;
						} );
						if ( on ) {
							next.push( p.slug );
						}
						props.onChange( next );
					},
				} );
			} )
		);
	}

	function ProductSelect( props ) {
		var products = useProducts();
		if ( ! products ) {
			return el( c.Spinner );
		}
		var options = [ { value: '', label: __( '— Select —', 'polan-thailand-core' ) } ].concat(
			products
				.filter( function ( p ) {
					return ! props.filter || props.filter( p );
				} )
				.map( function ( p ) {
					return { value: p.slug, label: productTitle( p ) };
				} )
		);
		return el( c.SelectControl, {
			label: props.label,
			value: props.value,
			options: options,
			onChange: props.onChange,
			__nextHasNoMarginBottom: true,
			__next40pxDefaultSize: true,
		} );
	}

	function text( label, value, onChange, help ) {
		return el( c.TextControl, {
			label: label,
			value: value || '',
			help: help,
			onChange: onChange,
			__nextHasNoMarginBottom: true,
			__next40pxDefaultSize: true,
		} );
	}

	// Product catalogue: preview of the grid, plus an editable promo card.
	registerBlockType( 'polan/product-catalogue', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps();
			var innerProps = be.useInnerBlocksProps(
				{ className: 'polan-catalogue__promo-editor' },
				{
					template: [
						[ 'core/group', { className: 'polan-promo-card', backgroundColor: 'navy', textColor: 'paper' }, [
							[ 'core/heading', { level: 3, placeholder: __( 'Promo heading', 'polan-thailand-core' ) } ],
							[ 'core/paragraph', { placeholder: __( 'Promo text', 'polan-thailand-core' ) } ],
						] ],
					],
					templateLock: false,
				}
			);
			return el(
				'div',
				blockProps,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Catalogue', 'polan-thailand-core' ) },
						el( c.RangeControl, {
							label: __( 'Products before "Show all"', 'polan-thailand-core' ),
							value: props.attributes.perPage,
							min: 4,
							max: 48,
							onChange: function ( v ) {
								props.setAttributes( { perPage: v } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					{ className: 'polan-editor-note' },
					el( 'strong', null, __( 'Promo card', 'polan-thailand-core' ) ),
					' — ',
					__( 'shown in the grid when no filter or search is active. Products come from Products in the admin menu.', 'polan-thailand-core' )
				),
				el( 'div', innerProps ),
				el( 'div', { className: 'polan-editor-preview', inert: '' }, preview( 'polan/product-catalogue', props.attributes ) )
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		},
	} );

	registerBlockType( 'polan/product-search', {
		edit: function ( props ) {
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Search box', 'polan-thailand-core' ) },
						text( __( 'Placeholder text', 'polan-thailand-core' ), props.attributes.label, function ( v ) {
							props.setAttributes( { label: v } );
						} )
					)
				),
				el( 'div', { inert: '' }, preview( 'polan/product-search', props.attributes ) )
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'polan/product-feature', {
		edit: function ( props ) {
			var a = props.attributes;
			function set( key ) {
				return function ( v ) {
					var o = {};
					o[ key ] = v;
					props.setAttributes( o );
				};
			}
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Text', 'polan-thailand-core' ) },
						text( __( 'Step number', 'polan-thailand-core' ), a.step, set( 'step' ) ),
						text( __( 'Step name', 'polan-thailand-core' ), a.label, set( 'label' ) ),
						text( __( 'Title', 'polan-thailand-core' ), a.title, set( 'title' ) ),
						text( __( 'Note under the list', 'polan-thailand-core' ), a.note, set( 'note' ) ),
						el( c.SelectControl, {
							label: __( 'Show products as', 'polan-thailand-core' ),
							value: a.display,
							options: [
								{ value: 'list', label: __( 'A list of names', 'polan-thailand-core' ) },
								{ value: 'options', label: __( 'Strength buttons (from the first product)', 'polan-thailand-core' ) },
							],
							onChange: set( 'display' ),
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
						el( c.SelectControl, {
							label: __( 'Detail at the end of each row', 'polan-thailand-core' ),
							value: a.detail,
							options: [
								{ value: 'summary', label: __( 'Card note (else pack size)', 'polan-thailand-core' ) },
								{ value: 'size', label: __( 'Pack size', 'polan-thailand-core' ) },
								{ value: 'term', label: __( 'Hair condition or series', 'polan-thailand-core' ) },
							],
							onChange: set( 'detail' ),
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} )
					),
					el(
						c.PanelBody,
						{ title: __( 'Products', 'polan-thailand-core' ) },
						el( ProductChecklist, { value: a.products || [], onChange: set( 'products' ) } ),
						el( ProductSelect, {
							label: __( 'Photo from', 'polan-thailand-core' ),
							value: a.imageProduct,
							onChange: set( 'imageProduct' ),
							filter: function ( p ) {
								return ( a.products || [] ).indexOf( p.slug ) !== -1;
							},
						} )
					)
				),
				preview( 'polan/product-feature', a )
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'polan/product-shades', {
		edit: function ( props ) {
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Product', 'polan-thailand-core' ) },
						el( ProductSelect, {
							label: __( 'Product with named shades', 'polan-thailand-core' ),
							value: props.attributes.product,
							onChange: function ( v ) {
								props.setAttributes( { product: v } );
							},
							filter: function ( p ) {
								return p.meta && p.meta.polan_shades && p.meta.polan_shades.length;
							},
						} )
					)
				),
				preview( 'polan/product-shades', props.attributes )
			);
		},
		save: function () {
			return null;
		},
	} );

	// Blocks for the product page template: preview only, plus text settings.
	[ 'polan/product-tags', 'polan/product-breadcrumbs' ].forEach( function ( name ) {
		registerBlockType( name, {
			edit: function ( props ) {
				return el( 'div', be.useBlockProps(), preview( name, props.attributes, { urlQueryArgs: { post_id: props.context.postId } } ) );
			},
			save: function () {
				return null;
			},
		} );
	} );

	registerBlockType( 'polan/product-facts', {
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Still to confirm row', 'polan-thailand-core' ) },
						text( __( 'Label', 'polan-thailand-core' ), a.pendingLabel, function ( v ) {
							props.setAttributes( { pendingLabel: v } );
						}, __( 'Leave empty to hide the row.', 'polan-thailand-core' ) ),
						text( __( 'Value', 'polan-thailand-core' ), a.pendingValue, function ( v ) {
							props.setAttributes( { pendingValue: v } );
						} )
					)
				),
				preview( 'polan/product-facts', a, { urlQueryArgs: { post_id: props.context.postId } } )
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'polan/related-products', {
		edit: function ( props ) {
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Related products', 'polan-thailand-core' ) },
						el( c.RangeControl, {
							label: __( 'How many', 'polan-thailand-core' ),
							value: props.attributes.count,
							min: 2,
							max: 8,
							onChange: function ( v ) {
								props.setAttributes( { count: v } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				preview( 'polan/related-products', props.attributes, { urlQueryArgs: { post_id: props.context.postId } } )
			);
		},
		save: function () {
			return null;
		},
	} );

	registerBlockType( 'polan/interest-form', {
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Form', 'polan-thailand-core' ) },
						el( c.TextareaControl, {
							label: __( 'Topics (one per line)', 'polan-thailand-core' ),
							value: a.topics,
							onChange: function ( v ) {
								props.setAttributes( { topics: v } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						text( __( 'Button text', 'polan-thailand-core' ), a.buttonLabel, function ( v ) {
							props.setAttributes( { buttonLabel: v } );
						} ),
						el( c.TextareaControl, {
							label: __( 'Notice above the button', 'polan-thailand-core' ),
							value: a.notice,
							onChange: function ( v ) {
								props.setAttributes( { notice: v } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el( 'div', be.useBlockProps(), el( 'div', { inert: '' }, preview( 'polan/interest-form', a ) ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
