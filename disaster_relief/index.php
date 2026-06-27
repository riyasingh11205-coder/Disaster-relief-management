<?php
session_start();
if(isset($_SESSION['user_id'])){header('Location: dashboard.php');exit;}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResQNet – Disaster Relief Coordination Platform</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root{--red:#e53e3e;--blue:#3b82f6;--dark:#06090f;--dark2:#0b1018}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
a{text-decoration:none;color:inherit}
body{font-family:'Outfit',sans-serif;background:var(--dark);color:#f0f4f8;min-height:100vh;overflow-x:hidden}

/* Hero */
.hero{
  min-height:100vh;
  display:grid;grid-template-columns:1fr 1fr;
  position:relative;overflow:hidden;
}

/* Animated bg */
.hero-bg{
  position:absolute;inset:0;
  background:radial-gradient(ellipse 80% 60% at 20% 50%,rgba(229,62,62,.07) 0%,transparent 65%),
             radial-gradient(ellipse 60% 50% at 80% 60%,rgba(59,130,246,.07) 0%,transparent 65%);
}
.grid-lines{
  position:absolute;inset:0;opacity:.04;
  background-image:linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px);
  background-size:60px 60px;
}

/* Left panel */
.hero-left{
  display:flex;flex-direction:column;justify-content:center;
  padding:4rem 3.5rem 4rem 5rem;position:relative;z-index:2;
}
.brand{display:flex;align-items:center;gap:.75rem;margin-bottom:3rem}
.brand-icon{
  width:44px;height:44px;border-radius:11px;
  background:linear-gradient(135deg,var(--red),#9b2335);
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;color:white;
}
.brand-name{font-family:'Syne',sans-serif;font-size:1.25rem;font-weight:800;letter-spacing:.03em}
.brand-tagline{
  display:inline-flex;align-items:center;gap:.5rem;
  padding:.3rem .9rem;border-radius:50px;
  background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.2);
  color:#fca5a5;font-size:.75rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
  margin-bottom:1.5rem;
}
.brand-tagline i{font-size:.7rem;animation:blink 1.5s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

h1{
  font-family:'Syne',sans-serif;font-size:3.4rem;font-weight:800;
  line-height:1.05;margin-bottom:1.25rem;
  background:linear-gradient(135deg,#f0f4f8 20%,#8496b0 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
h1 span{-webkit-text-fill-color:var(--red)}

.hero-desc{font-size:1rem;color:#8496b0;line-height:1.7;max-width:480px;margin-bottom:2.5rem}

.cta-group{display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:3.5rem}
.btn-cta-primary{
  display:inline-flex;align-items:center;gap:.6rem;
  padding:.8rem 2rem;border-radius:10px;
  background:var(--red);color:white;
  font-size:.95rem;font-weight:700;
  transition:all .2s;
}
.btn-cta-primary:hover{background:#c53030;box-shadow:0 8px 25px rgba(229,62,62,.4);transform:translateY(-1px)}
.btn-cta-outline{
  display:inline-flex;align-items:center;gap:.6rem;
  padding:.8rem 2rem;border-radius:10px;
  background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);
  color:#f0f4f8;font-size:.95rem;font-weight:700;
  transition:all .2s;
}
.btn-cta-outline:hover{background:rgba(255,255,255,.1);transform:translateY(-1px)}

.stats-row{display:flex;gap:2.5rem}
.stat-item{}
.stat-item .val{font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:#f0f4f8}
.stat-item .lbl{font-size:.75rem;color:#3f5370;text-transform:uppercase;letter-spacing:.08em;font-weight:600;margin-top:.1rem}

/* Divider */
.hero-divider{
  display:flex;align-items:center;justify-content:center;
  position:relative;z-index:2;
}
.hero-divider::before{
  content:'';position:absolute;top:0;bottom:0;left:50%;
  width:1px;background:linear-gradient(transparent,rgba(255,255,255,.08),transparent);
}

/* Right panel */
.hero-right{
  display:flex;flex-direction:column;justify-content:center;
  padding:4rem 5rem 4rem 3.5rem;position:relative;z-index:2;gap:1.25rem;
}
.role-card{
  background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);
  border-radius:16px;padding:1.5rem;
  display:flex;align-items:flex-start;gap:1.1rem;
  transition:all .25s;cursor:default;
}
.role-card:hover{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);transform:translateX(6px)}
.role-icon{
  width:50px;height:50px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;
  font-size:1.3rem;flex-shrink:0;
}
.ri-red{background:rgba(229,62,62,.15);color:var(--red)}
.ri-green{background:rgba(16,185,129,.15);color:#10b981}
.ri-blue{background:rgba(59,130,246,.15);color:var(--blue)}
.role-card h4{font-size:.95rem;font-weight:700;margin-bottom:.35rem;color:#f0f4f8}
.role-card p{font-size:.82rem;color:#8496b0;line-height:1.55}
.role-card .features{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.75rem}
.feature-tag{
  font-size:.68rem;font-weight:600;padding:.15rem .55rem;border-radius:50px;
  background:rgba(255,255,255,.05);color:#8496b0;border:1px solid rgba(255,255,255,.08);
}

/* Emergency notice */
.emergency-notice{
  background:rgba(245,158,11,.07);border:1px solid rgba(245,158,11,.15);
  border-radius:10px;padding:.85rem 1.25rem;
  display:flex;align-items:center;gap:.75rem;
  font-size:.8rem;color:#fcd34d;margin-top:.5rem;
}

/* Responsive */
@media(max-width:900px){
  .hero{grid-template-columns:1fr;min-height:auto}
  .hero-right{display:none}
  .hero-left{padding:3rem 2rem;align-items:center;text-align:center}
  h1{font-size:2.5rem}
  .stats-row{justify-content:center}
  .cta-group{justify-content:center}
  .hero-desc{max-width:100%}
}
</style>
</head>
<body>
<div class="hero">
  <div class="hero-bg"></div>
  <div class="grid-lines"></div>

  <!-- Left -->
  <div class="hero-left">
    <div class="brand">
      <div class="brand-icon"><i class="fas fa-satellite-dish"></i></div>
      <div>
        <div class="brand-name">ResQNet</div>
      </div>
    </div>

    <div class="brand-tagline">
      <i class="fas fa-circle"></i> Live Relief Coordination System
    </div>

    <h1>Disaster Relief<br><span>Reimagined.</span></h1>

    <p class="hero-desc">
      A real-time platform connecting <strong style="color:#f0f4f8">victims</strong> with
      <strong style="color:#f0f4f8">volunteers</strong> during emergencies.
      Submit requests, track progress, and coordinate relief efforts — all in one command center.
    </p>

    <div class="cta-group">
      <a href="login.php" class="btn-cta-primary">
        <i class="fas fa-sign-in-alt"></i> Login to Platform
      </a>
      <a href="register.php" class="btn-cta-outline">
        <i class="fas fa-user-plus"></i> Create Account
      </a>
    </div>

    <div class="stats-row">
      <div class="stat-item">
        <div class="val">3</div>
        <div class="lbl">User Roles</div>
      </div>
      <div class="stat-item">
        <div class="val">5</div>
        <div class="lbl">Aid Types</div>
      </div>
      <div class="stat-item">
        <div class="val">4</div>
        <div class="lbl">Urgency Levels</div>
      </div>
    </div>
  </div>

  <!-- Right -->
  <div class="hero-right">
    <div class="role-card">
      <div class="role-icon ri-red"><i class="fas fa-user-injured"></i></div>
      <div>
        <h4>Victims</h4>
        <p>Register and immediately request food, medical aid, shelter, clothing, or other emergency assistance with real-time status tracking.</p>
        <div class="features">
          <span class="feature-tag">Request Submission</span>
          <span class="feature-tag">Live Tracking</span>
          <span class="feature-tag">Volunteer Contact</span>
        </div>
      </div>
    </div>

    <div class="role-card">
      <div class="role-icon ri-green"><i class="fas fa-hand-holding-heart"></i></div>
      <div>
        <h4>Volunteers</h4>
        <p>Browse prioritized help requests in your area, accept missions, and mark them complete. Every action counts.</p>
        <div class="features">
          <span class="feature-tag">Mission Board</span>
          <span class="feature-tag">Task Management</span>
          <span class="feature-tag">Impact Tracking</span>
        </div>
      </div>
    </div>

    <div class="role-card">
      <div class="role-icon ri-blue"><i class="fas fa-shield-alt"></i></div>
      <div>
        <h4>Administrators</h4>
        <p>Full command center with real-time analytics, user management, and system-wide request monitoring and coordination.</p>
        <div class="features">
          <span class="feature-tag">Analytics Dashboard</span>
          <span class="feature-tag">User Management</span>
          <span class="feature-tag">System Oversight</span>
        </div>
      </div>
    </div>

    <div class="emergency-notice">
      <i class="fas fa-exclamation-triangle"></i>
      <div><strong>Life-threatening emergency?</strong> Always call 112 / 108 first. This platform coordinates supplementary relief efforts.</div>
    </div>
  </div>
</div>
</body>
</html>
