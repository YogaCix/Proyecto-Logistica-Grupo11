# Sistema de Gestión de Envíos — Logística Integral Perú

## 1. Descripción del proyecto
Solución contenerizada para la gestión y consulta en tiempo real de envíos de **Logística Integral Perú**. El sistema permite visualizar el estado de las órdenes registradas (`Entregado`, `En tránsito`, `Pendiente`) mediante una interfaz web conectada a una base de datos relacional persistente.

### Arquitectura del sistema
El entorno se despliega mediante **Docker Compose** sobre una red aislada (`logistica-network`) compuesta por dos servicios:
* **Servidor Web y Aplicación (`web-logistica`):** Imagen personalizada (`logistica-web:1.0`) basada en **Apache + PHP 8.4** con la extensión `mysqli` habilitada. Sirve la aplicación desde el directorio local `./www` mediante un *Bind Mount* para reflejar cambios en el código en tiempo real sin reconstruir la imagen.
* **Base de Datos (`mysql-logistica`):** Imagen oficial **MySQL 8.4**, inicializada automáticamente con la estructura y los 10 registros base (`ENV001` – `ENV010`), respaldada por un volumen nombrado (`logistica-data`).

---

## 2. Requisitos previos
Antes de ejecutar el proyecto, asegúrate de contar con las siguientes herramientas instaladas en tu equipo:
* **Docker Desktop** (en Windows/macOS) o **Docker Engine** (en Linux)
* **Docker Compose v2** (`docker compose`)
* **Git**

---

## 3. Configuración inicial
1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/YogaCix/Proyecto-Logistica-Grupo11.git
   cd Proyecto-Logistica-Grupo11
   ```

2. **Configurar las variables de entorno:**
   Crea el archivo `.env` a partir de la plantilla `.env.example`:
   ```bash
   cp .env.example .env
   ```
   *(En Windows PowerShell también puedes usar `copy .env.example .env`).*

3. **Definir credenciales:**
   Abre el archivo `.env` con tu editor de texto y asigna las contraseñas correspondientes para la base de datos (`MYSQL_ROOT_PASSWORD`, `MYSQL_PASSWORD`, etc.) antes de levantar los contenedores.

---

## 4. Levantamiento del ambiente
Desde la raíz del proyecto (donde se encuentra `docker-compose.yml`), construye la imagen personalizada y levanta los servicios en segundo plano:

```bash
docker compose up -d --build
```

Este comando realiza automáticamente:
* La construcción de la imagen `logistica-web:1.0` a partir del `Dockerfile`.
* La creación de la red personalizada `logistica-network` y el volumen persistente `logistica-data`.
* El arranque de MySQL 8.4 con verificación de salud (`healthcheck`) y la carga inicial de datos, seguido del inicio del servidor Apache/PHP.

---

## 5. Direcciones de acceso
Una vez que ambos contenedores estén activos y saludables, puedes acceder a los servicios mediante las siguientes direcciones:

* **Página principal (Inicio):** [http://localhost:8090/](http://localhost:8090/)
* **Listado y estado de envíos:** [http://localhost:8090/envios.php](http://localhost:8090/envios.php)
* **Base de datos MySQL (acceso externo desde el host):** `localhost` en el puerto **`3308`** *(internamente dentro de la red Docker opera en el puerto `3306` bajo el nombre de servicio `mysql`)*.

---

## 6. Comandos de administración
Para gestionar y monitorear el estado de los contenedores del proyecto, utiliza los siguientes comandos desde la raíz del repositorio:

* **Ver el estado de los contenedores y puertos:**
  ```bash
  docker compose ps
  ```
* **Visualizar los registros (logs) en tiempo real:**
  ```bash
  docker compose logs -f
  ```
* **Detener y eliminar los contenedores y la red (conservando los datos):**
  ```bash
  docker compose down
  ```

---

## 7. Persistencia de datos
El almacenamiento de MySQL está vinculado al volumen nombrado **`logistica-data`**, lo que garantiza que la información sobreviva al reinicio o eliminación de los contenedores. Es fundamental diferenciar los dos comandos de apagado:

* **`docker compose down` (Conserva los datos):**
  Detiene y elimina los contenedores (`web-logistica` y `mysql-logistica`) junto con la red `logistica-network`, **pero mantiene intacto el volumen `logistica-data`**. Al volver a ejecutar `docker compose up -d`, todos los registros creados o modificados previamente (por ejemplo, el envío `ENV011`) seguirán disponibles.

* **`docker compose down -v` (Elimina volumen y datos):**
  Detiene y elimina los contenedores, la red **y también borra el volumen `logistica-data`** (bandera `-v` / `--volumes`). Al eliminar el volumen, se pierde toda la información almacenada en la base de datos; la próxima vez que se levante el proyecto, MySQL volverá a ejecutarse desde cero cargando únicamente los 10 registros iniciales.