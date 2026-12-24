<?php
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit;
}
$user_id = (int) $_SESSION['user_id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// users table ke columns khud padh lo (id, email, password badle nahi jayenge)
$fields = [];
$result = mysqli_query($conn, "SHOW COLUMNS FROM users");
while ($col = mysqli_fetch_assoc($result)) {
    if (!in_array($col['Field'], ['id', 'email', 'password'])) {
        $fields[$col['Field']] = $col['Type'];
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = "Page dobara load karke try karo.";
    } else {
        $set = [];
        $values = [];
        foreach ($fields as $name => $type) {
            $value = trim($_POST[$name] ?? '');
            if ($value === '') {
                $error = "Saare fields bharo.";
            }
            $set[] = "`$name` = ?";
            $values[] = $value;
        }
        if ($error == '' && $set) {
            $values[] = $user_id;
            try {
                $stmt = mysqli_prepare($conn, "UPDATE users SET " . implode(', ', $set) . " WHERE id = ?");
                mysqli_stmt_bind_param($stmt, str_repeat('s', count($values)), ...$values);
                if (mysqli_stmt_execute($stmt)) {
                    if (isset($_SESSION['full_name'], $_POST['full_name'])) {
                        $_SESSION['full_name'] = trim($_POST['full_name']);
                    }
                    header("location: dashboard.php");
                    exit;
                }
                $error = "Save nahi hua: " . mysqli_error($conn);
            } catch (mysqli_sql_exception $e) {
                $error = "Save nahi hua: " . $e->getMessage();
            }
        }
    }
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile | PG Life</title>
    <?php include "includes/head_links.php"; ?>
</head>
<body>
    <?php include "includes/header.php"; ?>

    <div class="container my-5" style="max-width: 500px;">
        <h2>Edit Profile</h2>
        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php } ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <?php foreach ($fields as $name => $type) {
                $value = $_POST[$name] ?? $user[$name];
            ?>
                <div class="form-group mb-3">
                    <label><?= htmlspecialchars(ucwords(str_replace('_', ' ', $name))) ?></label>
                    <?php if (strpos($type, 'enum(') === 0) {
                        preg_match_all("/'([^']*)'/", $type, $options);
                    ?>
                        <select class="form-control" name="<?= htmlspecialchars($name) ?>">
                            <?php foreach ($options[1] as $option) { ?>
                                <option <?= $option == $value ? 'selected' : '' ?>><?= htmlspecialchars($option) ?></option>
                            <?php } ?>
                        </select>
                    <?php } else { ?>
                        <input class="form-control" type="text" name="<?= htmlspecialchars($name) ?>" value="<?= htmlspecialchars($value ?? '') ?>" required>
                    <?php } ?>
                </div>
            <?php } ?>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <?php include "includes/footer.php"; ?>
</body>
</html>
