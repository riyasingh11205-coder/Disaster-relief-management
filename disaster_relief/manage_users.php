<?php
require_once 'db.php';
include 'header.php';
if($_SESSION['user_role']!=='admin'){header('Location: dashboard.php');exit;}

if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
  $did=intval($_GET['delete']);
  if($did!==$_SESSION['user_id']){
    $pdo->prepare("DELETE FROM users WHERE user_id=?")->execute([$did]);
    $_SESSION['success']='User deleted successfully.';
  }
  header('Location: manage_users.php');exit;
}

$search=$_GET['search']??'';
$role_f=$_GET['role']??'';
$where=[];$params=[];
if($search){$where[]="(name LIKE ? OR email LIKE ?)";$params[]="%$search%";$params[]="%$search%";}
if($role_f && in_array($role_f,['victim','volunteer','admin'])){$where[]="role=?";$params[]=$role_f;}
$ws=$where?'WHERE '.implode(' AND ',$where):'';
$stmt=$pdo->prepare("SELECT * FROM users $ws ORDER BY created_at DESC");
$stmt->execute($params);
$users=$stmt->fetchAll();
?>

<a href="admin_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Overview</a>

<div class="page-header">
  <div>
    <h1 class="page-title">Manage Users</h1>
    <p class="page-subtitle">View, search, and manage all registered accounts</p>
  </div>
</div>

<!-- Filters -->
<div class="card mb-6">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:2fr 1fr auto;gap:.75rem;align-items:end">
      <div>
        <label class="form-label">Search Users</label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-search"></i></div>
          <input type="text" name="search" class="form-control" placeholder="Name or email..." value="<?= htmlspecialchars($search) ?>">
        </div>
      </div>
      <div>
        <label class="form-label">Role</label>
        <select name="role" class="form-control" style="border-radius:8px">
          <option value="">All Roles</option>
          <option value="victim" <?= $role_f==='victim'?'selected':'' ?>>Victim</option>
          <option value="volunteer" <?= $role_f==='volunteer'?'selected':'' ?>>Volunteer</option>
          <option value="admin" <?= $role_f==='admin'?'selected':'' ?>>Admin</option>
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="manage_users.php" class="btn btn-secondary"><i class="fas fa-times"></i></a>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-users c2"></i> User Accounts</h5>
    <span class="text-sm c3"><?= count($users) ?> users</span>
  </div>
  <?php if(empty($users)): ?>
    <div class="empty-state"><div class="es-icon"><i class="fas fa-users"></i></div><p>No users found</p></div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>User</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach($users as $u): ?>
            <tr>
              <td class="text-xs c3"><?= $u['user_id'] ?></td>
              <td>
                <div class="flex ai-c gap-2">
                  <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--red),var(--blue));display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:white;flex-shrink:0"><?= strtoupper(substr($u['name'],0,1)) ?></div>
                  <div>
                    <strong><?= htmlspecialchars($u['name']) ?></strong>
                    <?php if($u['user_id']===$_SESSION['user_id']): ?>
                      <span class="badge" style="background:rgba(255,255,255,.07);color:var(--txt3);margin-left:.3rem">You</span>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td class="text-sm"><?= htmlspecialchars($u['email']) ?></td>
              <td class="text-sm c3"><?= htmlspecialchars($u['phone']?:'—') ?></td>
              <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
              <td class="text-xs c3"><?= date('M j, Y',strtotime($u['created_at'])) ?></td>
              <td>
                <?php if($u['user_id']!==$_SESSION['user_id']): ?>
                  <a href="manage_users.php?delete=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete <?= htmlspecialchars($u['name']) ?>? This cannot be undone.')">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                <?php else: ?>
                  <span class="c3 text-sm">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
