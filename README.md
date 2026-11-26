# Infraestructura del sistema
## Contenedor
puerto back: 9000 (no requerido)
puerto front: 80
puerto db: 3006

### Imagenes
back: app (allectric_app)
front: web (nginx)
db: db (mysql)

### Network
Network: allelectric_dev

### .env
.env.docker

## Externo
puerto acceso contenedor (front): 8091
puerto acceso contenedor (db): 3007
