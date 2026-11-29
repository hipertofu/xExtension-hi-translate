<?php
declare(strict_types=1);

/**
 * hi-translate: "Translate" button under each article, using 1min.ai through hi-core.
 */
final class HiTranslateExtension extends Minz_Extension {
	public const DEFAULT_LANGUAGES = ['fr', 'en', 'es', 'de', 'it'];

	/** Ids of the ways to get the text to translate; their labels are in the i18n files. */
	public const FETCH_MODES = ['feed', 'auto', 'always'];

	private const CACHE_FILE = 'translations.json';
	private const CACHE_MAX_ENTRIES = 200;
	private const CACHE_MAX_BYTES = 4_000_000;

	#[\Override]
	public function init(): void {
		parent::init();
		$this->registerTranslates();
		$this->registerHook(Minz_HookType::JsVars, [$this, 'jsVars']);
		Minz_View::appendScript($this->getFileUrl('hi-translate.js'), cond: false, defer: true, async: false);
	}

	// ---------------------------------------------------------------- settings

	/** Default prompt, in the language of the interface. */
	public function defaultPrompt(): string {
		return _t('ext.hi_translate.prompt.default');
	}

	/** @return array<string,string> id => label */
	public function fetchModes(): array {
		$modes = [];
		foreach (self::FETCH_MODES as $mode) {
			$modes[$mode] = _t('ext.hi_translate.fetch.' . $mode);
		}
		return $modes;
	}

	/** @return list<string> */
	public function languages(): array {
		$saved = $this->getUserConfigurationArray('languages');
		$codes = is_array($saved) ? $saved : self::DEFAULT_LANGUAGES;
		$valid = class_exists('HiCoreExtension') ? HiCoreExtension::LANGUAGES : [];
		$codes = array_values(array_filter($codes, static fn ($c): bool => is_string($c) && isset($valid[$c])));
		return $codes !== [] ? $codes : array_values(array_filter(self::DEFAULT_LANGUAGES, static fn (string $c): bool => isset($valid[$c])));
	}

	/** '' = default language of hi-core */
	public function targetLanguage(): string {
		return $this->getUserConfigurationString('target') ?? '';
	}

	/** '' = default model of hi-core */
	public function model(): string {
		return $this->getUserConfigurationString('model') ?? '';
	}

	public function fetchMode(): string {
		$mode = $this->getUserConfigurationString('fetch_mode') ?? 'feed';
		return in_array($mode, self::FETCH_MODES, true) ? $mode : 'feed';
	}

	public function maxChars(): int {
		$value = $this->getUserConfigurationInt('max_chars') ?? 20000;
		return max(2000, min(60000, $value));
	}

	public function promptTemplate(): string {
		$custom = $this->getUserConfigurationString('prompt');
		return ($custom === null || trim($custom) === '') ? $this->defaultPrompt() : $custom;
	}

	private function resolvedTarget(HiCoreExtension $core): string {
		$target = $this->targetLanguage() !== '' ? $this->targetLanguage() : $core->defaultLanguage();
		$languages = $this->languages();
		return in_array($target, $languages, true) || $languages === [] ? $target : $languages[0];
	}

	// ---------------------------------------------------------------- front-end

	/**
	 * @param array<string,mixed> $vars
	 * @return array<string,mixed>
	 */
	public function jsVars(array $vars): array {
		$core = class_exists('HiCoreExtension') ? HiCoreExtension::instance() : null;
		$vars['hi_translate'] = [
			'url' => Minz_Url::display(['c' => 'extension', 'a' => 'configure', 'params' => ['e' => $this->getName(), 'hi_ajax' => 'translate']], 'php'),
			'languages' => $this->languages(),
			'defaultLanguage' => $core !== null ? $this->resolvedTarget($core) : ($this->languages()[0] ?? 'fr'),
			'defaultModel' => $this->model(),
			'i18n' => $this->jsTexts(),
		];
		return $vars;
	}

	/**
	 * Texts used by the script of this extension (the shared ones come from hi-core).
	 * @return array<string,string>
	 */
	private function jsTexts(): array {
		$texts = [];
		foreach (['button', 'button_title', 'lang_title', 'panel_title', 'rerun', 'rerun_title', 'show_original', 'show_translation', 'copy_title', 'close_title', 'loading', 'truncated'] as $key) {
			$texts[$key] = _t('ext.hi_translate.js.' . $key);
		}
		return $texts;
	}

	// --------------------------------------------------------------------- ajax

	/** Keeps the useful structure of the feed HTML as Markdown before translation. */
	private static function htmlToMarkdown(string $html): string {
		$html = preg_replace('#<h[1-6]\b[^>]*>#i', '$0### ', $html) ?? $html;
		$html = preg_replace('#<(strong|b)\b[^>]*>(.*?)</\1\s*>#si', '**$2**', $html) ?? $html;
		$html = preg_replace('#<(em|i)\b[^>]*>(.*?)</\1\s*>#si', '*$2*', $html) ?? $html;
		$html = preg_replace_callback(
			'#<a\b[^>]*\bhref\s*=\s*(["\'])(https?://[^"\']+)\1[^>]*>(.*?)</a\s*>#si',
			static function (array $m): string {
				$label = trim(strip_tags($m[3]));
				return $label === '' ? '' : '[' . $label . '](' . str_replace([' ', ')'], ['%20', '%29'], html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')) . ')';
			},
			$html
		) ?? $html;
		return HiCore\Text::htmlToText($html);
	}

	private function ajaxTranslate(): never {
		if (!class_exists('HiCoreExtension')) {
			http_response_code(409);
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(['error' => _t('ext.hi_translate.error.core_missing')]);
			exit;
		}
		$core = HiCoreExtension::ajaxGuard($this);

		$entry = HiCoreExtension::findEntry(Minz_Request::paramString('id', plaintext: true));
		if ($entry === null) {
			HiCoreExtension::respondJson(404, ['error' => _t('ext.hi_core.error.no_entry')]);
		}

		$lang = Minz_Request::paramString('lang', plaintext: true);
		if (!isset(HiCoreExtension::LANGUAGES[$lang])) {
			$lang = $this->resolvedTarget($core);
		}
		$model = trim(Minz_Request::paramString('model', plaintext: true));
		if ($model === '') {
			$model = $this->model() !== '' ? $this->model() : $core->defaultModel();
		}
		if (!HiCoreExtension::isValidModelId($model)) {
			HiCoreExtension::respondJson(400, ['error' => _t('ext.hi_core.error.invalid_model')]);
		}
		$prompt = str_replace('{language}', HiCoreExtension::languagePromptName($lang), $this->promptTemplate());
		// The content is part of the key: a translation of the excerpt is not reused once hi-fulltext gave the full article.
		$key = hash('sha256', implode("\x1F", [$entry->id(), sha1($entry->content(false)), $model, $lang, $prompt, $this->fetchMode(), (string)$this->maxChars()]));

		if (!Minz_Request::paramBoolean('force')) {
			$cached = $this->cacheGet($key);
			if ($cached !== null) {
				HiCoreExtension::respondJson(200, $cached + ['cached' => true]);
			}
		}

		$mode = $this->fetchMode();
		if ($mode === 'feed') {
			$text = HiCore\Text::truncate(self::htmlToMarkdown($entry->content(false)), $this->maxChars());
			$source = 'feed';
		} else {
			$article = $core->articleText($entry, $mode, $this->maxChars());
			$text = $article['text'];
			$source = $article['source'];
		}
		if (trim($text) === '') {
			HiCoreExtension::respondJson(422, ['error' => _t('ext.hi_translate.error.no_text')]);
		}
		$title = trim(html_entity_decode(strip_tags($entry->title()), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
		$document = ($title !== '' ? '# ' . $title . "\n\n" : '') . $text;

		// A translation is about as long as the original: leave room for it.
		$maxTokens = max($core->maxTokens(), min(32768, (int)ceil(mb_strlen($document, 'UTF-8') / 2.5) + 512));

		try {
			$result = $core->chat([
				['role' => 'system', 'content' => $prompt],
				['role' => 'user', 'content' => $document],
			], $model, $maxTokens, null, 'hi-translate');
		} catch (HiCore\ApiException $e) {
			HiCoreExtension::respondJson(502, ['error' => $e->getMessage()]);
		} catch (\Throwable $e) {
			Minz_Log::warning('hi-translate: ' . $e->getMessage());
			HiCoreExtension::respondJson(500, ['error' => _t('ext.hi_core.error.unexpected', $e->getMessage())]);
		}

		$payload = [
			'translation' => $result['content'],
			'lang' => $lang,
			'model' => $result['model'],
			'prompt_tokens' => $result['prompt_tokens'],
			'completion_tokens' => $result['completion_tokens'],
			'credits' => $result['credits'],
			'source' => $source,
			'truncated' => mb_strlen($text, 'UTF-8') >= $this->maxChars() - 5,
		];
		$this->cachePut($key, $payload);
		HiCoreExtension::respondJson(200, $payload + ['cached' => false]);
	}

	/**
	 * Runs $run under a lock of this extension's files: shared to read, exclusive to change them,
	 * so that two requests at the same time neither lose an update nor read a file being written.
	 * @template T
	 * @param callable():T $run
	 * @return T
	 */
	private function locked(bool $write, callable $run): mixed {
		$dir = $this->getExtensionUserPath();
		if (!is_dir($dir)) {
			@mkdir($dir, 0777, true);
		}
		$handle = @fopen($dir . '/.lock', 'c');
		if ($handle === false) {
			return $run();
		}
		flock($handle, $write ? LOCK_EX : LOCK_SH);
		try {
			return $run();
		} finally {
			flock($handle, LOCK_UN);
			fclose($handle);
		}
	}

	// -------------------------------------------------------------------- cache

	/** @return list<array<string,mixed>> */
	private function cacheRead(): array {
		return $this->locked(false, fn (): array => $this->cacheReadUnlocked());
	}

	/** @return list<array<string,mixed>> */
	private function cacheReadUnlocked(): array {
		$raw = $this->getFile(self::CACHE_FILE);
		$data = is_string($raw) ? json_decode($raw, true) : null;
		$entries = is_array($data) && is_array($data['entries'] ?? null) ? $data['entries'] : [];
		return array_values(array_filter($entries, static fn ($e): bool => is_array($e) && is_string($e['key'] ?? null) && is_string($e['translation'] ?? null)));
	}

	/** @return array<string,mixed>|null */
	private function cacheGet(string $key): ?array {
		foreach ($this->cacheRead() as $item) {
			if ($item['key'] === $key) {
				unset($item['key'], $item['at']);
				return $item;
			}
		}
		return null;
	}

	/** @param array<string,mixed> $payload */
	private function cachePut(string $key, array $payload): void {
		try {
			$this->locked(true, function () use ($key, $payload): void {
				$entries = array_values(array_filter($this->cacheReadUnlocked(), static fn (array $e): bool => $e['key'] !== $key));
				$entries[] = ['key' => $key, 'at' => time()] + $payload;
				$entries = array_slice($entries, -self::CACHE_MAX_ENTRIES);
				$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE;
				$json = (string)json_encode(['entries' => $entries], $flags);
				while (strlen($json) > self::CACHE_MAX_BYTES && count($entries) > 1) {
					$entries = array_slice($entries, (int)ceil(count($entries) / 4));
					$json = (string)json_encode(['entries' => $entries], $flags);
				}
				$this->saveFile(self::CACHE_FILE, $json);
			});
		} catch (\Throwable $e) {
			Minz_Log::warning('hi-translate: cache not saved (' . $e->getMessage() . ')');
		}
	}

	public function cacheCount(): int {
		return count($this->cacheRead());
	}

	// ------------------------------------------------------------ configuration

	#[\Override]
	public function handleConfigureAction(): void {
		parent::handleConfigureAction();
		if (!Minz_Request::isPost()) {
			return;
		}
		if (Minz_Request::paramString('hi_ajax', plaintext: true) === 'translate') {
			$this->ajaxTranslate();
		}
		if (!FreshRSS_Auth::isCsrfOk()) {
			Minz_Error::error(403);
			return;
		}

		if (Minz_Request::paramString('hi_action', plaintext: true) === 'clear_cache') {
			$this->removeFile(self::CACHE_FILE);
			Minz_Request::setGoodNotification(_t('ext.hi_translate.notif.cache_cleared'));
			return;
		}

		$valid = class_exists('HiCoreExtension') ? HiCoreExtension::LANGUAGES : [];
		$posted = is_array($_POST['languages'] ?? null) ? $_POST['languages'] : [];
		$languages = array_values(array_unique(array_filter($posted, static fn ($c): bool => is_string($c) && isset($valid[$c]))));
		$this->setUserConfigurationValue('languages', $languages !== [] ? $languages : null);

		$target = Minz_Request::paramString('target', plaintext: true);
		$this->setUserConfigurationValue('target', $target === '' || isset($valid[$target]) ? $target : '');

		$model = trim(Minz_Request::paramString('model', plaintext: true));
		$validModel = $model === '' || (class_exists('HiCoreExtension') && HiCoreExtension::isValidModelId($model));
		$this->setUserConfigurationValue('model', $validModel ? $model : '');

		$mode = Minz_Request::paramString('fetch_mode', plaintext: true);
		$this->setUserConfigurationValue('fetch_mode', in_array($mode, self::FETCH_MODES, true) ? $mode : 'feed');

		$this->setUserConfigurationValue('max_chars', max(2000, min(60000, Minz_Request::paramInt('max_chars') ?: 20000)));

		$prompt = is_string($_POST['prompt'] ?? null) ? trim(str_replace("\r\n", "\n", $_POST['prompt'])) : '';
		$isDefault = $prompt === '' || $prompt === $this->defaultPrompt();
		$this->setUserConfigurationValue('prompt', $isDefault ? '' : mb_substr($prompt, 0, 4000, 'UTF-8'));

		Minz_Request::setGoodNotification(_t('ext.hi_translate.notif.saved'));
	}
}
