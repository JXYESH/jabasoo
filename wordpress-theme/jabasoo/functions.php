<?php
/**
 * Jabasoo Theme Functions, WooCommerce Integration & POC Data
 *
 * @package Jabasoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JABASOO_THEME_VERSION', '1.1.0' );

/**
 * Theme Setup
 */
function jabasoo_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Declare native WooCommerce support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'jabasoo' ),
			'footer'  => __( 'Footer Navigation', 'jabasoo' ),
		)
	);
}
add_action( 'after_setup_theme', 'jabasoo_setup' );

/**
 * Enqueue Google Fonts, Compiled CSS, and Vanilla JS
 */
function jabasoo_enqueue_assets() {
	wp_enqueue_style(
		'jabasoo-google-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Pinyon+Script&family=Space+Grotesk:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jabasoo-theme-style',
		get_template_directory_uri() . '/assets/css/theme.css',
		array( 'jabasoo-google-fonts' ),
		JABASOO_THEME_VERSION
	);

	wp_enqueue_script(
		'jabasoo-theme-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		JABASOO_THEME_VERSION,
		true
	);

	$wc_active       = class_exists( 'WooCommerce' );
	$cart_url        = $wc_active && function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
	$shop_url        = $wc_active && function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$currency_symbol = $wc_active && function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '₹';

	wp_localize_script(
		'jabasoo-theme-script',
		'jabasooTheme',
		array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'jabasoo_wc_nonce' ),
			'wcActive'       => $wc_active,
			'cartUrl'        => $cart_url,
			'shopUrl'        => $shop_url,
			'currencySymbol' => $currency_symbol,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jabasoo_enqueue_assets' );

/**
 * Resolve theme asset URL
 *
 * @param string $relative_path Path relative to assets/.
 * @return string
 */
function jabasoo_asset_url( $relative_path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Render Jabasoo Shiva Lingam Emblem SVG
 *
 * @param int    $size  Icon width/height in px.
 * @param string $class Extra CSS classes.
 * @return string
 */
function jabasoo_logo_svg( $size = 26, $class = 'text-[#111111]' ) {
	$size_int = absint( $size );
	$cls      = esc_attr( $class );

	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" class="%2$s" aria-label="JABASOO Emblem - Minimal Shiva Lingam">
			<path d="M11.5 19V11.5C11.5 9 13.5 7 16 7C18.5 7 20.5 9 20.5 11.5V19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			<line x1="13.5" y1="12.5" x2="18.5" y2="12.5" stroke="currentColor" stroke-width="1" stroke-linecap="round" />
			<path d="M7 19.5H25C25.8 19.5 26.5 20.2 26.5 21C26.5 21.8 25.8 22.5 25 22.5H23V24.5C23 25.1 22.5 25.5 21.9 25.5H10.1C9.5 25.5 9 25.1 9 24.5V22.5H7C6.2 22.5 5.5 21.8 5.5 21C5.5 20.2 6.2 19.5 7 19.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
			<path d="M10 25.5H22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
		</svg>',
		$size_int,
		$cls
	);
}

/**
 * Render Crisp Inline Lucide SVG Icons
 *
 * @param string $name  Icon identifier.
 * @param int    $size  Pixel size.
 * @param string $class Additional classes.
 * @return string
 */
function jabasoo_icon( $name, $size = 18, $class = '' ) {
	$s   = absint( $size );
	$cls = esc_attr( $class );

	$paths = array(
		'bookmark'     => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
		'shopping-bag' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
		'menu'         => '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
		'x'            => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
		'search'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'arrow-right'  => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'map-pin'      => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'         => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'plus'         => '<path d="M5 12h14"/><path d="M12 5v14"/>',
		'minus'        => '<path d="M5 12h14"/>',
		'alert-circle' => '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
		'shield-check' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'truck'        => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
		'ruler'        => '<path d="M21.3 15.3a2.4 2.4 0 0 1 0 3.4l-2.6 2.6a2.4 2.4 0 0 1-3.4 0L2.7 8.7a2.41 2.41 0 0 1 0-3.4l2.6-2.6a2.41 2.41 0 0 1 3.4 0Z"/><path d="m14.5 12.5 2-2"/><path d="m11.5 9.5 2-2"/><path d="m8.5 6.5 2-2"/><path d="m17.5 15.5 2-2"/>',
		'check'        => '<path d="M20 6 9 17l-5-5"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="%2$s" aria-hidden="true">%3$s</svg>',
		$s,
		$cls,
		$paths[ $name ]
	);
}

/**
 * Format currency consistently
 *
 * @param float|int $amount Price amount.
 * @return string
 */
function jabasoo_format_inr( $amount ) {
	$symbol = function_exists( 'get_woocommerce_currency_symbol' )
		? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' )
		: '₹';
	return $symbol . number_format( (float) $amount, 0 );
}

/**
 * Resolve a Color Hex from Taxonomy Term Meta or Common Color Name Map
 *
 * @param string $color_label Display name or slug.
 * @param string $taxonomy    Optional attribute taxonomy slug.
 * @param string $term_slug   Optional term slug.
 * @return string Valid CSS color / hex.
 */
function jabasoo_resolve_color_hex( $color_label, $taxonomy = '', $term_slug = '' ) {
	if ( $taxonomy && $term_slug && taxonomy_exists( $taxonomy ) ) {
		$term = get_term_by( 'slug', $term_slug, $taxonomy );
		if ( $term && ! is_wp_error( $term ) ) {
			foreach ( array( 'color_hex', 'product_attribute_color', 'swatch_color', 'hex' ) as $meta_key ) {
				$meta_val = get_term_meta( $term->term_id, $meta_key, true );
				if ( ! empty( $meta_val ) && is_string( $meta_val ) ) {
					return $meta_val;
				}
			}
		}
	}

	$normalized = strtolower( trim( $color_label ) );
	if ( preg_match( '/^#([a-f0-9]{3}|[a-f0-9]{6})$/i', $normalized ) ) {
		return $normalized;
	}

	$map = array(
		'washed charcoal' => '#373A3E',
		'charcoal'        => '#36454F',
		'ecru chalk'      => '#EBE7DF',
		'raw chalk'       => '#F4F2EC',
		'raw ecru'        => '#E7E2D6',
		'natural ecru'    => '#EFECE6',
		'kala ecru'       => '#E8E3D9',
		'ecru'            => '#EBE7DF',
		'chalk'           => '#F4F2EC',
		'cream'           => '#F5F1E8',
		'ivory'           => '#FFFFF0',
		'off white'       => '#F5F5F2',
		'white'           => '#FFFFFF',
		'heather oatmeal' => '#E0DDD5',
		'oatmeal'         => '#DFDCD2',
		'beige'           => '#D6CBB8',
		'sand'            => '#D8CAB8',
		'washed black'    => '#1E1E1E',
		'black'           => '#111111',
		'obsidian'        => '#0A0A0A',
		'olive drab'      => '#5E664F',
		'olive'           => '#5E664F',
		'pine green'      => '#2E4C38',
		'green'           => '#2E4C38',
		'sage'            => '#8C9B89',
		'mint'            => '#A7C4B5',
		'heather grey'    => '#9DA1A6',
		'heather gray'    => '#9DA1A6',
		'grey'            => '#8E9299',
		'gray'            => '#8E9299',
		'muted earth prints' => '#8D7B68',
		'earth'           => '#8D7B68',
		'brown'           => '#6F5846',
		'navy'            => '#1E293B',
		'blue'            => '#3B5998',
		'indigo'          => '#2C3E66',
		'maroon'          => '#5C2228',
		'burgundy'        => '#6B242B',
		'red'             => '#991B1B',
		'terracotta'      => '#B45D46',
		'pink'            => '#D9A7B0',
		'rose'            => '#C98A95',
		'lavender'        => '#B8B0C8',
		'yellow'          => '#D4AF37',
		'mustard'         => '#C29B38',
	);

	if ( isset( $map[ $normalized ] ) ) {
		return $map[ $normalized ];
	}

	foreach ( $map as $key => $hex ) {
		if ( false !== strpos( $normalized, $key ) ) {
			return $hex;
		}
	}

	return '#9CA3AF';
}

/**
 * Extract structured attribute, variation, gallery, and spec data from a WC_Product
 *
 * @param WC_Product $wc_product WooCommerce Product instance.
 * @return array
 */
function jabasoo_extract_wc_product_data( $wc_product ) {
	$product_id = $wc_product->get_id();
	$is_var     = $wc_product->is_type( 'variable' );

	// Collect parent gallery images
	$gallery_urls = array();
	$main_img_id  = $wc_product->get_image_id();
	if ( $main_img_id ) {
		$url = wp_get_attachment_image_url( $main_img_id, 'large' );
		if ( $url ) {
			$gallery_urls[] = $url;
		}
	}
	foreach ( $wc_product->get_gallery_image_ids() as $gid ) {
		$gurl = wp_get_attachment_image_url( $gid, 'large' );
		if ( $gurl && ! in_array( $gurl, $gallery_urls, true ) ) {
			$gallery_urls[] = $gurl;
		}
	}
	if ( empty( $gallery_urls ) ) {
		$gallery_urls[] = wc_placeholder_img_src( 'large' );
	}

	// Detect color & size attributes + variations
	$color_attr_key   = '';
	$size_attr_key    = '';
	$color_options    = array();
	$size_options     = array();
	$variations_data  = array();
	$extra_attributes = array();

	if ( $is_var ) {
		$var_attributes = $wc_product->get_variation_attributes();
		$raw_variations = $wc_product->get_available_variations();

		// Identify color & size keys dynamically
		foreach ( $var_attributes as $attr_name => $options ) {
			$lower = strtolower( $attr_name );
			if ( ! $color_attr_key && ( false !== strpos( $lower, 'color' ) || false !== strpos( $lower, 'colour' ) || false !== strpos( $lower, 'shade' ) ) ) {
				$color_attr_key = $attr_name;
			} elseif ( ! $size_attr_key && false !== strpos( $lower, 'size' ) ) {
				$size_attr_key = $attr_name;
			} else {
				$extra_attributes[ $attr_name ] = $options;
			}
		}

		// Build clean color list with term names & hexes
		if ( $color_attr_key && isset( $var_attributes[ $color_attr_key ] ) ) {
			$is_taxonomy = taxonomy_exists( $color_attr_key );
			foreach ( $var_attributes[ $color_attr_key ] as $opt_val ) {
				$label = $opt_val;
				if ( $is_taxonomy ) {
					$term = get_term_by( 'slug', $opt_val, $color_attr_key );
					if ( $term && ! is_wp_error( $term ) ) {
						$label = $term->name;
					}
				}
				$color_options[] = array(
					'slug'   => $opt_val,
					'name'   => $label,
					'hex'    => jabasoo_resolve_color_hex( $label, $is_taxonomy ? $color_attr_key : '', $opt_val ),
					'images' => array(),
				);
			}
		}

		// Build clean size list
		if ( $size_attr_key && isset( $var_attributes[ $size_attr_key ] ) ) {
			$is_taxonomy = taxonomy_exists( $size_attr_key );
			foreach ( $var_attributes[ $size_attr_key ] as $opt_val ) {
				$label = $opt_val;
				if ( $is_taxonomy ) {
					$term = get_term_by( 'slug', $opt_val, $size_attr_key );
					if ( $term && ! is_wp_error( $term ) ) {
						$label = $term->name;
					}
				}
				$size_options[] = array(
					'slug' => $opt_val,
					'name' => $label,
				);
			}
		}

		// Normalize variations for JS matching
		foreach ( $raw_variations as $v ) {
			$v_obj      = wc_get_product( $v['variation_id'] );
			$v_img_url  = '';
			if ( ! empty( $v['image']['url'] ) ) {
				$v_img_url = $v['image']['url'];
			} elseif ( $v_obj && $v_obj->get_image_id() ) {
				$v_img_url = wp_get_attachment_image_url( $v_obj->get_image_id(), 'large' );
			}

			$clean_attrs = array();
			if ( ! empty( $v['attributes'] ) && is_array( $v['attributes'] ) ) {
				foreach ( $v['attributes'] as $k => $val ) {
					$clean_attrs[ $k ] = $val;
				}
			}

			$display_price = isset( $v['display_price'] ) ? (float) $v['display_price'] : (float) $wc_product->get_price();
			$regular_price = isset( $v['display_regular_price'] ) ? (float) $v['display_regular_price'] : $display_price;

			$variations_data[] = array(
				'variation_id'      => (int) $v['variation_id'],
				'attributes'        => $clean_attrs,
				'price'             => $display_price,
				'regular_price'     => $regular_price,
				'is_in_stock'       => (bool) $v['is_in_stock'],
				'is_purchasable'    => (bool) $v['is_purchasable'],
				'max_qty'           => isset( $v['max_qty'] ) && '' !== $v['max_qty'] ? (int) $v['max_qty'] : null,
				'min_qty'           => isset( $v['min_qty'] ) && '' !== $v['min_qty'] ? (int) $v['min_qty'] : 1,
				'image'             => $v_img_url,
				'availability_text' => isset( $v['availability_html'] ) ? wp_strip_all_tags( $v['availability_html'] ) : '',
			);
		}

		// Populate per-color images from variations + gallery fallback
		if ( ! empty( $color_options ) && $color_attr_key ) {
			$color_field_key = 'attribute_' . sanitize_title( $color_attr_key );
			foreach ( $color_options as &$c_opt ) {
				$c_images = array();
				foreach ( $variations_data as $v ) {
					$v_color_val = isset( $v['attributes'][ $color_field_key ] ) ? $v['attributes'][ $color_field_key ] : '';
					if ( ( $v_color_val === $c_opt['slug'] || '' === $v_color_val ) && ! empty( $v['image'] ) ) {
						if ( ! in_array( $v['image'], $c_images, true ) ) {
							$c_images[] = $v['image'];
						}
					}
				}
				// Append parent gallery photos so each color keeps a full multi-angle gallery
				foreach ( $gallery_urls as $g_img ) {
					if ( ! in_array( $g_img, $c_images, true ) ) {
						$c_images[] = $g_img;
					}
				}
				$c_opt['images'] = ! empty( $c_images ) ? $c_images : $gallery_urls;
			}
			unset( $c_opt );
		}
	}

	// Custom product specifications with clean defaults matching Jabasoo standards
	$composition = get_post_meta( $product_id, '_jabasoo_composition', true );
	if ( empty( $composition ) ) {
		$composition = $wc_product->get_attribute( 'composition' );
	}
	if ( empty( $composition ) ) {
		$composition = '100% Breathable Indian Combed Cotton';
	}

	$fit_info = get_post_meta( $product_id, '_jabasoo_fit_info', true );
	if ( empty( $fit_info ) ) {
		$fit_info = 'Relaxed everyday silhouette engineered for all-day ease. True to size for an effortless drape.';
	}

	$details_raw = get_post_meta( $product_id, '_jabasoo_details', true );
	$details     = ! empty( $details_raw )
		? array_filter( array_map( 'trim', explode( "\n", $details_raw ) ) )
		: array(
			'Pre-shrunk breathable cotton weave crafted in India',
			'Reinforced collar and double-needle seam stitching',
			'Bio-washed for enduring softness wash after wash',
		);

	$care_raw = get_post_meta( $product_id, '_jabasoo_care', true );
	$care     = ! empty( $care_raw )
		? array_filter( array_map( 'trim', explode( "\n", $care_raw ) ) )
		: array(
			'Machine wash cold with similar colors',
			'Dry flat or line dry in shade',
			'Warm iron if needed',
		);

	$certs_raw    = get_post_meta( $product_id, '_jabasoo_certificates', true );
	$certificates = ! empty( $certs_raw )
		? array_filter( array_map( 'trim', explode( "\n", $certs_raw ) ) )
		: array(
			'OEKO-TEX® Standard 100 Certified Non-Toxic Dyes',
			'Better Cotton Initiative (BCI) Sourced in India',
		);

	// 3-line summary description
	$short_desc = $wc_product->get_short_description();
	if ( empty( $short_desc ) ) {
		$short_desc = $wc_product->get_description();
	}
	$short_desc = wp_strip_all_tags( $short_desc );

	// Category breadcrumb label
	$cat_terms      = get_the_terms( $product_id, 'product_cat' );
	$primary_cat    = 'Loungewear';
	$primary_cat_id = 0;
	if ( $cat_terms && ! is_wp_error( $cat_terms ) ) {
		foreach ( $cat_terms as $ct ) {
			if ( 'uncategorized' !== $ct->slug ) {
				$primary_cat    = $ct->name;
				$primary_cat_id = $ct->term_id;
				break;
			}
		}
	}

	return array(
		'id'              => $product_id,
		'name'            => $wc_product->get_name(),
		'is_variable'     => $is_var,
		'price'           => (float) $wc_product->get_price(),
		'regular_price'   => (float) $wc_product->get_regular_price(),
		'short_desc'      => $short_desc,
		'in_stock'        => $wc_product->is_in_stock(),
		'stock_qty'       => $wc_product->get_stock_quantity(),
		'average_rating'  => (float) $wc_product->get_average_rating(),
		'review_count'    => (int) $wc_product->get_review_count(),
		'primary_cat'     => $primary_cat,
		'primary_cat_url' => $primary_cat_id ? get_term_link( $primary_cat_id, 'product_cat' ) : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ),
		'gallery'         => $gallery_urls,
		'color_attr_key'  => $color_attr_key ? 'attribute_' . sanitize_title( $color_attr_key ) : '',
		'size_attr_key'   => $size_attr_key ? 'attribute_' . sanitize_title( $size_attr_key ) : '',
		'colors'          => $color_options,
		'sizes'           => $size_options,
		'variations'      => $variations_data,
		'composition'     => $composition,
		'fit_info'        => $fit_info,
		'details'         => $details,
		'care'            => $care,
		'certificates'    => $certificates,
	);
}

/**
 * Convert a WC_Product into the array shape expected by template-parts/product-card.php
 *
 * @param WC_Product $wc_product WooCommerce Product.
 * @return array
 */
function jabasoo_map_wc_product_to_card( $wc_product ) {
	$extracted = jabasoo_extract_wc_product_data( $wc_product );
	$colors    = array();

	if ( ! empty( $extracted['colors'] ) ) {
		foreach ( $extracted['colors'] as $c ) {
			$colors[] = array(
				'name'   => $c['name'],
				'hex'    => $c['hex'],
				'images' => $c['images'],
			);
		}
	} else {
		$colors[] = array(
			'name'   => 'Standard',
			'hex'    => '#373A3E',
			'images' => $extracted['gallery'],
		);
	}

	$created_ts = $wc_product->get_date_created() ? $wc_product->get_date_created()->getTimestamp() : 0;
	$is_new     = $created_ts > ( time() - 30 * DAY_IN_SECONDS );

	return array(
		'id'          => (string) $wc_product->get_id(),
		'name'        => $wc_product->get_name(),
		'subcategory' => strtolower( $extracted['primary_cat'] ),
		'price'       => (float) $wc_product->get_price(),
		'composition' => $extracted['composition'],
		'is_new'      => $is_new,
		'permalink'   => get_permalink( $wc_product->get_id() ),
		'colors'      => $colors,
	);
}

/**
 * Native WooCommerce AJAX Add to Cart Handler (Simple & Variable Products)
 */
function jabasoo_ajax_add_to_cart() {
	check_ajax_referer( 'jabasoo_wc_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) ) {
		wp_send_json_error( array( 'message' => 'WooCommerce is not active.' ) );
	}

	$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity     = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;

	$variation_attrs = array();
	foreach ( $_POST as $key => $val ) {
		if ( 0 === strpos( $key, 'attribute_' ) && '' !== $val ) {
			$variation_attrs[ sanitize_text_field( wp_unslash( $key ) ) ] = sanitize_text_field( wp_unslash( $val ) );
		}
	}

	$passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation_attrs );

	if ( ! $passed_validation ) {
		$notices = wc_print_notices( true );
		wp_send_json_error(
			array(
				'message' => $notices ? wp_strip_all_tags( $notices ) : 'Unable to add this selection to your bag.',
			)
		);
	}

	$cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation_attrs );

	if ( $cart_item_key ) {
		do_action( 'woocommerce_ajax_added_to_cart', $product_id );
		WC()->cart->calculate_totals();

		wp_send_json_success(
			array(
				'cartCount' => WC()->cart->get_cart_contents_count(),
				'cartUrl'   => wc_get_cart_url(),
				'message'   => 'Added to your shopping bag.',
			)
		);
	}

	$notices = wc_print_notices( true );
	wp_send_json_error(
		array(
			'message' => $notices ? wp_strip_all_tags( $notices ) : 'This option is currently unavailable or out of stock.',
		)
	);
}
add_action( 'wp_ajax_jabasoo_add_to_cart', 'jabasoo_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_jabasoo_add_to_cart', 'jabasoo_ajax_add_to_cart' );

/**
 * Proof-of-Concept Product Catalog (Preserves exact Homepage visual layout)
 *
 * @return array
 */
function jabasoo_get_poc_products() {
	// Lookup any real WooCommerce product permalinks by matching title or slug if present
	$wc_lookup = array();
	if ( function_exists( 'wc_get_products' ) ) {
		$wc_products = wc_get_products(
			array(
				'status' => 'publish',
				'limit'  => 20,
			)
		);
		foreach ( $wc_products as $wcp ) {
			$wc_lookup[ sanitize_title( $wcp->get_name() ) ] = get_permalink( $wcp->get_id() );
		}
	}

	$fallback_wc_url = ! empty( $wc_lookup ) ? reset( $wc_lookup ) : '';

	$items = array(
		array(
			'id'          => 'jab-tee-01',
			'name'        => 'Heavyweight Boxy Drop-Shoulder Tee',
			'subcategory' => 'tees',
			'price'       => 999,
			'composition' => '100% Combed Compact Cotton (240 GSM Heavyweight)',
			'is_new'      => true,
			'colors'      => array(
				array(
					'name'   => 'Washed Charcoal',
					'hex'    => '#373A3E',
					'images' => array(
						jabasoo_asset_url( 'images/indian_oversized_heavy_tee_1794202262499.jpg' ),
						jabasoo_asset_url( 'images/indian_cotton_fabric_macro_1794202278252.jpg' ),
					),
				),
				array(
					'name'   => 'Ecru Chalk',
					'hex'    => '#EBE7DF',
					'images' => array(
						jabasoo_asset_url( 'images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg' ),
						jabasoo_asset_url( 'images/indian_cotton_fabric_macro_1794202278252.jpg' ),
					),
				),
			),
		),
		array(
			'id'          => 'jab-hoodie-02',
			'name'        => 'French Terry Everyday Slouchy Hoodie',
			'subcategory' => 'hoodies',
			'price'       => 1899,
			'composition' => '100% Loopback French Terry Cotton (360 GSM)',
			'is_new'      => true,
			'colors'      => array(
				array(
					'name'   => 'Heather Oatmeal',
					'hex'    => '#E0DDD5',
					'images' => array(
						jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
						jabasoo_asset_url( 'images/indian_cotton_fabric_macro_1794202278252.jpg' ),
					),
				),
				array(
					'name'   => 'Washed Black',
					'hex'    => '#1E1E1E',
					'images' => array(
						jabasoo_asset_url( 'images/indian_oversized_heavy_tee_1794202262499.jpg' ),
						jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
					),
				),
			),
		),
		array(
			'id'          => 'jab-trouser-03',
			'name'        => 'Everyday Relaxed Twill Casual Trousers',
			'subcategory' => 'trousers',
			'price'       => 1599,
			'composition' => '98% Indian Combed Cotton Twill, 2% Elastane for all-day flex',
			'is_new'      => true,
			'colors'      => array(
				array(
					'name'   => 'Olive Drab',
					'hex'    => '#5E664F',
					'images' => array(
						jabasoo_asset_url( 'images/indian_relaxed_cotton_trousers_1794202263218.jpg' ),
						jabasoo_asset_url( 'images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg' ),
					),
				),
				array(
					'name'   => 'Raw Ecru',
					'hex'    => '#E7E2D6',
					'images' => array(
						jabasoo_asset_url( 'images/indian_lounge_trousers_1794201756288.jpg' ),
						jabasoo_asset_url( 'images/indian_relaxed_cotton_trousers_1794202263218.jpg' ),
					),
				),
			),
		),
		array(
			'id'          => 'jab-sweatshirt-04',
			'name'        => 'Cozy Half-Zip Fleece Pullover',
			'subcategory' => 'hoodies',
			'price'       => 1799,
			'composition' => '80% Premium Cotton, 20% Brushed Micro-Fleece (320 GSM)',
			'is_new'      => false,
			'colors'      => array(
				array(
					'name'   => 'Pine Green',
					'hex'    => '#2E4C38',
					'images' => array(
						jabasoo_asset_url( 'images/indian_zip_up_fleece_jacket_1794202263203.jpg' ),
						jabasoo_asset_url( 'images/indian_cotton_fabric_macro_1794202278252.jpg' ),
					),
				),
				array(
					'name'   => 'Heather Grey',
					'hex'    => '#9DA1A6',
					'images' => array(
						jabasoo_asset_url( 'images/indian_zip_up_fleece_jacket_1794202263203.jpg' ),
						jabasoo_asset_url( 'images/indian_zip_up_fleece_jacket_1794202263203.jpg' ),
					),
				),
			),
		),
		array(
			'id'          => 'jab-kurta-05',
			'name'        => 'Casual Khadi Cotton Short Kurta Tunic',
			'subcategory' => 'sets',
			'price'       => 1299,
			'composition' => '100% Hand-Spun Desi Khadi Cotton',
			'is_new'      => false,
			'colors'      => array(
				array(
					'name'   => 'Natural Ecru',
					'hex'    => '#EFECE6',
					'images' => array(
						jabasoo_asset_url( 'images/indian_cotton_kurta_lounge_1794201737226.jpg' ),
						jabasoo_asset_url( 'images/indian_handloom_fabric_macro_1794201740002.jpg' ),
					),
				),
			),
		),
		array(
			'id'          => 'jab-coord-06',
			'name'        => 'Relaxed Printed Mulmul Co-Ord Lounge Set',
			'subcategory' => 'sets',
			'price'       => 1699,
			'composition' => '100% Fine Mulmul Muslin Cotton',
			'is_new'      => true,
			'colors'      => array(
				array(
					'name'   => 'Muted Earth Prints',
					'hex'    => '#8D7B68',
					'images' => array(
						jabasoo_asset_url( 'images/indian_mulmul_coord_set_1794201738290.jpg' ),
						jabasoo_asset_url( 'images/indian_handloom_fabric_macro_1794201740002.jpg' ),
					),
				),
			),
		),
	);

	foreach ( $items as &$item ) {
		$slug_key = sanitize_title( $item['name'] );
		if ( isset( $wc_lookup[ $slug_key ] ) ) {
			$item['permalink'] = $wc_lookup[ $slug_key ];
		} elseif ( $fallback_wc_url ) {
			// Link POC cards to Shop if no exact matching title exists yet
			$item['permalink'] = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : $fallback_wc_url;
		}
	}
	unset( $item );

	return $items;
}

/**
 * Mega Menu Category List & Preview Map
 *
 * @return array
 */
function jabasoo_get_mega_menu_data() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

	return array(
		'shop_url'   => $shop_url,
		'categories' => array(
			array( 'label' => 'All Everyday Wear', 'cat' => 'all' ),
			array( 'label' => 'Heavyweight Boxy Tees', 'cat' => 'tees' ),
			array( 'label' => 'Everyday Hoodies & Sweats', 'cat' => 'hoodies' ),
			array( 'label' => 'Relaxed Casual Trousers', 'cat' => 'trousers' ),
			array( 'label' => 'Mulmul & Khadi Lounge Sets', 'cat' => 'sets' ),
			array( 'label' => 'Airy Linen Kaftans', 'cat' => 'dresses' ),
		),
		'previews'   => array(
			'all'      => array(
				array(
					'title'    => 'Heavyweight Boxy Tee',
					'price'    => '₹999',
					'img'      => jabasoo_asset_url( 'images/indian_oversized_heavy_tee_1794202262499.jpg' ),
					'category' => 'tees',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'French Terry Hoodie',
					'price'    => '₹1,899',
					'img'      => jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
					'category' => 'hoodies',
					'url'      => $shop_url,
				),
			),
			'tees'     => array(
				array(
					'title'    => 'Washed Charcoal Boxy Tee',
					'price'    => '₹999',
					'img'      => jabasoo_asset_url( 'images/indian_oversized_heavy_tee_1794202262499.jpg' ),
					'category' => 'tees',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'Raw Ecru Everyday Tee',
					'price'    => '₹999',
					'img'      => jabasoo_asset_url( 'images/indian_casual_hero_tshirt_hoodie_1794202260553.jpg' ),
					'category' => 'tees',
					'url'      => $shop_url,
				),
			),
			'hoodies'  => array(
				array(
					'title'    => 'Slouchy French Terry Hoodie',
					'price'    => '₹1,899',
					'img'      => jabasoo_asset_url( 'images/indian_everyday_hoodie_1794202262940.jpg' ),
					'category' => 'hoodies',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'Cozy Half-Zip Fleece Pullover',
					'price'    => '₹1,799',
					'img'      => jabasoo_asset_url( 'images/indian_zip_up_fleece_jacket_1794202263203.jpg' ),
					'category' => 'hoodies',
					'url'      => $shop_url,
				),
			),
			'trousers' => array(
				array(
					'title'    => 'Relaxed Twill Casual Trousers',
					'price'    => '₹1,599',
					'img'      => jabasoo_asset_url( 'images/indian_relaxed_cotton_trousers_1794202263218.jpg' ),
					'category' => 'trousers',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'Kala Cotton Drawstring Pant',
					'price'    => '₹1,199',
					'img'      => jabasoo_asset_url( 'images/indian_lounge_trousers_1794201756288.jpg' ),
					'category' => 'trousers',
					'url'      => $shop_url,
				),
			),
			'sets'     => array(
				array(
					'title'    => 'Printed Mulmul Co-Ord Set',
					'price'    => '₹1,699',
					'img'      => jabasoo_asset_url( 'images/indian_mulmul_coord_set_1794201738290.jpg' ),
					'category' => 'sets',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'Khadi Short Kurta Tunic Set',
					'price'    => '₹1,299',
					'img'      => jabasoo_asset_url( 'images/indian_cotton_kurta_lounge_1794201737226.jpg' ),
					'category' => 'sets',
					'url'      => $shop_url,
				),
			),
			'dresses'  => array(
				array(
					'title'    => 'Everyday Linen Kaftan Dress',
					'price'    => '₹1,499',
					'img'      => jabasoo_asset_url( 'images/indian_linen_kaftan_lounge_1794201739724.jpg' ),
					'category' => 'dresses',
					'url'      => $shop_url,
				),
				array(
					'title'    => 'Raw Silk Lounge Overlay',
					'price'    => '₹1,799',
					'img'      => jabasoo_asset_url( 'images/indian_silk_overlay_shrug_1794201757646.jpg' ),
					'category' => 'dresses',
					'url'      => $shop_url,
				),
			),
		),
	);
}
