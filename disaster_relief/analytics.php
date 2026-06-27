<?php
require_once 'db.php';
include 'header.php';
if($_SESSION['user_role']!=='admin'){header('Location: dashboard.php');exit;}

$stmt=$pdo->query("SELECT status,COUNT(*) as c FROM requests GROUP BY status");
$rc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT request_type,COUNT(*) as c FROM requests GROUP BY request_type ORDER BY c DESC");
$tc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT urgency,COUNT(*) as c FROM requests GROUP BY urgency");
$urgc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT DATE_FORMAT(created_at,'%b %d') as day,COUNT(*) as c FROM requests WHERE created_at>=DATE_SUB(NOW(),INTERVAL 14 DAY) GROUP BY DATE(created_at) ORDER BY created_at");
$daily=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt=$pdo->query("SELECT role,COUNT(*) as c FROM users GROUP BY role");
$uc=$stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$total_r=array_sum($rc);
$completion_rate=$total_r>0?round(($rc['completed']??0)/$total_r*100):0;
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Analytics</h1>
    <p class="page-subtitle">System-wide data insights and performance metrics</p>
  </div>
  <a href="admin_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Overview</a>
</div>

<!-- KPI row -->
<div class="grid g-4 mb-6">
  <div class="stat-card c-blue">
    <div class="stat-icon si-blue"><i class="fas fa-clipboard-list"></i></div>
    <div class="stat-val"><?= $total_r ?></div>
    <div class="stat-lbl">Total Requests</div>
  </div>
  <div class="stat-card c-green">
    <div class="stat-icon si-green"><i class="fas fa-percentage"></i></div>
    <div class="stat-val"><?= $completion_rate ?>%</div>
    <div class="stat-lbl">Completion Rate</div>
  </div>
  <div class="stat-card c-yellow">
    <div class="stat-icon si-yellow"><i class="fas fa-clock"></i></div>
    <div class="stat-val"><?= $rc['pending']??0 ?></div>
    <div class="stat-lbl">Still Pending</div>
  </div>
  <div class="stat-card c-red">
    <div class="stat-icon si-red"><i class="fas fa-exclamation-triangle"></i></div>
    <div class="stat-val"><?= $urgc['critical']??0 ?></div>
    <div class="stat-lbl">Critical Requests</div>
  </div>
</div>

<div class="grid g-2 mb-6" style="grid-template-columns:1fr 1fr">

  <!-- Status donut -->
  <div class="card">
    <div class="card-header"><h5 class="card-title"><i class="fas fa-chart-pie c2"></i> Request Status</h5></div>
    <div class="card-body tc">
      <canvas id="statusChart" width="220" height="220" style="max-width:220px;margin:0 auto .75rem"></canvas>
      <div id="statusLegend" style="display:flex;flex-direction:column;gap:.5rem;margin-top:1rem"></div>
    </div>
  </div>

  <!-- Type bar -->
  <div class="card">
    <div class="card-header"><h5 class="card-title"><i class="fas fa-chart-bar c2"></i> Request Types</h5></div>
    <div class="card-body">
      <?php
      $type_colors_map=['food'=>'#f59e0b','medical'=>'#e53e3e','shelter'=>'#06b6d4','clothing'=>'#3b82f6','other'=>'#64748b'];
      $type_icons_map=['food'=>'fa-utensils','medical'=>'fa-medkit','shelter'=>'fa-home','clothing'=>'fa-tshirt','other'=>'fa-box'];
      $max_t=max(array_values($tc)+[0]);
      foreach($tc as $type=>$cnt): $pct=$max_t>0?round($cnt/$max_t*100):0; ?>
        <div style="margin-bottom:1rem">
          <div class="flex ai-c jc-b mb-1">
            <div class="flex ai-c gap-2 text-sm fw-6 c1">
              <i class="fas <?= $type_icons_map[$type]??'fa-box' ?>" style="color:<?= $type_colors_map[$type]??'#8496b0' ?>"></i>
              <?= ucfirst($type) ?>
            </div>
            <span class="text-sm fw-6" style="color:<?= $type_colors_map[$type]??'#8496b0' ?>"><?= $cnt ?></span>
          </div>
          <div style="height:6px;background:var(--bg3);border-radius:3px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= $type_colors_map[$type]??'#8496b0' ?>;border-radius:3px;transition:width 1s ease"></div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if(empty($tc)): ?><p class="c3 text-sm tc">No data yet</p><?php endif; ?>
    </div>
  </div>

</div>

<div class="grid g-2 mb-6" style="grid-template-columns:2fr 1fr">

  <!-- Daily trend -->
  <div class="card">
    <div class="card-header"><h5 class="card-title"><i class="fas fa-chart-line c2"></i> Requests – Last 14 Days</h5></div>
    <div class="card-body">
      <canvas id="trendChart" height="140"></canvas>
    </div>
  </div>

  <!-- Urgency breakdown -->
  <div class="card">
    <div class="card-header"><h5 class="card-title"><i class="fas fa-fire c2"></i> Urgency Breakdown</h5></div>
    <div class="card-body">
      <?php
      $urg_cfg=['critical'=>['var(--red)','Critical'],'high'=>['var(--orange)','High'],'medium'=>['var(--yellow)','Medium'],'low'=>['var(--green)','Low']];
      foreach($urg_cfg as $u=>[$color,$label]):
        $cnt=$urgc[$u]??0;
        $pct=$total_r>0?round($cnt/$total_r*100):0;
      ?>
        <div class="flex ai-c jc-b mb-1" style="margin-top:.9rem">
          <span class="badge badge-<?= $u ?>"><?= $label ?></span>
          <span class="text-sm fw-6 c1"><?= $cnt ?> <span class="c3">(<?= $pct ?>%)</span></span>
        </div>
        <div style="height:5px;background:var(--bg3);border-radius:3px;overflow:hidden">
          <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:3px"></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<!-- User distribution -->
<div class="card">
  <div class="card-header"><h5 class="card-title"><i class="fas fa-users c2"></i> User Distribution</h5></div>
  <div class="card-body" style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;text-align:center">
    <?php
    $role_cfg=['victim'=>['var(--red)','fa-user-injured','Victims'],'volunteer'=>['var(--green)','fa-hand-holding-heart','Volunteers'],'admin'=>['var(--blue)','fa-shield-alt','Admins']];
    foreach($role_cfg as $role=>[$color,$icon,$label]):
      $cnt=$uc[$role]??0;$pct=array_sum($uc)>0?round($cnt/array_sum($uc)*100):0;
    ?>
      <div>
        <div style="width:60px;height:60px;border-radius:50%;background:<?= $color ?>22;border:2px solid <?= $color ?>;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin:0 auto .75rem;color:<?= $color ?>"><i class="fas <?= $icon ?>"></i></div>
        <div style="font-size:1.6rem;font-weight:700;color:var(--txt1)"><?= $cnt ?></div>
        <div class="text-sm c3"><?= $label ?></div>
        <div class="text-xs c3 mt-1"><?= $pct ?>% of users</div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
Chart.defaults.color='#8496b0';
Chart.defaults.borderColor='rgba(29,43,66,.5)';
Chart.defaults.font.family="'Outfit',sans-serif";

// Status donut
const statusData={
  labels:['Pending','Accepted','Completed','Cancelled'],
  datasets:[{
    data:[<?= $rc['pending']??0 ?>,<?= $rc['accepted']??0 ?>,<?= $rc['completed']??0 ?>,<?= $rc['cancelled']??0 ?>],
    backgroundColor:['rgba(245,158,11,.7)','rgba(6,182,212,.7)','rgba(16,185,129,.7)','rgba(100,116,139,.5)'],
    borderColor:['#f59e0b','#06b6d4','#10b981','#64748b'],
    borderWidth:1.5,hoverOffset:6
  }]
};
const sc=new Chart(document.getElementById('statusChart'),{
  type:'doughnut',
  data:statusData,
  options:{plugins:{legend:{display:false}},cutout:'68%',maintainAspectRatio:true}
});
// Legend
const colors=['#f59e0b','#06b6d4','#10b981','#64748b'];
['Pending','Accepted','Completed','Cancelled'].forEach((l,i)=>{
  const v=statusData.datasets[0].data[i];
  const el=document.createElement('div');
  el.style='display:flex;align-items:center;gap:.5rem;justify-content:space-between;font-size:.8rem';
  el.innerHTML=`<div style="display:flex;align-items:center;gap:.5rem"><span style="width:10px;height:10px;border-radius:50%;background:${colors[i]};flex-shrink:0"></span>${l}</div><strong style="color:var(--txt1)">${v}</strong>`;
  document.getElementById('statusLegend').appendChild(el);
});

// Trend chart
const days=<?= json_encode(array_keys($daily)) ?>;
const counts=<?= json_encode(array_values($daily)) ?>;
new Chart(document.getElementById('trendChart'),{
  type:'line',
  data:{
    labels:days,
    datasets:[{
      label:'Requests',
      data:counts,
      borderColor:'#e53e3e',
      backgroundColor:'rgba(229,62,62,.08)',
      fill:true,
      tension:.4,
      pointBackgroundColor:'#e53e3e',
      pointRadius:4,
      pointHoverRadius:6,
      borderWidth:2
    }]
  },
  options:{
    responsive:true,maintainAspectRatio:true,
    plugins:{legend:{display:false}},
    scales:{
      x:{grid:{color:'rgba(29,43,66,.4)'},ticks:{font:{size:10}}},
      y:{grid:{color:'rgba(29,43,66,.4)'},ticks:{stepSize:1,font:{size:10}},beginAtZero:true}
    }
  }
});
</script>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
