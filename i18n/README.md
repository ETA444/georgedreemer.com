# Translations

Static translated pages for georgedreemer.com, served from `/<lang>/` folders
next to the English site. No framework, no runtime translation service.

## Languages

| Code | Language | Direction | Status |
|---|---|---|---|
| nl | Nederlands | ltr | home page |
| bg | Български | ltr | home page |
| he | עברית | rtl | home page |
| fr, de, ar, ru, zh | Français, Deutsch, العربية, Русский, 简体中文 | ltr / rtl (ar) | shell UI strings only |

All translations are machine-generated drafts for the owner's review.

## How it works

- `pages/<lang>/<page>.json` maps English page text to translated text.
  Page keys mirror `dev_html/` (`index`, `work/datasafari`, `education/masters`).
- `ui/<lang>.json` translates the shared shell (header, footer, menus,
  Ask-an-AI corner button, show-more buttons).
- `keep.txt` lists names, brands and official titles that are never translated.
- `scripts/build-i18n.py` writes `dev_html/<lang>/<page>.html`, refreshes the
  `i18n:hreflang` block in the English page heads, and writes
  `dev_html/js/components/i18n-data.js`. It runs first in `scripts/build-all.sh`.
- A page is published in a language as soon as its catalog exists and is
  complete; the build fails on any untranslated string.
- Translated pages drop the English JSON-LD, set `lang`/`dir`, a self canonical,
  `og:locale` and hreflang links, and keep pointing to the English Markdown twin.
  RTL pages also load `css/rtl.css` and their script fonts from Google Fonts
  (Hebrew: Heebo + Frank Ruhl Libre; Arabic: IBM Plex Sans Arabic + Noto Naskh Arabic).
- At runtime `js/components/i18n.js` translates the shell, links shell routes to
  the translated page when it exists (English otherwise), and feeds the
  floating language button (js/components/corner-tools.js, bottom-left). "Ein od milvado" appears only in the Hebrew footer.

## Add a page or language

```zsh
.venv-markdown/bin/python scripts/build-i18n.py --extract fr index   # writes i18n/pages/fr/index.json with "" values
# fill in every value, keeping names, product names, metrics and links unchanged
bash scripts/build-all.sh
```

## Deploy

Upload `dev_html/<lang>/` to `public_html/<lang>/` with the rest of the
changed `css/` and `js/` files. Apache serves them directly: `/nl/` resolves to
`nl/index.html`, and `/nl/work/datasafari` to `nl/work/datasafari.html` through
the existing clean-URL rule. No Site Builder pages are needed for translations.
