<?php
$redis = new Redis();
$redis->connect('127.0.0.1', 6379); // default Redis port

if (!$redis) {
    die("Redis connection failed");
}
?>
