<?php

session_start();
include 'config/app.php';

// check apakah tombol login ditekan
if (isset($_POST['login'])) {
  // ambil input username dan password
  $username = mysqli_real_escape_string($db, $_POST['username']);
  $password = mysqli_real_escape_string($db, $_POST['password']);

  // check username
  $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

  // jika ada usernya 
  if (mysqli_num_rows($result) == 1) {

    // check passwordnya
    $hasil = mysqli_fetch_assoc($result);

    if (password_verify($password, $hasil['password'])) {
       // set session
      $_SESSION['login']        = true;
      $_SESSION['id_akun']      = $hasil['id_akun'];
      $_SESSION['nama']         = $hasil['nama'];
      $_SESSION['username']     = $hasil['username'];
      $_SESSION['email']        = $hasil['email'];
      $_SESSION['level']        = $hasil['level'];

      // jika login benar arahkan ke file index.php
      header("Location: index.php");
      exit;
    }
  }
  // jika tidak ada usernya/login salah
  $error = true;
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · Bootstrap v5.0</title>

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">

    <style>
      html,
      body {
        height: 100%;
      }

      body {
        display: flex;
        align-items: center;
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: #f5f5f5;
      }

      .form-signin {
        width: 100%;
        max-width: 330px;
        padding: 15px;
        margin: auto;
      }

      .form-signin input[type="text"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
      }

      .form-signin input[type="password"] {
        margin-bottom: 10px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
      }
    </style>
  </head>
  <body class="text-center">
    
<main class="form-signin">
  <form action="" method="POST">
    <img class="mb-4" src="assets/img/bootstrap-logo.svg" alt="" width="72" height="57">
    
    <h1 class="h3 mb-3 fw-normal">Admin Login</h1>

    <!-- Peringatan muncul hanya jika variabel $error bernilai true -->
    <?php if (isset($error)) : ?>
      <div class="alert alert-danger text-center">
        <b>Username/Password SALAH</b>
      </div>
    <?php endif; ?>

    <div class="form-floating">
      <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username" required autocomplete="off">
      <label for="floatingInput">Username</label>
    </div>
    <div class="form-floating">
      <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
      <label for="floatingPassword">Password</label>
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">login</button>
    <p class="mt-5 mb-3 text-muted">&copy; 2017–2021</p>
  </form>
</main>
  </body>
</html>