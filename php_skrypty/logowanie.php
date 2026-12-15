<?php
include 'connect.php';
session_start();

if (isset($_SESSION['zalogowany'])) {
    header("Location: ../main.php");
    exit();
}

if (isset($_POST['daneKontaktowe']) && isset($_POST['haslo'])) {
    $daneKontaktowe = $_POST['daneKontaktowe'];
    $haslo = hash('sha256', $_POST['haslo']);

    // Prepared statement: user input is never concatenated into the SQL query
    $stmt = $conn->prepare("SELECT * FROM uzytkownicy WHERE (nazwa_uzytkownika = ? OR email = ? OR numer_telefonu = ?) AND haslo = ?");
    $stmt->bind_param('ssss', $daneKontaktowe, $daneKontaktowe, $daneKontaktowe, $haslo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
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
