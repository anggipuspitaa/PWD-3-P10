<?php
require_once 'session.php';
Auth::logout();
header("Location: login.php?logout=1");
exit;
