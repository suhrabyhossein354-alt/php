<?php

// edit_user.php

require_once "database.php";

$id = $_GET["id"] ?? "";
if ($id) {
if(!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
    exit("invalid id");
}

$id = (int) $id;

$sql = "SELECT id, username FROM user WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id" => $id
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user) {
    exit("user not found");
}
}
?>

<?php if($user): ?>


<form action="update_user.php" method="POST"> 
        <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?>">
        <label for="username">Update username | curent is <?php echo htmlspecialchars($user["username"]); ?></label>
        <input name="username" id="username" type="text" required>
        
        <button type="submit" id="submit_button">Submit</button>
</form>


<form action="delete_user.php" method="POST"> 
    <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?>">
    <button type="submit" id="submit_button">DELETE ACOUNT</button>
</form>



<?php endif; ?>