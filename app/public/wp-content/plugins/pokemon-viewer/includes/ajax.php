<?php
if (!defined('ABSPATH')) exit;

// Link javascript functie naar php functie
add_action('wp_ajax_pokemon_search','pokemon_search_ajax');
add_action('wp_ajax_nopriv_pokemon_search','pokemon_search_ajax');

// Haalt lijst op en filtert op onze zoekterm
// Geeft 10 waardes terug
function pokemon_search_ajax(){

    $term = sanitize_text_field($_GET['term'] ?? '');

    // Stop functie als er een invalid term is
    if(!$term) wp_send_json([]);

    // Haalt eerst de hgele lijst op vanuit cache
    $all_pokemon = get_transient('pokemon_all_list');

    // Als cache niet is geladen/bestaat haal de lijst op via de API
    if(!$all_pokemon){
        $response = wp_remote_get('https://pokeapi.co/api/v2/pokemon?limit=1000');

        // Sla de API response op om onnodige calls te voorkomen
        if(!is_wp_error($response)){
            $data = json_decode(wp_remote_retrieve_body($response), true);
            $all_pokemon = $data['results'] ?? [];
            set_transient('pokemon_all_list',$all_pokemon,24*HOUR_IN_SECONDS);
        } else $all_pokemon = [];
    }

    // Filter lijst op namen die de term bevat
    $matches = array_filter(
        $all_pokemon,
        fn($p)=>stripos($p['name'],$term)!==false);

    // Stuur resultaten terug als json
    wp_send_json(array_slice(array_values($matches),0,10));
}
