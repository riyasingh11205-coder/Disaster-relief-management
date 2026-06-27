<?php
require_once 'db.php';
include 'header.php';
if($_SESSION['user_role']!=='victim'){header('Location: dashboard.php');exit;}
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $type=$_POST['request_type']??'';
  $location=trim($_POST['location']??'');
  $description=trim($_POST['description']??'');
  $urgency=$_POST['urgency']??'medium';
  $valid_types=['food','medical','shelter','clothing','other'];
  $valid_urgency=['low','medium','high','critical'];
  if(!in_array($type,$valid_types)){$error='Please select a request type.';}
  elseif(empty($location)){$error='Please enter your location.';}
  elseif(!in_array($urgency,$valid_urgency)){$error='Please select an urgency level.';}
  else{
    $stmt=$pdo->prepare("INSERT INTO requests (user_id,request_type,location,description,urgency,status) VALUES (?,?,?,?,?,'pending')");
    if($stmt->execute([$_SESSION['user_id'],$type,$location,$description,$urgency])){
      $success='Your request has been submitted! Volunteers will be notified immediately.';
    } else {
      $error='Failed to submit request. Please try again.';
    }
  }
}
?>

<a href="victim_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to My Requests</a>

<div class="page-header">
  <div>
    <h1 class="page-title">New Help Request</h1>
    <p class="page-subtitle">Describe what you need — volunteers will be notified immediately</p>
  </div>
</div>

<?php if($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($success): ?>
  <div class="alert alert-success">
    <div>
      <div style="font-weight:700;margin-bottom:.25rem"><i class="fas fa-check-circle"></i> Request Submitted!</div>
      <?= htmlspecialchars($success) ?> <a href="victim_dashboard.php">View your requests →</a>
    </div>
  </div>
<?php endif; ?>

<div class="card" style="max-width:680px">
  <div class="card-body">
    <form method="POST">

      <!-- Type -->
      <div class="form-group">
        <label class="form-label">What do you need? <span style="color:var(--red)">*</span></label>
        <div class="type-grid">
          <?php
          $types=['food'=>['fa-utensils','Food'],'medical'=>['fa-medkit','Medical'],'shelter'=>['fa-home','Shelter'],'clothing'=>['fa-tshirt','Clothing'],'other'=>['fa-box','Other']];
          foreach($types as $key=>[$icon,$label]):
          ?>
            <label class="radio-option">
              <input type="radio" name="request_type" value="<?= $key ?>" <?= (($_POST['request_type']??'')===$key)?'checked':'' ?>>
              <div class="radio-card"><i class="fas <?= $icon ?>"></i><?= $label ?></div>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Urgency -->
      <div class="form-group">
        <label class="form-label">Urgency Level <span style="color:var(--red)">*</span></label>
        <div class="urgency-grid">
          <?php
          $urgencies=[
            'low'=>['fa-circle','Low','low'],
            'medium'=>['fa-circle','Medium','medium'],
            'high'=>['fa-arrow-up','High','high'],
            'critical'=>['fa-exclamation-triangle','Critical','critical']
          ];
          foreach($urgencies as $key=>[$icon,$label,$cls]):
          ?>
            <label class="radio-option">
              <input type="radio" name="urgency" value="<?= $key ?>" <?= (($_POST['urgency']??'medium')===$key)?'checked':'' ?>>
              <div class="urgency-card <?= $cls ?>"><i class="fas <?= $icon ?>"></i><?= $label ?></div>
            </label>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:.5rem;font-size:.72rem;color:var(--txt3)">
          <strong style="color:var(--red)">Critical</strong> = Life threatening &nbsp;|&nbsp;
          <strong style="color:var(--orange)">High</strong> = Urgent &nbsp;|&nbsp;
          <strong style="color:var(--yellow)">Medium</strong> = Important &nbsp;|&nbsp;
          <strong style="color:var(--green)">Low</strong> = Can wait
        </div>
      </div>

      <!-- Location -->
      <div class="form-group">
        <label class="form-label">Your Location <span style="color:var(--red)">*</span></label>
        <div class="input-group">
          <div class="input-addon"><i class="fas fa-map-marker-alt"></i></div>
          <input type="text" name="location" class="form-control" placeholder="Street address, landmark, area, city..." required value="<?= htmlspecialchars($_POST['location']??'') ?>">
        </div>
        <div style="font-size:.72rem;color:var(--txt3);margin-top:.35rem">Be as specific as possible — this helps volunteers find you faster</div>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label class="form-label">Additional Details</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Describe your situation in more detail...&#10;E.g. number of people, specific needs, any medical conditions, access instructions..."><?= htmlspecialchars($_POST['description']??'') ?></textarea>
        <div style="font-size:.72rem;color:var(--txt3);margin-top:.35rem">Optional but very helpful for volunteers</div>
      </div>

      <!-- Submit -->
      <div class="flex gap-3">
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="fas fa-paper-plane"></i> Submit Request
        </button>
        <a href="victim_dashboard.php" class="btn btn-secondary btn-lg">Cancel</a>
      </div>

    </form>
  </div>
</div>

</div><!-- end main-content -->
</div><!-- end page-wrapper -->
</body>
</html>
