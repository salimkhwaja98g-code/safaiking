<?php
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'message'=>'Method not allowed']); exit; }
function clean_line($v){ return trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string)$v))); }
function clean_message($v){ return trim(strip_tags((string)$v)); }
$name=clean_line($_POST['name']??''); $phone=clean_line($_POST['phone']??''); $email=filter_var($_POST['email']??'',FILTER_SANITIZE_EMAIL); $type=clean_line($_POST['enquiry_type']??'Website Enquiry'); $city=clean_line($_POST['city']??''); $business=clean_line($_POST['business_type']??''); $message=clean_message($_POST['message']??'');
if($name==='' || $phone===''){ http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Name and mobile number are required.']); exit; }
if(strlen($name)>120 || strlen($phone)>30 || strlen($message)>2000){ http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Please shorten the submitted information.']); exit; }
$to='safaiking07@gmail.com'; $subject='Safai King Website Enquiry - '.$type;
$body="New Safai King website enquiry\n\nName: $name\nPhone: $phone\nEmail: $email\nEnquiry: $type\nCity: $city\nBusiness Type: $business\n\nMessage:\n$message\n";
$host=$_SERVER['HTTP_HOST']??'website'; $host=preg_replace('/[^a-zA-Z0-9.-]/','',$host); $headers="From: Safai King Website <no-reply@$host>\r\nReply-To: ".($email?:'safaiking07@gmail.com')."\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok=@mail($to,$subject,$body,$headers);
if(!$ok){ http_response_code(500); echo json_encode(['ok'=>false,'message'=>'Mail service is not configured on this server.']); exit; }
echo json_encode(['ok'=>true,'message'=>'Enquiry sent successfully.']);
?>