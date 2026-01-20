<?php
require 'auth/cek_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Pariwisata</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#f0f4f8,#d9e2ec);
}

.container{
    display:flex;
    min-height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    background:linear-gradient(180deg,#1c3c63,#2a4d7c);
    color:#fff;
    padding:25px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:40px;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    margin-bottom:18px;
}

.sidebar ul li a{
    color:#fff;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px;
    border-radius:10px;
    transition:.3s;
}

.sidebar ul li a.active,
.sidebar ul li a:hover{
    background:#fff;
    color:#1c3c63;
}

/* MAIN */
.main{
    flex:1;
    display:flex;
    flex-direction:column;
}

/* TOPBAR */
.topbar{
    background:#fff;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.topbar h1{
    font-size:22px;
    color:#1c3c63;
}

.topbar a{
    text-decoration:none;
    color:#e74c3c;
    font-weight:600;
}

/* CONTENT */
.content{
    padding:30px;
}

.content h2{
    color:#1c3c63;
    margin-bottom:20px;
}

/* GALLERY */
.gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}

.wisata-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.12);
    cursor:pointer;
    transition:.3s;
}

.wisata-card:hover{
    transform:translateY(-8px);
}

.wisata-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.info{
    padding:15px;
}

.info h3{
    font-size:16px;
    color:#1c3c63;
}

/* ================= MODAL ================= */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.75);
    z-index:999;
}

.modal-content{
    position:relative;
    width:90%;
    max-width:650px;
    margin:5% auto;
    border-radius:20px;
    overflow:hidden;
    animation:zoom .3s ease;
}

/* FOTO DI MODAL → TIDAK PANJANG */
.modal-content img{
    width:100%;
    height:60vh;          /* KUNCI TINGGI */
    max-height:450px;    /* AMAN DI LAPTOP */
    object-fit:cover;    /* POTONG RAPI */
    display:block;
}

/* OVERLAY DESKRIPSI */
.overlay{
    position:absolute;
    bottom:0;
    width:100%;
    padding:22px;
    background:linear-gradient(to top,rgba(0,0,0,.85),transparent);
    color:#fff;
}

.overlay h3{
    margin-bottom:8px;
    font-size:20px;
}

.overlay p{
    font-size:14px;
    line-height:1.6;
}

.close{
    position:absolute;
    top:15px;
    right:20px;
    font-size:30px;
    color:#fff;
    cursor:pointer;
}

@keyframes zoom{
    from{transform:scale(.85);opacity:0}
    to{transform:scale(1);opacity:1}
}

/* RESPONSIVE */
@media(max-width:768px){
    .container{flex-direction:column;}
    .sidebar{width:100%;}
    .modal-content img{
        height:45vh;
    }
}
</style>
</head>

<body>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>TIME TO HOLIDAY</h2>
    <ul>
        <li><a href="dashboard.php" class="active"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
        <li><a href="wisata/index.php"><i class="fa-solid fa-mountain-sun"></i> Data Wisata</a></li>
        <li><a href="pengunjung/index.php"><i class="fa-solid fa-users"></i> Pengunjung</a></li>
        <li><a href="tiket/index.php"><i class="fa-solid fa-ticket"></i> Tiket</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
    <h1>Halo, <?= $_SESSION['username']; ?> 👋</h1>
    <a href="auth/logout.php">Logout</a>
</div>

<div class="content">
<h2>Rekomendasi Tempat Wisata</h2>

<div class="gallery">
<?php
$images = [
    [
        "nama"=>"Pantai Pink",
        "src"=>"https://i.pinimg.com/736x/a2/8d/7e/a28d7ef61b969e8d63d7395955141807.jpg",
        "desc"=>"Pantai Pink Lombok memiliki pasir berwarna kemerahan yang langka dan menjadi ikon wisata dunia."
    ],
    [
        "nama"=>"Gunung Rinjani",
        "src"=>"https://i.pinimg.com/1200x/87/e7/21/87e72165d8b9d184bc9b39d88c4508f9.jpg",
        "desc"=>"Gunung tertinggi di NTB dengan panorama Danau Segara Anak dan jalur pendakian favorit."
    ],
    [
        "nama"=>"Air Terjun Jeruk Manis",
        "src"=>"https://i.pinimg.com/736x/12/91/1b/12911b288540627dcdf24bdcba54a4ce.jpg",
        "desc"=>"Air terjun alami di kawasan Rinjani dengan suasana sejuk dan asri."
    ]
];

foreach($images as $img){
    echo "
    <div class='wisata-card' onclick=\"openModal(
        '{$img['src']}',
        '{$img['nama']}',
        '{$img['desc']}'
    )\">
        <img src='{$img['src']}' alt='{$img['nama']}'>
        <div class='info'>
            <h3>{$img['nama']}</h3>
        </div>
    </div>";
}
?>
</div>
</div>

</div>
</div>

<!-- MODAL -->
<div id="wisataModal" class="modal">
<div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <img id="modalImg">
    <div class="overlay">
        <h3 id="modalTitle"></h3>
        <p id="modalDesc"></p>
    </div>
</div>
</div>

<script>
function openModal(img,title,desc){
    document.getElementById('modalImg').src = img;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDesc').innerText = desc;
    document.getElementById('wisataModal').style.display = 'block';
}

function closeModal(){
    document.getElementById('wisataModal').style.display = 'none';
}
</script>

</body>
</html>
