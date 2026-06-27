<?php
/**
 * Reusable Sidebar Header — ResQNet Disaster Relief Platform
 */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_name  = $_SESSION['user_name']  ?? 'User';
$user_role  = $_SESSION['user_role']  ?? 'victim';
$user_email = $_SESSION['user_email'] ?? '';
$current    = basename($_SERVER['PHP_SELF']);
$initials   = strtoupper(substr($user_name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResQNet – Disaster Relief Platform</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* ─── DESIGN TOKENS ─────────────────────────────────── */
:root {
  --bg0:      #06090f;
  --bg1:      #0b1018;
  --bg2:      #101622;
  --bg3:      #161e2e;
  --border:   #1d2b42;
  --borderL:  #263348;
  --red:      #e53e3e;
  --redD:     #c53030;
  --redG:     rgba(229,62,62,0.12);
  --blue:     #3b82f6;
  --blueG:    rgba(59,130,246,0.12);
  --cyan:     #06b6d4;
  --cyanG:    rgba(6,182,212,0.12);
  --green:    #10b981;
  --greenG:   rgba(16,185,129,0.12);
  --yellow:   #f59e0b;
  --yellowG:  rgba(245,158,11,0.12);
  --orange:   #f97316;
  --txt1:     #f0f4f8;
  --txt2:     #8496b0;
  --txt3:     #3f5370;
  --sw:       260px;
  --th:       58px;
  --radius:   12px;
  --shadow:   0 8px 32px rgba(0,0,0,0.4);
}

/* ─── RESET ─────────────────────────────────────────── */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
a{text-decoration:none;color:inherit}
button{cursor:pointer;font-family:inherit}
input,select,textarea{font-family:inherit}

body{
  font-family:'Outfit',sans-serif;
  background:var(--bg0);
  color:var(--txt1);
  min-height:100vh;
  overflow-x:hidden;
}

/* ─── SIDEBAR ────────────────────────────────────────── */
.sidebar{
  position:fixed;left:0;top:0;bottom:0;
  width:var(--sw);
  background:var(--bg1);
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  z-index:200;
  transition:transform .3s cubic-bezier(.4,0,.2,1);
}

.sidebar-brand{
  padding:1.4rem 1.5rem;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:.75rem;
}
.brand-icon{
  width:40px;height:40px;border-radius:10px;
  background:linear-gradient(135deg,var(--red),#9b2335);
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;color:white;flex-shrink:0;
}
.brand-name{font-family:'Syne',sans-serif;font-size:1.25rem;font-weight:800;color:var(--txt1)}
.brand-sub{font-size:.65rem;color:var(--txt3);letter-spacing:.1em;text-transform:uppercase}

.sidebar-scroll{flex:1;overflow-y:auto;padding:.75rem 0;}
.sidebar-scroll::-webkit-scrollbar{width:4px}
.sidebar-scroll::-webkit-scrollbar-thumb{background:var(--border);border-radius:2px}

.nav-section{
  padding:.7rem 1.5rem .3rem;
  font-size:.62rem;font-weight:700;
  text-transform:uppercase;letter-spacing:.12em;
  color:var(--txt3);
}

.nav-link{
  display:flex;align-items:center;gap:.75rem;
  padding:.62rem 1.5rem;
  color:var(--txt2);font-size:.875rem;font-weight:500;
  border-left:3px solid transparent;
  transition:all .18s;
  position:relative;
}
.nav-link i{width:18px;text-align:center;font-size:.9rem;flex-shrink:0}
.nav-link:hover{color:var(--txt1);background:rgba(255,255,255,.03);border-left-color:var(--borderL)}
.nav-link.active{color:var(--red);background:var(--redG);border-left-color:var(--red);font-weight:600}
.nav-link .badge-count{
  margin-left:auto;background:var(--red);color:white;
  font-size:.65rem;font-weight:700;padding:.1rem .4rem;border-radius:50px;min-width:18px;text-align:center;
}

.sidebar-footer{
  padding:.75rem;border-top:1px solid var(--border);
}
.sidebar-user{
  display:flex;align-items:center;gap:.75rem;
  padding:.75rem;border-radius:10px;
  background:var(--bg2);border:1px solid var(--border);
  margin-bottom:.5rem;
}
.avatar{
  width:36px;height:36px;border-radius:50%;
  background:linear-gradient(135deg,var(--red),var(--blue));
  display:flex;align-items:center;justify-content:center;
  font-size:.85rem;font-weight:700;color:white;flex-shrink:0;
}
.user-info .name{font-size:.83rem;font-weight:600;color:var(--txt1)}
.user-info .role{font-size:.7rem;color:var(--txt3);text-transform:capitalize}

.btn-logout{
  display:flex;align-items:center;gap:.6rem;
  width:100%;padding:.6rem 1rem;border-radius:8px;
  background:rgba(229,62,62,.08);border:1px solid rgba(229,62,62,.15);
  color:var(--red);font-size:.83rem;font-weight:600;
  transition:all .2s;
}
.btn-logout:hover{background:var(--red);color:white}

/* ─── TOPBAR ─────────────────────────────────────────── */
.topbar{
  position:sticky;top:0;z-index:50;
  height:var(--th);background:var(--bg1);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 1.75rem;gap:1rem;
}
.menu-toggle{display:none;background:none;border:none;color:var(--txt2);font-size:1.2rem;padding:.3rem}
.menu-toggle:hover{color:var(--txt1)}

.topbar-title{font-size:1rem;font-weight:600;color:var(--txt1)}
.topbar-sub{font-size:.75rem;color:var(--txt3)}

.topbar-right{display:flex;align-items:center;gap:.75rem}

.emergency-btn{
  display:flex;align-items:center;gap:.5rem;
  padding:.4rem 1rem;border-radius:8px;
  background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.25);
  color:var(--red);font-size:.78rem;font-weight:600;
  animation:pulse-border 2s infinite;
  transition:all .2s;
}
.emergency-btn:hover{background:var(--red);color:white}
@keyframes pulse-border{0%,100%{border-color:rgba(229,62,62,.25)}50%{border-color:rgba(229,62,62,.6)}}

/* ─── PAGE WRAPPER ───────────────────────────────────── */
.page-wrapper{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column}
.main-content{flex:1;padding:1.75rem;animation:fadeUp .3s ease}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

/* ─── CARDS ──────────────────────────────────────────── */
.card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden}
.card-header{
  display:flex;align-items:center;justify-content:space-between;
  padding:1.1rem 1.5rem;border-bottom:1px solid var(--border);
}
.card-header h5,.card-title{font-size:.95rem;font-weight:600;color:var(--txt1);display:flex;align-items:center;gap:.6rem}
.card-body{padding:1.5rem}
.card-body.p-0{padding:0}

.stat-card{
  background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);
  padding:1.4rem;position:relative;overflow:hidden;
  transition:border-color .2s,transform .2s,box-shadow .2s;
}
.stat-card:hover{border-color:var(--borderL);transform:translateY(-2px);box-shadow:0 12px 30px rgba(0,0,0,.35)}
.stat-card::after{content:'';position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;opacity:.06}
.stat-card.c-red::after{background:var(--red)}
.stat-card.c-blue::after{background:var(--blue)}
.stat-card.c-green::after{background:var(--green)}
.stat-card.c-yellow::after{background:var(--yellow)}
.stat-card.c-cyan::after{background:var(--cyan)}

.stat-icon{
  width:44px;height:44px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;margin-bottom:.9rem;
}
.si-red{background:var(--redG);color:var(--red)}
.si-blue{background:var(--blueG);color:var(--blue)}
.si-green{background:var(--greenG);color:var(--green)}
.si-yellow{background:var(--yellowG);color:var(--yellow)}
.si-cyan{background:var(--cyanG);color:var(--cyan)}
.si-orange{background:rgba(249,115,22,.12);color:var(--orange)}

.stat-val{font-size:1.9rem;font-weight:700;line-height:1;color:var(--txt1)}
.stat-lbl{font-size:.78rem;color:var(--txt3);margin-top:.3rem;font-weight:500}
.stat-change{font-size:.72rem;font-weight:600;margin-top:.4rem}
.stat-change.up{color:var(--green)}
.stat-change.down{color:var(--red)}

/* ─── BADGES ─────────────────────────────────────────── */
.badge{
  display:inline-flex;align-items:center;gap:.3rem;
  padding:.22rem .65rem;border-radius:50px;
  font-size:.72rem;font-weight:600;letter-spacing:.02em;
}
.badge-pending{background:var(--yellowG);color:var(--yellow)}
.badge-accepted{background:var(--cyanG);color:var(--cyan)}
.badge-completed{background:var(--greenG);color:var(--green)}
.badge-cancelled{background:rgba(100,116,139,.12);color:#64748b}
.badge-critical{background:rgba(229,62,62,.18);color:#ef4444;border:1px solid rgba(229,62,62,.3)}
.badge-high{background:rgba(249,115,22,.15);color:var(--orange)}
.badge-medium{background:var(--yellowG);color:var(--yellow)}
.badge-low{background:var(--greenG);color:var(--green)}
.badge-victim{background:var(--redG);color:var(--red)}
.badge-volunteer{background:var(--greenG);color:var(--green)}
.badge-admin{background:var(--blueG);color:var(--blue)}

/* ─── BUTTONS ────────────────────────────────────────── */
.btn{
  display:inline-flex;align-items:center;gap:.45rem;
  padding:.55rem 1.2rem;border-radius:8px;
  font-size:.85rem;font-weight:600;border:none;
  transition:all .18s;cursor:pointer;text-decoration:none;
}
.btn-primary{background:var(--red);color:white}
.btn-primary:hover{background:var(--redD);color:white;box-shadow:0 4px 15px rgba(229,62,62,.4)}
.btn-secondary{background:var(--bg3);color:var(--txt2);border:1px solid var(--border)}
.btn-secondary:hover{background:var(--borderL);color:var(--txt1)}
.btn-success{background:var(--greenG);color:var(--green);border:1px solid rgba(16,185,129,.2)}
.btn-success:hover{background:var(--green);color:white}
.btn-info{background:var(--cyanG);color:var(--cyan);border:1px solid rgba(6,182,212,.2)}
.btn-info:hover{background:var(--cyan);color:white}
.btn-danger{background:var(--redG);color:var(--red);border:1px solid rgba(229,62,62,.2)}
.btn-danger:hover{background:var(--red);color:white}
.btn-warning{background:var(--yellowG);color:var(--yellow);border:1px solid rgba(245,158,11,.2)}
.btn-warning:hover{background:var(--yellow);color:white}
.btn-sm{padding:.35rem .85rem;font-size:.78rem;border-radius:6px}
.btn-lg{padding:.75rem 1.75rem;font-size:.95rem}
.btn-block{width:100%;justify-content:center}

/* ─── TABLES ─────────────────────────────────────────── */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead th{
  padding:.7rem 1rem;font-size:.68rem;
  text-transform:uppercase;letter-spacing:.09em;
  color:var(--txt3);border-bottom:1px solid var(--border);
  font-weight:700;text-align:left;white-space:nowrap;
}
tbody tr{border-bottom:1px solid rgba(29,43,66,.4);transition:background .12s}
tbody tr:hover{background:rgba(255,255,255,.018)}
tbody tr:last-child{border-bottom:none}
tbody td{padding:.85rem 1rem;font-size:.85rem;color:var(--txt2);vertical-align:middle}
tbody td strong{color:var(--txt1)}

/* ─── FORMS ──────────────────────────────────────────── */
.form-group{margin-bottom:1.25rem}
.form-label{
  display:block;font-size:.75rem;font-weight:700;
  color:var(--txt2);margin-bottom:.45rem;
  text-transform:uppercase;letter-spacing:.07em;
}
.form-control{
  width:100%;padding:.65rem 1rem;
  background:var(--bg0);border:1px solid var(--border);
  border-radius:8px;color:var(--txt1);
  font-size:.875rem;outline:none;
  transition:border-color .18s,box-shadow .18s;
}
.form-control:focus{border-color:var(--red);box-shadow:0 0 0 3px rgba(229,62,62,.1)}
.form-control::placeholder{color:var(--txt3)}
.form-control option{background:var(--bg2)}
textarea.form-control{resize:vertical;min-height:100px}
select.form-control{appearance:none;cursor:pointer}

.input-group{display:flex}
.input-addon{
  display:flex;align-items:center;padding:0 .85rem;
  background:var(--bg3);border:1px solid var(--border);
  border-right:none;border-radius:8px 0 0 8px;
  color:var(--txt3);font-size:.85rem;flex-shrink:0;
}
.input-group .form-control{border-radius:0 8px 8px 0}

/* ─── ALERTS ─────────────────────────────────────────── */
.alert{
  padding:.85rem 1.1rem;border-radius:10px;
  font-size:.85rem;margin-bottom:1.1rem;
  display:flex;align-items:flex-start;gap:.7rem;
}
.alert-danger{background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.2);color:#fca5a5}
.alert-success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.2);color:#6ee7b7}
.alert-warning{background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.2);color:#fcd34d}
.alert-info{background:rgba(6,182,212,.1);border:1px solid rgba(6,182,212,.2);color:#67e8f9}
.alert a{color:inherit;font-weight:700;text-decoration:underline}

/* ─── REQUEST CARDS ──────────────────────────────────── */
.req-card{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:var(--radius);padding:1.2rem;
  border-left:3px solid transparent;
  transition:all .2s;
}
.req-card:hover{border-color:var(--borderL);transform:translateY(-2px);box-shadow:0 10px 28px rgba(0,0,0,.35)}
.req-card.urg-critical{border-left-color:var(--red)}
.req-card.urg-high{border-left-color:var(--orange)}
.req-card.urg-medium{border-left-color:var(--yellow)}
.req-card.urg-low{border-left-color:var(--green)}

/* ─── TYPE / URGENCY SELECTORS ───────────────────────── */
.type-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:.6rem}
.urgency-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:.6rem}

.radio-option input[type=radio]{display:none}
.radio-card{
  display:flex;flex-direction:column;align-items:center;gap:.4rem;
  padding:.9rem .5rem;border-radius:10px;
  border:1px solid var(--border);background:var(--bg0);
  cursor:pointer;font-size:.75rem;font-weight:500;
  color:var(--txt3);transition:all .18s;text-align:center;
}
.radio-card i{font-size:1.3rem}
.radio-option input:checked+.radio-card{
  border-color:var(--red);background:var(--redG);color:var(--red);
}
.urgency-card{
  display:flex;align-items:center;justify-content:center;gap:.4rem;
  padding:.65rem;border-radius:8px;
  border:1px solid var(--border);background:var(--bg0);
  cursor:pointer;font-size:.8rem;font-weight:600;
  color:var(--txt3);transition:all .18s;
}
.radio-option input:checked+.urgency-card.low{border-color:var(--green);background:var(--greenG);color:var(--green)}
.radio-option input:checked+.urgency-card.medium{border-color:var(--yellow);background:var(--yellowG);color:var(--yellow)}
.radio-option input:checked+.urgency-card.high{border-color:var(--orange);background:rgba(249,115,22,.12);color:var(--orange)}
.radio-option input:checked+.urgency-card.critical{border-color:var(--red);background:var(--redG);color:var(--red)}

/* ─── EMPTY STATE ────────────────────────────────────── */
.empty-state{
  text-align:center;padding:3.5rem 1.5rem;
}
.empty-state .es-icon{
  width:72px;height:72px;border-radius:50%;
  background:var(--bg3);border:1px solid var(--border);
  display:flex;align-items:center;justify-content:center;
  font-size:1.7rem;color:var(--txt3);margin:0 auto 1.2rem;
}
.empty-state h4{color:var(--txt2);font-size:1rem;margin-bottom:.4rem}
.empty-state p{color:var(--txt3);font-size:.83rem;margin-bottom:1.2rem}

/* ─── PAGE HEADER ────────────────────────────────────── */
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap}
.page-header-left{}
.page-title{font-size:1.45rem;font-weight:700;color:var(--txt1)}
.page-subtitle{font-size:.83rem;color:var(--txt3);margin-top:.25rem}
.back-btn{
  display:inline-flex;align-items:center;gap:.4rem;
  padding:.4rem .85rem;border-radius:7px;
  background:var(--bg3);border:1px solid var(--border);
  color:var(--txt2);font-size:.8rem;font-weight:600;
  margin-bottom:.75rem;transition:all .2s;
}
.back-btn:hover{border-color:var(--borderL);color:var(--txt1)}

/* ─── GRID UTILITIES ─────────────────────────────────── */
.grid{display:grid;gap:1.25rem}
.g-2{grid-template-columns:repeat(2,1fr)}
.g-3{grid-template-columns:repeat(3,1fr)}
.g-4{grid-template-columns:repeat(4,1fr)}

.flex{display:flex}.ai-c{align-items:center}.jc-b{justify-content:space-between}.gap-1{gap:.25rem}.gap-2{gap:.5rem}.gap-3{gap:.75rem}.gap-4{gap:1rem}
.mt-1{margin-top:.25rem}.mt-2{margin-top:.5rem}.mt-3{margin-top:.75rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.mt-8{margin-top:2rem}
.mb-1{margin-bottom:.25rem}.mb-2{margin-bottom:.5rem}.mb-3{margin-bottom:.75rem}.mb-4{margin-bottom:1rem}.mb-6{margin-bottom:1.5rem}.mb-8{margin-bottom:2rem}
.ml-auto{margin-left:auto}
.text-sm{font-size:.8rem}.text-xs{font-size:.7rem}.text-lg{font-size:1.1rem}
.fw-6{font-weight:600}.fw-7{font-weight:700}
.tc{text-align:center}.capitalize{text-transform:capitalize}
.c1{color:var(--txt1)}.c2{color:var(--txt2)}.c3{color:var(--txt3)}
.c-red{color:var(--red)}.c-green{color:var(--green)}.c-blue{color:var(--blue)}.c-cyan{color:var(--cyan)}.c-yellow{color:var(--yellow)}
.d-none{display:none}

/* ─── MOBILE ─────────────────────────────────────────── */
.overlay{
  display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:199;
}
@media(max-width:960px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .overlay.open{display:block}
  .page-wrapper{margin-left:0}
  .menu-toggle{display:block}
  .g-4{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:600px){
  .g-2,.g-3,.g-4{grid-template-columns:1fr}
  .type-grid{grid-template-columns:repeat(3,1fr)}
  .urgency-grid{grid-template-columns:repeat(2,1fr)}
  .main-content{padding:1.1rem}
}

/* ─── SCROLLBAR ──────────────────────────────────────── */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:var(--bg0)}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}
</style>
</head>
<body>

<!-- Mobile overlay -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ── SIDEBAR ── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-satellite-dish"></i></div>
    <div>
      <div class="brand-name">ResQNet</div>
      <div class="brand-sub">Relief Platform</div>
    </div>
  </div>

  <div class="sidebar-scroll">
    <div class="nav-section">Overview</div>
    <a href="dashboard.php" class="nav-link <?= $current==='dashboard.php'?'active':'' ?>">
      <i class="fas fa-home"></i> Dashboard
    </a>

    <?php if($user_role==='victim'): ?>
      <div class="nav-section">My Requests</div>
      <a href="victim_dashboard.php" class="nav-link <?= $current==='victim_dashboard.php'?'active':'' ?>">
        <i class="fas fa-clipboard-list"></i> My Requests
      </a>
      <a href="add_request.php" class="nav-link <?= $current==='add_request.php'?'active':'' ?>">
        <i class="fas fa-plus-circle"></i> New Request
      </a>
      <div class="nav-section">Resources</div>
      <a href="emergency_contacts.php" class="nav-link <?= $current==='emergency_contacts.php'?'active':'' ?>">
        <i class="fas fa-phone-alt"></i> Emergency Contacts
      </a>
    <?php endif; ?>

    <?php if($user_role==='volunteer'): ?>
      <div class="nav-section">Operations</div>
      <a href="volunteer_dashboard.php" class="nav-link <?= $current==='volunteer_dashboard.php'?'active':'' ?>">
        <i class="fas fa-hand-holding-heart"></i> Available Requests
      </a>
      <a href="my_tasks.php" class="nav-link <?= $current==='my_tasks.php'?'active':'' ?>">
        <i class="fas fa-check-double"></i> My Tasks
      </a>
    <?php endif; ?>

    <?php if($user_role==='admin'): ?>
      <div class="nav-section">Administration</div>
      <a href="admin_dashboard.php" class="nav-link <?= $current==='admin_dashboard.php'?'active':'' ?>">
        <i class="fas fa-chart-bar"></i> Overview
      </a>
      <a href="manage_users.php" class="nav-link <?= $current==='manage_users.php'?'active':'' ?>">
        <i class="fas fa-users-cog"></i> Manage Users
      </a>
      <a href="manage_requests.php" class="nav-link <?= $current==='manage_requests.php'?'active':'' ?>">
        <i class="fas fa-clipboard-list"></i> All Requests
      </a>
      <a href="analytics.php" class="nav-link <?= $current==='analytics.php'?'active':'' ?>">
        <i class="fas fa-chart-pie"></i> Analytics
      </a>
    <?php endif; ?>

    <div class="nav-section">Account</div>
    <a href="profile.php" class="nav-link <?= $current==='profile.php'?'active':'' ?>">
      <i class="fas fa-user-circle"></i> My Profile
    </a>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?= $initials ?></div>
      <div class="user-info">
        <div class="name"><?= htmlspecialchars($user_name) ?></div>
        <div class="role"><?= $user_role ?></div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</aside>

<!-- ── PAGE WRAPPER ── -->
<div class="page-wrapper">
  <!-- Top bar -->
  <div class="topbar">
    <div class="flex ai-c gap-3">
      <button class="menu-toggle" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
      <div>
        <div class="topbar-title" id="topbarTitle">ResQNet</div>
      </div>
    </div>
    <div class="topbar-right">
      <a href="tel:112" class="emergency-btn"><i class="fas fa-exclamation-triangle"></i> Emergency: 112</a>
      <div class="avatar" style="width:32px;height:32px;font-size:.75rem"><?= $initials ?></div>
    </div>
  </div>

  <?php
  if(!empty($_SESSION['success'])):
    echo '<div style="padding:.75rem 1.75rem 0"><div class="alert alert-success"><i class="fas fa-check-circle"></i>'.htmlspecialchars($_SESSION['success']).'</div></div>';
    unset($_SESSION['success']);
  endif;
  if(!empty($_SESSION['error'])):
    echo '<div style="padding:.75rem 1.75rem 0"><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>'.htmlspecialchars($_SESSION['error']).'</div></div>';
    unset($_SESSION['error']);
  endif;
  ?>

  <div class="main-content">
<!-- ██ page content below ██ -->
<script>
function openSidebar(){
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('overlay').classList.add('open');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('open');
}
</script>
