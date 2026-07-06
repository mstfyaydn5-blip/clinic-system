<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>نظام إدارة العيادات</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Cairo',sans-serif;
}

:root{

--primary:#2563eb;
--primary-dark:#1d4ed8;
--success:#16a34a;
--danger:#dc2626;
--warning:#f59e0b;

--bg:#f4f7fb;
--card:#ffffff;
--text:#1e293b;
--text2:#64748b;
--border:#e2e8f0;
--hover:#eef4ff;

}

body{

background:var(--bg);
color:var(--text);
overflow-x:hidden;
transition:.3s;

}

a{

text-decoration:none;

}

::-webkit-scrollbar{

width:8px;

}

::-webkit-scrollbar-thumb{

background:var(--primary);
border-radius:50px;

}

.sidebar{

position:fixed;

right:0;

top:0;

width:290px;

height:100vh;

background:var(--card);

border-left:1px solid var(--border);

display:flex;

flex-direction:column;

transition:.35s;

z-index:1000;

box-shadow:0 20px 45px rgba(0,0,0,.06);

}

.sidebar.hide{

width:90px;

}

.logo{

height:80px;

display:flex;

align-items:center;

justify-content:center;

gap:12px;

font-size:24px;

font-weight:800;

border-bottom:1px solid var(--border);

color:var(--primary);

}

.logo i{

font-size:28px;

}

.menu{

flex:1;

overflow:auto;

padding:18px;

}

.menu-title{

font-size:13px;

font-weight:800;

color:#94a3b8;

margin-bottom:18px;

padding-right:6px;

}

.menu-link,
.menu-collapse,
.logout-btn{

width:100%;

display:flex;

align-items:center;

justify-content:space-between;

padding:15px;

border:none;

background:none;

border-radius:14px;

cursor:pointer;

margin-bottom:8px;

color:#334155;

font-weight:700;

transition:.25s;

}

.menu-link:hover,
.menu-collapse:hover,
.logout-btn:hover{

background:var(--hover);

color:var(--primary);

transform:translateX(-4px);

}

.menu-link.active{

background:linear-gradient(135deg,#2563eb,#3b82f6);

color:white;

box-shadow:0 12px 25px rgba(37,99,235,.25);

}

.menu-collapse div,
.menu-link{

display:flex;

align-items:center;

gap:14px;

}

.menu-link i,
.menu-collapse i{

font-size:20px;

min-width:24px;

text-align:center;

}

.arrow{

transition:.35s;

font-size:14px !important;

}

.menu-group.active .arrow{

transform:rotate(180deg);

}

.submenu{

display:none;

padding-right:22px;

margin-top:4px;

margin-bottom:10px;

border-right:2px solid var(--border);

}

.menu-group.active .submenu{

display:block;

animation:fadeDown .25s ease;

}

.submenu a{

display:flex;

align-items:center;

gap:10px;

padding:11px;

border-radius:10px;

margin:5px 0;

color:#64748b;

font-size:14px;

transition:.25s;

}

.submenu a:hover{

background:var(--hover);

color:var(--primary);

padding-right:18px;

}

.logout-btn{

color:#dc2626;

justify-content:flex-start;

gap:14px;

}

.sidebar.hide .logo b,
.sidebar.hide .menu-title,
.sidebar.hide .menu-link span,
.sidebar.hide .menu-collapse span,
.sidebar.hide .logout-btn span,
.sidebar.hide .arrow{

display:none;

}

.main{

margin-right:290px;

transition:.35s;

min-height:100vh;

}

.main.full{

margin-right:90px;

}

.topbar{

height:80px;

background:var(--card);

display:flex;

justify-content:space-between;

align-items:center;

padding:0 30px;

border-bottom:1px solid var(--border);

position:sticky;

top:0;

z-index:999;

}

.left-tools,
.right-tools{

display:flex;

align-items:center;

gap:15px;

}

.toggle,
.icon-btn{

width:46px;

height:46px;

border:none;

border-radius:12px;

background:#eef4ff;

cursor:pointer;

transition:.25s;

font-size:19px;

color:var(--primary);

}

.toggle:hover,
.icon-btn:hover{

background:var(--primary);

color:white;

}

.search{

position:relative;

width:340px;

}

.search input{

width:100%;

height:46px;

border:none;

outline:none;

background:#f8fafc;

border-radius:50px;

padding-right:45px;

}

.search i{

position:absolute;

right:16px;

top:14px;

color:#64748b;

}

.avatar{

width:48px;

height:48px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

background:linear-gradient(135deg,#2563eb,#60a5fa);

color:white;

font-weight:800;

font-size:18px;

}

.page{

padding:30px;
min-height:calc(100vh - 150px);

}

.card-box{

background:var(--card);

border-radius:18px;

padding:22px;

box-shadow:0 10px 30px rgba(0,0,0,.05);

position:relative;

overflow:hidden;

transition:.3s;

margin-bottom:20px;

}

.card-box:hover{

transform:translateY(-6px);

}

.card-box::before{

content:"";

position:absolute;

right:0;

top:0;

width:5px;

height:100%;

background:var(--primary);

}

.card-icon{

width:60px;

height:60px;

display:flex;

align-items:center;

justify-content:center;

border-radius:16px;

background:#eef4ff;

color:var(--primary);

font-size:25px;

margin-bottom:15px;

}

.card-number{

font-size:30px;

font-weight:800;

}

.card-text{

color:var(--text2);

margin-top:6px;

}

.box{

background:var(--card);

border-radius:18px;

padding:25px;

box-shadow:0 10px 30px rgba(0,0,0,.05);

margin-bottom:25px;

}

.table{

vertical-align:middle;

}

.table thead{

background:#f8fafc;

}

.table th{

border:none;

font-weight:700;

color:#475569;

}

.table td{

border-color:#eef2f7;

}

.btn-icon{

width:38px;

height:38px;

border:none;

border-radius:10px;

display:flex;

align-items:center;

justify-content:center;

cursor:pointer;

transition:.25s;

}

.btn-icon:hover{

transform:scale(1.08);

}

.btn-view{

background:#dbeafe;

color:#2563eb;

}

.btn-edit{

background:#fef3c7;

color:#ca8a04;

}

.btn-delete{

background:#fee2e2;

color:#dc2626;

}

.badge-success{

background:#dcfce7;

color:#15803d;

padding:7px 12px;

border-radius:50px;

}

.badge-warning{

background:#fef3c7;

color:#b45309;

padding:7px 12px;

border-radius:50px;

}

.badge-danger{

background:#fee2e2;

color:#b91c1c;

padding:7px 12px;

border-radius:50px;

}

.footer{

height:70px;

display:flex;

align-items:center;

justify-content:center;

color:#64748b;

font-size:14px;

}

/* ================= DARK MODE ================= */

body.dark{

--bg:#0f172a;

--card:#1e293b;

--text:#f8fafc;

--text2:#cbd5e1;

--border:#334155;

--hover:#334155;

}

body.dark .table{

color:white;

}

body.dark .table thead{

background:#334155;

}

body.dark .table td{

border-color:#334155;

}

body.dark input,

body.dark textarea,

body.dark select{

background:#334155 !important;

color:white !important;

border-color:#475569 !important;

}

body.dark .form-control::placeholder{

color:#cbd5e1;

}

body.dark .search input{

background:#334155;

}

body.dark .dropdown-menu{

background:#1e293b;

color:white;

}

@keyframes fadeDown{

from{

opacity:0;

transform:translateY(-10px);

}

to{

opacity:1;

transform:translateY(0);

}

}

/* ================= Responsive ================= */

@media(max-width:992px){

.sidebar{

right:-290px;

}

.sidebar.show{

right:0;

}

.main{

margin-right:0;

}

.search{

display:none;

}

}

@media(max-width:768px){

.page{

padding:18px;

}

.topbar{

padding:0 15px;

}

.logo{

font-size:20px;

}

}

</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

</head>

<body>

<div class="sidebar" id="sidebar">

    <div class="logo">
        <i class="bi bi-hospital-fill"></i>
        <b>نظام العيادات</b>
    </div>

    <div class="menu">

        <div class="menu-title">
            القائمة الرئيسية
        </div>

        <a href="{{ route('dashboard') }}" class="menu-link">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>لوحة التحكم</span>
        </a>

        <!-- المرضى -->

        <div class="menu-group">

            <button class="menu-collapse">

                <div>

                    <i class="bi bi-people-fill"></i>

                    <span>المرضى</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </button>

            <div class="submenu">

                <a href="{{ route('patients.index') }}">

                    <i class="bi bi-list-ul"></i>

                    عرض المرضى

                </a>

                <a href="{{ route('patients.create') }}">

                    <i class="bi bi-person-plus-fill"></i>

                    إضافة مريض

                </a>

            </div>

        </div>

        <!-- المواعيد -->

        <div class="menu-group">

            <button class="menu-collapse">

                <div>

                    <i class="bi bi-calendar2-check-fill"></i>

                    <span>المواعيد</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </button>

            <div class="submenu">

                <a href="{{ route('appointments.index') }}">

                    <i class="bi bi-list-ul"></i>

                    عرض المواعيد

                </a>

                <a href="{{ route('appointments.create') }}">

                    <i class="bi bi-calendar-plus-fill"></i>

                    إضافة موعد

                </a>

            </div>

        </div>

        <!-- السجلات الطبية -->

        <div class="menu-group">

            <button class="menu-collapse">

                <div>

                    <i class="bi bi-file-medical-fill"></i>

                    <span>السجلات الطبية</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </button>

            <div class="submenu">

                <a href="{{ route('medical-records.index') }}">

                    <i class="bi bi-list-ul"></i>

                    عرض السجلات

                </a>

                <a href="{{ route('medical-records.create') }}">

                    <i class="bi bi-file-earmark-plus-fill"></i>

                    إضافة سجل

                </a>

            </div>

        </div>

        <!-- المدفوعات -->

        <div class="menu-group">

            <button class="menu-collapse">

                <div>

                    <i class="bi bi-cash-stack"></i>

                    <span>المدفوعات</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </button>

            <div class="submenu">

                <a href="{{ route('payments.index') }}">

                    <i class="bi bi-list-ul"></i>

                    عرض المدفوعات

                </a>

                <a href="{{ route('payments.create') }}">

                    <i class="bi bi-cash-coin"></i>

                    إضافة دفعة

                </a>

            </div>

        </div>

        <!-- الإعدادات -->

        <a href="{{ route('settings.index') }}" class="menu-link">

            <i class="bi bi-gear-fill"></i>

            <span>الإعدادات</span>

        </a>

        <!-- تسجيل الخروج -->

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="logout-btn">

                <i class="bi bi-box-arrow-right"></i>

                <span>تسجيل الخروج</span>

            </button>

        </form>

    </div>

</div>

<div class="main" id="main">

<div class="topbar">

<div class="left-tools">

<button class="toggle" id="toggle">

<i class="bi bi-list"></i>

</button>

<div class="search">

<input type="text" placeholder="ابحث داخل النظام...">

<i class="bi bi-search"></i>

</div>

</div>

<div class="right-tools">

<button class="icon-btn" id="notificationBtn">

<i class="bi bi-bell-fill"></i>

</button>

<button class="icon-btn" id="darkModeBtn">

<i class="bi bi-moon-stars-fill"></i>

</button>

<div class="avatar">

{{ strtoupper(substr(auth()->user()->name,0,1)) }}

</div>

</div>

</div>

<div class="page">

@yield('content')

</div>

<div class="footer">

جميع الحقوق محفوظة © {{ date('Y') }} | نظام إدارة العيادات

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// =========================
// Sidebar Toggle
// =========================

const sidebar = document.getElementById("sidebar");
const main = document.getElementById("main");
const toggle = document.getElementById("toggle");

toggle.onclick = () => {

    if(window.innerWidth <= 992){

        sidebar.classList.toggle("show");

    }else{

        sidebar.classList.toggle("hide");
        main.classList.toggle("full");

        localStorage.setItem(
            "sidebar",
            sidebar.classList.contains("hide")
        );

    }

};

if(localStorage.getItem("sidebar") === "true"){

    sidebar.classList.add("hide");
    main.classList.add("full");

}

// =========================
// Active Menu
// =========================

const current = window.location.pathname;

document.querySelectorAll(".menu a").forEach(link=>{

    if(link.getAttribute("href")==current){

        link.classList.add("active");

    }

});

// =========================
// Collapse Menu
// =========================

document.querySelectorAll(".menu-collapse").forEach((btn,index)=>{

    const parent = btn.parentElement;

    if(localStorage.getItem("menu"+index)=="open"){

        parent.classList.add("active");

    }

    btn.onclick=()=>{

        parent.classList.toggle("active");

        if(parent.classList.contains("active")){

            localStorage.setItem("menu"+index,"open");

        }else{

            localStorage.removeItem("menu"+index);

        }

    }

});

// =========================
// Auto Open Current Section
// =========================

document.querySelectorAll(".submenu a").forEach(link=>{

    if(link.getAttribute("href")==current){

        link.classList.add("active");

        link.closest(".menu-group").classList.add("active");

    }

});

// =========================
// Dark Mode
// =========================

const darkBtn=document.getElementById("darkModeBtn");

if(localStorage.getItem("theme")=="dark"){

    document.body.classList.add("dark");

    darkBtn.innerHTML='<i class="bi bi-sun-fill"></i>';

}

darkBtn.onclick=()=>{

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark")){

        localStorage.setItem("theme","dark");

        darkBtn.innerHTML='<i class="bi bi-sun-fill"></i>';

    }else{

        localStorage.setItem("theme","light");

        darkBtn.innerHTML='<i class="bi bi-moon-stars-fill"></i>';

    }

};

// =========================
// Page Animation
// =========================

const page=document.querySelector(".page");

page.style.opacity="0";
page.style.transform="translateY(15px)";

window.onload=()=>{

    page.style.transition=".35s";

    page.style.opacity="1";

    page.style.transform="translateY(0)";

};

// =========================
// Smooth Navigation
// =========================

document.querySelectorAll(".menu a").forEach(link=>{

    link.addEventListener("click",function(e){

        if(this.target=="_blank") return;

        e.preventDefault();

        page.style.opacity="0";
        page.style.transform="translateY(15px)";

        setTimeout(()=>{

            window.location=this.href;

        },250);

    });

});

</script>

<style>

/* ===========================
   تحسينات الوضع الليلي
=========================== */

body.dark .card-box,
body.dark .box,
body.dark .topbar,
body.dark .sidebar{

background:#1e293b;

}

body.dark .table{

color:#fff;

}

body.dark .table thead{

background:#334155;

}

body.dark .table td{

border-color:#334155;

}

body.dark .table th{

color:#fff;

}

body.dark .form-control,
body.dark .form-select{

background:#334155;

border-color:#475569;

color:#fff;

}

body.dark .form-control::placeholder{

color:#cbd5e1;

}

body.dark .search input{

background:#334155;

color:#fff;

}

body.dark .menu-link,
body.dark .menu-collapse,
body.dark .submenu a{

color:#e2e8f0;

}

body.dark .menu-link:hover,
body.dark .menu-collapse:hover,
body.dark .submenu a:hover{

background:#334155;

}

body.dark .menu-link.active{

background:linear-gradient(135deg,#2563eb,#1d4ed8);

}

body.dark .footer{

color:#cbd5e1;

}

body.dark .badge-success{

background:#14532d;

color:#bbf7d0;

}

body.dark .badge-warning{

background:#78350f;

color:#fde68a;

}

body.dark .badge-danger{

background:#7f1d1d;

color:#fecaca;

}

body.dark canvas{

filter:brightness(.95);

}

/* ===========================
   تحسينات Responsive
=========================== */

@media(max-width:992px){

.sidebar{

right:-290px;

}

.sidebar.show{

right:0;

}

.main{

margin-right:0 !important;

}

.search{

display:none;

}

}

@media(max-width:768px){

.page{

padding:18px;

}

.logo{

font-size:20px;

}

.topbar{

padding:15px;

}

.card-box{

margin-bottom:18px;

}

.box{

padding:18px;

}

}

/* ===========================
   Animation
=========================== */

.card-box,
.box{

animation:fadeUp .45s ease;

}

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(18px);

}

to{

opacity:1;

transform:translateY(0);

}

}

</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

</body>

</html>