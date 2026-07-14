<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$reference = $_GET['reference'] ?? '';

if (!$reference) {
    set_flash('error', 'No reference provided');
    redirect('/donate.php');
}

$donation = db_fetch("SELECT * FROM donations WHERE reference = ?", [$reference]);

if (!$donation) {
    set_flash('error', 'Donation not found');
    redirect('/donate.php');
}

$result = call_paystack("/transaction/verify/$reference");

if ($result && $result['status'] && $result['data']['status'] === 'success') {
    db_update('donations', ['status' => 'success'], 'id = :id', ['id' => $donation->id]);
    redirect('/donate-success.php?reference=' . urlencode($reference));
} else {
    db_update('donations', ['status' => 'failed'], 'id = :id', ['id' => $donation->id]);
    set_flash('error', 'Payment was not successful. Please try again.');
    redirect('/donate.php');
}
