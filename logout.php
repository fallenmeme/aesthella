<?php require 'includes/config.php';$_SESSION=[];session_destroy();session_start();flash('You have been logged out.');go(BASE.'/login.php');
