<?php
// Cargar lista de pokédex (no se usa mucho aquí, pero lo dejo por si lo necesitas)
$json_data = file_get_contents('https://pokeapi.co/api/v2/region');
$json_decod = json_decode($json_data);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokemon</title>
    <link rel="stylesheet" type="text/css" href="examen.css">
</head>

<body>
    <header>
        Mi blog de &nbsp;&nbsp;
        <img src="img/International_Pokémon_logo.svg.png" width="180">
    </header>

    <nav>
        <strong>
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/2/">G1 Kanto</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/3/">G2 Johto</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/4/">G3 Hoenn</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/5/">G4 Sinnoh</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/8/">G5 Unova</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/12/">G6 Kalos</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/16/">G7 Alola</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/27/">G8 Galar</a> &nbsp;&nbsp;
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/30/">G9 Paldea</a>  &nbsp;&nbsp;
            <a href="buscador.php">Buscador</a>
        </strong>
    </nav>
    <div id="iniciales">

        <table id="pokedex">
            <tr>
                <th>Pokedex</th>
                <th>Pokemon</th>
            </tr>
            <?php
            if (!isset($_GET['api'])) {
                die("Selecciona una region");
            }

            $api = $_GET['api'];
            // Cargar datos de la API
            $json_data = file_get_contents($api);
            $json = json_decode($json_data, true);

            // Nombre de la pokédex
            $pokedexName = ucfirst($json['name']);

            foreach ($json['pokemon_entries'] as $entry) {
                $number = $entry['entry_number'];
                $pokemon = $entry['pokemon_species']['name'];
                $url = $entry['pokemon_species']['url'];

                echo '<tr><td>' . $number . '</a></td>';
                echo '<td><a href=index.php?name=' . htmlspecialchars($pokemon) . '>' . $pokemon . '</a></tr>';
            }
            ?>
        </table>
    </div>
    <div class="abajo">
    </div>
    <footer>
        Trabajo &nbsp;<strong>Desarrollo Web en Entorno Servidor</strong>&nbsp; 2023/2024 IES Serra Perenxisa.
    </footer>
</body>

</html>