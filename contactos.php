<?php require 'inc.php';need(['creador','directivo','preceptor','profesor']);$u=me();$msg='';
if(isset($_POST['id'])){$id=(int)$_POST['id'];if(staff()||$id==$u['id']){
 q("update usuarios set nombre=?,telefono=? where id=? and rol in ('preceptor','profesor')",[$_POST['nombre'],$_POST['tel'],$id]);
 if($id==$u['id'])$_SESSION['u']['nombre']=$_POST['nombre'];
 if(staff()&&isset($_POST['mats_f'])){q('delete from docencia where usuario_id=?',[$id]);foreach($_POST['mats']??[]as $m)q('insert into docencia values(?,?)',[$id,(int)$m]);}
 $msg='Datos guardados.';}}
head('Preceptoras y profesores');if($msg)echo '<p class="msg">'.$msg.'</p>';
$mats=q('select * from materias order by anio,nombre')->fetchAll();
foreach(q("select * from usuarios where rol in ('preceptor','profesor') order by rol,nombre")->fetchAll()as $r){$ed=staff()||$r['id']==$u['id'];
 $mias=q('select materia_id from docencia where usuario_id=?',[$r['id']])->fetchAll(PDO::FETCH_COLUMN);
 echo '<form class="box" method="post"><input type="hidden" name="id" value="'.$r['id'].'"><b>'.($r['rol']=='preceptor'?'Preceptor/a':'Profesor/a').'</b><br>';
 echo '<input name="nombre" value="'.h($r['nombre']).'"'.($ed?'':' readonly').'> <input name="tel" placeholder="Teléfono" value="'.h($r['telefono']).'"'.($ed?'':' readonly').'>';
 if($r['rol']=='profesor'){echo '<br>';
  if(staff()){echo '<input type="hidden" name="mats_f" value="1"><details class="chk"><summary>Materias que dicta</summary>';foreach($mats as $m)echo '<label><input type="checkbox" name="mats[]" value="'.$m['id'].'"'.(in_array($m['id'],$mias)?' checked':'').'> '.h($m['anio'].'° '.$m['nombre']).'</label>';echo '</details>';}
  else{$t=[];foreach($mats as $m)if(in_array($m['id'],$mias))$t[]=$m['anio'].'° '.$m['nombre'];echo '<small>Materias: '.h(implode(', ',$t)).'</small>';}}
 if($ed)echo ' <button>Guardar</button>';echo '</form>';}
echo '<a class="btn" href="home.php">Volver</a>';foot();
