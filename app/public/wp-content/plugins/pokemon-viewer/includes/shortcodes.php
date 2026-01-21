<?php
if (!defined('ABSPATH')) exit;

// Helper functie voor rendering
// Neemt de settings mee in het bepalen wat mag laden
function pokemon_render_card($data) {
    $toon_afbeelding = get_option('pokemon_show_image', 1);
    $toon_types     = get_option('pokemon_show_types', 1);

    $html  = '<div class="pokemon-card">';
    $html .= '<h3>' . esc_html($data['name']) . '</h3>';

    if ($toon_afbeelding && !empty($data['sprites']['front_default'])) {
        $html .= '<img src="' . esc_url($data['sprites']['front_default']) . '" alt="' . esc_attr($data['name']) . '">';
    }

    $html .= '<p>Height: ' . esc_html($data['height']) . ' | Weight: ' . esc_html($data['weight']) . '</p>';

    if ($toon_types) {
        $types = array_map(fn($t)=>$t['type']['name'], $data['types']);
        $html .= '<p>Types: ' . esc_html(implode(', ', $types)) . '</p>';
    }
    $html .= '</div>';
    return $html;
}

// ===============================
// [pokemon] shortcode
// Laat default pokemon zien
// Of eenvoud specefieke pokemon
// ===============================
add_shortcode('pokemon', function($atts){
    $atts = shortcode_atts(['name'=>get_option('pokemon_default_name','pikachu')], $atts);
    $data = pokemon_get_data($atts['name']);
    return $data ? pokemon_render_card($data) : '<p>Pokemon niet gevonden.</p>';
});

// ===============================
// [pokemon_list] shortcode
// Laat meerdere pokemon zien door te loopen door results
// ===============================
add_shortcode('pokemon_list', function(){
    $limit = get_option('pokemon_max_results',10);
    $html = '<div class="pokemon-list" style="display:flex;flex-wrap:wrap;">';

    $response = wp_remote_get('https://pokeapi.co/api/v2/pokemon?limit=' . intval($limit));
    if(is_wp_error($response)) return '<p>Kan lijst niet ophalen.</p>';

    $data = json_decode(wp_remote_retrieve_body($response), true);
    foreach($data['results'] as $poke){
        $poke_data = pokemon_get_data($poke['name']);
        if($poke_data) $html .= pokemon_render_card($poke_data);
    }
    $html .= '</div>';
    return $html;
});

// ===============================
// [pokemon_type type="fire" limit="10"] shortcode
// Laat specefiek type pokemon zien met een limiet
// ===============================
add_shortcode('pokemon_type', function($atts){
    $atts = shortcode_atts(['type'=>'fire','limit'=>10], $atts);
    $response = wp_remote_get('https://pokeapi.co/api/v2/type/' . urlencode($atts['type']));
    if(is_wp_error($response)) return '<p>Kan type niet ophalen.</p>';

    $data = json_decode(wp_remote_retrieve_body($response), true);
    if(!$data || !isset($data['pokemon'])) return '<p>Geen Pokémon gevonden.</p>';

    // Loopt door alle types heen en haalt voor elke pokemon data op en een render
    $html = '<div class="pokemon-list" style="display:flex;flex-wrap:wrap;">';
    $count = 0;
    foreach($data['pokemon'] as $poke){
        if($count++ >= intval($atts['limit'])) break;
        $poke_data = pokemon_get_data($poke['pokemon']['name']);
        if($poke_data) $html .= pokemon_render_card($poke_data);
    }
    $html .= '</div>';
    return $html;
});

// ===============================
// [pokemon_search] shortcode
// Door AJAX request worden de resultaten live geupdate tijdens het zoeken
// Op selectie pokemon laat de volledige kaart zien
// ===============================
add_shortcode('pokemon_search', function(){
    return '<div class="pokemon-search">
        <input type="text" id="pokemon_search_input" placeholder="Zoek een Pokémon...">
        <div id="pokemon_search_results"></div>
        <div id="pokemon_search_card"></div>
    </div>';
});
