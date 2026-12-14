/**
 * Easy Maintenance Mode — block editor UI.
 *
 * Written without JSX so it runs without a build step. All blocks are dynamic:
 * attributes live in block.json and markup is rendered by each block's render.php.
 * The edit views below mirror that markup so blocks.css styles both.
 */
( function ( wp ) {
	'use strict';

	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment } = wp.element;
	const { __ } = wp.i18n;
	const {
		useBlockProps,
		RichText,
		InspectorControls,
		MediaUpload,
		MediaUploadCheck,
		InnerBlocks,
		URLInput,
	} = wp.blockEditor;
	const {
		PanelBody,
		SelectControl,
		RangeControl,
		TextControl,
		TextareaControl,
		Button,
		Notice,
		BaseControl,
	} = wp.components;

	const data = window.emmBlocks || {};
	const TD = 'easy-maintainance-mode';

	/* ------------------------------------------------------------------ */
	/* Shared helpers                                                       */
	/* ------------------------------------------------------------------ */

	const BG_OPTIONS = [
		{ label: __( 'None', TD ), value: 'none' },
		{ label: __( 'Primary', TD ), value: 'primary' },
		{ label: __( 'Secondary', TD ), value: 'secondary' },
		{ label: __( 'Accent', TD ), value: 'accent' },
	];

	function bgClass( value ) {
		return value && value !== 'none' ? 'has-emm-bg-' + value : '';
	}

	function cx() {
		return Array.prototype.slice.call( arguments ).filter( Boolean ).join( ' ' );
	}

	function BackgroundControl( props ) {
		return el( SelectControl, {
			label: props.label || __( 'Background color', TD ),
			value: props.value,
			options: props.options || BG_OPTIONS,
			onChange: props.onChange,
			help: __( 'Colors come from Settings › Easy Maintenance Mode.', TD ),
			__nextHasNoMarginBottom: true,
		} );
	}

	/**
	 * Media picker with preview, replace and remove buttons.
	 */
	function MediaField( props ) {
		const type = props.type || 'image';

		return el(
			BaseControl,
			{ label: props.label, __nextHasNoMarginBottom: true },
			el(
				'div',
				{ className: 'emm-media-field' },
				props.url &&
					( type === 'video'
						? el( 'video', { src: props.url, muted: true, className: 'emm-media-field__preview' } )
						: el( 'img', { src: props.url, alt: '', className: 'emm-media-field__preview' } ) ),
				el(
					MediaUploadCheck,
					null,
					el( MediaUpload, {
						allowedTypes: [ type ],
						value: props.id,
						onSelect: props.onSelect,
						render: ( obj ) =>
							el(
								Button,
								{ variant: 'secondary', onClick: obj.open },
								props.url ? __( 'Replace', TD ) : __( 'Select', TD ) + ' ' + type
							),
					} )
				),
				props.url &&
					el(
						Button,
						{ variant: 'tertiary', isDestructive: true, onClick: props.onRemove },
						__( 'Remove', TD )
					)
			)
		);
	}

	function ButtonControls( props ) {
		const a = props.attributes;
		return el(
			PanelBody,
			{ title: __( 'Button', TD ), initialOpen: false },
			el( TextControl, {
				label: __( 'Button text', TD ),
				value: a.buttonText,
				onChange: ( v ) => props.setAttributes( { buttonText: v } ),
				help: __( 'Leave empty to hide the button.', TD ),
			} ),
			el(
				BaseControl,
				{ label: __( 'Button link', TD ) },
				el( URLInput, {
					value: a.buttonUrl,
					onChange: ( v ) => props.setAttributes( { buttonUrl: v } ),
					__nextHasNoMarginBottom: true,
				} )
			)
		);
	}

	function ButtonPreview( a ) {
		return a.buttonText
			? el( 'span', { className: 'emm-button' }, a.buttonText )
			: null;
	}

	const blockIcon = ( dashicon ) => ( { src: dashicon, foreground: '#f97316' } );

	/* ------------------------------------------------------------------ */
	/* Hero — Image                                                         */
	/* ------------------------------------------------------------------ */

	registerBlockType( 'emm/hero', {
		icon: blockIcon( 'align-pull-right' ),
		edit( { attributes: a, setAttributes } ) {
			const blockProps = useBlockProps( {
				className: cx(
					'emm-hero',
					'emm-hero--image-' + a.imagePosition,
					bgClass( a.background ),
					! a.imageUrl && 'emm-hero--no-image'
				),
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Layout', TD ) },
						el( MediaField, {
							label: __( 'Image', TD ),
							id: a.imageId,
							url: a.imageUrl,
							onSelect: ( m ) => setAttributes( { imageId: m.id, imageUrl: m.url, imageAlt: m.alt || '' } ),
							onRemove: () => setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ),
						} ),
						a.imageUrl &&
							el( TextControl, {
								label: __( 'Alt text', TD ),
								value: a.imageAlt,
								onChange: ( v ) => setAttributes( { imageAlt: v } ),
							} ),
						el( SelectControl, {
							label: __( 'Image position', TD ),
							value: a.imagePosition,
							options: [
								{ label: __( 'Right', TD ), value: 'right' },
								{ label: __( 'Left', TD ), value: 'left' },
							],
							onChange: ( v ) => setAttributes( { imagePosition: v } ),
						} ),
						el( BackgroundControl, {
							value: a.background,
							onChange: ( v ) => setAttributes( { background: v } ),
						} )
					),
					el( ButtonControls, { attributes: a, setAttributes } )
				),
				el(
					'section',
					blockProps,
					el(
						'div',
						{ className: 'emm-hero__inner' },
						el(
							'div',
							{ className: 'emm-hero__text' },
							el( RichText, {
								tagName: 'h1',
								className: 'emm-hero__heading',
								value: a.heading,
								placeholder: __( 'Heading…', TD ),
								allowedFormats: [ 'core/bold', 'core/italic' ],
								onChange: ( v ) => setAttributes( { heading: v } ),
							} ),
							el( RichText, {
								tagName: 'p',
								className: 'emm-hero__description',
								value: a.description,
								placeholder: __( 'Description…', TD ),
								onChange: ( v ) => setAttributes( { description: v } ),
							} ),
							ButtonPreview( a )
						),
						a.imageUrl
							? el(
									'figure',
									{ className: 'emm-hero__media' },
									el( 'img', { className: 'emm-hero__image', src: a.imageUrl, alt: a.imageAlt } )
							  )
							: el(
									MediaUploadCheck,
									null,
									el( MediaUpload, {
										allowedTypes: [ 'image' ],
										onSelect: ( m ) => setAttributes( { imageId: m.id, imageUrl: m.url, imageAlt: m.alt || '' } ),
										render: ( obj ) =>
											el(
												'button',
												{ type: 'button', className: 'emm-hero__placeholder', onClick: obj.open },
												__( '+ Add image', TD )
											),
									} )
							  )
					)
				)
			);
		},
		save: () => null,
	} );

	/* ------------------------------------------------------------------ */
	/* Hero — Background media                                             */
	/* ------------------------------------------------------------------ */

	registerBlockType( 'emm/hero-media', {
		icon: blockIcon( 'format-video' ),
		edit( { attributes: a, setAttributes } ) {
			const blockProps = useBlockProps( {
				className: cx(
					'emm-hero-media',
					'emm-hero-media--align-' + a.contentAlign,
					'emm-hero-media--text-' + a.textColor
				),
				style: { minHeight: a.minHeight + 'vh' },
			} );

			let background = null;
			if ( a.mediaUrl ) {
				background =
					a.mediaType === 'video'
						? el( 'video', {
								className: 'emm-hero-media__bg',
								src: a.mediaUrl,
								poster: a.posterUrl || undefined,
								autoPlay: true,
								muted: true,
								loop: true,
								playsInline: true,
						  } )
						: el( 'img', { className: 'emm-hero-media__bg', src: a.mediaUrl, alt: '' } );
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Background', TD ) },
						el( SelectControl, {
							label: __( 'Background type', TD ),
							value: a.mediaType,
							options: [
								{ label: __( 'Image', TD ), value: 'image' },
								{ label: __( 'Video', TD ), value: 'video' },
							],
							onChange: ( v ) => setAttributes( { mediaType: v, mediaId: 0, mediaUrl: '' } ),
						} ),
						el( MediaField, {
							label: a.mediaType === 'video' ? __( 'Background video', TD ) : __( 'Background image', TD ),
							type: a.mediaType,
							id: a.mediaId,
							url: a.mediaUrl,
							onSelect: ( m ) => setAttributes( { mediaId: m.id, mediaUrl: m.url } ),
							onRemove: () => setAttributes( { mediaId: 0, mediaUrl: '' } ),
						} ),
						a.mediaType === 'video' &&
							el( MediaField, {
								label: __( 'Video poster (shown while loading)', TD ),
								url: a.posterUrl,
								onSelect: ( m ) => setAttributes( { posterUrl: m.url } ),
								onRemove: () => setAttributes( { posterUrl: '' } ),
							} ),
						el( BackgroundControl, {
							label: __( 'Overlay color', TD ),
							value: a.overlay,
							options: BG_OPTIONS.slice( 1 ).concat( [ { label: __( 'Black', TD ), value: 'black' } ] ),
							onChange: ( v ) => setAttributes( { overlay: v } ),
						} ),
						el( RangeControl, {
							label: __( 'Overlay opacity (%)', TD ),
							value: a.overlayOpacity,
							min: 0,
							max: 100,
							onChange: ( v ) => setAttributes( { overlayOpacity: v } ),
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Layout', TD ) },
						el( RangeControl, {
							label: __( 'Minimum height (% of screen)', TD ),
							value: a.minHeight,
							min: 20,
							max: 100,
							onChange: ( v ) => setAttributes( { minHeight: v } ),
						} ),
						el( SelectControl, {
							label: __( 'Content alignment', TD ),
							value: a.contentAlign,
							options: [
								{ label: __( 'Center', TD ), value: 'center' },
								{ label: __( 'Left', TD ), value: 'left' },
							],
							onChange: ( v ) => setAttributes( { contentAlign: v } ),
						} ),
						el( SelectControl, {
							label: __( 'Text color', TD ),
							value: a.textColor,
							options: [
								{ label: __( 'Light', TD ), value: 'light' },
								{ label: __( 'Dark', TD ), value: 'dark' },
							],
							onChange: ( v ) => setAttributes( { textColor: v } ),
						} )
					),
					el( ButtonControls, { attributes: a, setAttributes } )
				),
				el(
					'section',
					blockProps,
					background,
					el( 'span', {
						className: 'emm-hero-media__overlay emm-overlay-' + a.overlay,
						style: { opacity: a.overlayOpacity / 100 },
					} ),
					el(
						'div',
						{ className: 'emm-hero-media__inner' },
						el( RichText, {
							tagName: 'h1',
							className: 'emm-hero-media__heading',
							value: a.heading,
							placeholder: __( 'Heading…', TD ),
							allowedFormats: [ 'core/bold', 'core/italic' ],
							onChange: ( v ) => setAttributes( { heading: v } ),
						} ),
						el( RichText, {
							tagName: 'p',
							className: 'emm-hero-media__description',
							value: a.description,
							placeholder: __( 'Description…', TD ),
							onChange: ( v ) => setAttributes( { description: v } ),
						} ),
						ButtonPreview( a )
					)
				)
			);
		},
		save: () => null,
	} );

	/* ------------------------------------------------------------------ */
	/* Content                                                              */
	/* ------------------------------------------------------------------ */

	registerBlockType( 'emm/content', {
		icon: blockIcon( 'text-page' ),
		edit( { attributes: a, setAttributes } ) {
			const blockProps = useBlockProps( {
				className: cx(
					'emm-content',
					'emm-content--' + a.width,
					'emm-content--text-' + a.textAlign,
					bgClass( a.background )
				),
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Layout', TD ) },
						el( SelectControl, {
							label: __( 'Content width', TD ),
							value: a.width,
							options: [
								{ label: __( 'Narrow', TD ), value: 'narrow' },
								{ label: __( 'Wide', TD ), value: 'wide' },
							],
							onChange: ( v ) => setAttributes( { width: v } ),
						} ),
						el( SelectControl, {
							label: __( 'Text alignment', TD ),
							value: a.textAlign,
							options: [
								{ label: __( 'Center', TD ), value: 'center' },
								{ label: __( 'Left', TD ), value: 'left' },
							],
							onChange: ( v ) => setAttributes( { textAlign: v } ),
						} ),
						el( BackgroundControl, {
							value: a.background,
							onChange: ( v ) => setAttributes( { background: v } ),
						} )
					)
				),
				el(
					'section',
					blockProps,
					el(
						'div',
						{ className: 'emm-content__inner' },
						el( RichText, {
							tagName: 'h2',
							className: 'emm-content__heading',
							value: a.heading,
							placeholder: __( 'Section heading (optional)…', TD ),
							allowedFormats: [ 'core/bold', 'core/italic' ],
							onChange: ( v ) => setAttributes( { heading: v } ),
						} ),
						el(
							'div',
							{ className: 'emm-content__body' },
							el( InnerBlocks, {
								template: [
									[ 'core/paragraph', { placeholder: __( 'Write something, or add any block…', TD ) } ],
								],
							} )
						)
					)
				)
			);
		},
		save: () => el( InnerBlocks.Content ),
	} );

	/* ------------------------------------------------------------------ */
	/* Subscription form                                                    */
	/* ------------------------------------------------------------------ */

	registerBlockType( 'emm/subscribe', {
		icon: blockIcon( 'email-alt' ),
		edit( { attributes: a, setAttributes } ) {
			const blockProps = useBlockProps( {
				className: cx( 'emm-subscribe', 'emm-subscribe--' + a.formType, bgClass( a.background ) ),
			} );

			const typeOptions = [ { label: __( 'Plain HTML', TD ), value: 'html' } ];
			if ( data.cf7Active ) {
				typeOptions.push( { label: 'Contact Form 7', value: 'cf7' } );
			}
			if ( data.brevoActive ) {
				typeOptions.push( { label: 'Brevo', value: 'brevo' } );
			}

			const formOptions = ( list ) =>
				[ { label: __( '— Select a form —', TD ), value: 0 } ].concat(
					( list || [] ).map( ( f ) => ( { label: f.title, value: f.id } ) )
				);

			// Plugin for the saved form type was deactivated.
			const unavailable =
				( a.formType === 'cf7' && ! data.cf7Active ) || ( a.formType === 'brevo' && ! data.brevoActive );

			let formSettings = null;
			let preview = null;

			if ( unavailable ) {
				preview = el(
					Notice,
					{ status: 'warning', isDismissible: false },
					a.formType === 'cf7'
						? __( 'Contact Form 7 is not active. Activate it or pick another form type.', TD )
						: __( 'Brevo is not active. Activate it or pick another form type.', TD )
				);
			} else if ( a.formType === 'cf7' ) {
				formSettings = data.cf7Forms && data.cf7Forms.length
					? el( SelectControl, {
							label: __( 'Contact Form 7 form', TD ),
							value: a.cf7Id,
							options: formOptions( data.cf7Forms ),
							onChange: ( v ) => setAttributes( { cf7Id: parseInt( v, 10 ) || 0 } ),
					  } )
					: el( 'p', null, el( 'a', { href: data.cf7AdminUrl, target: '_blank' }, __( 'Create a Contact Form 7 form first.', TD ) ) );
				preview = el( 'div', { className: 'emm-form-placeholder' }, formLabel( data.cf7Forms, a.cf7Id, 'Contact Form 7' ) );
			} else if ( a.formType === 'brevo' ) {
				formSettings = data.brevoForms && data.brevoForms.length
					? el( SelectControl, {
							label: __( 'Brevo form', TD ),
							value: a.brevoId,
							options: formOptions( data.brevoForms ),
							onChange: ( v ) => setAttributes( { brevoId: parseInt( v, 10 ) || 0 } ),
					  } )
					: el( 'p', null, el( 'a', { href: data.brevoFormUrl, target: '_blank' }, __( 'Create a Brevo form first.', TD ) ) );
				preview = el( 'div', { className: 'emm-form-placeholder' }, formLabel( data.brevoForms, a.brevoId, 'Brevo' ) );
			} else {
				formSettings = el( TextareaControl, {
					label: __( 'Form HTML', TD ),
					value: a.html,
					rows: 10,
					className: 'emm-code-textarea',
					help: __( 'Paste the embed code from your email provider (Mailchimp, ConvertKit…) or write your own <form>.', TD ),
					onChange: ( v ) => setAttributes( { html: v } ),
				} );
				preview = el( 'div', {
					className: 'emm-subscribe__form',
					dangerouslySetInnerHTML: { __html: stripScripts( a.html ) },
				} );
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Form', TD ) },
						el( SelectControl, {
							label: __( 'Form type', TD ),
							value: a.formType,
							options: typeOptions,
							onChange: ( v ) => setAttributes( { formType: v } ),
							help:
								! data.cf7Active || ! data.brevoActive
									? __( 'Contact Form 7 and Brevo appear here when those plugins are active.', TD )
									: undefined,
						} ),
						formSettings
					),
					el(
						PanelBody,
						{ title: __( 'Style', TD ), initialOpen: false },
						el( BackgroundControl, {
							value: a.background,
							onChange: ( v ) => setAttributes( { background: v } ),
						} )
					)
				),
				el(
					'section',
					blockProps,
					el(
						'div',
						{ className: 'emm-subscribe__inner' },
						el( RichText, {
							tagName: 'h2',
							className: 'emm-subscribe__heading',
							value: a.heading,
							placeholder: __( 'Heading…', TD ),
							allowedFormats: [ 'core/bold', 'core/italic' ],
							onChange: ( v ) => setAttributes( { heading: v } ),
						} ),
						el( RichText, {
							tagName: 'p',
							className: 'emm-subscribe__description',
							value: a.description,
							placeholder: __( 'Description…', TD ),
							onChange: ( v ) => setAttributes( { description: v } ),
						} ),
						preview
					)
				)
			);
		},
		save: () => null,
	} );

	function formLabel( list, id, provider ) {
		const form = ( list || [] ).find( ( f ) => f.id === id );
		return form
			? provider + ': ' + form.title + ' — ' + __( 'shown on the live page', TD )
			: __( 'Select a form in the block settings.', TD );
	}

	// Editor preview only: never run third-party scripts inside the editor.
	function stripScripts( html ) {
		return String( html || '' ).replace( /<script[\s\S]*?<\/script>/gi, '' );
	}

	/* ------------------------------------------------------------------ */
	/* Footer                                                               */
	/* ------------------------------------------------------------------ */

	registerBlockType( 'emm/footer', {
		icon: blockIcon( 'columns' ),
		edit( { attributes: a, setAttributes } ) {
			const blockProps = useBlockProps( {
				className: cx( 'emm-footer', bgClass( a.background ) ),
				style: { '--emm-logo-width': a.logoWidth + 'px' },
			} );

			const column = ( side ) => {
				const key = ( k ) => side + k;
				const set = ( obj ) => {
					const out = {};
					Object.keys( obj ).forEach( ( k ) => ( out[ key( k ) ] = obj[ k ] ) );
					setAttributes( out );
				};

				return el(
					'div',
					{ className: 'emm-footer__col emm-footer__col--' + side },
					a[ key( 'ImageUrl' ) ] &&
						el( 'img', { className: 'emm-footer__logo', src: a[ key( 'ImageUrl' ) ], alt: a[ key( 'ImageAlt' ) ] } ),
					el( RichText, {
						tagName: 'p',
						className: 'emm-footer__text',
						value: a[ key( 'Text' ) ],
						placeholder: __( 'Copyright, links or contact info…', TD ),
						onChange: ( v ) => set( { Text: v } ),
					} )
				);
			};

			const imagePanel = ( side, title ) =>
				el(
					PanelBody,
					{ title, initialOpen: side === 'left' },
					el( MediaField, {
						label: __( 'Image / logo', TD ),
						id: a[ side + 'ImageId' ],
						url: a[ side + 'ImageUrl' ],
						onSelect: ( m ) =>
							setAttributes( {
								[ side + 'ImageId' ]: m.id,
								[ side + 'ImageUrl' ]: m.url,
								[ side + 'ImageAlt' ]: m.alt || '',
							} ),
						onRemove: () =>
							setAttributes( {
								[ side + 'ImageId' ]: 0,
								[ side + 'ImageUrl' ]: '',
								[ side + 'ImageAlt' ]: '',
							} ),
					} ),
					a[ side + 'ImageUrl' ] &&
						el( TextControl, {
							label: __( 'Alt text', TD ),
							value: a[ side + 'ImageAlt' ],
							onChange: ( v ) => setAttributes( { [ side + 'ImageAlt' ]: v } ),
						} )
				);

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					imagePanel( 'left', __( 'Left column', TD ) ),
					imagePanel( 'right', __( 'Right column', TD ) ),
					el(
						PanelBody,
						{ title: __( 'Style', TD ) },
						el( RangeControl, {
							label: __( 'Image width (px)', TD ),
							value: a.logoWidth,
							min: 24,
							max: 400,
							onChange: ( v ) => setAttributes( { logoWidth: v } ),
						} ),
						el( BackgroundControl, {
							value: a.background,
							onChange: ( v ) => setAttributes( { background: v } ),
						} )
					)
				),
				el(
					'footer',
					blockProps,
					el( 'div', { className: 'emm-footer__inner' }, column( 'left' ), column( 'right' ) )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp );
