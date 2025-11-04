<?php
  require 'koneksi.php';
  session_start();
  
  if($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM tb_akun WHERE email = '$email'";
    $sql = mysqli_query($conn, $query);
    $result = mysqli_fetch_assoc($sql);

      if ($result){
        if (password_verify($password, $result['password'])){
          $_SESSION['email'] = $email;
          header('Location: dashboard.php');
        }else {
          echo "
          <script>
            alert('Password tidak sesuai');
            window.location.href  = 'index.php';
          </script>";
        }
      }else{
        echo "<script>
            alert('Email tidak sesuai');
            window.location.href  = 'index.php';
          </script>";
      }
    //echo $email." - ".$password;
  }
?>