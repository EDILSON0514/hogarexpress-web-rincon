# HogarExpress - Especificación de Requisitos

## 1. Información general

Proyecto: HogarExpress
Asignatura: Ingeniería Web
Docente: Pedro Daniel Ospina Arias
Fecha: 27 de diciembre de 2026
Versión: 1.0 - Propuesta inicial

## 2. Objetivo

Desarrollar una aplicación web Full-Stack
para gestionar artículos, usuarios, pedidos
y despachos, mediante una arquitectura
desacoplada, segura y mantenible.

La solución integrará Frontend, Backend,
API REST, base de datos y un componente
desplegado en infraestructura Cloud gratuita.

## 3. Alcance

El sistema permitirá:

- Autenticar usuarios.
- Administrar usuarios y permisos.
- Gestionar artículos.
- Registrar y despachar pedidos.
- Consultar historiales.
- Generar reportes administrativos.
- Consumir servicios mediante API REST.

## 4. Requisitos funcionales

| ID | Requisito | Prioridad | Responsable |
|---|---|---|---|
| RF-01 | Inicio y cierre de sesión | Alta | Alex |
| RF-02 | Gestión de usuarios y roles | Alta | Alex |
| RF-03 | Bloqueo y desbloqueo de operadores | Alta | Alex |
| RF-04 | CRUD de artículos | Alta | Elkin |
| RF-05 | Registro y despacho de pedidos | Alta | Elkin |
| RF-06 | Consulta del historial | Media | Elkin |
| RF-07 | Cuatro vistas funcionales | Alta | Santos |
| RF-08 | Consumo de API REST | Alta | Santos y Elkin |
| RF-09 | Reportes administrativos | Media | Alex |
| RF-10 | Integración Cloud | Alta | Rincón |

## 5. Criterios de aceptación funcionales

### RF-01
El usuario podrá iniciar sesión con
credenciales válidas y cerrar sesión.

### RF-02
El administrador podrá gestionar usuarios.
Los operadores no podrán acceder a
funciones administrativas.

### RF-03
El administrador podrá bloquear y desbloquear
operadores. Un operador bloqueado no podrá
iniciar sesión ni continuar utilizando
una sesión previamente abierta.

### RF-04
La API permitirá crear, consultar,
actualizar y eliminar artículos.

### RF-05
El sistema permitirá registrar pedidos
y gestionar sus despachos.

### RF-06
Los usuarios autorizados podrán consultar
el historial de despachos.

### RF-07
Existirán al menos cuatro vistas funcionales,
responsivas e integradas con la API.

### RF-08
El Frontend consumirá servicios REST
utilizando solicitudes HTTP.

### RF-09
El administrador podrá generar reportes
del historial de pedidos y despachos.

### RF-10
Al menos un componente del sistema
funcionará en infraestructura Cloud gratuita.

## 6. Requisitos no funcionales

| ID | Requisito | Prioridad |
|---|---|---|
| RNF-01 | Seguridad de autenticación | Alta |
| RNF-02 | Control de acceso por roles | Alta |
| RNF-03 | Arquitectura desacoplada | Alta |
| RNF-04 | Código limpio y modular | Alta |
| RNF-05 | Diseño responsivo | Alta |
| RNF-06 | Integridad de datos | Alta |
| RNF-07 | Manejo de errores HTTP | Alta |
| RNF-08 | Pruebas automatizadas | Alta |
| RNF-09 | Uso de Cloud Free Tier | Alta |
| RNF-10 | Trazabilidad mediante Git | Alta |

## 7. Criterios de calidad

El proyecto deberá cumplir:

- Validación de entradas.
- Contraseñas almacenadas mediante hash.
- Restricción de operaciones por roles.
- Separación entre Frontend y Backend.
- Código modular y mantenible.
- Manejo estructurado de errores.
- Persistencia confiable de datos.
- Diseño adaptable a diferentes pantallas.
- Pruebas funcionales y automatizadas.
- Documentación técnica actualizada.

## 8. Requisitos técnicos del ACA

### Frontend

- Framework moderno basado en componentes.
- Mínimo cuatro vistas funcionales.
- Consumo asíncrono de API REST.
- Validaciones y diseño responsivo.

### Backend

- Framework de desarrollo web.
- API RESTful.
- CRUD completo de dos entidades relacionadas.
- Persistencia en base de datos.
- Validaciones y códigos de estado HTTP.
- Documentación de endpoints.

### Cloud

- AWS, Google Cloud u Oracle Cloud.
- Utilización de recursos Free Tier.
- Al menos un componente desplegado.
- Evidencia de conectividad y configuración.
- Justificación técnica del costo cero.

### Pruebas

- Mínimo ocho peticiones de API.
- Métodos GET, POST, PUT/PATCH y DELETE.
- Casos exitosos y casos de error.
- Aserciones automáticas.
- Mínimo cuatro pruebas automatizadas.
- Validación funcional del Frontend.
- Matriz de pruebas y evidencias.

## 9. Organización del equipo

Alex:
Integración, usuarios, permisos,
arquitectura y documentación general.

Elkin:
Backend, API REST, persistencia,
modelo de datos y endpoints.

Santos:
Frontend, componentes, responsividad
y consumo de servicios.

Rincón:
Cloud, pruebas automatizadas,
validación y evidencias.

Todos los integrantes participarán
en la sustentación técnica.

## 10. Entregables académicos

- Documento de arquitectura.
- Diagrama C4 o de componentes.
- Modelo entidad-relación.
- Matriz de responsabilidades.
- Código Frontend y Backend.
- API REST documentada.
- Esquema de base de datos.
- Evidencias de despliegue Cloud.
- Colección de pruebas.
- Matriz de resultados.
- Informe final PDF.
- Video de sustentación de máximo 5 minutos.
- Repositorio Git con commits individuales.

## 11. Estado del documento

Estado: Borrador para revisión del equipo.

Pendiente:

- Aprobar los requisitos funcionales.
- Confirmar las dos entidades del CRUD.
- Definir el stack tecnológico definitivo.
- Completar el modelo entidad-relación.
- Elaborar el diagrama de arquitectura.
- Validar los contratos de API.
- Revisar los criterios de aceptación.

## 12. Referencia académica

Corporación Unificada Nacional de Educación
Superior (CUN).

Actividad de Conocimiento Aplicado (ACA):
Creación e Implementación de Sitio Web
Full-Stack con Enfoque en Desarrollo
en la Nube y Suite de Validación.

Asignatura: Ingeniería Web.
Docente: Pedro Daniel Ospina Arias.