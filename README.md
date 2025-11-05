Guía de Ejercicios – Patrones de Diseño en PHP

Proyecto en php que contiene 4 ejercicios sobre los patrones de diseño en PHP. Cada ejercicio incluye una interfaz y estan crados deacuerdo a lo que se pide
Estructura del proyecto

...
patrones_php_interactivo_v2/
 ├── css/
 │    └── style.css
 ├── images/
 │    └── logo_kodigo.svg
 ├── ejercicio1_factory/
 │    └── index.php
 ├── ejercicio2_adapter/
 │    └── index.php
 ├── ejercicio3_decorator/
 │    └── index.php
 └── ejercicio4_strategy/
      └── index.php
 ...     
## Descripción de los ejercicios

### Ejercicio 1 — Factory
Permite seleccionar un nivel del juego (Fácil, Intermedio, Difícil) y crea un personaje apropiado: `Esqueleto` (Fácil), `Guerrero` (Intermedio), `Zombi` (Difícil). La fábrica encapsula la lógica de instanciación.

### Ejercicio 2 — Adapter
Simula la apertura de un archivo antiguo (Windows 7) y utiliza un adaptador para que el sistema (Windows 10) lo acepte, demostrando cómo traducir interfaces incompatibles.

### Ejercicio 3 — Decorator
Permite elegir un personaje (Guerrero o Mago) y añadir un arma (Espada o Arco) mediante decoradores, modificando comportamiento sin cambiar la clase original.

### Ejercicio 4 — Strategy
Permite seleccionar la forma de salida de un mensaje (Consola, JSON, TXT). Cada estrategia encapsula el algoritmo de salida.

Instrucciones para poder ejecutar el proyecto en la pc o mac

1. Descargar y extraer el ZIP.  
2. Abrir la carpeta en Visual Studio Code o mover el proyecto a la carpeta `htdocs`/`www` de tu servidor local (XAMPP, Laragon, el ejercicio fue probado en xampp pero sirve en los dos).  
3. Para usar el servidor integrado de PHP, desde la carpeta del ejercicio (por ejemplo `ejercicio1_factory`) ejecutar:
   ```bash
   php -S localhost:8000
   ```
   Luego abrir `http://localhost:8000/index.php` en tu navegador.
4. Probar cada formulario interactivo: seleccionar opciones y presionar los botones para ver la salida estilizada.

Proyecto realizado por Josue Naves
