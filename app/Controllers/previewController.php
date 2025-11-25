<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Store all resume data into session
$_SESSION['resume_data'] = $_POST;

// Load preview page
$data = $_POST;

include '../Views/preview.php';
