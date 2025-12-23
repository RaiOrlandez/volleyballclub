<?php
require_once '../../config/init.php';
if(!is_logged_in()) redirect('../auth/login.php');
$players = mysqli_query($conn, "SELECT p.*, t.name as team_name FROM players p LEFT JOIN teams t ON p.team_id=t.id");
?><!doctype html><html><head><meta charset="utf-8"><title>Players</title><link rel="stylesheet" href="../../assets/css/style.css"></head><body><div class="container">
<h2>Players</h2><p><a href="home.php">Back</a></p><table border="1" cellpadding="6"><tr><th>Name</th><th>Team</th><th>Pos</th></tr><?php while($p=mysqli_fetch_assoc($players)){ echo '<tr><td>'.htmlspecialchars($p['first_name'].' '.$p['last_name']).'</td><td>'.htmlspecialchars($p['team_name']).'</td><td>'.htmlspecialchars($p['position']).'</td></tr>'; } ?></table></div></body></html>