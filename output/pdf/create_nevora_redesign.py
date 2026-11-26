import html
import json
import math
import os
import re

from reportlab.lib.colors import Color, HexColor
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.styles import ParagraphStyle
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfgen import canvas
from reportlab.platypus import Paragraph
from reportlab.lib.utils import ImageReader
from PIL import Image


BASE = os.path.dirname(os.path.abspath(__file__))
ASSETS = os.path.join(BASE, "assets")
CONTENT_PATH = os.path.join(ASSETS, "nevora-content.json")
LOGO_ICON_PATH = os.path.join(ASSETS, "nevora-project-logo-icon.png")
OUTPUT_PATH = os.path.join(BASE, "nevora-business-plan-redesign.pdf")
PW, PH = 1440, 810

INK = HexColor("#06101F")
INK_2 = HexColor("#09182E")
PANEL = HexColor("#0B1B33")
PANEL_2 = HexColor("#102642")
WHITE = HexColor("#F4F8FF")
MUTED = HexColor("#B7C7D9")
CYAN = HexColor("#3DE4F2")
BLUE = HexColor("#429BFF")
TEAL = HexColor("#36D4B2")
GOLD = HexColor("#FFC94A")
RED = HexColor("#FF6878")
VIOLET = HexColor("#A88BFF")
COMMUNITY = HexColor("#FF9B54")
LINE = HexColor("#24415F")

FONT_HEAD = "NevoraHead"
FONT_BODY = "NevoraBody"
FONT_BOLD = "NevoraBold"
FONT_SEMI = "NevoraSemi"

pdfmetrics.registerFont(TTFont(FONT_HEAD, "C:/Windows/Fonts/impact.ttf"))
pdfmetrics.registerFont(TTFont(FONT_BODY, "C:/Windows/Fonts/segoeui.ttf"))
pdfmetrics.registerFont(TTFont(FONT_BOLD, "C:/Windows/Fonts/segoeuib.ttf"))
pdfmetrics.registerFont(TTFont(FONT_SEMI, "C:/Windows/Fonts/seguisb.ttf"))

with open(CONTENT_PATH, "r", encoding="utf-8") as handle:
    CONTENT = {item["number"]: item for item in json.load(handle)["slides"]}


def clean_text(value):
    value = str(value or "")
    value = value.replace("\u00a0", " ")
    value = value.replace("\u2010", "-").replace("\u2011", "-")
    value = value.replace("\u2012", "-").replace("\u2013", "-")
    value = value.replace("\u2014", "-").replace("\u2212", "-")
    value = value.replace("\u2018", "'").replace("\u2019", "'")
    value = value.replace("\u201c", '"').replace("\u201d", '"')
    value = value.replace("\u2192", " -> ").replace("\u2794", " -> ").replace("\u279c", " -> ")
    value = value.replace("\u00d7", "x")
    value = re.sub(r"[\U0001F000-\U0001FAFF\u2600-\u27BF\uFE0F\u200D]+", " ", value)
    value = re.sub(r"^[\s•✓✔✗✕⚡]+", "", value)
    value = re.sub(r"\s+", " ", value)
    return value.strip()


def clean_markup(value):
    text = clean_text(value)
    if ":" in text:
        lead, rest = text.split(":", 1)
        return "<b>" + html.escape(lead.strip()) + ":</b>" + html.escape(rest)
    return html.escape(text)


def sections(number):
    return CONTENT.get(number, {}).get("sections", [])


def section_items(number, index):
    data = sections(number)
    return data[index].get("items", []) if index < len(data) else []


def section_heading(number, index, fallback=""):
    data = sections(number)
    return data[index].get("heading", fallback) if index < len(data) else fallback


def set_alpha(c, fill=None, stroke=None):
    if fill is not None:
        c.setFillAlpha(fill)
    if stroke is not None:
        c.setStrokeAlpha(stroke)


def draw_background(c, page_no):
    c.saveState()
    c.setFillColor(INK)
    c.rect(0, 0, PW, PH, stroke=0, fill=1)
    background_names = {
        2: "nevora-global-community.jpg",
        3: "nevora-work-vs-network.jpg",
        4: "nevora-wealth-growth.jpg",
        5: "nevora-global-community.jpg",
        6: "nevora-blockchain-settlement.jpg",
        7: "nevora-blockchain-settlement.jpg",
        8: "nevora-blockchain-settlement.jpg",
        9: "nevora-wallet-onboarding.jpg",
        10: "nevora-tree-network.jpg",
        11: "nevora-tree-network.jpg",
        12: "nevora-slot-ladder.jpg",
        13: "nevora-slot-ladder.jpg",
        14: "nevora-roadmap.jpg",
        15: "nevora-decentralized-comparison.jpg",
        16: "nevora-global-leadership.jpg",
        17: "nevora-wallet-onboarding.jpg",
    }
    background_path = os.path.join(ASSETS, background_names.get(page_no, ""))
    if os.path.isfile(background_path):
        c.drawImage(ImageReader(background_path), 0, 0, PW, PH, mask="auto")
        overlay_alpha = 0.22 if page_no in (10, 11) else 0.34
        c.setFillColor(Color(0.01, 0.035, 0.08, alpha=overlay_alpha))
        c.rect(0, 0, PW, PH, stroke=0, fill=1)
    c.setFillColor(Color(0.06, 0.22, 0.39, alpha=0.25))
    c.circle(1280, 720, 360, stroke=0, fill=1)
    c.setFillColor(Color(0.03, 0.35, 0.41, alpha=0.12))
    c.circle(165, 110, 310, stroke=0, fill=1)
    c.setStrokeColor(Color(0.22, 0.55, 0.75, alpha=0.12))
    c.setLineWidth(0.55)
    for x in range(34, PW, 82):
        c.line(x, 55, x, PH - 55)
    for y in range(62, PH, 82):
        c.line(35, y, PW - 35, y)
    c.setFillColor(Color(0.24, 0.82, 0.94, alpha=0.3))
    for x, y in [(120, 700), (1260, 135), (1010, 710), (370, 90), (1370, 520)]:
        c.circle(x, y, 1.8, stroke=0, fill=1)
    c.restoreState()


def draw_project_icon(c, x, y, w, h):
    if not os.path.isfile(LOGO_ICON_PATH):
        return
    with Image.open(LOGO_ICON_PATH).convert("RGBA") as im:
        bbox = im.getchannel("A").getbbox()
        icon = im.crop(bbox) if bbox else im.copy()
    iw, ih = icon.size
    scale = min(w / iw, h / ih)
    dw, dh = iw * scale, ih * scale
    c.drawImage(ImageReader(icon), x + (w - dw) / 2, y + (h - dh) / 2, dw, dh, mask="auto")


def draw_brand(c, section):
    c.saveState()
    draw_project_icon(c, 52, 742, 30, 34)
    c.setFillColor(WHITE)
    c.setFont(FONT_BOLD, 16)
    c.drawString(91, 760, "NEVORA")
    c.setFillColor(MUTED)
    c.setFont(FONT_BODY, 8.5)
    c.drawString(92, 746, "DECENTRALIZED WEALTH")
    tag = clean_text(section).upper()
    tag_w = pdfmetrics.stringWidth(tag, FONT_SEMI, 9) + 26
    c.setFillColor(Color(0.05, 0.23, 0.37, alpha=0.8))
    c.roundRect(270, 749, tag_w, 25, 12, stroke=0, fill=1)
    c.setStrokeColor(Color(0.25, 0.83, 0.95, alpha=0.7))
    c.setLineWidth(0.75)
    c.roundRect(270, 749, tag_w, 25, 12, stroke=1, fill=0)
    c.setFillColor(CYAN)
    c.setFont(FONT_SEMI, 9)
    c.drawCentredString(270 + tag_w / 2, 757, tag)
    c.setStrokeColor(Color(0.22, 0.48, 0.69, alpha=0.5))
    c.setLineWidth(0.7)
    c.line(50, 730, PW - 50, 730)
    c.restoreState()


def draw_footer(c, number, label="NEVORA BUSINESS PRESENTATION"):
    c.saveState()
    c.setStrokeColor(Color(0.27, 0.55, 0.74, alpha=0.42))
    c.setLineWidth(0.65)
    c.line(50, 49, PW - 50, 49)
    c.setFillColor(MUTED)
    c.setFont(FONT_BODY, 8.5)
    c.drawString(53, 29, clean_text(label).upper())
    c.setFillColor(CYAN)
    c.setFont(FONT_SEMI, 9)
    c.drawRightString(PW - 53, 29, "SLIDE %02d / 17" % number)
    c.restoreState()


def draw_heading(c, number, section, title, subtitle=""):
    draw_background(c, number)
    draw_brand(c, section)
    title = clean_text(title).upper()
    size = 42
    while size > 31 and pdfmetrics.stringWidth(title, FONT_HEAD, size) > PW - 110:
        size -= 1
    c.setFillColor(WHITE)
    c.setFont(FONT_HEAD, size)
    c.drawString(55, 688, title)
    if subtitle:
        c.setFillColor(CYAN)
        c.setFont(FONT_SEMI, 15)
        c.drawString(57, 661, clean_text(subtitle))


def draw_panel(c, x, y, w, h, accent=CYAN, fill=PANEL, radius=15, border_alpha=0.65):
    c.saveState()
    c.setFillColor(Color(accent.red, accent.green, accent.blue, alpha=0.09))
    c.roundRect(x - 4, y - 4, w + 8, h + 8, radius + 4, stroke=0, fill=1)
    c.setFillColor(Color(fill.red, fill.green, fill.blue, alpha=0.84))
    c.setStrokeColor(Color(accent.red, accent.green, accent.blue, alpha=border_alpha))
    c.setLineWidth(0.95)
    c.roundRect(x, y, w, h, radius, stroke=1, fill=1)
    c.setFillColor(accent)
    c.roundRect(x + 13, y + h - 8, min(74, w - 26), 3, 1.5, stroke=0, fill=1)
    c.restoreState()


def fit_text(c, text, x, y, width, font=FONT_BOLD, size=18, min_size=9, color=WHITE, align="left"):
    text = clean_text(text)
    if size <= 10.5:
        size += 2.2
    elif size <= 12.5:
        size += 1.8
    current = size
    while current > min_size and pdfmetrics.stringWidth(text, font, current) > width:
        current -= 0.5
    c.setFillColor(color)
    c.setFont(font, current)
    if align == "center":
        c.drawCentredString(x + width / 2, y, text)
    elif align == "right":
        c.drawRightString(x + width, y, text)
    else:
        c.drawString(x, y, text)
    return current


def draw_para(c, text, x, top, width, font=FONT_BODY, size=13, leading=None, color=WHITE, max_height=1000, alignment=TA_LEFT):
    if size <= 12:
        scale = 1.3
    elif size <= 13.5:
        scale = 1.2
    else:
        scale = 1.0
    size *= scale
    leading = leading * scale if leading else size * 1.25
    style = ParagraphStyle(
        "p",
        fontName=font,
        fontSize=size,
        leading=leading,
        textColor=color,
        alignment=alignment,
        spaceAfter=0,
        allowWidows=0,
        allowOrphans=0,
        splitLongWords=1,
    )
    p = Paragraph(text, style)
    w, h = p.wrap(width, max_height)
    p.drawOn(c, x, top - h)
    return h


def draw_photo(c, path, x, y, w, h, overlay=0.18, border=CYAN, caption=None):
    if not os.path.exists(path):
        return
    with Image.open(path) as im:
        iw, ih = im.size
    scale = max(w / iw, h / ih)
    dw, dh = iw * scale, ih * scale
    c.saveState()
    clip = c.beginPath()
    clip.rect(x, y, w, h)
    c.clipPath(clip, stroke=0, fill=0)
    c.drawImage(ImageReader(path), x + (w - dw) / 2, y + (h - dh) / 2, dw, dh, mask="auto")
    if overlay:
        c.setFillColor(Color(0.01, 0.04, 0.09, alpha=overlay))
        c.rect(x, y, w, h, stroke=0, fill=1)
    c.restoreState()
    c.saveState()
    c.setStrokeColor(Color(border.red, border.green, border.blue, alpha=0.7))
    c.setLineWidth(1.2)
    c.roundRect(x, y, w, h, 13, stroke=1, fill=0)
    if caption:
        c.setFillColor(Color(0.01, 0.04, 0.09, alpha=0.72))
        c.roundRect(x + 10, y + 10, w - 20, 35, 9, stroke=0, fill=1)
        fit_text(c, caption, x + 22, y + 21, w - 44, FONT_SEMI, 11, 8, CYAN)
    c.restoreState()


def draw_cropped_portrait(c, path, crop, x, y, w, h, accent):
    if not os.path.isfile(path):
        return
    with Image.open(path) as im:
        iw, ih = im.size
    left, top, right, bottom = crop
    crop_w, crop_h = right - left, bottom - top
    scale = max(w / crop_w, h / crop_h)
    draw_x = x - left * scale
    draw_y = y - (ih - bottom) * scale
    c.saveState()
    clip = c.beginPath()
    clip.roundRect(x, y, w, h, 9)
    c.clipPath(clip, stroke=0, fill=0)
    c.drawImage(ImageReader(path), draw_x, draw_y, iw * scale, ih * scale, mask="auto")
    c.setStrokeColor(Color(accent.red, accent.green, accent.blue, alpha=0.86))
    c.setLineWidth(1.2)
    c.roundRect(x, y, w, h, 9, stroke=1, fill=0)
    c.restoreState()


def draw_metric_card(c, x, y, w, h, value, label, accent=GOLD, note=None):
    draw_panel(c, x, y, w, h, accent=accent, fill=PANEL_2, radius=13)
    fit_text(c, value, x + 17, y + h - 43, w - 34, FONT_HEAD, 31, 18, accent)
    draw_para(c, html.escape(clean_text(label)), x + 18, y + h - 55, w - 36, FONT_SEMI, 11, 14, WHITE, 42)
    if note:
        fit_text(c, note, x + 18, y + 13, w - 36, FONT_BODY, 8.5, 7, MUTED)


def bullet_metrics(items, width, size):
    style = ParagraphStyle("measure", fontName=FONT_BODY, fontSize=size, leading=size * 1.24, textColor=WHITE, splitLongWords=1)
    heights = []
    for item in items:
        p = Paragraph(clean_markup(item), style)
        _, h = p.wrap(width, 1000)
        heights.append(h)
    return heights


def draw_section_card(c, x, y, w, h, heading, items, accent=CYAN, metric=None, title_size=17, body_max=13.5, body_min=9.5):
    draw_panel(c, x, y, w, h, accent=accent, fill=PANEL, radius=14)
    title = clean_text(heading).upper()
    tsize = min(title_size, 20)
    while tsize > 11 and pdfmetrics.stringWidth(title, FONT_BOLD, tsize) > w - 40:
        tsize -= 0.5
    c.setFillColor(WHITE)
    c.setFont(FONT_BOLD, tsize)
    c.drawString(x + 19, y + h - 33, title)
    c.setStrokeColor(Color(accent.red, accent.green, accent.blue, alpha=0.45))
    c.line(x + 19, y + h - 45, x + w - 19, y + h - 45)
    reserve = 44 if metric else 18
    available = h - 70 - reserve
    text_w = w - 52
    body_max = min(body_max + 2.2, 16)
    body_min = min(body_min + 2.2, 13.5)
    body_sizes = []
    candidate = body_max
    while candidate > body_min:
        body_sizes.append(candidate)
        candidate -= 0.5
    body_sizes.append(body_min)
    chosen = body_min
    heights = []
    for size in body_sizes:
        hs = bullet_metrics(items, text_w, size) if items else []
        need = sum(hs) + max(0, len(hs) - 1) * 5
        if need <= available:
            chosen, heights = size, hs
            break
    if not heights and items:
        chosen = body_min
        heights = bullet_metrics(items, text_w, chosen)
    cy = y + h - 58
    for i, item in enumerate(items):
        text = clean_markup(item)
        pstyle = ParagraphStyle("bullet", fontName=FONT_BODY, fontSize=chosen, leading=chosen * 1.24, textColor=WHITE, splitLongWords=1)
        p = Paragraph(text, pstyle)
        _, ph = p.wrap(text_w, 1000)
        c.setFillColor(accent)
        c.circle(x + 24, cy - chosen * 0.45, 3.0, stroke=0, fill=1)
        p.drawOn(c, x + 35, cy - ph)
        cy -= ph + 5
    if metric:
        c.setFillColor(Color(accent.red, accent.green, accent.blue, alpha=0.11))
        c.roundRect(x + 16, y + 12, w - 32, 27, 8, stroke=0, fill=1)
        fit_text(c, metric, x + 25, y + 21, w - 50, FONT_SEMI, 9.5, 7.5, accent)


def draw_pill(c, x, y, w, h, label, value, accent=CYAN):
    c.saveState()
    c.setFillColor(PANEL_2)
    c.setStrokeColor(Color(accent.red, accent.green, accent.blue, alpha=0.68))
    c.roundRect(x, y, w, h, h / 2, stroke=1, fill=1)
    fit_text(c, value, x + 13, y + h - 24, w - 26, FONT_BOLD, 15, 10, accent)
    fit_text(c, label, x + 13, y + 9, w - 26, FONT_BODY, 9, 7.5, MUTED)
    c.restoreState()


def draw_quote(c, text, x, y, w, h, accent=GOLD, attribution=None, tag=None):
    draw_panel(c, x, y, w, h, accent=accent, fill=PANEL_2, radius=15)
    c.setFillColor(accent)
    c.setFont(FONT_HEAD, 58)
    c.drawString(x + 21, y + h - 75, '"')
    draw_para(c, html.escape(clean_text(text)), x + 92, y + h - 38, w - 120, FONT_SEMI, 21, 27, WHITE, h - 100)
    if attribution:
        fit_text(c, attribution, x + 26, y + 37, w - 52, FONT_BOLD, 12, 9, accent)
    if tag:
        fit_text(c, tag, x + 26, y + 19, w - 52, FONT_BODY, 8.5, 7, MUTED)


def draw_icon(c, cx, cy, kind, accent=CYAN, scale=1.0):
    c.saveState()
    r = 23 * scale
    c.setFillColor(Color(accent.red, accent.green, accent.blue, alpha=0.12))
    c.circle(cx, cy, r + 8, stroke=0, fill=1)
    c.setStrokeColor(accent)
    c.setLineWidth(2.2 * scale)
    c.setFillColor(Color(accent.red, accent.green, accent.blue, alpha=0.08))
    if kind in ("shield", "security"):
        p = c.beginPath(); p.moveTo(cx, cy + r); p.lineTo(cx + r * .78, cy + r * .56); p.lineTo(cx + r * .62, cy - r * .45); p.lineTo(cx, cy - r); p.lineTo(cx - r * .62, cy - r * .45); p.lineTo(cx - r * .78, cy + r * .56); p.close()
        c.drawPath(p, stroke=1, fill=1)
        c.line(cx - 8 * scale, cy, cx - 1 * scale, cy - 7 * scale); c.line(cx - 1 * scale, cy - 7 * scale, cx + 11 * scale, cy + 8 * scale)
    elif kind in ("wallet", "liquidity"):
        c.roundRect(cx - r, cy - r * .6, 2 * r, r * 1.2, 5 * scale, stroke=1, fill=0)
        c.roundRect(cx + r * .15, cy - r * .25, r * .9, r * .5, 4 * scale, stroke=1, fill=0)
        c.circle(cx + r * .58, cy, 2 * scale, stroke=0, fill=1)
    elif kind in ("network", "spillover"):
        pts = [(cx, cy + r * .8), (cx - r * .8, cy - r * .45), (cx + r * .8, cy - r * .45), (cx, cy)]
        for a, b in [(0, 3), (1, 3), (2, 3), (0, 1), (0, 2)]: c.line(*pts[a], *pts[b])
        for px, py in pts: c.circle(px, py, 4 * scale, stroke=1, fill=1)
    elif kind in ("cycle", "recycle"):
        c.arc(cx - r, cy - r, cx + r, cy + r, 30, 150)
        c.arc(cx - r, cy - r, cx + r, cy + r, 210, 150)
        c.line(cx + r * .77, cy + r * .35, cx + r * .35, cy + r * .38)
        c.line(cx + r * .77, cy + r * .35, cx + r * .68, cy - r * .05)
        c.line(cx - r * .77, cy - r * .35, cx - r * .35, cy - r * .38)
        c.line(cx - r * .77, cy - r * .35, cx - r * .68, cy + r * .05)
    elif kind in ("balance", "merit"):
        c.line(cx, cy - r * .8, cx, cy + r * .8)
        c.line(cx - r * .7, cy + r * .45, cx + r * .7, cy + r * .45)
        c.line(cx - r * .55, cy + r * .4, cx - r * .85, cy - r * .2)
        c.line(cx - r * .55, cy + r * .4, cx - r * .25, cy - r * .2)
        c.line(cx + r * .55, cy + r * .4, cx + r * .25, cy - r * .2)
        c.line(cx + r * .55, cy + r * .4, cx + r * .85, cy - r * .2)
        c.arc(cx - r * .9, cy - r * .36, cx - r * .2, cy - r * .1, 180, 180)
        c.arc(cx + r * .2, cy - r * .36, cx + r * .9, cy - r * .1, 180, 180)
    elif kind in ("time", "speed"):
        c.circle(cx, cy, r * .78, stroke=1, fill=0)
        c.line(cx, cy, cx, cy + r * .45)
        c.line(cx, cy, cx + r * .42, cy - r * .2)
    elif kind in ("globe", "global"):
        c.circle(cx, cy, r * .8, stroke=1, fill=0)
        c.ellipse(cx - r * .35, cy - r * .8, cx + r * .35, cy + r * .8, stroke=1, fill=0)
        c.line(cx - r * .75, cy, cx + r * .75, cy)
        c.arc(cx - r * .75, cy - r * .35, cx + r * .75, cy + r * .35, 0, 180)
    elif kind in ("chart", "growth"):
        c.line(cx - r * .75, cy - r * .65, cx - r * .75, cy + r * .7)
        c.line(cx - r * .75, cy - r * .65, cx + r * .8, cy - r * .65)
        c.line(cx - r * .55, cy - r * .35, cx - r * .12, cy - r * .02)
        c.line(cx - r * .12, cy - r * .02, cx + r * .22, cy + r * .03)
        c.line(cx + r * .22, cy + r * .03, cx + r * .7, cy + r * .6)
    else:
        c.circle(cx, cy, r * .72, stroke=1, fill=0)
        c.line(cx - r * .48, cy, cx + r * .48, cy)
        c.line(cx, cy - r * .48, cx, cy + r * .48)
    c.restoreState()


def page1(c):
    c.setFillColor(INK)
    c.rect(0, 0, PW, PH, stroke=0, fill=1)
    draw_photo(c, os.path.join(ASSETS, "nevora-cover-global-network.jpg"), 0, 0, PW, PH, overlay=0.12, border=CYAN)
    c.saveState()
    c.setFillColor(Color(0.01, 0.04, 0.10, alpha=0.4))
    c.rect(0, 0, 870, PH, stroke=0, fill=1)
    draw_project_icon(c, 71, 721, 35, 39)
    c.setFillColor(WHITE); c.setFont(FONT_BOLD, 19); c.drawString(117, 744, "NEVORA")
    c.setFillColor(MUTED); c.setFont(FONT_SEMI, 9); c.drawString(119, 728, "THE NEXT EVOLUTION IN DECENTRALIZED WEALTH")
    c.setFillColor(CYAN); c.setFont(FONT_SEMI, 11); c.drawString(74, 667, "OFFICIAL BUSINESS PRESENTATION  /  ARCHITECTURAL BLUEPRINT")
    c.setFillColor(WHITE); c.setFont(FONT_HEAD, 66); c.drawString(68, 575, "DECENTRALIZED")
    c.setFillColor(GOLD); c.setFont(FONT_HEAD, 72); c.drawString(68, 497, "WEALTH")
    draw_para(c, "A 100% decentralized smart contract system on BNB Chain", 72, 458, 720, FONT_BOLD, 24, 31, WHITE, 90)
    draw_para(c, "Unlocking mathematical compounding, non-custodial settlement, and a universal $15 entry for a global community.", 75, 380, 680, FONT_BODY, 16, 22, MUTED, 72)
    cards = [(72, "100%", "DECENTRALIZED & ON-CHAIN", CYAN), (277, "$15", "UNIVERSAL MICRO-ENTRY", GOLD), (482, "66", "PERPETUAL RECYCLE CYCLES", TEAL), (687, "$15.7M+", "MATHEMATICAL POTENTIAL", VIOLET)]
    for x, value, label, accent in cards:
        draw_metric_card(c, x, 190, 190, 105, value, label, accent)
    c.setFillColor(CYAN); c.setFont(FONT_SEMI, 11)
    c.drawString(75, 146, "ZERO ADMIN PRIVILEGE")
    c.drawString(295, 146, "INSTANT DIRECT WALLET SETTLEMENT")
    c.drawString(625, 146, "VERIFIED SMART CONTRACT CODE")
    c.setFillColor(MUTED); c.setFont(FONT_BODY, 8.5)
    c.drawString(75, 43, "CONFIDENTIAL ARCHITECTURAL BLUEPRINT  |  FOR COMMUNITY EDUCATION ONLY")
    c.setFillColor(WHITE); c.drawRightString(PW - 55, 43, "01 / 17")
    c.restoreState()
    c.showPage()


def page2(c):
    draw_heading(c, 2, "GLOBAL EDUCATION & MINDSET", "WHY DEVELOPED COUNTRIES WIN?", "They teach what conventional academia ignores.")
    draw_metric_card(c, 50, 510, 260, 118, "$225B+", "GLOBAL DIRECT-SELLING INDUSTRY", GOLD, "world rank #6")
    draw_metric_card(c, 330, 510, 250, 118, "20+ YEARS", "THEORY WITHOUT PRACTICAL CASH-FLOW SKILLS", RED)
    draw_metric_card(c, 600, 510, 300, 118, "SKILLS FIRST", "DISTRIBUTION, LEADERSHIP & COMPOUNDING", TEAL)
    for idx, x in enumerate([50, 500, 950]):
        sec = sections(2)[idx]
        country = ["USA", "UK", "CANADA"][idx]
        draw_section_card(c, x, 115, 440, 365, sec["heading"], sec["items"], [CYAN, GOLD, TEAL][idx], country, 16, 12.4, 10)
    c.setFillColor(MUTED); c.setFont(FONT_BODY, 10.5)
    c.drawString(54, 78, "NEVORA DECK NARRATIVE: practical distribution skills are positioned as an alternative to a purely linear career path.")
    draw_footer(c, 2, "GLOBAL INDUSTRY RANK #6  |  DIRECT SELLING $225B+")
    c.showPage()


def page3(c):
    draw_heading(c, 3, "WEALTH EVOLUTION", "JOB VS ONLINE DECENTRALIZED BUSINESS", "40 years of hard work vs 12 months of smart-contract system execution.")
    draw_section_card(c, 50, 92, 650, 292, section_heading(3, 0), section_items(3, 0), RED, "40 YEARS GRIND  =  $0 EQUITY  |  SOURCE DECK CLAIM", 17, 12.5, 10)
    draw_section_card(c, 740, 92, 650, 292, section_heading(3, 1), section_items(3, 1), TEAL, "$15 MICRO-CAPITAL  ->  $15.7M+ MATHEMATICAL POTENTIAL", 17, 12.5, 10)
    draw_footer(c, 3, "FINANCIAL FREEDOM EQUATION  |  TRADE HOURS ONCE, EARN INFINITELY ON-CHAIN")
    c.showPage()


def page4(c):
    draw_heading(c, 4, "WEALTH LAW", "THE WARREN BUFFETT WEALTH LAW", "Four principles of ownership, team leverage, compounding and settlement.")
    draw_quote(c, "If you don't find a way to make money while you sleep, you will work until you die.", 50, 488, 825, 150, GOLD, "WARREN BUFFETT  |  SOURCE DECK ATTRIBUTION", "The golden rule of financial independence")
    draw_panel(c, 910, 488, 480, 150, CYAN, PANEL_2, 14)
    fit_text(c, "THE SNOWBALL ENGINE", 934, 607, 420, FONT_BOLD, 18, 12, CYAN)
    fit_text(c, "$15 ENTRY  ->  66 RECYCLES  ->  COMPOUNDING LOOP", 934, 579, 420, FONT_SEMI, 13, 9, WHITE)
    pts = [(940, 524), (1010, 532), (1080, 541), (1150, 552), (1220, 568), (1290, 588), (1350, 609)]
    c.saveState(); c.setStrokeColor(GOLD); c.setLineWidth(3)
    for a, b in zip(pts, pts[1:]): c.line(a[0], a[1], b[0], b[1])
    c.setFillColor(GOLD)
    for px, py in pts: c.circle(px, py, 4, stroke=0, fill=1)
    c.restoreState()
    laws = [
        ("OWN AN AUTOMATED ASSET", "Smart-contract routing is presented as a way to keep distribution logic running around the clock.", CYAN),
        ("LEVERAGE PEOPLE + TIME", "A three-leg matrix and team duplication extend beyond one person's daily hours.", TEAL),
        ("MULTIPLY VIA RECYCLES", "Ten wallet payments and one reset payment restart the cycle across 66 generations.", GOLD),
        ("DECENTRALIZED SETTLEMENT", "The plan describes direct wallet routing with no company treasury or admin control.", VIOLET),
    ]
    for i, (head, body, accent) in enumerate(laws):
        x = 50 + i * 340
        draw_panel(c, x, 120, 320, 320, accent, PANEL, 13)
        draw_icon(c, x + 42, 397, ["growth", "network", "cycle", "shield"][i], accent, 0.75)
        fit_text(c, head, x + 19, 350, 282, FONT_BOLD, 14, 10, WHITE)
        draw_para(c, html.escape(body), x + 20, 322, 280, FONT_BODY, 12.2, 16, MUTED, 138)
    c.setFillColor(GOLD); c.setFont(FONT_SEMI, 11)
    c.drawCentredString(PW / 2, 77, "AUTOMATED ASSET  +  3-LEG TEAM LEVERAGE  +  66 RECYCLES  =  FINANCIAL FREEDOM FORMULA")
    draw_footer(c, 4, "PHILOSOPHY OF COMPOUNDING WEALTH  |  BERKSHIRE HATHAWAY BLUEPRINT")
    c.showPage()


def page5(c):
    draw_heading(c, 5, "UNIVERSAL ACCESSIBILITY", "THE $15 UNIVERSAL OPPORTUNITY", "A micro-capital entry to a broad decentralized business system.")
    draw_metric_card(c, 1000, 455, 390, 172, "$15 USDT", "ONE-TIME SLOT 1 ENTRY  |  ZERO RECURRING SUBSCRIPTIONS", GOLD, "BEP-20")
    accents = [CYAN, TEAL, GOLD]
    metrics = ["$0 OVERHEAD", "$45 SLOT 2 RESERVE", "$15,736,560 POTENTIAL"]
    for idx, x in enumerate([50, 500, 950]):
        sec = sections(5)[idx]
        draw_section_card(c, x, 100, 440, 325, sec["heading"], sec["items"], accents[idx], metrics[idx], 16, 12.3, 9.7)
    draw_footer(c, 5, "UNIVERSAL ACCESSIBILITY  |  $15 MICRO-ENTRY  |  MATHEMATICAL POTENTIAL AS PRESENTED IN SOURCE")
    c.showPage()


def page6(c):
    draw_heading(c, 6, "SMART CONTRACT ARCHITECTURE", "TRANSPARENCY & ARCHITECTURAL CLARITY", "Verified, immutable and non-custodial protocol architecture.")
    draw_metric_card(c, 50, 498, 220, 120, "0", "TREASURY HOLDING", CYAN, "as stated in source deck")
    draw_metric_card(c, 285, 498, 220, 120, "< 3s", "SETTLEMENT FINALITY", TEAL, "BEP-20 USDT")
    draw_metric_card(c, 520, 498, 230, 120, "0", "OWNER CONTROL KEYS", GOLD, "renounced control")
    accents = [CYAN, TEAL, GOLD]
    for idx, x in enumerate([50, 500, 950]):
        sec = sections(6)[idx]
        draw_section_card(c, x, 105, 440, 315, sec["heading"], sec["items"], accents[idx], ["SOLIDITY 0.8.20+  |  BSC SCAN", "$0.00 TREASURY  |  <3.0s", "OWNER ROLE: RENOUNCED"][idx], 16, 12.2, 9.7)
    draw_footer(c, 6, "ARCHITECTURAL INTEGRITY  |  IMMUTABLE SMART CONTRACT  |  BNB CHAIN BEP-20")
    c.showPage()


def page7(c):
    draw_heading(c, 7, "BLOCKCHAIN INFRASTRUCTURE", "KING OF SMART CONTRACTS", "BNB Smart Chain is presented as the system's low-friction settlement layer.")
    accent_list = [CYAN, GOLD, TEAL, BLUE, VIOLET]
    icons = ["speed", "time", "shield", "liquidity", "global"]
    metrics = ["~$0.04 GAS", "3.0 SECOND BLOCKS", "EVM COMPATIBLE", "USDT BEP-20", "IOS  /  ANDROID  /  PC"]
    for idx, x in enumerate([50, 330, 610, 890, 1170]):
        sec = sections(7)[idx]
        draw_panel(c, x, 132, 250, 475, accent_list[idx], PANEL, 14)
        draw_icon(c, x + 125, 555, icons[idx], accent_list[idx], 0.84)
        fit_text(c, "BENEFIT %02d" % (idx + 1), x + 18, 505, 214, FONT_SEMI, 9, 7.5, accent_list[idx], "center")
        fit_text(c, sec["heading"], x + 16, 478, 218, FONT_BOLD, 16, 11, WHITE, "center")
        items = sec.get("items", [])
        inner_y = 454
        for item in items:
            ph = draw_para(c, clean_markup(item), x + 24, inner_y, 204, FONT_BODY, 10.4, 13.2, MUTED, 80)
            inner_y -= ph + 5
        c.setFillColor(Color(accent_list[idx].red, accent_list[idx].green, accent_list[idx].blue, alpha=0.12))
        c.roundRect(x + 17, 151, 216, 33, 9, stroke=0, fill=1)
        fit_text(c, metrics[idx], x + 25, 163, 200, FONT_SEMI, 9.5, 7.5, accent_list[idx], "center")
    c.setFillColor(WHITE); c.setFont(FONT_BOLD, 17)
    c.drawCentredString(PW / 2, 83, "LOW FRICTION  +  FAST FINALITY  +  GLOBAL WALLET COMPATIBILITY")
    draw_footer(c, 7, "BLOCKCHAIN INFRASTRUCTURE  |  MAXIMUM EFFICIENCY")
    c.showPage()


def page8(c):
    draw_heading(c, 8, "CORE ARCHITECTURE", "THE 5 CORE PILLARS OF NEVORA", "Five structural foundations described in the business plan.")
    centers = [170, 445, 720, 995, 1270]
    c.saveState(); c.setStrokeColor(Color(0.2, 0.78, 0.9, alpha=0.5)); c.setLineWidth(2)
    c.line(centers[0], 602, centers[-1], 602)
    c.restoreState()
    colors = [CYAN, TEAL, GOLD, BLUE, VIOLET]
    icon_kinds = ["security", "speed", "cycle", "network", "balance"]
    metrics = ["BNB CHAIN", "< 3 SECONDS", "$15.7M+ POTENTIAL", "3-LEG BFS", "$15 ENTRY"]
    for idx, x in enumerate([50, 325, 600, 875, 1150]):
        sec = sections(8)[idx]
        c.setFillColor(colors[idx]); c.circle(centers[idx], 602, 19, stroke=0, fill=1)
        c.setFillColor(INK); c.setFont(FONT_BOLD, 13); c.drawCentredString(centers[idx], 597, str(idx + 1))
        draw_panel(c, x, 138, 240, 425, colors[idx], PANEL, 13)
        draw_icon(c, x + 120, 515, icon_kinds[idx], colors[idx], 0.74)
        fit_text(c, sec["heading"], x + 15, 474, 210, FONT_BOLD, 14, 10, WHITE, "center")
        ytop = 450
        for item in sec.get("items", []):
            ph = draw_para(c, clean_markup(item), x + 22, ytop, 196, FONT_BODY, 10.2, 12.8, MUTED, 90)
            ytop -= ph + 5
        c.setFillColor(Color(colors[idx].red, colors[idx].green, colors[idx].blue, alpha=0.12))
        c.roundRect(x + 15, 155, 210, 28, 8, stroke=0, fill=1)
        fit_text(c, metrics[idx], x + 23, 164, 194, FONT_SEMI, 9.1, 7.5, colors[idx], "center")
    draw_footer(c, 8, "ARCHITECTURAL FOUNDATIONS  |  5 STRUCTURAL PILLARS")
    c.showPage()


def page9(c):
    draw_heading(c, 9, "DECENTRALIZED ACCESS", "CONNECT WITH LEADING WEB3 WALLETS", "Your capital remains in a personal non-custodial wallet.")
    coords = [(50, 382), (445, 382), (50, 123), (445, 123)]
    accents = [CYAN, BLUE, GOLD, TEAL]
    setup = ["MOBILE BEGINNERS", "POWER USERS", "NO EXTERNAL APP", "MULTI-CHAIN STANDARD"]
    for idx, (x, y) in enumerate(coords):
        sec = sections(9)[idx]
        draw_section_card(c, x, y, 365, 235, sec["heading"], sec["items"], accents[idx], setup[idx], 15, 11.2, 9.3)
    c.setFillColor(Color(PANEL_2.red, PANEL_2.green, PANEL_2.blue, alpha=0.84)); c.setStrokeColor(Color(CYAN.red, CYAN.green, CYAN.blue, alpha=0.7)); c.roundRect(840, 252, 550, 95, 13, stroke=1, fill=1)
    fit_text(c, "QUICK START", 862, 319, 170, FONT_BOLD, 15, 10, CYAN)
    draw_para(c, "1. Install wallet  ->  2. Add $15 USDT (BEP-20) + $1 BNB  ->  3. Connect dApp and activate", 862, 296, 505, FONT_SEMI, 14, 18, WHITE, 50)
    draw_footer(c, 9, "WEB3 ECOSYSTEM  |  NON-CUSTODIAL DECENTRALIZED WALLETS")
    c.showPage()


def draw_tree(c, mode="income"):
    root = [(720, 572)]
    level1 = [(430, 490), (720, 490), (1010, 490)]
    level2 = [(160 + i * 150, 405) for i in range(9)]
    level3 = [(50 + i * 51.5, 315) for i in range(27)]
    c.saveState()
    c.setStrokeColor(Color(0.25, 0.67, 0.83, alpha=0.48)); c.setLineWidth(1.15)
    for parent, child in zip(root, level1): c.line(parent[0], parent[1] - 22, child[0], child[1] + 18)
    for i, parent in enumerate(level1):
        for child in level2[i * 3:(i + 1) * 3]: c.line(parent[0], parent[1] - 18, child[0], child[1] + 13)
    for i, parent in enumerate(level2):
        for child in level3[i * 3:(i + 1) * 3]: c.line(parent[0], parent[1] - 13, child[0], child[1] + 9)
    c.restoreState()

    def placement_color(placement):
        if mode == "income":
            if placement in {2, 3, 6, 9, 12}:
                return VIOLET
            if placement in {4, 5, 18, 21, 24, 27, 30, 33, 36}:
                return TEAL
            if placement in {8, 11, 15}:
                return GOLD
            if placement == 39:
                return RED
            return BLUE
        if placement in {2, 3, 6, 9, 12}:
            return VIOLET
        if placement in {4, 5, 8, 11, 18, 21, 24, 27, 30, 33}:
            return TEAL
        if placement in {15, 36}:
            return COMMUNITY
        if placement == 39:
            return RED
        return BLUE

    def node(x, y, r, color, label, label_size=7):
        c.saveState()
        c.setFillColor(Color(color.red, color.green, color.blue, alpha=0.18)); c.circle(x, y, r + 4, stroke=0, fill=1)
        c.setFillColor(Color(color.red, color.green, color.blue, alpha=0.27)); c.setStrokeColor(Color(color.red, color.green, color.blue, alpha=0.96)); c.setLineWidth(1.35); c.circle(x, y, r, stroke=1, fill=1)
        c.setFillColor(WHITE); c.setFont(FONT_SEMI, label_size); c.drawCentredString(x, y - label_size * 0.34, label)
        c.restoreState()

    node(720, 572, 24, GOLD, "YOU", 9)
    for i, (x, y) in enumerate(level1):
        placement = 2 + i
        node(x, y, 17, placement_color(placement), str(placement), 8)
    for i, (x, y) in enumerate(level2):
        placement = 5 + i
        node(x, y, 12.5, placement_color(placement), str(placement), 6.3)
    for i, (x, y) in enumerate(level3):
        placement = 14 + i
        node(x, y, 8.7, placement_color(placement), str(placement), 5.1)


def draw_income_legend(c, items, accents):
    left, gap, width, y, h = 50, 14, 257, 76, 96
    for i, (value, label) in enumerate(items):
        x = left + i * (width + gap)
        draw_panel(c, x, y, width, h, accents[i], PANEL_2, 11)
        fit_text(c, value, x + 14, y + 65, width - 28, FONT_BOLD, 15, 10, accents[i])
        draw_para(c, html.escape(clean_text(label)), x + 14, y + 53, width - 28, FONT_BODY, 8.4, 10.3, WHITE, 44)


def page10(c):
    draw_heading(c, 10, "AUTOMATED INCOME SYSTEM", "SLOT 1: AUTOMATED INCOME SYSTEM TREE", "3-matrix, 3-level structure  |  1 -> 3 -> 9 -> 27  |  40 nodes total")
    fit_text(c, "1 ROOT  /  3 LEGS  /  9 GRANDCHILDREN  /  27 GREAT-GRANDCHILDREN", 50, 635, 1340, FONT_SEMI, 13, 9, MUTED, "center")
    draw_tree(c, "income")
    draw_income_legend(c, [("5 PAYMENTS", "Nodes #2,3,6,9,12 | Upline"), ("9 PAYMENTS", "Nodes #4,5,18,21,24,27,30,33,36 | Wallet"), ("3 PAYMENTS", "Nodes #8,11,15 | Slot 2 reserve: $45"), ("21 PAYMENTS", "Nodes #7,10,13-14,16-17,19-20,22-23,25-26,28-29,31-32,34-35,37-38,40 | Team support"), ("1 PAYMENT", "Node #39 | Recycle pool re-entry")], [VIOLET, TEAL, GOLD, BLUE, RED])
    c.setFillColor(CYAN); c.setFont(FONT_SEMI, 11.5); c.drawCentredString(PW / 2, 63, "39 PAYMENTS DISTRIBUTED  |  1 ROOT + 39 DOWNLINE = 40-NODE TREE")
    draw_footer(c, 10, "3-MATRIX  |  BREADTH-FIRST TREE STRUCTURE")
    c.showPage()


def page11(c):
    draw_heading(c, 11, "PERPETUAL RECYCLE TREE", "RECYCLE INCOME TREE: PERPETUAL COMPOUNDING", "Automated distribution in recycle pools  |  1 -> 3 -> 9 -> 27  |  40 nodes")
    fit_text(c, "10 x $15 = $150 CASH TO WALLET IN A COMPLETED RECYCLE", 50, 635, 1340, FONT_SEMI, 13, 9, GOLD, "center")
    draw_tree(c, "recycle")
    draw_income_legend(c, [("10 PAYMENTS", "Nodes #4,5,8,11,18,21,24,27,30,33 | Wallet: $150"), ("2 PAYMENTS", "Nodes #15,36 | Community pool: $30"), ("5 PAYMENTS", "Nodes #2,3,6,9,12 | Upline"), ("21 PAYMENTS", "Nodes #7,10,13-14,16-17,19-20,22-23,25-26,28-29,31-32,34-35,37-38,40 | Team support"), ("1 RE-ENTRY", "Node #39 | Next recycle cycle reset")], [TEAL, COMMUNITY, VIOLET, BLUE, RED])
    c.setFillColor(CYAN); c.setFont(FONT_SEMI, 11.5); c.drawCentredString(PW / 2, 63, "SLOT 1: UP TO 11 RECYCLES ($1,650 TOTAL PAYOUT)  |  66 TOTAL RECYCLES ACROSS SLOTS")
    draw_footer(c, 11, "PERPETUAL RECYCLE TREE  |  AUTOMATED DISTRIBUTION")
    c.showPage()


SLOTS = [
    ("01", "STARTER", "$15", "$45", "11", "$45", "$495"),
    ("02", "BRONZE", "$45", "$45", "10", "$126", "$450"),
    ("03", "SILVER", "$135", "$126", "9", "$357", "$1,134"),
    ("04", "GOLD", "$378", "$357", "8", "$1,032", "$2,856"),
    ("05", "PLATINUM", "$1,071", "$1,032", "7", "$3,015", "$7,224"),
    ("06", "DIAMOND", "$3,096", "$3,015", "6", "$8,883", "$18,090"),
    ("07", "CROWN", "$9,045", "$8,883", "5", "$26,328", "$44,415"),
    ("08", "ROYAL", "$26,649", "$26,328", "4", "$78,345", "$105,312"),
    ("09", "AMBASSADOR", "$78,984", "$78,345", "3", "$233,754", "$235,035"),
    ("10", "LEGEND", "$236,313", "$233,754", "2", "$698,703", "$467,508"),
    ("11", "ELITE", "$703,824", "$698,703", "1", "$2,096,109", "$698,703"),
    ("12", "INFINITY APEX", "$2,096,109", "$2,090,988", "PERMANENT", "$0", "$2,090,988"),
]


def page12(c):
    draw_heading(c, 12, "12 PROGRESSIVE SLOTS", "12 PROGRESSIVE MATRIX SLOTS", "Automated upgrade model  |  four slots per row  |  twelve tiers")
    accents = [CYAN, BLUE, TEAL, GOLD, VIOLET, RED, CYAN, BLUE, TEAL, GOLD, VIOLET, GOLD]
    for idx, row in enumerate(SLOTS):
        col, r = idx % 4, idx // 4
        x = 50 + col * 340
        y = 497 - r * 190
        code, name, entry, payout, cycles, upgrade, potential = row
        draw_panel(c, x, y, 320, 166, accents[idx], PANEL, 13)
        fit_text(c, "SLOT " + code, x + 17, y + 137, 92, FONT_SEMI, 10, 8, accents[idx])
        fit_text(c, name, x + 17, y + 108, 286, FONT_BOLD, 18, 11, WHITE)
        fit_text(c, entry + " USDT", x + 17, y + 78, 142, FONT_HEAD, 22, 13, GOLD)
        fit_text(c, "PAYOUT  " + payout + "  /  CYCLE", x + 17, y + 52, 286, FONT_SEMI, 10.5, 8, MUTED)
        fit_text(c, "RECYCLES  " + cycles + "     UPGRADE  " + upgrade, x + 17, y + 33, 286, FONT_BODY, 9.3, 7.3, WHITE)
        fit_text(c, "CYCLE POTENTIAL  " + potential, x + 17, y + 16, 286, FONT_SEMI, 8.8, 7.2, accents[idx])
    draw_footer(c, 12, "ONE UNIFIED SYSTEM  |  AUTO-UPGRADE FROM $15 TO $2,096,109 USDT")
    c.showPage()


RECYCLE_ROWS = [
    ("01", "Starter", 15, 11, 1650),
    ("02", "Bronze", 45, 10, 4500),
    ("03", "Silver", 126, 9, 11340),
    ("04", "Gold", 357, 8, 28560),
    ("05", "Platinum", 1032, 7, 72240),
    ("06", "Diamond", 3015, 6, 180900),
    ("07", "Crown", 8883, 5, 444150),
    ("08", "Royal", 26328, 4, 1053120),
    ("09", "Ambassador", 78345, 3, 2350350),
    ("10", "Legend", 233754, 2, 4675080),
    ("11", "Elite", 698703, 1, 6987030),
]


def money(value):
    return "$" + format(value, ",")


def page13(c):
    draw_heading(c, 13, "RECYCLE ECONOMICS", "PERPETUAL RECYCLE INCOME BREAKDOWN", "Ten wallet payouts multiplied across eleven recycle tiers.")
    draw_panel(c, 50, 105, 610, 510, CYAN, PANEL, 14)
    headers = [(70, "SLOT / TIER"), (284, "PAYOUT x CYCLES"), (532, "CUMULATIVE")]
    c.setFillColor(CYAN); c.setFont(FONT_SEMI, 11.5)
    for x, t in headers: c.drawString(x, 582, t)
    c.setStrokeColor(Color(CYAN.red, CYAN.green, CYAN.blue, alpha=0.45)); c.line(68, 568, 642, 568)
    row_y = 545
    for idx, (slot, name, payout, cycles, total) in enumerate(RECYCLE_ROWS):
        c.setFillColor(Color(CYAN.red, CYAN.green, CYAN.blue, alpha=0.04 if idx % 2 == 0 else 0))
        c.rect(66, row_y - 6, 578, 32, stroke=0, fill=1)
        c.setFillColor(WHITE); c.setFont(FONT_SEMI, 11.8); c.drawString(72, row_y + 4, "S" + slot + "  " + name)
        c.setFillColor(MUTED); c.setFont(FONT_BODY, 11.5); c.drawString(284, row_y + 4, money(payout) + " x 10 x " + str(cycles))
        c.setFillColor(GOLD); c.setFont(FONT_SEMI, 11.8); c.drawRightString(632, row_y + 4, money(total))
        row_y -= 36
    c.setFillColor(Color(GOLD.red, GOLD.green, GOLD.blue, alpha=0.13)); c.roundRect(68, 118, 574, 46, 9, stroke=0, fill=1)
    fit_text(c, "66 GENERATIONS  |  TOTAL POTENTIAL  $15,736,560 USDT", 82, 136, 546, FONT_BOLD, 15, 10, GOLD)
    draw_panel(c, 700, 105, 690, 510, TEAL, PANEL, 14)
    fit_text(c, "CUMULATIVE YIELD BY SLOT", 730, 576, 620, FONT_BOLD, 18, 12, WHITE)
    fit_text(c, "LOG SCALE  |  10 DIRECT WALLET PAYOUTS PER CYCLE", 730, 552, 620, FONT_BODY, 9.5, 8, MUTED)
    chart_x, chart_w = 850, 450
    min_v, max_v = 1000, max(row[4] for row in RECYCLE_ROWS)
    for tick in [1000, 10000, 100000, 1000000, 10000000]:
        pos = chart_x + (math.log10(tick) - math.log10(min_v)) / (math.log10(max_v) - math.log10(min_v)) * chart_w
        c.setStrokeColor(Color(0.4, 0.62, 0.77, alpha=0.25)); c.line(pos, 155, pos, 515)
        c.setFillColor(MUTED); c.setFont(FONT_BODY, 9.5); c.drawCentredString(pos, 132, "$%s" % (format(tick, ",")))
    for idx, (slot, name, payout, cycles, total) in enumerate(RECYCLE_ROWS):
        yy = 520 - idx * 31
        width = max(12, (math.log10(total) - math.log10(min_v)) / (math.log10(max_v) - math.log10(min_v)) * chart_w)
        accent = [CYAN, TEAL, GOLD, BLUE, VIOLET][idx % 5]
        c.setFillColor(MUTED); c.setFont(FONT_BODY, 10); c.drawRightString(833, yy + 3, "S" + slot)
        c.setFillColor(Color(accent.red, accent.green, accent.blue, alpha=0.75)); c.roundRect(chart_x, yy - 2, width, 16, 7, stroke=0, fill=1)
        fit_text(c, money(total), chart_x + width + 12, yy + 2, 112, FONT_SEMI, 8.5, 7, WHITE)
    draw_footer(c, 13, "SOURCE PLAN FIGURES  |  10 PAYMENTS TO WALLET IN EACH CYCLE")
    c.showPage()


def page14(c):
    draw_heading(c, 14, "GROWTH TRAJECTORY", "12-MONTH FINANCIAL GROWTH ROADMAP", "A milestone sequence for duplication, slot progression and recycle activity.")
    phases = sections(14)[:4]
    phase_accents = [CYAN, TEAL, GOLD, VIOLET]
    targets = ["$500 - $2,500  |  TEAM 40+", "$5,000 - $25,000  |  TEAM 150+", "$50,000 - $250,000  |  TEAM 500+", "$15,736,560 PORTFOLIO POTENTIAL"]
    for idx, x in enumerate([50, 395, 740, 1085]):
        sec = phases[idx]
        draw_panel(c, x, 340, 305, 300, phase_accents[idx], PANEL, 14)
        fit_text(c, "PHASE %02d" % (idx + 1), x + 19, 605, 250, FONT_SEMI, 9, 7.5, phase_accents[idx])
        fit_text(c, sec["heading"], x + 19, 578, 268, FONT_BOLD, 17, 11, WHITE)
        item_top = 555
        for item in sec.get("items", []):
            item_height = draw_para(c, clean_markup(item), x + 21, item_top, 265, FONT_BODY, 10.4, 13, MUTED, 48)
            item_top -= item_height + 4
        c.setFillColor(Color(phase_accents[idx].red, phase_accents[idx].green, phase_accents[idx].blue, alpha=0.13)); c.roundRect(x + 14, 354, 277, 31, 8, stroke=0, fill=1)
        fit_text(c, targets[idx], x + 21, 365, 263, FONT_SEMI, 8.7, 7, phase_accents[idx], "center")
    rules = [
        ("LAW 1  /  RULE OF 3", "Enroll and mentor three committed front-line leaders. Teach each to duplicate 1 -> 3 -> 9 -> 27.", CYAN),
        ("LAW 2  /  CAPITAL DISCIPLINE", "Preserve auto-upgrade reserves; the source plan describes three reserved payments funding the next slot.", TEAL),
        ("LAW 3  /  RECYCLE VELOCITY", "Completed 40-node cycles re-enter automatically, with 66 recycle generations across eleven tiers.", GOLD),
    ]
    for idx, x in enumerate([50, 500, 950]):
        head, body, accent = rules[idx]
        draw_panel(c, x, 92, 440, 205, accent, PANEL_2, 13)
        fit_text(c, head, x + 20, 261, 400, FONT_BOLD, 13.5, 10, accent)
        draw_para(c, html.escape(body), x + 21, 234, 398, FONT_BODY, 11.5, 14.5, WHITE, 140)
    draw_footer(c, 14, "12-MONTH EXECUTION ROADMAP  |  DISCIPLINED DUPLICATION")
    c.showPage()


def page15(c):
    draw_heading(c, 15, "SYSTEM COMPARISON", "THE FAKE ROI TRAP VS NEVORA MATHEMATICS", "A side-by-side view of custody, payout logic and administrative control.")
    scam = [
        "Central company vault: funds sit in an owner's bank or crypto wallet and may be frozen.",
        "Fixed daily percentage promises: the source deck describes new deposits paying earlier investors.",
        "Withdrawal permission gates: fees, delays or rejected requests can restrict access.",
        "Admin backdoors: owners may alter compensation or withdrawal terms.",
        "Exit-scam collapse: deposits slow, withdrawals stop, and the website closes.",
    ]
    nevora = [
        "Zero company vault: source plan states funds move directly wallet-to-wallet.",
        "Math-based distribution: payouts trigger when matrix positions fill under contract rules.",
        "Instant settlement: the plan describes direct USDT settlement in under three seconds.",
        "Renounced ownership: immutable on-chain logic is presented as removing admin rule changes.",
        "Closed-loop cycles: the system describes 66 automated recycles across eleven tiers.",
    ]
    draw_section_card(c, 50, 105, 650, 500, "CENTRALIZED ROI SCHEME RISKS", scam, RED, "CUSTODIAL MODEL  |  HUMAN CONTROL", 18, 13, 10.5)
    draw_section_card(c, 740, 105, 650, 500, "NEVORA DECENTRALIZED PROTOCOL", nevora, TEAL, "NON-CUSTODIAL MODEL  |  ON-CHAIN RULES", 18, 13, 10.5)
    # Simple visual metaphors for the two fund-flow models described in the source.
    c.saveState()
    c.setStrokeColor(Color(RED.red, RED.green, RED.blue, alpha=0.56))
    c.setLineWidth(1.5)
    left_nodes = [(155, 270), (230, 318), (340, 326), (470, 318), (570, 270), (470, 220), (340, 210), (230, 220)]
    for px, py in left_nodes:
        c.line(px, py, 350, 270)
    c.setFillColor(Color(RED.red, RED.green, RED.blue, alpha=0.16))
    c.roundRect(303, 238, 94, 64, 12, stroke=0, fill=1)
    c.setStrokeColor(RED); c.setLineWidth(1.7); c.roundRect(303, 238, 94, 64, 12, stroke=1, fill=0)
    c.setFillColor(RED); c.setFont(FONT_SEMI, 11.5); c.drawCentredString(350, 264, "CENTRAL VAULT")
    for px, py in left_nodes:
        c.setFillColor(PANEL_2); c.setStrokeColor(RED); c.circle(px, py, 8, stroke=1, fill=1)
    c.setFillColor(RED); c.setFont(FONT_BOLD, 11.5); c.drawCentredString(350, 170, "ONE CONTROL POINT")

    right_nodes = [(840, 270), (920, 318), (1030, 326), (1160, 318), (1290, 270), (1160, 220), (1030, 210), (920, 220)]
    c.setStrokeColor(Color(TEAL.red, TEAL.green, TEAL.blue, alpha=0.58)); c.setLineWidth(1.35)
    for i in range(len(right_nodes)):
        a = right_nodes[i]; b = right_nodes[(i + 1) % len(right_nodes)]
        c.line(a[0], a[1], b[0], b[1])
    c.setFillColor(Color(TEAL.red, TEAL.green, TEAL.blue, alpha=0.14))
    c.circle(1065, 270, 30, stroke=0, fill=1)
    c.setStrokeColor(TEAL); c.circle(1065, 270, 30, stroke=1, fill=0)
    c.setFillColor(TEAL); c.setFont(FONT_SEMI, 10); c.drawCentredString(1065, 267, "RULES")
    for px, py in right_nodes:
        c.setFillColor(PANEL_2); c.setStrokeColor(TEAL); c.circle(px, py, 8, stroke=1, fill=1)
    c.setFillColor(TEAL); c.setFont(FONT_BOLD, 11.5); c.drawCentredString(1065, 170, "WALLETS SETTLE DIRECTLY")
    c.restoreState()
    c.setFillColor(MUTED); c.setFont(FONT_BODY, 10.5)
    c.drawCentredString(PW / 2, 78, "DECENTRALIZATION PROOF  |  VERIFIED ON BSC SCAN  |  ZERO HUMAN MIDDLEMEN (AS PRESENTED IN SOURCE)")
    draw_footer(c, 15, "TRUTH & SECURITY ANALYSIS  |  CENTRALIZED MODELS VS SMART CONTRACTS")
    c.showPage()


def page16(c):
    draw_heading(c, 16, "GLOBAL ENDORSEMENTS", "WHAT WORLD LEADERS & BILLIONAIRES SAY", "The source deck connects direct distribution with network and software scaling.")
    cards = [
        (50, "DONALD J. TRUMP", "45th & 47th U.S. President  |  Real estate", "If I were starting over today, I would make millions in the network marketing industry.", [
            "People-powered leverage: build an active distribution organization.",
            "Zero physical overhead: the deck contrasts large property costs with a $15 entry.",
            "Borderless scalability: operate across 100+ countries without physical offices.",
            "Asymmetric risk/reward: the source deck cites a $15.7M+ residual horizon.",
        ], GOLD, "donald_trump.png", (225, 0, 665, 565)),
        (730, "BILL GATES", "Co-founder, Microsoft  |  Global technology", "If I were given a chance to start all over again, I would choose network marketing.", [
            "Metcalfe's Law: the deck describes network value growing with connected nodes.",
            "Code replaces bureaucracy: smart contracts automate distribution workflows.",
            "Zero marginal distribution cost: the source compares serving 10,000 with 10 members.",
            "Perpetual compounding: 66 recycles are described as operating 24/7/365.",
        ], CYAN, "bill_gates.png", (170, 20, 655, 640)),
    ]
    for x, name, role, quote, bullets, accent, portrait_file, crop in cards:
        draw_panel(c, x, 125, 660, 490, accent, PANEL, 15)
        draw_cropped_portrait(c, os.path.join(ASSETS, portrait_file), crop, x + 28, 443, 115, 142, accent)
        fit_text(c, name, x + 163, 574, 455, FONT_BOLD, 20, 13, WHITE)
        fit_text(c, role.upper(), x + 164, 552, 445, FONT_SEMI, 9.5, 7.5, accent)
        draw_para(c, html.escape(quote), x + 163, 511, 455, FONT_SEMI, 15.2, 20, WHITE, 86)
        c.setStrokeColor(Color(accent.red, accent.green, accent.blue, alpha=0.42)); c.line(x + 26, 410, x + 634, 410)
        ytop = 387
        for item in bullets:
            ph = draw_para(c, clean_markup(item), x + 45, ytop, 582, FONT_BODY, 11.5, 14.5, MUTED, 65)
            c.setFillColor(accent); c.circle(x + 31, ytop - 7, 3, stroke=0, fill=1)
            ytop -= ph + 12
    c.setFillColor(GOLD); c.setFont(FONT_SEMI, 11)
    c.drawCentredString(PW / 2, 82, "DIRECT DISTRIBUTION  +  NETWORK EFFECTS  +  SOFTWARE SCALING")
    draw_footer(c, 16, "BILLIONAIRE CONSENSUS  |  DIRECT DISTRIBUTION")
    c.showPage()


def page17(c):
    draw_heading(c, 17, "NEXT STEPS", "START YOUR NEVORA JOURNEY TODAY", "Three steps to connect a wallet and activate Slot 1.")
    positions = [50, 500, 950]
    accents = [CYAN, GOLD, TEAL]
    for idx, x in enumerate(positions):
        sec = sections(17)[idx]
        draw_panel(c, x, 130, 440, 315, accents[idx], PANEL, 14)
        c.setFillColor(Color(accents[idx].red, accents[idx].green, accents[idx].blue, alpha=0.17)); c.circle(x + 37, 405, 20, stroke=0, fill=1)
        c.setFillColor(accents[idx]); c.setFont(FONT_BOLD, 13); c.drawCentredString(x + 37, 400, str(idx + 1))
        fit_text(c, sec["heading"], x + 68, 400, 348, FONT_BOLD, 16, 11, WHITE)
        items = sec.get("items", [])
        ytop = 372
        for item in items:
            ph = draw_para(c, clean_markup(item), x + 28, ytop, 382, FONT_BODY, 11.6, 14.4, MUTED, 70)
            c.setFillColor(accents[idx]); c.circle(x + 17, ytop - 7, 2.8, stroke=0, fill=1)
            ytop -= ph + 7
    c.setFillColor(Color(GOLD.red, GOLD.green, GOLD.blue, alpha=0.14)); c.roundRect(50, 73, 1340, 40, 10, stroke=0, fill=1)
    fit_text(c, "TAKE ACTION  |  CONNECT WITH YOUR SPONSOR  |  WELCOME TO NEVORA", 72, 87, 1295, FONT_BOLD, 14, 10, GOLD, "center")
    draw_footer(c, 17, "OFFICIAL BUSINESS PRESENTATION  |  NEVORA DECENTRALIZED ECOSYSTEM")
    c.showPage()


def build():
    c = canvas.Canvas(OUTPUT_PATH, pagesize=(PW, PH), pageCompression=1)
    c.setTitle("NEVORA - Business Plan Presentation (Visual Redesign)")
    c.setAuthor("NEVORA")
    c.setSubject("17-slide visual redesign of the supplied Nevora business plan")
    pages = [page1, page2, page3, page4, page5, page6, page7, page8, page9, page10, page11, page12, page13, page14, page15, page16, page17]
    for draw_page in pages:
        draw_page(c)
    c.save()
    print("Created %s" % OUTPUT_PATH)
    print("Pages: %d" % len(pages))


if __name__ == "__main__":
    build()
