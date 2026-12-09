<?php require 'inc.php';$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){$u=q('select * from usuarios where usuario=?',[trim($_POST['usuario'])])->fetch();
 if($u&&password_verify($_POST['clave'],$u['clave'])){$_SESSION['u']=$u;header('Location: home.php');exit;}$err='Usuario o contraseña incorrectos.';}
if(me()){header('Location: home.php');exit;}?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ingreso · Asistencias.Pro</title><link rel="stylesheet" href="assets/style.css"><?=tema()?></head><body>
<form class="login" method="post"><img src="assets/logo-login.png" alt="Asistencias.Pro C.E.N.">
<h2>Ingreso al sistema</h2><?php if($err)echo '<p class="msg">'.h($err).'</p>'?>
<input name="usuario" placeholder="Usuario" required autofocus><input name="clave" type="password" placeholder="Contraseña" required><button>Ingresar</button><p><?=btnTema()?></p></form></body></html>
