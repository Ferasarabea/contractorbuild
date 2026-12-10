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
    "flooring": "We match hardwood, vinyl and tile installation searches to photos of your work and in-home measurement requests. We use Google Ads, eligible Local Services Ads and local SEO to reach homeowners in your service area and track estimates through sold installations.",
    "locksmith": "We separate urgent lockout searches from car key replacement and rekey requests. Google Ads, eligible Local Services Ads and local SEO connect customers to your dispatch team, while call tracking shows which services and ZIP codes bring booked jobs.",
    "cleaning-company": "We target recurring house cleaning near your existing routes and separate move-out cleans from commercial contracts. Google Ads, eligible Local Services Ads and local SEO bring customers to booking pages, with tracking through first cleans and recurring accounts.",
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


# Search example, job type, second service and next step for each paid destination.
EXAMPLES = {
    "flooring": ("flooring contractors", "hardwood floor installation", "luxury vinyl installation", "Book a measurement"),
    "locksmith": ("locksmiths", "car lockout service", "car key replacement", "Call for lockout help"),
    "cleaning-company": ("cleaning companies", "house cleaning", "move-out cleaning", "Request a cleaning quote"),
    "concrete": ("concrete contractors", "concrete driveway", "patio installation", "Request a site visit"),
    "electrician": ("electricians", "panel upgrade", "EV charger installation", "Schedule a visit"),
    "fencing": ("fence companies", "wood fence installation", "vinyl fencing", "Get a fence quote"),
    "garage-door": ("garage door companies", "garage door spring repair", "new garage doors", "Book a repair"),
    "general-contractor": ("general contractors", "home addition", "commercial build-outs", "Discuss my project"),
    "hvac": ("HVAC contractors", "AC repair", "system replacement", "Book a service call"),
    "landscaping": ("landscapers", "lawn care", "patio design", "Request a yard visit"),
    "moving-company": ("moving companies", "local movers", "long-distance moves", "Check my move date"),
    "painting": ("painting contractors", "interior painting", "exterior painting", "Get a painting quote"),
    "pest-control": ("pest control companies", "termite inspection", "seasonal treatments", "Book an inspection"),
    "plumber": ("plumbers", "burst pipe repair", "water heater installation", "Call a plumber"),
    "pool-company": ("pool companies", "pool cleaning", "custom pool builds", "Request pool service"),
    "remodeling": ("remodelers", "kitchen remodeling", "bathroom renovations", "Plan my remodel"),
    "restoration": ("restoration companies", "water damage cleanup", "mold inspections", "Request a callback"),
    "roofing": ("roofers", "roof leak repair", "roof replacement", "Book a roof inspection"),
    "solar-contractor": ("solar installers", "solar panel installation", "battery storage", "Request a solar quote"),
}

SHOWCASE_CSS = """<style>
#trade-audit{scroll-margin-top:100px;border-radius:16px;box-shadow:0 18px 44px #0002}
.cb-work{padding:clamp(50px,6vw,96px) 0;background:#f6f6f3;color:#172228}
.cb-work h2{font-size:clamp(2.1rem,4vw,4rem);line-height:1.05;max-width:21ch;margin:12px auto 34px;text-align:center;text-wrap:balance}
.cb-work h2 em{font-style:normal;color:#b43617;text-decoration:underline;text-underline-offset:.13em}
.cb-work small{display:block;font:bold 11px/1.4 system-ui;letter-spacing:.13em;text-transform:uppercase;color:#ad3619}
.cb-work>.container>small{text-align:center}
.cb-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.cb-panel{display:flex;flex-direction:column;min-width:0;background:white;border:1px solid #dedfda;border-radius:20px;padding:clamp(16px,1.8vw,28px);box-shadow:0 12px 30px #18232608}
.cb-panel h3{font-size:clamp(1.55rem,2vw,2rem);line-height:1.1;margin:9px 0 12px}
.cb-panel p{font-size:16px;line-height:1.55;color:#45555c;margin:0 0 18px}
.cb-panel a,.cb-plan a{font-size:15px;font-weight:750;color:#a73115;margin-top:auto;border-top:1px dashed #ccd1d1;padding-top:15px}
.cb-preview{display:grid;align-content:center;gap:12px;min-height:204px;margin-bottom:25px;padding:18px;border-radius:13px;background:#18272e;color:white;font:600 13px/1.3 system-ui;overflow-wrap:anywhere}
.cb-preview b{font-size:clamp(17px,1.5vw,22px);letter-spacing:-.035em}
.cb-preview span{font-size:11px;letter-spacing:.08em;text-transform:uppercase}
.cb-search{background:#e3eee8;color:#213a34}
.cb-search b{background:white;font-size:14px;padding:11px 13px;border-radius:24px;box-shadow:0 3px 9px #2334}
.cb-map{position:relative;height:82px;border-radius:8px;background:linear-gradient(29deg,transparent 44%,white 45% 49%,transparent 50%),linear-gradient(108deg,transparent 60%,white 61% 64%,transparent 65%),repeating-linear-gradient(90deg,#ffffff80 0 2px,transparent 2px 34px),repeating-linear-gradient(#c3d9cb 0 22px,#fff 22px 24px)}
.cb-map i{position:absolute;left:44%;top:19%;width:28px;height:28px;border:8px solid #bf391b;border-radius:50% 50% 0;transform:rotate(45deg);background:white;box-shadow:4px 5px 12px #17222840}
.cb-web{background:linear-gradient(125deg,#172228 52%,#354850)}
.cb-web span{padding-bottom:10px;border-bottom:1px solid #ffffff50;color:#ff997e}
.cb-web strong{justify-self:start;padding:9px 12px;background:#ff7957;color:#13212a;border-radius:5px}
.cb-ads{background:#fff0e9;color:#4c221b}
.cb-ads div{padding:10px 12px;border-radius:8px;background:white;box-shadow:0 4px 9px #4212}
.cb-ads div:before{content:"✓";color:#a73115;margin-right:8px}
.cb-lsa{background:#e6edf8;color:#193550}
.cb-lsa div{display:flex;align-items:center;gap:12px;padding:14px;background:white;border-radius:10px;box-shadow:0 4px 12px #19355014}
.cb-lsa svg{flex:none;width:38px;height:38px;padding:9px;border-radius:50%;background:#215989;color:white}
.cb-lsa strong{font-size:14px}
.cb-plan{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:32px;background:#16252d;color:white;border-radius:20px;margin-top:24px;padding:clamp(22px,4vw,52px)}
.cb-plan h3{line-height:1.12;font-size:clamp(1.7rem,3vw,2.7rem)}
.cb-plan p{font-size:16px;color:#dce4e5;margin:14px 0}
.cb-plan a,.cb-plan small{color:#ffab93;border:0}
.cb-bars{display:grid;gap:10px;font-size:14px}
.cb-bars b{display:block;height:16px;border-radius:3px;background:#ff7957}
.cb-bars b:first-of-type{width:20%;background:#b9cbd0}
@media(max-width:950px){.cb-grid,.cb-plan{grid-template-columns:minmax(0,1fr)}.cb-panel{padding:22px}.cb-preview{min-height:185px}.cb-work .container{max-width:600px}}
</style>"""


def showcase(trade):
    audience, job, other, action = EXAMPLES[trade]
    title = job[0].upper() + job[1:]
    rendered = f"""
<section class="cb-work" aria-labelledby="cb-services"><div class="container">
<small>Our services</small><h2 id="cb-services">How we help {audience} <em>win more work</em></h2>
<div class="cb-grid">
<article class="cb-panel">
<div class="cb-preview cb-search" aria-hidden="true"><span>Example local search</span><b>⌕ &nbsp; {job} near me</b><div class="cb-map"><i></i></div></div>
<small>01 &nbsp; Get found nearby</small><h3>Local SEO</h3>
<p>We update your Google Business Profile and build pages for the towns you serve. We add photos of your work so customers searching for {job} can see what you offer.</p>
<a href="../../services/local-seo/">Explore local SEO →</a></article>
<article class="cb-panel">
<div class="cb-preview cb-web" aria-hidden="true"><span>● ● ● &nbsp; / &nbsp; Sample website</span><b>{title}</b><div>Local projects &nbsp; · &nbsp; Service areas</div><strong>{action} →</strong></div>
<small>02 &nbsp; Turn visits into inquiries</small><h3>Website design</h3>
<p>When a visitor needs {job}, we show them relevant projects, answer common pricing questions and give them a clear next step on their phone.</p>
<a href="../../services/contractor-websites/">Explore website design →</a></article>
<article class="cb-panel">
<div class="cb-preview cb-ads" aria-hidden="true"><span>Sample Google Ads setup</span><b>Two separate campaigns</b><div>{title}</div><div>{other[0].upper() + other[1:]}</div></div>
<small>03 &nbsp; Track booked work</small><h3>Google Ads</h3>
<p>We separate searches for {job} from those for {other}. You can compare what each campaign costs per booked job and decide where to spend next.</p>
<a href="../../services/google-ads/">Explore Google Ads →</a></article>
<article class="cb-panel">
<div class="cb-preview cb-lsa" aria-hidden="true"><span>Sample Local Services Ads lead</span>
<div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M5 3h4l2 5-3 2q2 4 6 6l2-3 5 2v4q0 2-3 2C10 20 4 14 3 6Q3 3 5 3Z"/></svg><b>Incoming call</b></div>
<strong>Service requested · {title}</strong></div>
<small>04 &nbsp; Reach local customers</small><h3>Local Services Ads</h3>
<p>We check whether your trade and area qualify for Google Local Services Ads. If eligible, we set up your profile, choose the jobs and ZIP codes you want, and track which calls for {job} turn into bookings.</p>
<a href="../../services/local-services-ads/">Explore Local Services Ads →</a></article>
</div>
<div class="cb-plan"><div><h3>What would 5× revenue take?</h3>
<p>At the same average job value, five times the revenue takes five times the completed jobs. We’ll look at your close rate and crew schedule to see where growth is realistic.</p>
<a href="#trade-audit">Review my growth potential ↑</a></div>
<div class="cb-bars"><small>Illustration only · No forecast</small>Starting point · 4 jobs per month<b></b>5× target · 20 jobs per month<b></b></div></div>
</div></section>"""

    service_paths = {'moving-company': {'../../services/local-seo/': '../../moving-company-seo/', '../../services/contractor-websites/': '../../moving-company-website-design/', '../../services/google-ads/': '../../google-ads-for-moving-companies/', '../../services/local-services-ads/': '../../local-services-ads-for-moving-companies/'}, 'roofing': {'../../services/local-seo/': '../../roofing-seo/', '../../services/contractor-websites/': '../../roofing-website-design/', '../../services/google-ads/': '../../google-ads-for-roofers/', '../../services/local-services-ads/': '../../local-services-ads-for-roofers/'}, 'locksmith': {'../../services/local-seo/': '../../locksmith-seo/', '../../services/contractor-websites/': '../../locksmith-website-design/', '../../services/google-ads/': '../../google-ads-for-locksmiths/', '../../services/local-services-ads/': '../../local-services-ads-for-locksmiths/'}}
    for old, new in service_paths.get(trade, {}).items():
        rendered = rendered.replace(old, new)
    return rendered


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
    We’ll look at local demand, average job value and crew capacity to see what that goal would take.</p></div>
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
    return (html[:hero.start()] + panel + showcase(trade) + html[hero.end():]).replace("</head>", TRADE_STYLE + SHOWCASE_CSS + "</head>", 1)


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
