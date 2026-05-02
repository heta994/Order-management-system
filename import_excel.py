import argparse
import json
from pathlib import Path

import openpyxl


def _to_float(v, default=0.0) -> float:
    if v is None or v == "":
        return default
    try:
        return float(v)
    except (TypeError, ValueError):
        return default


def _to_int(v, default=0) -> int:
    if v is None or v == "":
        return default
    try:
        return int(float(v))
    except (TypeError, ValueError):
        return default


def _sql_escape(s: str) -> str:
    return s.replace("\\", "\\\\").replace("'", "\\'")


def main() -> int:
    parser = argparse.ArgumentParser(description="Generate MySQL INSERTs for products from Excel.")
    parser.add_argument("--xlsx", default="TINKERSTORE.IN  STORE PRICE .xlsx", help="Path to .xlsx file")
    parser.add_argument("--sheet", default=None, help="Sheet name (default: active)")
    parser.add_argument("--out", default="import_products.sql", help="Output .sql file")
    parser.add_argument("--gst", type=float, default=18.0, help="Default GST percent")
    args = parser.parse_args()

    xlsx_path = Path(args.xlsx)
    if not xlsx_path.exists():
        raise SystemExit(f"Excel file not found: {xlsx_path}")

    wb = openpyxl.load_workbook(xlsx_path, data_only=True)
    sheet = wb[args.sheet] if args.sheet else wb.active

    sql_statements: list[str] = []

    # Expected columns (0-index):
    # 0: No
    # 1: Product Name
    # 4: Purchase Rate
    # 7: Sales Price
    # 8: Store NOS (stock)
    for row in sheet.iter_rows(min_row=2, values_only=True):
        product_name = row[1] if len(row) > 1 else None
        if not product_name or str(product_name).strip() == "":
            continue

        purchase_rate = _to_float(row[4] if len(row) > 4 else None, default=0.0)
        sales_price = _to_float(row[7] if len(row) > 7 else None, default=0.0)
        stock_qty = _to_int(row[8] if len(row) > 8 else None, default=0)

        name = _sql_escape(str(product_name).strip())
        images = _sql_escape(json.dumps(["assets/images/placeholder.png"]))
        details = _sql_escape(json.dumps({"purchase_rate": purchase_rate}))

        sql = (
            "INSERT INTO products (category_id, name, description, details, price, stock_quantity, gst_percent, hsn_code, images, status) "
            f"VALUES (NULL, '{name}', NULL, '{details}', {sales_price:.2f}, {stock_qty}, {args.gst:.2f}, NULL, '{images}', 'active');"
        )
        sql_statements.append(sql)

    out_path = Path(args.out)
    out_path.write_text("\n".join(sql_statements) + ("\n" if sql_statements else ""), encoding="utf-8")
    print(f"Generated {len(sql_statements)} INSERT statements in {out_path}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
