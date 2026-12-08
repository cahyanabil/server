<?php
session_start();
session_destroy();
header('Location: ' . appUrl('login.php'));
exit;
