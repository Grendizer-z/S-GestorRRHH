## Caso de prueba (con TDD): Actualización de colaborador.

- **ID del caso de prueba:** cp-update-01.
- **Modulo/caracteristica:** colaboradores-actualización de información.
- **Descripción:** Esta prueba verifica que el sistema permita modificar los datos de un colaborador existente en la base de datos cuando se envían datos válidos.
- **Precondiciones:** 
  - Usuario registrado con rol de administrador.
  - Usuario logueado.
  - Existencia de un colaborador previo en la tabla `collaborators`.
  - Tener habilitada la ruta POST `/collaborator/update/{id}`.
- **Pasos para la ejecución:**
  - Registrar y loguear al usuario administrador.
  - Crear un colaborador inicial mediante un Factory o seeder.
  - Enviar una petición POST a la ruta de actualización con los nuevos datos.
  - Verificar que el código de estado sea 200 (OK).
  - Consultar la base de datos para confirmar que los campos `document_number` y `email` coinciden con los nuevos valores para ese ID.
- **Datos de entrada (Nuevos valores):**
  - first_name: Carlos
  - last_name: Ospino
  - document_type: CC
  - document_number: 1192904893
  - birth_date: 29/01/2001
  - email: futbolalucard@gmail.com
  - phone_number: 3122305651
  - adress: calle-11#7-50
- **Resultados esperados:** 
  - El sistema actualiza el registro del colaborador satisfactoriamente sin crear un nuevo registro duplicado.
- **Resultado real:**
- **Estado:**

