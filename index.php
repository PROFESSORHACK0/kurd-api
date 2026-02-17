<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}

header('Content-Type: text/plain');
echo "20SYCXHIU5HAEWZI36C5";
exit;
