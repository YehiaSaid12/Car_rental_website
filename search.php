<?php
require 'common.php';
$title = 'Search';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkForm();
        $form = $_POST;
        if ($form['price'] === '') {
            $maximumPrice = 99999999;
        } else {
            $maximumPrice = $form['price'];
        }
        need($form['start'] < $form['end'] && $form['start'] >= date('Y-m-d'), 'Choose valid future rental dates.');
        $sql = "SELECT c.id,c.model,c.year,c.plate,c.price,o.name AS office
               FROM car c
               JOIN office o ON c.office_id=o.id
               WHERE c.status <> 'Out of service'
               AND c.model LIKE ?
               AND (?='' OR c.year=?)
               AND (?='' OR c.plate=?)
               AND (?=0 OR c.office_id=?)
               AND c.price<=?
               AND NOT EXISTS (SELECT 1
               FROM reservation r
               WHERE r.car_id=c.id
               AND r.status<>'Completed'
               AND r.start_date<?
               AND (r.end_date>? OR (r.status='Picked up' AND r.end_date<=CURDATE())))";
        $stmt = $db->prepare($sql);
        $modelPattern = '%' . $form['model'] . '%';
        $priceLimit = $maximumPrice;
        $stmt->bind_param('sssssiidss', $modelPattern, $form['year'], $form['year'], $form['plate'], $form['plate'], $form['office'], $form['office'], $priceLimit, $form['end'], $form['start']);
        $stmt->execute();
        $result = $stmt->get_result();
        $results = $result->fetch_all(MYSQLI_ASSOC);
    }
} catch (Throwable $e) {
    $message = errorMessage($e);
}
require 'header.php';
startForm();
field('model', 'Model contains', 'text', false);
field('year', 'Year', 'number', false);
field('plate', 'Plate', 'text', false);
echo '<label>Office<select name="office"><option value="0">All offices</option>';
$sql = 'SELECT * FROM office';
$result = $db->query($sql);
$data = $result->fetch_all(MYSQLI_ASSOC);
foreach ($data as $o) echo '<option value="' . h($o['id']) . '">' . h($o['name']) . '</option>';
echo '</select></label>';
field('price', 'Maximum daily price', 'number', false);
field('start', 'Start date', 'date');
field('end', 'End date', 'date');
endForm('Search');
if ($customer) echo '<a href="reserve.php">Reserve a car by ID</a>';
if ($results !== null) {
    table($results);
}
require 'footer.php';
