\## Caso de prueba (con TDD): Validación de documento duplicado.



\- \*\*ID del caso de prueba:\*\* cp-create-02.

\- \*\*Modulo/caracteristica:\*\* colaboradores-creación de colaboradores.

\- \*\*Descripción:\*\* Esta prueba verifica que el sistema rechace la creación de un colaborador si el número de documento ya existe en la base de datos, garantizando la integridad de los registros.

\- \*\*Precondiciones:\*\* 

&nbsp; - Usuario registrado con rol de administrador.

&nbsp; - Usuario logueado en el sistema.

&nbsp; - Existencia previa de un colaborador con el `document\_number` "1192904893" en la tabla `collaborators`.

&nbsp; - Tener habilitada la ruta POST `/collaborator/create`.

\- \*\*Pasos para la ejecución:\*\*

&nbsp; - Registrar y loguear al usuario administrador.

&nbsp; - Enviar una petición POST a `/collaborator/create` con un número de documento que ya se encuentre registrado.

&nbsp; - Verificar que el código de estado de la respuesta sea 302 (Redirección por fallo de validación).

&nbsp; - Verificar que aparezcan errores de validación en la sesión para el campo `document\_number`.

&nbsp; - Confirmar en la base de datos que no se ha insertado un nuevo registro con el email del segundo intento.

\- \*\*Datos de entrada:\*\*

&nbsp; - first\_name: Carmen

&nbsp; - last\_name: Ospino

&nbsp; - document\_type: CC

&nbsp; - document\_number: 1192904893 (Duplicado)

&nbsp; - birth\_date: 17/09/2002

&nbsp; - email: carmen@gmail.com

&nbsp; - phone\_number: 3224949829

&nbsp; - adress: calle-11#7-50

\- \*\*Resultados esperados:\*\* 

&nbsp; - El sistema rechaza la solicitud y muestra un mensaje de error indicando que el documento ya está registrado. No se crea ningún registro duplicado.

\- \*\*Resultado real:\*\*

\- \*\*Estado:\*\*



