<?php

return array(
	'hi_translate' => array(
		'prompt' => array(
			'default' => 'Du bist professioneller Übersetzer. Übersetze den gelieferten Markdown-Artikel in diese Sprache: {language}.
- Übersetze den ganzen Text samt Titel (erste „#“-Zeile), ohne etwas zusammenzufassen oder auszulassen.
- Behalte die Markdown-Struktur genau bei: Überschriften, Absätze, Listen, Links (übersetze den Linktext, nie die Adresse), fett und kursiv.
- Lass Eigennamen, Code und Passagen, die schon auf {language} sind, unverändert.
- Antworte nur mit der Übersetzung, ohne Anmerkung oder Kommentar.',
		),
		'fetch' => array(
			'feed' => 'Nur der Inhalt des Feeds (empfohlen)',
			'auto' => 'Automatisch: Webseite, wenn der Feed nur einen Auszug enthält',
			'always' => 'Immer den Text der Webseite übersetzen',
		),
		'error' => array(
			'core_missing' => 'Die Erweiterung hi-core wurde nicht gefunden.',
			'no_text' => 'Dieser Artikel enthält keinen Text zum Übersetzen.',
		),
		'notif' => array(
			'cache_cleared' => 'Zwischengespeicherte Übersetzungen gelöscht.',
			'saved' => 'Einstellungen von hi-translate gespeichert.',
		),
		'conf' => array(
			'alert_no_core' => '%s benötigt die Erweiterung <strong>hi-core</strong>: installiere und aktiviere sie und trage deinen 1min.ai-API-Schlüssel ein.',
			'alert_no_key' => 'Trage zuerst deinen 1min.ai-API-Schlüssel in den Einstellungen von <strong>hi-core</strong> ein.',
			'legend_languages' => 'Sprachen',
			'offered' => 'Angebotene Sprachen',
			'offered_help' => 'Diese Sprachen erscheinen in der Liste neben der Schaltfläche „Übersetzen“. Die Ausgangssprache wird automatisch erkannt.',
			'target' => 'Standard-Zielsprache',
			'core_language' => 'Standardsprache von hi-core',
			'target_help' => 'Gehört sie nicht zu den angebotenen Sprachen, wird die erste angehakte Sprache verwendet.',
			'legend_translation' => 'Übersetzung',
			'model' => 'Modell',
			'core_model' => 'Standardmodell von hi-core',
			'model_help' => 'Eine Übersetzung erzeugt so viel Text wie das Original: die Ausgabekosten fallen stark ins Gewicht. Ein schnelles Modell vermeidet, die maximale Skriptlaufzeit des Hosters zu überschreiten.',
			'fetch' => 'Zu übersetzender Text',
			'fetch_help' => 'Der Feed-Inhalt behält seine Formatierung (Überschriften, Listen, Links). Der Text der Webseite wird ohne Formatierung übersetzt.',
			'max_chars' => 'Maximale Länge (Zeichen)',
			'max_chars_help' => 'Darüber hinaus wird das Ende des Artikels nicht übersetzt (das wird unter der Übersetzung angezeigt).',
			'prompt' => 'Prompt',
			'prompt_help' => '<code>{language}</code> wird durch die Zielsprache ersetzt. Leere das Feld, um zum ursprünglichen Prompt zurückzukehren.',
			'legend_cache' => 'Zwischenspeicher',
			'cache_count' => '%d zwischengespeicherte Übersetzung(en): erneutes Anzeigen kostet keine Credits.',
			'save' => 'Speichern',
			'clear_cache' => 'Zwischengespeicherte Übersetzungen löschen',
		),
		'js' => array(
			'button' => '🌐 Übersetzen',
			'button_title' => 'Diesen Artikel mit 1min.ai übersetzen',
			'lang_title' => 'Sprache der Übersetzung',
			'panel_title' => '🌐 Übersetzung',
			'rerun' => '↻ Mit diesem Modell übersetzen',
			'rerun_title' => 'Übersetzung mit gewählter Sprache und gewähltem Modell neu erstellen',
			'show_original' => '👁 Original anzeigen',
			'show_translation' => '👁 Übersetzung anzeigen',
			'copy_title' => 'Übersetzung kopieren',
			'close_title' => 'Schließen und zum Original zurückkehren',
			'loading' => 'Wird übersetzt',
			'truncated' => 'Ende des Artikels nicht übersetzt (zu lang)',
		),
	),
);
