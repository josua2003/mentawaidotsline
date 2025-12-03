<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// Order: English, Italian, Indonesian (default language first)
$available = ['en', 'it', 'id'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $available)) {
  $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';
$translations = [];
$langFile = __DIR__ . '/lang/' . $lang . '.php';
if (file_exists($langFile)) {
  $translations = include $langFile;
}
$t = $translations;
