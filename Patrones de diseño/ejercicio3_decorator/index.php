<?php
// index.php - interactivo (tambien se procesa en la misma página)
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
  
<h2>Ejercicio 3 — Patrón Decorator</h2>
<div class="description">Añadir armas a personajes usando decoradores. Elige personaje y arma.</div>

<form method="post" class="form-row">
  <label class="small">Personaje:</label>
  <select name="personaje">
    <option value="guerrero">Guerrero</option>
    <option value="mago">Mago</option>
  </select>

  <label class="small">Arma:</label>
  <select name="arma">
    <option value="espada">Espada</option>
    <option value="arco">Arco</option>
  </select>

  <input type="submit" class="primary" value="Aplicar Arma">
</form>

<div class="output">
<?php
//se encuentran la clase "Espada" y la clase "Arco" 
interface Personaje { public function descripcion(); }
class Guerrero implements Personaje { public function descripcion(){ return "Guerrero básico"; } }
class Mago implements Personaje { public function descripcion(){ return "Mago básico"; } }

abstract class ArmaDecorator implements Personaje {
  protected $personaje;
  public function __construct(Personaje $p){ $this->personaje = $p; }
  abstract public function descripcion();
}

class Espada extends ArmaDecorator {
  public function descripcion(){ return $this->personaje->descripcion() . " con Espada (daño físico)"; }
}
class Arco extends ArmaDecorator {
  public function descripcion(){ return $this->personaje->descripcion() . " con Arco (ataque a distancia)"; }
}
// agregue tanto el personaje como su arma (inspirado un poco en minecraft)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $p = $_POST['personaje'] ?? 'guerrero';
  $a = $_POST['arma'] ?? 'espada';

  $personajeObj = ($p === 'mago') ? new Mago() : new Guerrero();
  if ($a === 'espada') $personajeObj = new Espada($personajeObj);
  else $personajeObj = new Arco($personajeObj);

  echo "Resultado: " . $personajeObj->descripcion();
} else {
  echo "Elige un personaje y un arma. Presiona 'Aplicar Arma' para ver la combinación.";
}
?>
</div>

  </div>

  <div class="footer">Proyecto generado para prácticas - estilo Kódigo</div>
</div>
</body>
</html>
