<?php
$db = require __DIR__ . '/db.php';
$db['dsn'] = 'sqlite:' . dirname(__DIR__) . '/data/auto_blog_test.sqlite';

return $db;
