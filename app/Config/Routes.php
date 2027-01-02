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
$routes->post('video-history/mark', 'LearningEnhancementController::markVideoWatched');

// Sensei AI Tutor (riwayat chat per pengguna)
$routes->get('tutor', 'AiTutorController::index', ['filter' => 'auth']);
$routes->get('tutor/history', 'AiTutorController::history');
$routes->post('tutor/chat', 'AiTutorController::send', ['filter' => 'csrf']);
$routes->post('tutor/history/delete', 'AiTutorController::deleteHistory', ['filter' => ['auth', 'csrf']]);

// Pusat Persiapan & Simulasi Ujian JLPT (N5 - N1)
$routes->get('jlpt', 'JlptController::index');
$routes->get('jlpt/bank-soal', 'DailyPracticeController::bankJlpt');
$routes->post('jlpt/bank-soal/jawab', 'DailyPracticeController::answerBankJlpt');
$routes->get('jlpt/latihan-harian', 'DailyPracticeController::jlpt');
$routes->post('jlpt/latihan-harian/submit', 'DailyPracticeController::submitJlpt');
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
$routes->get('jlpt/(:segment)/submit', 'JlptController::submitUjianGet/$1');
$routes->post('jlpt/(:segment)/disqualify', 'JlptController::disqualifyUjian/$1');

// Modul Ujian & Persiapan SSW (Tokutei Ginou)
$routes->get('ssw', 'SswController::index');
$routes->get('ssw/bank-soal', 'DailyPracticeController::bankSsw');
$routes->post('ssw/bank-soal/jawab', 'DailyPracticeController::answerBankSsw');
$routes->get('ssw/latihan-harian', 'DailyPracticeController::ssw');
$routes->post('ssw/latihan-harian/submit', 'DailyPracticeController::submitSsw');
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
$routes->get('kaiwa/ai-mensetsu', 'KaiwaController::aiMensetsu', ['filter' => 'auth']);
$routes->post('kaiwa/ai-mensetsu/start', 'KaiwaController::startAiMensetsu', ['filter' => 'csrf']);
$routes->post('kaiwa/ai-mensetsu/respond', 'KaiwaController::respondAiMensetsu', ['filter' => 'csrf']);
$routes->post('kaiwa/ai-mensetsu/hint', 'KaiwaController::hintAiMensetsu', ['filter' => 'csrf']);
$routes->post('kaiwa/ai-mensetsu/finish', 'KaiwaController::finishAiMensetsu', ['filter' => 'csrf']);
$routes->get('kaiwa/ai-mensetsu/session/(:num)', 'KaiwaController::showAiMensetsuSession/$1', ['filter' => 'auth']);
$routes->get('kaiwa/voice-mensetsu', 'KaiwaController::voiceMensetsu');
$routes->post('kaiwa/voice-evaluate', 'KaiwaController::voiceEvaluate', ['filter' => 'csrf']);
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
$routes->get('auth/google', 'AuthController::googleRedirect');
$routes->get('auth/google/callback', 'AuthController::googleCallback');
$routes->get('forgot-password', 'AuthController::forgotPasswordForm');
$routes->post('forgot-password', 'AuthController::forgotPasswordSubmit');
$routes->get('reset-password', 'AuthController::resetPasswordForm');
$routes->post('reset-password', 'AuthController::resetPasswordSubmit');
$routes->post('api/quests/claim', 'SrsController::claimQuest');

// Profil & Statistik Belajar (Auth Protected)
$routes->get('profil', 'ProfileController::index', ['filter' => 'auth']);
$routes->post('profil/update', 'ProfileController::update', ['filter' => 'auth']);

// CV Jepang Builder - Rirekisho JIS (Auth Protected)
$routes->get('rirekisho', 'RirekishoController::index', ['filter' => 'auth']);
$routes->post('rirekisho/save', 'RirekishoController::save', ['filter' => 'auth']);
$routes->get('rirekisho/preview', 'RirekishoController::preview', ['filter' => 'auth']);
$routes->get('rirekisho/preview/(:num)', 'RirekishoController::preview/$1', ['filter' => 'auth']);
$routes->post('rirekisho/delete/(:num)', 'RirekishoController::delete/$1', ['filter' => 'auth']);
$routes->post('rirekisho/translate', 'RirekishoController::translate', ['filter' => 'auth']);
$routes->post('rirekisho/generate-keirekisho', 'RirekishoController::generateKeirekisho', ['filter' => 'csrf']);

// Peluang Kerja Jepang / Job Matcher (Informasi & Pencocokan Kompetensi)
$routes->get('loker', 'LokerController::index');
$routes->post('loker/save', 'LokerController::toggleSave');
$routes->get('loker/refresh', 'LokerController::refresh');

// Mini-Reading Dokkai, Persiapan Keberangkatan, Mistake Vault, & Catatan Pribadi
$routes->get('dokkai', 'DokkaiController::index');
$routes->get('latihan-menulis', 'WritingController::index');
$routes->get('latihan-membaca-berbicara', 'ReadingSpeakingController::index');
$routes->get('latihan-membaca', 'ReadingSpeakingController::membaca');
$routes->get('latihan-berbicara', 'ReadingSpeakingController::berbicara');
$routes->get('raport', 'ReportController::index', ['filter' => 'auth']);
$routes->post('raport/generate', 'ReportController::generate', ['filter' => 'csrf']);
$routes->get('rekomendasi-buku', 'CurriculumController::books');
$routes->get('latihan-kurikulum', 'CurriculumController::practice');
$routes->post('latihan-kurikulum/generate', 'CurriculumController::generate', ['filter' => 'csrf']);
$routes->post('latihan-kurikulum/check', 'CurriculumController::check', ['filter' => 'csrf']);
$routes->post('latihan-menulis/sakubun/check', 'WritingController::checkSakubun', ['filter' => 'csrf']);
$routes->get('latihan-menulis/sakubun/history', 'WritingController::sakubunHistory');
$routes->post('latihan-menulis/sakubun/delete', 'WritingController::deleteSakubunHistory', ['filter' => 'csrf']);
$routes->get('persiapan-jepang', 'PersiapanController::index');
$routes->get('persiapan-jepang/kurs', 'PersiapanController::kurs');
$routes->post('persiapan-jepang/checklist', 'PersiapanController::toggleChecklist', ['filter' => 'csrf']);
$routes->post('persiapan-jepang/checklist/custom', 'PersiapanController::saveCustomChecklist', ['filter' => 'csrf']);
$routes->post('persiapan-jepang/checklist/custom/delete', 'PersiapanController::deleteCustomChecklist', ['filter' => 'csrf']);
$routes->post('persiapan-jepang/talang/save', 'PersiapanController::saveTalangSimulation', ['filter' => 'csrf']);
$routes->post('persiapan-jepang/talang/delete', 'PersiapanController::deleteTalangSimulation', ['filter' => 'csrf']);
$routes->get('mistake-vault', 'MistakeVaultController::index');
$routes->post('mistake-vault/resolve', 'MistakeVaultController::resolve');
$routes->post('mistake-vault/explain', 'MistakeVaultController::explain', ['filter' => 'csrf']);
$routes->get('api/notes', 'NotesController::show');
$routes->post('api/notes/save', 'NotesController::save');
$routes->get('api/search', 'SearchController::index');
$routes->get('api/tts', 'TtsController::speak');
