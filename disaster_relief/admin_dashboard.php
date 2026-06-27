<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

include 'header.php';

$stmt=$pdo->query("SELECT role,COUNT(*) as c FROM users GROUP BY role");
$uc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT status,COUNT(*) as c FROM requests GROUP BY status");
$rc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT request_type,COUNT(*) as c FROM requests GROUP BY request_type ORDER BY c DESC");
$tc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT urgency,COUNT(*) as c FROM requests GROUP BY urgency ORDER BY c DESC");
$urgc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT r.*,u.name as victim_name,v.name as volunteer_name FROM requests r JOIN users u ON r.user_id=u.user_id LEFT JOIN users v ON r.volunteer_id=v.user_id ORDER BY r.created_at DESC LIMIT 8");
$recent=$stmt->fetchAll();

// Recent volunteers activity
$stmt=$pdo->query("SELECT u.name,COUNT(r.request_id) as done FROM users u JOIN requests r ON r.volunteer_id=u.user_id WHERE r.status='completed' GROUP BY u.user_id ORDER BY done DESC LIMIT 5");
$top_vols=$stmt->fetchAll();

$type_icons=['food'=>'fa-utensils','medical'=>'fa-medkit','shelter'=>'fa-home','clothing'=>'fa-tshirt','other'=>'fa-box'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Command Overview</h1>
    <p class="page-subtitle">Real-time system status — <?= date('l, F j Y') ?></p>
  </div>
  <div class="flex gap-2">
    <a href="manage_requests.php" class="btn btn-secondary"><i class="fas fa-tasks"></i> All Requests</a>
    <a href="analytics.php" class="btn btn-primary"><i class="fas fa-chart-pie"></i> Analytics</a>
  </div>
</div>

<!-- User stats -->
<div class="grid g-4 mb-6">
  <div class="stat-card c-blue">
    <div class="stat-icon si-blue"><i class="fas fa-users"></i></div>
    <div class="stat-val"><?= array_sum($uc) ?></div>
    <div class="stat-lbl">Total Users</div>
  </div>
  <div class="stat-card c-red">
    <div class="stat-icon si-red"><i class="fas fa-user-injured"></i></div>
    <div class="stat-val"><?= $uc['victim']??0 ?></div>
    <div class="stat-lbl">Registered Victims</div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-icon si-green"><i class="fas fa-hand-holding-heart"></i></div>
    <div class="stat-val"><?= $uc['volunteer']??0 ?></div>
    <div class="stat-lbl">Active Volunteers</div>
  </div>
  <div class="stat-card c-cyan">
    <div class="stat-icon si-cyan"><i class="fas fa-clipboard-list"></i></div>
    <div class="stat-val"><?= array_sum($rc) ?></div>
    <div class="stat-lbl">Total Requests</div>
  </div>
</div>

<!-- Request pipeline -->
<div class="grid g-3 mb-6">
  <div class="stat-card c-yellow">
    <div class="flex ai-c jc-b mb-3">
      <div class="stat-icon si-yellow" style="margin-bottom:0"><i class="fas fa-hourglass-half"></i></div>
      <div class="badge badge-pending">Needs Attention</div>
    </div>
    <div class="stat-val"><?= $rc['pending']??0 ?></div>
    <div class="stat-lbl">Pending Requests</div>
  </div>
  <div class="stat-card c-cyan">
    <div class="flex ai-c jc-b mb-3">
      <div class="stat-icon si-cyan" style="margin-bottom:0"><i class="fas fa-spinner"></i></div>
      <div class="badge badge-accepted">In Progress</div>
    </div>
    <div class="stat-val"><?= $rc['accepted']??0 ?></div>
    <div class="stat-lbl">Accepted / In Progress</div>
  </div>
  <div class="stat-card c-green">
    <div class="flex ai-c jc-b mb-3">
      <div class="stat-icon si-green" style="margin-bottom:0"><i class="fas fa-check-circle"></i></div>
      <div class="badge badge-completed">Done</div>
    </div>
    <div class="stat-val"><?= $rc['completed']??0 ?></div>
    <div class="stat-lbl">Completed Requests</div>
  </div>
</div>

<!-- Quick Actions -->
<div class="grid g-2 mb-6">
  <a href="manage_users.php" class="card" style="text-decoration:none;transition:border-color .2s,transform .2s" onmouseover="this.style.borderColor='var(--borderL)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
    <div class="card-body flex ai-c gap-3">
      <div class="stat-icon si-blue" style="margin-bottom:0;flex-shrink:0"><i class="fas fa-users-cog"></i></div>
      <div style="flex:1">
        <div class="fw-6 c1">Manage Users</div>
        <div class="text-sm c3">View, search, and remove user accounts</div>
      </div>
      <i class="fas fa-chevron-right c3"></i>
    </div>
  </a>
  <a href="manage_requests.php" class="card" style="text-decoration:none;transition:border-color .2s,transform .2s" onmouseover="this.style.borderColor='var(--borderL)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
    <div class="card-body flex ai-c gap-3">
      <div class="stat-icon si-red" style="margin-bottom:0;flex-shrink:0"><i class="fas fa-clipboard-list"></i></div>
      <div style="flex:1">
        <div class="fw-6 c1">Manage Requests</div>
        <div class="text-sm c3">Monitor all relief requests with filters</div>
      </div>
      <i class="fas fa-chevron-right c3"></i>
    </div>
  </a>
  <a href="analytics.php" class="card" style="text-decoration:none;transition:border-color .2s,transform .2s" onmouseover="this.style.borderColor='var(--borderL)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
    <div class="card-body flex ai-c gap-3">
      <div class="stat-icon si-cyan" style="margin-bottom:0;flex-shrink:0"><i class="fas fa-chart-bar"></i></div>
      <div style="flex:1">
        <div class="fw-6 c1">Analytics</div>
        <div class="text-sm c3">Visual charts and data insights</div>
      </div>
      <i class="fas fa-chevron-right c3"></i>
    </div>
  </a>
  <a href="profile.php" class="card" style="text-decoration:none;transition:border-color .2s,transform .2s" onmouseover="this.style.borderColor='var(--borderL)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
    <div class="card-body flex ai-c gap-3">
      <div class="stat-icon si-green" style="margin-bottom:0;flex-shrink:0"><i class="fas fa-user-circle"></i></div>
      <div style="flex:1">
        <div class="fw-6 c1">My Profile</div>
        <div class="text-sm c3">Update your admin account details</div>
      </div>
      <i class="fas fa-chevron-right c3"></i>
    </div>
  </a>
</div>

<div class="grid g-2 mb-6" style="grid-template-columns:2fr 1fr">
  <!-- Recent Requests -->
  <div class="card">
    <div class="card-header">
      <h5 class="card-title"><i class="fas fa-history c2"></i> Recent Requests</h5>
      <a href="manage_requests.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <?php if(empty($recent)): ?>
      <div class="empty-state"><div class="es-icon"><i class="fas fa-inbox"></i></div><p>No requests yet</p></div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Victim</th><th>Type</th><th>Urgency</th><th>Status</th><th>Volunteer</th></tr></thead>
          <tbody>
            <?php foreach($recent as $r): ?>
              <tr>
                <td class="text-xs c3"><?= $r['request_id'] ?></td>
                <td><strong><?= htmlspecialchars($r['victim_name']) ?></strong></td>
                <td><div class="flex ai-c gap-2"><i class="fas <?= $type_icons[$r['request_type']]??'fa-box' ?> c2 text-sm"></i><span class="capitalize text-sm"><?= htmlspecialchars($r['request_type']) ?></span></div></td>
                <td><span class="badge badge-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
                <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                <td class="text-sm"><?= $r['volunteer_name'] ? htmlspecialchars($r['volunteer_name']) : '<span class="c3">—</span>' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Top Volunteers -->
  <div class="card">
    <div class="card-header">
      <h5 class="card-title"><i class="fas fa-trophy c-yellow"></i> Top Volunteers</h5>
    </div>
    <div class="card-body">
      <?php if(empty($top_vols)): ?>
        <div class="tc c3 text-sm" style="padding:2rem">No completions yet</div>
      <?php else: ?>
        <?php foreach($top_vols as $i=>$v): ?>
          <div class="flex ai-c gap-3 mb-3">
            <div style="width:26px;height:26px;border-radius:50%;background:<?= $i===0?'var(--yellow)':($i===1?'rgba(255,255,255,.1)':'rgba(255,255,255,.06)') ?>;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;color:<?= $i===0?'#06090f':'var(--txt3)' ?>;flex-shrink:0"><?= $i+1 ?></div>
            <div style="flex:1">
              <div class="text-sm fw-6 c1"><?= htmlspecialchars($v['name']) ?></div>
              <div class="text-xs c3"><?= $v['done'] ?> completed</div>
            </div>
            <div style="font-size:.75rem;font-weight:700;color:var(--green)"><?= $v['done'] ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
