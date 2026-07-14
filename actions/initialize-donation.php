<?php
session_start();
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/functions.php';

$amount = (float) ($_POST['amount'] ?? 0);
$institution_id = (int) ($_POST['institution_id'] ?? 0);
$donor_name = $_POST['donor_name'] ?? '';
$donor_email = $_POST['donor_email'] ?? '';
$message = $_POST['message'] ?? '';

if ($amount < 1) { set_flash('error', 'Minimum donation is GHS 1'); back(); }
if (!$institution_id || !db_fetch("SELECT id FROM institutions WHERE id = ?", [$institution_id])) {
    set_flash('error', 'Please select a valid institution'); back();
}
if (empty($donor_name) || empty($donor_email)) { set_flash('error', 'Name and email are required'); back(); }

$reference = 'DON-' . strtoupper(uniqid());
$paystack_amount = (int) ($amount * 100);

$fields = [
    'amount' => $paystack_amount,
    'email' => $donor_email,
    'reference' => $reference,
    'currency' => 'GHS',
    'metadata' => json_encode(['institution_id' => $institution_id, 'donor_name' => $donor_name]),
];

$result = call_paystack('/transaction/initialize', $fields);

$donation_data = [
    'user_id' => is_logged_in() ? current_user_id() : null,
    'institution_id' => $institution_id,
    'amount' => $amount,
    'reference' => $reference,
    'status' => 'pending',
    'donor_name' => $donor_name,
    'donor_email' => $donor_email,
    'message' => $message,
];

if ($result && $result['status']) {
    db_insert('donations', $donation_data);
    redirect($result['data']['authorization_url']);
} else {
    $donation_data['status'] = 'failed';
    db_insert('donations', $donation_data);
    $error = $result['message'] ?? 'Payment initialization failed';
    set_flash('error', $error);
    redirect('/donate.php');
}
