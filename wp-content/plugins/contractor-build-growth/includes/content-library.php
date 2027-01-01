<?php
/** Canonical starter-content library shared by WordPress setup and preview QA. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once __DIR__ . '/commercial-service-content.php';

function cbg_service_library() {
	return array(
		'contractor-websites' => cbg_service( 'Contractor Website Design', 'Contractor websites built to turn local demand into calls and estimate requests.', 'Website Design for Contractors | WordPress & Local SEO', 'Custom, mobile-first WordPress websites for contractors, with conversion strategy, technical SEO, service pages, tracking, and CRM-ready forms.',
			array( 'Generic templates hide the services and proof customers need.', 'Slow mobile pages lose urgent callers before they reach the estimate form.', 'Disconnected forms make it difficult to attribute and follow up with leads.' ),
			array( 'Information architecture for services and real service areas', 'Custom responsive WordPress design and Gutenberg editing', 'Click-to-call paths, estimate forms, trust content, and project proof', 'Technical SEO, schema-ready markup, analytics, call tracking, and CRM integrations' ),
			'We map the buying journey before wireframes, prototype the highest-value mobile paths, build reusable blocks, and validate speed, accessibility, search markup, forms, and event tracking before launch.',
			'An emergency plumber needs an immediate call path; a remodeler needs portfolios, process detail, qualification, and a longer-consideration form.', array( 'landing-page-design', 'conversion-optimization', 'analytics-tracking' ) ),
		'contractor-seo' => cbg_custom_service( 'Contractor SEO Services', 'When homeowners search for the work you want to book, which page do they find? We help contractors across the U.S. improve the service pages that bring in calls and estimate requests.', 'Contractor SEO Services | Get Found for the Jobs You Want', 'See which searches bring up your website, which service pages need work and how to track estimate requests. Get a free contractor SEO audit.' ),
		'local-seo' => cbg_custom_service( 'Local SEO for Contractors', 'Help nearby customers find your business on Google Maps and see whether you serve their address. We review your Business Profile, service-area pages and the calls coming from each market.', 'Local SEO for Contractors | Google Maps & Service Areas', 'Get a local SEO audit for your contracting business. Review your Google Maps listing, service areas and reviews to find gaps that may be costing you local calls.' ),
		'google-ads' => cbg_service( 'Google Ads for Contractors', 'Get your services in front of people looking to hire in the areas your crews cover. We manage Google Search campaigns for contractors across the U.S. and help you see which calls turn into estimates and booked jobs.', 'Google Ads for Contractors | PPC Management by Job Type', 'See how Contractor Build manages Google Ads for contractors, reviews search terms and tracks spending from the first call to a booked repair or estimate.',
			array( 'An ad for emergency service runs after the last dispatcher goes home.', 'A homeowner looking for a panel upgrade lands on a homepage and has to hunt for the estimate form.', 'Repeat calls, job seekers and missed calls make the campaign look busier than the schedule.' ),
			array( 'Review which services, ZIP codes and hours your team can cover', 'Group keywords and ads by the job a customer needs', 'Review actual search terms and exclude irrelevant requests', 'Check phone routing and forms on mobile before sending traffic', 'Compare spend, qualified inquiries and booked jobs by service' ),
			'Take an electrician who handles urgent repairs and planned panel upgrades. We check that the repair ad leads to coverage hours and a tap-to-call number. The upgrade ad should explain the estimate process and let homeowners send project details. We count dispatched repairs and scheduled estimates separately so you can see what each campaign produced.',
			'Suppose a remodeler pays for clicks on “kitchen cabinet doors.” Check the exact search against the estimate notes. If customers want parts and the company only remodels full kitchens, exclude that specific mismatch. A broad exclusion for cabinets could hide valuable renovation requests.', array( 'call-tracking', 'landing-page-design', 'local-services-ads' ) ),
		'local-services-ads' => cbg_service( 'Google Local Services Ads', 'We manage Local Services Ads for eligible home service contractors, from choosing job types and ZIP codes to reviewing which calls become booked work.', 'Local Services Ads Management for Contractors | Contractor Build', 'Get help with Google Local Services Ads setup, job types, service areas and budgets. See how we review missed calls and booked jobs. Request a free audit.',
			array( 'Incorrect services or areas create irrelevant leads.', 'Slow lead handling reduces the value of expensive inquiries.', 'Teams lack a consistent review and dispute workflow.' ),
			array( 'Eligibility and profile-readiness review', 'Service and service-area configuration', 'Budget and schedule planning', 'Lead-status and available dispute workflows', 'Performance and lead-quality monitoring' ),
			'We confirm accurate business information, configure only real services and areas, document response ownership, review lead outcomes, and adjust budgets from observed capacity and quality. Google controls screening, badges, and placement.',
			'Suppose a plumbing crew gets weekend drain calls but only books weekday water heater installs. We separate missed calls from jobs the crew declined, check who answers on Saturdays and compare requested work with the profile. If the crew cannot take weekend calls, we review the schedule before recommending a larger budget.', array( 'call-tracking', 'reputation-management', 'local-seo' ) ),
		'social-media-advertising' => cbg_service( 'Social Media Advertising', 'Create and recapture local demand through useful offers and creative.', 'Social Media Advertising for Contractors | Contractor Build', 'Facebook and Instagram advertising for contractors, including creative, local audiences, lead forms, landing pages, retargeting, and tracking.',
			array( 'The business relies only on customers already searching.', 'Generic stock creative fails to demonstrate the work.', 'Lead forms create volume without qualification or follow-up.' ),
			array( 'Offer and audience strategy', 'Facebook and Instagram campaign builds', 'Project-led creative and copy', 'Lead forms or landing pages', 'Retargeting, attribution, and lead-quality feedback' ),
			'We match the campaign to the buying cycle, develop credible local creative, control frequency and geography, connect leads to rapid follow-up, and test offers without promising a fixed lead volume.',
			'Remodelers can educate homeowners with project stories; roofers can use storm-season inspection messaging; maintenance businesses can promote timely recurring services.', array( 'retargeting', 'landing-page-design', 'branding' ) ),
		'google-business-profile' => cbg_service( 'Google Business Profile Optimization', 'Make your local profile complete, accurate, useful, and policy-safe.', 'Google Business Profile Optimization for Contractors', 'Legitimate Google Business Profile optimization for contractors covering categories, services, photos, posts, reviews, and local alignment.',
			array( 'The primary category does not reflect the core business.', 'Services, hours, and coverage are incomplete or inconsistent.', 'Photos and reviews do not help prospects evaluate the company.' ),
			array( 'Profile and policy audit', 'Eligible category and service configuration', 'Business information and service-area alignment', 'Photo, post, Q&A, and review workflows', 'Website and profile conversion tracking' ),
			'We document the real business, correct inaccurate fields, build a sustainable publishing and photo routine, and connect profile activity to the website. We never use fake locations, reviews, or keyword-stuffed names.',
			'A service-area contractor should hide a residential address when required and accurately represent where crews actually travel.', array( 'local-seo', 'reputation-management', 'service-area-seo' ) ),
		'lead-generation' => cbg_service( 'Contractor Lead Generation', 'Build a balanced acquisition system around qualified opportunities—not list purchases.', 'Contractor Lead Generation | Qualified Calls & Estimates', 'Find out which calls become booked work. Compare lead quality by service, fix missed follow-up and review your cost per job with Contractor Build.',
			array( 'Lead sources are unpredictable or impossible to attribute.', 'Volume overwhelms the team while quality remains unclear.', 'Marketing and sales use different definitions of a qualified lead.' ),
			array( 'Channel and offer strategy', 'Search, local, and paid-social acquisition', 'Conversion pages and lead qualification', 'Source, call, form, and pipeline tracking', 'Capacity-aware budget and follow-up planning' ),
			'We define a qualified opportunity, select channels around intent and sales cycle, build conversion paths, connect tracking to the pipeline, and reallocate effort using real outcomes.',
			'A high-ticket remodeler may prefer fewer well-qualified consultations, while an emergency plumber needs immediate calls within a tight dispatch radius.', array( 'conversion-optimization', 'marketing-automation', 'analytics-tracking' ) ),
		'reputation-management' => cbg_service( 'Reputation Management', 'Turn honest customer feedback into a consistent operating system.', 'Reputation Management for Contractors | Contractor Build', 'Legitimate contractor review requests, monitoring, response workflows, feedback routing, and reputation reporting without fake reviews.',
			array( 'Review requests depend on technicians remembering.', 'Negative feedback reaches public channels before management sees it.', 'Responses are inconsistent, defensive, or delayed.' ),
			array( 'Customer-feedback and review-request workflow', 'Email and SMS request automation with consent controls', 'Monitoring and response ownership', 'Templates, escalation, and reporting', 'Review placement on eligible website pages' ),
			'We identify the right post-job moment, automate neutral requests to all eligible customers, route feedback, train response owners, and monitor trends. We do not fabricate reviews or gate unhappy customers.',
			'Restoration customers need empathetic responses; recurring service businesses can trigger requests after confirmed successful visits.', array( 'marketing-automation', 'google-business-profile', 'email-sms-follow-up' ) ),
		'marketing-automation' => cbg_service( 'Marketing Automation', 'Respond faster and keep every opportunity moving without losing the human handoff.', 'Marketing Automation for Contractors | Contractor Build', 'Contractor marketing automation for lead routing, missed calls, SMS, email, reminders, pipeline stages, and reactivation.',
			array( 'New inquiries sit in shared inboxes.', 'Missed calls never receive a useful next step.', 'Estimates and older customers receive inconsistent follow-up.' ),
			array( 'CRM and lead-source integration', 'Immediate acknowledgement and routing', 'Missed-call, estimate, and appointment workflows', 'Pipeline stages and task ownership', 'Consent, opt-out, and reactivation controls' ),
			'We map the actual sales process, remove redundant messages, configure triggers and ownership, test every branch, and report where leads stall. Automation supports staff; it does not impersonate them.',
			'An HVAC replacement lead may need financing information and reminders, while an emergency lead needs immediate routing to an available dispatcher.', array( 'crm-integration', 'email-sms-follow-up', 'call-tracking' ) ),
		'analytics-tracking' => cbg_service( 'Analytics & Lead Tracking', 'Connect marketing activity to calls, forms, qualified opportunities, and booked work.', 'Contractor Marketing Dashboard & Lead Tracking | GA4', 'GA4, Tag Manager, call and form tracking, attribution, CRM feedback, and contractor marketing dashboards.',
			array( 'Reports count sessions but cannot explain lead quality.', 'Calls and forms are double-counted or assigned to direct traffic.', 'Ad platforms optimize toward shallow events.' ),
			array( 'Measurement plan and event taxonomy', 'GA4 and Tag Manager implementation', 'Call, form, UTM, and landing-page capture', 'CRM outcome feedback and dashboarding', 'Consent-aware QA and anomaly monitoring' ),
			'We define decisions before events, document each conversion, test browser and server paths, exclude internal noise, and reconcile marketing totals with CRM outcomes.',
			'A dashboard can separate raw calls from qualified estimates and show which service, market, and campaign created each opportunity.', array( 'call-tracking', 'crm-integration', 'conversion-optimization' ) ),
		'branding' => cbg_service( 'Contractor Branding & Content', 'Build a credible identity and message customers can recognize and trust.', 'Contractor Branding and Content | Contractor Build', 'Brand strategy, identity, messaging, project content, campaign creative, and practical guidelines for contractor businesses.',
			array( 'The company looks different across trucks, website, and ads.', 'Messaging lists services without explaining why customers should care.', 'Teams lack usable photo, voice, and design standards.' ),
			array( 'Positioning and message framework', 'Logo and visual-system direction', 'Voice, offer, and proof guidance', 'Project photography and content planning', 'Reusable campaign and sales assets' ),
			'We research customers and competitors, identify a defensible position, develop practical identity and voice rules, apply them to high-value touchpoints, and give the team usable templates.',
			'A premium design-build remodeler needs a different voice and proof system than a rapid-response restoration company.', array( 'contractor-websites', 'social-media-advertising', 'competitor-research' ) ),
		'landing-page-design' => cbg_custom_service(
			'Contractor Landing Page Design',
			'We write, design and build mobile pages for the jobs you want. See how a leak repair ad and a kitchen remodel ad lead to two very different pages.',
			'Contractor Landing Page Services | Design & Examples',
			'Compare two contractor landing page examples. See what we write, build and test for Google Ads, from the first headline to the estimate in your inbox.'
		),
		'conversion-optimization' => cbg_custom_service(
			'Contractor Website Conversion Optimization',
			'Getting visitors but too few booked estimates? We test your phone links, forms and follow-up to find where homeowners lose contact with your team.',
			'Contractor Website Conversion Optimization | Free Audit',
			'Find out why contractor website visits fall short of booked estimates. Check mobile calls, form delivery and lead quality with a free conversion audit.'
		),
		'service-area-seo' => cbg_custom_service( 'Service Area SEO', 'Build legitimate local relevance without thin city-swapped pages.', 'Service Area SEO for Contractors | Contractor Build', 'Decide which towns need separate pages. Review existing coverage, crew schedules and local search demand with our service area SEO team.' ),
		'crm-integration' => cbg_service( 'Contractor CRM Integration', 'Carry source and customer context from first inquiry through the sales pipeline.', 'CRM Integration for Contractors | Calls, Forms & Job Tracking', 'Connect contractor forms, calls, ads, routing, pipeline stages, and revenue outcomes without losing attribution.', array( 'Leads are retyped between systems.', 'Source data disappears after assignment.', 'Pipeline stages do not reflect the real sales process.' ), array( 'System and field mapping', 'Form, call, and webhook connections', 'Routing and duplicate controls', 'Pipeline and outcome reporting' ), 'We document systems and owners, map minimum necessary data, build and test integrations, handle failures, and train staff on the resulting workflow.', 'A lead can retain campaign, service, landing page, and call recording reference while moving from new inquiry to estimate and won or lost.', array( 'marketing-automation', 'analytics-tracking', 'email-sms-follow-up' ) ),
		'call-tracking' => cbg_custom_service(
			'Call Tracking for Contractors',
			'Which ads lead to paid work? We connect calls to your dispatch records so you can see what each booked job cost and which callers still need a reply.',
			'Call Tracking for Contractors | Track Calls to Booked Jobs',
			'See which ads bring booked jobs. We set up call tracking numbers, test routing and connect calls to your CRM. See a sample contractor call report.'
		),
		'retargeting' => cbg_service( 'Contractor Retargeting', 'Stay useful to qualified prospects during longer decisions without chasing everyone.', 'Retargeting for Contractors | Contractor Build', 'Consent-aware Google and Meta retargeting for contractor prospects using segmented audiences, credible creative, frequency controls, and measurement.', array( 'Every visitor receives the same repetitive ad.', 'Existing customers and converters remain in prospect campaigns.', 'Creative adds pressure instead of answering objections.' ), array( 'Audience and exclusion plan', 'Google and Meta implementation', 'Sequential creative and project proof', 'Frequency and conversion measurement' ), 'We define eligible audiences, exclude converters where appropriate, segment by intent and recency, rotate useful creative, and monitor assisted conversions.', 'A remodeler can show process and project proof during a long decision; emergency services usually need shorter windows and tighter exclusions.', array( 'social-media-advertising', 'google-ads', 'analytics-tracking' ) ),
		'email-sms-follow-up' => cbg_service( 'Email & SMS Follow-Up', 'Create timely, consent-aware communication around inquiries, estimates, and appointments.', 'Email and SMS Follow-Up for Contractors | Contractor Build', 'Contractor email and SMS workflows for lead acknowledgement, estimate follow-up, reminders, reactivation, consent, and opt-outs.', array( 'Prospects receive no confirmation after submitting.', 'Estimate follow-up depends on memory.', 'Messages ignore consent, timing, or ownership.' ), array( 'Message and consent mapping', 'Acknowledgement and routing', 'Estimate and appointment sequences', 'Opt-out, quiet-hour, and handoff controls' ), 'We map approved contact reasons, write concise messages, configure timing and ownership, test replies and opt-outs, and review where human follow-up is required.', 'A missed-call text can acknowledge the call and ask for service context; it should not pretend a technician has reviewed the problem.', array( 'marketing-automation', 'crm-integration', 'reputation-management' ) ),
		'competitor-research' => cbg_service( 'Contractor Competitor Research', 'Understand the local choices customers see before deciding where to compete.', 'Competitor Research for Contractors | Contractor Build', 'Contractor competitor research across positioning, services, search visibility, ads, offers, reviews, content, and conversion experience.', array( 'Strategy copies the loudest competitor.', 'National brands are compared with unrelated local operators.', 'Research stops at keyword rankings.' ), array( 'Real search-result and market set', 'Service, offer, and message comparison', 'Organic, Maps, paid, and review observations', 'Opportunity and risk brief' ), 'We define true competitors by service and geography, document what customers encounter, distinguish evidence from assumptions, and turn gaps into prioritized tests—not imitation.', 'A fencing company may discover competitors ignore commercial work, while a roofer may find estimate speed and financing dominate paid messages.', array( 'keyword-research', 'contractor-seo', 'branding' ) ),
		'keyword-research' => cbg_service( 'Contractor Keyword Research', 'Translate how customers search into useful pages, campaigns, and measurement.', 'Keyword Research for Contractors | Contractor Build', 'Contractor keyword research organized by service, urgency, intent, geography, seasonality, and business value.', array( 'One broad keyword represents several different needs.', 'High-volume terms receive priority despite poor fit.', 'Organic and paid teams use conflicting intent maps.' ), array( 'Service and customer-language discovery', 'Intent, urgency, and funnel classification', 'Local result and competitor review', 'Page and campaign mapping' ), 'We combine business input, search-result evidence, performance data, and customer language, then map topics to existing or justified new destinations.', '“AC repair,” “AC replacement,” and “HVAC maintenance” need different answers, economics, and conversion paths even when tools group them together.', array( 'contractor-seo', 'google-ads', 'competitor-research' ) ),
	);
}

/** These services have a full page in the commercial content library. */
function cbg_custom_service( $title, $tagline, $seo_title, $meta ) {
	$body = cbg_commercial_service_content( $title );
	return compact( 'title', 'tagline', 'seo_title', 'meta', 'body' );
}

function cbg_service( $title, $tagline, $seo_title, $meta, $problems, $included, $process, $example, $related ) {
	return compact( 'title', 'tagline', 'seo_title', 'meta', 'problems', 'included', 'process', 'example', 'related' );
}

function cbg_industry_library() {
	$items = array(
		'locksmith-marketing' => array( 'Locksmith Marketing', 'Emergency intent, trust, mobile speed, accurate service areas, Maps and eligible LSA visibility define locksmith acquisition.', array( 'Lockouts and urgent calls require immediate mobile paths.', 'Policy compliance and real local identity are essential.', 'Call answer rate and dispatch radius determine usable demand.' ), array( 'Emergency service pages and click-to-call UX', 'Policy-safe local and paid visibility', 'Call quality, routing, and after-hours measurement' ) ),
		'roofing-marketing' => array( 'Roofing Marketing', 'Roofing growth must balance storm demand, urgent repairs, planned replacement, insurance questions, and high-ticket estimate follow-up.', array( 'Demand changes sharply by weather and season.', 'Repair, replacement, inspection, and commercial intent differ.', 'Long estimate cycles require visible follow-up ownership.' ), array( 'Service and storm-intent search architecture', 'Project proof, financing context, and estimate conversion', 'Lead-source, inspection, estimate, and sold-job feedback' ) ),
		'hvac-marketing' => array( 'HVAC Marketing', 'HVAC acquisition spans emergency no-cool calls, seasonal maintenance, indoor air quality, and considered system replacement.', array( 'Peak weather can exceed dispatch capacity.', 'Repair and replacement economics require different campaigns.', 'Maintenance customers create valuable recurring demand.' ), array( 'Seasonal search and budget planning', 'Emergency, replacement, and maintenance conversion paths', 'Booking, call, financing, and reactivation workflows' ) ),
		'plumber-marketing' => array( 'Plumber Marketing', 'Plumbing marketing must route urgent leaks and stoppages alongside water heaters, repiping, fixtures, and planned work.', array( 'Mobile customers need immediate clarity and calls.', 'Broad campaigns can attract DIY and irrelevant queries.', 'Dispatch coverage and job type affect lead value.' ), array( 'Emergency and planned-service page separation', 'Maps, organic, LSA, and paid-search coordination', 'Call outcomes and service-area controls' ) ),
		'electrician-marketing' => array( 'Electrician Marketing', 'Electrical demand ranges from troubleshooting to panels, generators, EV chargers, lighting, and rewiring.', array( 'Service values and sales cycles vary widely.', 'Safety and licensing context influence trust.', 'Emerging services need education as well as capture.' ), array( 'Service-line search architecture', 'Trust, scope, and estimate content', 'Campaign segmentation by urgency and value' ) ),
		'general-contractor-marketing' => array( 'General Contractor Marketing', 'We help general contractors across the U.S. reach homeowners planning remodels and commercial clients preparing build-outs. Start with the projects you want to bid and the markets your crews can serve.', array( 'Broad “contractor” traffic often lacks project fit.', 'Buyers evaluate process and proof before contact.', 'Long cycles make first-touch attribution incomplete.' ), array( 'Positioning by project type and ideal fit', 'Portfolio, process, and qualification experiences', 'Consultation, estimate, and pipeline measurement' ) ),
		'remodeling-marketing' => array( 'Remodeling Marketing', 'Remodeling customers compare aesthetics, trust, process, investment fit, and project experience over a long research journey.', array( 'Generic galleries fail to explain scope or thinking.', 'Unqualified inquiries consume design and sales time.', 'Retargeting and nurture matter before consultation.' ), array( 'Kitchen, bath, and whole-home content strategy', 'Project stories and qualification', 'Consultation nurture and source-to-sale tracking' ) ),
		'garage-door-marketing' => array( 'Garage Door Company Marketing', 'Garage-door companies balance urgent repairs with planned door replacement and installation.', array( 'Repair searches are urgent and mobile.', 'Replacement buyers need visual and product guidance.', 'Service radius and same-day capacity shape campaigns.' ), array( 'Repair and installation intent separation', 'Local visibility and call-first pages', 'Schedule, call, and job-type tracking' ) ),
		'landscaping-marketing' => array( 'Landscaping Marketing', 'Landscapers often serve recurring maintenance and high-value design-build work with different audiences and economics.', array( 'Seasonality changes both demand and capacity.', 'Maintenance and construction should not share one offer.', 'Visual proof and property fit drive confidence.' ), array( 'Service-line and seasonal campaign planning', 'Project galleries with useful context', 'Recurring lead and design-consultation workflows' ) ),
		'painting-marketing' => array( 'Painting Contractor Marketing', 'Painting customers evaluate scope, preparation, finish quality, scheduling, and trust for residential or commercial work.', array( 'Price-only messages attract poor-fit estimates.', 'Interior, exterior, cabinet, and commercial intent differ.', 'Before-and-after proof needs scope context.' ), array( 'Service-specific pages and estimate paths', 'Project proof and preparation education', 'Local search, paid demand, and estimate follow-up' ) ),
		'pest-control-marketing' => array( 'Pest Control Marketing', 'Pest control acquisition mixes urgent infestations, pest-specific research, recurring plans, seasonality, and safety questions.', array( 'Pest and treatment intent varies by season.', 'One-time and recurring economics differ.', 'Customers need fast reassurance and clear next steps.' ), array( 'Pest-specific educational landing paths', 'Seasonal local and paid strategy', 'Booking, plan conversion, and reactivation' ) ),
		'moving-company-marketing' => array( 'Moving Company Marketing', 'Moving leads are date-, origin-, destination-, inventory-, and service-dependent, making qualification and rapid quoting critical.', array( 'Broad lead marketplaces create price competition.', 'Dates and service boundaries determine fit.', 'Trust and review signals carry unusual weight.' ), array( 'Local, long-distance, and specialty separation', 'Quote qualification and rapid response', 'Source, booked move, value, and review tracking' ) ),
		'restoration-marketing' => array( 'Restoration Company Marketing', 'Restoration demand is urgent, event-driven, trust-sensitive, and often involves insurance and complex service categories.', array( 'Water, fire, mold, and reconstruction intent differ.', 'Answer speed matters during stressful events.', 'Claims language must remain accurate and responsible.' ), array( '24/7 mobile call and routing experience', 'Service-specific local and paid coverage', 'Call, dispatch, job, and source feedback' ) ),
		'concrete-marketing' => array( 'Concrete Contractor Marketing', 'Concrete customers need clear project capabilities, site and access expectations, visual proof, and efficient scope qualification.', array( 'Residential and commercial opportunities differ.', 'Small poor-fit requests can overwhelm estimating.', 'Photos without scope details provide weak proof.' ), array( 'Project-type pages and qualification', 'Context-rich project galleries', 'Estimate pipeline and source measurement' ) ),
		'flooring-marketing' => array( 'Flooring Contractor Marketing', 'Flooring acquisition combines material research, installation expertise, in-home measurement, commercial scope, and visual choice.', array( 'Material and installation searches overlap.', 'Showroom and service-area journeys differ.', 'Samples and estimates extend the buying cycle.' ), array( 'Material and project-specific content', 'Measurement or consultation conversion', 'Remarketing and estimate follow-up' ) ),
		'fencing-marketing' => array( 'Fencing Company Marketing', 'Fence buyers compare material, privacy, security, property constraints, lead times, and installation quality.', array( 'Wood, vinyl, aluminum, chain-link, and commercial intent differ.', 'Property and access details affect estimates.', 'Visual proof should show material and project context.' ), array( 'Material and use-case search pages', 'Photo-led estimate experience', 'Service-area, quote, and sold-job tracking' ) ),
		'pool-company-marketing' => array( 'Pool Company Marketing', 'Pool businesses may combine long-cycle construction, renovation, repair, and recurring service with strong seasonality.', array( 'Construction and service are different funnels.', 'Design inspiration precedes consultation.', 'Seasonal capacity requires careful budget pacing.' ), array( 'Construction, renovation, and service separation', 'Project stories and consultation qualification', 'Seasonal nurture and pipeline measurement' ) ),
		'cleaning-company-marketing' => array( 'Cleaning Company Marketing', 'Cleaning companies balance local trust, recurring schedules, one-time services, commercial needs, and route density.', array( 'Recurring and one-time leads have different value.', 'Coverage should support efficient routes.', 'Trust and consistency matter inside customer properties.' ), array( 'Residential, specialty, and commercial paths', 'Local booking and quote experience', 'Recurring conversion and review workflows' ) ),
		'solar-contractor-marketing' => array( 'Solar Contractor Marketing', 'Solar marketing requires education, qualification, finance clarity, long-cycle follow-up, and careful compliance.', array( 'Low-friction lead forms can create low-intent volume.', 'Home, roof, utility, and finance fit affect qualification.', 'Savings and incentive claims require substantiation.' ), array( 'Educational and qualification content', 'Consent-aware paid acquisition and nurture', 'Appointment, proposal, and sold-system reporting' ) ),
	);
	$descriptions = array(
		'locksmith-marketing' => 'See how a locksmith marketing agency run by a shop owner reviews missed calls, dispatch coverage and booked jobs. Get a free review of your local SEO and ads.',
		'roofing-marketing' => 'Roofing marketing agency for lead generation, Google Ads, eligible LSA and local SEO. Connect repair and replacement inquiries to estimates. Get a free audit.',
		'hvac-marketing' => 'HVAC marketing agency for SEO, PPC and eligible Local Services Ads. Reach repair, replacement and maintenance customers. Get your free marketing audit.',
		'plumber-marketing' => 'Plumbing marketing services for emergency calls, water heaters and planned jobs. Local SEO, PPC, eligible LSA and lead tracking. Request a free audit.',
		'electrician-marketing' => 'Electrician marketing for electrical service and installation businesses. Build relevant search campaigns and track qualified inquiries.',
		'general-contractor-marketing' => 'Want more remodeling or tenant build-out inquiries? Explore SEO, Google Ads and project portfolio strategies for general contractors across the U.S.',
		'remodeling-marketing' => 'Remodeling marketing agency for kitchens, bathrooms and whole-home projects. SEO, Google Ads and portfolios built around consultation requests. Free audit.',
		'garage-door-marketing' => 'See how Contractor Build tracks repair calls, installation estimates and sold jobs for garage door companies. Request a free SEO and PPC review.',
		'landscaping-marketing' => 'Landscaping marketing for maintenance and design-build companies. Connect local SEO, advertising and quote requests to your service area.',
		'painting-marketing' => 'Painting contractor marketing for residential and commercial projects. Improve search visibility, project proof and estimate requests.',
		'pest-control-marketing' => 'Pest control marketing for urgent treatments and recurring plans. Build local search, Google Ads and lead follow-up around qualified customers.',
		'moving-company-marketing' => 'Moving company marketing agency for SEO, PPC, eligible LSA and websites. Reach local and long-distance customers. Request your free marketing audit.',
		'restoration-marketing' => 'Restoration company marketing for water, fire and damage services. Connect local search, urgent calls and qualified lead tracking.',
		'concrete-marketing' => 'Concrete contractor marketing for driveways, patios, foundations and commercial work. Build SEO, Google Ads and qualified estimate requests.',
		'flooring-marketing' => 'Flooring contractor marketing for installation and renovation businesses. Connect service pages, local search and in-home estimate requests.',
		'fencing-marketing' => 'Fence company marketing for residential and commercial installation. Improve local search, project proof and qualified estimate requests.',
		'pool-company-marketing' => 'Grow a weekly pool route or book more design consultations. See how we plan local SEO and Google Ads for pool builders, remodelers and service companies.',
		'cleaning-company-marketing' => 'Cleaning company marketing for residential and commercial services. Build local search, quote requests and recurring customer acquisition.',
		'solar-contractor-marketing' => 'Solar marketing agency connecting local SEO, Google Ads and website content to qualified consultations. Build a plan for your installation markets. Free audit.',
	);
	$out = array();
	foreach ( $items as $slug => $item ) {
		$out[ $slug ] = array( 'title' => $item[0], 'tagline' => $item[1], 'seo_title' => $item[0] . ' | Contractor Build', 'meta' => $descriptions[ $slug ] ?? $item[1], 'challenges' => $item[2], 'strategy' => $item[3] );
	}
	$out['garage-door-marketing']['seo_title'] = 'Garage Door Company Marketing | PPC, SEO & Repair Leads';
	$out['pool-company-marketing']['seo_title'] = 'Pool Company Marketing | Pool Builders & Service Routes';
	$out['locksmith-marketing']['seo_title'] = 'Locksmith Marketing Agency | Local SEO, Google Ads & Calls';
	$out['cleaning-company-marketing']['seo_title'] = 'Cleaning Company Marketing | Recurring Clients & Office Bids';
	$out['concrete-marketing']['seo_title'] = 'Concrete Contractor Marketing | Driveway Leads & PPC';
	$out['restoration-marketing']['seo_title'] = 'Restoration Company Marketing | Water Damage & Rebuilds';
	$out['pest-control-marketing']['seo_title'] = 'Pest Control Marketing | Inspection Leads & Recurring Plans';
	$out['moving-company-marketing']['seo_title'] = 'Moving Company Marketing Agency | SEO, Ads & Leads';
	$out['roofing-marketing']['seo_title'] = 'Roofing Contractor Marketing | SEO, Ads & Roofing Leads';
	$out['hvac-marketing']['seo_title'] = 'HVAC Marketing Agency | SEO, PPC & Lead Generation';
	$out['plumber-marketing']['seo_title'] = 'Plumbing Marketing Services | SEO, PPC & Leads';
	$out['solar-contractor-marketing']['seo_title'] = 'Solar Marketing Agency | SEO & Digital Advertising';
	$out['remodeling-marketing']['seo_title'] = 'Remodeling Marketing Agency | SEO & Google Ads';
	$out['general-contractor-marketing']['seo_title'] = 'General Contractor Marketing for Remodels & Commercial Projects';
	$out['law-firm-marketing'] = array(
		'title'      => 'Law Firm Marketing',
		'tagline'    => 'See which practice areas bring in suitable inquiries, which callers book a consultation and where potential clients drop out.',
		'seo_title'  => 'Law Firm Marketing Agency | SEO, Ads & Consultation Tracking',
		'meta'       => 'Compare local SEO, paid search and intake improvements for your law firm. See how to track consultations by practice area and request a free marketing review.',
		'challenges' => array( 'Inquiries outside the firm’s practice areas', 'Missed calls and unfilled consultation slots' ),
		'strategy'   => array( 'Match search campaigns to practice areas', 'Track consultations booked and attended' ),
		'body'       => cbg_law_firm_marketing_content(),
	);
	$out['accounting-firm-marketing'] = array(
		'title'      => 'Accounting & CPA Firm Marketing',
		'tagline'    => 'Fill open tax appointments and find businesses that need monthly bookkeeping. Give each service its own path from search to a signed engagement.',
		'seo_title'  => 'Accounting & CPA Firm Marketing Agency | Contractor Build',
		'meta'       => 'Choose SEO, paid search or intake improvements for your accounting firm. Plan around tax season capacity and measure new monthly bookkeeping engagements.',
		'challenges' => array( 'Tax inquiries after intake closes', 'One-time cleanup requests for a monthly service' ),
		'strategy'   => array( 'Plan around staff capacity', 'Measure recurring engagements separately' ),
		'body'       => cbg_accounting_firm_marketing_content(),
	);
	return $out;
}

/** Editorial details for each service, indexed by its existing title. */
function cbg_service_focus( $title ) {
    $topics = array(
        'Google Ads for Contractors' => array(
            'opening' => 'Google Ads management for contractors',
            'process' => 'How we separate emergency calls from planned estimates',
            'example' => 'When should a remodeler exclude a search term?',
            'faq_title' => 'Questions about Google Ads management for contractors',
            'questions' => array(
                array( 'What should I keep when switching PPC agencies?', 'Keep access to your account and conversion history. Check which calls and forms count as leads, and review existing exclusions before replacing a campaign that has booked work.' ),
                array( 'How do I compare the cost of a booked estimate across services?', 'For each service, divide its ad spend by the estimates booked from those ads in the same period. For example, $900 in ad spend for six booked estimates is $150 per estimate. Show management fees separately and check how many estimates turn into signed jobs.' ),
            ),
        ),
    );
    return $topics[ $title ] ?? array();
}

function cbg_render_service_content( $data ) {
    $topic = cbg_service_focus( $data['title'] );
	if ( isset( $data['body'] ) ) {
		return $data['body'];
	}
	$faq = array(
		array( 'How quickly should this work produce results?', 'Timing depends on the starting point, market, channel, budget, and sales process. We set leading indicators and review qualified opportunities rather than promising a fixed result.' ),
		array( 'How will performance be measured?', 'Measurement is agreed before launch and can include qualified calls, forms, appointments, estimates, pipeline value, and sold work when CRM data is available.' ),
		array( 'Can this work with our existing website and systems?', 'Often, yes. We audit what is already useful, identify integration constraints, and recommend replacement only when the evidence supports it.' ),
	);
    if ( $topic ) {
        $faq = $topic['questions'];
    }
	$service_details = array(
		'Contractor Website Design' => array(
			'heading' => 'Website design for contractors with an existing site',
			'intro' => 'Before replacing a site, we match the pages that already bring calls to the proposed navigation. A bookmarked estimate link should still reach the estimate form after launch. We test that journey on a phone and check any changed addresses for redirects.',
			'question' => 'What should I get with a website proposal?',
			'answer' => 'Ask for a page list, a plan for keeping the URLs that already rank, and a list of what you can edit after launch. Compare the proposed <a href="/services/landing-page-design/">campaign landing pages</a> with the permanent service pages so you know which work is included.',
		),
		'Analytics & Lead Tracking' => array(
			'heading' => 'What should a contractor marketing dashboard show?',
			'intro' => 'Start with one row per service and show inquiries, qualified opportunities, bookings and completed jobs. If the dashboard shows 18 form submissions but the office received 12 requests, check for duplicate events and delivery failures before reporting a close rate.',
			'question' => 'Why do Google Analytics and my job calendar disagree?',
			'answer' => 'A tap on a phone number can be recorded even if nobody answers. We compare <a href="/services/call-tracking/">answered calls</a> and confirmed submissions with the office log, then match each job to its original inquiry date.',
		),
		'Contractor CRM Integration' => array(
			'heading' => 'Where should a new estimate request go?',
			'intro' => 'A customer fills out a form on Saturday and calls on Monday. We test whether the dispatcher sees the original project and source before creating a second record. The estimator should inherit the notes and a due date for the next step.',
			'question' => 'What happens if a lead fails to sync?',
			'answer' => 'We test a rejected entry with sample data, identify who gets the alert and check that a retry creates just one record. Then we compare delivered requests with the <a href="/services/analytics-tracking/">marketing dashboard</a>.',
		),
		'Contractor Lead Generation' => array(
			'heading' => 'Which contractor leads are worth pursuing?',
			'intro' => 'Start with the last ten inquiries that went nowhere. Set aside duplicate calls, mark requests outside your coverage and count how many qualified prospects never got a callback. Each group calls for a different fix.',
			'question' => 'Should we buy more leads or improve follow-up?',
			'answer' => 'If qualified requests sit unassigned, check response times and <a href="/services/crm-integration/">lead routing</a> first. If crews have openings and most callers are outside your territory, compare the towns in your ads with completed jobs before expanding.',
		),
		'Google Business Profile Optimization' => array(
			'heading' => 'Google Business Profile optimization for contractors',
			'intro' => 'A homeowner may see different opening hours on Maps and on your emergency repair page. We check the listing, the linked page and the phone greeting together so customers know when a dispatcher can answer.',
			'question' => 'What should I check if Maps calls fall?',
			'answer' => 'Compare profile calls and website visits for the same weekdays. Check where the website link lands, test the public number and look at changes in the services customers searched for. Our <a href="/services/local-seo/">local SEO review</a> also covers the pages that appear below the map.',
		),
		'Google Local Services Ads' => array(
			'question' => 'Can a home builder or concrete contractor use Local Services Ads?',
			'answer' => 'Check the exact service category and location before planning a campaign. A request for a cracked walkway and an invitation to bid on a new subdivision need different estimating teams. If the available category misses the work you want, compare <a href="/services/google-ads/">Google Search campaigns</a> for those project terms.',
		),
		'Google Ads for Contractors' => array(
			'question' => 'What should a contractor Google Ads agency show each month?',
			'answer' => 'Ask for a breakdown by service showing spend, qualified inquiries and bookings. If your office records the reason for a lost job, include that too. A customer who needed a weekend appointment tells you something different from someone calling about a job opening.',
		),
	);
	$detail = $service_details[ $data['title'] ] ?? array();
	$service_headings = array(
		'Google Local Services Ads' => 'Why Local Services Ads leads go unbooked',
		'Google Ads for Contractors' => 'Where contractor Google Ads budgets get wasted',
	);
	if ( isset( $detail['heading'] ) ) {
		$html = '<h2>' . esc_html( $detail['heading'] ) . '</h2><p>' . esc_html( $detail['intro'] ) . '</p>';
	} elseif ( $topic && ! isset( $service_headings[ $data['title'] ] ) ) {
        $html = '<h2>' . esc_html( $topic['opening'] ) . '</h2>';
    } elseif ( isset( $service_headings[ $data['title'] ] ) ) {
		$html = '<h2>' . esc_html( $service_headings[ $data['title'] ] ) . '</h2>';
	} else {
		$html = '<h2>What this service solves</h2><p>' . esc_html( $data['tagline'] ) . ' Contractor Build approaches the work as part of the complete customer-acquisition system, so the message, traffic source, conversion experience, tracking, and follow-up support the same business goal.</p>';
	}
	$html .= cbg_html_list( $data['problems'] );
	if ( $data['title'] === 'Google Local Services Ads' ) {
		$html .= '<p><a href="/free-marketing-audit/">Request a free Local Services Ads audit</a>. Tell us your trade, the ZIP codes you cover and the jobs you want to book. Leave customer details out.</p>';
	}
    if ( $data['title'] === 'Google Ads for Contractors' ) {
        $html = <<<'HTML'
<h2>What we check each week in your Google Ads account</h2>
<p>If your phone rang 20 times last week, how many callers wanted work your crew could take? We review the searches you paid for, where the ads sent people and which inquiries turned into booked work. When calls go unanswered after hours, we check the ad schedule against dispatch coverage before recommending a larger budget.</p>
<p>With our <a href="/google-ads-free-trial/">30-day Google Ads management trial</a>, we waive the management fee. You pay Google directly for advertising. Before the trial, we agree on the scope, budget, start date and any separate setup charges, and we quote the ongoing monthly fee. Paid management begins only if you opt in.</p>
HTML
        . $html;
    }
	$html .= '<h2>What is included</h2>' . cbg_html_list( $data['included'] );
	$html .= '<h2>' . esc_html( $topic['process'] ?? 'Our contractor-first process' ) . '</h2><p>' . esc_html( $data['process'] ) . '</p>';
	$html .= '<h2>' . esc_html( $topic['example'] ?? 'How this looks in practice' ) . '</h2><p>' . esc_html( $topic['story'] ?? $data['example'] ) . '</p>';
	// Buyer-specific decision content for priority organic landing pages.
	$buyer_sections = array(
		'Google Ads for Contractors' => array( array( 'How much should a contractor spend on Google Ads?', 'Work backward from what a completed job can support. Suppose a job leaves $500 after labor and materials, and you want to keep $300 after advertising. That leaves $200 in ad spend per booked job. If one in four qualified inquiries books, your target is $50 per qualified inquiry. Use your own margins and close rate, and account for cancellations and management fees when judging profitability.' ), array( 'How we evaluate lead quality', 'We distinguish qualified calls and estimate requests from wrong numbers, job seekers, spam and missed calls. We review search terms, location targeting, device experience and lead outcomes before expanding a campaign. You retain ownership of your ad account and pay Google directly.' ) ),
	);
	foreach ( $buyer_sections[ $data['title'] ] ?? array() as $row ) {
		$html .= '<h2>' . esc_html( $row[0] ) . '</h2><p>' . esc_html( $row[1] ) . '</p>';
	}
	if ( in_array( $data['title'], array( 'Google Ads for Contractors', 'Contractor Lead Generation' ), true ) ) {
		$html .= '<h2>Plan your marketing investment</h2><p>Use our <a href="' . esc_url( home_url( '/contractor-marketing-budget/' ) ) . '">contractor marketing budget and lead cost guide</a> to estimate your affordable acquisition cost from job margins and close rates.</p>';
	}
	if ( in_array( $data['title'], array( 'Google Local Services Ads', 'Google Ads for Contractors' ), true ) ) {
		$html .= '<p>Choosing your first campaign? <a href="/local-services-ads-vs-google-search-ads/">Compare Local Services Ads and Google Search Ads for contractors</a> and <a href="/contractor-marketing-budget/#lead-cost-calculator">calculate your maximum cost per qualified lead</a>.</p>';
	}
	if ( $data['title'] === 'Google Local Services Ads' ) {
		$html .= '<p><a href="/results/#tx-lock-key">TX Lock &amp; Key recorded 289 Local Services Ads leads in 30 days</a>. In a separate 30-day period, <a href="/results/#indy-lock-keys">Indy Lock &amp; Keys recorded 345 leads</a>.</p>';
	}
	if ( $data['title'] === 'Google Business Profile Optimization' ) {
		$html .= '<p><a href="/contractor-google-business-profile-home-address/">Should a contractor show a home address on Google?</a> See how the rules apply to a dispatch office, warehouse and showroom.</p>';
	}
	if ( $detail ) {
		$html .= '<h2>' . esc_html( $detail['question'] ) . '</h2><p>' . $detail['answer'] . '</p>';
	}
	$html .= cbg_commercial_service_content( $data['title'] );
	$html .= cbg_specialized_service_links( $data['title'] );
	$html .= '<h2>Related growth capabilities</h2><p>';
	$library = cbg_service_library();
	foreach ( $data['related'] as $slug ) { if ( isset( $library[ $slug ] ) ) { $html .= '<a href="' . esc_url( home_url( '/services/' . $slug . '/' ) ) . '">' . esc_html( $library[ $slug ]['title'] ) . '</a> · '; } }
	$html .= '<a href="' . esc_url( home_url( '/free-marketing-audit/' ) ) . '">Request a free marketing audit</a></p><h2>' . esc_html( $topic['faq_title'] ?? 'Frequently asked questions' ) . '</h2>';
	foreach ( $faq as $row ) { $html .= '<h3>' . esc_html( $row[0] ) . '</h3><p>' . esc_html( $row[1] ) . '</p>'; }
	return $html;
}

function cbg_law_firm_marketing_content() {
	return <<<'HTML'
<div style="--signal-dark:#b62e10">
<h2>Do you need more calls or more consultations?</h2>
<p>Think about the last ten people who contacted your firm. How many wanted a service you offer, reached someone on your team and made it onto an attorney’s calendar? The first point where you lose people tells us where to start.</p>
<p>Contractor Build helps law firms choose between improving local visibility, running practice-specific search campaigns and fixing gaps in intake. <a href="#firm-review">Request a free law firm marketing review</a> for one practice area and one market.</p>

<h2>Where to spend your next marketing dollar</h2>
<div class="article-table-wrap" role="region" aria-label="Law firm marketing priorities" tabindex="0">
<table class="service-comparison">
<caption>Choose a starting point by what your intake team sees</caption>
<thead><tr><th scope="col">What you see</th><th scope="col">What we would check first</th></tr></thead>
<tbody>
<tr><th scope="row">Referrals fill the calendar, but few new people find you online</th><td>Compare local search visibility for each office and practice area. Check that the firm’s listings lead to the right location and contact details.</td></tr>
<tr><th scope="row">Paid clicks bring calls for work you decline</th><td>Compare the search terms with the services the firm accepts. Narrow the ad and its destination before increasing spend.</td></tr>
<tr><th scope="row">Suitable callers rarely book</th><td>Review unanswered calls, callback times and the next available consultation. Check whether staff can offer a time during the first conversation.</td></tr>
<tr><th scope="row">People book but rarely attend</th><td>Check how the firm confirms the appointment, explains any fee and gives people a way to reschedule.</td></tr>
</tbody></table></div>

<h2>Give each practice area a clear next step</h2>
<p>Imagine a firm that handles estate planning and small business contracts. An owner looking for a contract review clicks an ad and lands on a page about wills. Adding more keywords to that campaign leaves the visitor with the same problem.</p>
<p>We would send that visitor to a business contracts page that explains which services the firm offers, who handles the first call and how to request a meeting. The estate planning page could explain whether an introductory meeting is available by video, how long to set aside and how the firm communicates fees. The firm approves the details before they go live.</p>
<ul>
<li><strong>Local SEO.</strong> We check which practice pages appear for searches in the places you serve. If two offices share the same intake team, we make the office choice and callback process clear. See our <a href="/services/local-seo/">local search approach</a>.</li>
<li><strong>Paid search.</strong> We separate practice areas when they have different intake criteria or consultation capacity. We review the search terms, geography and <a href="/services/landing-page-design/">landing page</a> together.</li>
<li><strong>Intake and follow-up.</strong> We map the path from a first call or form to a scheduled meeting. We use <a href="/services/crm-integration/">CRM stages</a> to distinguish a repeat contact, a booking, a cancellation and an attended consultation.</li>
</ul>

<h2>What a cheaper inquiry can hide</h2>
<p>In this hypothetical example, two campaigns each spend $1,200 on ads over the same period. The firm counts each new inquiry once and follows both groups through their appointments.</p>
<div class="article-table-wrap" role="region" aria-label="Illustrative cost comparison" tabindex="0">
<table class="service-comparison">
<caption>Example only. These figures are not client results or benchmarks.</caption>
<thead><tr><th scope="col">Measure</th><th scope="col">Campaign A</th><th scope="col">Campaign B</th></tr></thead>
<tbody>
<tr><th scope="row">New inquiries</th><td>24</td><td>15</td></tr>
<tr><th scope="row">Ad cost per inquiry</th><td>$50</td><td>$80</td></tr>
<tr><th scope="row">Consultations booked</th><td>8</td><td>10</td></tr>
<tr><th scope="row">Consultations attended</th><td>4</td><td>8</td></tr>
<tr><th scope="row">Ad cost per attended consultation</th><td>$300</td><td>$150</td></tr>
</tbody></table></div>
<p>Campaign A buys the cheaper inquiry. Campaign B brings twice as many people to a meeting for the same spend. Before moving budget, we would check which inquiries fit the practice and why four of A’s eight bookings fell through. This calculation covers ad spend only. It tells us nothing about signed engagements or profit.</p>

<h2>What to ask a law firm marketing agency</h2>
<p>Ask to see how the agency would report a caller who submits a form, calls twice and attends one consultation. A useful report shows one inquiry and one attended consultation. Ask who owns the accounts, what the management fee covers and how the agency will separate media spend from fees.</p>
<p>For the first review, choose a practice area where you have room for more appointments. We’ll look at the public page, the contact options and how you measure inquiries. We’ll recommend a first change and a way to check whether it helped.</p>

<h2 id="firm-review" tabindex="-1" style="scroll-margin-top:110px">Request a free marketing review</h2>
<p id="firm-privacy">For law firms seeking marketing services. Use business contact information only. Please keep client names, case details and confidential documents out of this form.</p>
<form class="lead-form" action="https://formspree.io/f/xoevbrbv" method="POST" data-cb-form="law-firm-marketing" aria-labelledby="firm-review" aria-describedby="firm-privacy">
<input type="hidden" name="subject" value="Marketing review request | Law firm">
<input type="hidden" name="industry" value="law-firm">
<div><label for="firm-name">Firm name (required)</label><input id="firm-name" name="company" autocomplete="organization" required></div>
<div><label for="firm-contact">Your name (required)</label><input id="firm-contact" name="name" autocomplete="name" required></div>
<div><label for="firm-email">Work email (required)</label><input id="firm-email" name="email" type="email" autocomplete="email" required></div>
<div><label for="firm-phone">Phone (optional)</label><input id="firm-phone" name="phone" type="tel" autocomplete="tel"></div>
<div><label for="firm-site">Firm website (optional)</label><input id="firm-site" name="website" type="url" autocomplete="url" placeholder="https://example.com"></div>
<div><label for="firm-area">Priority practice area (optional)</label><input id="firm-area" name="primary_service" placeholder="Business contracts" maxlength="80"></div>
<p class="consent field--full">By submitting, you agree that Contractor Build may contact you about your marketing request by email or phone. <a href="/privacy-policy/">Privacy policy</a></p>
<div class="field--full"><button class="btn btn--dark" type="submit">Request my free review</button></div>
</form>
</div>
HTML;
}

function cbg_accounting_firm_marketing_content() {
	return <<<'HTML'
<div style="--signal-dark:#b62e10">
<h2>Which clients can your team take on this month?</h2>
<p>Your tax preparers may be turning people away while your bookkeeping team has room for three new businesses. A campaign that sends everyone to the same “Contact an accountant” form leaves the front desk sorting out that mismatch.</p>
<p>Contractor Build helps accounting firms decide which services to promote, build separate paths for each kind of inquiry and measure the work the firm accepts. <a href="#firm-review">Request a free accounting firm marketing review</a> for the service you want to grow.</p>

<h2>Two searches that deserve different answers</h2>
<h3>“Tax preparer accepting new clients near me”</h3>
<p>The visitor needs to know whether you have room this season. We would put your current availability, office or remote options and types of clients you accept above the appointment button. Existing clients get a separate route to your team so a request for a portal link stays out of the new business count.</p>
<p>Before launching a seasonal campaign, choose who updates availability and when to stop taking requests. When the calendar fills, close the appointment offer and review any ads still sending people there. Offer a waitlist only if someone will manage it.</p>
<h3>“Monthly bookkeeping for a construction company”</h3>
<p>A builder might need a one-time cleanup, ongoing support or both. We would show what your monthly package includes, when onboarding can start and whether you take on catch-up work. A short fit call can establish the scope before your team prepares a proposal.</p>
<p>One useful intake question is “After the backlog is cleared, who will handle next month’s books?” If the owner plans to take over, record a cleanup inquiry. If the owner wants ongoing help, track the monthly proposal through signing and the first month of service.</p>

<h2>Choose what to hire an agency for</h2>
<ul>
<li><strong>Open appointments and little visibility.</strong> Start with a <a href="/services/local-seo/">local search review</a> of office listings, service descriptions and contact routes. For a short opening, ask for a <a href="/services/google-ads/">paid search plan</a> with a service area, spending limit and stop date.</li>
<li><strong>Plenty of visits but the wrong inquiries.</strong> Ask for a search term review and a <a href="/services/landing-page-design/">service landing page</a> that makes exclusions clear. For example, a monthly bookkeeping offer should say whether standalone cleanup is available.</li>
<li><strong>Proposals go quiet.</strong> Start with <a href="/services/crm-integration/">inquiry tracking and follow-up</a>. Give every proposal an owner, a next contact date and a recorded outcome before buying more traffic.</li>
</ul>

<h2>Work backward from available onboarding slots</h2>
<p>Use your own numbers from a group of prospects whose proposals have been decided. Here is a hypothetical monthly bookkeeping example, unrelated to any client results.</p>
<div class="article-table-wrap" role="region" aria-label="Bookkeeping capacity example" tabindex="0">
<table class="service-comparison">
<caption>Planning for three new monthly clients</caption>
<thead><tr><th scope="col">Stage</th><th scope="col">Assumption</th><th scope="col" style="white-space:nowrap">Count</th></tr></thead>
<tbody>
<tr><th scope="row">New engagements</th><td>Open slots</td><td>3</td></tr>
<tr><th scope="row">Proposals</th><td>Half sign</td><td>6</td></tr>
<tr><th scope="row">Fit calls held</th><td>Half reach proposal</td><td>12</td></tr>
<tr><th scope="row">New inquiries</th><td>Six in ten attend a call</td><td>20</td></tr>
</tbody></table></div>
<p>Divide three slots by 0.5, then by 0.5 again and finally by 0.6. That gives a planning estimate of 20 inquiries. If referrals already cover six of the twelve fit calls, the remaining six calls would take about ten additional inquiries at the same attendance rate. Check that assumption separately for paid traffic.</p>

<h2>What to ask for in a monthly report</h2>
<p>For tax season, compare new clients accepted and appointments still open at the same point in each season. For bookkeeping, follow each month’s inquiries through proposals, signed monthly agreements and onboarding. Keep pending proposals visible. Count a business that buys both cleanup and ongoing work once as a new client, with two services recorded.</p>
<p>Ask the agency to separate its fee, ad spend and website costs. Have it show how a partner referral that later visits through an ad appears in the report. Your team should be able to see both contacts without counting two new clients.</p>

<h2 id="firm-review" tabindex="-1" style="scroll-margin-top:110px">Request a free marketing review</h2>
<p>Tell us which service has room for new clients. We’ll review the public page and the route to an appointment, then recommend a first change and a measure to track.</p>
<p id="firm-privacy">For firms seeking marketing help. Use business contact details only. Leave out client names, tax documents, account numbers and financial records.</p>
<form class="lead-form" action="https://formspree.io/f/xoevbrbv" method="POST" data-cb-form="accounting-firm-marketing" aria-labelledby="firm-review" aria-describedby="firm-privacy">
<input type="hidden" name="subject" value="Marketing review request | Accounting firm">
<input type="hidden" name="industry" value="accounting-firm">
<div><label for="firm-name">Firm name (required)</label><input id="firm-name" name="company" autocomplete="organization" required></div>
<div><label for="firm-contact">Your name (required)</label><input id="firm-contact" name="name" autocomplete="name" required></div>
<div><label for="firm-email">Work email (required)</label><input id="firm-email" name="email" type="email" autocomplete="email" required></div>
<div><label for="firm-phone">Phone (optional)</label><input id="firm-phone" name="phone" type="tel" autocomplete="tel"></div>
<div><label for="firm-site">Firm website (optional)</label><input id="firm-site" name="website" type="url" autocomplete="url" placeholder="https://example.com"></div>
<div><label for="firm-area">Service to promote (optional)</label><input id="firm-area" name="primary_service" placeholder="Monthly bookkeeping" maxlength="80"></div>
<p class="consent field--full">By submitting, you agree that Contractor Build may contact you about your marketing request by email or phone. <a href="/privacy-policy/">Privacy policy</a></p>
<div class="field--full"><button class="btn btn--dark" type="submit">Request my free review</button></div>
</form>
</div>
HTML;
}

function cbg_render_industry_content( $data ) {
	if ( isset( $data['body'] ) ) {
		return $data['body'];
	}
    $industry = array('Moving Company Marketing' => 'moving-company', 'Roofing Marketing' => 'roofing')[$data['title']] ?? '';
    return cbg_industry_service_links($industry) . cbg_render_industry_content_body($data);
}

function cbg_render_industry_content_body( $data ) {
	$lead_topics = array(
		'Locksmith Marketing' => array( 'locksmith leads', 'Give someone locked out of a vehicle a tap-to-call number and a clear dispatch area. For replacement key inquiries, ask for the year, make and model so your team can check coverage before quoting.' ),
		'Plumber Marketing' => array( 'plumbing leads', 'A homeowner with a burst pipe needs to know whether you can dispatch today. A homeowner replacing a water heater can send a photo and request an estimate. Give each service its own search landing page and track which inquiries become booked jobs.' ),
		'HVAC Marketing' => array( 'HVAC leads', 'Separate no-cooling calls from system replacement estimates. Show dispatch hours on the repair page and explain the in-home estimate process on the installation page, so you can see which searches fill each crew’s schedule.' ),
		'Roofing Marketing' => array( 'roofing leads', 'Build separate pages for roof leak repairs and full replacements. Show a completed project with its roof material and scope, then let homeowners request an inspection for the same type of work.' ),
		'Electrician Marketing' => array( 'electrician leads', 'Use one page for urgent troubleshooting and another for quoted installations such as panels or EV chargers. Ask installation prospects for their ZIP code and a panel photo before scheduling a visit.' ),
		'General Contractor Marketing' => array( 'general contractor leads', 'Show the scope and location of a completed project that matches the work you want to bid. On the estimate form, ask which plans are ready and when the owner wants to start so your estimator can prioritize the right site visits.' ),
		'Garage Door Company Marketing' => array( 'garage door leads', 'A stuck door calls for a repair number and clear service hours. For door replacements, show installed styles and ask for the opening size and a photo before setting an estimate.' ),
		'Landscaping Marketing' => array( 'landscaping leads', 'Show the neighborhoods on your maintenance routes so nearby property owners can request recurring service. Give design-build prospects a separate portfolio with project scope and a consultation form.' ),
		'Painting Contractor Marketing' => array( 'painting leads', 'Use finished interiors, exteriors and cabinets to show the jobs you want more of. Ask for room count or exterior photos so your estimator can qualify the scope before driving out.' ),
		'Pest Control Marketing' => array( 'pest control leads', 'Build pages around the pests your technicians treat locally. Let a homeowner request a one-time inspection or ask about recurring service, and track those inquiries separately.' ),
		'Moving Company Marketing' => array( 'moving leads', 'Ask for the move date, origin and destination ZIP codes on your quote page. Use separate pages for local and long-distance moves so dispatch can match each inquiry to truck availability.' ),
		'Restoration Company Marketing' => array( 'restoration leads', 'Make the emergency number easy to find on water damage pages and state when a crew can respond. Use a separate estimate form for reconstruction projects where the owner already has a scope of work.' ),
		'Concrete Contractor Marketing' => array( 'concrete leads', 'Show completed driveways, patios or slabs with their dimensions and finish. Ask for approximate square footage and site access when a property owner requests a concrete estimate.' ),
		'Flooring Contractor Marketing' => array( 'flooring leads', 'Organize installation pages by the materials your crew actually installs. Ask about room size, existing flooring and removal needs when a customer requests an in-home measurement.' ),
		'Fencing Company Marketing' => array( 'fencing leads', 'Show local installations by material and give buyers a way to send approximate linear footage, gate count and property photos. Those details help your estimator qualify fence installation leads before a site visit.' ),
		'Pool Company Marketing' => array( 'pool service leads', 'List the ZIP codes on your weekly cleaning route and explain what a service visit includes. Give pool construction and renovation prospects their own project gallery and estimate request.' ),
		'Cleaning Company Marketing' => array( 'cleaning leads', 'Separate recurring house cleaning from move-out cleans and commercial contracts. Ask about property size, cleaning frequency and ZIP code so you can match inquiries to open routes.' ),
		'Solar Contractor Marketing' => array( 'solar leads', 'Use installation examples that fit the property types and utility territories you serve. Ask interested homeowners about roof condition and electricity usage before scheduling a consultation.' ),
		'Remodeling Marketing' => array( 'remodeling leads', 'Show a kitchen or bathroom project from the original layout through the finished room. Ask homeowners which rooms they plan to change, their budget range and their target start date before booking a design visit.' ),
	);
	$lead_section = '';
	if ( isset( $lead_topics[ $data['title'] ] ) ) {
		list( $phrase, $copy ) = $lead_topics[ $data['title'] ];
		$lead_section = '<h2>How to get ' . esc_html( $phrase ) . '</h2><p>' . esc_html( $copy ) . '</p>';
	}
	if ( 'Cleaning Company Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Turn a first cleaning into a recurring booking</h2>
<p>A move-out clean has a departure date. A family looking for a cleaner every other Friday needs to know what comes with the first visit and what the next visit will cost. We separate the two requests on your website so the office can ask for a deadline or a preferred schedule as appropriate.</p>
<h3>Which neighborhoods can take another regular client?</h3>
<p>Look at the gap between two Thursday stops. If a new appointment would fill the gap without adding a long drive, start there. Our <a href="/services/local-seo/">local search work</a> highlights the services your crew actually provides in that area.</p>
<h2>Marketing commercial cleaning contracts</h2>
<p>Give a facility manager a way to request a walkthrough. Ask for floor area, building use, cleaning frequency and access hours. Track walkthroughs and signed agreements separately from residential bookings so a large office bid remains visible while the buyer reviews it.</p>
<p><a href="/free-marketing-audit/">Request a cleaning marketing audit</a> with the weekdays you want to fill or the type of building you want to bid.</p>
HTML;
	}
	if ( 'Concrete Contractor Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Concrete contractor PPC management for profitable estimates</h2>
<p>A search for concrete delivery can come from someone who already has a crew. If you only take installed jobs, show that in the ad and review delivery-only searches separately. A driveway replacement page should answer whether you remove the old slab, handle access constraints and arrange a site visit.</p>
<h3>What should a homeowner send for a driveway quote?</h3>
<p>Ask for approximate dimensions, the town and whether there is existing concrete to remove. Make a photo optional. On a <a href="/services/landing-page-design/">dedicated estimate page</a>, explain what the estimator will confirm on site before providing a price.</p>
<h2>Which leads are worth a site visit?</h2>
<p>Compare travel time, minimum project size and crew availability before sending an estimator. Track residential visits through accepted proposals. For commercial foundations, give the general contractor a way to share bid dates and get plans to the right estimator.</p>
<p><a href="/free-marketing-audit/">Request a concrete marketing review</a> with the type of pour and service radius you want to prioritize.</p>
HTML;
	}
	if ( 'Restoration Company Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Build a restoration marketing plan around response time</h2>
<p>For an active water loss, make the staffed phone number and response territory easy to find. Test the call path at shift change. If a caller reaches an answering service, confirm who receives the handoff and how the on-call manager knows a callback is due.</p>
<h3>Which calls become mitigation jobs?</h3>
<p>Compare new incidents with repeat calls about an existing loss. Record whether a crew was available, whether an inspection happened and whether work was authorized. Use <a href="/services/call-tracking/">call tracking</a> to identify the source while keeping customer details out of marketing reports.</p>
<h2>Show what happens after mitigation</h2>
<p>A property owner comparing reconstruction bids needs a different page. With permission, show what was affected, what the rebuild included and how the site was handed back. Track estimates separately so a rebuild on an existing loss is not counted as a second new customer.</p>
<p>Use our <a href="/restoration-company-content-marketing-plan/">four-week restoration content plan</a> or <a href="/free-marketing-audit/">request a review of your response and estimating pages</a>.</p>
HTML;
	}
	if ( 'Pest Control Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Marketing pest control inspections and ongoing service</h2>
<p>Someone hearing movement in an attic may have no idea which pest is involved. Let them describe what they noticed, their ZIP code and when they can meet an inspector. Requiring a pest name before they can send the form can lose a qualified request.</p>
<h3>What belongs on a recurring service page?</h3>
<p>Explain the visit schedule, the pests included and what happens if a customer reports another issue between visits. Link from each relevant treatment page to the plan details so a homeowner can compare a one-time visit with ongoing coverage.</p>
<h2>Which marketing channels bring customers who renew?</h2>
<p>Group new accounts by start month and source. Compare signed plans with completed first visits and later renewals. Keep warranty callbacks out of the new lead count. Our <a href="/services/crm-integration/">CRM setup</a> connects these events to the original inquiry.</p>
<p><a href="/free-marketing-audit/">Request a pest control marketing review</a> for the part of your route that has openings.</p>
HTML;
	}
	if ( 'Garage Door Company Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>PPC management for garage door companies</h2>
<p>When a homeowner searches for “garage door won’t close” at 7 p.m., can someone answer and offer a visit? We check your actual dispatch hours against the hours your repair ads run. If the evening team only takes messages, the page should explain when the customer can expect a callback.</p>
<h3>Which searches lead to the wrong calls?</h3>
<p>We review search terms with the person who answers the phone. A residential installer may want “replace double garage door” but have no crew for a warehouse loading dock. For a company that also services commercial overhead doors, we route the warehouse inquiry to the commercial estimator and track it separately.</p>
<h3>How much does a completed repair cost to acquire?</h3>
<p>Suppose a repair campaign costs $600 and generates 20 calls. If 12 callers book and 10 jobs are completed, that’s $30 per call, $50 per booking and $60 per completed repair. Compare the $60 with what the shop keeps after parts, labor and travel. These figures illustrate the calculation.</p>
<p>For installations, follow each estimate through the sale. An open quote can still become a job next month. Our <a href="/garage-door-ppc-repairs-vs-installations/">garage door PPC guide</a> shows how to compare repair calls with installation estimates.</p>
<h2>Local SEO for garage door repair and installation</h2>
<p>For a replacement project, we ask for an approved photo, the door style, the town and the reason the owner chose that model. A low-clearance garage, for example, gives a homeowner a useful reason to look at a similar installation and request a measurement.</p>
<p><a href="/free-marketing-audit/">Request a garage door marketing audit</a> and tell us whether you want more repair visits or installation estimates.</p>
HTML;
	}
	if ( 'Pool Company Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Pool company marketing for weekly service routes</h2>
<p>Say your Tuesday technician has two openings between existing stops. We start with the neighborhoods along that route. A new weekly account a few blocks away can be worth more to the business than a higher-priced account that adds an hour of driving.</p>
<p>We use your <a href="/services/local-seo/">local SEO pages</a> to explain visit frequency, what the service includes and how you handle chemicals. A new customer can check coverage and request a recurring visit. We track how many inquiries become active accounts and how many are still on the route after 90 days.</p>
<h2>Marketing for pool builders and renovation crews</h2>
<p>A family comparing pool designs needs to know what can fit in their yard. We build project descriptions around details you can document, such as access for equipment, the pool footprint and the owner’s choice of finish. For renovations, a before-and-after pair can show which parts of the pool the crew kept and which it replaced.</p>
<h3>What should a design consultation request include?</h3>
<p>Ask for the project location, new build or remodel, preferred start season and an approximate budget range. Give the homeowner a way to say they’re still deciding. Track the consultation, site visit, proposal and signed contract together so a spring sale gets credited to the inquiry that started it.</p>
<h3>What if the construction calendar is full?</h3>
<p>Show the next realistic design window. If the service team still has room, give maintenance customers a separate booking option and measure the cost of adding a weekly account independently of construction leads.</p>
<p><a href="/free-marketing-audit/">Request a pool marketing audit</a> with the neighborhoods or project types you want to add.</p>
HTML;
	}
	if ( 'Locksmith Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>What our locksmith marketing agency checks first</h2>
<p>Contractor Build’s founder co-owns TX Lock &amp; Key and Mi Lock Pros. When we review a call, we ask whether a technician who handles that job was available in the caller’s area.</p>
<p>Consider three calls that arrive during the same shift. Each tells us something different about your marketing.</p>
<ul>
<li><strong>A vehicle lockout outside your dispatch area.</strong> Compare the caller’s location with the towns listed on your <a href="/locksmith-seo/">local locksmith service pages</a> and the areas covered by your ads.</li>
<li><strong>A replacement key request your shop cannot take.</strong> Check whether your <a href="/locksmith-website-design/">locksmith website</a> promises broader vehicle coverage than the team offers. We review the wording alongside the search terms in your <a href="/google-ads-for-locksmiths/">locksmith PPC campaigns</a>.</li>
<li><strong>A property manager asking for a quote.</strong> Route the request to the person who schedules commercial work. Our <a href="/locksmith-content-for-property-managers/">property manager rekey guide</a> covers what to include on the website before the first call.</li>
</ul>
<h2>How we measure locksmith advertising results</h2>
<p>We compare <a href="/local-services-ads-for-locksmiths/">Local Services Ads inquiries</a> with dispatch records. If the same customer calls twice for an arrival update, those callbacks belong to the original job. We review missed calls separately so the team can see when phone coverage needs attention.</p>
<h3>What do the reported numbers mean?</h3>
<p><a href="/results/#tx-lock-key">TX Lock &amp; Key recorded 289 Local Services Ads leads</a> from November 2 through December 1, 2026. <a href="/results/#indy-lock-keys">Indy Lock &amp; Keys recorded 345</a> from November 3 through December 2, 2026. Both counts include every charge status. <a href="/results/#mi-lock-pros">Mi Lock Pros reported over 400 calls</a> in a separate 30-day period. Those figures measure inquiries. Completed jobs require a separate check against dispatch records.</p>
<p><a href="/free-marketing-audit/">Request a locksmith marketing audit</a> and tell us your coverage area, dispatch hours and the kind of work you want to book.</p>
HTML;
	}
	if ( 'General Contractor Marketing' === $data['title'] ) {
		return $lead_section . <<<'HTML'
<h2>Market the work you want to bid</h2>
<p>A homeowner planning a whole-house remodel wants to see how you handle budgets, occupied homes and changes during construction. A property manager comparing contractors for a tenant build-out needs to know which spaces you have finished, who coordinates permits and whether you can phase the work around tenants. Give each buyer a page that answers those questions before they call.</p>
<p>Looking for projects to bid? Learn <a href="/how-to-get-general-contractor-leads/">how to get general contractor leads</a> and qualify them before scheduling a site visit.</p><h2>Turn completed projects into local search pages</h2>
<p>Start with one project type and one market you actually serve. For a kitchen addition, show the original footprint, what the owner wanted to change, and how your crew handled the tie-in. Use approved job photos and include the city, scope and timeline when you can share them. Link that project from the relevant service page so a homeowner can go directly from an example to requesting a consultation.</p>
<p>See our <a href="/services/contractor-websites/">contractor website design service</a> for portfolio layouts and estimate forms, or explore <a href="/services/local-seo/">local SEO for contractors</a> for help reaching customers in your service area.</p>
<h2>Use Google Ads when you have room on the schedule</h2>
<p>If your estimating team has openings for commercial build-outs, send those searches to your commercial page. Ask for the project location, approximate square footage, intended use and target opening date. Give callers a way to share plans later. For residential projects, ask about scope, budget range and timing before you commit to a site visit.</p>
<h2>General contractor advertising for the right size project</h2>
<p>If your team takes whole-home renovations, show the scope of a completed remodel before the estimate form. Ask which rooms are involved and whether drawings are ready. When reviewing <a href="/services/google-ads/">paid search inquiries</a>, compare invitations to bid with projects that actually fit your minimum scope.</p>
<h2>Measure the cost of getting onto the right bid list</h2>
<p>Track each inquiry through a qualified consultation, estimate sent and contract signed. As an example, $1,200 in advertising that leads to six qualified site visits costs $200 per visit. If two of those projects sign, the advertising cost is $600 per signed project. For a longer sales cycle, update the original group of inquiries as decisions come in.</p>
<p>Explore our <a href="/results/">contractor marketing results and examples of work</a>. For a review of your own business, <a href="/free-marketing-audit/">request a free marketing audit</a> and tell us the project type and service area you want to grow.</p>
HTML;
	}

	if ( 'Moving Company Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>Moving company marketing built around booked moves</h2>
<p>Contractor Build is a moving company digital marketing agency serving businesses across the United States. We connect moving company SEO, Google Ads, eligible Local Services Ads, website design and quote follow-up around your loading areas, move types and available crews. Tell us which dates and services you want to fill.</p>
<h2>SEO for movers starts with the moves you sell</h2>
<p>We map each search group to a useful service page, improve titles and headings, and connect the page to coverage information, customer feedback and a quote request.</p>
<ul><li><strong>Local moving leads.</strong> Explain home sizes, minimum bookings, stairs, elevators, packing and furniture handling. Customer search examples include local movers, apartment movers and movers in your city.</li>
<li><strong>Long-distance moving leads.</strong> Explain accepted routes, the estimate process and delivery planning. Show the operating authority and scope your company actually holds.</li>
<li><strong>Commercial moving leads.</strong> Address office inventory, building access, downtime, scheduling and move coordination. Office relocation searches need that detail.</li>
<li><strong>Packing, labor-only and specialty moves.</strong> Cover the services you provide. Explain who supplies the truck and materials, the equipment you bring and how to get an estimate.</li></ul>
<h2>Local SEO and service areas for moving companies</h2>
<p>We review your Google Business Profile, business information and service coverage, then connect your website to the places your crews load from. A destination you deliver to occasionally does not automatically need a local-movers page. Prioritize origin markets where you consistently accept work and can provide useful examples.</p>
<p>A city page can explain apartment access arrangements, scheduling, a permitted project example and the services available there. Link coverage details to the relevant service and quote page. Our <a href="/service-area-pages-for-contractors/">service-area planning guide</a> explains how to choose markets. Google describes local ranking in terms of <a href="https://support.google.com/business/answer/7091">relevance, distance and prominence</a>.</p>
<h2>Moving company PPC: Google Ads and Local Services Ads</h2>
<p>We separate paid search by move type and review the searches spending your budget. Labor-only searches should reach a page that explains whether a truck is included. Review job-seeker, truck-rental and DIY searches before excluding irrelevant traffic.</p>
<p>Explore our <a href="/services/google-ads/">Google Ads management</a>. For <a href="/services/local-services-ads/">Local Services Ads management</a>, we check category, location and account eligibility before planning the available lead workflow. Advertising spend is paid separately to Google.</p>
<h3>What our advertising for moving companies includes</h3>
<p>We organize keywords and ads by the moves you accept, align each campaign with a relevant quote page, and review location settings, search terms and negative keywords. Moving company PPC management also includes checking call and form measurement, reviewing budget use and comparing qualified quote requests with booked moves when your records are available.</p>
<p>For example, a local apartment move campaign should explain minimum booking requirements and access questions. A commercial relocation campaign should explain inventory planning and scheduling. Each needs its own message and quote process.</p>
<h2>Moving company websites and quote follow-up</h2>
<p>Our <a href="/services/contractor-websites/">website design work</a> brings your crew, customer feedback, coverage and quote request together. Capture contact information, move date and origin and destination ZIP codes. Offer a callback for customers who need help describing inventory and access requirements.</p>
<p>Route requests to the person who checks truck availability. Track inquiry received, contacted, estimate sent, booked, completed and canceled. Link repeat calls and forms to the same move so a customer asking three questions does not appear as three new leads.</p>
<h2>Are quote requests filling the right move dates?</h2>
<p>Match each inquiry to the requested move date and route. A Friday request your fleet cannot serve and a Tuesday estimate that never got a callback need different fixes. Compare <a href="/moving-company-quote-form-fields/">the fields on your moving quote form</a> with what dispatch needs to check the calendar before promising a truck.</p>
<h2>What your moving company marketing plan includes</h2>
<ol><li>Audit search visibility, profiles, landing pages and inquiry delivery.</li><li>Map local, long-distance and commercial searches to their pages.</li><li>Improve priority pages, quote forms, internal links and tracking.</li><li>Manage the agreed advertising and local SEO work.</li><li>Review qualified quotes, booked moves and acquisition cost with your office.</li></ol>
<h2>Questions moving company owners ask</h2>
<h3>What should a moving company marketing agency include?</h3><p>A useful proposal identifies the services and markets being promoted, the website changes, campaign responsibilities, reporting and follow-up process. Our digital marketing services for moving companies connect these tasks around qualified quotes and booked moves. We agree on account access and ownership, management fees and separate advertising costs before work begins.</p>
<h3>Can you help generate our own moving leads?</h3><p>Yes. We build campaigns and website inquiry paths for your business. If you also buy marketplace leads, compare their cost and booking results separately.</p>
<h3>Should we start with SEO or Google Ads?</h3><p>Start with visibility, truck availability and budget. Paid search targets the work you can accept now. SEO strengthens service pages and local visibility over time. Your audit identifies the first priorities.</p>
<h3>How much does moving company marketing cost?</h3><p>The scope depends on services, markets, website condition and channels. Your proposal separates management, website work and ad spend so you can compare total cost with contribution from booked moves.</p>
<p>Contractor Build is led by a home-service provider. Explore <a href="/about/">our background</a> and <a href="/results/">published home-service results</a>, which identify each business and the evidence behind its figures.</p>
<p><a href="/free-marketing-audit/">Get a free moving company marketing audit</a>. Send your website, loading markets and the types of moves you want more of.</p>
HTML;
	}
	if ( 'Roofing Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>Roofing contractor marketing for the projects you want</h2>
<p>As a roofing marketing agency, Contractor Build helps U.S. roofing companies connect Google Ads, eligible Local Services Ads, local SEO, website content and estimate follow-up. We plan around repairs, replacements and commercial roofing, with distinct content and inquiry handling for each.</p>
<h2>Roofing lead generation for repairs and replacements</h2>
<p>A leak repair caller needs availability and a clear inspection process. A homeowner comparing replacements needs roof material options, project photos, installation scope and an estimate. We build those needs into your search campaigns, pages and follow-up.</p>
<ul><li><strong>Roof repair marketing.</strong> Explain the work you handle and where you dispatch. Match urgent searches to a staffed call route.</li><li><strong>Roof replacement marketing.</strong> Show real completed projects, roof systems and the steps from inspection to proposal.</li><li><strong>Storm inspection marketing.</strong> Publish accurate availability and inspection scope with approved local work examples.</li></ul>
<h2>Marketing for commercial roofing contractors</h2>
<p>Commercial buyers compare access, disruption, maintenance needs and project scope. We create content around the systems you install or repair, such as TPO, EPDM, modified bitumen or metal roofing. A building owner evaluating replacement needs different proof from a manager requesting a leak repair.</p>
<p>Commercial roof replacement marketing should let prospects share property location, approximate roof size, system type if known and timing. Route these inquiries to your estimator and track site visits, proposals and awarded projects through the decision cycle.</p>
<h2>Roofing SEO, Google Ads and Local Services Ads</h2>
<p>Our <a href="/roofing-seo/">roofing SEO services and keyword planning</a> cover service pages, local search, technical checks, project content and measurement. Google Ads campaigns focus on the work and markets you have capacity to serve. LSA planning starts with account and market eligibility.</p>
<p>Review our <a href="/services/google-ads/">Google Ads management offer</a>, <a href="/services/local-services-ads/">LSA management</a> and <a href="/services/local-seo/">local SEO services</a>. Your proposal specifies the work and separates management fees from advertising spend.</p>
<h3>Roofing advertising matched to inspection capacity</h3>
<p>We group roofing advertising by repairs, replacements and commercial work, write ads for each offer and direct visitors to the matching inspection or estimate page. Campaign reviews cover search terms, service areas, budget allocation and inquiry quality. Job-seeker and roofing-material searches need different treatment from homeowners seeking installation.</p>
<p>For roofing lead generation, count a request once and follow it through a qualified inspection, estimate and signed project. Buying more clicks does not tell your estimator which roofs are ready for a proposal. Use our <a href="/services/call-tracking/">call tracking service</a> to connect available call outcomes with the campaign that generated them.</p>
<h2>Roofing websites and estimate follow-up</h2>
<p>We improve landing pages with relevant project photos, clear service scope, company information and an estimate request. Residential forms can ask for property ZIP code, service needed and contact details. Commercial forms can offer space to describe the building and timeline.</p>
<p>Connect accepted forms and qualified calls to inspections, estimates and sold projects. Review repair and replacement separately, and keep commercial proposals open until the buyer decides. Our <a href="/services/call-tracking/">call tracking and CRM integration</a> connects available records.</p>
<h2>Service areas and local project proof</h2>
<p>Choose towns based on actual coverage, project fit and the information customers need. A city page should explain your offer with real work, scheduling details and relevant project questions. Link it to the appropriate service. Read our <a href="/service-area-pages-for-contractors/">city-page planning guide</a> before commissioning a batch.</p>
<h2>Which roof inspections turn into replacement work?</h2>
<p>Review a month of inspections with the estimator. Separate completed repairs, replacement proposals still under review and signed installations. Then compare the search and project example each owner saw. Use our <a href="/roofing-project-page-template/">roofing project page template</a> to show the material, scope and finished work behind a similar estimate.</p>
<h2>What happens after your roofing marketing audit?</h2>
<ol><li>Choose the priority service and market with your team.</li><li>Review search visibility, page content and inquiry delivery.</li><li>Implement the agreed content, campaign and tracking improvements.</li><li>Review qualified inspections, proposals and sold work by source.</li></ol>
<h2>Roofing marketing questions</h2>
<h3>Can you help residential and commercial roofers?</h3><p>Yes. We separate their search themes, proof, forms and follow-up stages so you can evaluate each type of work.</p>
<h3>Do roofing leads include repeat calls?</h3><p>Keep contacts separate from unique sales opportunities. Link callbacks about the same inspection to the original job. See our <a href="/repeat-calls-contractor-leads/">repeat-call reporting guide</a>.</p>
<h3>What should we budget for roofing marketing?</h3><p>Start with capacity, contribution per sold job and inspection-to-sale rate. Compare management and advertising costs with the extra jobs needed to cover them. Use our <a href="/contractor-marketing-budget/">marketing budget calculator</a> with your own figures.</p>
<p>Explore our <a href="/results/">home-service marketing results</a> and <a href="/about/">owner background</a>. <a href="/free-marketing-audit/">Request a free roofing marketing audit</a> with your website, service area and priority projects.</p>
HTML;
	}
	if ( 'HVAC Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>HVAC digital marketing built around your service schedule</h2>
<p>Contractor Build provides HVAC marketing services for heating and cooling businesses across the United States. We connect local SEO, Google Ads, eligible Local Services Ads and website improvements around the jobs your technicians can accept. Start with the balance you want between repair calls, replacement estimates and recurring maintenance.</p>
<h2>SEO for HVAC contractors: repair, replacement and maintenance</h2>
<p>Our HVAC SEO service starts with your existing pages and search visibility. We improve crawlability, page titles, internal links and service explanations, then connect approved project examples and customer feedback to the relevant service. Air conditioning repair, furnace replacement and maintenance plans need different answers and booking paths.</p>
<p>For <a href="/services/local-seo/">local SEO for HVAC contractors</a>, we review your Google Business Profile, accurate business information and coverage pages. Describe the towns you actually dispatch to, service hours and equipment you handle. A replacement page can explain the assessment process and installation scheduling; a repair page should make calling for availability straightforward.</p>
<h2>HVAC PPC and advertising by job type</h2>
<p>We manage <a href="/services/google-ads/">HVAC PPC campaigns through Google Ads</a> with separate messages for urgent repairs and planned installations. Campaign work includes keyword selection, service-area targeting, search-term reviews, negative keywords, landing-page alignment and conversion checks. Review parts-only, employment and training searches for relevance before excluding them.</p>
<p>For example, a no-cooling ad should reach a repair page with staffed hours and a callback option. A heat-pump replacement ad should reach an estimate page explaining equipment assessment and next steps. We also check eligibility for <a href="/services/local-services-ads/">Local Services Ads</a>. Ad spend is paid separately to Google.</p>
<h2>What should an HVAC contractor market between peak seasons?</h2>
<p>Start with open technician hours. If weekday mornings are available but the installation calendar is full, feature maintenance visits with a clear description of the appointment. Compare completed tune-ups and new maintenance agreements by week. Keep equipment estimates in their own report so a change in weather doesn’t disguise how the offer performed.</p>
<h2>Turn HVAC marketing leads into booked appointments</h2>
<p>Our <a href="/services/contractor-websites/">website design work</a> gives repair visitors a short inquiry path and replacement buyers useful project information. Capture service needed and ZIP code, then route requests to dispatch. Keep accepted forms, qualified calls, booked visits, replacement estimates and sold installations separate in reporting.</p>
<h2>Choosing an HVAC marketing agency</h2>
<h3>What does the monthly work include?</h3><p>Your proposal defines the SEO changes, advertising management, website work and reporting included. We review qualified opportunities with your office and use the available job records to identify which campaigns support the schedule.</p>
<h3>How should we plan seasonal advertising?</h3><p>Review technician capacity and service mix before increasing budgets. Keep urgent repairs separate from maintenance offers, and check that your team can answer calls during advertised hours. Use our <a href="/contractor-marketing-budget/">marketing budget calculator</a> with your own job values and close rates.</p>
<p><a href="/free-marketing-audit/">Request a free HVAC marketing audit</a> with your website, service area and priority jobs. Contractor Build is led by a <a href="/about/">home-service business owner</a>.</p>
HTML;
	}
	if ( 'Plumber Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>Digital marketing for plumbers, from urgent calls to planned work</h2>
<p>Contractor Build provides plumbing marketing services that connect search visibility, advertising, website content and inquiry follow-up. We plan around your dispatch area and the work you want: emergency repairs, drain cleaning, water heaters, repiping or installation projects.</p>
<h2>Local SEO and online marketing for plumbers</h2>
<p>We review your existing service pages, page titles, internal links and Google Business Profile information. A drain-cleaning page should explain the problems you address, coverage and how to request service. A water-heater installation page should describe the assessment, available installation scope and estimate process. Approved project photos and customer feedback give visitors something concrete to evaluate.</p>
<p>Our <a href="/services/local-seo/">local SEO service</a> connects your pages with actual dispatch coverage. Build useful service-area information around the jobs and neighborhoods you serve, rather than repeating the same copy under different town names.</p>
<h2>Advertising for plumbers: PPC and Local Services Ads</h2>
<p>Our plumbing PPC services separate urgent plumbing calls from considered projects. We set up relevant keywords and ads, review search terms and negative keywords, align landing pages and check conversion measurement. Employment, parts shopping and DIY queries should be reviewed against the services you sell.</p>
<p>A burst-pipe campaign should explain response hours and provide a staffed call route. A repiping campaign can use a project-focused estimate page with property and scope questions. Explore <a href="/services/google-ads/">Google Ads management for plumbing companies</a> and <a href="/services/local-services-ads/">eligible Local Services Ads management</a>. Your proposal separates management costs and advertising spend.</p>
<h2>Which plumbing calls should go straight to dispatch?</h2>
<p>A homeowner facing a burst supply line needs to know whether someone can come out now. A homeowner planning a bathroom remodel needs an estimator and a timeline. We test both paths on a phone and check the first response from the office. Our <a href="/services/conversion-optimization/">website conversion review</a> shows where customers can get stuck between a search and a booking.</p>
<h2>Plumbing websites and qualified lead follow-up</h2>
<p>We improve the mobile path from service information to a call or accepted form. Capture contact details, service needed and ZIP code without making urgent callers complete a long questionnaire. Planned jobs can offer space for photos and scope details after first contact.</p>
<p>Connect inquiries to dispatch outcomes: qualified call, appointment, estimate, completed job and revenue where records are available. A callback about the same leak is not another new customer. Our <a href="/services/call-tracking/">call tracking and CRM integration</a> helps reconcile those records.</p>
<h2>Questions about plumbing marketing services</h2>
<h3>Should we use social media marketing for plumbers?</h3><p>Use approved project examples and maintenance explanations to help people understand your work. Evaluate <a href="/services/">social advertising and other services</a> against your priority jobs and budget; a social interaction should be reported separately from a booked service call.</p>
<h3>What should a plumbing marketing company report?</h3><p>Ask for the work completed, campaign spend, accepted inquiries and qualified appointments. Match completed jobs to the available source records before deciding which services deserve more budget.</p>
<p><a href="/free-marketing-audit/">Request a free plumbing marketing audit</a> and tell us which services and dispatch areas you want to grow. See our <a href="/about/">home-service provider background</a>.</p>
HTML;
	}
	if ( 'Solar Contractor Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>Solar company marketing for qualified installation consultations</h2>
<p>Contractor Build provides digital marketing for solar companies through search-focused website content, local SEO, Google Ads and lead follow-up. We plan campaigns around the installation territories, property types and projects your team can handle.</p>
<h2>Solar SEO and website content that answers buying questions</h2>
<p>Explain your installation process, roof assessment, system options and what happens during a consultation. Use approved project photos with scope and location details. Keep savings estimates tied to documented assumptions rather than presenting every property as the same opportunity.</p>
<p>Our <a href="/services/contractor-seo/">SEO service</a> reviews titles, internal links, indexability and content coverage. We connect installation pages to useful local coverage and an inquiry form. Stock-market news, panel-only shopping and international market reports do not belong in an installer acquisition campaign unless they match a service you actually sell.</p>
<h2>Solar advertising built around your sales territory</h2>
<p>We align <a href="/services/google-ads/">Google Ads campaigns</a> with your installation services, landing pages and consultation process. Search-term reviews help distinguish installation inquiries from equipment research or employment searches. Your agreed scope covers targeting, ad copy, budget reviews and measurement; advertising spend is separate from management fees.</p>
<h2>From solar leads to site surveys and proposals</h2>
<p>A short form can collect contact details, property ZIP code and project interest. Follow up to establish property suitability, decision-making authority and timing before a detailed site survey. Keep form submissions, qualified consultations, surveys, proposals and sold installations separate.</p>
<h2>What should a solar marketing agency include?</h2>
<p>Ask for defined campaign responsibilities, website deliverables, account access and reporting. Our solar marketing services connect the agreed SEO and advertising work with your actual consultation process. <a href="/services/crm-integration/">CRM integration</a> can help your team follow opportunities through a longer decision cycle.</p>
<p><a href="/free-marketing-audit/">Request a free solar marketing audit</a> with your website, installation areas and preferred project types.</p>
HTML;
	}
	if ( 'Remodeling Marketing' === $data['title'] ) {
		return <<<'HTML'
<h2>A remodeling marketing agency focused on project fit</h2>
<p>Contractor Build provides digital marketing for home remodeling businesses across the United States. We connect SEO, Google Ads, project portfolios and consultation follow-up around kitchens, bathrooms, additions and whole-home renovations.</p>
<h2>SEO and marketing for remodeling companies</h2>
<p>We organize content by the projects you want to sell. A kitchen remodeling page can explain layout planning, occupied-home work and the design-to-construction process. A whole-home renovation page needs scope, sequencing and consultation details. Show approved project photos with the problem, work completed and practical constraints.</p>
<p>Our <a href="/services/contractor-seo/">SEO service</a> improves titles, internal links and useful service coverage. Link each project example to its matching service and consultation page. Local content should explain actual coverage and experience in that market.</p>
<h2>Remodeler digital marketing: ads and consultation pages</h2>
<p>We build <a href="/services/google-ads/">Google Ads campaigns</a> around project types and service areas, review search terms and align ad messages with the relevant portfolio. A bathroom renovation inquiry should not land on a generic gallery with no process or next step.</p>
<p>Use a clear first inquiry form, then qualify project location, rooms, budget range and timing in follow-up. Separate small repair requests from design-build projects so your estimator can prioritize the work that fits. Our <a href="/services/contractor-websites/">website design service</a> connects portfolios and consultation requests.</p>
<h2>Evaluate remodeling marketing through signed projects</h2>
<p>Track accepted inquiries, qualified consultations, site visits, proposals and signed projects. Update the original inquiry as the homeowner decides; a long consideration period should not erase the campaign that introduced the opportunity.</p>
<h3>What should a remodeling marketing proposal include?</h3><p>It should define the project types and areas being promoted, SEO and website deliverables, advertising responsibilities and reporting. Contractor Build agrees on that scope and separates management fees from advertising spend before launch.</p>
<p><a href="/free-marketing-audit/">Request a free remodeling marketing audit</a> with your website and preferred projects. For broader construction work, see our <a href="/industries/general-contractor-marketing/">general contractor marketing services</a>.</p>
HTML;
	}
	$html = $lead_section . '<h2>The customer-acquisition realities in this industry</h2><p>' . esc_html( $data['tagline'] ) . ' The right plan reflects actual service capacity, geography, margins, urgency, seasonality, and the steps between an inquiry and a completed job.</p>';
	$html .= cbg_html_list( $data['challenges'] );
	$html .= '<h2>Recommended marketing system</h2>' . cbg_html_list( $data['strategy'] );
	$html .= '<h2>Website, search, and paid-media priorities</h2><p>We connect useful service content, legitimate local relevance, campaign-specific conversion paths, call and form attribution, and timely follow-up. Channel investment is adjusted using qualified opportunities and operational capacity—not rankings or clicks in isolation.</p>';
	$delivery = array(
		'Roofing Marketing' => 'Roof repairs, replacements and inspections.',
		'HVAC Marketing' => 'AC repairs, replacements and maintenance.',
		'Plumber Marketing' => 'Emergency plumbing, water heaters and repiping.',
		'Electrician Marketing' => 'Panels, EV chargers and electrical repairs.',
		'General Contractor Marketing' => 'Remodels, additions and commercial build-outs.',
		'Remodeling Marketing' => 'Kitchen, bath and whole-home projects.',
		'Landscaping Marketing' => 'Maintenance routes and landscape design projects.',
		'Painting Contractor Marketing' => 'Interior, exterior and cabinet painting.',
		'Moving Company Marketing' => 'Local moves, long-distance moves and specialty jobs.',
		'Flooring Contractor Marketing' => 'Floor installation, materials and measurement visits.',
		'Fencing Company Marketing' => 'Wood, vinyl and commercial fence installation.',
		'Solar Contractor Marketing' => 'Solar consultations, site surveys and installations.',
	);
	if ( isset( $delivery[ $data['title'] ] ) ) {
		$html .= '<h2>How Contractor Build helps your business</h2><p>We start by choosing the services and customers you want to reach. For your business, that includes ' . esc_html( lcfirst( $delivery[ $data['title'] ] ) ) . '</p><ul><li><strong>Campaign setup.</strong> Group searches by service, set coverage around your actual territory and send each ad to a page about that job. Review search terms for requests your crew cannot fulfill.</li><li><strong>Website improvements.</strong> Explain scope, show relevant completed work with permission and give each visitor a clear way to call or request an estimate.</li><li><strong>Lead measurement.</strong> Connect available call and form records to qualified inquiries, appointments and sold work. Review results with the person answering inquiries so poor-fit leads inform the next change.</li></ul><p>Your marketing review starts with your current website, priority job types, service area and available crew capacity. We use that information to propose the services and implementation scope appropriate for your business.</p>';
	}
	$html .= '<h2>How we measure progress</h2><p>Reporting can connect source and landing page to qualified calls, forms, booked appointments, estimates, and sold work when the underlying systems make those outcomes available. We do not invent benchmarks or guarantee lead volume.</p>';
	$html .= '<h2>Frequently asked questions</h2><h3>Which channel should we start with?</h3><p>The answer depends on existing demand, competitive results, capacity, sales cycle, and measurement readiness. The audit identifies the largest practical constraint before recommending a channel.</p><h3>Do you create city pages?</h3><p>Only where a page has a legitimate audience and can provide unique local value. We do not publish thin city-name variants.</p><p><a href="' . esc_url( home_url( '/free-marketing-audit/' ) ) . '">Get an industry-specific marketing audit</a> or explore <a href="' . esc_url( home_url( '/services/' ) ) . '">all growth services</a>.</p>';
	if ( 'Roofing Marketing' === $data['title'] ) {
		$html .= '<h2>Roofing SEO guide</h2><p>Read our <a href="' . esc_url( home_url( '/roofing-seo/' ) ) . '">roofing SEO guide</a> for practical ways to reach high-intent local customers through service pages, reviews, Google Business Profile and lead tracking.</p>';
	}
	return $html;
}

function cbg_html_list( $items ) {
	$html = '<ul>';
	foreach ( $items as $item ) { $html .= '<li>' . esc_html( $item ) . '</li>'; }
	return $html . '</ul>';
}
