<?php
require_once 'db.php';
include 'header.php';
if($_SESSION['user_role']!=='victim'){header('Location: dashboard.php');exit;}
$uid=$_SESSION['user_id'];
$stmt=$pdo->prepare("SELECT r.*,u.name as volunteer_name FROM requests r LEFT JOIN users u ON r.volunteer_id=u.user_id WHERE r.user_id=? ORDER BY r.created_at DESC");
$stmt->execute([$uid]);
$requests=$stmt->fetchAll();
$total=count($requests);
$pending=count(array_filter($requests,fn($r)=>$r['status']==='pending'));
$accepted=count(array_filter($requests,fn($r)=>$r['status']==='accepted'));
$completed=count(array_filter($requests,fn($r)=>$r['status']==='completed'));

$type_icons=['food'=>'fa-utensils','medical'=>'fa-medkit','shelter'=>'fa-home','clothing'=>'fa-tshirt','other'=>'fa-box'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Requests</h1>
    <p class="page-subtitle">Track your active and past help requests</p>
  </div>
  <a href="add_request.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Request</a>
</div>

<!-- Stats -->
<div class="grid g-4 mb-6">
  <div class="stat-card c-blue">
    <div class="stat-icon si-blue"><i class="fas fa-list"></i></div>
    <div class="stat-val"><?= $total ?></div>
    <div class="stat-lbl">Total Requests</div>
  </div>
  <div class="stat-card c-yellow">
    <div class="stat-icon si-yellow"><i class="fas fa-clock"></i></div>
    <div class="stat-val"><?= $pending ?></div>
    <div class="stat-lbl">Pending</div>
  </div>
  <div class="stat-card c-cyan">
    <div class="stat-icon si-cyan"><i class="fas fa-handshake"></i></div>
    <div class="stat-val"><?= $accepted ?></div>
    <div class="stat-lbl">In Progress</div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-icon si-green"><i class="fas fa-check-circle"></i></div>
    <div class="stat-val"><?= $completed ?></div>
    <div class="stat-lbl">Completed</div>
  </div>
</div>

<!-- Active requests highlight -->
<?php $active=array_filter($requests,fn($r)=>$r['status']==='accepted'); ?>
<?php if(!empty($active)): ?>
<div class="card mb-6" style="border-color:rgba(6,182,212,.3)">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-spinner fa-spin c-cyan"></i> Currently Being Helped</h5>
  </div>
  <div class="card-body">
    <div class="grid g-2">
      <?php foreach($active as $r): ?>
        <div class="req-card urg-<?= $r['urgency'] ?>">
          <div class="flex ai-c jc-b mb-3">
            <span class="badge badge-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?> Priority</span>
            <span class="badge badge-accepted">In Progress</span>
          </div>
          <div class="flex ai-c gap-2 mb-2">
            <i class="fas <?= $type_icons[$r['request_type']]??'fa-box' ?> c-cyan"></i>
            <span class="fw-6 capitalize"><?= htmlspecialchars($r['request_type']) ?> Assistance</span>
          </div>
          <div class="text-sm c2 mb-2"><i class="fas fa-map-marker-alt c-red" style="width:16px"></i> <?= htmlspecialchars($r['location']) ?></div>
          <div class="text-sm c2"><i class="fas fa-user-check c-green" style="width:16px"></i> Volunteer: <?= htmlspecialchars($r['volunteer_name']) ?></div>
          <?php if($r['description']): ?>
            <div class="text-sm c3 mt-2" style="border-top:1px solid var(--border);padding-top:.5rem"><?= htmlspecialchars(substr($r['description'],0,120)) ?>...</div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- All Requests Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-history c2"></i> Request History</h5>
    <span class="text-sm c3"><?= $total ?> total</span>
  </div>
  <?php if(empty($requests)): ?>
    <div class="empty-state">
      <div class="es-icon"><i class="fas fa-inbox"></i></div>
      <h4>No requests yet</h4>
      <p>Submit your first help request and volunteers will be notified immediately.</p>
      <a href="add_request.php" class="btn btn-primary"><i class="fas fa-plus"></i> Create Request</a>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th><th>Type</th><th>Location</th><th>Urgency</th><th>Status</th><th>Volunteer</th><th>Submitted</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($requests as $r): ?>
            <tr>
              <td class="c3 text-sm"><?= $r['request_id'] ?></td>
              <td>
                <div class="flex ai-c gap-2">
                  <i class="fas <?= $type_icons[$r['request_type']]??'fa-box' ?> c2"></i>
                  <strong class="capitalize"><?= htmlspecialchars($r['request_type']) ?></strong>
                </div>
              </td>
              <td class="text-sm"><?= htmlspecialchars($r['location']) ?></td>
              <td><span class="badge badge-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
              <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
              <td class="text-sm">
                <?php if($r['volunteer_name']): ?>
                  <span class="c-green fw-6"><i class="fas fa-user-check"></i> <?= htmlspecialchars($r['volunteer_name']) ?></span>
                <?php else: ?>
                  <span class="c3">Awaiting...</span>
                <?php endif; ?>
              </td>
              <td class="text-xs c3"><?= date('M j, Y g:i A',strtotime($r['created_at'])) ?></td>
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
