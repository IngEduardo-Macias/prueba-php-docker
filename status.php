<?php
header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "status" => "ok",
    "service" => "php-docker-github-test",
    "timestamp" => time()
], JSON_PRETTY_PRINT);
