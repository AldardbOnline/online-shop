<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login_form.php');
    exit;
}

$pdo = new PDO('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

// Получаем текущего пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login_form.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $newPsw = $_POST['new_psw'] ?? '';
    $newPswRepeat = $_POST['new_psw-repeat'] ?? '';

    // Валидация имени
    if (strlen($name) == 0) {
        $errors['name'] = "Имя обязательно для заполнения";
    } elseif (strlen($name) < 2) {
        $errors['name'] = "Имя должно содержать не менее 2 символов";
    }

    // Валидация email
    if (strlen($email) < 3) {
        $errors['email'] = "Email слишком короткий";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = "Некорректный формат Email";
    }

    // Проверка уникальности email — только если он изменился
    if (empty($errors['email']) && $email !== $user['email']) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $check->execute(['email' => $email, 'id' => $_SESSION['user_id']]);
        if ($check->fetch()) {
            $errors['email'] = "Пользователь с таким email уже зарегистрирован";
        }
    }

    // Проверка пароля — только если он введён
    if (strlen($newPsw) > 0 || strlen($newPswRepeat) > 0) {
        if (strlen($newPsw) < 6) {
            $errors['new_psw'] = "Пароль должен содержать не менее 6 символов";
        }
        if ($newPsw !== $newPswRepeat) {
            $errors['new_psw-repeat'] = "Пароли не совпадают";
        }
    }

    if (empty($errors)) {
        if (strlen($newPsw) > 0) {
            // Меняем и пароль тоже
            $hashedPassword = password_hash($newPsw, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword,
                'id' => $_SESSION['user_id']
            ]);
        } else {
            // Пароль не меняем
            $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'id' => $_SESSION['user_id']
            ]);
        }

        header('Location: profile.php');
        exit;
    }

    // Чтобы форма показала введённые значения, а не старые
    $user['name'] = $name;
    $user['email'] = $email;
}

require_once './profile_edit_page.php';
