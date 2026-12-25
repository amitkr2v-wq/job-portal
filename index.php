<?php
require_once __DIR__ . '/config.php';
$jobs = $pdo->query("SELECT id,title,company,location,job_type,description,created_at FROM jobs ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Campus Careers</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="hero"><h1>Campus Careers</h1><p>Find opportunities and take the next step in your career.</p><a class="button" href="admin.php">Admin panel</a></header>
<main><h2>Latest jobs</h2><div class="jobs"><?php foreach($jobs as $job): ?><article class="job"><span class="tag"><?= e($job['job_type']) ?></span><h3><?= e($job['title']) ?></h3><p><b><?= e($job['company']) ?></b> · <?= e($job['location']) ?></p><p><?= e(mb_strimwidth($job['description'],0,180,'…')) ?></p><a href="apply.php?id=<?= (int)$job['id'] ?>">View & apply →</a></article><?php endforeach; ?></div><?php if(!$jobs): ?><p>No jobs posted yet. Admin can add the first listing.</p><?php endif; ?></main></body></html>
