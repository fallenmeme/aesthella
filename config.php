<?php
session_start();
const DB_HOST='localhost',DB_USER='root',DB_PASS='',DB_NAME='aesthella',BASE='/aesthella';
const OCCASIONS=['Casual Dress','Cocktail Dress','Long Dress','Long Gown','Ball Gown'];
const SIZES=['XS','S','M','L','XL','XXL'];
const STATUSES=['pending','approved','picked_up','returned','rejected','cancelled'];
define('UPLOAD_DIR',__DIR__.'/../uploads/');
date_default_timezone_set('Asia/Manila');
function db(){static $c;if(!$c){mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);$c=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);$c->set_charset('utf8mb4');
 if(!$c->query("SELECT 1 FROM users WHERE role='admin' LIMIT 1")->num_rows){$h=password_hash('admin123',PASSWORD_DEFAULT);$c->query("INSERT INTO users(fullname,email,phone,password,role) VALUES('Aesthella Admin','admin@aesthella.com','09000000000','$h','admin')");}}return $c;}
function q($sql,$t='',...$p){$s=db()->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();$r=$s->get_result();return $r?:$s;}
function rows($sql,$t='',...$p){return q($sql,$t,...$p)->fetch_all(MYSQLI_ASSOC);}
function row($sql,$t='',...$p){return rows($sql,$t,...$p)[0]??null;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function money($n){return '₱'.number_format((float)$n,2);}
function flash($m,$k='ok'){$_SESSION['f']=[$m,$k];}
function go($u){header('Location: '.$u);exit;}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function cf(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function chk(){if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(csrf(),$_POST['t']??'')){http_response_code(400);exit('Invalid request. Go back and try again.');}}
function me(){static $u=false;if($u===false)$u=isset($_SESSION['uid'])?row("SELECT id,fullname,email,phone,role FROM users WHERE id=?",'i',$_SESSION['uid']):null;return $u;}
function need($role=null){$u=me();if(!$u){flash('Please log in first.','err');go(BASE.'/login.php');}if($role&&$u['role']!==$role){http_response_code(403);exit('Access denied.');}return $u;}
function badge($s){return '<span class="b b-'.h($s).'">'.h(ucwords(str_replace('_',' ',$s))).'</span>';}
function img($f){return $f?BASE.'/uploads/'.h($f):'';}
function errs($e){if($e)echo '<div class="flash err">'.implode('<br>',array_map('h',$e)).'</div>';}
function opts($arr,$sel=''){$o='';foreach($arr as $a)$o.='<option'.($a===$sel?' selected':'').'>'.h($a).'</option>';return $o;}
function busy($id,$s,$e,$ex=0){return (int)row("SELECT COUNT(*) c FROM rentals WHERE dress_id=? AND id<>? AND status IN('approved','picked_up') AND start_date<=? AND end_date>=?",'iiss',$id,$ex,$e,$s)['c']>0;}
function upload($f,&$err){
 if(!isset($_FILES[$f])||$_FILES[$f]['error']===UPLOAD_ERR_NO_FILE)return null;$x=$_FILES[$f];
 if($x['error']!==0||$x['size']>2*1024*1024){$err='Each photo must be an image under 2 MB.';return false;}
 $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][(new finfo(FILEINFO_MIME_TYPE))->file($x['tmp_name'])]??null;
 if(!$ext){$err='Only JPG, PNG or WEBP photos are allowed.';return false;}
 if(!is_dir(UPLOAD_DIR))mkdir(UPLOAD_DIR,0775,true);$n=bin2hex(random_bytes(8)).'.'.$ext;
 return move_uploaded_file($x['tmp_name'],UPLOAD_DIR.$n)?$n:false;}
function head($title,$adm=false){$u=me();$f=$_SESSION['f']??null;unset($_SESSION['f']);$b=BASE;
 echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).' | Aesthella Barrowear</title><link rel="stylesheet" href="'.$b.'/assets/css/style.css"></head><body class="'.($adm?'adm':'').'"><header class="top"><a class="brand" href="'.$b.'/index.php">Aesthella <span>Barrowear</span></a><nav>';
 if($adm){foreach(['index'=>'Dashboard','dresses'=>'Dresses','rentals'=>'Rentals','users'=>'Customers'] as $k=>$l)echo '<a href="'.$b.'/admin/'.$k.'.php">'.$l.($k==='rentals'?dot(pending()):'').'</a>';echo '<a href="'.$b.'/index.php">View site</a>';}
 else{echo '<a href="'.$b.'/index.php">Browse</a>';if($u&&$u['role']==='user')echo '<a href="'.$b.'/user/my_rentals.php">My rentals</a><a href="'.$b.'/user/profile.php">Profile</a><a href="'.$b.'/user/notifications.php">🔔'.dot(unread()).'</a>';if($u&&$u['role']==='admin')echo '<a href="'.$b.'/admin/index.php">Admin panel</a>';}
 echo $u?'<a href="'.$b.'/logout.php">Log out ('.h(explode(' ',$u['fullname'])[0]).')</a>':'<a href="'.$b.'/login.php">Log in</a><a class="cta" href="'.$b.'/register.php">Register</a>';
 echo '</nav></header><main>';if($f)echo '<div class="flash '.h($f[1]).'">'.h($f[0]).'</div>';}
function foot(){echo '</main><footer>© '.date('Y').' Aesthella Barrowear · Dress &amp; Gown Rental</footer><script src="'.BASE.'/assets/js/app.js"></script></body></html>';}
function nt_table(){static $d;if(!$d){db()->query("CREATE TABLE IF NOT EXISTS notifications(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,message VARCHAR(255) NOT NULL,is_read TINYINT(1) NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(user_id)) ENGINE=InnoDB");$d=1;}}
function notify($uid,$msg){nt_table();q("INSERT INTO notifications(user_id,message) VALUES(?,?)",'is',$uid,$msg);}
function unread(){$u=me();if(!$u)return 0;nt_table();return (int)row("SELECT COUNT(*) c FROM notifications WHERE user_id=? AND is_read=0",'i',$u['id'])['c'];}
function pending(){return (int)row("SELECT COUNT(*) c FROM rentals WHERE status='pending'")['c'];}
function dot($n){return $n?'<span class="dot">'.$n.'</span>':'';}