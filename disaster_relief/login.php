<?php
session_start();
require_once 'db.php';
if(isset($_SESSION['user_id'])){header('Location: dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??'');
  $password=$_POST['password']??'';
  if(empty($email)||empty($password)){
    $error='Please fill in both fields.';
  } else {
    $stmt=$pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user=$stmt->fetch();
    if($user && password_verify($password,$user['password'])){
      $_SESSION['user_id']=$user['user_id'];
      $_SESSION['user_name']=$user['name'];
      $_SESSION['user_role']=$user['role'];
      $_SESSION['user_email']=$user['email'];
      header('Location: dashboard.php');exit;
    } else {
      $error='Invalid email or password. Please try again.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – ResQNet</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root{--red:#e53e3e;--bg0:#06090f;--bg1:#0b1018;--bg2:#101622;--border:#1d2b42;--txt1:#f0f4f8;--txt2:#8496b0;--txt3:#3f5370}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
a{text-decoration:none;color:inherit}
body{font-family:'Outfit',sans-serif;background:var(--bg0);color:var(--txt1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.bg-mesh{position:fixed;inset:0;background:radial-gradient(ellipse 70% 50% at 15% 50%,rgba(229,62,62,.06) 0%,transparent 60%),radial-gradient(ellipse 50% 40% at 85% 50%,rgba(59,130,246,.05) 0%,transparent 60%);pointer-events:none}
.grid-lines{position:fixed;inset:0;opacity:.03;background-image:linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px);background-size:60px 60px;pointer-events:none}
.login-wrap{display:grid;grid-template-columns:1fr 1fr;max-width:860px;width:100%;background:var(--bg1);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.5);position:relative;z-index:1}
.login-side{
  padding:3rem;
  background:linear-gradient(135deg,rgba(229,62,62,.15) 0%,rgba(59,130,246,.08) 100%);
  display:flex;flex-direction:column;justify-content:center;gap:2rem;
  border-right:1px solid var(--border);
}
.brand{display:flex;align-items:center;gap:.75rem}
.brand-icon{width:44px;height:44px;border-radius:11px;background:linear-gradient(135deg,var(--red),#9b2335);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:white}
.brand-name{font-family:'Syne',sans-serif;font-size:1.25rem;font-weight:800}
.side-title{font-family:'Syne',sans-serif;font-size:1.9rem;font-weight:800;line-height:1.15;color:var(--txt1)}
.side-title span{color:var(--red)}
.side-desc{font-size:.875rem;color:var(--txt2);line-height:1.65}
.side-features{display:flex;flex-direction:column;gap:.75rem;margin-top:.5rem}
.side-feat{display:flex;align-items:center;gap:.65rem;font-size:.83rem;color:var(--txt2)}
.side-feat i{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.8rem;background:rgba(255,255,255,.05);color:var(--txt2);flex-shrink:0}

.login-form{padding:3rem;display:flex;flex-direction:column;justify-content:center}
.form-title{font-size:1.4rem;font-weight:700;margin-bottom:.3rem}
.form-sub{font-size:.83rem;color:var(--txt3);margin-bottom:2rem}
.form-group{margin-bottom:1.25rem}
.form-label{display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--txt2);margin-bottom:.45rem}
.input-group{display:flex}
.input-addon{display:flex;align-items:center;padding:0 .85rem;background:var(--bg2);border:1px solid var(--border);border-right:none;border-radius:8px 0 0 8px;color:var(--txt3)}
.form-control{width:100%;padding:.65rem 1rem;background:var(--bg0);border:1px solid var(--border);border-radius:0 8px 8px 0;color:var(--txt1);font-family:'Outfit',sans-serif;font-size:.875rem;outline:none;transition:border-color .18s,box-shadow .18s}
.form-control:focus{border-color:var(--red);box-shadow:0 0 0 3px rgba(229,62,62,.1)}
.form-control::placeholder{color:var(--txt3)}
.btn-login{
  width:100%;padding:.7rem;border-radius:10px;
  background:var(--red);color:white;font-family:'Outfit',sans-serif;
  font-size:.95rem;font-weight:700;border:none;cursor:pointer;
  margin-top:.5rem;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:.5rem;
}
.btn-login:hover{background:#c53030;box-shadow:0 6px 20px rgba(229,62,62,.4)}
.alert-error{
  display:flex;align-items:center;gap:.65rem;
  padding:.75rem 1rem;border-radius:9px;
  background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.2);
  color:#fca5a5;font-size:.83rem;margin-bottom:1.1rem;
}
.register-link{text-align:center;font-size:.83rem;color:var(--txt3);margin-top:1.25rem}
.register-link a{color:var(--red);font-weight:600}
.demo-box{
  margin-top:1.5rem;padding:.85rem;border-radius:9px;
  background:var(--bg2);border:1px solid var(--border);
}
.demo-box .demo-title{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--txt3);margin-bottom:.6rem}
.demo-item{display:flex;justify-content:space-between;font-size:.75rem;color:var(--txt3);padding:.2rem 0}
.demo-item span:last-child{color:var(--txt2);font-weight:600}

@media(max-width:620px){.login-wrap{grid-template-columns:1fr}.login-side{display:none}}
</style>
</head>
<body>
<div class="bg-mesh"></div>
<div class="grid-lines"></div>
<div class="login-wrap">
  <!-- Side panel -->
  <div class="login-side">
    <div class="brand">
      <div class="brand-icon"><i class="fas fa-satellite-dish"></i></div>
      <div class="brand-name">ResQNet</div>
    </div>
    <div>
      <h2 class="side-title">Relief<br>Coordination<br><span>Command Center</span></h2>
      <p class="side-desc">Real-time disaster management connecting those who need help with those who can provide it.</p>
    </div>
    <div class="side-features">
      <div class="side-feat"><i class="fas fa-bolt"></i> Instant request submission & tracking</div>
      <div class="side-feat"><i class="fas fa-map-marker-alt"></i> Location-based volunteer matching</div>
      <div class="side-feat"><i class="fas fa-shield-alt"></i> Role-based access control</div>
      <div class="side-feat"><i class="fas fa-chart-bar"></i> Admin analytics & oversight</div>
    </div>
  </div>

  <!-- Form -->
  <div class="login-form">
    <h2 class="form-title">Welcome back</h2>
    <p class="form-sub">Sign in to your ResQNet account</p>

    <?php if($error): ?>
      <div class="alert-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-envelope"></i></div>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-lock"></i></div>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
      </div>
      <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Sign In</button>
    </form>

    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>

    <div class="demo-box">
      <div class="demo-title">Demo Credentials</div>
      <div class="demo-item"><span>Admin</span><span>admin@relief.com / admin123</span></div>
      <div class="demo-item"><span>Victim</span><span>Register a new account</span></div>
      <div class="demo-item"><span>Volunteer</span><span>Register a new account</span></div>
    </div>
  </div>
</div>
</body>
</html>
