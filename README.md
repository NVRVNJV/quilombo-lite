# Quilombo Lite 1.4.7

Theme clásico y bilingüe de WordPress para un blog editorial de una columna.

## Paquetes complementarios

La distribución incluye dos plugins independientes:

- **Quilombo Fields**: administra los campos de portada, About, entradas en inglés, puntaje y textos globales.
- **Quilombo Contact Form**: agrega el formulario bilingüe integrado antes del newsletter.

El theme mantiene contenido de respaldo si los plugins están desactivados. No se produce un error fatal.

## Instalación

1. En **Apariencia → Temas → Añadir nuevo**, subí quilombo-lite.zip y activalo.
2. En **Plugins → Añadir plugin**, subí y activá:
   - quilombo-fields.zip
   - quilombo-contact-form.zip
3. Asigná los menús desde **Apariencia → Menús**:
   - Header: izquierda / derecha
   - Header EN: izquierda / derecha
   - Footer: navegación / contenido / información
   - Las tres variantes equivalentes en inglés
4. Definí una página estática como portada.
5. Creá una página About y asignale el template **About**.
6. Configurá el destinatario del formulario en **Ajustes → Quilombo Contact**.

## Campos personalizados

Con **Quilombo Fields** activo:

- El hero muestra exclusivamente la entrada publicada más reciente de la categoría con slug **featured**. Si no existe ninguna, el hero no se muestra.
- Las tarjetas del feed omiten por completo el bloque de imagen cuando una entrada no tiene imagen destacada.
- La página About permite editar hero, historia, autor y “Qué vas a encontrar”.
- Cada entrada incluye título, extracto y contenido alternativos en inglés.
- El destacado, las tarjetas y la entrada individual usan **Excerpt / deck EN**. Si queda vacío, el theme genera un extracto a partir de **Content EN**. Si tampoco hay texto en inglés, muestra el extracto original.
- Las páginas estándar tienen campos **Title EN** y **Content EN**. Las categorías y etiquetas tienen **Name EN** y **Description EN**. Completá esos campos para mostrar el contenido editorial en ambos idiomas.
- Cada entrada admite un puntaje de 0 a 5 en incrementos de 0,25; las estrellas se representan en medios puntos truncados hacia abajo y conservan el valor numérico exacto.
- Los textos globales están en **Apariencia → Textos de Quilombo**.
- Las imágenes y listas repetibles no requieren ACF Pro.

El plugin puede leer los metadatos escalares y los repeaters guardados previamente por ACF con los mismos nombres de campo. Es una integración específica del theme, no un reemplazo general del plugin Advanced Custom Fields.

## Formulario de contacto

**Quilombo Contact Form** se inserta automáticamente antes del newsletter. También puede utilizarse con el shortcode [quilombo_contact_form].

Incluye nonce, honeypot, validación, límite básico de frecuencia y envío mediante wp_mail(). Para una entrega confiable en producción se recomienda configurar SMTP.

## Idioma y color

- El selector ES/EN muestra una sola versión y recuerda la elección.
- El modo oscuro usa #345678 y conserva contraste accesible.
- Los títulos utilizan escalas fluidas con clamp().
- El título textual del navbar rota cada cuatro segundos entre diez variantes multilingües, se pausa durante interacción y respeta la preferencia de movimiento reducido.
- El navbar permanece visible durante el scroll, con borde inferior negro en light y blanco en dark. Sobre el hero de una entrada comienza transparente y recupera un fondo sólido al desplazarse.

## Entradas y comentarios

- La imagen destacada se usa como hero de alto completo.
- Los títulos del destacado en portada y del hero de una entrada aprovechan el ancho de la imagen, con márgenes laterales adaptables.
- Los bloques de imagen con alineación **Ancho completo** ocupan todo el viewport.
- Los comentarios usan el sistema nativo de WordPress.
