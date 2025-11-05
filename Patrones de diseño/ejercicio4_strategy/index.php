<?php
// Inicio del index php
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
  
<h2>Ejercicio 4 — Patrón Strategy</h2>
<div class="description">Mostrar un mensaje usando distintas estrategias: Consola (echo), JSON o archivo TXT.</div>

<form method="post" class="form-row">
  <label class="small">Tipo de salida:</label>
  <select name="tipo">
    <option value="consola">Consola</option>
    <option value="json">JSON</option>
    <option value="txt">TXT (archivo)</option>
  </select>
  <input type="submit" class="primary" value="Mostrar Salida">
</form>

<div class="output">
<?php
// aqui se encuentran las clases SalidaConsola SalidaJson y SalidaTXT 
interface EstrategiaSalida { public function mostrar($mensaje); }
class SalidaConsola implements EstrategiaSalida { public function mostrar($m){ echo "Consola: " . $m; } }
class SalidaJSON implements EstrategiaSalida { public function mostrar($m){ echo json_encode(["mensaje"=>$m]); } }
class SalidaTXT implements EstrategiaSalida { public function mostrar($m){
  $archivo = __DIR__ . DIRECTORY_SEPARATOR . 'mensaje.txt';
  file_put_contents($archivo, $m);
  echo "Mensaje guardado en: " . basename($archivo);
}}

class Contexto {
  private $estr;
  public function __construct(EstrategiaSalida $e){ $this->estr = $e; }
  public function ejecutar($m){ $this->estr->mostrar($m); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tipo = $_POST['tipo'] ?? 'consola';
  $mensaje = "Hola desde Strategy Pattern! (generado en PHP)";

  if ($tipo === 'json') $estr = new SalidaJSON();
  elseif ($tipo === 'txt') $estr = new SalidaTXT();
  else $estr = new SalidaConsola();

  $ctx = new Contexto($estr);
  $ctx->ejecutar($mensaje);
} else {
  echo "Selecciona un tipo de salida y presiona 'Mostrar Salida'.";
}
?>
</div>

  </div>

  <div class="footer">Proyecto generado para prácticas - estilo Kódigo</div>
</div>
</body>
</html>
