<?php
require 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_car'])) {
    $stmt = $conn->prepare("INSERT INTO cars (office_id, model, year, plate_number, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['office_id'], trim($_POST['model']), $_POST['year'], trim($_POST['plate_number']), $_POST['status']]);
    $carId = $conn->lastInsertId();
    $history = $conn->prepare("INSERT INTO car_status_history (car_id, status) VALUES (?, ?)");
    $history->execute([$carId, $_POST['status']]);
    $message = 'Car added successfully.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $conn->beginTransaction();
    $stmt = $conn->prepare("UPDATE cars SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['new_status'], $_POST['car_id']]);
    $history = $conn->prepare("INSERT INTO car_status_history (car_id, status) VALUES (?, ?)");
    $history->execute([$_POST['car_id'], $_POST['new_status']]);
    $conn->commit();
    $message = 'Car status updated.';
}
$offices = $conn->query("SELECT * FROM offices ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$cars = $conn->query("SELECT cars.*, offices.name AS office_name FROM cars JOIN offices ON cars.office_id = offices.id ORDER BY cars.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Cars</title><link rel="stylesheet" href="style.css"></head>
<body><div class="container"><a href="index.php">Home</a><h1>Cars</h1>
<?php if ($message) echo '<p class="message">'.htmlspecialchars($message).'</p>'; ?>
<h2>Add Car</h2>
<?php if (count($offices) === 0): ?><p>Add an office first.</p><?php else: ?>
<form method="post">
    <input type="hidden" name="add_car" value="1">
    <label>Office</label><select name="office_id" required><?php foreach ($offices as $office): ?><option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['name']) ?></option><?php endforeach; ?></select>
    <label>Model</label><input name="model" required>
    <label>Year</label><input type="number" name="year" min="1900" max="2100" required>
    <label>Plate number</label><input name="plate_number" required>
    <label>Status</label><select name="status"><option>Active</option><option>Rented</option><option>Out of Service</option></select>
    <button type="submit">Add Car</button>
</form><?php endif; ?>
<h2>All Cars</h2><table><tr><th>ID</th><th>Model</th><th>Year</th><th>Plate</th><th>Office</th><th>Current Status</th><th>Change Status</th></tr>
<?php foreach ($cars as $car): ?><tr>
<td><?= $car['id'] ?></td><td><?= htmlspecialchars($car['model']) ?></td><td><?= $car['year'] ?></td><td><?= htmlspecialchars($car['plate_number']) ?></td><td><?= htmlspecialchars($car['office_name']) ?></td><td><?= htmlspecialchars($car['status']) ?></td>
<td><form method="post" class="inline"><input type="hidden" name="change_status" value="1"><input type="hidden" name="car_id" value="<?= $car['id'] ?>"><select name="new_status"><option>Active</option><option>Rented</option><option>Out of Service</option></select><button type="submit">Update</button></form></td>
</tr><?php endforeach; ?></table></div></body></html>
