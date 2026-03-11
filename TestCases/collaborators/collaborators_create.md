# Sistema Gestor de RRHH.

## Caso de prueba (con TDD): Creación de colaborador.

- **ID del caso de prueba:** cp-create-01.
- **Modulo/caracteristica:** colaboradores-creación de colaboradores.
- **Descripción:** Esta prueba verifica que el usuario pueda crear colaboradores en el sistema gestor de RRHH, cuando los datos son validos.
- **Precondiciones:** 
  - Usuario registrado.
  - Usuario logueado.
  - Tener la ruta /collaborator/create
  - Los datos de first_name, last_name, document_type, document_number, birth_date, email, phone_number, adress.
- **Pasos para la ejecución:**
  - Registrar el usuario.
  - Loguear al usuario.
  - Navegar en el modulo de colaboradores en /collaborator.
  - Crear un nuevo colaborador en /collaborator/create.
  - Verificar que el codigo de estado sea 201.
  - Revisar que el colaborador se ha creado en la tabla collaborators en la base de datos.
- **Datos de entrada:**
  - first_name: Carlos
  - last_name: Ospino
  - document_type: CC
  - document_number: 1192904893
  - birth_date: 29/01/2001
  - email: futbolalucard@gmail.com
  - phone_number: 3122305651
  - adress: calle-11#7-50
- **Resultados esperados:** 
  - El sistema ha registrado un nuevo colaborador exitosamente.
- **Resultado real:**
- **Estado:**

