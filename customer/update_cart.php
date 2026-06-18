<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Location: cart.php");
exit;