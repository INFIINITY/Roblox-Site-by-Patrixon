<?php
include 'connect.php';
session_start();

if (isset($_SESSION['zarejestrowany'])) {
    header("Location: ../main.php");
    exit();
}

if (isset($_POST['dataUrodzenia']) && isset($_POST['nazwaUzytkownika']) && isset($_POST['haslo']) && isset($_POST['plec'])) {

    $dataUrodzenia = $_POST['dataUrodzenia'];
    $nazwaUzytkownika = $_POST['nazwaUzytkownika'];
    $haslo = password_hash($_POST['haslo'], PASSWORD_DEFAULT); // bcrypt with a random salt
    $plec = $_POST['plec'];

    // Prepared statements: user input is never concatenated into SQL
    $stmt = $conn->prepare("SELECT id FROM uzytkownicy WHERE nazwa_uzytkownika = ?");
    $stmt->bind_param('s', $nazwaUzytkownika);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: ../rejestracja.php?status=istnieje&nick=" . urlencode($nazwaUzytkownika));
        exit();
    } else {
        $stmt = $conn->prepare("INSERT INTO uzytkownicy (nazwa_uzytkownika, haslo, data_urodzenia, plec) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $nazwaUzytkownika, $haslo, $dataUrodzenia, $plec);

        if ($stmt->execute()) {
            $_SESSION['zarejestrowany'] = true;
            $_SESSION['uzytkownik'] = $nazwaUzytkownika; // zapisanie nazwy użytkownika do sesji
            header("Location: ../main.php");
            exit();
        } else {
            // Do not show the SQL query or database error to the user
            error_log('Rejestracja: ' . $stmt->error);
            echo "Błąd: nie udało się utworzyć konta.";
        }
    }

    $conn->close();
}
?>
