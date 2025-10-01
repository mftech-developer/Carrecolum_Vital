<?php
// Streams the CV PDF for download
// Place your PDF at cv/CV.pdf or update $cvPath accordingly

$cvPath = __DIR__ . DIRECTORY_SEPARATOR . 'cv' . DIRECTORY_SEPARATOR . 'cv/CV.pdf';

if (!is_file($cvPath)) {
	http_response_code(404);
	header('Content-Type: application/json');
	echo json_encode(['success' => false, 'error' => 'CV file not found. Place your PDF at cv/CV.pdf']);
	exit;
}

$filename = 'Mohammed_Fahd_CV.pdf';
header('Content-Description: File Transfer');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($cvPath));

readfile($cvPath);
exit; 