<?php
// Cargar lista de pokédex (no se usa mucho aquí, pero lo dejo por si lo necesitas)
$json_data = file_get_contents('https://pokeapi.co/api/v2/pokedex');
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
            <a href="pokemonMostrar.php?api=https://pokeapi.co/api/v2/pokedex/30/">G9 Paldea</a> &nbsp;&nbsp;
            <a href="buscador.php">Buscador</a>
        </strong>
    </nav>
    <div id="iniciales">
        <?php
        if (!isset($_GET['name'])) {
            die("No se ha seleccionado ningun pokemon");
        }
        $name = $_GET['name'];
        $datosPokemon = file_get_contents("https://pokeapi.co/api/v2/pokemon/$name");
        $decodedPokemon = json_decode($datosPokemon);   
        ?>

        <table>
            <tr>
                <th>Pokedex</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Peso</th>
            </tr>
            <tr>
                <?php
                echo "<td>" . $decodedPokemon->id . "</td>";
                echo "<td><img src='" . $decodedPokemon->sprites->front_default . "'></td>";
                echo "<td>" . $decodedPokemon->name . "</td>";
                echo "<td>" . $decodedPokemon->height . "</td>";
                ?>
            </tr>
        </table>
    </div>
    <div class="abajo">
    </div>
    <footer>
        Trabajo &nbsp;<strong>Desarrollo Web en Entorno Servidor</strong>&nbsp; 2023/2024 IES Serra Perenxisa.
    </footer>
</body>

</html>