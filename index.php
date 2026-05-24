<?php 

include "koneksi.php";

if (isset($_POST['submit'])) {

    $username = $_POST ['username'];
    $password = $_POST ['password'];
    $email = $_POST ['email'];

    if (!empty($username) && !empty($password) && !empty($email)) {
       $query = "INSERT INTO tb_users(username, email, password)
                VALUES ('$username', '$password', '$email')";

                $eksekusi = mysqli_query($koneksi, $query);
    }
}


?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>

    <form action="" method="POST">
        <table border="1" cellpadding="5">

            <tr>
                <td>
                    <label for="username">Username</label>
                </td>
                <td>:</td>
                <td>
                    <input type="text" name="username" id="username" required>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="password">Password</label>
                </td>
                <td>:</td>
                <td>
                    <input type="password" name="password" id="password" required>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="email">Email</label>
                </td>
                <td>:</td>
                <td>
                    <input type="email" name="email" id="email" required>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>:</td>
                <td>
                    <button type="submit" name="submit">Submit</button>
                </td>
            </tr>

        </table>
    </form>
    
</body>
</html>