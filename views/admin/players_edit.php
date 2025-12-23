<?php
require_once '../../config/init.php';
if(!is_admin()) redirect('../../views/auth/login.php');
$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT * FROM players WHERE id = {$id}");
$player = mysqli_fetch_assoc($q);
if(!$player) { echo 'Not found'; exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $team_id = $_POST['team_id'] ?: null;
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $position = $_POST['position'];
    $number = (int)$_POST['number'];
    $stmt = mysqli_prepare($conn, "UPDATE players SET team_id=?, first_name=?, last_name=?, position=?, number=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'isssii', $team_id, $first, $last, $position, $number, $id);
    mysqli_stmt_execute($stmt);
    redirect('players.php');
}
$teams = mysqli_query($conn, "SELECT id,name FROM teams");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Player</title><link rel="stylesheet" href="../../assets/css/style.css"></head>
<body><div class="container">
<h2>Edit Player</h2>
<form method="post">
  <label>Team</label><select name="team_id"><option value="">-- None --</option><?php while($t = mysqli_fetch_assoc($teams)){ $sel = ($player['team_id']==$t['id'])?'selected':''; echo '<option '.$sel.' value="'.$t['id'].'">'.htmlspecialchars($t['name']).'</option>'; } ?></select>
  <label>First Name</label><input name="first_name" value="<?php echo htmlspecialchars($player['first_name']); ?>" required>
  <label>Last Name</label><input name="last_name" value="<?php echo htmlspecialchars($player['last_name']); ?>">
  <label>Position</label><input name="position" value="<?php echo htmlspecialchars($player['position']); ?>">
  <label>Number</label><input name="number" type="number" value="<?php echo htmlspecialchars($player['number']); ?>">
  <button>Save</button>
</form>
<p><a href="players.php">Back</a></p>
</div></body></html>