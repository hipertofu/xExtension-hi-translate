/* hi-translate: “Translate” button under each article (1min.ai through hi-core) */
(function () {
	'use strict';

	function settings() {
		return window.context?.extensions?.hi_translate || null;
	}

	/** Translated text of this extension (from jsVars), falling back to the shared hi-core texts. */
	function t(key, ...args) {
		const own = settings()?.i18n?.[key];
		return own !== undefined ? window.HiCore.format(own, args) : window.HiCore.t(key, ...args);
	}

	function setup(entry) {
		const H = window.HiCore;
		const cfg = settings();
		if (!H || !cfg || !H.core()?.ready || !(cfg.languages || []).length) return;

		const id = H.entryId(entry);
		const names = H.core().languages || {};
		const original = () => entry.querySelector('.flux_content .content > .text') || entry.querySelector('.content > .text');

		const button = H.button(t('button'), t('button_title'));
		const lang = H.languageSelect(cfg.languages, cfg.defaultLanguage);
		lang.title = t('lang_title');
		H.bar(entry).append(button, lang);

		let panel = null;
		let ui = null;
		let busy = false;
		let shown = null; // {lang, model}
		let showingOriginal = false;

		function setOriginalVisible(visible) {
			const text = original();
			if (text) text.style.display = visible ? '' : 'none';
		}

		function showTranslation(visible) {
			showingOriginal = !visible;
			ui.body.hidden = !visible;
			ui.toggle.textContent = visible ? t('show_original') : t('show_translation');
			setOriginalVisible(!visible);
		}

		function closePanel() {
			if (!panel) return;
			panel.hidden = true;
			setOriginalVisible(true);
		}

		function build() {
			panel = H.panel(entry, 'translate');
			const head = document.createElement('div');
			head.className = 'hi-panel-head';
			const title = document.createElement('span');
			title.className = 'hi-panel-title';
			title.textContent = t('panel_title');

			const model = H.modelSelect(cfg.defaultModel || H.core().defaultModel);
			const rerun = H.button(t('rerun'), t('rerun_title'));
			const toggle = H.button(t('show_original'));
			const copyBtn = H.button(t('copy'), t('copy_title'));
			const close = H.button('✕', t('close_title'));
			head.append(title, model, rerun, toggle, copyBtn, close);

			const body = document.createElement('div');
			body.className = 'hi-panel-body';
			const foot = document.createElement('div');
			foot.className = 'hi-panel-foot';
			const meta = document.createElement('span');
			meta.className = 'hi-meta';
			foot.append(meta);
			panel.append(head, body, foot);

			rerun.addEventListener('click', () => {
				const same = shown && shown.lang === lang.value && shown.model === model.value;
				run(lang.value, model.value, same);
			});
			toggle.addEventListener('click', () => {
				if (shown) showTranslation(showingOriginal);
			});
			copyBtn.addEventListener('click', async () => {
				const text = panel.dataset.text || '';
				if (!text) return;
				H.flash(copyBtn, (await H.copy(text)) ? t('copied') : t('failed'));
			});
			close.addEventListener('click', closePanel);

			ui = { title, model, rerun, toggle, copyBtn, body, meta };
		}

		async function run(target, model, force) {
			if (busy) return;
			if (!panel) build();
			busy = true;
			panel.hidden = false;
			button.disabled = true;
			ui.rerun.disabled = true;
			ui.copyBtn.disabled = true;
			ui.toggle.disabled = true;
			ui.body.hidden = false;
			setOriginalVisible(true);
			ui.title.textContent = t('panel_title') + ' → ' + (names[target] || target);
			ui.body.className = 'hi-panel-body hi-loading';
			ui.body.textContent = t('loading');
			ui.meta.textContent = model || '';
			try {
				const data = await H.post(cfg.url, { id, lang: target, model, force: force ? '1' : '0' });
				shown = { lang: data.lang || target, model: data.model || model };
				panel.dataset.text = data.translation;
				ui.body.className = 'hi-panel-body';
				ui.body.innerHTML = H.markdown(data.translation);
				let info = H.meta(data);
				if (data.truncated) info += ' · ' + t('truncated');
				ui.meta.textContent = info;
				ui.copyBtn.disabled = false;
				ui.toggle.disabled = false;
				showTranslation(true);
			} catch (error) {
				shown = null;
				panel.dataset.text = '';
				ui.body.className = 'hi-panel-body hi-error';
				ui.body.textContent = '⚠ ' + error.message;
				ui.meta.textContent = '';
			} finally {
				busy = false;
				button.disabled = false;
				ui.rerun.disabled = false;
			}
		}

		button.addEventListener('click', () => {
			if (panel && shown && shown.lang === lang.value) {
				if (panel.hidden) {
					panel.hidden = false;
					showTranslation(true);
				} else {
					closePanel();
				}
				return;
			}
			run(lang.value, ui ? ui.model.value : (cfg.defaultModel || ''), false);
		});
	}

	function register() {
		if (window.HiCore) {
			window.HiCore.eachEntry(setup);
		} else {
			console.warn('hi-translate: hi-core.js is missing (is the hi-core extension disabled?)');
		}
	}

	if (window.HiCore) {
		register();
	} else {
		document.addEventListener('DOMContentLoaded', register);
	}
}());
