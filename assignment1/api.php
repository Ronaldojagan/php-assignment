<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

function sendJson($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function getAgeFromDob($dob)
{
    $birthDate = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$birthDate || $birthDate->format('Y-m-d') !== $dob) {
        return null;
    }

    $today = new DateTime('today');
    if ($birthDate > $today) {
        return null;
    }

    return $birthDate->diff($today)->y;
}

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    sendJson([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage(),
    ], 500);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $result = $conn->query('SELECT id, name, gender, standard, dob, age, email, father_name, father_mobile FROM students ORDER BY id DESC');
    $students = $result->fetch_all(MYSQLI_ASSOC);
    sendJson(['success' => true, 'students' => $students]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    if ($action === 'delete') {
        $id = (int) ($input['id'] ?? 0);
        if ($id <= 0) {
            sendJson(['success' => false, 'message' => 'Invalid student ID.'], 422);
        }
        $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        sendJson(['success' => true, 'message' => 'Student deleted.']);
    }

    $name = trim($input['name'] ?? '');
    $gender = trim($input['gender'] ?? '');
    $standard = trim($input['standard'] ?? '');
    $dob = trim($input['dob'] ?? '');
    $email = trim($input['email'] ?? '');
    $fatherName = trim($input['father_name'] ?? '');
    $fatherMobile = trim($input['father_mobile'] ?? '');

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Please enter student name.';
    }
    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Please select gender.';
    }
    if ($standard === '') {
        $errors['standard'] = 'Please enter standard.';
    }

    $age = null;
    if ($dob === '') {
        $errors['dob'] = 'Please select date of birth.';
        $errors['age'] = 'Age is required.';
    } else {
        $age = getAgeFromDob($dob);
        if ($age === null) {
            $errors['dob'] = 'Enter a valid past date of birth.';
            $errors['age'] = 'Valid DOB is required.';
        }
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email.';
    }
    if ($fatherName === '') {
        $errors['father_name'] = 'Please enter father name.';
    }
    if (!preg_match('/^\d{10}$/', $fatherMobile)) {
        $errors['father_mobile'] = 'Enter a 10-digit mobile number.';
    }

    if (!empty($errors)) {
        sendJson([
            'success' => false,
            'message' => 'Please check the form errors.',
            'errors' => $errors,
        ], 422);
    }

    $stmt = $conn->prepare(
        'INSERT INTO students (name, gender, standard, dob, age, email, father_name, father_mobile) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssisss', $name, $gender, $standard, $dob, $age, $email, $fatherName, $fatherMobile);
    $stmt->execute();

    sendJson([
        'success' => true,
        'message' => 'Student saved successfully.',
        'id' => $conn->insert_id,
    ], 201);
}

sendJson(['success' => false, 'message' => 'Method not allowed.'], 405);
