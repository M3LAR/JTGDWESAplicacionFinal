# JTGDWESAplicacionFinal

Aplicación final del módulo DWES: PHP 8.4, PHP-FPM y MariaDB.

## Ejecutar en local

### Sin Docker

Necesitas PHP 8.4 con `pdo_mysql` y una base de datos MySQL/MariaDB. Ajusta
`config/confDB.php` o define `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`.

### Con Docker

`Dockerfile` construye únicamente el runtime PHP-FPM con `pdo_mysql`. No incluye
Apache ni Nginx: el servidor HTTP en homelab es Caddy.

```bash
docker build -t m3lar/final-dwes-php:local .
```

El código se monta desde `/srv/apps/final-dwes/current` y Caddy habla con PHP-FPM
por FastCGI en `127.0.0.1:9000`.

## Base de datos

- `scriptDB/CreaDB...sql` crea la base y el usuario.
- `scriptDB/CargaInicial...sql` carga los datos de prueba.
- `scriptDB/BorraDB...sql` elimina base y usuario.
- El usuario está limitado a `'userJTGDWESAplicacionFinal'@'127.0.0.1'` y solo
  tiene permisos sobre `DBJTGDWESAplicacionFinal.*`.

## Despliegue en homelab

- URL: `https://final-dwes.m3lar.dev`
- PHP-FPM en contenedor; Caddy sirve HTTP y estáticos.
- MariaDB en el host, escuchando solo en loopback.
- Código en `/srv/apps/final-dwes/current`.
- El despliegue automático usa GitHub Actions + runner self-hosted + `deploy@final-dwes.service`.
- La imagen PHP-FPM se construye en GitHub Actions y se actualiza mediante
  `deploy@final-dwes-runtime.service` cuando cambia el Dockerfile.

Workflows:

- `.github/workflows/ci.yml`: build y validación de la imagen PHP-FPM, y lint de PHP.
- `.github/workflows/deploy.yml`: detecta cambios de runtime, empaqueta el código y
  despliega en `master` o manualmente.
