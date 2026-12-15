<?php
include 'connect.php';
session_start();

if (isset($_SESSION['zalogowany'])) {
    header("Location: ../main.php");
    exit();
}

if (isset($_POST['daneKontaktowe']) && isset($_POST['haslo'])) {
    $daneKontaktowe = $_POST['daneKontaktowe'];
    $haslo = $_POST['haslo'];

    // Prepared statement: user input is never concatenated into the SQL query
    $stmt = $conn->prepare("SELECT * FROM uzytkownicy WHERE nazwa_uzytkownika = ? OR email = ? OR numer_telefonu = ?");
    $stmt->bind_param('sss', $daneKontaktowe, $daneKontaktowe, $daneKontaktowe);
    $stmt->execute();
    $result = $stmt->get_result();

    $row = null;
    while ($kandydat = $result->fetch_assoc()) {
        $staryHash = hash_equals($kandydat['haslo'], hash('sha256', $haslo)); // accounts created before bcrypt
        if (password_verify($haslo, $kandydat['haslo']) || $staryHash) {
            $row = $kandydat;
            // Upgrade old SHA-256 hashes to bcrypt on successful login
            if ($staryHash || password_needs_rehash($row['haslo'], PASSWORD_DEFAULT)) {
                $nowyHash = password_hash($haslo, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE uzytkownicy SET haslo = ? WHERE id = ?");
                $update->bind_param('si', $nowyHash, $row['id']);
                $update->execute();
            }
            break;
        }
    }

    if ($row !== null) {
        $_SESSION['zalogowany'] = true;
        $_SESSION['uzytkownik'] = $row['nazwa_uzytkownika'];
        header("Location: ../main.php");
        exit();
    } else {
        header("Location: ../logowanie.php?status=nieistnieje");
        exit();
    }
}

$conn->close();
?>
