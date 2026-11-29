<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'wp_body_open', 'wptb_render_global_header' );
add_action( 'wp_footer', 'wptb_render_global_content' );

/**
 * Prints the header content right after <body> on themes that call wp_body_open().
 *
 * Printing it as markup lets scripts in it (e.g. tracking codes) run, which they don't when
 * injected with innerHTML. Themes without wp_body_open() keep the footer fallback below.
 *
 * @since 1.4
 */
function wptb_render_global_header() {
	$enable_global_content = (bool) wptb_get_option( 'global-content-enable' );
	if ( true !== $enable_global_content ) {
		return;
	}

	$header_content = trim( wptb_get_option( 'global-content-header' ) );

	if ( ! empty( $header_content ) ) {
		echo '<div id="wptb_global_header">' . stripslashes( $header_content ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Admin-provided HTML, meant for tracking codes and embeds.
	}
}

/**
 * Injects header content after the body and puts footer content.
 * @since 1.0
 */
function wptb_render_global_content() {

	$enable_global_content = (bool) wptb_get_option( 'global-content-enable' );
	if ( true !== $enable_global_content ) {
		return;
	}

	$header_content = trim( wptb_get_option( 'global-content-header' ) );
	$footer_content = trim( wptb_get_option( 'global-content-footer' ) );

	// Fallback for themes that don't call wp_body_open(); scripts inside are not executed this way.
	if ( ! empty( $header_content ) && ! did_action( 'wp_body_open' ) ) {
		?>
		<script type="text/javascript">
			var node = document.createElement("div");
			var att = document.createAttribute("id");
			att.value = "wptb_global_header";
			node.setAttributeNode(att);
			node.innerHTML = <?php echo json_encode( stripslashes( $header_content ) ); ?>;
			document.getElementsByTagName("body")[0].insertBefore(node, document.getElementsByTagName("body")[0].firstChild);
		</script>
		<?php
	}

	if ( ! empty( $footer_content ) ) {
		echo '<div id="wptb_global_footer">' . stripslashes( $footer_content ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Admin-provided HTML, meant for tracking codes and embeds.
	}

}

