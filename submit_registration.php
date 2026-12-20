<?php
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fullName       = trim($_POST['full_name'] ?? '');
$email          = trim($_POST['email'] ?? '');
$phone          = trim($_POST['phone'] ?? '');
$dob            = trim($_POST['date_of_birth'] ?? '');
$gender         = trim($_POST['gender'] ?? '');
$city           = trim($_POST['city'] ?? '');
$stateRegion    = trim($_POST['state_region'] ?? '');
$country        = trim($_POST['country'] ?? 'India');
$languages      = $_POST['languages'] ?? [];
$otherLanguage  = trim($_POST['other_language'] ?? '');
$specializations = $_POST['specializations'] ?? [];
$experience     = $_POST['experience_years'] ?? '';
$dailyRate      = $_POST['daily_rate_usd'] ?? '';
$licenseNumber  = trim($_POST['license_number'] ?? '');
$availability   = trim($_POST['availability'] ?? '');
$bio            = trim($_POST['bio'] ?? '');

$errors = [];

if ($fullName === '' || strlen($fullName) < 2) {
    $errors[] = 'Full Name must be at least 2 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid Email Address.';
}
if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,25}$/', $phone)) {
    $errors[] = 'Please enter a valid Phone Number (7–25 digits/symbols).';
}
if ($dob === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
    $errors[] = 'Please enter a valid Date of Birth.';
} else {
    $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
    $minAdultDate = new DateTime('-18 years');
    if (!$dobDate || $dobDate > $minAdultDate) {
        $errors[] = 'Applicants must be at least 18 years old.';
    }
}

$allowedGenders = ['Male', 'Female', 'Other', 'Prefer not to say'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid Gender option.';
}

if ($city === '' || $stateRegion === '' || $country === '') {
    $errors[] = 'City, State/Province, and Country are required.';
}

if (!is_array($languages)) {
    $languages = [];
}
if ($otherLanguage !== '') {
    foreach (explode(',', $otherLanguage) as $extraLang) {
        $extraLang = trim($extraLang);
        if ($extraLang !== '') {
            $languages[] = $extraLang;
        }
    }
}
$languages = array_values(array_unique(array_filter(array_map('trim', $languages))));
if (empty($languages)) {
    $errors[] = 'Please select or enter at least one language.';
}

if (!is_array($specializations) || empty($specializations)) {
    $errors[] = 'Please select at least one Tour Specialization.';
} else {
    $specializations = array_values(array_unique(array_filter(array_map('trim', $specializations))));
}

if (!is_numeric($experience) || (int)$experience < 0 || (int)$experience > 60) {
    $errors[] = 'Experience years must be between 0 and 60.';
}
if (!is_numeric($dailyRate) || (float)$dailyRate < 0 || (float)$dailyRate > 5000) {
    $errors[] = 'Daily rate must be between 0 and 5000 USD.';
}

$allowedAvail = ['Full-Time', 'Part-Time', 'Weekends Only', 'Seasonal'];
if (!in_array($availability, $allowedAvail, true)) {
    $errors[] = 'Please select a valid Availability option.';
}

if ($bio === '' || strlen($bio) < 15) {
    $errors[] = 'Please provide a short bio of at least 15 characters.';
}

$conn = get_db_connection();

if (empty($errors)) {
    $checkStmt = $conn->prepare('SELECT id FROM tourist_guides WHERE email = ? LIMIT 1');
    $checkStmt->bind_param('s', $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        $errors[] = 'A tourist guide with this email address is already registered.';
    }
    $checkStmt->close();
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $_POST;
    header('Location: index.php');
    exit;
}

$registrationCode = 'TG-' . date('Y') . '-' . str_pad((string)random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
$languagesStr = implode(', ', $languages);
$specStr = implode(', ', $specializations);
$expInt = (int)$experience;
$rateFloat = round((float)$dailyRate, 2);
$licenseVal = $licenseNumber !== '' ? $licenseNumber : null;

$stmt = $conn->prepare(
    'INSERT INTO tourist_guides (
        registration_code, full_name, email, phone, date_of_birth, gender,
        city, state_region, country, languages_spoken, specialization,
        experience_years, license_number, daily_rate_usd, availability, bio, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "Pending")'
);

$stmt->bind_param(
    'sssssssssssisdss',
    $registrationCode,
    $fullName,
    $email,
    $phone,
    $dob,
    $gender,
    $city,
    $stateRegion,
    $country,
    $languagesStr,
    $specStr,
    $expInt,
    $licenseVal,
    $rateFloat,
    $availability,
    $bio
);
$stmt->execute();
$stmt->close();

$_SESSION['last_registration'] = [
    'code' => $registrationCode,
    'name' => $fullName,
    'email' => $email,
    'city' => $city,
    'country' => $country,
];

header('Location: success.php');
exit;
