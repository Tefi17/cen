<?php require 'inc.php';need();$a=(int)$_GET['a'];head($a.'° año');echo '<div class="grid">';
foreach(q('select * from divisiones where anio=? order by nombre',[$a])->fetchAll() as $d)if(canDiv($d['id']))echo '<a class="card" href="division.php?d='.$d['id'].'">'.h($a.'.'.$d['nombre']).'<small>Ver listado y carpetas</small></a>';
echo '<a class="card" href="calendario.php?a='.$a.'">Calendario<small>Sin clases y recreación</small></a></div><p><a class="btn" href="home.php">Volver</a></p>';foot();
