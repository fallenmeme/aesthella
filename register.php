<?php require 'includes/config.php';
if(me())go(BASE.'/index.php');
$e=[];$v=['fullname'=>'','email'=>'','phone'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();
 foreach($v as $k=>$_)$v[$k]=trim($_POST[$k]??'');$pw=$_POST['password']??'';
 if(strlen($v['fullname'])<3)$e[]='Enter your full name.';
 if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL))$e[]='Enter a valid email.';
 if(!preg_match('/^[0-9+\- ]{10,15}$/',$v['phone']))$e[]='Enter a valid phone number.';
 if(strlen($pw)<8)$e[]='Password must be at least 8 characters.';
 if($pw!==($_POST['confirm']??''))$e[]='Passwords do not match.';
 if(!$e&&row("SELECT id FROM users WHERE email=?",'s',$v['email']))$e[]='That email is already registered.';
 if(!$e){q("INSERT INTO users(fullname,email,phone,password) VALUES(?,?,?,?)",'ssss',$v['fullname'],$v['email'],$v['phone'],password_hash($pw,PASSWORD_DEFAULT));flash('Account created. You can log in now.');go('login.php');}}
head('Register');errs($e);?>
<form method="post" class="panel narrow"><h2>Create your account</h2><?=cf()?>
<label>Full name<input name="fullname" value="<?=h($v['fullname'])?>" required></label>
<label>Email<input type="email" name="email" value="<?=h($v['email'])?>" required></label>
<label>Phone<input name="phone" value="<?=h($v['phone'])?>" required></label>
<label>Password (8+ characters)<input type="password" name="password" minlength="8" required></label>
<label>Confirm password<input type="password" name="confirm" id="pw2" required></label>
<button class="btn">Register</button><p class="muted">Already registered? <a href="login.php">Log in</a></p></form>
<?php foot();
