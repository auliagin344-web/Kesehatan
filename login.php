<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) { 
	header("location:admin.php"); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['user'];
  
  //menggunakan fungsi enkripsi md5 supaya sama dengan password  yang tersimpan di database
  $password = md5($_POST['pass']);

	//prepared statement
  $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

	//parameter binding 
  $stmt->bind_param("ss", $username, $password);//username string dan password string
  
  //database executes the statement
  $stmt->execute();
  
  //menampung hasil eksekusi
  $hasil = $stmt->get_result();
  
  //mengambil baris dari hasil sebagai array asosiatif
  $row = $hasil->fetch_array(MYSQLI_ASSOC);

  //check apakah ada baris hasil data user yang cocok
  if (!empty($row)) {
    //jika ada, simpan variable username pada session
    $_SESSION['username'] = $row['username'];

    //mengalihkan ke halaman admin
    header("location:admin.php");
  } else {
	  //jika tidak ada (gagal), alihkan kembali ke halaman login
    header("location:login.php");
  }

	//menutup koneksi database
  $stmt->close();
  $conn->close();
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | Sehat bersama</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
</head>

<body class="bg-danger-subtle">

<div class="container mt-5 pt-5">
  <div class="row">
    <div class="col-12 col-sm-8 col-md-6 m-auto">
      <div class="card border-0 login-card p-3">
        <div class="card-body text-center">

          <div class="text-center mb-3">
            <i class="bi bi-person-circle h1 display-4"></i>
            <p>Sehat bersama</p>
            <hr />
          </div>

          <!-- FORM LOGIN -->
          <form action="" method="post" id="loginForm">
            
            <input type="text" name="user" id="user"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Username" />

            <input type="password" name="pass" id="pass"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Password" />

            <div class="text-center my-3 d-grid">
              <button class="btn btn-danger rounded-4">Login</button>
            </div>

            <p id="errorMsg" class="text-danger"></p>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===================================== -->
<!--               PHP LOGIN               -->
<!-- ===================================== -->

<?php
// data dummy
$username = "admin";
$password = "123456";

// check request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ambil nilai input
    $userInput = isset($_POST['user']) ? trim($_POST['user']) : "";
    $passInput = isset($_POST['pass']) ? trim($_POST['pass']) : "";

    // VALIDASI EMPTY FIELD
    if ($userInput === "") {
        echo "<div class='text-center text-danger mt-3'>Username tidak boleh kosong!</div>";
        exit;
    }

    if ($passInput === "") {
        echo "<div class='text-center text-danger mt-3'>Password tidak boleh kosong!</div>";
        exit;
    }

    // TAMPILKAN ISI POST
    foreach ($_POST as $key => $val) {
        echo "<div class='text-center text-primary'>$key : $val</div>";
    }

    // LOGIN CHECK
    if ($userInput == $username AND $passInput == $password) {
        echo "<div class='text-center text-success mt-2'>Username dan Password Benar</div>";
    } else {
        echo "<div class='text-center text-danger mt-2'>Username dan Password Salah</div>";
    }
}
?>

<!-- VALIDASI JS -->
<script>
document.getElementById("loginForm").addEventListener("submit", function(event) {
    const user = document.getElementById("user").value.trim();
    const pass = document.getElementById("pass").value.trim();
    const errorMsg = document.getElementById("errorMsg");

    errorMsg.textContent = "";

    if (user === "") {
        errorMsg.textContent = "Username tidak boleh kosong!";
        event.preventDefault();
        return;
    }

    if (pass === "") {
        errorMsg.textContent = "Password tidak boleh kosong!";
        event.preventDefault();
        return;
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
}
?>