<?php
session_start();
session_destroy();
header("Location: ../index.php"); // Mengarahkan ke login di folder yang sama
exit;
