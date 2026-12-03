<?php
// Titik masuk publik. Logika API berada di src/api.php (di luar docroot).
require (is_file(__DIR__.'/src/api.php') ? __DIR__.'/src' : __DIR__.'/../src').'/api.php';
