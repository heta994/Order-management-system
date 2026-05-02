import openpyxl

wb = openpyxl.load_workbook('TINKERSTORE.IN  STORE PRICE .xlsx')
print("Sheets:", wb.sheetnames)
sheet = wb.active
print(f"Active Sheet: {sheet.title}")

print("First few rows:")
for i, row in enumerate(sheet.iter_rows(values_only=True)):
    print(row)
    if i > 5:
        break
