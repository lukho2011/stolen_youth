<?php
/**
 * Stolen Youth theme functions.
 *
 * Everything here is defensive: the theme must render a usable storefront
 * whether or not WooCommerce is active.
 *
 * @package StolenYouth
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SY_VERSION', '0.1.0' );

/* -------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */

/**
 * Register theme supports, menus and image sizes.
 */
function sy_setup() {
	load_theme_textdomain( 'stolen-youth', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'stolen-youth' ),
			'footer'  => __( 'Footer menu', 'stolen-youth' ),
			'legal'   => __( 'Legal menu', 'stolen-youth' ),
		)
	);

	/*
	 * WooCommerce integration.
	 *
	 * Declaring support is safe when the plugin is absent, so the same theme
	 * ZIP works before and after WooCommerce is activated.
	 */
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 1200,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 2,
				'default_columns' => 4,
				'max_columns'     => 6,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'sy_setup' );

/**
 * Content width for oEmbeds.
 */
function sy_content_width() {
	$GLOBALS['content_width'] = 1320;
}
add_action( 'after_setup_theme', 'sy_content_width', 0 );

/**
 * Body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function sy_body_classes( $classes ) {
	$classes[] = 'sy-theme';

	if ( ! sy_is_woocommerce_active() ) {
		$classes[] = 'sy-no-woocommerce';
	}

	return $classes;
}
add_filter( 'body_class', 'sy_body_classes' );

/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

/**
 * Enqueue styles and scripts.
 */
function sy_assets() {
	wp_enqueue_style( 'sy-style', get_stylesheet_uri(), array(), SY_VERSION );

	wp_enqueue_script(
		'sy-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		SY_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sy_assets' );

/* -------------------------------------------------------------------------
 * WooCommerce helpers and integration
 * ---------------------------------------------------------------------- */

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function sy_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Shop archive URL, with a safe fallback when WooCommerce is inactive.
 *
 * @return string
 */
function sy_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop = wc_get_page_permalink( 'shop' );
		if ( $shop ) {
			return $shop;
		}
	}

	return home_url( '/shop/' );
}

/**
 * Cart URL, or the shop when WooCommerce is inactive.
 *
 * @return string
 */
function sy_cart_url() {
	if ( function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}

	return sy_shop_url();
}

/**
 * Account URL, or the shop when WooCommerce is inactive.
 *
 * @return string
 */
function sy_account_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'myaccount' );
	}

	return sy_shop_url();
}

/**
 * Cart item count. Always 0 without WooCommerce.
 *
 * @return int
 */
function sy_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}

	return 0;
}

/**
 * Keep the header cart counter in sync with AJAX add-to-cart requests.
 *
 * @param array $fragments Cart fragments.
 * @return array
 */
function sy_cart_count_fragment( $fragments ) {
	$fragments['span.sy-cart-count'] = sprintf(
		'<span class="sy-cart-count">%d</span>',
		sy_cart_count()
	);

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sy_cart_count_fragment' );

/* -------------------------------------------------------------------------
 * Customizer: brand and store settings
 * ---------------------------------------------------------------------- */

/**
 * Register brand, contact and social settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function sy_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'sy_brand',
		array(
			'title'       => __( 'Stolen Youth — Brand & Store', 'stolen-youth' ),
			'priority'    => 30,
			'description' => __( 'Brand details used across the storefront. Demo values are used until these are filled in.', 'stolen-youth' ),
		)
	);

	$fields = array(
		'sy_announcement_text' => array(
			'label'   => __( 'Announcement bar text', 'stolen-youth' ),
			'default' => __( 'Free delivery on orders over R1000 · Johannesburg', 'stolen-youth' ),
			'type'    => 'text',
		),
		'sy_store_email'       => array(
			'label'   => __( 'Store email', 'stolen-youth' ),
			'default' => '',
			'type'    => 'email',
		),
		'sy_store_phone'       => array(
			'label'   => __( 'Store phone (SA format)', 'stolen-youth' ),
			'default' => '',
			'type'    => 'text',
		),
		'sy_store_address'     => array(
			'label'   => __( 'Store address', 'stolen-youth' ),
			'default' => __( 'Johannesburg, South Africa', 'stolen-youth' ),
			'type'    => 'textarea',
		),
		'sy_whatsapp_number'   => array(
			'label'       => __( 'WhatsApp number (international format, digits only)', 'stolen-youth' ),
			'default'     => '',
			'type'        => 'text',
			'description' => __( 'Example: 27821234567. The floating WhatsApp button is hidden until a number is saved.', 'stolen-youth' ),
		),
		'sy_whatsapp_message'  => array(
			'label'   => __( 'WhatsApp prefilled message', 'stolen-youth' ),
			'default' => __( 'Hi Stolen Youth, I would like some assistance with an order.', 'stolen-youth' ),
			'type'    => 'textarea',
		),
		'sy_instagram_url'     => array(
			'label'   => __( 'Instagram URL', 'stolen-youth' ),
			'default' => '',
			'type'    => 'url',
		),
		'sy_tiktok_url'        => array(
			'label'   => __( 'TikTok URL', 'stolen-youth' ),
			'default' => '',
			'type'    => 'url',
		),
		'sy_facebook_url'      => array(
			'label'   => __( 'Facebook URL', 'stolen-youth' ),
			'default' => '',
			'type'    => 'url',
		),
		'sy_hero_kicker'       => array(
			'label'   => __( 'Hero kicker', 'stolen-youth' ),
			'default' => __( 'New season · Streetwear', 'stolen-youth' ),
			'type'    => 'text',
		),
		'sy_hero_title'        => array(
			'label'   => __( 'Hero headline', 'stolen-youth' ),
			'default' => __( 'Stolen Youth', 'stolen-youth' ),
			'type'    => 'text',
		),
		'sy_hero_lead'         => array(
			'label'   => __( 'Hero supporting text', 'stolen-youth' ),
			'default' => __( 'Premium streetwear built for the bold. Limited drops, heavyweight fabrics, no compromises.', 'stolen-youth' ),
			'type'    => 'textarea',
		),
	);

	foreach ( $fields as $key => $field ) {
		$sanitize = 'sanitize_text_field';

		if ( 'textarea' === $field['type'] ) {
			$sanitize = 'wp_kses_post';
		} elseif ( 'email' === $field['type'] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'url' === $field['type'] ) {
			$sanitize = 'esc_url_raw';
		}

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'       => $field['label'],
				'section'     => 'sy_brand',
				'type'        => 'textarea' === $field['type'] ? 'textarea' : $field['type'],
				'description' => isset( $field['description'] ) ? $field['description'] : '',
			)
		);
	}

	$wp_customize->add_setting(
		'sy_hero_image',
		array(
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'sy_hero_image',
			array(
				'label'       => __( 'Hero image', 'stolen-youth' ),
				'section'     => 'sy_brand',
				'mime_type'   => 'image',
				'description' => __( 'Campaign photograph for the homepage hero. Falls back to the brand gradient when empty.', 'stolen-youth' ),
			)
		)
	);
}
add_action( 'customize_register', 'sy_customize_register' );

/**
 * Read a theme mod with a default.
 *
 * @param string $key     Theme mod key.
 * @param string $default Fallback value.
 * @return string
 */
function sy_mod( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );

	return is_string( $value ) ? $value : $default;
}

/**
 * Build the WhatsApp deep link, or an empty string when unconfigured.
 *
 * @return string
 */
function sy_whatsapp_url() {
	$number = preg_replace( '/\D+/', '', sy_mod( 'sy_whatsapp_number' ) );

	if ( '' === $number ) {
		return '';
	}

	$message = sy_mod( 'sy_whatsapp_message', __( 'Hi Stolen Youth, I would like some assistance with an order.', 'stolen-youth' ) );

	return sprintf(
		'https://wa.me/%1$s?text=%2$s',
		rawurlencode( $number ),
		rawurlencode( $message )
	);
}

/**
 * Social profiles that have been configured.
 *
 * @return array
 */
function sy_social_links() {
	$networks = array(
		'instagram' => __( 'Instagram', 'stolen-youth' ),
		'tiktok'    => __( 'TikTok', 'stolen-youth' ),
		'facebook'  => __( 'Facebook', 'stolen-youth' ),
	);

	$links = array();

	foreach ( $networks as $key => $label ) {
		$url = sy_mod( 'sy_' . $key . '_url' );

		if ( $url ) {
			$links[ $key ] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}

	return $links;
}

/* -------------------------------------------------------------------------
 * Product data for the storefront
 * ---------------------------------------------------------------------- */

/**
 * Sample products used until WooCommerce products exist.
 *
 * @param int    $limit  How many to return.
 * @param string $badge  Badge applied to every card.
 * @param int    $offset Starting position in the sample list.
 * @return array
 */
function sy_demo_products( $limit = 4, $badge = '', $offset = 0 ) {
	$demo = array(
		array( 'title' => __( 'Oversized Graphic Tee', 'stolen-youth' ), 'price' => 'R399.00', 'badge' => 'NEW' ),
		array( 'title' => __( 'Heavyweight Hoodie', 'stolen-youth' ), 'price' => 'R749.00', 'badge' => 'BESTSELLER' ),
		array( 'title' => __( 'Boxy Sweatshirt', 'stolen-youth' ), 'price' => 'R649.00', 'badge' => '' ),
		array( 'title' => __( 'Wide-Leg Cargo Pants', 'stolen-youth' ), 'price' => 'R699.00', 'badge' => 'SALE' ),
		array( 'title' => __( 'Utility Shorts', 'stolen-youth' ), 'price' => 'R449.00', 'badge' => '' ),
		array( 'title' => __( 'Canvas Cap', 'stolen-youth' ), 'price' => 'R249.00', 'badge' => 'NEW' ),
	);

	$total  = count( $demo );
	$offset = (int) $offset % $total;
	$items  = array_merge( array_slice( $demo, $offset ), array_slice( $demo, 0, $offset ) );

	$products = array();

	foreach ( array_slice( $items, 0, (int) $limit ) as $item ) {
		$products[] = array(
			'title' => $item['title'],
			'price' => $item['price'],
			'url'   => sy_shop_url(),
			'image' => '',
			'badge' => $badge ? $badge : $item['badge'],
			'demo'  => true,
		);
	}

	return $products;
}

/**
 * Normalised products for the homepage, from WooCommerce when available.
 *
 * @param array $args {
 *     @type int    $limit    Number of products.
 *     @type string $orderby  WooCommerce orderby value.
 *     @type string $category Product category slug.
 *     @type string $badge    Badge applied to every card.
 *     @type int    $offset   Skip this many products.
 * }
 * @return array
 */
function sy_front_page_products( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'limit'    => 4,
			'orderby'  => 'date',
			'category' => '',
			'badge'    => '',
			'offset'   => 0,
		)
	);

	$products = array();

	if ( sy_is_woocommerce_active() && function_exists( 'wc_get_products' ) ) {
		$query_args = array(
			'status'  => 'publish',
			'limit'   => (int) $args['limit'],
			'orderby' => $args['orderby'],
			'order'   => 'DESC',
			'offset'  => (int) $args['offset'],
			'return'  => 'objects',
		);

		if ( $args['category'] ) {
			$query_args['category'] = array( $args['category'] );
		}

		foreach ( wc_get_products( $query_args ) as $product ) {
			$products[] = array(
				'title' => $product->get_name(),
				'price' => $product->get_price_html(),
				'url'   => get_permalink( $product->get_id() ),
				'image' => $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ),
				'badge' => $args['badge'],
				'demo'  => false,
			);
		}
	}

	if ( empty( $products ) ) {
		$products = sy_demo_products( $args['limit'], $args['badge'], $args['offset'] );
	}

	return $products;
}

/**
 * Render a product card.
 *
 * @param array $product Normalised product data.
 */
function sy_product_card( $product ) {
	$product = wp_parse_args(
		$product,
		array(
			'title' => '',
			'price' => '',
			'url'   => '',
			'image' => '',
			'badge' => '',
			'demo'  => false,
		)
	);

	$url   = $product['url'] ? $product['url'] : sy_shop_url();
	$badge = strtoupper( (string) $product['badge'] );

	$badge_class = 'sy-badge';
	if ( 'NEW' === $badge ) {
		$badge_class .= ' sy-badge--new';
	} elseif ( 'SALE' === $badge ) {
		$badge_class .= ' sy-badge--sale';
	} elseif ( 'BESTSELLER' === $badge ) {
		$badge_class .= ' sy-badge--bestseller';
	}

	$placeholder = strtoupper( mb_substr( wp_strip_all_tags( $product['title'] ), 0, 2 ) );
	?>
	<article class="sy-card">
		<a class="sy-card__media" href="<?php echo esc_url( $url ); ?>">
			<?php if ( '' !== $badge ) : ?>
				<span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<?php if ( $product['image'] ) : ?>
				<?php echo wp_kses_post( $product['image'] ); ?>
			<?php else : ?>
				<span class="sy-card__placeholder" aria-hidden="true"><?php echo esc_html( $placeholder ); ?></span>
			<?php endif; ?>
		</a>
		<div class="sy-card__body">
			<h3 class="sy-card__title">
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $product['title'] ); ?></a>
			</h3>
			<p class="sy-card__price"><?php echo wp_kses_post( $product['price'] ); ?></p>
			<?php if ( $product['demo'] ) : ?>
				<span class="sy-card__demo-note"><?php esc_html_e( 'Demo product', 'stolen-youth' ); ?></span>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/* -------------------------------------------------------------------------
 * Navigation fallback
 * ---------------------------------------------------------------------- */

/**
 * Menu shown before the client creates a WordPress menu.
 */
function sy_nav_fallback() {
	$items = array(
		array( __( 'Home', 'stolen-youth' ), home_url( '/' ) ),
		array( __( 'Shop', 'stolen-youth' ), sy_shop_url() ),
		array( __( 'New Arrivals', 'stolen-youth' ), add_query_arg( 'orderby', 'date', sy_shop_url() ) ),
		array( __( 'Collections', 'stolen-youth' ), home_url( '/collections/' ) ),
		array( __( 'About Us', 'stolen-youth' ), home_url( '/about/' ) ),
		array( __( 'Contact', 'stolen-youth' ), home_url( '/contact/' ) ),
	);

	echo '<ul>';

	foreach ( $items as $item ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( $item[1] ),
			esc_html( $item[0] )
		);
	}

	echo '</ul>';
}
