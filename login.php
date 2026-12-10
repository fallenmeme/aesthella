<?php require 'includes/config.php';
if(me())go(BASE.'/index.php');$e=[];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$u=row("SELECT * FROM users WHERE email=?",'s',trim($_POST['email']??''));
 if($u&&password_verify($_POST['password']??'',$u['password'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];go($u['role']==='admin'?BASE.'/admin/index.php':BASE.'/index.php');}
 $e[]='Wrong email or password.';}
head('Log in');errs($e);?>
<form method="post" class="panel narrow"><h2>Log in</h2><?=cf()?>
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" required></label>
<button class="btn">Log in</button><p class="muted">No account yet? <a href="register.php">Register</a></p></form>
<?php foot();
