<?php
session_start();
session_destroy();
header('Location: авторизация.php');
exit();
?>