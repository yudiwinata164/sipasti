<?php

$env = parse_ini_file(__DIR__ . '/../.env');

define('APP_NAME', $env['APP_NAME']);
define('APP_ENV', $env['APP_ENV']);
define('BASE_URL', rtrim($env['BASE_URL'], '/'));
