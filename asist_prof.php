<?php require 'inc.php';need(['creador','directivo','preceptor']);$f=$_GET['f']??date('Y-m-d');$m=$_GET['m']??substr($f,0,7);$msg='';
$dias=(strtotime(date('Y-m-d'))-strtotime($f))/86400;$edit=staff()||($dias>=0&&$dias<=30);$dow=date('N',strtotime($f));
if($_SERVER['REQUEST_METHOD']=='POST'&&$edit&&$dow<6){foreach($_POST['e']as $id=>$es)if(in_array($es,['P','A','T']))q('replace into asistencia_prof values(?,?,?)',[(int)$id,$f,$es]);$msg='Asistencia de docentes guardada.';}
head('Asistencia de profesores');if($msg)echo '<p class="msg">'.$msg.'</p>';
echo '<form class="box" method="get">Fecha <input type="date" name="f" value="'.h($f).'"> <button>Ver</button></form>';
if($dow>=6)echo '<p class="msg">Elegí un día hábil (lunes a viernes).</p>';else{
 $cur=[];foreach(q('select usuario_id,estado from asistencia_prof where fecha=?',[$f])->fetchAll()as $r)$cur[$r['usuario_id']]=$r['estado'];
 echo '<form method="post" class="box ep"><table><tr><th>Profesor</th><th>Estado</th></tr>';
 foreach(q("select * from usuarios where rol='profesor' order by nombre")->fetchAll()as $p){$s=$cur[$p['id']]??'P';echo '<tr><td>'.h($p['nombre']).'</td><td>';
  foreach(['P'=>'Presente','A'=>'Ausente','T'=>'Tardanza']as $k=>$l)echo '<label><input type="radio" name="e['.$p['id'].']" value="'.$k.'"'.($s==$k?' checked':'').($edit?'':' disabled').'> '.$l.'</label>';echo '</td></tr>';}
 echo '</table>'.($edit?'<p><button>Guardar</button></p>':'<p class="msg">Solo lectura (fecha fuera del período editable).</p>').'</form>';}
echo '<h2>Resumen de '.h($m).'</h2><div class="box"><table><tr><th>Profesor</th><th>Ausencias</th><th>Tardanzas</th></tr>';
foreach(q("select u.nombre,sum(a.estado='A') aus,sum(a.estado='T') tar from usuarios u left join asistencia_prof a on a.usuario_id=u.id and a.fecha like ? where u.rol='profesor' group by u.id order by u.nombre",[$m.'%'])->fetchAll()as $r)echo '<tr><td>'.h($r['nombre']).'</td><td>'.(int)$r['aus'].'</td><td>'.(int)$r['tar'].'</td></tr>';
echo '</table><form method="get"><input type="hidden" name="f" value="'.h($f).'">Mes <input type="month" name="m" value="'.h($m).'"> <button>Ver</button></form></div>';foot();
