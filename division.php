<?php require 'inc.php';$d=divOrDie((int)$_GET['d']);$id=$d['id'];
if($_FILES['hor']['name']??0){need(['creador','directivo','preceptor']);$e=strtolower(pathinfo($_FILES['hor']['name'],4));
 if(in_array($e,['jpg','jpeg','png','webp'])){foreach(glob("uploads/horario_$id.*")as $f)unlink($f);move_uploaded_file($_FILES['hor']['tmp_name'],"uploads/horario_$id.$e");}}
head('Curso '.$d['anio'].'.'.$d['nombre']);
$img=glob("uploads/horario_$id.*")[0]??null;
echo '<div class="box"><b>Horario</b> (tocá la imagen para agrandarla)<br>';
echo $img?'<img class="horario" src="'.h($img).'?'.filemtime($img).'" alt="Horario" onclick="this.classList.toggle(\'full\')">':'<p>Todavía no se cargó el horario.</p>';
if(in_array(me()['rol'],['creador','directivo','preceptor']))echo '<form method="post" enctype="multipart/form-data"><input type="file" name="hor" accept="image/*" required> <button>Subir horario</button></form>';
echo '</div><div class="grid">
<a class="card" href="asistencia.php?d='.$id.'">Asistencias<small>Diaria y análisis mensual</small></a>
<a class="card" href="libro.php?d='.$id.'&t=tema">Libro de temas<small>Por materia</small></a>
<a class="card" href="libro.php?d='.$id.'&t=examen">Libro de exámenes<small>Materia, día y temas</small></a>
<a class="card" href="notas.php?d='.$id.'">Notas<small>Planilla de calificaciones</small></a>
<a class="card" href="calendario.php?a='.$d['anio'].'">Calendario<small>Sin clases y recreación</small></a></div>';
echo '<h2>Alumnos</h2><div class="box"><table><tr><th>Nombre</th></tr>';
foreach(q('select nombre from alumnos where division_id=? order by nombre',[$id])->fetchAll() as $a)echo '<tr><td>'.h($a['nombre']).'</td></tr>';
echo '</table></div><a class="btn" href="anio.php?a='.$d['anio'].'">Volver</a>';foot();
