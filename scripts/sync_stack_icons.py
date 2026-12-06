#!/usr/bin/env python3
"""Single source of truth for stack badge icons.

The landing page (dev_html/index.html) holds the canonical icon for every
tool that appears there. Tools that only appear on a subpage keep their
best current icon and are added to the catalog.

  python3 scripts/sync_stack_icons.py              apply the catalog to every page
  python3 scripts/sync_stack_icons.py --extract    rebuild the catalog from the landing
  python3 scripts/sync_stack_icons.py --check      write nothing; fail if a page is out of sync
"""
from __future__ import annotations

import argparse
import json
import re
import sys
from collections import defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SRC = ROOT / "dev_html"
CATALOG_PATH = ROOT / "seo" / "stack-icons.json"
TRANSLATED = ("nl", "fr", "de", "he", "ar", "bg", "ru", "zh")

LI_RE = re.compile(r"<li\b([^>]*\bstack-badge\b[^>]*)>(.*?)</li>", re.S)
NAME_RE = re.compile(r"<span\b[^>]*\bstack-badge__name\b[^>]*>.*?</span>", re.S)
NAME_TEXT_RE = re.compile(r"<span\b[^>]*\bstack-badge__name\b[^>]*>(.*?)</span>", re.S)
CLASS_RE = re.compile(r"""\sclass\s*=\s*(['"])(.*?)\1""", re.S)

# html.parser treats a later <img ... /> as a container if an earlier <img> on
# the same page was written without a self-closing slash, and then hides the
# badge name inside the image. Keep every catalog <img> in landing form (/>).
def self_close_imgs(icon: str) -> str:
    stripped = icon.strip()
    if not stripped.lower().startswith("<img"):
        return icon
    if stripped.endswith("/>"):
        return icon
    if stripped.endswith(">"):
        # Preserve indent around the tag; only close the final '>'.
        idx = icon.rfind(">")
        return icon[:idx].rstrip() + " />" + icon[idx + 1 :]
    return icon


# When two subpage-only icons compete, prefer a real logo over a letter mark,
# then prefer these English pages in order.
PAGE_PRIORITY = (
    "index.html",
    "work/datasafari.html",
    "education/masters.html",
    "work/skipschoolmakemoney.html",
    "work/cryptopandemic.html",
    "work/dreemcorp.html",
    "education/bachelors.html",
    "work/thoughtbubble.html",
)


def norm_space(text: str) -> str:
    return re.sub(r"\s+", " ", text or "").strip()


def english_html_pages() -> list[Path]:
    pages = []
    for path in sorted(SRC.rglob("*.html")):
        rel = path.relative_to(SRC)
        if rel.parts[0] in TRANSLATED or any(p == "archive" or p.startswith(".") for p in rel.parts):
            continue
        pages.append(path)
    return pages


def all_html_pages() -> list[Path]:
    pages = []
    for path in sorted(SRC.rglob("*.html")):
        rel = path.relative_to(SRC)
        if any(p == "archive" or p.startswith(".") for p in rel.parts):
            continue
        pages.append(path)
    return pages


def iter_badges(html: str):
    """Yield (match, attrs, inner, name, icon, name_span) for each stack badge."""
    for match in LI_RE.finditer(html):
        attrs, inner = match.group(1), match.group(2)
        name_match = NAME_RE.search(inner)
        if not name_match:
            continue
        text_match = NAME_TEXT_RE.search(inner)
        name = norm_space(text_match.group(1) if text_match else "")
        icon = inner[: name_match.start()].strip()
        yield match, attrs, inner, name, icon, name_match.group(0)


def class_attr(attrs: str) -> str:
    match = CLASS_RE.search(attrs)
    return norm_space(match.group(2)) if match else "stack-badge"


def with_class(attrs: str, wanted: str) -> str:
    if CLASS_RE.search(attrs):
        return CLASS_RE.sub(f' class="{wanted}"', attrs, count=1)
    return f' class="{wanted}"' + attrs


def load_catalog(path: Path = CATALOG_PATH) -> dict:
    data = json.loads(path.read_text("utf-8"))
    tools = data.get("tools") or data
    return tools


def resolve_map(tools: dict) -> dict[str, str]:
    """Visible badge name (any language) -> canonical catalog key."""
    mapping = {}
    for key, entry in tools.items():
        mapping[key] = key
        for alias in entry.get("aliases") or []:
            mapping[alias] = key
    return mapping


def icon_score(icon: str, page: str) -> tuple:
    compact = norm_space(icon)
    score = 0
    has_graphic = bool(
        re.search(r"<img\b", icon, re.I)
        or re.search(r"<svg\b", icon, re.I)
        or "stack-badge__flag" in icon
    )
    letter_only = "stack-badge__mark" in icon and not re.search(r"<svg\b", icon, re.I)
    if has_graphic and not letter_only:
        score += 20
    if "data:image" in icon or "simpleicons.org" in icon or "jsdelivr.net" in icon:
        score += 10
    if re.search(r'width="18"', compact) and re.search(r'height="18"', compact):
        score += 2
    if "/>" in icon:
        score += 1
    try:
        rank = PAGE_PRIORITY.index(page)
    except ValueError:
        rank = len(PAGE_PRIORITY) + 1
    return (score, -rank)


def extract_aliases(landing_names: list[str], tools: dict) -> None:
    """Fill alias lists from translated landing pages, by badge position."""
    for lang in TRANSLATED:
        path = SRC / lang / "index.html"
        if not path.exists():
            continue
        names = [name for *_, name, icon, _ in iter_badges(path.read_text("utf-8"))]
        for english, translated in zip(landing_names, names):
            if translated == english:
                continue
            entry = tools[english]
            aliases = entry.setdefault("aliases", [])
            if translated not in aliases:
                aliases.append(translated)


def extract() -> dict:
    landing = (SRC / "index.html").read_text("utf-8")
    tools = {}
    landing_names = []
    for match, attrs, inner, name, icon, _ in iter_badges(landing):
        landing_names.append(name)
        tools[name] = {
            "icon": self_close_imgs(icon),
            "class": class_attr(attrs),
            "aliases": [],
        }

    # Reuse a landing icon when a subpage-only tool is clearly the same logo.
    landing_by_src = {}
    for name, entry in tools.items():
        src = re.search(r"""src=(['"])(https://cdn\.simpleicons\.org/[^'"]+)\1""", entry["icon"])
        if src:
            landing_by_src[src.group(2)] = name

    extras: dict[str, list[tuple[str, str, str]]] = defaultdict(list)
    for path in english_html_pages():
        rel = path.relative_to(SRC).as_posix()
        if rel == "index.html":
            continue
        for match, attrs, inner, name, icon, _ in iter_badges(path.read_text("utf-8")):
            if name in tools:
                continue
            extras[name].append((rel, icon, class_attr(attrs)))

    for name, variants in extras.items():
        best = max(variants, key=lambda item: icon_score(item[1], item[0]))
        page, icon, cls = best
        # If this is the same Simple Icons asset the landing already uses, take
        # the landing's markup so the two badges stay visually identical.
        src = re.search(r"""src=(['"])(https://cdn\.simpleicons\.org/[^'"]+)\1""", icon)
        if src:
            raw_src = src.group(2)
            # Treat /tiktok and /tiktok/000000 as the same family; prefer landing.
            slug = raw_src.split("cdn.simpleicons.org/", 1)[1].split("/", 1)[0]
            for land_src, land_name in landing_by_src.items():
                land_slug = land_src.split("cdn.simpleicons.org/", 1)[1].split("/", 1)[0]
                if slug == land_slug:
                    icon = tools[land_name]["icon"]
                    cls = tools[land_name]["class"]
                    break
        tools[name] = {
            "icon": self_close_imgs(icon),
            "class": cls,
            "aliases": [],
            "not_on_landing": True,
            "taken_from": page,
        }

    extract_aliases(landing_names, tools)
    return tools


def write_catalog(tools: dict) -> None:
    CATALOG_PATH.parent.mkdir(parents=True, exist_ok=True)
    payload = {"tools": tools}
    CATALOG_PATH.write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n", "utf-8")


def apply_to_html(html: str, tools: dict | None = None) -> tuple[str, list[str]]:
    """Rewrite every stack badge icon from the catalog. Name text is left alone."""
    if tools is None:
        tools = load_catalog()
    aliases = resolve_map(tools)
    changes = []
    unknown = []
    out = []
    last = 0
    for match, attrs, inner, name, icon, name_span in iter_badges(html):
        key = aliases.get(name)
        if key is None:
            unknown.append(name)
            continue
        entry = tools[key]
        wanted_icon = entry["icon"]
        wanted_class = entry["class"]
        current_class = class_attr(attrs)
        if icon == wanted_icon and current_class == wanted_class:
            continue
        name_match = NAME_RE.search(inner)
        prefix = inner[: name_match.start()]
        lead_match = re.match(r"^(\s*)", prefix)
        lead = lead_match.group(1) if lead_match else ""
        # Keep the whitespace that currently sits immediately before the name.
        trail_match = re.search(r"(\s*)$", prefix)
        trail = trail_match.group(1) if trail_match else "\n"
        new_inner = lead + wanted_icon + trail + inner[name_match.start() :]
        new_attrs = with_class(attrs, wanted_class) if current_class != wanted_class else attrs
        new_li = f"<li{new_attrs}>{new_inner}</li>"
        out.append(html[last : match.start()])
        out.append(new_li)
        last = match.end()
        detail = []
        if icon != wanted_icon:
            detail.append("icon")
        if current_class != wanted_class:
            detail.append(f"class {current_class!r}->{wanted_class!r}")
        changes.append(f"{name}" + (f" ({', '.join(detail)})" if detail else ""))
    if unknown:
        missing = ", ".join(sorted(set(unknown)))
        raise ValueError(f"stack badge not in seo/stack-icons.json: {missing}")
    if not changes:
        return html, []
    out.append(html[last:])
    return "".join(out), changes


def apply_path(path: Path, tools: dict, write: bool) -> list[str]:
    original = path.read_text("utf-8")
    updated, changes = apply_to_html(original, tools)
    if write and changes:
        path.write_text(updated, "utf-8")
    return changes


def main(argv=None) -> int:
    parser = argparse.ArgumentParser(
        description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter
    )
    parser.add_argument("--extract", action="store_true", help="rebuild seo/stack-icons.json")
    parser.add_argument("--check", action="store_true", help="write nothing; fail if stale")
    args = parser.parse_args(argv)

    if args.extract:
        tools = extract()
        write_catalog(tools)
        extras = [k for k, v in tools.items() if v.get("not_on_landing")]
        print(f"{CATALOG_PATH.relative_to(ROOT)}: {len(tools)} tools, {len(extras)} not on landing")
        for name in extras:
            print(f"  + {name}  from {tools[name]['taken_from']}")
        return 0

    if not CATALOG_PATH.exists():
        print(f"missing {CATALOG_PATH.relative_to(ROOT)}; run --extract first", file=sys.stderr)
        return 1

    tools = load_catalog()
    stale = []
    for path in all_html_pages():
        try:
            changes = apply_path(path, tools, write=not args.check)
        except ValueError as exc:
            print(f"ERROR {path.relative_to(ROOT)}: {exc}", file=sys.stderr)
            return 1
        if changes:
            rel = path.relative_to(ROOT).as_posix()
            stale.append(rel)
            verb = "STALE" if args.check else "UPDATE"
            print(f"{verb} {rel} ({len(changes)} badges)")
    if args.check:
        return 1 if stale else 0
    if not stale:
        print("stack icons already in sync")
    else:
        print(f"stack icons updated on {len(stale)} pages")
    return 0


if __name__ == "__main__":
    sys.exit(main())
