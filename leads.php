<?php require 'inc.php';need();$u=me();$m=mgr();const ST=['New','Contacted','Qualified','Negotiation','Closed','Lost'];
$acc=$m?'':' AND assigned_to='.(int)$u['id'];
if(post()){$a=$_POST['a'];$id=(int)($_POST['id']??0);
if($a=='save'){$f=[trim($_POST['name']),trim($_POST['phone']),trim($_POST['email']),trim($_POST['interest']),trim($_POST['budget']),in_array($_POST['status'],ST)?$_POST['status']:'New',$_POST['followup']?:null,trim($_POST['notes'])];
$as=$m?((int)($_POST['assigned_to']??0)?:null):(int)$u['id'];
if($id)q("UPDATE leads SET name=?,phone=?,email=?,interest=?,budget=?,status=?,followup=?,notes=?".($m?",assigned_to=?":"")." WHERE id=?$acc",array_merge($f,$m?[$as]:[],[$id]));
else q("INSERT INTO leads(name,phone,email,interest,budget,status,followup,notes,assigned_to) VALUES(?,?,?,?,?,?,?,?,?)",array_merge($f,[$as]));}
if($a=='del'&&$m)q("DELETE FROM leads WHERE id=?",[$id]);
if($a=='call'&&q("SELECT 1 FROM leads WHERE id=?$acc",[$id])->fetch()){
q("INSERT INTO feedback(lead_id,user_id,outcome,next_action,note) VALUES(?,?,?,?,?)",[$id,$u['id'],$_POST['outcome'],$_POST['next_action'],trim($_POST['note'])]);
if($_POST['followup'])q("UPDATE leads SET followup=? WHERE id=?",[$_POST['followup'],$id]);}
header('Location: leads.php');exit;}
$w=['1'];$p=[];if(!$m){$w[]='l.assigned_to=?';$p[]=$u['id'];}
if($s=trim($_GET['s']??'')){$w[]='(l.name LIKE ? OR l.phone LIKE ? OR l.email LIKE ?)';array_push($p,"%$s%","%$s%","%$s%");}
if(in_array($_GET['st']??'',ST)){$w[]='l.status=?';$p[]=$_GET['st'];}
$rows=q("SELECT l.*,u.name an FROM leads l LEFT JOIN users u ON u.id=l.assigned_to WHERE ".implode(' AND ',$w)." ORDER BY l.followup IS NULL,l.followup,l.id DESC",$p)->fetchAll();
$team=q("SELECT id,name FROM users WHERE status='active'")->fetchAll();
top('Leads','leads');?>
<p class="mut"><?=count($rows)?> prospects in your pipeline.</p>
<form class="bar" method="get"><input name="s" placeholder="Search by name, phone or email" value="<?=h($s)?>"><select name="st" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach(ST as $x)echo '<option'.(($_GET['st']??'')==$x?' selected':'').'>'.$x.'</option>';?></select><button class="btn ghost">Search</button><button type="button" class="btn" data-open="lf">Add lead</button></form>
<div class="card scroll"><table><tr><th>Prospect</th><th>Interest</th><th>Budget</th><th>Status</th><th>Follow-up</th><th>Source</th><th>Assigned to</th><th></th></tr>
<?php if(!$rows)echo '<tr><td colspan="8" class="mut">No leads yet. Add one, or connect Meta Lead Ads.</td></tr>';
foreach($rows as $l)echo '<tr><td><b>'.h($l['name']).'</b><br><small>'.h($l['phone']).'</small></td><td>'.h($l['interest']).'</td><td>'.h($l['budget']).'</td><td><span class="pill '.h($l['status']).'">'.h($l['status']).'</span></td><td>'.($l['followup']?h(date('d M',strtotime($l['followup']))):'—').'</td><td>'.h($l['source']).'</td><td>'.h($l['an']?:'Unassigned').'</td><td class="act"><button class="btn ghost" data-open="cf" data-j=\''.h(json_encode(['id'=>$l['id']])).'\'>Log call</button> <button class="btn ghost" data-open="lf" data-j=\''.h(json_encode($l)).'\'>Edit</button>'.($m?'<form method="post" onsubmit="return confirm(\'Delete this lead?\')">'.tk().'<input type="hidden" name="a" value="del"><input type="hidden" name="id" value="'.$l['id'].'"><button class="btn del">Delete</button></form>':'').'</td></tr>';?></table></div>
<dialog id="lf"><form method="post"><?=tk()?><input type="hidden" name="a" value="save"><input type="hidden" name="id"><h2>Lead</h2>
<label>Name<input name="name" required></label><label>Phone<input name="phone"></label><label>Email<input name="email" type="email"></label><label>Interest<input name="interest" placeholder="3 BHK, plot, villa…"></label><label>Budget<input name="budget" placeholder="₹1.85 Cr"></label>
<label>Status<select name="status"><?php foreach(ST as $x)echo "<option>$x</option>";?></select></label><label>Follow-up date<input name="followup" type="date"></label>
<?php if($m){echo '<label>Assigned to<select name="assigned_to"><option value="">Unassigned</option>';foreach($team as $t)echo '<option value="'.$t['id'].'">'.h($t['name']).'</option>';echo '</select></label>';}?>
<label>Notes<textarea name="notes" rows="3"></textarea></label><div class="end"><button type="button" class="btn ghost" data-close>Cancel</button><button class="btn">Save lead</button></div></form></dialog>
<dialog id="cf"><form method="post"><?=tk()?><input type="hidden" name="a" value="call"><input type="hidden" name="id"><h2>Log call</h2>
<label>Outcome<select name="outcome"><?php foreach(['Connected','No answer','Busy','Wrong number','Not interested'] as $x)echo "<option>$x</option>";?></select></label>
<label>Next action<select name="next_action"><?php foreach(['Schedule follow-up','Schedule site visit','Share property details','Share financing options','Close lead'] as $x)echo "<option>$x</option>";?></select></label>
<label>Next follow-up<input name="followup" type="date"></label><label>Note<textarea name="note" rows="3"></textarea></label><div class="end"><button type="button" class="btn ghost" data-close>Cancel</button><button class="btn">Save call</button></div></form></dialog>
<?php bottom();?>
