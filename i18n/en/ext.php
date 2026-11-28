<?php

return array(
	'hi_translate' => array(
		'prompt' => array(
			'default' => 'You are a professional translator. Translate the Markdown article you are given into {language}.
- Translate all the text, title included (first “#” line), without summarizing or leaving anything out.
- Keep the Markdown structure exactly: headings, paragraphs, lists, links (translate the link text, never the address), bold and italics.
- Leave proper names, code and passages already in {language} as they are.
- Answer with the translation only, without any note or comment.',
		),
		'fetch' => array(
			'feed' => 'Feed content only (recommended)',
			'auto' => 'Automatic: web page if the feed only has an excerpt',
			'always' => 'Always translate the web page text',
		),
		'error' => array(
			'core_missing' => 'The hi-core extension cannot be found.',
			'no_text' => 'This article has no text to translate.',
		),
		'notif' => array(
			'cache_cleared' => 'Cached translations deleted.',
			'saved' => 'hi-translate settings saved.',
		),
		'conf' => array(
			'alert_no_core' => '%s needs the <strong>hi-core</strong> extension: install it, enable it and enter your 1min.ai API key.',
			'alert_no_key' => 'First enter your 1min.ai API key in the <strong>hi-core</strong> settings.',
			'legend_languages' => 'Languages',
			'offered' => 'Offered languages',
			'offered_help' => 'These languages appear in the list next to the “Translate” button. The source language is detected automatically.',
			'target' => 'Default target language',
			'core_language' => 'hi-core default language',
			'target_help' => 'If it is not one of the offered languages, the first ticked language is used.',
			'legend_translation' => 'Translation',
			'model' => 'Model',
			'core_model' => 'hi-core default model',
			'model_help' => 'A translation produces as much text as the original: the output cost matters a lot. A fast model avoids going over your host’s maximum script run time.',
			'fetch' => 'Text to translate',
			'fetch_help' => 'The feed content keeps its formatting (headings, lists, links). The web page text is translated without formatting.',
			'max_chars' => 'Maximum length (characters)',
			'max_chars_help' => 'Beyond this, the end of the article is not translated (this is shown under the translation).',
			'prompt' => 'Prompt',
			'prompt_help' => '<code>{language}</code> is replaced by the target language. Empty the field to go back to the original prompt.',
			'legend_cache' => 'Cache',
			'cache_count' => '%d cached translation(s): showing them again costs no credits.',
			'save' => 'Save',
			'clear_cache' => 'Delete cached translations',
		),
		'js' => array(
			'button' => '🌐 Translate',
			'button_title' => 'Translate this article with 1min.ai',
			'lang_title' => 'Translation language',
			'panel_title' => '🌐 Translation',
			'rerun' => '↻ Translate with this model',
			'rerun_title' => 'Run the translation again with the chosen language and model',
			'show_original' => '👁 Show the original',
			'show_translation' => '👁 Show the translation',
			'copy_title' => 'Copy the translation',
			'close_title' => 'Close and go back to the original',
			'loading' => 'Translating',
			'truncated' => 'end of the article not translated (too long)',
		),
	),
);
