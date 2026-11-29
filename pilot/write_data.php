<?php
// write_data.php -- saves one participant's CSV.
//
// Security model:
//   * The data directory is fixed here; the client cannot choose it.
//   * The filename must match <6 digits>_<protocol>.csv exactly.
//   * The file must already exist (reserved by sequencetask.php when the
//     session started) and must still be empty (write-once).
//   * Every failure returns a non-2xx status so the client's error branch runs.

const DATA_DIR = __DIR__ . '/task/data';   // must match $dataDir in task/sequencetask.php
const MAX_BYTES = 5 * 1024 * 1024;          // far above a real session (~100 KB)

header('Content-Type: text/plain; charset=utf-8');

function fail(int $code, string $msg): void {
    http_response_code($code);
    echo $msg;
    exit;
}

// 1. Only POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail(405, 'POST only');
}

// 2. Read and size-check the body
$raw = file_get_contents('php://input', false, null, 0, MAX_BYTES + 1);
if ($raw === false || $raw === '') {
    fail(400, 'empty request');
}
if (strlen($raw) > MAX_BYTES) {
    fail(413, 'request too large');
}

// 3. Parse JSON and check required fields
$d = json_decode($raw, true);
if (!is_array($d) || !isset($d['filename'], $d['filedata'])
    || !is_string($d['filename']) || !is_string($d['filedata'])) {
    fail(400, 'malformed request');
}
// $d['filepath'] is deliberately ignored.

// 4. Filename must be exactly <6 digits>_<protocol>.csv
$filename = $d['filename'];
if (!preg_match('/^[0-9]{6}_[A-Za-z0-9_-]+\.csv\z/', $filename)) {
    fail(400, 'invalid filename');
}
$path = DATA_DIR . '/' . $filename;

// 5. File must already exist (reserved at session start)
if (!is_file($path)) {
    fail(404, 'unknown participant');
}

// 6. Open, lock, confirm still empty, write, verify
$fh = @fopen($path, 'r+');
if ($fh === false) {
    fail(500, 'could not open data file');
}
if (!flock($fh, LOCK_EX)) {
    fclose($fh);
    fail(500, 'could not lock data file');
}
$stat = fstat($fh);
if ($stat === false || $stat['size'] !== 0) {
    flock($fh, LOCK_UN);
    fclose($fh);
    fail(409, 'data already saved for this participant');
}

$data = $d['filedata'];
$written = fwrite($fh, $data);
$flushed = fflush($fh);
flock($fh, LOCK_UN);
fclose($fh);

if ($written === false || $written !== strlen($data) || !$flushed) {
    fail(500, 'write failed');
}

http_response_code(200);
echo 'ok';
