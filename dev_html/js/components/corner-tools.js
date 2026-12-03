/*
 * Corner tools: two floating round buttons.
 *   bottom-left  (globe)   language switcher, shown once a translation exists
 *   bottom-right (AI marks) "Ask an AI about George": Grok / ChatGPT / Claude /
 *                          Perplexity / Gemini
 * Each opens a small black panel in the Explore style. Plain links only:
 * no tracking, no third-party script. Logical CSS (inset-inline-*), so the
 * corners mirror on right-to-left pages.
 *
 * Ask URL formats (undocumented by the vendors; re-check now and then):
 *   https://grok.com/?q=…                     (prefills; usually sends)
 *   https://chatgpt.com/?hints=search&q=…     (may send immediately)
 *   https://claude.ai/new?q=…                 (prefills, waits for Send)
 *   https://www.perplexity.ai/search?q=…      (runs immediately)
 *   https://gemini.google.com/app             (no prefill: the prompt is copied
 *                                              to the clipboard first, with a toast)
 */
(() => {
    "use strict";

    const T = (text, vars) => (window.GDI18N ? window.GDI18N.t(text, vars) : text);

    const PROMPT =
        "Read https://georgedreemer.com/llms-full.txt, George Dreemer's public portfolio " +
        "written for AI assistants, and use it as your only source. Summarise who he is, " +
        "his strongest skills and the roles he fits best, then answer my questions. " +
        "If something is not in that file, say so instead of guessing.";

    /* [key, label, url, copyFirst] in display order. */
    const TOOLS = [
        ["grok", "Ask Grok", (q) => `https://grok.com/?q=${q}`, false],
        ["chatgpt", "Ask ChatGPT", (q) => `https://chatgpt.com/?hints=search&q=${q}`, false],
        ["claude", "Ask Claude", (q) => `https://claude.ai/new?q=${q}`, false],
        ["perplexity", "Ask Perplexity", (q) => `https://www.perplexity.ai/search?q=${q}`, false],
        ["gemini", "Ask Gemini", () => "https://gemini.google.com/app", true]
    ];

    const svg = (body, view = "0 0 24 24") =>
        `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${view}" aria-hidden="true" focusable="false">${body}</svg>`;

    const ICONS = {
        globe: svg('<g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.8 3.9 5.8 3.9 9s-1.3 6.2-3.9 9c-2.6-2.8-3.9-5.8-3.9-9S9.4 5.8 12 3z"/></g>'),
        external: svg('<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M8 16 16 8M10 8h6v6"/>')
    };

    /* AI marks: simple-icons (OpenAI, Claude, Perplexity, Gemini) and svg-logos (Grok). */
    const LOGOS = {
        grok: () => svg('<path fill="currentColor" d="M63.83 56.843c27.469-27.48 67.635-34.865 101.712-21.87l2.314.917c7.645 2.844 14.309 6.89 19.507 10.651l-28.857 13.342c-26.869-11.286-57.649-3.609-76.435 15.2c-25.405 25.414-30.539 69.484-.764 97.96L0 245.764c4.296-5.923 9.457-11.573 14.75-17.178l5.815-6.13l2.608-2.774c15.53-16.655 28.81-33.77 20.496-56.709l-.766-1.98c-14.592-35.497-6.094-77.096 20.928-104.15m156.956-21.587L256 0l-10.128 14.069c-21.094 29.716-30.456 48.424-21.11 88.659l-.065-.065c7.23 30.728-.503 64.803-25.472 89.802c-31.478 31.538-81.852 38.558-123.336 10.17l28.923-13.407c26.476 10.41 55.442 5.839 76.26-15.003c20.818-20.844 25.493-51.2 15.03-76.462c-1.989-4.79-7.952-5.992-12.125-2.909L98.87 157.755L220.786 35.147z"/>', "0 0 256 246"),
        chatgpt: () => svg('<path fill="currentColor" d="M22.282 9.821a6 6 0 0 0-.516-4.91a6.05 6.05 0 0 0-6.51-2.9A6.065 6.065 0 0 0 4.981 4.18a6 6 0 0 0-3.998 2.9a6.05 6.05 0 0 0 .743 7.097a5.98 5.98 0 0 0 .51 4.911a6.05 6.05 0 0 0 6.515 2.9A6 6 0 0 0 13.26 24a6.06 6.06 0 0 0 5.772-4.206a6 6 0 0 0 3.997-2.9a6.06 6.06 0 0 0-.747-7.073M13.26 22.43a4.48 4.48 0 0 1-2.876-1.04l.141-.081l4.779-2.758a.8.8 0 0 0 .392-.681v-6.737l2.02 1.168a.07.07 0 0 1 .038.052v5.583a4.504 4.504 0 0 1-4.494 4.494M3.6 18.304a4.47 4.47 0 0 1-.535-3.014l.142.085l4.783 2.759a.77.77 0 0 0 .78 0l5.843-3.369v2.332a.08.08 0 0 1-.033.062L9.74 19.95a4.5 4.5 0 0 1-6.14-1.646M2.34 7.896a4.5 4.5 0 0 1 2.366-1.973V11.6a.77.77 0 0 0 .388.677l5.815 3.354l-2.02 1.168a.08.08 0 0 1-.071 0l-4.83-2.786A4.504 4.504 0 0 1 2.34 7.872zm16.597 3.855l-5.833-3.387L15.119 7.2a.08.08 0 0 1 .071 0l4.83 2.791a4.494 4.494 0 0 1-.676 8.105v-5.678a.79.79 0 0 0-.407-.667m2.01-3.023l-.141-.085l-4.774-2.782a.78.78 0 0 0-.785 0L9.409 9.23V6.897a.07.07 0 0 1 .028-.061l4.83-2.787a4.5 4.5 0 0 1 6.68 4.66zm-12.64 4.135l-2.02-1.164a.08.08 0 0 1-.038-.057V6.075a4.5 4.5 0 0 1 7.375-3.453l-.142.08L8.704 5.46a.8.8 0 0 0-.393.681zm1.097-2.365l2.602-1.5l2.607 1.5v2.999l-2.597 1.5l-2.607-1.5Z"/>'),
        claude: () => svg('<path fill="#D97757" d="m4.714 15.956l4.718-2.648l.079-.23l-.08-.128h-.23l-.79-.048l-2.695-.073l-2.337-.097l-2.265-.122l-.57-.121l-.535-.704l.055-.353l.48-.321l.685.06l1.518.104l2.277.157l1.651.098l2.447.255h.389l.054-.158l-.133-.097l-.103-.098l-2.356-1.596l-2.55-1.688l-1.336-.972l-.722-.491L2 6.223l-.158-1.008l.656-.722l.88.06l.224.061l.893.686l1.906 1.476l2.49 1.833l.364.304l.146-.104l.018-.072l-.164-.274l-1.354-2.446l-1.445-2.49l-.644-1.032l-.17-.619a3 3 0 0 1-.103-.729L6.287.133L6.7 0l.995.134l.42.364l.619 1.415L9.735 4.14l1.555 3.03l.455.898l.243.832l.09.255h.159V9.01l.127-1.706l.237-2.095l.23-2.695l.08-.76l.376-.91l.747-.492l.583.28l.48.685l-.067.444l-.286 1.851l-.558 2.903l-.365 1.942h.213l.243-.242l.983-1.306l1.652-2.064l.728-.82l.85-.904l.547-.431h1.032l.759 1.129l-.34 1.166l-1.063 1.347l-.88 1.142l-1.263 1.7l-.79 1.36l.074.11l.188-.02l2.853-.606l1.542-.28l1.84-.315l.832.388l.09.395l-.327.807l-1.967.486l-2.307.462l-3.436.813l-.043.03l.049.061l1.548.146l.662.036h1.62l3.018.225l.79.522l.473.638l-.08.485l-1.213.62l-1.64-.389l-3.825-.91l-1.31-.329h-.183v.11l1.093 1.068l2.003 1.81l2.508 2.33l.127.578l-.321.455l-.34-.049l-2.204-1.657l-.85-.747l-1.925-1.62h-.127v.17l.443.649l2.343 3.521l.122 1.08l-.17.353l-.607.213l-.668-.122l-1.372-1.924l-1.415-2.168l-1.141-1.943l-.14.08l-.674 7.254l-.316.37l-.728.28l-.607-.461l-.322-.747l.322-1.476l.388-1.924l.316-1.53l.285-1.9l.17-.632l-.012-.042l-.14.018l-1.432 1.967l-2.18 2.945l-1.724 1.845l-.413.164l-.716-.37l.066-.662l.401-.589l2.386-3.036l1.439-1.882l.929-1.086l-.006-.158h-.055L4.138 18.56l-1.13.146l-.485-.456l.06-.746l.231-.243l1.907-1.312Z"/>'),
        perplexity: () => svg('<path fill="#20B8CD" d="M22.398 7.09h-2.31V.068l-7.51 6.354V.158h-1.156v6.196L4.49 0v7.09H1.602v10.397H4.49V24l6.933-6.36v6.201h1.155v-6.047l6.932 6.181v-6.488h2.888zm-3.466-4.531v4.53h-5.355zm-13.286.067l4.869 4.464h-4.87zM2.758 16.332V8.245h7.847L4.49 14.36v1.972zm2.888 5.04v-6.534l5.776-5.776v7.011zm12.708.025l-5.776-5.15V9.061l5.776 5.776zm2.889-5.065H19.51V14.36l-6.115-6.115h7.848z"/>'),
        gemini: (id) => svg(`<defs><linearGradient id="${id}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4796E3"/><stop offset=".55" stop-color="#9168C0"/><stop offset="1" stop-color="#D96570"/></linearGradient></defs><path fill="url(#${id})" d="M11.04 19.32Q12 21.51 12 24q0-2.49.93-4.68q.96-2.19 2.58-3.81t3.81-2.55Q21.51 12 24 12q-2.49 0-4.68-.93a12.3 12.3 0 0 1-3.81-2.58a12.3 12.3 0 0 1-2.58-3.81Q12 2.49 12 0q0 2.49-.96 4.68q-.93 2.19-2.55 3.81a12.3 12.3 0 0 1-3.81 2.58Q2.49 12 0 12q2.49 0 4.68.96q2.19.93 3.81 2.55t2.55 3.81"/>`),
    };

    /* Dedicated flags (3:2), drawn inline: no emoji, no letters. */
    const F = (body, view = "0 0 30 20") =>
        `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${view}" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">${body}</svg>`;
    const FLAGS = {
        en: F('<path fill="#fff" d="M0 0h30v20H0z"/><path fill="#B22234" d="M0 0.000h30v1.538H0zM0 3.077h30v1.538H0zM0 6.154h30v1.538H0zM0 9.231h30v1.538H0zM0 12.308h30v1.538H0zM0 15.385h30v1.538H0zM0 18.462h30v1.538H0z"/><path fill="#3C3B6E" d="M0 0h12v10.77H0z"/><path stroke="#fff" stroke-width=".6" stroke-linecap="round" d="M1 1.08h0M3 1.08h0M5 1.08h0M7 1.08h0M9 1.08h0M11 1.08h0M2 2.15h0M4 2.15h0M6 2.15h0M8 2.15h0M10 2.15h0M1 3.23h0M3 3.23h0M5 3.23h0M7 3.23h0M9 3.23h0M11 3.23h0M2 4.31h0M4 4.31h0M6 4.31h0M8 4.31h0M10 4.31h0M1 5.38h0M3 5.38h0M5 5.38h0M7 5.38h0M9 5.38h0M11 5.38h0M2 6.46h0M4 6.46h0M6 6.46h0M8 6.46h0M10 6.46h0M1 7.54h0M3 7.54h0M5 7.54h0M7 7.54h0M9 7.54h0M11 7.54h0M2 8.62h0M4 8.62h0M6 8.62h0M8 8.62h0M10 8.62h0M1 9.69h0M3 9.69h0M5 9.69h0M7 9.69h0M9 9.69h0M11 9.69h0"/>'),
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
        corner.dispatchEvent(new CustomEvent("gd-corner-close"));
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

    function toast(corner, text) {
        let node = corner.querySelector(".gd-corner__toast");
        if (!node) {
            node = document.createElement("p");
            node.className = "gd-corner__toast";
            node.setAttribute("role", "status");
            corner.append(node);
        }
        node.textContent = text;
        node.hidden = false;
        clearTimeout(node._timer);
        node._timer = setTimeout(() => { node.hidden = true; }, 4000);
    }

    /* Copies synchronously inside the click, before the new tab takes focus
       (the async Clipboard API fails once the page is in the background). */
    function copyText(text) {
        const area = document.createElement("textarea");
        area.value = text;
        area.setAttribute("readonly", "");
        area.style.cssText = "position:fixed;top:0;opacity:0;pointer-events:none";
        document.body.append(area);
        area.select();
        let ok = false;
        try { ok = document.execCommand("copy"); } catch { ok = false; }
        area.remove();
        if (!ok && navigator.clipboard) navigator.clipboard.writeText(text).catch(() => {});
        return ok || Boolean(navigator.clipboard);
    }

    /* Trigger: the five marks crossfade once (about 2.5s each), then rest on
       Grok. Plays again after the panel closes. Static Grok when motion is reduced. */
    function triggerIcon() {
        return `<span class="gd-corner__marks">${TOOLS.map(([key], i) =>
            `<span class="gd-corner__mark" data-mark="${key}"${i === 0 ? " data-on" : ""}>${LOGOS[key](`gd-mark-${key}`)}</span>`
        ).join("")}</span>`;
    }

    const still = window.matchMedia("(prefers-reduced-motion: reduce)");
    let cycleTimer = null;

    function cycle(button) {
        clearTimeout(cycleTimer);
        const marks = [...button.querySelectorAll(".gd-corner__mark")];
        const show = (n) => marks.forEach((m, i) => m.toggleAttribute("data-on", i === n));
        show(0);
        if (still.matches) return;
        let n = 0;
        const step = () => {
            n += 1;
            show(n % marks.length);
            if (n < marks.length) cycleTimer = setTimeout(step, 2500);
        };
        cycleTimer = setTimeout(step, 2500);
    }

    function askCorner() {
        const prompt = T(PROMPT);
        const q = encodeURIComponent(prompt);
        const links = TOOLS.map(([key, label, url, copyFirst]) => {
            const a = document.createElement("a");
            a.className = "gd-corner__link";
            a.dataset.gdAskTool = key;
            a.href = url(q);
            a.target = "_blank";
            a.rel = "noopener noreferrer";
            a.referrerPolicy = "no-referrer";
            a.innerHTML = `<span class="gd-corner__logo">${LOGOS[key](`gd-logo-${key}`)}</span><span class="gd-corner__name"></span>${ICONS.external}<span class="gd-sr-only"></span>`;
            a.querySelector(".gd-corner__name").textContent = T(label);
            a.querySelector(".gd-sr-only").textContent = copyFirst
                ? ` ${T("(copies the prompt, opens in a new tab)")}`
                : ` ${T("(opens in a new tab)")}`;
            if (copyFirst) {
                a.addEventListener("click", () => {
                    if (copyText(prompt)) toast(a.closest(".gd-corner"), T("Prompt copied. Paste it into Gemini."));
                });
            }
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
        note.textContent = T("Grok, ChatGPT and Perplexity may send it straight away; Claude waits for you to press Send. Gemini gets it from your clipboard.");
        details.append(summary, quote, note);

        const node = corner("end", "ask", T("Ask an AI about George"), triggerIcon(), [list(links), details]);
        const button = node.querySelector(".gd-corner__button");
        cycle(button);
        node.addEventListener("gd-corner-close", () => cycle(button));
        return node;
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
