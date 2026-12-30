from pathlib import Path
import math
import subprocess

import imageio_ffmpeg
from PIL import Image, ImageDraw, ImageFont

WIDTH = 1280
HEIGHT = 720
FPS = 24
SECONDS = 10
OUT_DIR = Path(__file__).resolve().parent.parent / "static" / "media"
OUT_DIR.mkdir(parents=True, exist_ok=True)

MP4 = OUT_DIR / "pandbox-operations.mp4"
POSTER = OUT_DIR / "pandbox-operations-poster.jpg"


def font(size: int, bold: bool = False):
    candidates = (
        ["C:/Windows/Fonts/arialbd.ttf", "C:/Windows/Fonts/segoeui.ttf"]
        if bold
        else ["C:/Windows/Fonts/arial.ttf", "C:/Windows/Fonts/segoeui.ttf"]
    )
    for candidate in candidates:
        if Path(candidate).exists():
            return ImageFont.truetype(candidate, size)
    return ImageFont.load_default()


def frame_number(frame_index: int) -> Image.Image:
    progress = frame_index / (FPS * SECONDS)
    image = Image.new("RGB", (WIDTH, HEIGHT), "#0a0c10")
    draw = ImageDraw.Draw(image)

    draw.ellipse((820, -230, 1320, 270), fill="#151a20")
    draw.ellipse((960, 420, 1460, 920), outline="#2a2d32", width=2)

    for x in range(80, 1280, 80):
        draw.line((x, 0, x, HEIGHT), fill="#11151a", width=1)
    for y in range(80, 720, 80):
        draw.line((0, y, WIDTH, y), fill="#11151a", width=1)

    panel = (690, 130, 1160, 590)
    draw.rounded_rectangle(panel, radius=14, fill="#11151a", outline="#c9aa62", width=2)
    draw.rounded_rectangle((690, 130, 1160, 188), radius=14, fill="#171b20")
    draw.rectangle((690, 170, 1160, 188), fill="#171b20")

    draw.ellipse((714, 153, 724, 163), fill="#777c84")
    draw.ellipse((732, 153, 742, 163), fill="#b89b57")
    draw.ellipse((750, 153, 760, 163), fill="#d4af37")
    draw.text((778, 145), "PANDBOX / OPERATIONS", font=font(17, True), fill="#b9bdc3")

    steps = [
        ("01", "AI agent qualification", "LIVE"),
        ("02", "PostgreSQL lead sync", "SYNC"),
        ("03", "QA + deployment gate", "PASS"),
    ]
    for index, (number, label, state) in enumerate(steps):
        y = 220 + index * 88
        draw.text((718, y), number, font=font(14), fill="#777d85")
        draw.rounded_rectangle((756, y - 8, 1132, y + 46), radius=6, fill="#171b21", outline="#252a31", width=1)
        draw.text((776, y), label, font=font(18), fill="#ededE8")

        active = progress >= (index + 1) / 4
        state_color = "#d4af37" if active else "#656b73"
        draw.text((1052, y), state, font=font(13, True), fill=state_color)

    bars = [34, 48, 43, 66, 58, 78, 70]
    chart_x = 724
    chart_y = 520
    for index, height in enumerate(bars):
        live_height = height * (0.55 + 0.45 * (0.5 + 0.5 * math.sin(progress * math.tau * 2 + index)))
        bar_width = 48
        x = chart_x + index * 61
        draw.rectangle((x, chart_y - live_height, x + bar_width, chart_y), fill="#d4af37")

    draw.line((chart_x, chart_y, 1128, chart_y), fill="#6b7178", width=2)

    draw.text((82, 146), "DIGITAL OPERATIONS", font=font(18, True), fill="#d4af37")
    draw.text((82, 196), "Unboxing", font=font(72, True), fill="#f5f3ed")
    draw.text((82, 278), "Hope in", font=font(72, True), fill="#f5f3ed")
    draw.text((82, 360), "Technology", font=font(72, True), fill="#d4af37")

    draw.text((82, 500), "AI  /  CLOUD  /  QA  /  DATA", font=font(17, True), fill="#aeb2b8")

    x = 82 + int(progress * 520)
    draw.line((82, 548, 602, 548), fill="#252a31", width=3)
    draw.line((82, 548, x, 548), fill="#d4af37", width=3)

    return image


ffmpeg = imageio_ffmpeg.get_ffmpeg_exe()
command = [
    ffmpeg,
    "-y",
    "-f", "rawvideo",
    "-vcodec", "rawvideo",
    "-pix_fmt", "rgb24",
    "-s", f"{WIDTH}x{HEIGHT}",
    "-r", str(FPS),
    "-i", "-",
    "-an",
    "-c:v", "libx264",
    "-pix_fmt", "yuv420p",
    "-movflags", "+faststart",
    "-crf", "24",
    MP4.as_posix(),
]

process = subprocess.Popen(command, stdin=subprocess.PIPE)
try:
    for index in range(FPS * SECONDS):
        process.stdin.write(frame_number(index).tobytes())
finally:
    process.stdin.close()
process.wait()

POSTER.parent.mkdir(parents=True, exist_ok=True)
frame_number(0).save(POSTER, quality=88)
print(MP4)
print(POSTER)
