<?php
require_once '../../config/init.php';
session_destroy();
redirect('../../views/auth/login.php');
?>