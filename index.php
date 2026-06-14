<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /LMS_EDUCATION/pages/' . $_SESSION['role'] . '/dashboard.php');
} else {
    header('Location: /LMS_EDUCATION/login.php');
}
exit();
?>