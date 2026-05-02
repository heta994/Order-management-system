import json
import re
from pathlib import Path


ROOT = Path(r"c:\xampp\htdocs\Order management system")
IMPORT_SQL = ROOT / "import_products.sql"


def extract_images_value(line: str) -> str | None:
    # capture the images SQL literal (9th value) right before status
    m = re.search(r",\s*'([^']*)'\s*,\s*'active'\s*\);\s*$", line)
    return m.group(1) if m else None


def normalize_images_literal(val: str) -> list[str] | None:
    raw = val.strip()
    # common broken forms:
    # [[\"images/products/X.jpg\"]]
    # the file contains literal backslash-quote sequences: \"
    raw = raw.replace('\\"', '"').replace('\\\"', '"').replace('\"', '"')
    if raw.startswith("[[") and raw.endswith("]]"):
        raw = raw[1:-1]
    try:
        parsed = json.loads(raw)
    except Exception:
        return None
    if isinstance(parsed, list) and parsed and isinstance(parsed[0], str):
        return [parsed[0]]
    return None


lines = IMPORT_SQL.read_text(encoding="utf-8").splitlines(True)
out = []
fixed = 0
kept = 0

for line in lines:
    val = extract_images_value(line)
    if val is None:
        out.append(line)
        continue

    imgs = normalize_images_literal(val)
    if not imgs:
        out.append(line)
        kept += 1
        continue

    new_json = json.dumps(imgs)
    line2 = re.sub(
        r",\s*'([^']*)'\s*,\s*'active'\s*\);\s*$",
        f", '{new_json}', 'active');\n",
        line,
        count=1,
    )
    out.append(line2)
    if line2 != line:
        fixed += 1

IMPORT_SQL.write_text("".join(out), encoding="utf-8", newline="\n")
print("fixed_lines", fixed)
print("unparsed_lines_left", kept)

