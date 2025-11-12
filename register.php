<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$servername = "NULL";
$username = "NULL";
$password = "NULL";
$dbname = "NULL"; 

$response = [
    'success' => false,
    'errors' => []
];

$full_name = trim($_POST['full_name'] ?? '');
$student_group = trim($_POST['student_group'] ?? '');
$telegram_tag = trim($_POST['telegram_tag'] ?? '');
$expectations = trim($_POST['expectations'] ?? '');
$event_dates = $_POST['event_dates'] ?? []; 

if (empty($full_name) || !preg_match("/^[А-ЯІЇЄҐа-яіїєґ']+(\s[А-ЯІЇЄҐа-яіїєґ']+){1,2}$/u", $full_name)) {
    $response['errors'][] = "Некоректний формат ПІБ.";
}

if (empty($student_group) || !preg_match("/^[A-Za-zА-ЯІЇЄҐа-яіїєґ]{2}-[1-4][1-5]$/u", $student_group)) {
    $response['errors'][] = "Некоректний формат групи. Очікується 'XX-11'.";
}

if (!empty($telegram_tag) && !preg_match("/^@[A-Za-z0-9_]{5,32}$/", $telegram_tag)) {
    $response['errors'][] = "Некоректний формат тегу Telegram.";
}

if (mb_strlen($expectations, 'UTF-8') > 300) {
    $response['errors'][] = "Поле 'Очікування' не може перевищувати 300 символів.";
}

if (empty($event_dates)) {
    $response['errors'][] = "Будь ласка, обери хоча б одну дату.";
}

$date_string = implode(", ", $event_dates); 

if (!empty($response['errors'])) {
    echo json_encode($response);
    die();
}

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $response['errors'][] = "Помилка з'єднання з базою даних.";
    echo json_encode($response);
    die();
}

$conn->set_charset("utf8mb4");

$sql_check = "SELECT id FROM registrations WHERE full_name = ? OR (telegram_tag != '' AND telegram_tag = ?)";
$stmt_check = $conn->prepare($sql_check);
if ($stmt_check === false) {
    $response['errors'][] = "Помилка підготовки запиту (перевірка).";
    echo json_encode($response);
    die();
}

$stmt_check->bind_param("ss", $full_name, $telegram_tag);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    $response['errors'][] = "Користувач з таким ПІБ або Telegram-тегом вже зареєстрований.";
    $stmt_check->close();
    $conn->close();
    echo json_encode($response);
    die();
}
$stmt_check->close();

$sql_insert = "INSERT INTO registrations (full_name, student_group, telegram_tag, expectations, event_date) VALUES (?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);

if ($stmt_insert === false) {
    $response['errors'][] = "Помилка підготовки запиту (вставка).";
    echo json_encode($response);
    die();
}

$stmt_insert->bind_param("sssss", $full_name, $student_group, $telegram_tag, $expectations, $date_string);

if ($stmt_insert->execute()) {
    $response['success'] = true;
} else {
    $response['errors'][] = "Помилка при записі до бази даних: " . $stmt_insert->error;
}

$stmt_insert->close();
$conn->close();

echo json_encode($response);
?>