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

// Pusat Persiapan & Simulasi Ujian JLPT (N5 - N1)
$routes->get('jlpt', 'JlptController::index');
$routes->get('jlpt/bank-salah', 'JlptController::bankSalah');
$routes->post('jlpt/bank-salah/save', 'JlptController::saveMistake');
$routes->post('jlpt/bank-salah/resolve', 'JlptController::resolveMistake');
$routes->get('jlpt/evaluasi/(:num)', 'JlptController::evaluasi/$1');
$routes->get('jlpt/(:segment)/kosakata', 'JlptController::kosakata/$1');
$routes->get('jlpt/(:segment)/bunpou', 'JlptController::bunpou/$1');
$routes->get('jlpt/(:segment)/dokkai', 'JlptController::dokkai/$1');
$routes->get('jlpt/(:segment)/choukai', 'JlptController::choukai/$1');
$routes->get('jlpt/(:segment)/simulasi', 'JlptController::simulasi/$1');
$routes->get('jlpt/(:segment)/ujian', 'JlptController::ujian/$1');
$routes->post('jlpt/(:segment)/submit', 'JlptController::submitUjian/$1');
$routes->post('jlpt/(:segment)/disqualify', 'JlptController::disqualifyUjian/$1');

// Modul Ujian & Persiapan SSW (Tokutei Ginou)
$routes->get('ssw', 'SswController::index');
$routes->get('ssw/bank-salah', 'SswController::bankSalah');
$routes->post('ssw/bank-salah/resolve', 'SswController::resolveWrong');
$routes->get('ssw/evaluasi/(:num)', 'SswController::evaluasi/$1');
$routes->get('ssw/(:segment)/glosarium', 'SswController::glosarium/$1');
$routes->get('ssw/(:segment)/drill/(:segment)', 'SswController::drill/$1/$2');
$routes->get('ssw/(:segment)/simulasi', 'SswController::simulasi/$1');
$routes->get('ssw/(:segment)/ujian', 'SswController::ujian/$1');
$routes->post('ssw/(:segment)/submit', 'SswController::submit/$1');
$routes->post('ssw/(:segment)/disqualify', 'SswController::disqualify/$1');

// SRS & Daily Streak API
$routes->post('api/srs/review', 'SrsController::review');
$routes->get('api/srs/due', 'SrsController::due');
$routes->post('api/user/activity', 'SrsController::logActivity');

// Simulasi Kaiwa & Mensetsu
$routes->get('kaiwa', 'KaiwaController::index');
$routes->get('kaiwa/(:segment)', 'KaiwaController::play/$1');

// Kamus Mini & Pemecah Kalimat (Analyzer)
$routes->get('analyzer', 'AnalyzerController::index');
$routes->post('api/analyzer/parse', 'AnalyzerController::parse');

// Auth & Gamifikasi
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');
$routes->post('api/quests/claim', 'SrsController::claimQuest');

// Profil & Statistik Belajar (Auth Protected)
$routes->get('profil', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('profil/update', 'ProfileController::update', ['filter' => 'auth']);

// CV Jepang Builder - Rirekisho JIS (Auth Protected)
$routes->get('rirekisho', 'RirekishoController::index', ['filter' => 'auth']);
$routes->post('rirekisho/save', 'RirekishoController::save', ['filter' => 'auth']);
$routes->get('rirekisho/preview', 'RirekishoController::preview', ['filter' => 'auth']);
