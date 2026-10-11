<?php
// Detección automática de la URL Base del proyecto
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($scriptName, '/') . '/';
define('BASE_URL', $baseUrl);

// Datos de ejemplo para iterar en las vistas (Mock Data)
$destacados_mock = [
    ['id' => 1, 'nombre' => 'Crema Facial Dermaglos Ultra Hidratacion dia/noche x 50gr', 'marca' => 'Dermaglos', 'precio' => 25580, 'ranking' => 5, 'img' => 'cremafacial.jpg'],
    ['id' => 2, 'nombre' => 'Protector Solar SPF 50 Emulsion x 250 ml', 'marca' => 'Dermaglos', 'precio' => 24960, 'ranking' => 4, 'img' => 'protectorsolar.jpg'],
    ['id' => 3, 'nombre' => 'Perfume Ciel Love x 30ml', 'marca' => 'Ciel', 'precio' => 26400, 'ranking' => 5, 'img' => 'perfume.jpg'],
    ['id' => 4, 'nombre' => 'Crema corporal reafirmante NIVEA Q10 Pura + Vitamina C x 250 ml', 'marca' => 'Nivea', 'precio' => 15000, 'ranking' => 4, 'img' => 'nivea.jpg'],
    ['id' => 5, 'nombre' => 'Shampoo Elvive Reparacion Total Keratin x 200 ml', 'marca' => 'Elvive', 'precio' => 8800, 'ranking' => 3, 'img' => 'shampoo.jpg'],
    ['id' => 6, 'nombre' => 'Jabon Liquido Corporal Baby Dove Humectacion Enriquecida x 200 ml', 'marca' => 'Dave', 'precio' => 6700, 'ranking' => 4, 'img' => 'jabonliquido.jpg'],
];
