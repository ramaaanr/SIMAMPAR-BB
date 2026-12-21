<?php
$city = 'Banjarbaru';
$apiKey = '7c13ad8a23e95f00e1d26bbfbba23a06';
$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";
header('Content-Type: application/json');
echo file_get_contents($url);
