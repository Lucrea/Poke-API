// regelt de volledige Pokémon zoekfunctionaliteit
// luistert naar input in het zoekveld
jQuery(document).ready(function($){
    $('#pokemon_search_input').on('input', function(){
        let term = $(this).val();

        // Stop als er geen zoekterm is en verwijder bestaande termen
        if(term.length<1) {
            $('#pokemon_search_results').html(''); return;
        }

        // Ajax call naar wordpress om de suggestie te laden
        $.get(pokemonSearchAjax.ajaxurl,{
            action:'pokemon_search',
            term:term
        }, function(data){

            // Lijst met suggesties word gebouwd
            let html = '';
            data.forEach(p=>
                html += `<div class="pokemon-suggestion" data-name="${p.name}">${p.name}</div>`);
            $('#pokemon_search_results').html(html);
        });
    });

    // Handelt de selectie van de autocomplete lijst af
    // Laadrt en toont pokemon info
    $(document).on('click','.pokemon-suggestion', function(){

        let name = $(this).data('name');

        // Maak suggesties leeg na selecteren
        $('#pokemon_search_results').html('');

        //Haal pokemon info op van selectie
        $.get('https://pokeapi.co/api/v2/pokemon/' + name, function(data){

            let types = data.types.map(t=>t.type.name).join(', ');

            // Render pokemon hier
            let html = `<div class="pokemon-card">
                <h3>${data.name}</h3>
                <img src="${data.sprites.front_default}" />
                <p>Height: ${data.height} | Weight: ${data.weight}</p>
                <p>Types: ${types}</p>
            </div>`;

            $('#pokemon_search_card').html(html);
        });
    });
});
