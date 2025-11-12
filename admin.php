<?php
session_start();

$ADMIN_PASSWORD = "NULL"; 

$servername = "NULL";
$username = "NULL";
$password = "NULL";
$dbname = "NULL";

$is_logged_in = false;
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    $is_logged_in = true;
}

if (isset($_POST['password'])) {
    if ($_POST['password'] === $ADMIN_PASSWORD) {
        $_SESSION['is_logged_in'] = true;
        $is_logged_in = true;
    } else {
        $login_error = "Неправильний пароль!";
    }
}

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #1a1a1a;
            color: #f0f0f0;
            padding: 40px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 { color: #ffcc00; }
        h2 { color: #ff9800; border-bottom: 2px solid #555; padding-bottom: 10px; }

        .login-form {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            margin: 50px auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .login-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #555;
            border-radius: 5px;
            background-color: #3b3b3b;
            color: #f0f0f0;
            font-size: 1rem;
            margin-bottom: 15px;
        }
        .login-form button {
            width: 100%;
            padding: 15px;
            background-color: #ff9800;
            border: none;
            border-radius: 5px;
            color: #111;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
        }
        .login-form .error {
            color: #ff6b6b;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: #2c2c2c;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .stat-card h3 {
            margin: 0 0 10px;
            color: #ccc;
            font-size: 1rem;
            text-transform: uppercase;
        }
        .stat-card p {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffcc00;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #3b3b3b;
        }
        thead {
            background-color: #3b3b3b;
        }
        th {
            color: #ff9800;
        }
        tbody tr:nth-child(even) {
            background-color: #2c2c2c;
        }
        td.expectations {
            max-width: 300px;
            white-space: pre-wrap;
            word-break: break-word;
            font-size: 0.9rem;
            color: #ccc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Адмін-панель "Кіно та Музика!"</h1>

        <?php if (!$is_logged_in): ?>
            
            <form class="login-form" method="POST">
                <h2>Вхід для організаторів</h2>
                <?php if (isset($login_error)): ?>
                    <p class="error"><?php echo $login_error; ?></p>
                <?php endif; ?>
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit">Увійти</button>
            </form>

        <?php else: ?>

            <?php
            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("<p style='color: #ff6b6b;'>Помилка з'єднання: " . $conn->connect_error . "</p>");
            }
            $conn->set_charset("utf8mb4");

            $date_13 = "13.11";
            $date_17 = "17.11";
            $date_both = "13.11, 17.11";

            $total_result = $conn->query("SELECT COUNT(id) AS total FROM registrations");
            $date_13_result = $conn->query("SELECT COUNT(id) AS total FROM registrations WHERE event_date = '$date_13'");
            $date_17_result = $conn->query("SELECT COUNT(id) AS total FROM registrations WHERE event_date = '$date_17'");
            $date_both_result = $conn->query("SELECT COUNT(id) AS total FROM registrations WHERE event_date = '$date_both'");
            
            $stat_total = $total_result->fetch_assoc()['total'] ?? 0;
            $stat_13 = $date_13_result->fetch_assoc()['total'] ?? 0;
            $stat_17 = $date_17_result->fetch_assoc()['total'] ?? 0;
            $stat_both = $date_both_result->fetch_assoc()['total'] ?? 0;

            $registrations_result = $conn->query("SELECT * FROM registrations ORDER BY registration_date DESC");
            ?>
            
            <h2>Статистика</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Всього зареєстровано</h3>
                    <p><?php echo $stat_total; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Прийдуть 13.11 (Тільки)</h3>
                    <p><?php echo $stat_13; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Прийдуть 17.11 (Тільки)</h3>
                    <p><?php echo $stat_17; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Прийдуть на обидві дати</h3>
                    <p><?php echo $stat_both; ?></p>
                </div>
            </div>

            <h2>Список реєстрацій</h2>
            <table>
                <thead>
                    <tr>
                        <th>№</th>
                        <th>ПІБ</th>
                        <th>Група</th>
                        <th>Telegram</th>
                        <th>Обрані дати</th>
                        <th>Очікування</th>
                        <th>Час реєстрації</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($registrations_result->num_rows > 0): ?>
                        <?php while($row = $registrations_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_group']); ?></td>
                                <td><?php echo htmlspecialchars($row['telegram_tag']); ?></td>
                                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                                <td class="expectations"><?php echo htmlspecialchars($row['expectations']); ?></td>
                                <td><?php echo $row['registration_date']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Поки що ніхто не зареєструвався.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php $conn->close(); ?>
        <?php endif; ?>
    </div>
</body>
</html>