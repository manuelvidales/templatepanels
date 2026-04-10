## Plantilla Inicial Laravel Kit con Filamentphp

Esta plantilla es para usar con varios paneles, principalmente usando un pandel para Administracion de usuario y Roles como base se pueden ir generando otros paneles como Modulos adicionales.



### Packages

[Laravel v13](https://github.com/laravel/laravel)  
[Filament v5](https://github.com/filamentphp/filament)

#### Packages Installed/Pre-configured

- Filament Packages
    - awcodes/overlook
    - bezhansalleh/filament-shield
    - caresome/filament-auth-designer
    - charrafimed/global-search-modal
    - dutchcodingcompany/filament-developer-logins
    - jacobtims/filament-logger
    - jeffgreco13/filament-breezy
    - marcelweidum/filament-expiration-notice
    - openplain/filament-shadcn-theme (Theme)


### Installation

#### Clonar proyecto

```properties
git clone https://github.com/manuelvidales/templatepanels.git
```

#### Despliegue

- Configurar proyecto.
    - Actualizar paquetes de Composer
    - Agregar credenciales de base de datos en archivo .ENV
    - Link Storage

        ```properties
        php artisan storage:link
        ```

- Inicializar proyecto

    ```properties
    php artisan project:init
    ```

- Actualizar permisos y migraciones
    - Siempre que se agregue un nuevo recurso, página o migración, ejecute el comando de actualización para migrar y crear permisos.
        ```properties
        php artisan project:update
        ```

- construir los vite assets

    ```properties
    npm install
    ```

    ```properties
    npm run build
    ```

- Borrar/Generar nueva caché

    ```properties
    php artisan project:cache
    ```

#### Listo!!!

   Acceso Normal usuario: http://URL/login

   Acceso a panel de Administracion: http://URL/admin

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.