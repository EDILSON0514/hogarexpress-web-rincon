# Cloud - HogarExpress
## Responsable: Rincon
## Rama: feature/rincon-pruebas
## Proveedor propuesto: Oracle Cloud Free Tier

## Componente a desplegar:
- VM en Oracle Cloud con Apache/PHP
- Proyecto HogarExpress accesible por IP publica

## Configuracion:
- Region: sa-saopaulo-1 o us-ashburn-1 (segun disponibilidad)
- Forma: VM.Standard.E2.1.Micro (Always Free)
- Sistema: Ubuntu 22.04
- Puertos abiertos: 22 (SSH) y 80 (HTTP)

## Seguridad:
- Acceso solo por llave SSH
- Firewall / Security List: solo puertos 22 y 80
- Usuario: ubuntu

## Conectividad:
- IP publica de la VM
- Verificacion con navegador y ping

## Condiciones de uso gratuito:
- Always Free, sin vencimiento
- 2 instancias VM.Standard.E2.1.Micro gratis
- No se cobra si no se excede el limite gratuito
