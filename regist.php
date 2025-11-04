<?php
  require("koneksi.php");
  if($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm_password'];

    //echo $email. " - ".$password. " - ".$confirm_password;
    $query = "INSERT INTO tb_akun(email, password) VALUES ('$email', '$password')";

    if($conn->query($query) === TRUE){
      //echo "akun berhasil di daftarkan";
      echo "
          <script>
            alert('Akun berhasil didaftarkan, silahkan login !');
            window.location.href  = 'index.php';
          </script>";
    }
    $conn->close();

  }
?>