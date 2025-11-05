<?php
// aqui se ubica el index.php - interactivo (se procesa en la misma página)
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
  
<h2>Ejercicio 1 — Patrón Factory</h2>
<div class="description">Crear personajes según el nivel (Fácil → Esqueleto, Intermedio → Guerrero, Difícil → Zombi). Usa el patrón Factory para crear la instancia correcta.</div>

<form method="post" class="form-row">
  <label class="small">Selecciona nivel:</label>
  <select name="nivel">
    <option value="facil">Fácil</option>
    <option value="intermedio">Intermedio</option>
    <option value="dificil">Difícil</option>
  </select>
  <input type="submit" class="primary" value="Crear Personaje">
</form>

<div class="output">
<?php
// En esta parte estan las interfaces y las clases
interface Personaje { public function atacar(); public function velocidad(); }

class Esqueleto implements Personaje {
  public function atacar(){ return "Esqueleto ataca con flechas."; }
  public function velocidad(){ return "Velocidad: Media."; }
}

class Guerrero implements Personaje {
  public function atacar(){ return "Guerrero ataca con espada y escudo."; }
  public function velocidad(){ return "Velocidad: Alta."; }
}

class Zombi implements Personaje {
  public function atacar(){ return "Zombi muerde a su oponente y tiene regeneración lenta."; }
  public function velocidad(){ return "Velocidad: Lenta."; }
}

// Fábrica (Factory) lo que hace es crear personajes según el nivel
class FabricaPersonajes {
  public static function crearPersonaje($nivel) {
    switch ($nivel) {
      case 'facil': return new Esqueleto();
      case 'intermedio': return new Guerrero();
      case 'dificil': return new Zombi();
      default: throw new Exception("Nivel no válido.");
    }
  }
}
// Condicion para la cracion de los personajes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nivel = $_POST['nivel'] ?? 'facil';
  try {
    $p = FabricaPersonajes::crearPersonaje($nivel);
    echo "Personaje creado para nivel: " . ucfirst($nivel) . "\n\n";
    echo "Ataque: " . $p->atacar() . "\n";
    echo $p->velocidad();
  } catch (Exception $e) {
    echo $e->getMessage();
  }
} else {
  echo "Selecciona un nivel y presiona 'Crear Personaje' para ver el resultado.";
}
?>
</div>

  </div>

  <div class="footer">Proyecto generado para prácticas - estilo Kódigo</div>
</div>
</body>
</html>
