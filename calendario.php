<?php require 'inc.php';need();$a=(int)$_GET['a'];if(!canAnio($a)){head('Sin acceso');echo '<p class="msg">Año no habilitado.</p>';foot();exit;}
$m=preg_match('/^\d{4}-\d{2}$/',$_GET['m']??'')?$_GET['m']:date('Y-m');$edit=in_array(me()['rol'],['creador','directivo','preceptor']);
if($edit&&isset($_POST['fecha']))q('insert into calendario(anio,fecha,tipo,descripcion) values(?,?,?,?)',[$a,$_POST['fecha'],$_POST['tipo'],$_POST['desc']]);
if($edit&&isset($_POST['borrar']))q('delete from calendario where id=? and anio=?',[(int)$_POST['borrar'],$a]);
head('Calendario '.$a.'° año');
$T=['sin_clases'=>['Sin clases','sin'],'recreacion'=>['Recreación','rec'],'otro'=>['Otro','otro']];
$ev=[];foreach(q('select * from calendario where anio=? and fecha like ? order by fecha',[$a,$m.'%'])->fetchAll()as $e)$ev[$e['fecha']][]=$e;
$p=strtotime("$m-01");$ant=date('Y-m',strtotime('-1 month',$p));$sig=date('Y-m',strtotime('+1 month',$p));
$mes=['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'][(int)date('n',$p)];
echo '<p><a class="btn" href="?a='.$a.'&m='.$ant.'">◀</a> <b style="font-size:1.3rem"> '.$mes.' '.date('Y',$p).' </b> <a class="btn" href="?a='.$a.'&m='.$sig.'">▶</a></p><div class="box"><table class="cal"><tr><th>Lun</th><th>Mar</th><th>Mié</th><th>Jue</th><th>Vie</th><th>Sáb</th><th>Dom</th></tr><tr>';
$off=date('N',$p)-1;for($i=0;$i<$off;$i++)echo '<td></td>';
for($d=1;$d<=date('t',$p);$d++){$dt="$m-".sprintf('%02d',$d);$w=date('N',strtotime($dt));echo '<td class="'.($w>5?'fin':'').'"><span class="n">'.$d.'</span>';
 foreach($ev[$dt]??[]as $e)echo '<span class="ev '.$T[$e['tipo']][1].'">'.h($T[$e['tipo']][0]).($e['descripcion']?': '.h($e['descripcion']):'').'</span>';echo '</td>';
 if($w==7&&$d<date('t',$p))echo '</tr><tr>';}
echo '</tr></table></div>';
if($edit){echo '<form class="box" method="post"><b>Agregar al calendario</b><br><input type="date" name="fecha" value="'.$m.'-01" required> <select name="tipo">';foreach($T as $k=>$v)echo '<option value="'.$k.'">'.$v[0].'</option>';
 echo '</select> <input name="desc" maxlength="200" placeholder="Descripción breve"> <button>Agregar</button></form>';
 foreach($ev as $dt=>$es)foreach($es as $e)echo '<form method="post" style="display:inline-block;margin:3px"><span class="ev '.$T[$e['tipo']][1].'" style="display:inline">'.h($dt.' '.$T[$e['tipo']][0]).'</span> <button class="del" name="borrar" value="'.$e['id'].'">Quitar</button></form>';}
echo '<p><a class="btn" href="anio.php?a='.$a.'">Volver</a></p>';foot();
