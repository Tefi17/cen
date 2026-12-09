<?php require 'inc.php';$d=divOrDie((int)$_GET['d']);$id=$d['id'];$u=me();
if(in_array($u['rol'],['profesor','creador','directivo'])&&isset($_POST['titulo']))q('insert into notas(alumno_id,materia_id,titulo,nota,fecha,prof_id) values(?,?,?,?,?,?)',[(int)$_POST['alumno'],(int)$_POST['materia'],$_POST['titulo'],(float)$_POST['nota'],date('Y-m-d'),$u['id']]);
if(staff()&&isset($_POST['borrar']))q('delete from notas where id=?',[(int)$_POST['borrar']]);
head('Notas '.$d['anio'].'.'.$d['nombre']);
$al=q('select * from alumnos where division_id=? order by nombre',[$id])->fetchAll();$mats=q('select * from materias where anio=? order by nombre',[$d['anio']])->fetchAll();
if(in_array($u['rol'],['profesor','creador','directivo'])){echo '<form class="box" method="post"><select name="alumno">';foreach($al as $a)echo '<option value="'.$a['id'].'">'.h($a['nombre']).'</option>';
 echo '</select> <select name="materia">';foreach($mats as $x)echo '<option value="'.$x['id'].'">'.h($x['nombre']).'</option>';
 echo '</select> <input name="titulo" placeholder="Trabajo / proyecto" required> <input name="nota" type="number" step="0.5" min="1" max="10" placeholder="Nota" required> <button>Cargar nota</button></form>';}
$w='a.division_id=?';$p=[$id];if($u['rol']=='alumno'){$w.=' and a.usuario_id=?';$p[]=$u['id'];}
echo '<div class="box"><table><tr><th>Alumno</th><th>Materia</th><th>Trabajo</th><th>Nota</th><th>Fecha</th>'.(staff()?'<th></th>':'').'</tr>';
foreach(q("select n.*,a.nombre an,m.nombre mn from notas n join alumnos a on a.id=n.alumno_id join materias m on m.id=n.materia_id where $w order by n.fecha desc",$p)->fetchAll()as $r)
 echo '<tr><td>'.h($r['an']).'</td><td>'.h($r['mn']).'</td><td>'.h($r['titulo']).'</td><td>'.h($r['nota']).'</td><td>'.h($r['fecha']).'</td>'.(staff()?'<td><form method="post"><button class="del" name="borrar" value="'.$r['id'].'">Borrar</button></form></td>':'').'</tr>';
echo '</table></div><a class="btn" href="division.php?d='.$id.'">Volver</a>';foot();
