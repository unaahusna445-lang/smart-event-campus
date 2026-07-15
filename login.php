<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Smart Event Campus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       body{
    background: linear-gradient(135deg,#ffd6e8,#ff9ec7);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Poppins',sans-serif;
}

        .login-card{
            width:400px;
            border:none;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,.2);
        }

       .card-header{
    background:#ff4f9a;
    color:white;
    text-align:center;
    font-size:26px;
    font-weight:bold;
    padding:20px;
    border-radius:15px 15px 0 0;
}

      .btn-login{
    width:100%;
    background:#ff4f9a;
    border:none;
    padding:10px;
    font-weight:bold;
}

.btn-login:hover{
    background:#e63d87;
}
    </style>

</head>

<body>

<div class="card login-card">

<div class="card-header">
🌸 Smart Event Campus
</div>

<div class="card-body">

<h4 class="text-center mb-4" style="color:#ff4f9a;">
Selamat Datang Admin 💕
</h4>

<form action="proses_login.php" method="POST">

<div class="mb-3">

<label class="form-label">
Username
</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-primary btn-login">

Login

</button>

</form>

</div>

</div>

</body>
</html>