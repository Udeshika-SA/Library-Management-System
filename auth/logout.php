<?php
session_start();
session_destroy();
header("Location: /library_management_system/auth/login.php");
exit();
?>