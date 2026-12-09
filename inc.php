<?php
require __DIR__.'/config.php';
ini_set('display_errors',1);error_reporting(E_ALL);
session_start();
function conectar($db=DB_NAME){return new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.($db?";dbname=$db":"").";charset=utf8mb4",DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}
if(basename($_SERVER['SCRIPT_NAME'])!='install.php'){try{$pdo=conectar();}catch(Exception $e){
 echo '<meta charset="utf-8"><h2>No se pudo conectar a la base de datos</h2><p>'.htmlspecialchars($e->getMessage()).'</p><p>Revisá DB_PORT y DB_PASS en config.php. Si es la primera vez, abrí <a href="install.php">install.php</a>.</p>';exit;}}
function q($s,$a=[]){global $pdo;$st=$pdo->prepare($s);$st->execute($a);return $st;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function me(){return $_SESSION['u']??null;}
function staff(){return in_array(me()['rol'],['creador','directivo']);}
function tema(){return '<script>document.documentElement.dataset.tema=localStorage.getItem("tema")||"claro"</script>';}
function btnTema(){return '<button type="button" class="tg" onclick="var t=document.documentElement.dataset.tema==\'oscuro\'?\'claro\':\'oscuro\';document.documentElement.dataset.tema=t;localStorage.setItem(\'tema\',t)">◐ Claro / Oscuro</button>';}
function misDivs(){$u=me();if(staff())return q('select id from divisiones')->fetchAll(PDO::FETCH_COLUMN);
 if($u['rol']=='alumno')return q('select division_id from alumnos where usuario_id=?',[$u['id']])->fetchAll(PDO::FETCH_COLUMN);
 return q('select division_id from asignaciones where usuario_id=?',[$u['id']])->fetchAll(PDO::FETCH_COLUMN);}
function inList($d){return $d?implode(',',array_map('intval',$d)):'0';}
function sinLeer(){$u=me();return (int)q("select count(distinct a.id) from avisos a join aviso_dest x on x.aviso_id=a.id where x.division_id in (".inList(misDivs()).") and a.autor_id<>? and a.id not in (select aviso_id from avisos_leidos where usuario_id=?)",[$u['id'],$u['id']])->fetchColumn();}
function head($t='Inicio'){$u=me();echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($t).' · C.E.N.</title><link rel="stylesheet" href="assets/style.css">'.tema().'</head><body><header><img src="assets/logo-claro.png" alt="Logo C.E.N."><b>Centro Educativo Nonogasta</b>';
if($u){$n=sinLeer();echo '<span>'.h($u['nombre']).' ('.h($u['rol']).')</span><a href="home.php">Inicio</a><a href="avisos.php">Avisos'.($n?' <span class="badge">'.$n.'</span>':'').'</a>';
 if($u['rol']!='alumno')echo '<a href="contactos.php">Docentes</a>';
 if(in_array($u['rol'],['creador','directivo','preceptor']))echo '<a href="asist_prof.php">Asist. docentes</a>';
 if(staff())echo '<a href="admin.php">Administrar</a>';echo '<a href="logout.php">Salir</a>';}
echo btnTema().'</header><main><h1>'.h($t).'</h1>';}
function foot(){echo '</main></body></html>';}
function need($roles=null){if(!me()){header('Location: index.php');exit;}if($roles&&!in_array(me()['rol'],$roles)){head('Sin acceso');echo '<p class="msg">No tenés permiso para ver esta sección.</p>';foot();exit;}}
function getDiv($id){return q('select * from divisiones where id=?',[$id])->fetch();}
function canDiv($id){$u=me();$d=getDiv($id);if(!$d)return false;if(staff())return true;
 if($u['rol']=='alumno'){$a=q('select d.anio from alumnos a join divisiones d on d.id=a.division_id where a.usuario_id=?',[$u['id']])->fetch();return $a&&$a['anio']==$d['anio'];}
 if(q('select 1 from asignaciones where usuario_id=? and division_id=?',[$u['id'],$id])->fetch())return true;
 return $u['rol']=='profesor'&&!empty($_SESSION['extra']);}
function canAnio($a){foreach(q('select id from divisiones where anio=?',[$a])->fetchAll()as $d)if(canDiv($d['id']))return true;return false;}
function divOrDie($id){need();if(!canDiv($id)){head('Sin acceso');echo '<p class="msg">Esta división no está habilitada para tu usuario.</p>';foot();exit;}return getDiv($id);}
function nomDiv($d){return $d['anio'].'° '.$d['nombre'];}
