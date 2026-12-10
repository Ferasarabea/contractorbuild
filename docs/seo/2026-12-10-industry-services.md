# Industry-specific services — December 10, 2026

## Scope

First release prioritizes moving companies, roofing and locksmiths, as requested. Add 11 distinct service pages and retain the existing /roofing-seo/ canonical URL. Existing industry overviews continue targeting broad agency/marketing intent. No homepage keyword changes or main-navigation changes.

| Industry overview | SEO | Google Ads | Website design | LSA |
|---|---|---|---|---|
| /industries/moving-company-marketing/ | /moving-company-seo/ | /google-ads-for-moving-companies/ | /moving-company-website-design/ | /local-services-ads-for-moving-companies/ |
| /industries/roofing-marketing/ | /roofing-seo/ (existing) | /google-ads-for-roofers/ | /roofing-website-design/ | /local-services-ads-for-roofers/ |
| /industries/locksmith-marketing/ | /locksmith-seo/ | /google-ads-for-locksmiths/ | /locksmith-website-design/ | /local-services-ads-for-locksmiths/ |

## Search evidence

Connected OpenSEO Search Console query+page report: verified sc-domain:contractor-build.com, U.S., Web, final data, Nov 10–Dec 7. Raw results saved alongside this report.
- locksmith ppc management: 13 impressions, 0 clicks, 0% CTR, position 71.9, currently reaching the locksmith industry overview. The new PPC page provides a focused destination.
- locksmith marketing: 198 impressions, 0 clicks, position 41.2. Broad marketing intent stays on the overview.
- locksmith marketing agency: 66 impressions, 1 click, 1.52% CTR, position 48.3.
- roofing contractor marketing: 78 impressions, 0 clicks, position 28.5, overview page.
- seo for roofing contractors: 8 impressions, 0 clicks, position 84.4, existing /roofing-seo/.
- commercial roofing contractor marketing: 3 impressions, 0 clicks, position 12.0. Very small sample, not sustained ranking evidence.
- The current connector returned no rows for either queries containing moving or the moving-company overview page filter in this window. Do not treat that as proof of no demand or invent a moving baseline. The moving expansion follows the user's priority and current public service-page research.

These figures do not validate demand for every new service page. New destinations need their own post-crawl baseline. The full record includes other returned queries.

## Research and original content

Inspected Marketing 360's dedicated moving SEO page and its service links: https://www.marketing360.com/moving-company-marketing/seo-services-for-moving-companies . Also inspected https://moversdev.com/ppc-moving-companies/ and https://locksmithmarketers.com/services/seo-for-locksmiths/ after current web searches for the three industries. Search results are discovery evidence, not verified U.S. Google ranking positions. No competitor performance, pricing or claims copied.

Original pages describe service deliverables, industry-specific intake and implementation, scope/pricing boundaries, relevant FAQs and inquiry paths. Moving content distinguishes origin coverage, move dates, inventory and booking. Roofing content distinguishes repairs, replacements, commercial inspections and project evidence. Locksmith content distinguishes vehicle capabilities, urgent dispatch, rekeys, commercial work and verification.

Primary platform sources checked December 10:
- https://support.google.com/localservices/answer/6224841
- https://support.google.com/google-ads/answer/7167635
- https://developers.google.com/search/docs/essentials

TX Lock & Key evidence remains 289 LSA dashboard leads across all charge statuses, Nov 2–Dec 1, 2026. Its roughly 50% close rate is business-estimated, not a verified job count. Mi Lock Pros remains a business-reported 400+ call total over a separate 30-day period. Neither is labeled organic SEO revenue or Google Search Ads attribution. No new client identities or customer contact details are published.

## Implementation and checks

New industry-services.php library feeds the existing core-page exporter. Each new page has original content, responsive service cards, its own title/description, self-canonical via existing SEO processing, Service schema, the existing tracked audit form, sibling links and a link to its overview. Existing visual overview cards now link directly to specialized pages. Relevant general service pages also link to these industry destinations. The existing roofing SEO page gains sibling links and an audit form.

Deployment packaging explicitly includes all new routes. Export rebuilds the sitemap. The added integration check validates the 3 overviews, 12 service destinations, reciprocal navigation, forms, tracking inclusion and packaging. Existing full-site PHP lint, static export, internal-link and canonical audits remain required.

Google's request-indexing quota was already exhausted during the city-page work earlier December 10. Queue acceptance must be reported separately from publication/index status; new-page crawl requests require a follow-up after reset. No indexing acceptance is claimed in this source report.

## Measurement

After crawling, compare 7/14/30 complete days of U.S. query+page results. Monitor service queries shifting to the intended service URL while broad agency queries remain on overviews. Two URLs appearing for a query is not itself proof of harmful cannibalization; inspect intent, position and clicks before consolidating. Track accepted audit_request events by landing/event path and matched qualified inquiries where available. Phone clicks, form attempts, accepted submissions, qualified leads and clients remain distinct. No new conversion outcomes are claimed.
