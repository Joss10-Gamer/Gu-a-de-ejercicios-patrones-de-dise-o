<?php
// index.php - interactivo (procesa en la misma página)
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patrones PHP - Interactivo</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <img src="../images/logo_kodigo.svg" alt="Kodigo logo">
    <div>
      <h1 style="margin:0;color:white">Patrones PHP - Interactivo</h1>
      <div class="small">Ejercicio demostrativo con formularios y procesamiento en la misma página</div>
    </div>
  </div>

  <div class="card">
  
<h2>Ejercicio 2 — Patrón Adapter</h2>
<div class="description">Simula abrir un archivo antiguo (Windows 7) y que Windows 10 lo acepte mediante un adaptador.</div>
<form method="post" class="form-row">
  <input type="submit" name="abrir" class="primary" value="Abrir archivo antiguo (Win7)">
</form>

<div class="output">
<?php
//Clase ouput lo que hace es reconoceer el archivo abierto
class ArchivoWin7 { public function abrirArchivo(){ return "Archivo abierto con formato antiguo (Win7)."; } }
interface SistemaOperativo { public function abrir(); }
class Windows10 implements SistemaOperativo { public function abrir(){ return "Windows 10: archivo abierto nativamente."; } }
class AdaptadorWin7to10 implements SistemaOperativo {
  private $archivo;
  public function __construct(ArchivoWin7 $archivo){ $this->archivo = $archivo; }
  public function abrir(){ return "Adaptador: " . $this->archivo->abrirArchivo(); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['abrir'])) {
  $archivo = new ArchivoWin7();
  $adapt = new AdaptadorWin7to10($archivo);
  echo $adapt->abrir();
} else {
  echo "Presiona 'Abrir archivo antiguo' para ver cómo el adaptador permite que Windows 10 lo acepte.";
}
?>
</div>

  </div>

  <div class="footer">Proyecto generado para prácticas - estilo Kódigo</div>
</div>
</body>
</html>
