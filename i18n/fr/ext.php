<?php

return array(
	'hi_translate' => array(
		'prompt' => array(
			'default' => 'Tu es un traducteur professionnel. Traduis en {language} l\'article fourni en Markdown.
- Traduis tout le texte, titre compris (première ligne « # »), sans rien résumer ni omettre.
- Garde exactement la structure Markdown : titres, paragraphes, listes, liens (traduis le texte du lien, jamais l\'adresse), gras et italique.
- Garde tels quels les noms propres, le code et les passages déjà en {language}.
- Réponds uniquement avec la traduction, sans note ni commentaire.',
		),
		'fetch' => array(
			'feed' => 'Seulement le contenu du flux (conseillé)',
			'auto' => 'Automatique : page web si le flux ne contient qu\'un extrait',
			'always' => 'Toujours traduire le texte de la page web',
		),
		'error' => array(
			'core_missing' => 'L\'extension hi-core est introuvable.',
			'no_text' => 'Cet article ne contient pas de texte à traduire.',
		),
		'notif' => array(
			'cache_cleared' => 'Traductions en mémoire effacées.',
			'saved' => 'Configuration hi-translate enregistrée.',
		),
		'conf' => array(
			'alert_no_core' => '%s a besoin de l\'extension <strong>hi-core</strong> : installe-la, active-la et renseigne la clé API 1min.ai.',
			'alert_no_key' => 'Renseigne d\'abord la clé API 1min.ai dans la configuration de <strong>hi-core</strong>.',
			'legend_languages' => 'Langues',
			'offered' => 'Langues proposées',
			'offered_help' => 'Ces langues apparaissent dans la liste à côté du bouton « Traduire ». La langue d\'origine est détectée automatiquement.',
			'target' => 'Langue cible par défaut',
			'core_language' => 'Langue par défaut de hi-core',
			'target_help' => 'Si elle ne fait pas partie des langues proposées, la première langue cochée est utilisée.',
			'legend_translation' => 'Traduction',
			'model' => 'Modèle',
			'core_model' => 'Modèle par défaut de hi-core',
			'model_help' => 'Une traduction produit autant de texte que l\'original : le coût de sortie compte beaucoup. Un modèle rapide évite de dépasser la durée maximale des scripts de l\'hébergeur.',
			'fetch' => 'Texte à traduire',
			'fetch_help' => 'Le contenu du flux garde la mise en forme (titres, listes, liens). Le texte de la page web est traduit sans mise en forme.',
			'max_chars' => 'Longueur maximale (caractères)',
			'max_chars_help' => 'Au-delà, la fin de l\'article n\'est pas traduite (c\'est indiqué sous la traduction).',
			'prompt' => 'Consigne',
			'prompt_help' => '<code>{language}</code> est remplacé par la langue cible. Vide le champ pour revenir à la consigne d\'origine.',
			'legend_cache' => 'Mémoire',
			'cache_count' => '%d traduction(s) gardée(s) en mémoire : les réafficher ne coûte aucun crédit.',
			'save' => 'Enregistrer',
			'clear_cache' => 'Effacer les traductions en mémoire',
		),
		'js' => array(
			'button' => '🌐 Traduire',
			'button_title' => 'Traduire cet article avec 1min.ai',
			'lang_title' => 'Langue de la traduction',
			'panel_title' => '🌐 Traduction',
			'rerun' => '↻ Traduire avec ce modèle',
			'rerun_title' => 'Relancer la traduction avec la langue et le modèle choisis',
			'show_original' => '👁 Voir l\'original',
			'show_translation' => '👁 Voir la traduction',
			'copy_title' => 'Copier la traduction',
			'close_title' => 'Fermer et revenir à l\'original',
			'loading' => 'Traduction en cours',
			'truncated' => 'fin de l\'article non traduite (trop longue)',
		),
	),
);
