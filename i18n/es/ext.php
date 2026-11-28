<?php

return array(
	'hi_translate' => array(
		'prompt' => array(
			'default' => 'Eres un traductor profesional. Traduce el artículo en Markdown que se te da a este idioma: {language}.
- Traduce todo el texto, título incluido (primera línea «#»), sin resumir ni omitir nada.
- Conserva exactamente la estructura Markdown: títulos, párrafos, listas, enlaces (traduce el texto del enlace, nunca la dirección), negrita y cursiva.
- Deja tal cual los nombres propios, el código y los pasajes que ya estén en {language}.
- Responde solo con la traducción, sin notas ni comentarios.',
		),
		'fetch' => array(
			'feed' => 'Solo el contenido del feed (recomendado)',
			'auto' => 'Automático: página web si el feed solo contiene un extracto',
			'always' => 'Traducir siempre el texto de la página web',
		),
		'error' => array(
			'core_missing' => 'No se encuentra la extensión hi-core.',
			'no_text' => 'Este artículo no contiene texto que traducir.',
		),
		'notif' => array(
			'cache_cleared' => 'Traducciones en caché borradas.',
			'saved' => 'Configuración de hi-translate guardada.',
		),
		'conf' => array(
			'alert_no_core' => '%s necesita la extensión <strong>hi-core</strong>: instálala, actívala e introduce tu clave API de 1min.ai.',
			'alert_no_key' => 'Primero introduce tu clave API de 1min.ai en la configuración de <strong>hi-core</strong>.',
			'legend_languages' => 'Idiomas',
			'offered' => 'Idiomas ofrecidos',
			'offered_help' => 'Estos idiomas aparecen en la lista junto al botón «Traducir». El idioma de origen se detecta automáticamente.',
			'target' => 'Idioma de destino predeterminado',
			'core_language' => 'Idioma predeterminado de hi-core',
			'target_help' => 'Si no está entre los idiomas ofrecidos, se usa el primer idioma marcado.',
			'legend_translation' => 'Traducción',
			'model' => 'Modelo',
			'core_model' => 'Modelo predeterminado de hi-core',
			'model_help' => 'Una traducción genera tanto texto como el original: el coste de salida pesa mucho. Un modelo rápido evita superar la duración máxima de los scripts del alojamiento.',
			'fetch' => 'Texto que traducir',
			'fetch_help' => 'El contenido del feed conserva el formato (títulos, listas, enlaces). El texto de la página web se traduce sin formato.',
			'max_chars' => 'Longitud máxima (caracteres)',
			'max_chars_help' => 'Por encima, el final del artículo no se traduce (se indica bajo la traducción).',
			'prompt' => 'Instrucción',
			'prompt_help' => '<code>{language}</code> se sustituye por el idioma de destino. Vacía el campo para volver a la instrucción original.',
			'legend_cache' => 'Caché',
			'cache_count' => '%d traducción(es) en caché: volver a mostrarlas no cuesta créditos.',
			'save' => 'Guardar',
			'clear_cache' => 'Borrar las traducciones en caché',
		),
		'js' => array(
			'button' => '🌐 Traducir',
			'button_title' => 'Traducir este artículo con 1min.ai',
			'lang_title' => 'Idioma de la traducción',
			'panel_title' => '🌐 Traducción',
			'rerun' => '↻ Traducir con este modelo',
			'rerun_title' => 'Volver a traducir con el idioma y el modelo elegidos',
			'show_original' => '👁 Ver el original',
			'show_translation' => '👁 Ver la traducción',
			'copy_title' => 'Copiar la traducción',
			'close_title' => 'Cerrar y volver al original',
			'loading' => 'Traduciendo',
			'truncated' => 'final del artículo sin traducir (demasiado largo)',
		),
	),
);
