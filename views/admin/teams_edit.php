<?php
require_once '../../config/init.php';
if(!is_admin()) redirect('../../views/auth/login.php');
$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT * FROM teams WHERE id = {$id}");
$team = mysqli_fetch_assoc($q);
if(!$team) { echo 'Not found'; exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $coach = $_POST['coach'];
    $stmt = mysqli_prepare($conn, "UPDATE teams SET name=?, coach=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssi', $name, $coach, $id);
    mysqli_stmt_execute($stmt);
    redirect('teams.php');
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Team</title><link rel="stylesheet" href="../../assets/css/style.css"></head>
<body><div class="container">
<h2>Edit Team</h2>
<form method="post">
  <label>Team Name</label><input name="name" value="<?php echo htmlspecialchars($team['name']); ?>" required>
  <label>Coach</label><input name="coach" value="<?php echo htmlspecialchars($team['coach']); ?>">
  <button>Save</button>
</form>
<p><a href="teams.php">Back</a></p>
</div></body></html>