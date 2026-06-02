# MÓ**DULO** **DE** **AUTENTICACI**ÓN **AVANZADA** **CON** **DOBLE** **FACTOR** **DE** **SEGURIDAD** (2FA)
👥 **INTEGRANTES** **DEL** **PROYECTO**
Integrante 1: [Obed Alvarado] -- Cédula / Identificación: [8-1015-90]

Integrante 2: [Juan Segundo] -- Cédula / Identificación: [0-000-0000]

## 🚀 **CARACTER**Í**STICAS** **CLAVE** **DEL** **SISTEMA**
Seguridad Anti-**CSRF**: Mitigación de ataques de falsificación de solicitudes mediante tokens criptográficos efímeros en el login.

Sanitización de Entradas: Filtrado perimetral contra **SQL** Injection y **XSS** mediante técnicas de limpieza estática.

Algoritmo **TOTP**: Generación y validación de claves dinámicas basadas en tiempo con soporte Base32 de grado industrial (Google Authenticator).

Bitácora de Auditoría: Registro cronológico e inmutable de eventos de seguridad dentro de la base de datos.

## 📦 **ESTRUCTURA** Y **COMPONENTES** **DEL** **PROYECTO**
El ecosistema se divide de forma limpia bajo una arquitectura modular:

[Directorio] vendor/        --> Librerías de terceros administradas por Composer.

[Archivo] vendor/autoload.php--> Mapeador automático de clases e interfaces.

[Archivo] **DB**.php            --> Patrón Singleton y conexión nativa **PDO** a MySQL.

[Archivo] AuthAdmin.php     --> Controlador lógico de consultas y auditoría orientada a objetos.

[Archivo] Sanitizador.php   --> Componente de seguridad para filtrado perimetral de inputs.

[Archivo] login.php         --> Fase 1: Formulario primario, validación de hash y control **CSRF**.

[Archivo] activar_2fa.php   --> Fase Intermedia: Enlace, inyección del Código **QR** y clave manual.

[Archivo] verificar_2fa.php  --> Fase 2: Autenticación continua por validación de Token **TOTP**.

[Archivo] index.php         --> Dashboard o panel interno protegido (Vista Privada).

[Archivo] logout.php        --> Destrucción segura de sesiones globales y cookies del navegador.

## 🗺️ **FLUJO** LÓ**GICO** **DE** **CONTROL** (**COMPACTO**)

![Diagrama del Sistema](diagrama%20auth%202fa.png)

## 💾 **ESPECIFICACI**ÓN **DE** **LA** **BASE** **DE** **DATOS** (company_info)
El sistema opera sobre el motor relacional InnoDB para garantizar la consistencia transaccional:

👤 **TABLA**: usuarios
Almacena las credenciales principales y la semilla simétrica para el cálculo del segundo factor.

id (**INT**, 11): **PRIMARY** **KEY**, AUTO_INCREMENT. Identificador único de cada usuario.

Nombre (**VARCHAR**, 100): **NOT** **NULL**. Nombre completo del operador.

Usuario (**VARCHAR**, 150): **UNIQUE**, **NOT** **NULL**. Correo electrónico de acceso (sanitizado).

HashMagic (**VARCHAR**, 255): **NOT** **NULL**. Contraseña encriptada con PASSWORD_BCRYPT.

Sexo (**CHAR**, 1): **DEFAULT** **NULL**. Identificador de género (M / F).

secret_2fa (**VARCHAR**, 16): **DEFAULT** **NULL**. Semilla Base32 para **TOTP**. Si es **NULL**, gatilla el enrolamiento.

📝 **TABLA**: login_audit
Bitácora inmutable para seguridad forense y rastreo perimetral de intentos de accesos.

id (**INT**, 11): **PRIMARY** **KEY**, AUTO_INCREMENT. Identificador único del evento indexado.

username (**VARCHAR**, 255): **NOT** **NULL**. Identidad o correo electrónico del actor.

ipRemoto (**VARCHAR**, 45): **NOT** **NULL**. Dirección **IP** de procedencia ($_SERVER[**REMOTE_ADDR**]).

status (**VARCHAR**, 50): **NOT** **NULL**. Estado registrado (fail, 2fa_pending, 2fa_activated, 2fa_success).

deteccion_anomalia (**TINYINT**, 1): **DEFAULT** 0. Bandera lógica preventiva (1 = Alerta, 0 = Normal).

fecha (**TIMESTAMP**): **DEFAULT** CURRENT_TIMESTAMP. Fecha y hora exacta automatizada por el servidor MySQL.

## 🛠️ **GU**ÍA **DE** **INSTALACI**ÓN RÁ**PIDA**
Siga estos pasos cronológicos para inicializar el proyecto de manera local:

## 1 **UBICACI**ÓN **DEL** **PROYECTO**:
Mueva la carpeta contenedora ****EJEMPLOAUTH**** al directorio de publicación raíz de su servidor web local:

En WampServer: C:/wamp64/www/

En **XAMPP**: C:/xampp/htdocs/

## 2 **MONTAJE** **DE** **BASE** **DE** **DATOS**:

Ingrese a phpMyAdmin ([http://localhost/phpmyadmin/).](http://localhost/phpmyadmin/).)

Cree una base de datos con el nombre exacto de **company_info** utilizando el cotejamiento **utf8mb4_general_ci**.

Seleccione la base de datos recién creada, diríjase a la pestaña ****SQL****, copie las sentencias de creación estructuradas para las tablas **usuarios** y **login_audit** y ejecútelas.

## 3 **INSTALACI**ÓN **DE** **DEPENDENCIAS** **CRIPTOGR**Á**FICAS**:
Abra la terminal de su sistema operativo (**CMD** o PowerShell), navegue a la ubicación exacta de la carpeta raíz de la aplicación y descargue los paquetes de Sonata Project ejecutando Composer:

```
cd C:/wamp64/www/EJEMPLOAUTH
```
composer install

## 4 **PRUEBA** **DE** **ACCESO**:
Abra una pestaña limpia en su navegador preferido e ingrese a la siguiente dirección de red local:
[http://localhost/**EJEMPLOAUTH**/login.php](http://localhost/**EJEMPLOAUTH**/login.php)

💡 **NOTA** **DE** **DEPURACI**ÓN: Ante cambios directos sobre la lógica estructural de los archivos o reestructuración de variables globales, recuerde limpiar la caché de redirección del navegador utilizando la combinación de teclas Ctrl + F5 o Shift + F5.