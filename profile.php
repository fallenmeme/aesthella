<?php require '../includes/config.php';$u=need('user');$e=[];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 if(($_POST['do']??'')==='info'){$n=trim($_POST['fullname']);$p=trim($_POST['phone']);
  if(strlen($n)<3||!preg_match('/^[0-9+\- ]{10,15}$/',$p))$e[]='Enter a valid name and phone number.';
  else{q("UPDATE users SET fullname=?,phone=? WHERE id=?",'ssi',$n,$p,$u['id']);flash('Profile updated.');go('profile.php');}}
 else{$r=row("SELECT password FROM users WHERE id=?",'i',$u['id']);$new=$_POST['new']??'';
  if(!password_verify($_POST['cur']??'',$r['password']))$e[]='Current password is incorrect.';
  elseif(strlen($new)<8||$new!==($_POST['new2']??''))$e[]='New password must be 8+ characters and match the confirmation.';
  else{q("UPDATE users SET password=? WHERE id=?",'si',password_hash($new,PASSWORD_DEFAULT),$u['id']);flash('Password changed.');go('profile.php');}}}
head('Profile');errs($e);?><h1>My profile</h1><div class="two">
<form method="post" class="panel"><h3>Details</h3><?=cf()?><input type="hidden" name="do" value="info">
<label>Full name<input name="fullname" value="<?=h($u['fullname'])?>" required></label><label>Email<input value="<?=h($u['email'])?>" disabled></label>
<label>Phone<input name="phone" value="<?=h($u['phone'])?>" required></label><button class="btn">Save</button></form>
<form method="post" class="panel"><h3>Change password</h3><?=cf()?><input type="hidden" name="do" value="pw">
<label>Current password<input type="password" name="cur" required></label><label>New password<input type="password" name="new" minlength="8" required></label>
<label>Confirm new password<input type="password" name="new2" required></label><button class="btn">Change password</button></form></div>
<?php foot();
