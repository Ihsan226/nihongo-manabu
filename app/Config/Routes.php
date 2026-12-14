<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('hiragana', 'Home::hiragana');
$routes->get('katakana', 'Home::katakana');
$routes->get('kanji', 'KanjiController::index');
$routes->get('kanji/(:num)', 'KanjiController::detail/$1');
$routes->get('kosakata', 'VocabularyController::index');
$routes->get('kosakata/kategori/(:segment)', 'VocabularyController::byCategory/$1');
$routes->get('kosakata/flashcard', 'VocabularyController::flashcard');
$routes->get('partikel', 'ParticleController::index');
$routes->get('partikel/(:segment)', 'ParticleController::detail/$1');
