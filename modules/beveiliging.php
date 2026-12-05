<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// XML-RPC uitschakelen
add_filter( 'xmlrpc_enabled', '__return_false' );

// REST API beperken tot ingelogde gebruikers.
// Uitzondering: routes die een eigen koppeling openzet via de filter wsu_rest_open_routes,
// bijvoorbeeld add_filter( 'wsu_rest_open_routes', fn( $r ) => [ ...$r, '/mijn-plugin/v1/ping' ] ).
// Alleen exacte routes; zo'n route moet zelf geen gegevens prijsgeven of aannemen.
add_filter( 'rest_authentication_errors', function ( $result ) {
    if ( ! is_user_logged_in() ) {
        $route = untrailingslashit( (string) ( $GLOBALS['wp']->query_vars['rest_route'] ?? '' ) );
        $open  = (array) apply_filters( 'wsu_rest_open_routes', [] );
        if ( $route !== '' && in_array( $route, $open, true ) ) {
            return $result;
        }
        return new WP_Error(
            'rest_not_logged_in',
            'REST API is alleen beschikbaar voor ingelogde gebruikers.',
            [ 'status' => 401 ]
        );
    }
    return $result;
} );

// WordPress versienummer verbergen
add_filter( 'the_generator', '__return_empty_string' );
