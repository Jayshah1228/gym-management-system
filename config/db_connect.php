<?php 

$conn = new mysqli('localhost', 'macbookair', '', 'gym_db');
if ($conn->connect_error) {
	die('Could not connect to mysql: ' . $conn->connect_error);
}
