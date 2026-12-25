<?php
require_once __DIR__ . '/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt=$pdo->prepare("SELECT * FROM jobs WHERE id=?");$stmt->execute([$id]);$job=$stmt->fetch();
if(!$job){http_response_code(404);exit('Job not found.');}
$success='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$resume=trim($_POST['resume_link']??'');$cover=trim($_POST['cover_letter']??'');
  if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))$error='Enter your name and a valid email.';
  elseif($resume!==''&&!filter_var($resume,FILTER_VALIDATE_URL))$error='Resume link must be a valid URL.';
  else{$s=$pdo->prepare("INSERT INTO applications(job_id,name,email,resume_link,cover_letter) VALUES(?,?,?,?,?)");$s->execute([$id,$name,$email,$resume,$cover]);$success='Application submitted successfully.';}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Apply - <?=e($job['title'])?></title><link rel="stylesheet" href="assets/style.css"></head><body><main class="narrow"><a href="index.php">← Back to jobs</a><h1><?=e($job['title'])?></h1><p><?=e($job['company'])?> · <?=e($job['location'])?></p><p><?=nl2br(e($job['description']))?></p><h2>Apply for this role</h2><?php if($success):?><p class="success"><?=e($success)?></p><?php else:?><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?><form method="post"><label>Full name<input name="name" required maxlength="100"></label><label>Email<input type="email" name="email" required maxlength="190"></label><label>Resume URL (optional)<input type="url" name="resume_link" placeholder="https://..."></label><label>Cover letter<textarea name="cover_letter" rows="5" maxlength="5000"></textarea></label><button>Submit application</button></form><?php endif;?></main></body></html>
