<?php 

function na_parse_request( $query ) {

    if ( ! $query->is_main_query() || 2 != count( $query->query ) || ! isset( $query->query['page'] ) ) {
        return;
    }

    if ( ! empty( $query->query['name'] ) ) {
        // Replace 'our-works' with your cpt slug.
        $query->set( 'post_type', array( 'post', 'our-works', 'page' ) );
    }
}
add_action( 'pre_get_posts', 'na_parse_request' );

?>