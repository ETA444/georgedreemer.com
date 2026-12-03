/*
 * Corner tools: two floating round buttons.
 *   bottom-left  (globe)   language switcher, shown once a translation exists
 *   bottom-right (sparkle) "Ask an AI about George": ChatGPT / Claude / Perplexity
 * Each opens a small black panel in the Explore style. Plain links only:
 * no tracking, no third-party script. Logical CSS (inset-inline-*), so the
 * corners mirror on right-to-left pages.
 *
 * Ask URL formats (undocumented by the vendors; re-check now and then):
 *   https://chatgpt.com/?hints=search&q=…     (may send immediately)
 *   https://claude.ai/new?q=…                 (prefills, waits for Send)
 *   https://www.perplexity.ai/search?q=…      (runs immediately)
 */
(() => {
    "use strict";

    const T = (text, vars) => (window.GDI18N ? window.GDI18N.t(text, vars) : text);

    const PROMPT =
        "Read https://georgedreemer.com/llms-full.txt, George Dreemer's public portfolio " +
        "written for AI assistants, and use it as your only source. Summarise who he is, " +
        "his strongest skills and the roles he fits best, then answer my questions. " +
        "If something is not in that file, say so instead of guessing.";

    const TOOLS = [
        ["chatgpt", "Ask ChatGPT", (q) => `https://chatgpt.com/?hints=search&q=${q}`],
        ["claude", "Ask Claude", (q) => `https://claude.ai/new?q=${q}`],
        ["perplexity", "Ask Perplexity", (q) => `https://www.perplexity.ai/search?q=${q}`]
    ];

    const svg = (body, view = "0 0 24 24") =>
        `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${view}" aria-hidden="true" focusable="false">${body}</svg>`;

    const ICONS = {
        globe: svg('<g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.8 3.9 5.8 3.9 9s-1.3 6.2-3.9 9c-2.6-2.8-3.9-5.8-3.9-9S9.4 5.8 12 3z"/></g>'),
        sparkle: svg('<path fill="currentColor" d="M10 3.5c.5 3.7 2.8 6 6.5 6.5-3.7.5-6 2.8-6.5 6.5-.5-3.7-2.8-6-6.5-6.5 3.7-.5 6-2.8 6.5-6.5z"/><path fill="currentColor" d="M18 13.5c.3 2 1.5 3.2 3.5 3.5-2 .3-3.2 1.5-3.5 3.5-.3-2-1.5-3.2-3.5-3.5 2-.3 3.2-1.5 3.5-3.5z"/>'),
        external: svg('<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M8 16 16 8M10 8h6v6"/>')
    };

    /* Dedicated flags (3:2), drawn inline: no emoji, no letters. */
    const F = (body, view = "0 0 30 20") =>
        `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${view}" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">${body}</svg>`;
    const FLAGS = {
        en: F('<clipPath id="gd-flag-uk-t"><path d="M30 15h30v15zv15H0zH0V0zV0h30z"/></clipPath><path fill="#012169" d="M0 0h60v30H0z"/><path stroke="#fff" stroke-width="6" d="M0 0l60 30m0-30L0 30"/><path stroke="#C8102E" stroke-width="4" clip-path="url(#gd-flag-uk-t)" d="M0 0l60 30m0-30L0 30"/><path stroke="#fff" stroke-width="10" d="M30 0v30M0 15h60"/><path stroke="#C8102E" stroke-width="6" d="M30 0v30M0 15h60"/>', "0 0 60 30"),
        nl: F('<path fill="#21468B" d="M0 0h30v20H0z"/><path fill="#fff" d="M0 0h30v13.33H0z"/><path fill="#AE1C28" d="M0 0h30v6.67H0z"/>'),
        fr: F('<path fill="#CE1126" d="M0 0h30v20H0z"/><path fill="#fff" d="M0 0h20v20H0z"/><path fill="#002654" d="M0 0h10v20H0z"/>'),
        de: F('<path fill="#FFCE00" d="M0 0h30v20H0z"/><path fill="#D00" d="M0 0h30v13.33H0z"/><path fill="#000" d="M0 0h30v6.67H0z"/>'),
        he: F('<path fill="#fff" d="M0 0h30v20H0z"/><path fill="#0038B8" d="M0 2h30v3H0zM0 15h30v3H0z"/><path fill="none" stroke="#0038B8" stroke-width=".9" d="M15 5.8l3.64 6.3h-7.28zM15 14.2l-3.64-6.3h7.28z"/>'),
        ar: F('<path fill="#000" d="M0 0h30v20H0z"/><path fill="#fff" d="M0 0h30v13.33H0z"/><path fill="#009739" d="M0 0h30v6.67H0z"/><path fill="#EF3340" d="M0 0h7.5v20H0z"/>'),
        bg: F('<path fill="#D62612" d="M0 0h30v20H0z"/><path fill="#00966E" d="M0 0h30v13.33H0z"/><path fill="#fff" d="M0 0h30v6.67H0z"/>'),
        ru: F('<path fill="#D52B1E" d="M0 0h30v20H0z"/><path fill="#0039A6" d="M0 0h30v13.33H0z"/><path fill="#fff" d="M0 0h30v6.67H0z"/>'),
        zh: F('<path fill="#EE1C25" d="M0 0h30v20H0z"/><path fill="#FFFF00" d="M5 2l.67 2.07h2.18L6.09 5.35l.67 2.08L5 6.15 3.24 7.43l.67-2.08-1.76-1.28h2.18zM9.14 2.51l.48-.54-.37-.63.66.29.48-.55-.06.72.67.29-.71.16-.07.72-.37-.62zM11.01 4.14l.65-.32-.1-.72.51.52.65-.32-.34.65.5.52-.71-.13-.34.65-.1-.72zM11.04 6.73l.72-.03.2-.7.25.68.73-.02-.57.44.25.69-.61-.41-.57.45.2-.7zM9.22 8.38l.68.25.45-.57-.03.73.68.26-.7.19-.04.72-.39-.6-.71.19.46-.57z"/>')
    };

    let open = null;   // { button, panel, corner }

    function close(restoreFocus) {
        if (!open) return;
        const { button, panel, corner } = open;
        open = null;
        button.setAttribute("aria-expanded", "false");
        corner.removeAttribute("data-open");
        panel.hidden = true;
        if (restoreFocus) button.focus();
    }

    function toggle(entry) {
        const wasOpen = open && open.panel === entry.panel;
        close(false);
        if (wasOpen) return;
        open = entry;
        entry.panel.hidden = false;
        entry.corner.setAttribute("data-open", "");
        entry.button.setAttribute("aria-expanded", "true");
        (entry.panel.querySelector("a[aria-current]") || entry.panel.querySelector("a, summary"))
            ?.focus({ preventScroll: true });
    }

    function corner(side, id, label, iconHTML, items) {
        const wrap = document.createElement("div");
        wrap.className = `gd-shell gd-corner gd-corner--${side}`;
        wrap.dataset.gdCorner = id;

        const panel = document.createElement("div");
        panel.className = "gd-corner__panel";
        panel.id = `gd-corner-${id}`;
        panel.setAttribute("role", "region");
        panel.setAttribute("aria-label", label);
        panel.hidden = true;

        const heading = document.createElement("p");
        heading.className = "gd-corner__title";
        heading.textContent = label;
        panel.append(heading, ...items);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "gd-corner__button";
        button.setAttribute("aria-label", label);
        button.setAttribute("aria-expanded", "false");
        button.setAttribute("aria-controls", panel.id);
        button.innerHTML = iconHTML;

        const entry = { button, panel, corner: wrap };
        button.addEventListener("click", () => toggle(entry));

        /* Esc closes; minimal focus trap: Tab cycles button + panel controls. */
        wrap.addEventListener("keydown", (event) => {
            if (open !== entry) return;
            if (event.key === "Escape") {
                event.preventDefault();
                close(true);
                return;
            }
            if (event.key !== "Tab") return;
            const stops = [button, ...panel.querySelectorAll("a[href], summary")];
            const i = stops.indexOf(document.activeElement);
            const next = event.shiftKey ? (i <= 0 ? stops.length - 1 : i - 1) : (i + 1) % stops.length;
            event.preventDefault();
            stops[next].focus();
        });

        wrap.append(panel, button);
        return wrap;
    }

    function list(entries) {
        const ul = document.createElement("ul");
        ul.className = "gd-corner__list";
        entries.forEach((a, i) => {
            const li = document.createElement("li");
            li.style.setProperty("--i", i);
            li.append(a);
            ul.append(li);
        });
        return ul;
    }

    function askCorner() {
        const prompt = T(PROMPT);
        const q = encodeURIComponent(prompt);
        const links = TOOLS.map(([key, label, url]) => {
            const a = document.createElement("a");
            a.className = "gd-corner__link";
            a.dataset.gdAskTool = key;
            a.href = url(q);
            a.target = "_blank";
            a.rel = "noopener noreferrer";
            a.referrerPolicy = "no-referrer";
            a.innerHTML = `<span class="gd-corner__name"></span>${ICONS.external}<span class="gd-sr-only"></span>`;
            a.querySelector(".gd-corner__name").textContent = T(label);
            a.querySelector(".gd-sr-only").textContent = ` ${T("(opens in a new tab)")}`;
            return a;
        });

        const details = document.createElement("details");
        details.className = "gd-corner__prompt";
        const summary = document.createElement("summary");
        summary.textContent = T("See the prompt");
        const quote = document.createElement("p");
        quote.textContent = prompt;
        const note = document.createElement("p");
        note.className = "gd-corner__note";
        note.textContent = T("ChatGPT and Perplexity may send it straight away; Claude waits for you to press Send.");
        details.append(summary, quote, note);

        return corner("end", "ask", T("Ask an AI about George"), ICONS.sparkle, [list(links), details]);
    }

    function languageCorner() {
        const shell = window.GDShell || {};
        const entries = window.GDI18N?.switcherLinks(shell.isLocal, shell.localRoot) || [];
        if (entries.length < 2) return null;
        const links = entries.map((entry) => {
            const a = document.createElement("a");
            a.className = "gd-corner__link";
            a.href = entry.href;
            a.hreflang = entry.tag;
            a.dataset.gdLangCode = entry.code;
            if (entry.current) a.setAttribute("aria-current", "true");
            a.innerHTML = `<span class="gd-corner__flag">${FLAGS[entry.code] || ""}</span><span class="gd-corner__name"></span>`;
            const name = a.querySelector(".gd-corner__name");
            name.textContent = entry.name;
            name.lang = entry.tag;   // rows keep the panel's direction; only the name is RTL
            name.dir = entry.dir;
            return a;
        });
        return corner("start", "language", T("Language"), ICONS.globe, [list(links)]);
    }

    function init() {
        if (document.querySelector("[data-gd-corner]")) return;
        [languageCorner(), askCorner()].filter(Boolean).forEach((node) => document.body.append(node));

        document.addEventListener("pointerdown", (event) => {
            if (open && !open.corner.contains(event.target)) close(false);
        });
        document.addEventListener("focusin", (event) => {
            if (open && !open.corner.contains(event.target)) close(false);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init, { once: true });
    } else {
        init();
    }
})();
