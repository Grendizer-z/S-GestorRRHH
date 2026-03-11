# 🏢 Sistema de Gestión de RRHH (HRMS)

Este es un sistema robusto desarrollado en **Laravel** para la administración de personal, diseñado para centralizar la información de colaboradores y el control de sus ciclos de contratación.

## 🚀 Características Principales

*   **Gestión de Colaboradores:** Registro completo de personal con validaciones de identidad única y soporte para *Soft Deletes*.
*   **Gestión de Contratos:** Control detallado de la relación laboral (cargos, salarios y fechas) mediante rutas anidadas.
*   **Seguridad y Roles:** Sistema de permisos basado en el rol `admin` utilizando el paquete `spatie/laravel-permission`.
*   **Extensiones y Ajustes:** Módulo integrado para el manejo de **Prórrogas** de contratos existentes.
*   **Finalización de Ciclo:** Funcionalidad para la **Terminación Anticipada** de contratos con registro de motivos y estados.


---

## 🧪 Suite de Pruebas (Testing)

El proyecto cuenta con una arquitectura de pruebas automatizadas que garantizan la integridad de los procesos de RRHH y la consistencia de los datos en el servidor.

### Ejecución de los Tests
Para correr la suite completa de pruebas, asegúrate de tener configurada tu base de datos de test y ejecuta:
```bash
php artisan test
```

# Detalle de Cobertura
## 👥 Módulo de Colaboradores (CollaboratorTest)
CRUD Completo: Verificación de creación, actualización, listado y eliminación lógica (Soft Deletes).
Validación de Identidad: Impide el registro de dos colaboradores con el mismo tipo y número de documento (Error 302/Redirect).
Seguridad: Validación de que solo usuarios con el rol admin pueden gestionar el personal.
Persistencia: Comprobación mediante assertDatabaseHas para asegurar que los datos se reflejen correctamente en el motor de datos.
📄 Módulo de Contratos (ContractTest)
Rutas Anidadas: Validación de creación y edición de contratos asociados estrictamente a un colaborador (/collaborators/{id}/contracts).
Validación de Campos: Control estricto sobre formatos de fecha (start_date, end_date) y tipos de datos numéricos para el salario.
Integridad de Referencia: Asegura que no se puedan asignar contratos a colaboradores inexistentes (Respuesta 404).
Manejo de Sesión: Verificación de assertSessionHasErrors cuando los datos de entrada son inválidos.
