/*
 * Site i18n runtime (no framework, no tracking).
 *
 * - Reads the page language from <html lang> (set per page by build-i18n.py).
 * - Translates shell strings by their English text via t().
 * - Points shell links at a translated page when one exists, else English.
 * - Fills the footer language switcher.
 *
 * Data (languages, published pages, UI strings) comes from i18n-data.js,
 * which scripts/build-i18n.py generates. Edit i18n/ui/*.json, not the data file.
 */
import DATA from "./i18n-data.js?v=1";

const SITE = "https://georgedreemer.com";
const root = document.documentElement;
const known = new Map(DATA.languages.map((l) => [l.code, l]));
const lang = known.has((root.lang || "en").slice(0, 2)) ? root.lang.slice(0, 2) : "en";
const ui = DATA.ui[lang] || {};

function t(text, vars = {}) {
    const key = String(text).replace(/\s+/g, " ").trim();
    const out = (lang !== "en" && ui[key]) || key;
    return out.replace(/\{(\w+)\}/g, (m, name) => (name in vars ? String(vars[name]) : m));
}

/* "/work/datasafari" or "work/datasafari.html" -> "work/datasafari"; "/" -> "index" */
function pageKey(path) {
    let p = String(path || "/").split(/[?#]/)[0];
    p = p.replace(/^https?:\/\/[^/]+/, "").replace(/\.html?$/, "").replace(/^\/+|\/+$/g, "");
    const first = p.split("/")[0];
    if (known.has(first) && first !== "en") p = p.slice(first.length + 1);
    return p || "index";
}

function currentKey() {
    const canonical = document.querySelector('link[rel="canonical"]')?.getAttribute("href");
    return pageKey(canonical || location.pathname);
}

function hasPage(code, key) {
    return code === "en" || (DATA.pages[code] || []).includes(key);
}

/* Live URL of a page in a language. */
function liveURL(code, key) {
    const tail = key === "index" ? "" : key;
    return code === "en" ? `${SITE}/${tail}` : `${SITE}/${code}/${tail}`;
}

/* Local preview URL, resolved from the dev_html root. */
function localURL(code, key, localRoot) {
    const devRoot = lang === "en" ? new URL("./", localRoot) : new URL("../", localRoot);
    const prefix = code === "en" ? "" : `${code}/`;
    return new URL(`${prefix}${key}.html`, devRoot).href;
}

/* Shell route hrefs: translated page when it exists, English otherwise. */
function localizeRoute(href, isLocal, localRoot) {
    if (lang === "en") return href;
    const key = pageKey(href);
    const code = hasPage(lang, key) ? lang : "en";
    return isLocal ? localURL(code, key, localRoot) : liveURL(code, key).replace(SITE, "");
}

const ATTRS = ["aria-label", "alt", "placeholder", "title", "data-gd-description", "data-gd-group-label"];

/* Translate text nodes and labelled attributes by exact English match. */
function localize(scope) {
    if (lang === "en" || !scope) return;
    const skip = (node) => node.closest?.('[translate="no"], [lang]:not([lang="' + lang + '"]):not(html)');

    const walker = document.createTreeWalker(scope, NodeFilter.SHOW_TEXT);
    const texts = [];
    while (walker.nextNode()) texts.push(walker.currentNode);
    texts.forEach((node) => {
        const raw = node.nodeValue;
        const key = raw.replace(/\s+/g, " ").trim();
        if (!key || !ui[key] || skip(node.parentElement)) return;
        node.nodeValue = raw.replace(raw.trim(), () => ui[key]);
    });

    [scope, ...scope.querySelectorAll("*")].forEach((el) => {
        if (skip(el)) return;
        ATTRS.forEach((name) => {
            const value = el.getAttribute(name);
            const key = value && value.replace(/\s+/g, " ").trim();
            if (key && ui[key]) el.setAttribute(name, ui[key]);
        });
    });
}

/*
 * Language switcher entries (js/components/corner-tools.js): the same page
 * in each language, else that language's home. Empty until a translation
 * is published.
 */
function switcherLinks(isLocal, localRoot) {
    const key = currentKey();
    const codes = ["en", ...Object.keys(DATA.pages).filter((c) => (DATA.pages[c] || []).length)];
    if (codes.length < 2) return [];
    return codes.map((code) => {
        const info = known.get(code);
        const target = hasPage(code, key) ? key : "index";
        return {
            code,
            tag: info.tag,
            dir: info.dir,
            name: info.name,
            href: isLocal && localRoot ? localURL(code, target, localRoot) : liveURL(code, target),
            current: code === lang
        };
    });
}

window.GDI18N = Object.freeze({
    lang,
    dir: known.get(lang)?.dir || "ltr",
    languages: DATA.languages,
    t,
    localize,
    localizeRoute,
    switcherLinks,
    pageKey,
    currentKey
});
