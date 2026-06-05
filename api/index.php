<?php

if (! getenv('VIEW_COMPILED_PATH')) {
    putenv('VIEW_COMPILED_PATH=/tmp/views');
    $_ENV['VIEW_COMPILED_PATH'] = '/tmp/views';
    $_SERVER['VIEW_COMPILED_PATH'] = '/tmp/views';
}

if (! is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0777, true);
}

require __DIR__.'/../public/index.php';
