<?php
require_once 'db.php';
include 'header.php';

$uid=$_SESSION['user_id'];
$stmt=$pdo->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->execute([$uid]);
$user=$stmt->fetch();

$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'';

  if($action==='update_info'){
    $name=trim($_POST['name']??'');
    $phone=trim($_POST['phone']??'');
    if(empty($name)){$error='Name cannot be empty.';}
    else{
      $stmt=$pdo->prepare("UPDATE users SET name=?,phone=? WHERE user_id=?");
      if($stmt->execute([$name,$phone,$uid])){
        $_SESSION['user_name']=$name;
        $success='Profile updated successfully.';
        $user['name']=$name;$user['phone']=$phone;
      } else {$error='Update failed.';}
    }
  }

  if($action==='change_password'){
    $curr=$_POST['current_password']??'';
    $new=$_POST['new_password']??'';
    $confirm=$_POST['confirm_password']??'';
    if(!password_verify($curr,$user['password'])){$error='Current password is incorrect.';}
    elseif(strlen($new)<6){$error='New password must be at least 6 characters.';}
    elseif($new!==$confirm){$error='New passwords do not match.';}
    else{
      $stmt=$pdo->prepare("UPDATE users SET password=? WHERE user_id=?");
      if($stmt->execute([password_hash($new,PASSWORD_DEFAULT),$uid])){$success='Password changed successfully.';}
      else{$error='Failed to change password.';}
    }
  }
}

// Stats
if($user['role']==='victim'){
  $stmt=$pdo->prepare("SELECT COUNT(*) as total, SUM(status='completed') as done, SUM(status='pending') as pending FROM requests WHERE user_id=?");
  $stmt->execute([$uid]);$vstats=$stmt->fetch();
}
if($user['role']==='volunteer'){
  $stmt=$pdo->prepare("SELECT COUNT(*) as accepted, SUM(status='completed') as done FROM requests WHERE volunteer_id=?");
  $stmt->execute([$uid]);$vostats=$stmt->fetch();
}
?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Profile</h1>
    <p class="page-subtitle">Manage your account information and settings</p>
  </div>
</div>

<?php if($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="grid" style="grid-template-columns:300px 1fr;gap:1.5rem;align-items:start">

  <!-- Profile card -->
  <div>
    <div class="card mb-4">
      <div class="card-body tc">
        <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--red),var(--blue));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:white;margin:0 auto 1rem"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div class="fw-7 text-lg c1 mb-1"><?= htmlspecialchars($user['name']) ?></div>
        <div class="text-sm c3 mb-3"><?= htmlspecialchars($user['email']) ?></div>
        <span class="badge badge-<?= $user['role'] ?>" style="font-size:.8rem;padding:.3rem .9rem"><?= ucfirst($user['role']) ?></span>
        <div class="text-xs c3 mt-4">Member since <?= date('F Y',strtotime($user['created_at'])) ?></div>
      </div>
    </div>

    <?php if($user['role']==='victim' && isset($vstats)): ?>
    <div class="card">
      <div class="card-header"><h5 class="card-title"><i class="fas fa-chart-bar c2"></i> My Stats</h5></div>
      <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;padding:1rem">
        <div style="background:var(--bg3);border-radius:9px;padding:.85rem;text-align:center">
          <div style="font-size:1.5rem;font-weight:700;color:var(--txt1)"><?= $vstats['total']??0 ?></div>
          <div class="text-xs c3">Total</div>
        </div>
        <div style="background:var(--bg3);border-radius:9px;padding:.85rem;text-align:center">
          <div style="font-size:1.5rem;font-weight:700;color:var(--green)"><?= $vstats['done']??0 ?></div>
          <div class="text-xs c3">Resolved</div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if($user['role']==='volunteer' && isset($vostats)): ?>
    <div class="card">
      <div class="card-header"><h5 class="card-title"><i class="fas fa-trophy c-yellow"></i> My Impact</h5></div>
      <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;padding:1rem">
        <div style="background:var(--bg3);border-radius:9px;padding:.85rem;text-align:center">
          <div style="font-size:1.5rem;font-weight:700;color:var(--cyan)"><?= $vostats['accepted']??0 ?></div>
          <div class="text-xs c3">Accepted</div>
        </div>
        <div style="background:var(--bg3);border-radius:9px;padding:.85rem;text-align:center">
          <div style="font-size:1.5rem;font-weight:700;color:var(--green)"><?= $vostats['done']??0 ?></div>
          <div class="text-xs c3">Completed</div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Forms -->
  <div>
    <!-- Update Info -->
    <div class="card mb-4">
      <div class="card-header"><h5 class="card-title"><i class="fas fa-user-edit c2"></i> Personal Information</h5></div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="action" value="update_info">
          <div class="grid g-2 mb-4">
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">Full Name</label>
              <div class="input-group">
                <div class="input-addon"><i class="fas fa-user"></i></div>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
              </div>
            </div>
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">Phone Number</label>
              <div class="input-group">
                <div class="input-addon"><i class="fas fa-phone"></i></div>
                <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']??'') ?>" placeholder="Optional">
              </div>
            </div>
          </div>
          <div class="form-group mb-4">
            <label class="form-label">Email Address</label>
            <div class="input-group">
              <div class="input-addon"><i class="fas fa-envelope"></i></div>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:.5;cursor:not-allowed">
            </div>
            <div style="font-size:.72rem;color:var(--txt3);margin-top:.35rem">Email address cannot be changed</div>
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>
      </div>
    </div>

    <!-- Change Password -->
    <div class="card">
      <div class="card-header"><h5 class="card-title"><i class="fas fa-lock c2"></i> Change Password</h5></div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="action" value="change_password">
          <div class="form-group">
            <label class="form-label">Current Password</label>
            <div class="input-group">
              <div class="input-addon"><i class="fas fa-lock"></i></div>
              <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
            </div>
          </div>
          <div class="grid g-2">
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">New Password</label>
              <div class="input-group">
                <div class="input-addon"><i class="fas fa-key"></i></div>
                <input type="password" name="new_password" class="form-control" placeholder="Min 6 chars" required>
              </div>
            </div>
            <div class="form-group" style="margin-bottom:0">
              <label class="form-label">Confirm New Password</label>
              <div class="input-group">
                <div class="input-addon"><i class="fas fa-key"></i></div>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
              </div>
            </div>
          </div>
          <button type="submit" class="btn btn-warning mt-4"><i class="fas fa-lock"></i> Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
