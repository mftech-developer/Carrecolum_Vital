<?php
// Database configuration for portfolio backend
// Update the credentials below to match your MySQL setup

const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'portfolio_db';
const DB_PORT = 3306;

function get_db_connection(): mysqli {
	$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
	if ($mysqli->connect_errno) {
		http_response_code(500);
		header('Content-Type: application/json');
		echo json_encode(['success' => false, 'error' => 'Database connection failed']);
		exit;
	}
	$mysqli->set_charset('utf8mb4');
	return $mysqli;
} 