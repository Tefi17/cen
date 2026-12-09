<?php require 'inc.php';$d=divOrDie((int)$_GET['d']);$id=$d['id'];$t=$_GET['t']=='examen'?'examen':'tema';$u=me();$ver=(int)($_GET['mat']??0);
$puede=$u['rol']!='alumno';
if($puede&&isset($_POST['texto'])){q('insert into libro(division_id,materia_id,tipo,fecha,texto,autor_id) values(?,?,?,?,?,?)',[$id,(int)$_POST['materia'],$t,$_POST['fecha'],$_POST['texto'],$u['id']]);}
if(staff()&&isset($_POST['borrar']))q('delete from libro where id=? and division_id=?',[(int)$_POST['borrar'],$id]);
head(($t=='tema'?'Libro de temas ':'Libro de exámenes ').$d['anio'].'.'.$d['nombre']);
$mats=q('select * from materias where anio=? order by nombre',[$d['anio']])->fetchAll();
echo '<div class="tabs"><a class="'.(!$ver?'on':'').'" href="?d='.$id.'&t='.$t.'">Todas</a>';
foreach($mats as $x)echo '<a class="'.($ver==$x['id']?'on':'').'" href="?d='.$id.'&t='.$t.'&mat='.$x['id'].'">'.h($x['nombre']).'</a>';echo '</div>';
if($puede){echo '<form class="box" method="post"><select name="materia">';foreach($mats as $x)echo '<option value="'.$x['id'].'"'.($ver==$x['id']?' selected':'').'>'.h($x['nombre']).'</option>';
 echo '</select> <input type="date" name="fecha" value="'.date('Y-m-d').'" required><br><textarea name="texto" rows="3" style="width:100%;margin:6px 0" placeholder="'.($t=='tema'?'Tema dado en clase / anotación':'Temas a evaluar').'" required></textarea><button>Agregar al libro</button></form>';}
echo '<div class="box"><table><tr><th>Fecha</th><th>Materia</th><th>'.($t=='tema'?'Tema':'Temas a rendir').'</th><th>Autor</th>'.(staff()?'<th></th>':'').'</tr>';
$sql='select l.*,m.nombre mn,u.nombre an from libro l join materias m on m.id=l.materia_id join usuarios u on u.id=l.autor_id where l.division_id=? and l.tipo=?'.($ver?' and l.materia_id='.$ver:'').' order by l.fecha desc,l.id desc';
foreach(q($sql,[$id,$t])->fetchAll()as $r)echo '<tr><td>'.h($r['fecha']).'</td><td>'.h($r['mn']).'</td><td>'.nl2br(h($r['texto'])).'</td><td>'.h($r['an']).'</td>'.(staff()?'<td><form method="post"><button class="del" name="borrar" value="'.$r['id'].'">Borrar</button></form></td>':'').'</tr>';
echo '</table></div><a class="btn" href="division.php?d='.$id.'">Volver</a>';foot();
