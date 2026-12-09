<?php require 'inc.php';
try{$p=conectar(null);}catch(Exception $e){exit('<meta charset="utf-8"><h2>No se pudo conectar a MySQL</h2><p>'.htmlspecialchars($e->getMessage()).'</p><p>Revisá DB_PORT y DB_PASS en config.php y que MySQL esté iniciado en MAMP.</p>');}
$p->exec("CREATE DATABASE IF NOT EXISTS ".DB_NAME." CHARACTER SET utf8mb4;USE ".DB_NAME);
foreach(['calendario','avisos_leidos','aviso_dest','avisos','asistencia_prof','docencia','asistencias','notas','libro','asignaciones','alumnos','materias','divisiones','usuarios']as $t)$p->exec("DROP TABLE IF EXISTS $t");
$p->exec("CREATE TABLE usuarios(id INT AUTO_INCREMENT PRIMARY KEY,usuario VARCHAR(40) UNIQUE,clave VARCHAR(255),nombre VARCHAR(100),rol ENUM('creador','directivo','preceptor','profesor','alumno'),clave_extra VARCHAR(255) NULL,telefono VARCHAR(30) NULL);
CREATE TABLE divisiones(id INT AUTO_INCREMENT PRIMARY KEY,anio TINYINT,nombre VARCHAR(10));
CREATE TABLE materias(id INT AUTO_INCREMENT PRIMARY KEY,anio TINYINT,nombre VARCHAR(80));
CREATE TABLE alumnos(id INT AUTO_INCREMENT PRIMARY KEY,nombre VARCHAR(100),division_id INT,usuario_id INT NULL);
CREATE TABLE asignaciones(usuario_id INT,division_id INT,PRIMARY KEY(usuario_id,division_id));
CREATE TABLE docencia(usuario_id INT,materia_id INT,PRIMARY KEY(usuario_id,materia_id));
CREATE TABLE asistencias(alumno_id INT,fecha DATE,estado CHAR(1),materia_id INT DEFAULT 0,PRIMARY KEY(alumno_id,fecha,materia_id));
CREATE TABLE asistencia_prof(usuario_id INT,fecha DATE,estado CHAR(1),PRIMARY KEY(usuario_id,fecha));
CREATE TABLE libro(id INT AUTO_INCREMENT PRIMARY KEY,division_id INT,materia_id INT,tipo ENUM('tema','examen'),fecha DATE,texto TEXT,autor_id INT);
CREATE TABLE notas(id INT AUTO_INCREMENT PRIMARY KEY,alumno_id INT,materia_id INT,titulo VARCHAR(120),nota DECIMAL(3,1),fecha DATE,prof_id INT);
CREATE TABLE avisos(id INT AUTO_INCREMENT PRIMARY KEY,autor_id INT,tipo VARCHAR(10),titulo VARCHAR(120),texto TEXT,fecha_ref DATE NULL,creado DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE aviso_dest(aviso_id INT,division_id INT,PRIMARY KEY(aviso_id,division_id));
CREATE TABLE avisos_leidos(aviso_id INT,usuario_id INT,PRIMARY KEY(aviso_id,usuario_id));
CREATE TABLE calendario(id INT AUTO_INCREMENT PRIMARY KEY,anio TINYINT,fecha DATE,tipo VARCHAR(12),descripcion VARCHAR(200));");
$pdo=conectar();
foreach([[1,'Matemática','Lengua y Literatura','Inglés','Biología','Dibujo Técnico'],[2,'Matemática','Lengua y Literatura','Inglés','Física','Taller'],[3,'Matemática','Lengua y Literatura','Inglés','Programación','Electrónica'],[4,'Matemática','Lengua y Literatura','Inglés','Programación','Electrónica','Redes de Datos'],
[5,'Matemática','Tecnología de Control I','Prácticas Profesionalizantes I','Prácticas Profesionalizantes II','Autogestión','Redes de Datos','Inglés','Lengua y Literatura','Programación','Instalación y Mantenimiento','Metodología de Investigación','Electrónica'],[6,'Matemática','Lengua y Literatura','Inglés','Programación','Electrónica','Proyecto Final']]as $m){$a=array_shift($m);foreach($m as $n)q('insert into materias(anio,nombre) values(?,?)',[$a,$n]);}
$nom=['Ana','Bruno','Carla','Diego'];
for($a=1;$a<=6;$a++)foreach(['1ra','2da']as $dv){q('insert into divisiones(anio,nombre) values(?,?)',[$a,$dv]);$id=$pdo->lastInsertId();foreach($nom as $n)q('insert into alumnos(nombre,division_id) values(?,?)',["$n Alumno $a.$dv",$id]);}
function u($us,$cl,$no,$ro,$ex=null,$tel=null){q('insert into usuarios(usuario,clave,nombre,rol,clave_extra,telefono) values(?,?,?,?,?,?)',[$us,password_hash($cl,PASSWORD_DEFAULT),$no,$ro,$ex?password_hash($ex,PASSWORD_DEFAULT):null,$tel]);return $GLOBALS['pdo']->lastInsertId();}
function asig($uid,$anios){foreach($anios as $a)foreach(q('select id from divisiones where anio=?',[$a])->fetchAll()as $d)q('insert ignore into asignaciones values(?,?)',[$uid,$d['id']]);}
function doc($uid,$a,$n){$m=q('select id from materias where anio=? and nombre=?',[$a,$n])->fetch();if($m)q('insert ignore into docencia values(?,?)',[$uid,$m['id']]);}
u('creador','creador123','Creador del sistema','creador');u('directivo','dir123','Directivo Demo','directivo');
asig(u('preceptor5','prec123','Preceptora de 5° y 6° año','preceptor',null,'3825-555101'),[5,6]);
asig(u('preceptor1','prec123','Preceptora de 1° a 4° año','preceptor',null,'3825-555102'),[1,2,3,4]);
$pf=u('profesor','prof123','Prof. Laura Díaz','profesor','extra123','3825-555201');asig($pf,[5]);doc($pf,5,'Matemática');doc($pf,5,'Inglés');
$p2=u('profesor2','prof123','Prof. Marcos Ruiz','profesor','extra123','3825-555202');asig($p2,[4,5]);doc($p2,5,'Programación');doc($p2,5,'Electrónica');doc($p2,4,'Programación');
foreach([['alumno4',4],['alumno5',5]]as [$us,$a]){$uid=u($us,'alum123',"Ana Alumno $a.1ra",'alumno');q('update alumnos set usuario_id=? where nombre=?',[$uid,"Ana Alumno $a.1ra"]);}
echo '<meta charset="utf-8"><h2>Base de datos instalada.</h2><p><a href="index.php">Ir al login</a>. Borrá o protegé install.php cuando termines.</p>';
