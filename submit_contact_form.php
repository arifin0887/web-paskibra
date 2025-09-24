<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari formulir
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Validasi data
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Koneksi ke database
        $servername = "localhost";
        $username = "root"; // Ganti dengan username database Anda
        $password = ""; // Ganti dengan password database Anda
        $dbname = "paskanida";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Periksa koneksi
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Siapkan dan bind
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sss", $name, $email, $message);

        // Eksekusi statement
        if ($stmt->execute()) {
            // Tutup koneksi
            $stmt->close();
            $conn->close();

            // Redirect ke halaman utama dengan pesan sukses
            error_log("Contact form submitted: " . print_r($_POST, true));

            header("Location: index.html?status=success");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        // Tutup koneksi
        $stmt->close();
        $conn->close();
    } else {
        echo "Please fill in all fields.";
    }
} else {
    // Jika formulir belum dikirim, redirect ke halaman utama
    header("Location: index.html");
    exit();
}
?>
