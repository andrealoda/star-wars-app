<?php

$characters = [
    [
        'id' => 1,
        'nomePersonaggio' => 'Luke Skywalker',
        'isLatoOscuro' => false,
        'altezzaCm' => 172,
    ],
    [
        'id' => 2,
        'nomePersonaggio' => 'Darth Vader',
        'isLatoOscuro' => true,
        'altezzaCm' => 203,
    ],
    [
        'id' => 3,
        'nomePersonaggio' => 'Obi-Wan Kenobi',
        'isLatoOscuro' => false,
        'altezzaCm' => 182,
    ],
    [
        'id' => 4,
        'nomePersonaggio' => 'Darth Maul',
        'isLatoOscuro' => true,
        'altezzaCm' => 175,
    ],
];

function ricerca($array)
{
    $soluzione = [];

    foreach ($array as $personaggio) {
        if ($personaggio['isLatoOscuro'] === true) {
            $soluzione[] = $personaggio['nomePersonaggio'];
        }
    }

    return $soluzione;
}

dd(ricerca($characters));
