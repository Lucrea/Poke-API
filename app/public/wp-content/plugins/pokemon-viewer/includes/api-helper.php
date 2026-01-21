<?php
if (!defined('ABSPATH')) exit;

// Haalt alle gegevens van een specefieke pokemon op uit de API
// Pakt een naam of ID als param
// Zet json response om naar php array
function pokemon_get_data($identifier) {
    $url = 'https://pokeapi.co/api/v2/pokemon/' . urlencode($identifier);

    $response = wp_remote_get($url);

    if (is_wp_error($response)) return null;

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    return $data ?: null;
}
