<?php
declare(strict_types=1);
$db = new PDO('sqlite:' . $argv[1]);
$db->exec("INSERT INTO rita_param (k, v, note_ru) VALUES ('secret_api_key', 42, 'secret-value')");
