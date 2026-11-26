<?php
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! ( strpos( pf_section_navigation( '<h2 id="a">Start</h2><h2 id="b">End</h2>' ), 'href="#b"' ) !== false ) ) {
    WP_CLI::error( 'Unexpected plugin behaviour.' );
}
WP_CLI::success( 'Smoke check passed.' );
