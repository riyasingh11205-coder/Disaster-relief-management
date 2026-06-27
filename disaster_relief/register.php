<?php
session_start();
require_once 'db.php';
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');
  $email=trim($_POST['email']??'');
  $phone=trim($_POST['phone']??'');
  $password=$_POST['password']??'';
  $confirm=$_POST['confirm_password']??'';
  $role=$_POST['role']??'victim';
  if(empty($name)||empty($email)||empty($password)){$error='Please fill in all required fields.';}
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Please enter a valid email address.';}
  elseif(strlen($password)<6){$error='Password must be at least 6 characters long.';}
  elseif($password!==$confirm){$error='Passwords do not match.';}
  elseif(!in_array($role,['victim','volunteer'])){$error='Invalid role selected.';}
  else{
    $stmt=$pdo->prepare("SELECT user_id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()){$error='This email address is already registered.';}
    else{
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $stmt=$pdo->prepare("INSERT INTO users (name,email,password,phone,role) VALUES (?,?,?,?,?)");
      if($stmt->execute([$name,$email,$hash,$phone,$role])){$success='Account created! You can now log in.';}
      else{$error='Registration failed. Please try again.';}
    }
  }
}
$sel_role=$_POST['role']??'victim';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register – ResQNet</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root{--red:#e53e3e;--bg0:#06090f;--bg1:#0b1018;--bg2:#101622;--border:#1d2b42;--borderL:#263348;--txt1:#f0f4f8;--txt2:#8496b0;--txt3:#3f5370;--green:#10b981}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
a{text-decoration:none;color:inherit}
body{font-family:'Outfit',sans-serif;background:var(--bg0);color:var(--txt1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.bg-mesh{position:fixed;inset:0;background:radial-gradient(ellipse 70% 50% at 15% 50%,rgba(229,62,62,.06) 0%,transparent 60%);pointer-events:none}
.wrap{max-width:560px;width:100%;background:var(--bg1);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.5);position:relative;z-index:1}
.top-bar{padding:2rem 2.5rem 1.5rem;border-bottom:1px solid var(--border)}
.brand{display:flex;align-items:center;gap:.65rem;margin-bottom:1.25rem}
.brand-icon{width:38px;height:38px;border-radius:9px;background:linear-gradient(135deg,var(--red),#9b2335);display:flex;align-items:center;justify-content:center;font-size:1rem;color:white}
.brand-name{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800}
.form-title{font-size:1.4rem;font-weight:700;margin-bottom:.25rem}
.form-sub{font-size:.83rem;color:var(--txt3)}
.form-body{padding:1.75rem 2.5rem 2.5rem}
.form-group{margin-bottom:1.1rem}
.form-label{display:block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--txt2);margin-bottom:.4rem}
.form-label span{color:var(--red)}
.input-group{display:flex}
.input-addon{display:flex;align-items:center;padding:0 .85rem;background:var(--bg2);border:1px solid var(--border);border-right:none;border-radius:8px 0 0 8px;color:var(--txt3)}
.form-control{width:100%;padding:.62rem 1rem;background:var(--bg0);border:1px solid var(--border);border-radius:0 8px 8px 0;color:var(--txt1);font-family:'Outfit',sans-serif;font-size:.875rem;outline:none;transition:border-color .18s,box-shadow .18s}
.form-control:focus{border-color:var(--red);box-shadow:0 0 0 3px rgba(229,62,62,.1)}
.form-control::placeholder{color:var(--txt3)}
.form-control-plain{border-radius:8px}

.role-grid{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
.role-option input{display:none}
.role-card{
  display:flex;align-items:center;gap:.85rem;
  padding:1rem;border-radius:11px;
  border:2px solid var(--border);background:var(--bg0);
  cursor:pointer;transition:all .18s;
}
.role-card:hover{border-color:var(--borderL);background:rgba(255,255,255,.02)}
.role-option input:checked+.role-card{border-color:var(--red);background:rgba(229,62,62,.07)}
.role-icon-wrap{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.ri-red{background:rgba(229,62,62,.15);color:var(--red)}
.ri-green{background:rgba(16,185,129,.15);color:var(--green)}
.role-card .r-title{font-size:.85rem;font-weight:700;color:var(--txt1)}
.role-card .r-sub{font-size:.72rem;color:var(--txt3);margin-top:.1rem}

.btn-reg{width:100%;padding:.7rem;border-radius:10px;background:var(--red);color:white;font-family:'Outfit',sans-serif;font-size:.95rem;font-weight:700;border:none;cursor:pointer;margin-top:.75rem;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:.5rem}
.btn-reg:hover{background:#c53030;box-shadow:0 6px 20px rgba(229,62,62,.4)}
.alert-error{display:flex;align-items:center;gap:.65rem;padding:.75rem 1rem;border-radius:9px;background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.2);color:#fca5a5;font-size:.83rem;margin-bottom:1rem}
.alert-success{display:flex;align-items:center;gap:.65rem;padding:.75rem 1rem;border-radius:9px;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.2);color:#6ee7b7;font-size:.83rem;margin-bottom:1rem}
.login-link{text-align:center;font-size:.83rem;color:var(--txt3);margin-top:1.25rem}
.login-link a{color:var(--red);font-weight:600}
.divider{border:none;border-top:1px solid var(--border);margin:1.1rem 0}
</style>
</head>
<body>
<div class="bg-mesh"></div>
<div class="wrap">
  <div class="top-bar">
    <div class="brand">
      <div class="brand-icon"><i class="fas fa-satellite-dish"></i></div>
      <div class="brand-name">ResQNet</div>
    </div>
    <h2 class="form-title">Create Account</h2>
    <p class="form-sub">Join the relief coordination network</p>
  </div>

  <div class="form-body">
    <?php if($error): ?><div class="alert-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert-success"><i class="fas fa-check-circle"></i><?= htmlspecialchars($success) ?> <a href="login.php" style="color:#6ee7b7;font-weight:700">Login now →</a></div><?php endif; ?>

    <form method="POST">
      <!-- Role -->
      <div class="form-group">
        <label class="form-label">I am a <span>*</span></label>
        <div class="role-grid">
          <label class="role-option">
            <input type="radio" name="role" value="victim" <?= $sel_role==='victim'?'checked':'' ?>>
            <div class="role-card">
              <div class="role-icon-wrap ri-red"><i class="fas fa-user-injured"></i></div>
              <div><div class="r-title">Victim</div><div class="r-sub">I need help</div></div>
            </div>
          </label>
          <label class="role-option">
            <input type="radio" name="role" value="volunteer" <?= $sel_role==='volunteer'?'checked':'' ?>>
            <div class="role-card">
              <div class="role-icon-wrap ri-green"><i class="fas fa-hand-holding-heart"></i></div>
              <div><div class="r-title">Volunteer</div><div class="r-sub">I want to help</div></div>
            </div>
          </label>
        </div>
      </div>

      <hr class="divider">

      <!-- Name -->
      <div class="form-group">
        <label class="form-label">Full Name <span>*</span></label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-user"></i></div>
          <input type="text" name="name" class="form-control" placeholder="Your full name" required value="<?= htmlspecialchars($_POST['name']??'') ?>">
        </div>
      </div>

      <!-- Email -->
      <div class="form-group">
        <label class="form-label">Email Address <span>*</span></label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-envelope"></i></div>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
        </div>
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label class="form-label">Phone Number</label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-phone"></i></div>
          <input type="tel" name="phone" class="form-control" placeholder="Optional but helpful" value="<?= htmlspecialchars($_POST['phone']??'') ?>">
        </div>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label class="form-label">Password <span>*</span></label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-lock"></i></div>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
        </div>
      </div>

      <!-- Confirm -->
      <div class="form-group">
        <label class="form-label">Confirm Password <span>*</span></label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-lock"></i></div>
          <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
        </div>
      </div>

      <button type="submit" class="btn-reg"><i class="fas fa-user-plus"></i> Create Account</button>
    </form>

    <p class="login-link">Already have an account? <a href="login.php">Sign in here</a></p>
  </div>
</div>
</body>
</html>
