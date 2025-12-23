<?php
require_once '../../config/init.php';
if(!is_logged_in()) redirect('../auth/login.php');
$teams = mysqli_query($conn, "SELECT * FROM teams");
?><!doctype html><html><head><meta charset="utf-8"><title>Teams</title><link rel="stylesheet" href="../../assets/css/style.css"></head><body><div class="container">
<h2>Teams</h2><p><a href="home.php">Back</a></p><ul><?php while($t=mysqli_fetch_assoc($teams)){ echo '<li>'.htmlspecialchars($t['name']).'</li>'; } ?></ul></div></body></html>