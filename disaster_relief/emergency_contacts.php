<?php
require_once 'db.php';
include 'header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Emergency Contacts</h1>
    <p class="page-subtitle">Critical helplines and emergency services — available 24/7</p>
  </div>
</div>

<!-- Critical banner -->
<div class="alert alert-danger mb-6" style="font-size:.9rem">
  <i class="fas fa-exclamation-triangle" style="font-size:1.1rem;flex-shrink:0"></i>
  <div><strong>If you are in immediate danger, call emergency services first.</strong> This platform coordinates supplementary relief — it is not a substitute for 112 or local emergency services.</div>
</div>

<!-- Primary emergency -->
<div class="grid g-3 mb-6">
  <?php
  $primary=[
    ['112','National Emergency','Police / Fire / Ambulance — all emergencies','fa-phone-alt','red'],
    ['108','Ambulance (EMRI)','Emergency medical services across India','fa-ambulance','red'],
    ['101','Fire Department','Fire & rescue emergencies nationwide','fa-fire-extinguisher','orange'],
    ['100','Police','Law enforcement and crime emergencies','fa-shield-alt','blue'],
  ];
  foreach($primary as [$num,$name,$desc,$icon,$clr]):
  ?>
    <div class="card" style="border-color:rgba(229,62,62,.2)">
      <div class="card-body">
        <div class="flex ai-c gap-3 mb-3">
          <div class="stat-icon si-<?= $clr==='orange'?'orange':$clr ?>" style="margin-bottom:0;flex-shrink:0"><i class="fas <?= $icon ?>"></i></div>
          <div>
            <div class="fw-7 c1"><?= $name ?></div>
            <div class="text-xs c3"><?= $desc ?></div>
          </div>
        </div>
        <a href="tel:<?= $num ?>" class="btn btn-danger btn-block btn-lg" style="font-size:1.3rem;font-family:'Syne',sans-serif;letter-spacing:.05em">
          <i class="fas fa-phone"></i> <?= $num ?>
        </a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Disaster-specific -->
<div class="card mb-6">
  <div class="card-header"><h5 class="card-title"><i class="fas fa-life-ring c-red"></i> Disaster & Relief Helplines</h5></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Service</th><th>Number</th><th>Description</th><th>Call</th></tr></thead>
      <tbody>
        <?php
        $services=[
          ['NDRF Helpline','011-24363260','National Disaster Response Force'],
          ['NDMA Helpline','1078','National Disaster Management Authority'],
          ['Flood Control Room (Delhi)','011-23339044','Delhi flood emergency coordination'],
          ['Earthquake Helpline','1092','Seismic disaster response'],
          ['Coast Guard','1554','Maritime & coastal emergencies'],
          ['Railway Emergency','1512','Train accident and railway emergencies'],
          ['Women Helpline','1091','Women in distress — 24/7 support'],
          ['Child Helpline','1098','Childline — children in crisis'],
        ];
        foreach($services as [$name,$num,$desc]):
        ?>
          <tr>
            <td><strong><?= $name ?></strong></td>
            <td style="font-size:1rem;font-weight:700;color:var(--red);font-family:'Syne',sans-serif"><?= $num ?></td>
            <td class="text-sm c2"><?= $desc ?></td>
            <td><a href="tel:<?= str_replace('-','',$num) ?>" class="btn btn-danger btn-sm"><i class="fas fa-phone"></i> Call</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- First aid tips -->
<div class="card">
  <div class="card-header"><h5 class="card-title"><i class="fas fa-first-aid c-green"></i> Quick Safety Tips</h5></div>
  <div class="card-body">
    <div class="grid g-3">
      <?php
      $tips=[
        ['fa-water','Flood Safety','Move to higher ground immediately. Avoid walking in moving water. Do not drive through flooded roads.','green'],
        ['fa-bolt','Earthquake Safety','Drop, Cover, Hold On. Stay away from windows. Do not use elevators. Move to open space after shaking stops.','yellow'],
        ['fa-fire','Fire Safety','Crawl low under smoke. Feel doors before opening. Never use elevators. Meet at a designated assembly point.','red'],
        ['fa-medkit','Basic First Aid','Keep an emergency kit with bandages, antiseptics, torch, and medicines. Know CPR basics.','cyan'],
        ['fa-tint','Water Safety','Use only purified/boiled water during disasters. Avoid flood water — it is contaminated.','blue'],
        ['fa-pills','Medical Emergency','Keep a list of all medications. Stay calm. Call 108 and describe symptoms clearly.','orange'],
      ];
      foreach($tips as [$icon,$title,$text,$clr]):
      ?>
        <div style="background:var(--bg3);border:1px solid var(--border);border-radius:11px;padding:1.2rem">
          <div class="flex ai-c gap-2 mb-2">
            <div class="stat-icon si-<?= $clr ?>" style="width:36px;height:36px;font-size:.85rem;border-radius:8px;margin-bottom:0;flex-shrink:0"><i class="fas <?= $icon ?>"></i></div>
            <div class="fw-7 c1 text-sm"><?= $title ?></div>
          </div>
          <p class="text-sm c3" style="line-height:1.6"><?= $text ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
