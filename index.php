<?php
$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
    default:
        $title = "Home - Lumpia Beef Panggang K'OPA";
        $content = "content/home.php";
        break;

    case 'about':
        $title = "About - Lumpia Beef Panggang K'OPA";
        $content = "content/about.php";
        break;

    case 'menu':
        $title = "Menu - Lumpia Beef Panggang K'OPA";
        $content = "content/menu.php";
        break;

    case 'contact':
        $title = "Contact - Lumpia Beef Panggang K'OPA";
        $content = "content/contact.php";
        break;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $title ?></title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICON -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Poppins',sans-serif;

    background:
    radial-gradient(circle at top,
    #3b1200 0%,
    #120804 40%,
    #050505 100%);

    overflow-x:hidden;
    color:white;
}

/* SCROLLBAR */
::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(#ffb300,#ff5e00);
    border-radius:20px;
}

::-webkit-scrollbar-track{
    background:#111;
}

/* NAVBAR */
.navbar{
    background:rgba(15,8,4,0.92);
    backdrop-filter:blur(14px);

    padding:12px 0;

    position:sticky;
    top:0;
    z-index:999;

    border-bottom:
    2px solid rgba(255,140,0,0.25);

    box-shadow:
    0 8px 30px rgba(0,0,0,0.45);
}

.navbar-brand{
    display:flex;
    align-items:center;
    gap:14px;
}

.logo-img{
    width:95px !important;
    height:95px !important;

    object-fit:contain;

    filter:
    drop-shadow(0 0 18px rgba(255,140,0,0.45));

    transition:0.4s;
}

.logo-img:hover{
    transform:scale(1.05) rotate(-3deg);
}

.brand-text{
    color:#fff4dc;

    font-size:24px;
    font-weight:800;

    line-height:1.1;
    letter-spacing:1px;
}

.brand-text span{

    background:
    linear-gradient(to right,#ffcc00,#ff7b00,#ff4800);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;

    font-size:22px;
}

/* MENU */
.navbar-nav{
    gap:12px;
}

.nav-link{
    color:#e5d6c3 !important;

    font-weight:600;
    font-size:15px;

    padding:12px 24px !important;

    border-radius:50px;

    transition:0.35s;
}

.nav-link.active{

    background:
    linear-gradient(135deg,#ffb300,#ff5e00);

    color:white !important;

    box-shadow:
    0 10px 25px rgba(255,115,0,0.35);
}

.nav-link:hover{
    background:rgba(255,120,0,0.12);

    color:#ffb300 !important;

    transform:translateY(-2px);
}

.navbar-toggler{
    border:none;
    color:white;
    font-size:24px;
}

.navbar-toggler:focus{
    box-shadow:none;
}

/* TOPBAR */
.topbar{

    background:
    linear-gradient(90deg,#ff9500,#ff5e00);

    color:white;
    font-weight:700;

    padding:13px 0;

    position:relative;
    overflow:hidden;

    box-shadow:
    0 5px 20px rgba(255,94,0,0.25);
}

.topbar::before{

    content:"";

    position:absolute;

    top:0;
    left:-120%;

    width:40%;
    height:100%;

    background:
    linear-gradient(
    120deg,
    transparent,
    rgba(255,255,255,0.4),
    transparent);

    animation:shine 5s linear infinite;
}

.topbar-content{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:18px;
    flex-wrap:wrap;
}

/* SOCIAL */
.social-link{
    width:40px;
    height:40px;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    background:rgba(255,255,255,0.18);

    color:white;
    text-decoration:none;

    transition:0.35s;
}

.social-link:hover{
    transform:translateY(-3px) scale(1.08);

    background:white;

    color:#ff5e00;
}

/* CONTENT */
.content-wrapper{
    min-height:auto;
    padding-top:20px;
    padding-bottom:20px;
}

/* FOOTER */
.footer{

    position:relative;
    overflow:hidden;

    background:
    linear-gradient(
    135deg,
    #090909,
    #1a0d04,
    #120804);

    padding:22px 0;

    text-align:center;

    border-top:
    1px solid rgba(255,180,0,0.15);

    box-shadow:
    0 -10px 30px rgba(0,0,0,0.35);

    z-index:10;
}

/* FOOTER GLOW */
.footer::before{

    content:"";

    position:absolute;

    width:220px;
    height:220px;

    background:#ff9900;

    filter:blur(120px);

    opacity:0.08;

    top:-120px;
    left:50%;

    transform:translateX(-50%);
}

/* FOOTER TEXT */
.footer span{

    position:relative;
    z-index:2;

    color:#d6c5b1;

    font-size:14px;

    letter-spacing:1px;

    font-weight:500;
}

/* BRAND */
.footer span b{

    background:
    linear-gradient(
    to right,
    #ffcc00,
    #ff7b00);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;

    font-weight:800;
}

/* FLOATING WA */
.floating-wa{
    position:fixed;

    right:25px;
    bottom:25px;

    width:70px;
    height:70px;

    border-radius:50%;

    background:
    linear-gradient(135deg,#25d366,#128c45);

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:32px;

    text-decoration:none;

    z-index:999;

    box-shadow:
    0 15px 35px rgba(37,211,102,0.35);

    transition:0.4s;
}

.floating-wa:hover{
    transform:scale(1.08);
    color:white;
}

/* ANIMATION */
@keyframes shine{
    100%{
        left:140%;
    }
}

/* RESPONSIVE */
@media(max-width:768px){

    .logo-img{
        width:72px !important;
        height:72px !important;
    }

    .brand-text{
        font-size:18px;
    }

    .brand-text span{
        font-size:16px;
    }

    .topbar-content{
        gap:12px;
        font-size:14px;
    }

    .nav-link{
        padding:10px 18px !important;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="index.php?page=home">

            <img src="assets/img/Logo 2.png" class="logo-img">

            <div class="brand-text">

                Lumpia Beef <br>

                <span>Panggang K'OPA</span>

            </div>

        </a>

        <!-- TOGGLE -->
        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

            <i class="fa-solid fa-bars"></i>

        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link <?= ($page=='home')?'active':'' ?>"
                    href="index.php?page=home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page=='about')?'active':'' ?>"
                    href="index.php?page=about">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page=='menu')?'active':'' ?>"
                    href="index.php?page=menu">
                        Menu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($page=='contact')?'active':'' ?>"
                    href="index.php?page=contact">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- TOPBAR -->
<div class="topbar">

    <div class="container">

        <div class="topbar-content">

            <!-- INSTAGRAM -->
            <a href="https://www.instagram.com/lumpia_kopa?igsh=MXF0dm9rZDhnbTBuag=="
            class="social-link"
            target="_blank">

                <i class="fa-brands fa-instagram"></i>

            </a>
            
            <!-- USERNAME -->
            <span>
                @lumpia_kopa
            </span>

        </div>

    </div>

</div>

<!-- CONTENT -->
<div class="content-wrapper">

<?php

if(file_exists($content)){

    include $content;

}else{

    echo "
    <div class='text-center text-white py-5'>
        Konten tidak ditemukan
    </div>";

}

?>

</div>

<!-- FOOTER -->
<footer class="footer">

    <span>
        <b>Lumpia Beef Panggang K'OPA</b>
    </span>

</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>