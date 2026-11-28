# hi-translate

FreshRSS extension. [English](#english) · [Français](#français)

## English

Adds a “Translate” button under each article.

Requires [hi-core](https://github.com/hipertofu/xExtension-hi-core), installed and enabled, with a 1min.ai API key.

<img width="1920" height="911" alt="03e9b769-04b7-4679-9995-19d030b9cd91" src="https://github.com/user-attachments/assets/5006a13b-f80d-4f5d-bf0e-3a08242a9962" />

### Features

- Choose which target languages are offered, and the default one
- Switch the model and run again from the result panel
- Toggle between the original and the translation, copy the translation
- Cached translations, configurable prompt and length limit
- Interface in English, French, German, Spanish and Ukrainian (follows the FreshRSS language)

### Installation

1. Go to the `extensions/` folder of your FreshRSS instance.
2. Run `git clone https://github.com/hipertofu/xExtension-hi-translate.git`, or download the archive and unzip it there as a `xExtension-hi-translate` folder.
3. Enable **hi-core** first and enter your 1min.ai API key, then enable this extension.

Settings are in **Configuration → Extensions → hi-translate**. Tested with FreshRSS 1.30.4 (PHP 8.1+).

## Français

Ajoute un bouton « Traduire » sous chaque article.

Nécessite [hi-core](https://github.com/hipertofu/xExtension-hi-core), installée et activée, avec une clé API 1min.ai.

<img width="1920" height="911" alt="03e9b769-04b7-4679-9995-19d030b9cd91" src="https://github.com/user-attachments/assets/5006a13b-f80d-4f5d-bf0e-3a08242a9962" />

### Fonctionnalités

- Choix des langues proposées et de la langue par défaut
- Changement de modèle et relance depuis le panneau du résultat
- Bascule entre l’original et la traduction, copie de la traduction
- Traductions mises en cache, prompt et longueur maximale réglables
- Interface en anglais, français, allemand, espagnol et ukrainien (suit la langue de FreshRSS)

### Installation

1. Va dans le dossier `extensions/` de ton instance FreshRSS.
2. Lance `git clone https://github.com/hipertofu/xExtension-hi-translate.git`, ou télécharge l’archive et décompresse-la dans un dossier `xExtension-hi-translate`.
3. Active d’abord **hi-core** et saisis ta clé API 1min.ai, puis active cette extension.

Les réglages sont dans **Configuration → Extensions → hi-translate**. Testé avec FreshRSS 1.30.4 (PHP 8.1+).

## License / Licence

[AGPL-3.0](LICENSE), like FreshRSS.
