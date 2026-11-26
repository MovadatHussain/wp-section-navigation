<?php
/**
 * Plugin Name: Section Navigation
 * Description: Create an in-page contents list for article headings.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

function pf_section_navigation( $html ) {
    if ( ! class_exists( 'DOMDocument' ) ) {
        return $html;
    }
    $doc = new DOMDocument();
    $doc->loadHTML( '<meta charset="utf-8"><body>' . $html . '</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
    $links = array();
    foreach ( $doc->getElementsByTagName( 'h2' ) as $heading ) {
        $id = $heading->getAttribute( 'id' );
        if ( '' !== $id && ! isset( $links[ $id ] ) ) {
            $links[ $id ] = '<li><a href="#' . esc_attr( rawurlencode( $id ) ) . '">' . esc_html( $heading->textContent ) . '</a></li>';
        }
    }
    return count( $links ) < 2 ? $html : '<nav aria-label="On this page"><ul>' . implode( '', $links ) . '</ul></nav>' . $html;
}
add_filter( 'the_content', function ( $html ) {
    return is_singular( 'post' ) && in_the_loop() && is_main_query() ? pf_section_navigation( $html ) : $html;
} );
