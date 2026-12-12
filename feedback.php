<?php require 'inc.php';need();$u=me();$w='1';$p=[];
if(!mgr()){$w='f.user_id=?';$p[]=$u['id'];}elseif((int)($_GET['e']??0)){$w='f.user_id=?';$p[]=(int)$_GET['e'];}
$rows=q("SELECT f.*,l.name ln,u.name un FROM feedback f JOIN leads l ON l.id=f.lead_id JOIN users u ON u.id=f.user_id WHERE $w ORDER BY f.id DESC LIMIT 200",$p)->fetchAll();
top('Call activity','feedback');?>
<p class="mut">Calls logged by the team. Log a call from the Leads page.</p>
<?php if(mgr()){echo '<form class="bar" method="get"><select name="e" onchange="this.form.submit()"><option value="">All employees</option>';foreach(q("SELECT id,name FROM users WHERE status='active'")->fetchAll() as $t)echo '<option value="'.$t['id'].'"'.(($_GET['e']??0)==$t['id']?' selected':'').'>'.h($t['name']).'</option>';echo '</select></form>';}
if(!$rows)echo '<p class="mut">No calls logged yet.</p>';
foreach($rows as $r)echo '<div class="card"><b>'.h($r['ln']).'</b> <small>handled by '.h($r['un']).' · '.h(date('d M Y, g:i a',strtotime($r['created_at']))).'</small><p><span class="pill">'.h($r['outcome']).'</span> <span class="pill">'.h($r['next_action']).'</span></p><p>'.nl2br(h($r['note'])).'</p></div>';
bottom();?>
