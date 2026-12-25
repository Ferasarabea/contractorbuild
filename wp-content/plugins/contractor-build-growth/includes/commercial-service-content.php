<?php
/** Decision guidance for existing services; examples are illustrative, not client claims. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function cbg_commercial_service_content( $title ) {
	$sections = array(
		'Call Tracking for Contractors' => <<<'HTML'
<h2>Which calls turned into jobs?</h2>
<p>Suppose two campaigns each cost $600. The first gets twice as many calls. Which one deserves a closer look? Match the calls to your job calendar and the answer changes.</p>
<div class="article-table-wrap" role="region" aria-label="Sample call report" tabindex="0">
<table class="service-comparison">
<caption>Illustrative call report for one plumbing crew</caption>
<thead><tr><th scope="col">Measure</th><th scope="col">Drain cleaning</th><th scope="col">Water heaters</th></tr></thead>
<tbody>
<tr><th scope="row">Incoming calls</th><td>20</td><td>10</td></tr>
<tr><th scope="row">New, qualified inquiries</th><td>12</td><td>8</td></tr>
<tr><th scope="row">Jobs booked</th><td>4</td><td>6</td></tr>
<tr><th scope="row">Ad cost per call</th><td>$30</td><td>$60</td></tr>
<tr><th scope="row">Ad cost per booked job</th><td>$150</td><td>$100</td></tr>
</tbody></table></div>
<p>The water heater calls cost twice as much, yet each booking costs $50 less. Before changing either budget, check why eight qualified drain inquiries went unbooked. Then compare cancellations, completed work and the margin each job left.</p>
<p><a href="/free-marketing-audit/">Request a free call tracking review</a>. Tell us which phone system and scheduling software you use. Leave customer details out.</p>
<h2>How we set up contractor call tracking</h2>
<ul>
<li><strong>Map each number.</strong> We list where customers find it, who controls it and which phone should ring during and after business hours. We keep your main number consistent on public listings.</li>
<li><strong>Separate lead sources.</strong> A dedicated forwarding number can identify a mailer. For website visitors, dynamic number insertion can show a different number based on the traffic source. We test both the visible number and the link a mobile visitor taps.</li>
<li><strong>Test a missed call.</strong> We check who receives the alert, how a dispatcher returns the call and whether that callback still shows the original source in your <a href="/services/analytics-tracking/">lead report</a>.</li>
</ul>
<h2>How do call tracking and CRM records work together?</h2>
<p>A homeowner calls from a <a href="/services/google-ads/">Google Ads campaign</a> about a slow drain. The dispatcher creates a lead, marks the service and ZIP code, and attaches the booking. When the customer calls back for an arrival time, the dispatcher adds a note to that job. A separate request for a different property gets its own work order.</p>
<p>We check that your <a href="/services/crm-integration/">CRM integration</a> keeps the first source through rescheduling, cancellation and payment. A phone tap, an answered call and a paid job each have their own count. <a href="/repeat-calls-contractor-leads/">Check repeat callers against the dispatch log</a> before you calculate <a href="/cost-per-booked-job-for-contractors/">cost per booked job</a>.</p>
<h2>Choosing call tracking software</h2>
<p>Ask the provider to show you one missed call, a callback and a booking in the same record. Check which event gets sent to your ad account. Google explains the <a href="https://support.google.com/google-ads/answer/6095882?hl=en">options for measuring phone conversions</a>.</p>
<h3>Can I keep my current number?</h3>
<p>Ask the number provider who owns it and whether it can transfer. Test forwarding before you retire any number printed on trucks or yard signs. Use our <a href="/contractor-call-tracking-number-handoff/">number handoff checklist</a> when changing agencies.</p>
<h3>What affects the price?</h3>
<p>Ask for setup and ongoing management costs separately. Check how many numbers, minutes, locations and CRM connections the software quote covers. We review your current tools first and identify any gaps before you change providers.</p>
<p>For a real example of the difference between call volume and booking data, <a href="/results/#mi-lock-pros">see the figures Mi Lock Pros reported</a>.</p>
HTML,
		'Contractor Landing Page Design' => <<<'HTML'
<h2>What our contractor landing page services include</h2>
<p>Send us the ad, the area you cover and the job you want to book. We write the copy, build the mobile layout, connect the phone or estimate form and check that a test inquiry reaches the person responsible for it.</p>
<p><a href="/free-marketing-audit/">Get a free review of your landing page</a>. Include the page address and the service your ad promises.</p>
<h2>Two contractor landing page examples</h2>
<p>Here’s how the first screen changes when the homeowner needs a crew today versus a design consultation next month. These are sample layouts for two different businesses.</p>
<div class="article-table-wrap" role="region" aria-label="Landing page examples by job type" tabindex="0">
<table class="service-comparison">
<thead><tr><th scope="col">Page element</th><th scope="col">Urgent plumbing</th><th scope="col">Kitchen remodeling</th></tr></thead>
<tbody>
<tr><th scope="row">Ad promise</th><td>Repair a leaking pipe</td><td>Plan a kitchen remodel</td></tr>
<tr><th scope="row">Headline</th><td>Leaking pipe? Call to check crew availability.</td><td>Get a kitchen estimate based on your layout.</td></tr>
<tr><th scope="row">First detail</th><td>Towns covered and staffed dispatch hours</td><td>A finished kitchen with the scope of work and materials</td></tr>
<tr><th scope="row">Button</th><td>Call for leak repair</td><td>Request a kitchen consultation</td></tr>
<tr><th scope="row">Booking check</th><td>Did dispatch assign a crew?</td><td>Did the estimator schedule a visit?</td></tr>
</tbody></table></div>
<h3>What happens after the customer taps?</h3>
<p>For the plumber, we test the number on a phone and check what callers hear after hours. For the remodeler, the form asks for a ZIP code, the project scope and a way to reply. Plans and photos can wait. The confirmation tells the homeowner who will follow up and whether a visit is still pending.</p>
<h2>Do you need a new page for every ad?</h2>
<p>Two ads for the same repair in the same service area can share a page. A replacement estimate and an urgent repair usually need different information and a different next step. We review your <a href="/services/google-ads/">Google Ads destinations</a> before proposing another build.</p>
<h3>How does landing page SEO work for contractors?</h3>
<p>If an existing service page already ranks for the right searches, start there. Keep its address and useful content. A campaign page with a temporary offer may have a different purpose. Decide which page should appear in search and link to it from related service pages. Our <a href="/services/contractor-seo/">contractor SEO work</a> includes mapping those searches to existing pages.</p>
<h2>What to check before you approve a quote</h2>
<p>Ask who writes the copy, who supplies approved job photos, where the page will live and who can edit it later. Confirm that the price covers mobile testing, form delivery and tracking a call or estimate back to its campaign. <a href="/compare-contractor-landing-page-quotes/">Compare two bids for the same page</a> using the same requirements.</p>
<p>Before launch, submit a test request with a missing field, correct it and confirm that only one lead arrives. Use the <a href="/contractor-landing-page-launch-checklist/">launch checklist</a> to check call routing and <a href="/services/analytics-tracking/">conversion tracking</a>. If the page already brings visits, start with <a href="/services/conversion-optimization/">landing page optimization</a> to see where customers leave.</p>
HTML,
		'Contractor Website Conversion Optimization' => <<<'HTML'
<h2>Where are you losing estimate requests?</h2>
<p>Pick one service page and follow a homeowner from the first tap to the appointment on your calendar. We compare the website, phone log and office records to find the first step that fails. That tells us what to fix first.</p>
<p><a href="/free-marketing-audit/">Get a free website conversion audit</a>. Send the page address and tell us which jobs you expected it to generate. Keep customer information private.</p>
<div class="article-table-wrap" role="region" aria-label="Conversion troubleshooting by symptom" tabindex="0">
<table class="service-comparison">
<thead><tr><th scope="col">What you see</th><th scope="col">What to test first</th></tr></thead>
<tbody>
<tr><th scope="row">Visits but few calls</th><td>On a phone, check whether visitors can see the service, coverage area and next available way to reach you before scrolling.</td></tr>
<tr><th scope="row">Phone taps but few conversations</th><td>Call through the page during and after office hours. Compare the number dialed with the dispatcher’s received and missed calls.</td></tr>
<tr><th scope="row">Forms started but rarely finished</th><td>Try submitting without a photo. Check whether the error is visible and the form keeps the details already entered.</td></tr>
<tr><th scope="row">Success messages but no leads</th><td>Trace a test submission to the inbox and CRM. Check delivery errors and who gets the alert.</td></tr>
<tr><th scope="row">Leads but few appointments</th><td>Review the requested work, ZIP code and time to first reply with the estimator. Mark why each job was declined.</td></tr>
</tbody></table></div>
<h2>How to improve a plumbing website’s conversion rate</h2>
<p>Imagine a customer with a leaking pipe trying to upload photos before reaching dispatch. Test a direct call button beside your staffed hours. Someone planning a water heater replacement can use a short estimate form with the ZIP code, job type and contact details. Let the estimator request equipment photos later.</p>
<p>Track dispatched repairs and scheduled estimates separately. A week with more emergencies can change the overall booking rate even if neither page improved. See how we approach <a href="/industries/plumber-marketing/">plumbing marketing</a> and <a href="/moving-company-quote-form-fields/">quote forms for planned moves</a>.</p>
<h2>Did a shorter form actually help?</h2>
<p>Consider two illustrative periods with 200 comparable mobile visits each. The original form brings 16 requests and eight booked estimates. The shorter form brings 24 requests and six booked estimates.</p>
<ul>
<li><strong>Form submission rate</strong> rises from 8% to 12%.</li>
<li><strong>Booked estimates per visit</strong> fall from 4% to 3%.</li>
</ul>
<p>Check which requests the office turned down. If the shorter form removed the ZIP code and brought in out-of-area jobs, restore that field and keep the photo optional. Repeat the test with similar traffic before picking a winner. A difference of two bookings is too small to establish a trend.</p>
<h2>What you get from our conversion review</h2>
<p>We identify the page and device, document what went wrong, and recommend a change with a way to check it. We use <a href="/services/call-tracking/">answered call records</a> and <a href="/services/analytics-tracking/">confirmed form submissions</a> to check inquiry counts against the office log. We count a call and a form about the same job once when measuring qualified inquiries.</p>
<p>When the ad promises a different service from the one on the page, compare <a href="/services/landing-page-design/">two contractor landing page layouts</a> before commissioning a redesign.</p>
HTML,
		'Contractor SEO Services' => <<<'HTML'
<h2>What are you hiring a contractor SEO agency to do?</h2>
<p>Ask the agency to show you one search, the page a customer reaches and the change it would make first. If your crew wants more room additions but Google sends homeowners to a gallery with no way to request a quote, that missing step is worth fixing before you pay for another article.</p>
<p>Contractor Build reviews how Google finds your pages, which searches bring people to them and where customers can request an estimate. We use that review to recommend specific edits to your existing site and agree on how to measure them.</p>
<p><a href="/free-marketing-audit/">Request a free contractor SEO audit</a>. Tell us one job you want more of and the page you want a homeowner or project manager to find.</p>
<h2>How would we handle a general contractor’s website?</h2>
<p>Suppose the same builder also bids on commercial projects. A homeowner looking for examples and a property manager ready to send plans need different information. Here is how we would handle three searches on that site.</p>
<div class="article-table-wrap" role="region" aria-label="Sample general contractor SEO review" tabindex="0">
<table class="service-comparison"><caption>Example search plan for a general contractor</caption>
<thead><tr><th scope="col" style="width: 38%">Customer search</th><th scope="col">Page and proposed edit</th></tr></thead>
<tbody>
<tr><th scope="row">Second-story addition contractor</th><td><strong>Additions service page.</strong> Explain who handles design, what happens at the site visit and how to request an estimate. Link to a completed addition.</td></tr>
<tr><th scope="row">Second-story addition before and after</th><td><strong>Project gallery.</strong> Keep the photos. Show how the crew solved a specific problem, such as fitting a staircase into the existing layout. Link back to the service page with “Plan your addition.”</td></tr>
<tr><th scope="row">Commercial tenant build-out contractor</th><td><strong>Commercial projects page.</strong> Show relevant work, list bid requirements and explain where to send plans. Let the property manager skip questions meant for homeowners.</td></tr>
</tbody></table></div>
<p>A gallery and a service page can both appear for an additions search. We investigate a conflict when the wrong page repeatedly replaces the useful one and relevant visits or inquiries suffer. We check what each URL already earns before recommending that you combine them.</p>
<h2>What should you see in the first 90 days?</h2>
<ol>
<li><strong>First month — a list of priority pages.</strong> We check crawl access, indexing, canonical URLs and mobile contact options. Our <a href="/services/keyword-research/">contractor keyword research</a> connects each search to an existing page. For each priority page, ask to see its starting clicks and impressions in Search Console, the proposed edit and who will make it.</li>
<li><strong>Second month — edits you can check.</strong> Review the old and new pages side by side. In the gallery example, a homeowner should be able to go from a finished project to the matching service and request an estimate on a phone. Use only project details and photos approved for publication.</li>
<li><strong>Third month — a review of inquiries.</strong> Once Google revisits the page, compare the same searches, markets and devices over complete weeks. Check clicks and impressions alongside <a href="/services/analytics-tracking/">qualified calls and estimate requests</a>. If the crew stopped taking additions during that period, flag the change before drawing conclusions about bookings.</li>
</ol>
<h2>How do you compare contractor SEO fees?</h2>
<p>Ask each agency to price the same work. For the builder above, one quote might cover a technical audit and written recommendations. Another might include rewriting the additions page, updating gallery links and testing the estimate form. Find out who publishes the edits and whether access to your site, Search Console and analytics stays with you.</p>
<p>Separate one-time fixes from recurring writing and reporting. To judge the ongoing cost, use your <a href="/contractor-marketing-budget/">job margins and marketing budget</a> to work out how many additional booked jobs would cover the fee.</p>
<h2>Where should you start?</h2>
<ul>
<li>For a profile that is hard to find on Maps, see <a href="/services/local-seo/">local SEO for contractors</a>.</li>
<li>For overlapping city and county pages, see <a href="/services/service-area-seo/">service area SEO</a>.</li>
<li>For lead qualification, paid channels and proposal follow-up, see <a href="/industries/general-contractor-marketing/">general contractor marketing</a>.</li>
</ul>
<p>See how the search plan changes for <a href="/roofing-seo/">roof repairs and replacements</a>, <a href="/moving-company-seo/">local and long-distance movers</a> and <a href="/locksmith-seo/">mobile locksmiths</a>.</p>
HTML,
		'Local SEO for Contractors' => <<<'HTML'
<h2>Which local searches lead to jobs your crew can take?</h2>
<p>A homeowner five miles away needs a garage door spring replaced today. Another, 35 miles away, wants a quote for two new doors. You might take both jobs but turn down a same-day repair at the second address. A list of cities alone gives neither homeowner enough information to decide whether to call.</p>
<p>Contractor Build checks where each search leads, what the customer sees about availability and what happens when they call. <a href="/free-marketing-audit/">Request a free local SEO audit</a> with your website, business name and the work you want to book in one market. Leave out customer details.</p>

<h2>Google Maps and local search results need different checks</h2>
<p>On Maps, we check whether your Google Business Profile accurately describes your business and connects callers to the right team. In organic search, we use Search Console to find which page appears for a specific job and town. A strong position for your company name can hide poor visibility for the work you sell.</p>
<div class="article-table-wrap" role="region" aria-label="Local search diagnostic guide" tabindex="0">
<table class="service-comparison">
<caption>Where to look first when local inquiries slow down</caption>
<thead><tr><th scope="col">What you see</th><th scope="col">What we check</th><th scope="col">First action</th></tr></thead>
<tbody>
<tr><th scope="row">Maps shows the wrong hours</th><td>Compare the profile, website and after-hours greeting.</td><td>Correct conflicting hours and explain when a dispatcher can schedule a visit.</td></tr>
<tr><th scope="row">A repair search leads to the homepage</th><td>Filter the search in Search Console and open the Pages tab.</td><td>Link the repair page from a relevant project and describe the repairs you handle there.</td></tr>
<tr><th scope="row">Calls come from too far away</th><td>Compare the requested work and ZIP code with the routes your crew runs.</td><td>Show separate coverage for urgent repairs and scheduled installations beside the call button.</td></tr>
<tr><th scope="row">Call clicks rise but bookings fall</th><td>Compare answered calls, repeat callers and reasons for declining work.</td><td>Test the number on a phone and check missed calls by shift before changing the page.</td></tr>
</tbody></table></div>

<h2>What our local SEO service includes</h2>
<ul>
<li><strong>A listing review.</strong> We check your business category, services, hours, phone number and website link against the way you operate. We flag duplicate listings and outdated contact details. See what we check during <a href="/services/google-business-profile/">Google Business Profile optimization</a>.</li>
<li><strong>A plan for each priority service.</strong> We match a customer search to one useful destination. For a general contractor, a kitchen addition page could show a permitted project photo, the scope of structural work and how to arrange a site visit. A photo caption should explain the work without revealing the homeowner’s address.</li>
<li><strong>A review process.</strong> We help you ask customers for honest feedback after the job, using the same invitation regardless of how satisfied they seem. Repeated questions in reviews can point to details your website needs to explain.</li>
<li><strong>A market report.</strong> We separate profile interactions, organic website visits and actual inquiries. Where your records allow, we compare qualified calls and booked work by service and area. We flag missing information so you can see what the numbers support.</li>
</ul>

<h2>Example of a local lead review</h2>
<p>Suppose a garage door shop receives 20 calls in a week. Four are follow-ups on existing work. Of the 16 new inquiries, six are urgent repairs beyond the crew’s dispatch area. The shop books seven of the ten jobs it could take.</p>
<p>That works out to seven bookings from 16 new inquiries (44% rounded) and seven from ten eligible inquiries (70%). The first thing to investigate is why six callers expected same-day service so far away. The other three eligible inquiries need a different check, such as whether a technician was available. These numbers illustrate the calculation.</p>
<p>Google counts <a href="https://support.google.com/business/answer/9918094?hl=en">profile call button clicks</a>. To measure answered calls and bookings, compare your <a href="/services/call-tracking/">call records</a> with your schedule. Use <a href="/contractor-marketing-budget/">job margins and booking rates</a> to decide what you can afford to spend in each area.</p>

<h2>Questions contractors ask about local SEO</h2>
<h3>Will adding more towns to my profile make me rank there?</h3>
<p>Adding a town describes where you work. Google also considers <a href="https://support.google.com/business/answer/7091?hl=en">relevance, distance and popularity</a>. Test the searches that matter in each town and compare them with your actual inquiries. A search from your office only shows what a customer near that location might see.</p>
<h3>Can I show up on Maps if I work from home?</h3>
<p>If you travel to customers and do not receive them at your home, use a service-area profile and hide the residential address. See <a href="/contractor-google-business-profile-home-address/">how to handle a home office, warehouse or showroom</a> and <a href="https://support.google.com/business/answer/9157481?hl=en">Google’s service-area guidance</a>.</p>
<h3>Do I need a page for every town?</h3>
<p>Start with the service page. If two towns share the same scheduling, coverage and customer questions, one page may answer both. Use our <a href="/service-area-pages-for-contractors/">two-town comparison</a> to decide whether a separate page would help. We handle distinct market pages through <a href="/services/service-area-seo/">service-area SEO</a> and broader website issues through <a href="/services/contractor-seo/">contractor SEO services</a>.</p>
<h3>How does this change by trade?</h3>
<p>A roofer can show where a crew inspected storm damage, a mover can explain pickup boundaries, and a locksmith can show which mobile services are available after hours. See the plans for <a href="/roofing-seo/">roofing SEO</a>, <a href="/moving-company-seo/">moving company SEO</a> and <a href="/locksmith-seo/">locksmith SEO</a>.</p>
<p><a href="/free-marketing-audit/">Ask us to review one service in one town</a>. Include the job type, the area you cover and the page a customer should reach.</p>
HTML,
		'Service Area SEO' => <<<'HTML'
<h2>Where can a customer actually book your crew?</h2>
<p>Which towns need their own page, and which can share one? Contractor Build compares the towns on your website with the jobs your crews accept, then matches each service and location to a page. You get a list of pages to keep, improve or combine, with a reason for each decision.</p>
<p><a href="/free-marketing-audit/">Request a service area review</a>. Send your website, two towns you cover and a job type that changes with travel distance. Leave customer addresses out.</p>
<h2>One route, two towns and three different answers</h2>
<p>Suppose a fence company installs new fences across two neighboring towns. Its repair crew takes small jobs in the first town every weekday and visits the second only on Thursdays. Here is how we would handle the website.</p>
<div class="article-table-wrap" role="region" aria-label="Example fence service coverage" tabindex="0">
<table class="service-comparison"><caption>Example of a service area plan for a fence installer</caption>
<thead><tr><th scope="col" style="width: 38%">Customer question</th><th scope="col">Where to answer it</th></tr></thead>
<tbody>
<tr><th scope="row">Do you install wood fences in both towns?</th><td><strong>Installation page.</strong> List both towns on one page. Include material options and how to arrange a measurement.</td></tr>
<tr><th scope="row">Can you fix my gate in the second town today?</th><td><strong>Gate repair page.</strong> Show Thursday coverage beside the booking link so customers can ask about the next opening.</td></tr>
<tr><th scope="row">How do you keep a shared lane open during the work?</th><td><strong>Project page.</strong> With the customer’s permission, show how the crew kept the lane open on a past job. Link to the gate installation page.</td></tr>
</tbody></table></div>
<p>In this example the scheduling difference takes one sentence. A second copy of the installation page would leave the gate repair question unanswered.</p>
<h2>What happens to your existing location pages?</h2>
<ol>
<li><strong>List the existing pages.</strong> We group pages by crew, service and area. For each one we record the searches, internal links and inquiries it already earns.</li>
<li><strong>Find overlap.</strong> If a county page and a town page appear for the same phrase, we look at what each visitor needs. A county coverage directory and a town page with a different booking process can both be useful.</li>
<li><strong>Choose the destination.</strong> For equivalent pages, we recommend the stronger URL, identify useful details to preserve and map old links to that destination. We check existing traffic and referrals before recommending any redirect.</li>
<li><strong>Test the booking path.</strong> We check that customers can get from a project or coverage page to the right service and request an estimate. We also review how the form captures the job type and service area for dispatch.</li>
</ol>
<h2>How do we decide which market deserves more attention?</h2>
<p>Compare eligible inquiries, completed work and travel time for the same service over the same dates. Suppose ten people ask for gate repairs and only one books. If the other nine needed a visit before Thursday, make the repair schedule easier to find. If they all asked for a service you don’t offer, clarify the scope of work. See <a href="/service-area-pages-for-contractors/">how to compare two towns using travel costs and completed jobs</a> or explore <a href="/contractor-marketing-by-city/">examples of marketing by city</a>.</p>
<h2>Which service fits the problem?</h2>
<p>For incorrect hours or contact details, start with <a href="/services/google-business-profile/">Google Business Profile management</a>. For visibility on Google Maps, see <a href="/services/local-seo/">local SEO for contractors</a>. If key services across the website have lost search traffic, start with <a href="/services/contractor-seo/">contractor SEO services</a>. For location pages, our <a href="/services/keyword-research/">keyword research</a> checks how customers actually describe each service and area before we recommend a new URL.</p>
HTML,
	);
	return $sections[ $title ] ?? '';
}
