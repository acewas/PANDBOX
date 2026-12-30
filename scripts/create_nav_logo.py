from pathlib import Path
from PIL import Image, ImageChops, ImageFilter

root = Path(__file__).resolve().parent.parent
source = root / "public_html" / "assets" / "pandbox-logo-dark.png"
outputs = (
    root / "static" / "images" / "pandbox-nav-logo.png",
    root / "public_html" / "assets" / "pandbox-nav-logo.png",
)

image = Image.open(source).convert("RGB")
background = Image.new("RGB", image.size, image.getpixel((0, 0)))
difference = ImageChops.difference(image, background).convert("L")
difference = difference.point(lambda value: 255 if value > 18 else 0)
difference = difference.filter(ImageFilter.MaxFilter(9))
box = difference.getbbox()
if box:
    padding = 18
    box = (
        max(0, box[0] - padding),
        max(0, box[1] - padding),
        min(image.width, box[2] + padding),
        min(image.height, box[3] + padding),
    )
    cropped = image.crop(box)
else:
    cropped = image

for output in outputs:
    output.parent.mkdir(parents=True, exist_ok=True)
    cropped.save(output, quality=95)
    print(output, cropped.size)
