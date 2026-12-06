import importlib.util
import unittest
from collections import defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SCRIPT = ROOT / "scripts" / "sync_stack_icons.py"
spec = importlib.util.spec_from_file_location("sync_stack_icons", SCRIPT)
if spec is None or spec.loader is None:
    raise ImportError(f"Cannot load {SCRIPT}")
mod = importlib.util.module_from_spec(spec)
spec.loader.exec_module(mod)


def badges_by_key(path, aliases):
    items = []
    for _match, attrs, _inner, name, icon, _span in mod.iter_badges(path.read_text("utf-8")):
        key = aliases.get(name)
        items.append((name, key, icon, mod.class_attr(attrs)))
    return items


class StackIconTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.tools = mod.load_catalog()
        cls.aliases = mod.resolve_map(cls.tools)
        cls.pages = list(mod.all_html_pages())

    def test_catalog_exists_and_has_tools(self):
        self.assertTrue(mod.CATALOG_PATH.exists())
        self.assertGreaterEqual(len(self.tools), 90)

    def test_every_badge_is_in_the_catalog(self):
        missing = []
        for path in self.pages:
            for name, key, _icon, _cls in badges_by_key(path, self.aliases):
                if key is None:
                    missing.append(f"{path.relative_to(ROOT)}: {name}")
        self.assertEqual(missing, [])

    def test_each_tool_icon_matches_on_every_page(self):
        """The same tool has identical icon markup (and badge class) everywhere."""
        by_key = defaultdict(list)
        for path in self.pages:
            rel = path.relative_to(ROOT).as_posix()
            for name, key, icon, cls in badges_by_key(path, self.aliases):
                if key is None:
                    continue
                by_key[key].append((rel, name, icon, cls))
        mismatches = []
        for key, occs in sorted(by_key.items()):
            icons = {icon for _rel, _name, icon, _cls in occs}
            classes = {cls for _rel, _name, _icon, cls in occs}
            if len(icons) > 1 or len(classes) > 1:
                detail = ", ".join(f"{rel}" for rel, *_ in occs)
                mismatches.append(f"{key}: {len(icons)} icon variants, {len(classes)} classes ({detail})")
        self.assertEqual(mismatches, [])

    def test_icons_match_the_catalog(self):
        mismatches = []
        for path in self.pages:
            rel = path.relative_to(ROOT).as_posix()
            for name, key, icon, cls in badges_by_key(path, self.aliases):
                if key is None:
                    continue
                entry = self.tools[key]
                if icon != entry["icon"] or cls != entry["class"]:
                    mismatches.append(f"{rel} {name} ({key})")
        self.assertEqual(mismatches, [])

    def test_apply_is_idempotent(self):
        changed = []
        for path in self.pages:
            html = path.read_text("utf-8")
            updated, changes = mod.apply_to_html(html, self.tools)
            if changes or updated != html:
                changed.append(path.relative_to(ROOT).as_posix())
        self.assertEqual(changed, [])

    def test_apply_does_not_change_which_tools_are_listed(self):
        sample = """<ul>
              <li class="stack-badge stack-badge--text">
                <span class="stack-badge__mark" style="background:#423cb9;" aria-hidden="true">mpl</span>
                <span class="stack-badge__name">Matplotlib</span>
              </li>
            </ul>
            """
        updated, changes = mod.apply_to_html(sample, self.tools)
        self.assertTrue(changes)
        names = [n for *_rest, n, _icon, _span in mod.iter_badges(updated)]
        self.assertEqual(names, ["Matplotlib"])
        self.assertIn("Matplotlib", updated)
        self.assertNotIn("mpl</span>", updated)
        self.assertIn(self.tools["Matplotlib"]["icon"], updated)
        self.assertIn('class="stack-badge"', updated)
        self.assertNotIn("stack-badge--text", updated)



    def test_badge_names_are_direct_children(self):
        """html.parser must see the name span as a child of the li, not of an img."""
        from bs4 import BeautifulSoup
        nested = []
        for path in self.pages:
            soup = BeautifulSoup(path.read_text("utf-8"), "html.parser")
            for span in soup.select("span.stack-badge__name"):
                if span.parent.name != "li":
                    nested.append(
                        f"{path.relative_to(ROOT)} {span.get_text(strip=True)} inside <{span.parent.name}>"
                    )
        self.assertEqual(nested, [])


if __name__ == "__main__":

    unittest.main()
