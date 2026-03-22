<?php
// พัฒนาโดย: 67704759_สาวิทย์ 
$host = 'db';
$dbname = 'helpdesk_db';
$username = 'dev_user';
$password = 'dev_password';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage();
}
?>