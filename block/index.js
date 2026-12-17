/**
 * Gaplessly Booking block, editor side. Plain ES5 against the wp globals so the
 * plugin ships its source as-is, with no build step.
 *
 * The editor shows a placeholder, not the live form: the form only loads on
 * sites the venue has allowed, and the editor runs on the admin address.
 * The block is dynamic (save returns null); PHP prints the tag on the page.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var c = wp.components;

	var SLUG = /^[a-z0-9](?:[a-z0-9-]{0,46}[a-z0-9])?$/;

	wp.blocks.registerBlockType( 'gaplessly/booking', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var slugOk = a.slug === '' || SLUG.test( a.slug );
			var popup = a.mode === 'popup';

			var panel = el(
				InspectorControls,
				null,
				el(
					c.PanelBody,
					{ title: __( 'Booking form', 'gaplessly-booking' ) },
					el( c.TextControl, {
						label: __( 'Booking page name', 'gaplessly-booking' ),
						help: slugOk
							? __( 'Leave empty to use the one in Settings > Gaplessly.', 'gaplessly-booking' )
							: __( 'Use lowercase letters, numbers and dashes, for example your-venue.', 'gaplessly-booking' ),
						value: a.slug,
						onChange: function ( v ) {
							set( { slug: v.trim().toLowerCase() } );
						},
					} ),
					el( c.SelectControl, {
						label: __( 'Show as', 'gaplessly-booking' ),
						value: a.mode,
						options: [
							{ label: __( 'Form on the page', 'gaplessly-booking' ), value: 'inline' },
							{ label: __( 'Book now button', 'gaplessly-booking' ), value: 'popup' },
						],
						onChange: function ( v ) {
							set( { mode: v } );
						},
					} ),
					popup &&
						el( c.TextControl, {
							label: __( 'Button text', 'gaplessly-booking' ),
							placeholder: __( 'Book now', 'gaplessly-booking' ),
							value: a.label,
							onChange: function ( v ) {
								set( { label: v } );
							},
						} ),
					popup &&
						el( c.SelectControl, {
							label: __( 'Button corner', 'gaplessly-booking' ),
							value: a.position,
							options: [
								{ label: __( 'Bottom right', 'gaplessly-booking' ), value: 'right' },
								{ label: __( 'Bottom left', 'gaplessly-booking' ), value: 'left' },
							],
							onChange: function ( v ) {
								set( { position: v } );
							},
						} ),
					popup &&
						el(
							c.BaseControl,
							{ label: __( 'Button colour', 'gaplessly-booking' ), id: 'gaplessly-booking-color' },
							el( c.ColorPalette, {
								value: a.color,
								clearable: true,
								onChange: function ( v ) {
									set( { color: v || '' } );
								},
							} )
						)
				)
			);

			var summary = popup
				? __( 'A Book now button in the corner of the page opens your booking form.', 'gaplessly-booking' )
				: __( 'Your booking form appears here on the published page.', 'gaplessly-booking' );

			return el(
				'div',
				useBlockProps(),
				panel,
				el( c.Placeholder, {
					icon: 'calendar-alt',
					label: __( 'Gaplessly Booking', 'gaplessly-booking' ) + ( a.slug && slugOk ? ': ' + a.slug : '' ),
					instructions: summary,
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
