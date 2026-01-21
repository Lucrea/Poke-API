<?php
/*
Plugin Name: Pokemon Viewer
Description: Haalt Pokemon data op via PokeAPI en toont dit via shortcodes inclusief type-filter en zoekbalk.
Version: 1.2
Author: Lucrea
*/

if (!defined('ABSPATH')) exit;

// Include alle modules
require_once plugin_dir_path(__FILE__) . 'includes/api-helper.php';
require_once plugin_dir_path(__FILE__) . 'includes/admin-settings.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcodes.php';
require_once plugin_dir_path(__FILE__) . 'includes/ajax.php';

// Enqueeu javascript en css
add_action('wp_enqueue_scripts', function(){
    wp_enqueue_script('pokemon-search-js', plugin_dir_url(__FILE__) . 'assets/js/pokemon-search.js', ['jquery'], null, true);
    wp_localize_script('pokemon-search-js', 'pokemonSearchAjax', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);

    wp_enqueue_style('pokemon-viewer-css', plugin_dir_url(__FILE__) . 'assets/css/pokemon-style.css');
});
