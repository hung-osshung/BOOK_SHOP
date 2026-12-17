<?php
require_once __DIR__ . '/../core/app.php';
$_SESSION = [];
session_destroy();
di('/index.php');
