<?php
// Establece el encabezado para indicar que la respuesta es JSON
header('Content-Type: application/json');

// --- SIMULACIÓN DE LA BASE DE DATOS DEL MENÚ ---
// En un entorno real, esta data se obtendría de una consulta SQL
$menu = [
    [
        "id" => 1,
        "nombre" => "Hamburguesa Clásica",
        "precio" => "8.99"
    ],
    [
        "id" => 2,
        "nombre" => "Ensalada César",
        "precio" => "7.50"
    ],
    [
        "id" => 3,
        "nombre" => "Pizza Margarita",
        "precio" => "12.00"
    ],
    [
        "id" => 4,
        "nombre" => "Refresco Cola",
        "precio" => "2.50"
    ],
    [
        "id" => 5,
        "nombre" => "Tarta de Queso",
        "precio" => "4.99"
    ]
];

// Devuelve el array de platos en formato JSON
echo json_encode($menu);
?>