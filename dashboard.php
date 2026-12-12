<?php require 'inc.php';need();$u=me();$m=mgr();$own=$m?'':' AND assigned_to='.(int)$u['id'];
$c=fn($s)=>q($s)->fetchColumn();
$st=[['Open leads',$c("SELECT COUNT(*) FROM leads WHERE status NOT IN('Closed','Lost')$own")],['Follow-ups due today',$c("SELECT COUNT(*) FROM leads WHERE followup<=CURDATE() AND status NOT IN('Closed','Lost')$own")],['Properties',$c("SELECT COUNT(*) FROM properties")]];
if($m){$st[]=['Awaiting approval',$c("SELECT COUNT(*) FROM users WHERE status='pending'")];$st[]=['Active teammates',$c("SELECT COUNT(*) FROM users WHERE status='active'")];}
$due=q("SELECT * FROM leads WHERE followup IS NOT NULL AND status NOT IN('Closed','Lost')$own ORDER BY followup LIMIT 8")->fetchAll();
top('Good day, '.explode(' ',$u['name'])[0],'dashboard');?>
<div class="stats"><?php foreach($st as $s)echo '<div class="card stat"><span>'.h($s[0]).'</span><b>'.(int)$s[1].'</b></div>';?></div>
<div class="card"><h2>Next follow-ups</h2><?php if(!$due)echo '<p class="mut">No follow-ups scheduled. Open a lead and set a follow-up date.</p>';?>
<?php foreach($due as $l)echo '<p class="row"><span><b>'.h($l['name']).'</b> <small>'.h($l['phone']).'</small></span><span class="pill">'.h(date('d M',strtotime($l['followup']))).'</span></p>';?></div>
<?php bottom();?>
