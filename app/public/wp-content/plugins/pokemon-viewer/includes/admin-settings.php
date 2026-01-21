<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function() {
    add_options_page(
        'Pokemon Instellingen',
        'Pokemon Plugin',
        'manage_options',
        'pokemon-plugin',
        'pokemon_settings_page'
    );
});

function pokemon_settings_page() {
    if (isset($_POST['pokemon_save_settings'])) {
        if (!current_user_can('manage_options')) return;
        check_admin_referer('pokemon_settings_nonce');

        $default_name = sanitize_text_field($_POST['pokemon_default_name']);
        $max_results  = intval($_POST['pokemon_max_results']);
        $show_image   = isset($_POST['pokemon_show_image']) ? 1 : 0;
        $show_types   = isset($_POST['pokemon_show_types']) ? 1 : 0;

        update_option('pokemon_default_name', $default_name);
        update_option('pokemon_max_results', $max_results);
        update_option('pokemon_show_image', $show_image);
        update_option('pokemon_show_types', $show_types);

        echo '<div class="updated"><p>Instellingen opgeslagen!</p></div>';
    }

    $default_name = get_option('pokemon_default_name', 'pikachu');
    $max_results  = get_option('pokemon_max_results', 10);
    $show_image   = get_option('pokemon_show_image', 1);
    $show_types   = get_option('pokemon_show_types', 1);

    ?>
    <div class="wrap">
        <h1>Pokemon Plugin Instellingen</h1>
        <form method="post">
            <?php wp_nonce_field('pokemon_settings_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th>Standaard Pokemon Naam</th>
                    <td><input type="text" name="pokemon_default_name" value="<?php echo esc_attr($default_name); ?>" /></td>
                </tr>
                <tr>
                    <th>Aantal Resultaten (overzicht)</th>
                    <td><input type="number" name="pokemon_max_results" value="<?php echo esc_attr($max_results); ?>" min="1" /></td>
                </tr>
                <tr>
                    <th>Toon Afbeelding</th>
                    <td><input type="checkbox" name="pokemon_show_image" value="1" <?php checked(1, $show_image); ?> /></td>
                </tr>
                <tr>
                    <th>Toon Types</th>
                    <td><input type="checkbox" name="pokemon_show_types" value="1" <?php checked(1, $show_types); ?> /></td>
                </tr>
            </table>
            <p><input type="submit" name="pokemon_save_settings" class="button button-primary" value="Opslaan"></p>
        </form>
    </div>
    <?php
}
