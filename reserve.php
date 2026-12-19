<?php
require 'common.php';
$title = 'Reserve';
try {
    need($customer, 'Customer login required.');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkForm();
        $form = $_POST;
        need($form['start'] < $form['end'] && $form['start'] >= date('Y-m-d'), 'Invalid rental dates.');
        $db->begin_transaction();
        $sql = 'SELECT *
               FROM car
               WHERE id=? FOR UPDATE';
        $stmt = $db->prepare($sql);
        $stmt->bind_param('i', $form['car']);
        $stmt->execute();
        $result = $stmt->get_result();
        $car = $result->fetch_assoc();
        need($car && $car['status'] !== 'Out of service', 'Car unavailable.');
        $sql = "SELECT id
               FROM reservation
               WHERE car_id=?
               AND status<>'Completed'
               AND start_date<?
               AND (end_date>? OR (status='Picked up' AND end_date<=CURDATE()))";
        $stmt = $db->prepare($sql);
        $stmt->bind_param('iss', $form['car'], $form['end'], $form['start']);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        need(!$data, 'Dates overlap another reservation.');
        $sql = 'INSERT INTO reservation(customer_id,car_id,start_date,end_date,rate)
               VALUES (?,?,?,?,?)';
        $stmt = $db->prepare($sql);
        $stmt->bind_param('iissd', $customer, $form['car'], $form['start'], $form['end'], $car['price']);
        $stmt->execute();
        $db->commit();
        $message = 'Reservation created.';
    }
} catch (Throwable $e) {
    $db->rollback();
    $message = errorMessage($e);
}
require 'header.php';
if ($customer) {
    startForm();
    field('car', 'Car ID', 'number');
    field('start', 'Start date', 'date');
    field('end', 'End date', 'date');
    endForm('Reserve');
}
require 'footer.php';
