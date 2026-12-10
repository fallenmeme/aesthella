<?php require '../includes/config.php';need('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$id=(int)$_POST['id'];$r=row("SELECT * FROM rentals WHERE id=?",'i',$id);$st=$_POST['status']??'';$pay=$_POST['pay']??'';
 if(!$r||!in_array($st,STATUSES)||!in_array($pay,['unpaid','paid','refunded']))flash('Invalid update.','err');
 elseif(in_array($st,['approved','picked_up'])&&busy($r['dress_id'],$r['start_date'],$r['end_date'],$id))flash('Cannot approve: these dates overlap another approved booking.','err');
 else{q("UPDATE rentals SET status=?,payment_status=? WHERE id=?",'ssi',$st,$pay,$id);
 $dn=row("SELECT name FROM dresses WHERE id=?",'i',$r['dress_id'])['name'];
 if($st!==$r['status']){$m=['approved'=>'was approved. Bring a valid ID on your pick-up date.','rejected'=>'was declined.','picked_up'=>'is marked as picked up. Enjoy!','returned'=>'was returned. Thank you!','cancelled'=>'was cancelled.'][$st]??null;if($m)notify($r['user_id'],'Your rental for '.$dn.' '.$m);}
 if($pay==='refunded'&&$r['payment_status']!=='refunded')notify($r['user_id'],'Your deposit for '.$dn.' has been refunded.');
 flash('Rental #'.$id.' updated.');}
 go('rentals.php'.(in_array($_GET['s']??'',STATUSES)?'?s='.$_GET['s']:''));}
$f=in_array($_GET['s']??'',STATUSES)?$_GET['s']:'';
$sql="SELECT r.*,d.name dname,d.photo,u.fullname,u.phone,u.email FROM rentals r JOIN dresses d ON d.id=r.dress_id JOIN users u ON u.id=r.user_id".($f?" WHERE r.status=?":"")." ORDER BY r.id DESC";
$rs=$f?rows($sql,'s',$f):rows($sql);head('Rentals',true);?><h1>Rentals</h1>
<form class="filters" method="get"><select name="s" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach(STATUSES as $s):?><option value="<?=$s?>" <?=$f===$s?'selected':''?>><?=h(ucwords(str_replace('_',' ',$s)))?></option><?php endforeach;?></select></form>
<?php if(!$rs):?><div class="empty">No rentals found.</div><?php else:?><table><tr><th>#</th><th>Dress</th><th>Customer</th><th>Dates</th><th>Amount</th><th>Update</th></tr>
<?php foreach($rs as $r):?><tr><td><?=$r['id']?></td><td><img class="thumb" src="<?=img($r['photo'])?>" alt=""> <?=h($r['dname'])?></td>
<td><?=h($r['fullname'])?><br><span class="muted"><?=h($r['phone'])?> · <?=h($r['email'])?></span></td>
<td><?=h($r['start_date'])?> to <?=h($r['end_date'])?><br><span class="muted"><?=$r['days']?> day/s · <?=h($r['payment_method'])?></span><?php if($r['notes']):?><br><span class="muted">“<?=h($r['notes'])?>”</span><?php endif;?></td>
<td><?=money($r['total'])?><br><span class="muted">Deposit <?=money($r['deposit'])?></span></td>
<td><form method="post" class="acts"><?=cf()?><input type="hidden" name="id" value="<?=$r['id']?>">
<select name="status"><?php foreach(STATUSES as $s):?><option value="<?=$s?>" <?=$r['status']===$s?'selected':''?>><?=h(ucwords(str_replace('_',' ',$s)))?></option><?php endforeach;?></select>
<select name="pay"><?php foreach(['unpaid','paid','refunded'] as $s):?><option <?=$r['payment_status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select><button class="btn">Save</button></form></td></tr><?php endforeach;?></table><?php endif;?>
<?php foot();
