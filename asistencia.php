<?php require 'inc.php';$d=divOrDie((int)$_GET['d']);$id=$d['id'];$u=me();
$f=$_GET['f']??date('Y-m-d');$m=$_GET['m']??substr($f,0,7);$mat=(int)($_GET['mat']??0);
$edit=$u['rol']!='alumno';$dias=(strtotime(date('Y-m-d'))-strtotime($f))/86400;
if(!staff()&&($dias>30||$dias<0))$edit=false; // preceptores/profesores: no editar cosas viejas (más de 30 días)
if(in_array($u['rol'],['preceptor'])&&$mat)$edit=$edit; 
$dow=date('N',strtotime($f));$msg='';
if($_SERVER['REQUEST_METHOD']=='POST'&&$edit&&$dow<6){foreach($_POST['e']as $al=>$es)if(in_array($es,['P','A','T','R']))q('replace into asistencias(alumno_id,fecha,estado,materia_id) values(?,?,?,?)',[(int)$al,$f,$es,$mat]);$msg='Asistencia guardada.';}
head('Asistencias '.$d['anio'].'.'.$d['nombre']);if($msg)echo '<p class="msg">'.$msg.'</p>';
$mats=q('select * from materias where anio=? order by nombre',[$d['anio']])->fetchAll();
echo '<form class="box" method="get"><input type="hidden" name="d" value="'.$id.'">Fecha <input type="date" name="f" value="'.h($f).'"> Planilla <select name="mat"><option value="0">General (preceptoría)</option>';
foreach($mats as $x)echo '<option value="'.$x['id'].'"'.($x['id']==$mat?' selected':'').'>'.h($x['nombre']).'</option>';
echo '</select> <button>Ver</button></form>';
if($dow>=6)echo '<p class="msg">Se toma asistencia de lunes a viernes. Elegí un día hábil.</p>';
else{$cur=[];foreach(q('select alumno_id,estado from asistencias where fecha=? and materia_id=?',[$f,$mat])->fetchAll()as $r)$cur[$r['alumno_id']]=$r['estado'];
 echo '<form method="post" class="box ep"><table><tr><th>Alumno</th><th>Estado</th></tr>';
 foreach(q('select * from alumnos where division_id=? order by nombre',[$id])->fetchAll()as $a){$s=$cur[$a['id']]??'P';echo '<tr><td>'.h($a['nombre']).'</td><td>';
  foreach(['P'=>'Presente','A'=>'Ausente','T'=>'Tardanza','R'=>'Retiro']as $k=>$l)echo '<label><input type="radio" name="e['.$a['id'].']" value="'.$k.'"'.($s==$k?' checked':'').($edit?'':' disabled').'> '.$l.'</label>';
  echo '</td></tr>';}
 echo '</table>'.($edit?'<p><button>Guardar asistencia</button></p>':'<p class="msg">Solo lectura'.($u['rol']!='alumno'?' (fecha fuera del período editable)':'').'.</p>').'</form>';}
// Análisis mensual (semanas del mes, lunes a viernes)
echo '<h2>Análisis de '.h($m).'</h2><div class="box"><table><tr><th>Alumno</th><th>Sem 1</th><th>Sem 2</th><th>Sem 3</th><th>Sem 4</th><th>Sem 5</th><th>Inasistencias</th><th>Tardanzas</th><th>Retiros</th></tr>';
$res=[];foreach(q("select alumno_id,estado,day(fecha) dia from asistencias where fecha like ? and materia_id=? and weekday(fecha)<5",[$m.'%',$mat])->fetchAll()as $r){$w=intdiv($r['dia']-1,7);$res[$r['alumno_id']][$r['estado']][$w]=($res[$r['alumno_id']][$r['estado']][$w]??0)+1;}
foreach(q('select * from alumnos where division_id=? order by nombre',[$id])->fetchAll()as $a){$r=$res[$a['id']]??[];echo '<tr><td>'.h($a['nombre']).'</td>';
 for($w=0;$w<5;$w++)echo '<td>'.($r['A'][$w]??0).'</td>';echo '<td><b>'.array_sum($r['A']??[]).'</b></td><td>'.array_sum($r['T']??[]).'</td><td>'.array_sum($r['R']??[]).'</td></tr>';}
echo '</table><form method="get"><input type="hidden" name="d" value="'.$id.'"><input type="hidden" name="mat" value="'.$mat.'">Mes <input type="month" name="m" value="'.h($m).'"> <button>Analizar</button></form></div><a class="btn" href="division.php?d='.$id.'">Volver</a>';foot();
