<?php
require_once __DIR__ . '/config.php';
// Demo-only gate. Set ADMIN_PASSWORD in the server environment before deployment.
$adminPassword=getenv('ADMIN_PASSWORD')?:'change-this-demo-password';
if(isset($_POST['password'])){if(hash_equals($adminPassword,(string)$_POST['password']))$_SESSION['admin']=true;}
if(isset($_GET['logout'])){unset($_SESSION['admin']);header('Location: admin.php');exit;}
if(empty($_SESSION['admin'])): ?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"><title>Admin login</title></head><body><main class="narrow"><h1>Admin login</h1><form method="post"><label>Admin password<input type="password" name="password" required></label><button>Sign in</button></form><p class="note">Demo password is change-this-demo-password unless ADMIN_PASSWORD is configured. Change it before use.</p></main></body></html>
<?php exit; endif;
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['title'])){
 $title=trim($_POST['title']??'');$company=trim($_POST['company']??'');$location=trim($_POST['location']??'');$type=trim($_POST['job_type']??'Full-time');$description=trim($_POST['description']??'');
 if($title&&$company&&$location&&$description){$s=$pdo->prepare("INSERT INTO jobs(title,company,location,job_type,description) VALUES(?,?,?,?,?)");$s->execute([$title,$company,$location,$type,$description]);header('Location: admin.php?posted=1');exit;}else $error='Please complete all fields.';
}
$jobs=$pdo->query("SELECT * FROM jobs ORDER BY created_at DESC")->fetchAll();
$applications=$pdo->query("SELECT a.*,j.title AS job_title FROM applications a JOIN jobs j ON j.id=a.job_id ORDER BY a.created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin panel</title><link rel="stylesheet" href="assets/style.css"></head><body><main><div class="top"><h1>Admin panel</h1><a href="admin.php?logout=1">Log out</a></div><?php if(isset($_GET['posted'])):?><p class="success">Job posted.</p><?php endif;?><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?><section class="panel"><h2>Post a job</h2><form method="post"><label>Job title<input name="title" required></label><label>Company<input name="company" required></label><label>Location<input name="location" required></label><label>Type<select name="job_type"><option>Full-time</option><option>Internship</option><option>Part-time</option><option>Contract</option></select></label><label>Description<textarea name="description" rows="5" required></textarea></label><button>Publish job</button></form></section><section class="panel"><h2>Applications</h2><?php foreach($applications as $a):?><article class="application"><b><?=e($a['name'])?></b> — <?=e($a['job_title'])?><p><?=e($a['email'])?> · <?=e($a['resume_link'])?></p><p><?=nl2br(e($a['cover_letter']))?></p></article><?php endforeach;?><?php if(!$applications):?><p>No applications yet.</p><?php endif;?></section></main></body></html>
