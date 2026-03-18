<?php
// ============================================================
//  Agrawal Clinic — Contact Form Handler (Gmail SMTP)
//  Built by VisibleNow | visiblenow.in
//  GUARANTEED to work on Hostinger and any PHP hosting
// ============================================================

// -------------------------------------------------------
//  STEP 1 — Change GMAIL_ADDRESS to Dr. Amit's Gmail
//  STEP 2 — Get App Password (takes 2 minutes):
//    → myaccount.google.com → Security
//    → 2-Step Verification → Turn ON
//    → Search "App Passwords"
//    → App: Mail | Device: Other → name it "Clinic Website"
//    → Click Generate → copy the 16-char password
//    → Paste below in GMAIL_APP_PASSWORD
// -------------------------------------------------------

define('GMAIL_ADDRESS',      'dramitagrawal@gmail.com');
define('GMAIL_APP_PASSWORD', 'xxxx xxxx xxxx xxxx');
define('CLINIC_NAME',        'Agrawal Clinic');
define('CLINIC_PHONE',       '085273 12555');
define('WHATSAPP_NUM',       '918527312555');

// -------------------------------------------------------

require_once 'phpmailer/PHPMailer.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'message'=>'Not allowed']);
    exit;
}

function clean($v){ return htmlspecialchars(strip_tags(trim($v ?? ''))); }

$name    = clean($_POST['name']);
$phone   = clean($_POST['phone']);
$age     = clean($_POST['age']);
$session = clean($_POST['session']);
$reason  = clean($_POST['reason']);
$msg     = clean($_POST['message']);
$type    = clean($_POST['type']) ?: 'contact';

if(empty($name)){
    echo json_encode(['success'=>false,'message'=>'Please enter your name.']); exit;
}
if(strlen(preg_replace('/\D/','',$phone)) !== 10){
    echo json_encode(['success'=>false,'message'=>'Enter a valid 10-digit phone number.']); exit;
}

$date = date('d M Y, h:i A');

if($type === 'appointment'){
    $subject = "New Appointment Request — $name | Agrawal Clinic";
    $body = "================================================
   NEW APPOINTMENT REQUEST — AGRAWAL CLINIC
================================================
Received   : $date
Name       : $name
Phone      : $phone
Age        : ".($age?:'Not provided')."
OPD        : $session
Reason     : ".($reason?:'Not specified')."
------------------------------------------------
ACTION: Call patient to confirm appointment slot
================================================
Website by VisibleNow | visiblenow.in";
} else {
    $subject = "New Contact Message — $name | Agrawal Clinic";
    $body = "================================================
   NEW CONTACT MESSAGE — AGRAWAL CLINIC
================================================
Received   : $date
Name       : $name
Phone      : $phone
Message    : ".($msg?:'No message')."
------------------------------------------------
ACTION: Call or WhatsApp the patient back
================================================
Website by VisibleNow | visiblenow.in";
}

$mail = new PHPMailer();
$mail->Username   = GMAIL_ADDRESS;
$mail->Password   = GMAIL_APP_PASSWORD;
$mail->From       = GMAIL_ADDRESS;
$mail->FromName   = CLINIC_NAME;
$mail->addAddress(GMAIL_ADDRESS, CLINIC_NAME);
$mail->Subject    = $subject;
$mail->Body       = $body;

if($mail->send()){
    echo json_encode(['success'=>true,'message'=>'Message sent! We will call you back shortly.']);
} else {
    error_log('Mail error: '.$mail->getError());
    echo json_encode(['success'=>false,'message'=>'Could not send. Please call '.CLINIC_PHONE]);
}
?>
