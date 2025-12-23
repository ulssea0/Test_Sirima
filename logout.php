<?php
session_start();

// ทำลาย session ทั้งหมด
session_unset();
session_destroy();

// กลับไปหน้า login
header('Location: index.php');
exit();
?>