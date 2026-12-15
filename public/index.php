<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('/', function () {
    page('home', [], 'Accueil');
});

Flight::start();
