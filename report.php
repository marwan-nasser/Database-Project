<?php
require 'config.php';
$date = $_GET['date'] ?? date('Y-m-d');
$stmt = $conn->prepare("SELECT cars.id, cars.model, cars.year, cars.plate_number, offices.name AS office_name,
    (SELECT h.status FROM car_status_history h WHERE h.car_id = cars.id AND h.changed_at <= CONCAT(?, ' 23:59:59') ORDER BY h.changed_at DESC, h.id DESC LIMIT 1) AS day_status
    FROM cars JOIN offices ON cars.office_id = offices.id
    WHERE cars.created_at <= CONCAT(?, ' 23:59:59') ORDER BY cars.id");
$stmt->execute([$date, $date]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Cars Status Report</title><link rel="stylesheet" href="style.css"></head>
<body><div class="container"><a href="index.php">Home</a><h1>Cars Status Report</h1>
<form method="get"><label>Choose a day</label><input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required><button type="submit">Show Report</button></form>
<table><tr><th>Car ID</th><th>Model</th><th>Year</th><th>Plate</th><th>Office</th><th>Status on selected day</th></tr>
<?php foreach ($cars as $car): ?><tr><td><?= $car['id'] ?></td><td><?= htmlspecialchars($car['model']) ?></td><td><?= $car['year'] ?></td><td><?= htmlspecialchars($car['plate_number']) ?></td><td><?= htmlspecialchars($car['office_name']) ?></td><td><?= htmlspecialchars($car['day_status'] ?? 'No status recorded') ?></td></tr><?php endforeach; ?>
</table></div></body></html>
