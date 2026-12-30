# RESUMEN FINAL DE PRUEBAS - HogarExpress
## Proyecto: HogarExpress - Ingenieria Web
## Responsable: Rincon
## Fecha: 29/12/2026
## Rama: feature/rincon-pruebas

## Pruebas realizadas:
1. Inicio.html - PASS
   - Cargo bien en Open in Integrated Browser.
   - Se vio: Bienvenido a HogarExpress, Agregar Productos, Registrarse.

2. Registrarse - FAIL
   - Al dar clic sale Failed to Load Page.
   - El boton busca Creacion_Usuario.html pero el archivo real es Creacion_Usuario.php

3. Agregar Productos - FAIL
   - Al dar clic manda al codigo Articulos.php
   - Se ve el codigo <?php porque necesita servidor XAMPP, no carga como pagina estatica.

## Conclusion:
- 1 prueba PASS, 2 pruebas FAIL por enlaces .html vs .php
- Se necesita corregir los enlaces en Inicio.html o usar servidor local.
