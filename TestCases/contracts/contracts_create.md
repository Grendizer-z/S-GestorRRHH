**## Caso de prueba (con TDD): Creación de contrato.**



**- \*\*ID del caso de prueba:\*\* cp-contract-create-01.**

**- \*\*Modulo/caracteristica:\*\* contratos-creación de contratos.**

**- \*\*Descripción:\*\* Esta prueba verifica que el sistema permita registrar un nuevo contrato laboral y asociarlo correctamente a un colaborador existente en el sistema.**

**- \*\*Precondiciones:\*\*** 

  **- Usuario administrador registrado y logueado.**

  **- Colaborador existente en la base de datos (dueño del contrato).**

  **- Tener habilitada la ruta POST `/collaborators/{id}/contracts` (o el nombre de ruta `collaborators.contracts.store`).**

**- \*\*Pasos para la ejecución:\*\***

  **- Registrar y loguear al usuario administrador.**

  **- Crear un colaborador de prueba mediante Factory.**

  **- Enviar una petición POST a la ruta de creación de contrato asociada al ID del colaborador.**

  **- Verificar que el código de estado sea 200 (o redirección exitosa).**

  **- Revisar que el contrato aparezca en la tabla `contracts` vinculado al `collaborator\_id` correspondiente.**

**- \*\*Datos de entrada:\*\***

  **- contract\_type: fijo**

  **- start\_date: 2023-01-01**

  **- end\_date: 2023-12-31**

  **- position: Desarrollador Backend**

  **- salary: 2500000.50**

  **- status: activado**

**- \*\*Resultados esperados:\*\*** 

  **- El sistema registra el contrato satisfactoriamente y queda vinculado de forma permanente al colaborador indicado.**

**- \*\*Resultado real:\*\***

**- \*\*Estado:\*\***



