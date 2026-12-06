#!/usr/bin/env python3
"""Inject Contractor Build GA4 tracking into exported HTML pages."""
from __future__ import annotations

import re
import sys
from pathlib import Path

MEASUREMENT_ID = "G-3QR1BNJK69"
ADS_TAG_ID = "AW-18142369282"

GOOGLE_TAG = f'''<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={MEASUREMENT_ID}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){{dataLayer.push(arguments);}}
  gtag('js', new Date());
  gtag('config', '{MEASUREMENT_ID}');
  gtag('config', '{ADS_TAG_ID}');
</script>
'''

FORM_OPEN = '<form class="lead-form" action="https://formspree.io/f/xoevbrbv" method="POST">'
TRACKED_FORM_OPEN = '<form class="lead-form" action="https://formspree.io/f/xoevbrbv" method="POST" data-cb-form="audit">'


TRADE_COPY = {
    "landscaping": "We target recurring lawn care along your existing routes and run separate ads for higher-value projects like patios. We track which neighborhoods bring in signed work.",
    "moving-company": "We separate local and long-distance searches, collect move dates and ZIP codes on quote pages, and track which ads fill open dates on your trucks.",
    "roofing": "We send roof leak searches to a repair page and replacement searches to a gallery of local projects. We track each campaign through inspections and signed jobs.",
    "concrete": "We build local pages for driveways, patios and slabs, show finished pours, and track which Google searches turn into estimates that meet your minimum job size.",
    "electrician": "We run separate Google Ads for urgent repairs, panel upgrades and EV chargers. Call tracking shows which services turn into scheduled visits in your coverage area.",
    "plumber": "We put a call button in front of homeowners with burst pipes and offer estimates for water heater replacements. We track booked jobs by search term and ZIP code.",
    "solar-contractor": "We target homeowners looking for solar installers in the utility territories you serve. We use local installation examples and track consultations through signed contracts.",
    "general-contractor": "We build separate pages for remodels, additions and commercial build-outs. We use project photos and budget questions to help you spend estimating time on bids that fit.",
    "hvac": "We run repair ads when dispatch has openings and send replacement shoppers to equipment estimate pages. We track service calls and installation revenue separately.",
    "remodeling": "We pair kitchen and bathroom searches with matching before-and-after projects. We ask about budget and timing before a design consultation and track signed projects.",
    "garage-door": "We target broken springs and stuck doors with call-focused Google Ads. For new doors, we show installations and offer estimates. We track booked repairs and installs separately.",
    "painting": "We build local pages with interior and exterior project photos, adjust ads around your painting season, and track which estimates turn into booked crew days.",
    "restoration": "We target emergency water damage calls only where your team can respond. We separate mold inspections from urgent cleanup and track calls through dispatch and signed work.",
    "fencing": "We match wood, vinyl and chain-link searches to photos of your installations. Quote forms ask for approximate footage so you can prioritize the right estimates.",
    "pool-company": "We target maintenance customers near existing routes and showcase custom builds on separate design pages. We track recurring service accounts and pool construction contracts separately.",
    "pest-control": "We build local pages for the pests active in your area, run seasonal Google Ads, and measure which first visits turn into recurring treatment plans.",
}

TRADE_STYLE = """<style>
.page-hero.trade{padding:clamp(32px,5vw,76px) 0}
.trade .container{display:grid;grid-template-columns:1.35fr 1fr;gap:5%;align-items:center}
.trade h1{font-size:clamp(2.2rem,4.6vw,5rem);overflow-wrap:anywhere}
.trade .lede{color:#e4eaee;font-size:1.08rem;margin:18px 0}
.trade .growth{color:#c7d3da;font-size:.96rem}
.trade .growth strong{color:white}
.trade .lead-form{background:white;color:var(--ink);padding:clamp(18px,2.4vw,36px);margin:0;gap:14px;grid-template-columns:minmax(0,1fr)}
.trade .lead-form h2{font-size:1.65rem;letter-spacing:-.035em}
.trade .lead-form label{margin:0}
.trade .lead-form input{display:block;margin-top:5px;font-size:16px;padding:10px}
.trade .lead-form small{font-size:.8rem}
.trade a{text-decoration:underline}
@media(max-width:800px){.trade .container{grid-template-columns:minmax(0,1fr);gap:24px}.trade .breadcrumbs{display:none}.trade .lede{font-size:1rem}}
</style>"""


def trade_landing(html, file):
    slug = file.parent.name
    trade = slug.removesuffix("-marketing")
    if file.parent.parent.name != "industries" or trade not in TRADE_COPY or 'id="trade-audit"' in html:
        return html
    hero = re.search(r'<header class="page-hero"><div class="container">(.*?</h1>).*?</header>', html, re.S)
    if not hero:
        raise ValueError(f"Missing industry hero in {file}")
    intro = hero[1].replace("Industry strategy", "Free marketing audit")
    panel = f"""<header class="page-hero trade"><div class="container">
    <div>{intro}<p class="lede">{TRADE_COPY[trade]}</p>
    <p class="growth"><strong>Could you grow revenue to more than 5× its current level?</strong>
    We’ll look at local demand, average job value and crew capacity to see what that goal would take. Results vary and growth isn’t guaranteed.</p></div>
    {TRACKED_FORM_OPEN.replace('data-cb-form="audit"', f'id="trade-audit" data-cb-form="{slug}"')}
    <h2>Get your free marketing audit</h2>
    <input type="hidden" name="subject" value="Free audit request | {slug}">
    <input type="hidden" name="industry" value="{trade}">
    <label>Your name<input name="name" autocomplete="name" required></label>
    <label>Company name<input name="company" autocomplete="organization" required></label>
    <label>Phone number<input type="tel" name="phone" autocomplete="tel" required></label>
    <label>Email address<input type="email" name="email" autocomplete="email" required></label>
    <button class="btn btn--primary" type="submit">Request my free audit</button>
    <small>We’ll contact you about your audit. <a href="../../privacy-policy/">Privacy policy</a></small>
    </form></div></header>"""
    return (html[:hero.start()] + panel + html[hero.end():]).replace("</head>", TRADE_STYLE + "</head>", 1)


def main() -> None:
    if len(sys.argv) != 2:
        raise SystemExit("usage: analytics-postprocess.py FILE")

    file = Path(sys.argv[1])
    html = file.read_text(encoding="utf-8")

    # Keep export runs idempotent and prevent duplicate page_view events.
    html = re.sub(
        r'\s*<!-- Google tag \(gtag\.js\) -->\s*'
        r'<script async src="https://www\.googletagmanager\.com/gtag/js\?id=G-[A-Z0-9]+"></script>\s*'
        r'<script>.*?gtag\(\s*[\'\"]config[\'\"]\s*,\s*[\'\"]G-[A-Z0-9]+[\'\"]\s*\);.*?</script>\s*',
        "\n",
        html,
        flags=re.IGNORECASE | re.DOTALL,
    )

    if "</head>" not in html:
        raise SystemExit(f"missing </head> in {file}")

    html = html.replace("</head>", GOOGLE_TAG + "</head>", 1)

    # Mark the static Formspree forms for tracking. site.js records audit_request
    # only after Formspree confirms acceptance.
    if FORM_OPEN in html:
        html = html.replace(FORM_OPEN, TRACKED_FORM_OPEN)

    file.write_text(trade_landing(html, file), encoding="utf-8")


if __name__ == "__main__":
    main()
