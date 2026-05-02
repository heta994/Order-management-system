import json
import os
import re
from pathlib import Path


ROOT = Path(r"c:\xampp\htdocs\Order management system")
IMG_DIR = ROOT / "images" / "products"
IMPORT_SQL = ROOT / "import_products.sql"


def slugify_filename(stem: str) -> str:
    s = stem.strip().lower()
    s = s.replace("&", " and ")
    s = re.sub(r"[^a-z0-9]+", "-", s).strip("-")
    s = re.sub(r"-+", "-", s)
    return s or "image"


def parse_images_sql_value(val: str) -> list[str] | None:
    """
    `val` is a SQL string literal content like:
      ["images/products/Foo.jpg"]
      [[\"images/products/Foo.jpg\"]]   (broken)
    Return list of strings or None if cannot parse.
    """
    raw = val.strip()

    # Fix broken escaping patterns we introduced earlier
    raw = raw.replace(r"\\\"", '"')
    if raw.startswith("[[") and raw.endswith("]]"):
        raw = raw[1:-1]

    try:
        parsed = json.loads(raw)
        if isinstance(parsed, list) and all(isinstance(x, str) for x in parsed):
            return parsed
    except Exception:
        return None
    return None


# 1) Rename image files to clean slugs (kebab-case) with unique names
existing = {p.name.lower(): p.name for p in IMG_DIR.iterdir() if p.is_file()}
seen: set[str] = set(existing.keys())
renames: list[tuple[str, str]] = []

for p in sorted([x for x in IMG_DIR.iterdir() if x.is_file()], key=lambda x: x.name.lower()):
    ext = p.suffix.lower()
    new_base = slugify_filename(p.stem)
    new_name = f"{new_base}{ext}"

    # ensure uniqueness
    i = 2
    while new_name.lower() in seen and new_name.lower() != p.name.lower():
        new_name = f"{new_base}-{i}{ext}"
        i += 1

    if new_name.lower() != p.name.lower():
        renames.append((p.name, new_name))
        seen.add(new_name.lower())

for old, new in renames:
    (IMG_DIR / old).rename(IMG_DIR / new)

# Build mapping old relative path -> new relative path
file_map: dict[str, str] = {}
for old, new in renames:
    file_map[f"images/products/{old}"] = f"images/products/{new}"


# 2) Normalize/fix `import_products.sql` images column into valid JSON strings and apply renamed filenames
text = IMPORT_SQL.read_text(encoding="utf-8")
out_lines: list[str] = []
fixed_lines = 0

# Match the images SQL literal: , '<images-json>', 'active');
img_pat = re.compile(r",\s*'(\[[^\']*\])'\s*,\s*'active'\s*\);")

for line in text.splitlines(True):
    m = img_pat.search(line)
    if not m:
        out_lines.append(line)
        continue

    images_raw = m.group(1)
    images = parse_images_sql_value(images_raw)
    if not images:
        out_lines.append(line)
        continue

    # Keep only first image, ensure no duplicates per product row
    img0 = images[0]

    # If it points to a renamed file, swap it
    img0 = file_map.get(img0, img0)

    # If missing extension but there is an exact file match by stem, try to resolve
    if img0.startswith("images/products/") and "." not in os.path.basename(img0):
        stem = os.path.basename(img0).lower()
        candidates = list(IMG_DIR.glob(stem + ".*"))
        if candidates:
            img0 = "images/products/" + candidates[0].name

    new_json = json.dumps([img0])
    line2 = img_pat.sub(f", '{new_json}', 'active');", line, count=1)
    if line2 != line:
        fixed_lines += 1
    out_lines.append(line2)

IMPORT_SQL.write_text("".join(out_lines), encoding="utf-8", newline="\n")


# 3) Generate SQL updates to apply filename renames to existing DB rows
sql_lines = [
    "USE `cms`;",
    "",
    "-- Update product images JSON after file renames + normalization",
    "",
]
for old_rel, new_rel in file_map.items():
    old_esc = old_rel.replace("'", "''")
    new_esc = new_rel.replace("'", "''")
    # Replace old path in JSON string
    sql_lines.append(
        "UPDATE `products` "
        f"SET `images` = REPLACE(`images`, '{old_esc}', '{new_esc}') "
        f"WHERE `images` LIKE '%{old_esc}%';"
    )

sql_path = ROOT / "sql" / "apply_image_renames.sql"
sql_path.write_text("\n".join(sql_lines) + "\n", encoding="utf-8")

print("renamed_files:", len(renames))
print("fixed_import_lines:", fixed_lines)
print("wrote:", sql_path)

