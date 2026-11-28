/* hi-translate : bouton « Traduire » sous chaque article (1min.ai via hi-core) */
(function () {
	'use strict';

	function settings() {
		return window.context?.extensions?.hi_translate || null;
	}

	function setup(entry) {
		const H = window.HiCore;
		const cfg = settings();
		if (!H || !cfg || !H.core()?.ready || !(cfg.languages || []).length) return;

		const id = H.entryId(entry);
		const names = H.core().languages || {};
		const original = () => entry.querySelector('.flux_content .content > .text') || entry.querySelector('.content > .text');

		const button = H.button('🌐 Traduire', 'Traduire cet article avec 1min.ai');
		const lang = H.languageSelect(cfg.languages, cfg.defaultLanguage);
		lang.title = 'Langue de la traduction';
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
			ui.toggle.textContent = visible ? '👁 Voir l\'original' : '👁 Voir la traduction';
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
			title.textContent = '🌐 Traduction';

			const model = H.modelSelect(cfg.defaultModel || H.core().defaultModel);
			const rerun = H.button('↻ Traduire avec ce modèle', 'Relancer la traduction avec la langue et le modèle choisis');
			const toggle = H.button('👁 Voir l\'original');
			const copyBtn = H.button('📋 Copier', 'Copier la traduction');
			const close = H.button('✕', 'Fermer et revenir à l\'original');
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
				H.flash(copyBtn, (await H.copy(text)) ? '✓ Copié' : '✗ Échec');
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
			ui.title.textContent = '🌐 Traduction en ' + (names[target] || target).toLowerCase();
			ui.body.className = 'hi-panel-body hi-loading';
			ui.body.textContent = 'Traduction en cours';
			ui.meta.textContent = model || '';
			try {
				const data = await H.post(cfg.url, { id, lang: target, model, force: force ? '1' : '0' });
				shown = { lang: data.lang || target, model: data.model || model };
				panel.dataset.text = data.translation;
				ui.body.className = 'hi-panel-body';
				ui.body.innerHTML = H.markdown(data.translation);
				let info = H.meta(data);
				if (data.truncated) info += ' · fin de l\'article non traduite (trop longue)';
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
			console.warn('hi-translate : hi-core.js est absent (extension hi-core désactivée ?)');
		}
	}

	if (window.HiCore) {
		register();
	} else {
		document.addEventListener('DOMContentLoaded', register);
	}
}());
