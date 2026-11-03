from pathlib import Path
import fitz
from PIL import Image, ImageOps, ImageDraw

source = Path("attached_assets/Dr_Ritu_Aurora_Developer_Pending_Changes_Report_1793694665011.pdf")
out = Path(".agents/outputs/dr-ritu-pending-report")
out.mkdir(parents=True, exist_ok=True)

doc = fitz.open(source)
thumbs = []
for index, page in enumerate(doc):
    pix = page.get_pixmap(matrix=fitz.Matrix(1.1, 1.1), alpha=False)
    image_path = out / f"page-{index + 1:02d}.png"
    pix.save(image_path)
    image = Image.open(image_path).convert("RGB")
    image.thumbnail((560, 740))
    canvas = Image.new("RGB", (580, 780), "white")
    canvas.paste(image, ((580 - image.width) // 2, 26))
    ImageDraw.Draw(canvas).text((12, 6), f"Page {index + 1}", fill="black")
    thumbs.append(canvas)

for start in range(0, len(thumbs), 4):
    group = thumbs[start:start + 4]
    sheet = Image.new("RGB", (1160, 1560), "#d9e0e8")
    for offset, image in enumerate(group):
        x = (offset % 2) * 580
        y = (offset // 2) * 780
        sheet.paste(image, (x, y))
    sheet.save(out / f"contact-{start // 4 + 1:02d}.jpg", quality=90)

print(f"Rendered {len(doc)} pages to {out}")
