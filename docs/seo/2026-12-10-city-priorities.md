# Existing city page improvements — December 10, 2026

## Baseline and scope

Search Console verified domain contractor-build.com, U.S., Web, Nov 10–Dec 7, 2026 (latest complete data observed). Three city URLs had impressions. None averaged positions 5–20. These are early, sparse observations, not evidence of sustained rankings or conversions.

| Page | Impressions | Clicks | CTR | Average position |
|---|---:|---:|---:|---:|
| /dallas-fort-worth-contractor-marketing/ | 13 | 0 | 0% | 26.5 |
| /houston-contractor-marketing/ | 1 | 0 | 0% | 55 |
| /phoenix-contractor-marketing/ | 1 | 0 | 0% | 62 |

Exact query/page observations: Dallas: `contractor marketing dallas` 9 impressions, 0 clicks, position 30.6; `contractor build` 2/0/3.0 (branded); `who owns it` 1/0/4.0 (irrelevant); `contractor marketing frisco` 1/0/60.0. Houston: `contractor seo houston` 1/0/55. Phoenix: `contractor seo phoenix` 1/0/62. Do not mix branded or irrelevant searches with buyer-intent progress.

A Google private Search Console card showed different site-wide Dallas figures. Those were not the same country/page filters and were excluded from this baseline. No GA4, qualified-inquiry or client attribution data was obtained in this run.

## Observed competition

Google desktop snapshots Dec 10 around 02:26 America/Chicago, gl=us, hl=en, pws=0, signed in. Organic web listings counted separately from Maps, AI and private Search Console modules. Positions are snapshot observations, not universal rankings. No Sponsored markers were visible in the retrieved results.

| Query | Observed organic listing | Exact URL | Intent and useful difference |
|---|---:|---|---|
| contractor marketing dallas | 1 | https://pictureperfectvideo.com/marketing | Managed services; concrete deliverables, workflow, qualification and booking process |
| contractor marketing dallas | 2 | https://brandloc.com/marketing-agency-dfw | Managed marketing services; observed listing, not used as a detailed content source |
| contractor seo houston | 1 | https://www.fannit.com/houston-tx/seo/ | Managed SEO; technical/on-page/local scope, onboarding process and service links |
| contractor seo houston | 2 | https://servebuilt.com/locations/contractor-seo-services-houston-tx/ | Managed SEO; observed listing, not used as a detailed content source |
| contractor seo phoenix | 1 | https://alkorseo.com/seo | Managed SEO; explicit implementation tasks and industry links |

Dallas and Houston location banners matched the queried cities. Phoenix query location banner was El Paso, TX 79915, so Phoenix-local position remains unverified. These observations identify content differences; they cannot establish the causal reasons Google ranked a page. Competitor numeric claims were not adopted or independently verified.

## Changes

Preserved existing city routes, H1s, local examples, cards, forms, tracking and main navigation. Added distinct managed-service explanations, deliverables, intake/process guidance and commercial FAQs to the three existing pages. Added contractor SEO, local SEO and tracking links as relevant, plus reciprocal contextual links from /services/contractor-seo/. No additional city pages or fake offices. Houston proof links identify published home-service examples without presenting them as Houston SEO outcomes. Existing DFW LSA and Michigan call evidence remains channel-specific.

DFW title unchanged: Dallas Contractor Marketing Agency | Fort Worth SEO & Ads.
Houston title unchanged: Contractor SEO Houston | Google Ads & Construction Marketing.
Phoenix title: Phoenix Contractor Marketing | SEO, PPC & Web Design → Contractor SEO Phoenix | Local SEO & Marketing.

Descriptions:
- DFW before: Win more of the jobs your Dallas and Fort Worth crews can reach. We match local search campaigns to dispatch zones and project margins.
- DFW after: Dallas–Fort Worth contractor marketing: local SEO, Google Ads, LSA, websites and call tracking. Get a plan for your services, coverage and booked jobs.
- Houston before: Reach Houston homeowners and builders with separate paths for remodeling estimates, service calls and construction bids.
- Houston after: Contractor SEO in Houston with technical fixes, service-page content and local SEO. Add Google Ads, LSA and lead tracking around your best jobs. Free audit.
- Phoenix before: Connect Phoenix homeowners with the right team for cooling repairs, pool builds and landscape consultations.
- Phoenix after: Phoenix contractor SEO, Google Ads, LSA and websites for home service companies. Improve service pages, local visibility and inquiry tracking. Free audit.

## Verification and measurement plan

Use PR CI to lint PHP, generate static export and run SEO/internal-link checks. After merge confirm production titles, descriptions, one H1, self-canonicals, indexability, sitemap inclusion and reciprocal links. Compare form markup and executable scripts with the captured live baseline to detect unintended integration changes. Do not submit a fake sales lead. Request each city crawl once and distinguish queue acceptance from an updated index.

Review complete post-deployment data at 7, 14 and 30 days after Dec 10, allowing for Search Console lag and crawl date. Compare identical U.S. queries/pages and device mix. Track nonbranded clicks and impressions separately from branded/irrelevant terms; qualified inquiries and booked calls require matched records. Retain changes long enough to assess after crawl. Next priority is genuine relevant local/industry references and stronger approved project evidence, not mass city duplication or purchased links.
