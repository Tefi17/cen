<?php
require 'inc.php';
need();

$u     = me();
$puede = in_array($u['rol'], ['creador', 'directivo', 'preceptor']);
$perm  = misDivs();

/* ---------- PUBLICAR AVISO ---------- */
if ($puede && isset($_POST['titulo'])) {
    $dv = array_intersect(
        array_map('intval', $_POST['divs'] ?? []),
        array_map('intval', $perm)
    );

    if ($dv) {
        q(
            'insert into avisos(autor_id,tipo,titulo,texto,fecha_ref) values(?,?,?,?,?)',
            [$u['id'], $_POST['tipo'], $_POST['titulo'], $_POST['texto'], $_POST['fecha_ref'] ?: null]
        );
        $aid = $pdo->lastInsertId();

        foreach ($dv as $x) {
            q('insert into aviso_dest values(?,?)', [$aid, $x]);
        }
    }
}

/* ---------- BORRAR AVISO ---------- */
if (isset($_POST['borrar'])) {
    $id = (int)$_POST['borrar'];

    if (staff() || q('select 1 from avisos where id=? and autor_id=?', [$id, $u['id']])->fetch()) {
        q('delete from avisos where id=?', [$id]);
        q('delete from aviso_dest where aviso_id=?', [$id]);
        q('delete from avisos_leidos where aviso_id=?', [$id]);
    }
}

/* ---------- LISTA DE AVISOS ----------
   CAMBIO: se quitó "join usuarios u" y el nombre del autor
   se trae con una subconsulta (campo "an"). */
$lista = q("
    select
        a.*,
        (select nombre from usuarios where id = a.autor_id) an,
        (select group_concat(
                    concat(d.anio, '.', d.nombre)
                    order by d.anio, d.nombre
                    separator ', '
                )
         from aviso_dest x
         join divisiones d on d.id = x.division_id
         where x.aviso_id = a.id) dest
    from avisos a
    where a.id in (
        select aviso_id
        from aviso_dest
        where division_id in (" . inList($perm) . ")
    )
    order by a.creado desc
")->fetchAll();

/* ---------- AVISOS YA LEÍDOS ---------- */
$leidos = q(
    'select aviso_id from avisos_leidos where usuario_id=?',
    [$u['id']]
)->fetchAll(PDO::FETCH_COLUMN);

foreach ($lista as $a) {
    q('insert ignore into avisos_leidos values(?,?)', [$a['id'], $u['id']]);
}

/* ---------- PÁGINA ---------- */
head('Avisos y recordatorios');

/* Formulario de nuevo aviso */
if ($puede) {
    echo '<form class="box chk" method="post">';
    echo '<b>Nuevo aviso</b><br>';
    echo '<select name="tipo">
            <option value="examen">Recordatorio de examen</option>
            <option value="mensaje">Mensaje informativo</option>
          </select> ';
    echo '<input name="titulo" placeholder="Título" required> ';
    echo '<input type="date" name="fecha_ref" title="Fecha del examen (opcional)"><br>';
    echo '<textarea name="texto" rows="3" style="width:100%;margin:6px 0" placeholder="Mensaje" required></textarea>';
    echo '<b>Enviar a:</b><br>';

    $divs = q(
        'select * from divisiones where id in (' . inList($perm) . ') order by anio,nombre'
    )->fetchAll();

    foreach ($divs as $d) {
        echo '<label><input type="checkbox" name="divs[]" value="' . $d['id'] . '"> '
           . h($d['anio'] . '.' . $d['nombre'])
           . '</label>';
    }

    echo '<br>';
    echo '<button type="button" onclick="document.querySelectorAll(\'[name=\\\'divs[]\\\']\').forEach(c=>c.checked=true)">Marcar todos</button> ';
    echo '<button>Publicar aviso</button>';
    echo '</form>';
}

/* Sin avisos */
if (!$lista) {
    echo '<p class="msg">No hay avisos.</p>';
}

/* Listado */
foreach ($lista as $a) {
    $icono = ($a['tipo'] == 'examen') ? '📝 ' : '📢 ';
    $nuevo = (!in_array($a['id'], $leidos) && $a['autor_id'] != $u['id'])
        ? '<span class="nuevo">NUEVO</span>'
        : '';
    $fecha = $a['fecha_ref'] ? ' · Fecha: ' . h($a['fecha_ref']) : '';

    echo '<div class="box">';
    echo '<b>' . $icono . h($a['titulo']) . '</b> ' . $nuevo . '<br>';
    echo '<small>'
       . h($a['an']) . ' · '
       . h($a['creado']) . ' · Para: '
       . h($a['dest'])
       . $fecha
       . '</small>';
    echo '<p>' . nl2br(h($a['texto'])) . '</p>';

    if (staff() || $a['autor_id'] == $u['id']) {
        echo '<form method="post">
                <button class="del" name="borrar" value="' . $a['id'] . '">Borrar</button>
              </form>';
    }

    echo '</div>';
}

foot();