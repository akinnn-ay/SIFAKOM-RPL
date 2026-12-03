<?php
// Titik masuk publik. Logika aplikasi berada di src/app.php (di luar docroot).
require (is_file(__DIR__.'/src/app.php') ? __DIR__.'/src' : __DIR__.'/../src').'/app.php';
