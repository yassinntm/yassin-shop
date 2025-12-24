<?php
// ربط قاعدة البيانات
$full_name = htmlspecialchars($_POST['full_name']);
$email = htmlspecialchars($_POST['email']);

// بيانات PayPal Sandbox
$paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr";
$business_email = "youremail@yourdomain.com"; // بدلها بإيميل PayPal Sandbox ديالك
$item_name = "Produit Bijou";
$amount = "100"; // السعر
$currency = "USD";

// التوجيه مباشرة لصفحة الدفع
header("Location: $paypal_url?cmd=_xclick&business=$business_email&item_name=$item_name&amount=$amount&currency_code=$currency&return=https://yourdomain.com/thank_you.html");
exit();
?>

