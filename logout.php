<?php
session_start();
session_destroy();
header('Location: /LMS_EDUCATION/login.php');
exit();
?>