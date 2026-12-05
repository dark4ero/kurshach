<?php
require_once __DIR__ . '/../inc/db.php';
$_SESSION = [];
session_destroy();
header('Location: /admin/login.php');
