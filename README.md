Descripción General

Este proyecto corresponde a la "Evaluación Práctica #2", donde se aplicaron los conocimientos de "Git, GitHub y PHP" para construir un sistema funcional con ramas, commits y etiquetas (tags).

El sistema web incluye tres ejercicios funcionales desarrollados en PHP:

1. "Login básico" (inicio y cierre de sesión)  
2. "Cálculo de área y volumen" de figuras geométricas  
3. "Clasificación de triángulos"  

Cada módulo fue desarrollado en su propia rama y posteriormente fusionado a la rama principal `main`.

Ejercicios Desarrollados

Ejercicio 1 – Sistema de Login
- Archivo: `index.php`, `dashboard.php`, `logout.php`
- Permite iniciar sesión con credenciales fijas:
  - Usuario: "admin"  
  - Contraseña: "1245"  
- Redirige al panel principal (`dashboard.php`) y permite cerrar sesión.

Ejercicio 2 – Cálculo de Área y Volumen
- Archivo: `area_volumen.php`
- Permite calcular:
  - Área y perímetro de un rectángulo.
  - Área y volumen de un cilindro.
- Incluye validaciones para valores negativos o vacíos.

Ejercicio 3 – Clasificación de Triángulos
- Archivo: `triangulos.php`
- Clasifica un triángulo según sus lados:
  - Equilátero
  - Isósceles
  - Escaleno  
- Verifica que se cumpla la desigualdad triangular.

Flujo de Git Utilizado

Cada módulo fue desarrollado en su propia rama independiente, aplicando buenas prácticas de control de versiones.

"simbolo del sistema"
# Rama 1: Login
git checkout -b login
git add .
git commit -m "Sistema básico de login completado"
git checkout main
git merge login

# Rama 2: Área y volumen
git checkout -b area_volumen
git add .
git commit -m "Ejercicio de cálculo de área y volumen completado"
git checkout main
git merge area_volumen

# Rama 3: Clasificación de triángulos
git checkout -b triangulos
git add .
git commit -m "Ejercicio de clasificación de triángulos completado"
git checkout main
git merge triángulos.
