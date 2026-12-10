<?php require '../includes/config.php';$u=need('user');
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$id=(int)$_POST['id'];
 $r=row("SELECT id FROM rentals WHERE id=? AND user_id=? AND status='pending'",'ii',$id,$u['id']);
 if($r){q("UPDATE rentals SET status='cancelled' WHERE id=?",'i',$id);flash('Request cancelled.');}else flash('Only pending requests can be cancelled.','err');go('my_rentals.php');}
$rs=rows("SELECT r.*,d.name,d.photo FROM rentals r JOIN dresses d ON d.id=r.dress_id WHERE r.user_id=? ORDER BY r.id DESC",'i',$u['id']);
head('My rentals');?><h1>My rentals</h1>
<?php if(!$rs):?><div class="empty">You have no rentals yet. <a href="../index.php">Browse dresses</a></div><?php endif;?>
<?php foreach($rs as $r):?><div class="row"><img src="<?=img($r['photo'])?>" alt=""><div><h3><?=h($r['name'])?> <?=badge($r['status'])?></h3>
<p class="muted"><?=h($r['start_date'])?> to <?=h($r['end_date'])?> (<?=$r['days']?> day/s) · <?=h($r['payment_method'])?> · Payment <?=badge($r['payment_status'])?></p>
<p>Rental <b><?=money($r['total'])?></b> + refundable deposit <?=money($r['deposit'])?></p>
<?php if($r['status']==='approved'):?><p class="muted">Approved. Bring a valid ID on your pick-up date.</p><?php endif;?>
<?php if($r['status']==='pending'):?><form method="post" data-confirm="Cancel this request?"><?=cf()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn ghost">Cancel request</button></form><?php endif;?></div></div><?php endforeach;?>
<?php foot();
