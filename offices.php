<?php
require 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['phone']);
    if ($name !== '' && $location !== '') {
        $stmt = $conn->prepare("INSERT INTO offices (name, location, phone) VALUES (?, ?, ?)");
        $stmt->execute([$name, $location, $phone]);
        $message = 'Office added successfully.';
    } else {
        $message = 'Enter office name and location.';
    }
}
$offices = $conn->query("SELECT * FROM offices ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Offices</title><link rel="stylesheet" href="style.css"></head>
<body><div class="container"><a href="index.php">Home</a><h1>Offices</h1>
<?php if ($message) echo '<p class="message">'.htmlspecialchars($message).'</p>'; ?>
<form method="post">
    <label>Office name</label><input name="name" required>
    <label>Location</label><input name="location" required>
    <label>Phone</label><input name="phone">
    <button type="submit">Add Office</button>
</form>
<h2>All Offices</h2><table><tr><th>ID</th><th>Name</th><th>Location</th><th>Phone</th></tr>
<?php foreach ($offices as $office): ?><tr>
<td><?= $office['id'] ?></td><td><?= htmlspecialchars($office['name']) ?></td><td><?= htmlspecialchars($office['location']) ?></td><td><?= htmlspecialchars($office['phone'] ?? '') ?></td>
</tr><?php endforeach; ?>
</table></div></body></html>
