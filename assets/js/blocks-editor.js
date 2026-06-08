/**
 * Young Globes — block editor registration.
 *
 * Registers every theme block in the editor using ServerSideRender for a live
 * preview plus InspectorControls for editing. Written in plain ES5-ish JS with
 * wp.element.createElement so the theme needs no JSX/build step.
 *
 * @package YoungGlobes
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var ServerSideRender = wp.serverSideRender;
	var __ = wp.i18n.__;
	var blockEditor = wp.blockEditor;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var c = wp.components;

	/**
	 * Build a server-side rendered preview wrapped with block props.
	 */
	function preview( name, attributes ) {
		return el(
			'div',
			useBlockProps(),
			el( ServerSideRender, {
				block: name,
				attributes: attributes,
				className: 'yg-ssr',
			} )
		);
	}

	/**
	 * Helper: a text control bound to an attribute.
	 */
	function text( props, attr, label, opts ) {
		opts = opts || {};
		return el( opts.area ? c.TextareaControl : c.TextControl, {
			label: label,
			value: props.attributes[ attr ] || '',
			onChange: function ( v ) {
				var u = {};
				u[ attr ] = v;
				props.setAttributes( u );
			},
			__nextHasNoMarginBottom: true,
		} );
	}

	/**
	 * Helper: a media picker bound to mediaId / mediaUrl attributes.
	 */
	function media( props ) {
		return el(
			MediaUploadCheck,
			{},
			el( MediaUpload, {
				onSelect: function ( m ) {
					props.setAttributes( { mediaId: m.id, mediaUrl: m.url } );
				},
				allowedTypes: [ 'image' ],
				value: props.attributes.mediaId,
				render: function ( o ) {
					return el(
						c.Button,
						{ variant: 'secondary', onClick: o.open },
						props.attributes.mediaId
							? __( 'Replace image', 'youngglobes' )
							: __( 'Select image', 'youngglobes' )
					);
				},
			} )
		);
	}

	/**
	 * Generic registration helper.
	 *
	 * @param {string}   name       Block name.
	 * @param {Object}   attributes Attribute schema (mirrors block.json).
	 * @param {Function} panel      Returns inspector control children.
	 */
	function make( name, attributes, panel ) {
		registerBlockType( name, {
			apiVersion: 3,
			attributes: attributes,
			edit: function ( props ) {
				return el(
					Fragment,
					{},
					el(
						InspectorControls,
						{},
						el(
							c.PanelBody,
							{ title: __( 'Content', 'youngglobes' ), initialOpen: true },
							panel ? panel( props ) : null
						)
					),
					preview( name, props.attributes )
				);
			},
			save: function () {
				return null;
			},
		} );
	}

	/* ---- section-heading ---------------------------------------------------- */
	make(
		'youngglobes/section-heading',
		{
			eyebrow: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			text: { type: 'string', default: '' },
			align: { type: 'string', default: 'center' },
		},
		function ( p ) {
			return [
				text( p, 'eyebrow', __( 'Eyebrow', 'youngglobes' ) ),
				text( p, 'title', __( 'Title', 'youngglobes' ) ),
				text( p, 'text', __( 'Intro text', 'youngglobes' ), { area: true } ),
				el( c.SelectControl, {
					label: __( 'Alignment', 'youngglobes' ),
					value: p.attributes.align,
					options: [
						{ label: __( 'Center', 'youngglobes' ), value: 'center' },
						{ label: __( 'Left', 'youngglobes' ), value: 'left' },
					],
					onChange: function ( v ) {
						p.setAttributes( { align: v } );
					},
					__nextHasNoMarginBottom: true,
				} ),
			];
		}
	);

	/* ---- hero ---------------------------------------------------------------- */
	make(
		'youngglobes/hero',
		{
			eyebrow: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			subtitle: { type: 'string', default: '' },
			primaryLabel: { type: 'string', default: '' },
			primaryUrl: { type: 'string', default: '' },
			secondaryLabel: { type: 'string', default: '' },
			secondaryUrl: { type: 'string', default: '' },
			mediaId: { type: 'number', default: 0 },
			mediaUrl: { type: 'string', default: '' },
			badgeValue: { type: 'string', default: '' },
			badgeLabel: { type: 'string', default: '' },
			showMedia: { type: 'boolean', default: true },
		},
		function ( p ) {
			return [
				text( p, 'eyebrow', __( 'Eyebrow', 'youngglobes' ) ),
				text( p, 'title', __( 'Headline', 'youngglobes' ), { area: true } ),
				text( p, 'subtitle', __( 'Sub-text', 'youngglobes' ), { area: true } ),
				text( p, 'primaryLabel', __( 'Primary button', 'youngglobes' ) ),
				text( p, 'primaryUrl', __( 'Primary URL', 'youngglobes' ) ),
				text( p, 'secondaryLabel', __( 'Secondary button', 'youngglobes' ) ),
				text( p, 'secondaryUrl', __( 'Secondary URL', 'youngglobes' ) ),
				el( c.ToggleControl, {
					label: __( 'Show media panel', 'youngglobes' ),
					checked: !! p.attributes.showMedia,
					onChange: function ( v ) {
						p.setAttributes( { showMedia: v } );
					},
					__nextHasNoMarginBottom: true,
				} ),
				p.attributes.showMedia ? media( p ) : null,
				text( p, 'badgeValue', __( 'Badge value', 'youngglobes' ) ),
				text( p, 'badgeLabel', __( 'Badge label', 'youngglobes' ) ),
			];
		}
	);

	/* ---- stats --------------------------------------------------------------- */
	make(
		'youngglobes/stats',
		{
			tone: { type: 'string', default: 'light' },
			items: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				toneControl( p ),
				repeater( p, 'items', [ 'value', 'suffix', 'label' ], __( 'Stats', 'youngglobes' ) ),
			];
		}
	);

	/* ---- logos --------------------------------------------------------------- */
	make(
		'youngglobes/logos',
		{
			heading: { type: 'string', default: '' },
			names: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				text( p, 'heading', __( 'Heading', 'youngglobes' ) ),
				el( c.TextareaControl, {
					label: __( 'Logo names (one per line)', 'youngglobes' ),
					value: ( p.attributes.names || [] ).join( '\n' ),
					onChange: function ( v ) {
						p.setAttributes( {
							names: v.split( '\n' ).map( function ( s ) {
								return s.trim();
							} ).filter( Boolean ),
						} );
					},
					__nextHasNoMarginBottom: true,
				} ),
			];
		}
	);

	/* ---- services-grid ------------------------------------------------------- */
	make(
		'youngglobes/services-grid',
		{
			columns: { type: 'number', default: 3 },
			tone: { type: 'string', default: 'cream' },
			items: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				columnsControl( p, 2, 4 ),
				toneControl( p, [ 'cream', 'light', 'dark' ] ),
				el( 'p', { className: 'yg-help' }, __( 'Leave items empty to show the default service set, or add your own below.', 'youngglobes' ) ),
				repeater( p, 'items', [ 'icon', 'cat', 'title', 'desc' ], __( 'Services', 'youngglobes' ) ),
			];
		}
	);

	/* ---- case-studies -------------------------------------------------------- */
	make(
		'youngglobes/case-studies',
		{
			columns: { type: 'number', default: 3 },
			items: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				columnsControl( p, 2, 3 ),
				repeater( p, 'items', [ 'client', 'cat', 'desc', 'img', 'url' ], __( 'Case studies', 'youngglobes' ) ),
			];
		}
	);

	/* ---- feature-split ------------------------------------------------------- */
	make(
		'youngglobes/feature-split',
		{
			eyebrow: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			text: { type: 'string', default: '' },
			checks: { type: 'array', default: [] },
			mediaId: { type: 'number', default: 0 },
			mediaUrl: { type: 'string', default: '' },
			badgeValue: { type: 'string', default: '' },
			badgeLabel: { type: 'string', default: '' },
			mediaSide: { type: 'string', default: 'right' },
		},
		function ( p ) {
			return [
				text( p, 'eyebrow', __( 'Eyebrow', 'youngglobes' ) ),
				text( p, 'title', __( 'Title', 'youngglobes' ) ),
				text( p, 'text', __( 'Text', 'youngglobes' ), { area: true } ),
				el( c.TextareaControl, {
					label: __( 'Checklist (one per line)', 'youngglobes' ),
					value: ( p.attributes.checks || [] ).join( '\n' ),
					onChange: function ( v ) {
						p.setAttributes( {
							checks: v.split( '\n' ).map( function ( s ) {
								return s.trim();
							} ).filter( Boolean ),
						} );
					},
					__nextHasNoMarginBottom: true,
				} ),
				media( p ),
				text( p, 'badgeValue', __( 'Badge value', 'youngglobes' ) ),
				text( p, 'badgeLabel', __( 'Badge label', 'youngglobes' ) ),
				el( c.SelectControl, {
					label: __( 'Media side', 'youngglobes' ),
					value: p.attributes.mediaSide,
					options: [
						{ label: __( 'Right', 'youngglobes' ), value: 'right' },
						{ label: __( 'Left', 'youngglobes' ), value: 'left' },
					],
					onChange: function ( v ) {
						p.setAttributes( { mediaSide: v } );
					},
					__nextHasNoMarginBottom: true,
				} ),
			];
		}
	);

	/* ---- process-steps ------------------------------------------------------- */
	make(
		'youngglobes/process-steps',
		{
			tone: { type: 'string', default: 'light' },
			items: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				toneControl( p ),
				repeater( p, 'items', [ 'title', 'desc' ], __( 'Steps', 'youngglobes' ) ),
			];
		}
	);

	/* ---- cta-band ------------------------------------------------------------ */
	make(
		'youngglobes/cta-band',
		{
			eyebrow: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			text: { type: 'string', default: '' },
			primaryLabel: { type: 'string', default: '' },
			primaryUrl: { type: 'string', default: '' },
			secondaryLabel: { type: 'string', default: '' },
			secondaryUrl: { type: 'string', default: '' },
			checks: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				text( p, 'eyebrow', __( 'Eyebrow', 'youngglobes' ) ),
				text( p, 'title', __( 'Title', 'youngglobes' ), { area: true } ),
				text( p, 'text', __( 'Text', 'youngglobes' ), { area: true } ),
				text( p, 'primaryLabel', __( 'Primary button', 'youngglobes' ) ),
				text( p, 'primaryUrl', __( 'Primary URL', 'youngglobes' ) ),
				text( p, 'secondaryLabel', __( 'Secondary button', 'youngglobes' ) ),
				text( p, 'secondaryUrl', __( 'Secondary URL', 'youngglobes' ) ),
				el( c.TextareaControl, {
					label: __( 'Checklist (one per line)', 'youngglobes' ),
					value: ( p.attributes.checks || [] ).join( '\n' ),
					onChange: function ( v ) {
						p.setAttributes( {
							checks: v.split( '\n' ).map( function ( s ) {
								return s.trim();
							} ).filter( Boolean ),
						} );
					},
					__nextHasNoMarginBottom: true,
				} ),
			];
		}
	);

	/* ---- testimonials -------------------------------------------------------- */
	make(
		'youngglobes/testimonials',
		{
			items: { type: 'array', default: [] },
		},
		function ( p ) {
			return [
				el( 'p', { className: 'yg-help' }, __( 'Leave empty to show sample testimonials.', 'youngglobes' ) ),
				repeater( p, 'items', [ 'quote', 'name', 'role', 'img' ], __( 'Testimonials', 'youngglobes' ) ),
			];
		}
	);

	/* ---- resource-grid (dynamic CPT) ---------------------------------------- */
	make(
		'youngglobes/resource-grid',
		{
			heading: { type: 'string', default: '' },
			count: { type: 'number', default: 3 },
			columns: { type: 'number', default: 3 },
			resourceType: { type: 'string', default: '' },
			priorityTopic: { type: 'string', default: '' },
			showFilters: { type: 'boolean', default: false },
		},
		function ( p ) {
			return [
				text( p, 'heading', __( 'Heading', 'youngglobes' ) ),
				el( c.RangeControl, {
					label: __( 'Number of resources', 'youngglobes' ),
					value: p.attributes.count,
					min: 1,
					max: 12,
					onChange: function ( v ) {
						p.setAttributes( { count: v } );
					},
					__nextHasNoMarginBottom: true,
				} ),
				columnsControl( p, 2, 4 ),
				text( p, 'resourceType', __( 'Filter: Resource Type slug', 'youngglobes' ) ),
				text( p, 'priorityTopic', __( 'Filter: Priority Topic slug', 'youngglobes' ) ),
			];
		}
	);

	/* ---- shared control factories ------------------------------------------- */
	function toneControl( p, opts ) {
		var options = ( opts || [ 'light', 'dark' ] ).map( function ( v ) {
			return { label: v.charAt( 0 ).toUpperCase() + v.slice( 1 ), value: v };
		} );
		return el( c.SelectControl, {
			label: __( 'Tone', 'youngglobes' ),
			value: p.attributes.tone,
			options: options,
			onChange: function ( v ) {
				p.setAttributes( { tone: v } );
			},
			__nextHasNoMarginBottom: true,
		} );
	}

	function columnsControl( p, min, max ) {
		return el( c.RangeControl, {
			label: __( 'Columns', 'youngglobes' ),
			value: p.attributes.columns,
			min: min,
			max: max,
			onChange: function ( v ) {
				p.setAttributes( { columns: v } );
			},
			__nextHasNoMarginBottom: true,
		} );
	}

	/**
	 * A minimal repeater: edits an array of objects via a textarea of JSON-ish
	 * lines ("field: value | field: value"). Kept simple so the theme stays
	 * build-free; power users can also use the demo defaults by leaving empty.
	 */
	function repeater( p, attr, fields, label ) {
		var items = p.attributes[ attr ] || [];

		var rows = items.map( function ( item, index ) {
			var controls = fields.map( function ( f ) {
				return el( c.TextControl, {
					label: f,
					value: item[ f ] || '',
					onChange: function ( v ) {
						var next = items.slice();
						next[ index ] = Object.assign( {}, next[ index ] );
						next[ index ][ f ] = v;
						var u = {};
						u[ attr ] = next;
						p.setAttributes( u );
					},
					__nextHasNoMarginBottom: true,
				} );
			} );
			controls.push(
				el(
					c.Button,
					{
						isDestructive: true,
						variant: 'tertiary',
						onClick: function () {
							var next = items.slice();
							next.splice( index, 1 );
							var u = {};
							u[ attr ] = next;
							p.setAttributes( u );
						},
					},
					__( 'Remove', 'youngglobes' )
				)
			);
			return el( c.Card, { size: 'small', style: { marginBottom: '8px' } }, el( c.CardBody, {}, controls ) );
		} );

		rows.push(
			el(
				c.Button,
				{
					variant: 'secondary',
					onClick: function () {
						var next = items.slice();
						next.push( {} );
						var u = {};
						u[ attr ] = next;
						p.setAttributes( u );
					},
				},
				__( 'Add item', 'youngglobes' )
			)
		);

		return el( 'div', { className: 'yg-repeater' }, el( 'p', { style: { fontWeight: 600 } }, label ), rows );
	}
} )( window.wp );
