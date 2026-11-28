<?php
$d = json_decode(file_get_contents('php://input'), true);
$dir = __DIR__ . '/' . $d['filepath'];
if (!is_dir($dir)) mkdir($dir, 0777, true);
file_put_contents($dir . basename($d['filename']), $d['filedata']);
echo 'ok';