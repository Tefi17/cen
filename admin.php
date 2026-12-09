<?php require 'inc.php';need(['creador','directivo']);$msg='';
if(isset($_POST['nuevo'])){$rol=$_POST['rol'];if($rol=='creador'&&me()['rol']!='creador')$rol='alumno';
 try{q('insert into usuarios(usuario,clave,nombre,rol,clave_extra,telefono) values(?,?,?,?,?,?)',[trim($_POST['usuario']),password_hash($_POST['clave'],PASSWORD_DEFAULT),$_POST['nombre'],$rol,$_POST['extra']?password_hash($_POST['extra'],PASSWORD_DEFAULT):null,$_POST['tel']]);
 $uid=$pdo->lastInsertId();if($rol=='alumno'&&$_POST['division'])q('insert into alumnos(nombre,division_id,usuario_id) values(?,?,?)',[$_POST['nombre'],(int)$_POST['division'],$uid]);$msg='Usuario creado.';}catch(Exception $e){$msg='Ese usuario ya existe.';}}
if(isset($_POST['asig'])){q('delete from asignaciones where usuario_id=?',[(int)$_POST['uid']]);foreach($_POST['divs']??[]as $dv)q('insert into asignaciones values(?,?)',[(int)$_POST['uid'],(int)$dv]);$msg='Cursos asignados.';}
if(isset($_POST['materia'])){q('insert into materias(anio,nombre) values(?,?)',[(int)$_POST['anio'],$_POST['materia']]);$msg='Materia agregada.';}
if(isset($_POST['borrar'])){q("delete from usuarios where id=? and rol<>'creador'",[(int)$_POST['borrar']]);$msg='Usuario eliminado.';}
head('Administración');if($msg)echo '<p class="msg">'.h($msg).'</p>';
$divs=q('select * from divisiones order by anio,nombre')->fetchAll();
echo '<form class="box" method="post"><b>Agregar usuario</b><br><input name="nombre" placeholder="Nombre completo" required> <input name="usuario" placeholder="Usuario" required> <input name="clave" placeholder="Contraseña" required> <select name="rol"><option value="alumno">Alumno</option><option value="profesor">Profesor</option><option value="preceptor">Preceptor/a</option><option value="directivo">Directivo</option>'.(me()['rol']=='creador'?'<option value="creador">Creador</option>':'').'</select> <select name="division"><option value="">Curso (alumnos)</option>';
foreach($divs as $x)echo '<option value="'.$x['id'].'">'.h(nomDiv($x)).'</option>';
echo '</select> <input name="extra" placeholder="Clave extra (profesores)"> <input name="tel" placeholder="Teléfono"> <button name="nuevo" value="1">Crear</button></form>';
echo '<form class="box" method="post"><b>Agregar materia</b><br><select name="anio">';for($i=1;$i<=6;$i++)echo "<option>$i</option>";echo '</select> <input name="materia" placeholder="Nombre de la materia" required> <button>Agregar</button></form>';
echo '<h2>Usuarios</h2>';
foreach(q("select * from usuarios order by field(rol,'creador','directivo','preceptor','profesor','alumno'),nombre")->fetchAll()as $r){
 echo '<div class="box"><b>'.h($r['nombre']).'</b> — '.h($r['usuario']).' ('.h($r['rol']).')';
 if(in_array($r['rol'],['preceptor','profesor'])){$as=q('select division_id from asignaciones where usuario_id=?',[$r['id']])->fetchAll(PDO::FETCH_COLUMN);
  echo '<form method="post" class="ep"><input type="hidden" name="uid" value="'.$r['id'].'">';foreach($divs as $x)echo '<label><input type="checkbox" name="divs[]" value="'.$x['id'].'"'.(in_array($x['id'],$as)?' checked':'').'> '.h($x['anio'].'.'.$x['nombre']).'</label>';echo '<button name="asig" value="1">Guardar cursos</button></form>';}
 if($r['rol']!='creador')echo '<form method="post" style="display:inline"><button class="del" name="borrar" value="'.$r['id'].'" onclick="return confirm(\'¿Eliminar?\')">Eliminar</button></form>';echo '</div>';}
foot();
