<?php
require_once 'db.php';
include 'header.php';
if($_SESSION['user_role']!=='volunteer'){header('Location: dashboard.php');exit;}
$vid=$_SESSION['user_id'];

$stmt=$pdo->prepare("SELECT r.*,u.name as victim_name,u.phone as victim_phone FROM requests r JOIN users u ON r.user_id=u.user_id WHERE r.status='pending' ORDER BY CASE r.urgency WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 END,r.created_at ASC");
$stmt->execute();
$pending=$stmt->fetchAll();

$stmt=$pdo->prepare("SELECT r.*,u.name as victim_name,u.phone as victim_phone FROM requests r JOIN users u ON r.user_id=u.user_id WHERE r.volunteer_id=? AND r.status IN ('accepted','completed') ORDER BY r.updated_at DESC");
$stmt->execute([$vid]);
$my_tasks=$stmt->fetchAll();

$my_active=array_filter($my_tasks,fn($r)=>$r['status']==='accepted');
$my_done=array_filter($my_tasks,fn($r)=>$r['status']==='completed');

$type_icons=['food'=>'fa-utensils','medical'=>'fa-medkit','shelter'=>'fa-home','clothing'=>'fa-tshirt','other'=>'fa-box'];
$type_colors=['food'=>'c-yellow','medical'=>'c-red','shelter'=>'c-cyan','clothing'=>'c-blue','other'=>'c2'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Volunteer Dashboard</h1>
    <p class="page-subtitle">Help those in need — accept requests and track your missions</p>
  </div>
</div>

<!-- Stats -->
<div class="grid g-3 mb-6">
  <div class="stat-card c-yellow">
    <div class="stat-icon si-yellow"><i class="fas fa-clock"></i></div>
    <div class="stat-val"><?= count($pending) ?></div>
    <div class="stat-lbl">Awaiting Help</div>
  </div>
  <div class="stat-card c-cyan">
    <div class="stat-icon si-cyan"><i class="fas fa-tasks"></i></div>
    <div class="stat-val"><?= count($my_active) ?></div>
    <div class="stat-lbl">My Active Missions</div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-icon si-green"><i class="fas fa-medal"></i></div>
    <div class="stat-val"><?= count($my_done) ?></div>
    <div class="stat-lbl">Completed</div>
  </div>
</div>

<!-- Active Missions -->
<?php if(!empty($my_active)): ?>
<div class="card mb-6" style="border-color:rgba(6,182,212,.3)">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-tasks c-cyan"></i> My Active Missions</h5>
    <span class="badge badge-accepted"><?= count($my_active) ?> active</span>
  </div>
  <div class="card-body">
    <div class="grid g-2">
      <?php foreach($my_active as $t): ?>
        <div class="req-card urg-<?= $t['urgency'] ?>">
          <div class="flex ai-c jc-b mb-3">
            <span class="badge badge-<?= $t['urgency'] ?>"><?= ucfirst($t['urgency']) ?></span>
            <span class="text-xs c3"><?= date('M j, g:i A',strtotime($t['updated_at'])) ?></span>
          </div>
          <div class="flex ai-c gap-2 mb-2 fw-6">
            <i class="fas <?= $type_icons[$t['request_type']] ?> <?= $type_colors[$t['request_type']] ?>"></i>
            <span class="capitalize"><?= htmlspecialchars($t['request_type']) ?> Assistance</span>
          </div>
          <div class="text-sm c2 mb-1"><i class="fas fa-map-marker-alt c-red" style="width:16px"></i> <?= htmlspecialchars($t['location']) ?></div>
          <div class="text-sm c2 mb-1"><i class="fas fa-user" style="width:16px"></i> <?= htmlspecialchars($t['victim_name']) ?></div>
          <?php if($t['victim_phone']): ?>
            <div class="text-sm c2 mb-2"><i class="fas fa-phone c-green" style="width:16px"></i> <a href="tel:<?= htmlspecialchars($t['victim_phone']) ?>" style="color:var(--green)"><?= htmlspecialchars($t['victim_phone']) ?></a></div>
          <?php endif; ?>
          <?php if($t['description']): ?>
            <div class="text-xs c3 mb-3" style="border-top:1px solid var(--border);padding-top:.5rem"><?= htmlspecialchars(substr($t['description'],0,100)) ?>...</div>
          <?php endif; ?>
          <a href="complete_request.php?id=<?= $t['request_id'] ?>" class="btn btn-success btn-block" onclick="return confirm('Mark this request as completed?')">
            <i class="fas fa-check-circle"></i> Mark as Completed
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Available Requests -->
<div class="card mb-6">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-hand-paper c-yellow"></i> Available Requests</h5>
    <?php if(count($pending)>0): ?>
      <span class="badge badge-pending"><?= count($pending) ?> pending</span>
    <?php endif; ?>
  </div>
  <?php if(empty($pending)): ?>
    <div class="empty-state">
      <div class="es-icon"><i class="fas fa-check-circle" style="color:var(--green)"></i></div>
      <h4>All caught up!</h4>
      <p>No pending requests at the moment. Check back soon.</p>
    </div>
  <?php else: ?>
    <div class="card-body">
      <div class="grid g-3">
        <?php foreach($pending as $r): ?>
          <div class="req-card urg-<?= $r['urgency'] ?>">
            <div class="flex ai-c jc-b mb-3">
              <span class="badge badge-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?> Priority</span>
              <span class="text-xs c3"><?= date('M j, g:i A',strtotime($r['created_at'])) ?></span>
            </div>

            <?php if($r['urgency']==='critical'): ?>
              <div style="background:rgba(229,62,62,.1);border:1px solid rgba(229,62,62,.2);border-radius:7px;padding:.4rem .7rem;margin-bottom:.75rem;font-size:.72rem;color:#fca5a5;display:flex;align-items:center;gap:.4rem">
                <i class="fas fa-exclamation-triangle"></i> CRITICAL — Immediate response needed
              </div>
            <?php endif; ?>

            <div class="flex ai-c gap-2 mb-2 fw-6">
              <i class="fas <?= $type_icons[$r['request_type']] ?> <?= $type_colors[$r['request_type']] ?>"></i>
              <span class="capitalize"><?= htmlspecialchars($r['request_type']) ?> Assistance</span>
            </div>
            <div class="text-sm c2 mb-1"><i class="fas fa-map-marker-alt c-red" style="width:16px"></i> <?= htmlspecialchars($r['location']) ?></div>
            <div class="text-sm c2 mb-2"><i class="fas fa-user" style="width:16px"></i> <?= htmlspecialchars($r['victim_name']) ?></div>
            <?php if($r['description']): ?>
              <div class="text-xs c3 mb-3"><?= htmlspecialchars(substr($r['description'],0,90)) ?><?= strlen($r['description'])>90?'...':'' ?></div>
            <?php endif; ?>

            <a href="accept_request.php?id=<?= $r['request_id'] ?>" class="btn btn-primary btn-block" onclick="return confirm('Accept this request? You will be responsible for helping this person.')">
              <i class="fas fa-hand-holding-heart"></i> Accept Request
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Recent completions -->
<?php if(!empty($my_done)): ?>
<div class="card">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-trophy c-yellow"></i> Completed Missions</h5>
    <span class="badge badge-completed"><?= count($my_done) ?> completed</span>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Type</th><th>Location</th><th>Victim</th><th>Urgency</th><th>Completed</th></tr></thead>
      <tbody>
        <?php foreach(array_slice($my_done,0,10) as $t): ?>
          <tr>
            <td><div class="flex ai-c gap-2"><i class="fas <?= $type_icons[$t['request_type']] ?> c2"></i><strong class="capitalize"><?= htmlspecialchars($t['request_type']) ?></strong></div></td>
            <td class="text-sm"><?= htmlspecialchars($t['location']) ?></td>
            <td class="text-sm"><?= htmlspecialchars($t['victim_name']) ?></td>
            <td><span class="badge badge-<?= $t['urgency'] ?>"><?= ucfirst($t['urgency']) ?></span></td>
            <td class="text-xs c3"><?= date('M j, Y',strtotime($t['updated_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
