<?php

add_action( 'after_setup_theme', function() {
    remove_action( 'generate_footer', 'generate_construct_footer' );
} );

function ctd_scripts() {
    wp_enqueue_style('bs533', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
}
add_action( 'wp_enqueue_scripts', 'ctd_scripts' );
