<?php require 'inc.php';need(['admin','hr']);$me=me();
if(post()){$id=(int)$_POST['id'];$a=$_POST['a'];
if($a=='approve')q("UPDATE users SET status='active' WHERE id=?",[$id]);
if($a=='decline')q("UPDATE users SET status='declined' WHERE id=?",[$id]);
if($a=='role'&&$me['role']=='admin'&&$id!=$me['id']&&in_array($_POST['role'],['admin','hr','employee']))q("UPDATE users SET role=? WHERE id=?",[$_POST['role'],$id]);
header('Location: team.php');exit;}
$pend=q("SELECT * FROM users WHERE status='pending' ORDER BY id")->fetchAll();$act=q("SELECT * FROM users WHERE status='active' ORDER BY id")->fetchAll();
top('Team','team');?>
<div class="card"><h2>Access requests</h2><?php if(!$pend)echo '<p class="mut">Nothing waiting for a decision.</p>';
foreach($pend as $x)echo '<form method="post" class="row">'.tk().'<input type="hidden" name="id" value="'.$x['id'].'"><span><b>'.h($x['name']).'</b> <small>'.h($x['email']).'</small></span><span><button name="a" value="approve" class="btn">Approve</button> <button name="a" value="decline" class="btn del">Decline</button></span></form>';?></div>
<div class="card scroll"><h2>Team directory</h2><table><tr><th>Teammate</th><th>Role</th><th>Joined</th></tr>
<?php foreach($act as $x){echo '<tr><td><b>'.h($x['name']).'</b><br><small>'.h($x['email']).'</small></td><td>';
if($me['role']=='admin'&&$x['id']!=$me['id']){echo '<form method="post">'.tk().'<input type="hidden" name="a" value="role"><input type="hidden" name="id" value="'.$x['id'].'"><select name="role" onchange="this.form.submit()">';foreach(['admin','hr','employee'] as $r)echo '<option'.($x['role']==$r?' selected':'').'>'.$r.'</option>';echo '</select></form>';}else echo h($x['role']);
echo '</td><td>'.h(date('d M Y',strtotime($x['created_at']))).'</td></tr>';}?></table></div>
<?php bottom();?>
