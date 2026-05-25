<?php 

include "koneksi.php";

if (isset($_POST['submit'])) {

   $username = $_POST ['username'];
   $password = $_POST ['password'];
   $email = $_POST ['email'];

   if (!empty($username) && !empty($password) && !empty($email)) {

     $query = "INSERT INTO tb_users(username, email, password)
                  VALUES ('$username', '$email', '$password')";

                  $eksekusi = mysqli_query ($username, $query);
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
     <form action="" method="POST">
        <table border="1">
        <tr>
            <td>
                <label for="username">username</label>
            </td>
            <td>:</td>
            <td>
                <input type="text" name="username" id="username" required></input>
            </td>
            </tr>

            <tr>
            <td>
                <label for="password">password</label>
            </td>
            <td>:</td>
            <td>
                <input type="password" name="password" id="password" required></input>
            </td>
            </tr>

            <tr>
            <td>
                <label for="email">email</label>
            </td>
            <td>:</td>
            <td>
                <input type="email" name="email" id="email" required></input>
            </td>
            </tr>

            <tr>
            <td> </td>
            <td>:</td>
            <td>
                <input type="submit" name="submit" id="submit" required></input>
            </td>
            </tr>
</table>
      </form>
</body> 
</html>