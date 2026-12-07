<?php
include 'visitor/database/connection.php';

// Proses Tambah Data Hero
function tambah($contact)
{
    global $conn;
    // kirim data nama lengkap ke dalam kolom nama lengkap
    $nama_pengirim = htmlspecialchars($contact['nama_pengirim']);
    $email_pengirim = htmlspecialchars($contact['email_pengirim']);
    $subjek = htmlspecialchars($contact['subjek']);
    $pesan = htmlspecialchars($contact['pesan']);

    // kirim semua data ke dalam kolom
    $query = "INSERT INTO `contact_section` (nama_pengirim, email_pengirim, subjek, pesan)
    VALUES('$nama_pengirim', '$email_pengirim','$subjek','$pesan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
