<?php require 'includes/config.php';
$id=(int)($_GET['id']??0);$d=row("SELECT * FROM dresses WHERE id=? AND status='available'",'i',$id);
if(!$d){flash('That dress is not available.','err');go('index.php');}
$u=me();$e=[];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$u=need('user');
 $s=$_POST['start']??'';$en=$_POST['end']??'';$pm=$_POST['pm']??'';$n=substr(trim($_POST['notes']??''),0,250);
 $a=DateTime::createFromFormat('Y-m-d',$s);$b=DateTime::createFromFormat('Y-m-d',$en);$t=new DateTime('today');
 if(!$a||!$b||!in_array($pm,['Cash on pickup','GCash']))$e[]='Choose your dates and a payment method.';
 elseif($a<$t||$b<$a)$e[]='Pick-up must be today or later, and return cannot be before pick-up.';
 elseif($a->diff($b)->days+1>7)$e[]='You can rent for up to 7 days.';
 elseif(busy($id,$s,$en))$e[]='Sorry, those dates overlap an existing booking. Try other dates.';
 else{$days=$a->diff($b)->days+1;
  q("INSERT INTO rentals(user_id,dress_id,start_date,end_date,days,total,deposit,payment_method,notes) VALUES(?,?,?,?,?,?,?,?,?)",'iissiddss',$u['id'],$id,$s,$en,$days,$days*$d['price_per_day'],$d['deposit'],$pm,$n);
  notify($u['id'],'Your request for '.$d['name'].' was sent. Please wait for the admin to approve it.');
  flash('Request sent! Please wait for the admin to approve it.');go(BASE.'/user/my_rentals.php');}}
$bk=rows("SELECT start_date,end_date FROM rentals WHERE dress_id=? AND status IN('approved','picked_up') AND end_date>=CURDATE() ORDER BY start_date",'i',$id);
head($d['name']);errs($e);?>
<div class="detail"><div class="gal"><img id="big" src="<?=img($d['photo'])?>" alt="<?=h($d['name'])?>">
<div class="th"><button type="button" data-big="<?=img($d['photo'])?>">Dress photo</button><?php if($d['worn_photo']):?><button type="button" data-big="<?=img($d['worn_photo'])?>">Worn sample</button><?php endif;?></div></div>
<div><p class="muted"><?=h($d['type'])?> · <?=h($d['occasion'])?></p><h1><?=h($d['name'])?></h1>
<p><b><?=money($d['price_per_day'])?></b> per day · refundable deposit <?=money($d['deposit'])?></p>
<p class="muted">Size <?=h($d['size'])?> · Color <?=h($d['color'])?></p><p><?=nl2br(h($d['description']))?></p>
<?php if($bk):?><p class="muted"><b>Already booked:</b> <?=implode(', ',array_map(fn($x)=>h($x['start_date']).' to '.h($x['end_date']),$bk))?></p><?php endif;?>
<?php if(!$u):?><div class="panel"><a class="btn" href="login.php">Log in to rent this</a></div>
<?php elseif($u['role']==='admin'):?><div class="panel muted">You are signed in as admin. Use a customer account to place a rental request.</div>
<?php else:?><form method="post" id="rent" class="panel" data-price="<?=$d['price_per_day']?>" data-deposit="<?=$d['deposit']?>"><h3>Request this dress</h3><?=cf()?>
<div class="two"><label>Pick-up date<input type="date" name="start" required></label><label>Return date<input type="date" name="end" required></label></div>
<label>Payment method<select name="pm" required><option value="">Choose</option><option>Cash on pickup</option><option>GCash</option></select></label>
<label>Notes (event date, fitting questions)<textarea name="notes" rows="2" maxlength="250"></textarea></label>
<p id="calc" class="total">Pick your dates to see the total.</p><button class="btn">Send rental request</button></form><?php endif;?></div></div>
<?php foot();
