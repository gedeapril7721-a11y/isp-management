<!DOCTYPE html>
<html>
<head>

<title>ISP Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
background:#f4f6f9;
font-family:Arial;
margin:0;
}

.sidebar{
background:#212529;
color:white;
min-height:100vh;
padding-top:20px;
box-shadow:3px 0 10px rgba(0,0,0,0.1);
}

.sidebar a{
color:white;
text-decoration:none;
display:block;
padding:12px 20px;
transition:0.2s;
}

.sidebar a:hover{
background:#343a40;
padding-left:25px;
}

.sidebar h4{
font-weight:bold;
}

.main-content{
padding:30px;
}

.card{
border-radius:10px;
}

table th{
text-align:center;
}

.table td{
vertical-align:middle;
}

select.form-control{
appearance:none;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- SIDEBAR -->

<div class="col-md-2 sidebar">

<h4 class="text-center mb-4">ISP Panel</h4>

<a href="/isp-management/pelanggan/index.php">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="/isp-management/index.php">
<i class="bi bi-person-plus"></i> Tambah Pelanggan
</a>

<a href="/isp-management/pelanggan/index.php">
<i class="bi bi-people"></i> Data Pelanggan
</a>

<a href="/isp-management/pelanggan/export.php">
<i class="bi bi-file-earmark-excel"></i> Export Data
</a>

<a href="/isp-management/logout.php" class="text-danger">
<i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

<!-- MAIN CONTENT -->

<div class="col-md-10 main-content">

<h3 class="mb-4">
<i class="bi bi-wifi"></i> Sistem Manajemen Pelanggan Internet
</h3>