<?php 

require 'includes/functions.php';

session_destroy();
unset($_SESSION['PROFILE']);

redirect("login.php");