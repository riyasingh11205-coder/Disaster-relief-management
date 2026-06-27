<?php
session_start();
require_once 'db.php';

// ✅ CHECK BEFORE ANY OUTPUT
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// ✅ NOW include header
include 'header.php';

$status_f = $_GET['status'] ?? '';
$type_f = $_GET['type'] ?? '';
$urgency_f = $_GET['urgency'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];

if ($status_f && in_array($status_f, ['pending','accepted','completed','cancelled'])) {
    $where[] = "r.status=?";
    $params[] = $status_f;
}

if ($type_f && in_array($type_f, ['food','medical','shelter','clothing','other'])) {
    $where[] = "r.request_type=?";
    $params[] = $type_f;
}

if ($urgency_f && in_array($urgency_f, ['low','medium','high','critical'])) {
    $where[] = "r.urgency=?";
    $params[] = $urgency_f;
}

if ($search) {
    $where[] = "(u.name LIKE ? OR r.location LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$ws = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("
    SELECT r.*, 
           u.name as victim_name,
           u.phone as victim_phone,
           v.name as volunteer_name 
    FROM requests r 
    JOIN users u ON r.user_id = u.user_id 
    LEFT JOIN users v ON r.volunteer_id = v.user_id 
    $ws 
    ORDER BY 
        CASE r.urgency 
            WHEN 'critical' THEN 1 
            WHEN 'high' THEN 2 
            WHEN 'medium' THEN 3 
            WHEN 'low' THEN 4 
        END,
        r.created_at DESC
");

$stmt->execute($params);
$requests = $stmt->fetchAll();
$total = count($requests);

$type_icons = [
    'food'=>'fa-utensils',
    'medical'=>'fa-medkit',
    'shelter'=>'fa-home',
    'clothing'=>'fa-tshirt',
    'other'=>'fa-box'
];
?>
<a href="admin_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Overview</a>

<div class="page-header">
  <div>
    <h1 class="page-title">All Requests</h1>
    <p class="page-subtitle">Monitor and filter all relief requests across the system</p>
  </div>
</div>

<!-- Filters -->
<div class="card mb-6">
  <div class="card-body">
    <form method="GET" style="display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr auto;gap:.75rem;align-items:end">
      <div>
        <label class="form-label">Search</label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-search"></i></div>
          <input type="text" name="search" class="form-control" placeholder="Victim name or location..." value="<?= htmlspecialchars($search) ?>">
        </div>
      </div>
      <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-control" style="border-radius:8px">
          <option value="">All Statuses</option>
          <option value="pending" <?= $status_f==='pending'?'selected':'' ?>>Pending</option>
          <option value="accepted" <?= $status_f==='accepted'?'selected':'' ?>>Accepted</option>
          <option value="completed" <?= $status_f==='completed'?'selected':'' ?>>Completed</option>
        </select>
      </div>
      <div>
        <label class="form-label">Type</label>
        <select name="type" class="form-control" style="border-radius:8px">
          <option value="">All Types</option>
          <?php foreach(['food','medical','shelter','clothing','other'] as $t): ?>
            <option value="<?= $t ?>" <?= $type_f===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="form-label">Urgency</label>
        <select name="urgency" class="form-control" style="border-radius:8px">
          <option value="">All Levels</option>
          <?php foreach(['critical','high','medium','low'] as $u): ?>
            <option value="<?= $u ?>" <?= $urgency_f===$u?'selected':'' ?>><?= ucfirst($u) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="manage_requests.php" class="btn btn-secondary"><i class="fas fa-times"></i></a>
      </div>
    </form>
  </div>
</div>

<!-- Results -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title"><i class="fas fa-list c2"></i> Results</h5>
    <span class="text-sm c3"><?= $total ?> request<?= $total!==1?'s':'' ?> found</span>
  </div>
  <?php if(empty($requests)): ?>
    <div class="empty-state">
      <div class="es-icon"><i class="fas fa-search"></i></div>
      <h4>No requests found</h4>
      <p>Try adjusting your filters or search terms.</p>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Victim</th><th>Type</th><th>Location</th><th>Urgency</th><th>Status</th><th>Volunteer</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach($requests as $r): ?>
            <tr>
              <td class="text-xs c3"><?= $r['request_id'] ?></td>
              <td>
                <strong><?= htmlspecialchars($r['victim_name']) ?></strong>
                <?php if($r['victim_phone']): ?><div class="text-xs c3"><?= htmlspecialchars($r['victim_phone']) ?></div><?php endif; ?>
              </td>
              <td><div class="flex ai-c gap-2"><i class="fas <?= $type_icons[$r['request_type']]??'fa-box' ?> c2"></i><span class="capitalize text-sm"><?= htmlspecialchars($r['request_type']) ?></span></div></td>
              <td class="text-sm" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($r['location']) ?></td>
              <td><span class="badge badge-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
              <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
              <td class="text-sm">
                <?php if($r['volunteer_name']): ?>
                  <span class="c-green"><i class="fas fa-user-check"></i> <?= htmlspecialchars($r['volunteer_name']) ?></span>
                <?php else: ?>
                  <span class="c3">—</span>
                <?php endif; ?>
              </td>
              <td class="text-xs c3"><?= date('M j Y\ng:i A',strtotime($r['created_at'])) ?></td>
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
