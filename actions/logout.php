<?php
session_start();
require_once __DIR__ . '/../inc/functions.php';
session_destroy();
redirect('/login.php');
