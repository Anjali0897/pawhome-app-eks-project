<?php header('Content-Type: application/json');
$s = ['status' => 'ok', 'pod' => gethostname()];
if (isset($_GET['deep'])) { // readiness: /health.php?deep=1 ; liveness: /health.php
  try { require_once __DIR__ . '/config.php'; db()->query('SELECT 1'); $s['db'] = 'ok'; }
  catch (Throwable $x) { http_response_code(503); $s['status'] = 'degraded'; $s['db'] = 'down'; }
}
echo json_encode($s);
