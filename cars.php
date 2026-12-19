<?php
require 'common.php';
$title = 'Cars';
try {
    need($staff, 'Staff login required.');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkForm();
        $form = $_POST;
        need($form['price'] > 0 && $form['year'] >= 1900 && $form['year'] <= date('Y') + 1, 'Invalid price or year.');
        $db->begin_transaction();
        $sql = 'INSERT INTO car(model,year,plate,office_id,price)
               VALUES (?,?,?,?,?)';
        $stmt = $db->prepare($sql);
        $stmt->bind_param('sisid', $form['model'], $form['year'], $form['plate'], $form['office'], $form['price']);
        $stmt->execute();
        statusChange($db, $db->insert_id, 'Active');
        $db->commit();
        $message = 'Car registered.';
    }
} catch (Throwable $e) {
    $db->rollback();
    $message = errorMessage($e);
}
require 'header.php';
if ($staff) {
    startForm();
    field('model', 'Model');
    field('year', 'Year', 'number');
    field('plate', 'Plate');
    offices();
    field('price', 'Daily rate (EGP)', 'number');
    endForm('Register car');
    $sql = 'SELECT * FROM car';
    $result = $db->query($sql);
    $data = $result->fetch_all(MYSQLI_ASSOC);
    table($data);
}
require 'footer.php';
