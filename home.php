<?php require 'inc.php';need();$msg='';$u=me();
if(isset($_POST['extra'])){$r=q('select clave_extra from usuarios where id=?',[$u['id']])->fetch();
 if($r&&$r['clave_extra']&&password_verify($_POST['extra'],$r['clave_extra'])){$_SESSION['extra']=1;$msg='Identidad validada: cursos adicionales habilitados.';}else $msg='Clave de habilitación incorrecta.';}
head('Años');if($msg)echo '<p class="msg">'.h($msg).'</p>';
$n=sinLeer();if($n)echo '<a class="toast" href="avisos.php">🔔 Tenés '.$n.' aviso'.($n>1?'s':'').' nuevo'.($n>1?'s':'').'</a>';
echo '<div class="home"><div><div class="grid">';
foreach([1,2,3,4,5,6] as $a)if(canAnio($a))echo '<a class="card" href="anio.php?a='.$a.'">'.$a.'° año<small>2 divisiones</small></a>';
echo '</div>';
if($u['rol']=='profesor')echo '<form class="box" method="post"><b>Habilitar otros cursos:</b> <input type="password" name="extra" placeholder="Clave de habilitación" required> <button>Validar identidad</button></form>';
echo '</div><aside class="box">';
$fa='';$p=[];if($u['rol']=='alumno'){$r=q('select d.anio from alumnos a join divisiones d on d.id=a.division_id where a.usuario_id=?',[$u['id']])->fetch();$fa=' and d.anio='.(int)($r['anio']??0);}
echo '<h3>Preceptoras</h3>';
foreach(q("select u.nombre,u.telefono,group_concat(concat(d.anio,'.',d.nombre) order by d.anio,d.nombre separator ', ') cursos from usuarios u join asignaciones s on s.usuario_id=u.id join divisiones d on d.id=s.division_id where u.rol='preceptor' $fa group by u.id order by u.nombre")->fetchAll()as $r)
 echo '<p><b>'.h($r['nombre']).'</b><br>📞 '.h($r['telefono']?:'sin cargar').'<br><small>Cursos: '.h($r['cursos']).'</small></p>';
echo '<h3>Profesores</h3>';$pf=[];
$fm=$fa?str_replace('d.anio','m.anio',$fa):'';
foreach(q("select u.nombre,m.nombre mat,m.anio from docencia c join usuarios u on u.id=c.usuario_id join materias m on m.id=c.materia_id where 1 $fm order by u.nombre,m.anio")->fetchAll()as $r)$pf[$r['nombre']][]=$r['mat'].' ('.$r['anio'].'°)';
foreach($pf as $nom=>$ms)echo '<p><b>'.h($nom).'</b><br><small>'.h(implode(', ',$ms)).'</small></p>';
if($u['rol']!='alumno')echo '<a class="btn" href="contactos.php">Ver / editar</a>';
echo '</aside></div>';foot();
