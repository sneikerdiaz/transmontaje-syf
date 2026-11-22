# Notas de prensa con documento PDF

## Qué cambia

Una nota de prensa ya no está obligada a tener una URL externa. Ahora admite:

- **Enlace web** al medio (`external_url`, opcional).
- **Documento PDF** adjunto (`document_path`, opcional).
- Ambos a la vez.

La validación exige al menos una de las dos fuentes. Si se indica un PDF, debe
ser un archivo PDF real de como máximo 20 MB.

## Datos

Nuevas columnas en `press_notes`:

| Campo | Uso |
|---|---|
| `document_path` | Ruta en el disco de medios (`press-notes/...`) |
| `document_original_name` | Nombre original mostrado al usuario |
| `document_size` | Tamaño en bytes para mostrar en la web |

`external_url` pasa a ser nullable.

## Comportamiento

- Los PDF se guardan en el disco activo (`MEDIA_DRIVER`, S3 o local).
- La URL pública se resuelve con `MediaStorage::publicUrl()`:
  - `MEDIA_PUBLIC_URL` si está definida (S3 directo, CloudFront o dominio propio).
  - URL nativa de S3 si el disco es `s3`.
  - Ruta proxy `storage.serve` si el disco es local.
- La ruta `GET /notas-de-prensa/{note}/documento` se mantiene como respaldo
  dinámico, con `Content-Type: application/pdf`.
- Al reemplazar un PDF se elimina el anterior.
- Al marcar “Eliminar documento” se borra el archivo y se limpian sus metadatos.
- Al eliminar una nota o un proyecto se eliminan también sus PDF.
- La web pública muestra “Ver nota en PDF” solo cuando existe documento y
  “Ver noticia en el medio” solo cuando existe URL.

## Metadatos de subida

Cada archivo se sube con:

```http
Content-Type: application/pdf
Content-Disposition: inline; filename="recorte.pdf"
Cache-Control: public, max-age=31536000, immutable
```

Esto permite que el navegador abra el PDF en su visor nativo en lugar de
descargarlo como binario.

## Requisito imprescindible en el bucket S3

El bucket actual es privado: los objetos devuelven `403`. Para que el snapshot
de Netlify pueda abrir los PDFs directamente desde S3 hay que aplicar una
política de lectura pública limitada a los prefijos de medios:

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Sid": "PublicReadMediaPrefixes",
      "Effect": "Allow",
      "Principal": "*",
      "Action": "s3:GetObject",
      "Resource": [
        "arn:aws:s3:::transmontaje-syf-media/press-notes/*",
        "arn:aws:s3:::transmontaje-syf-media/projects/*",
        "arn:aws:s3:::transmontaje-syf-media/galeria/*",
        "arn:aws:s3:::transmontaje-syf-media/servicios/*"
      ]
    }
  ]
}
```

No se debe conceder `s3:ListBucket` ni acceso al bucket completo.

El usuario IAM de la aplicación (`transmontaje-syf-s3`) solo tiene permisos de
objeto, no de configuración del bucket. La política debe aplicarla un usuario con
permisos de administración de S3 desde la consola de AWS o IaC.

### Estado

Aplicada el 2026-11-22 sobre `transmontaje-syf-media`:

- `BlockPublicPolicy=false` y `RestrictPublicBuckets=false` (los bloqueos de ACL
  públicos siguen activos).
- Política `PublicReadMediaPrefixes` con los cuatro prefijos de medios.
- Verificado: PDF e imágenes devuelven `200`; `probe/*` y el listado del bucket
  siguen devolviendo `403`.

Alternativa recomendada para producción: CloudFront con OAC delante del bucket
privado y `MEDIA_PUBLIC_URL=https://media.tudominio.com`. El código no cambia.

## Interfaz de administración

Cada nota permite:

- Editar título, medio, fecha y resumen.
- Indicar URL web, adjuntar PDF o ambas.
- Ver el PDF actual, su tamaño y eliminarlo.
- Reemplazar el PDF subiendo uno nuevo.

## Despliegue

```bash
php artisan migrate --force
php artisan config:cache
php artisan view:cache
```

No requiere migración de datos: las notas existentes conservan su URL.

## Tests

- `tests/Feature/Admin/PressNoteDocumentTest.php`
- `tests/Feature/PublicPressNoteTest.php`

## Mejoras futuras recomendadas

1. Varios PDF por nota mediante una tabla `press_note_documents`.
2. CRUD independiente de notas de prensa (hoy se gestionan desde el proyecto).
3. Subida con drag & drop y preview, reutilizando el patrón de imágenes.
4. Miniaturas de la primera página del PDF.
5. Antivirus/MIME real (ClamAV) y análisis del archivo antes de publicar.
6. OCR o extracción de texto para búsquedas.
7. Estado de publicación y programación (`is_published`, `published_at`).
8. Almacenamiento privado con URLs firmadas para documentos embargados.
