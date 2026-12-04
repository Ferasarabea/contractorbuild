<?php
/** Decision guidance for existing services; examples are illustrative, not client claims. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function cbg_commercial_service_content( $title ) {
	$sections = array(
		'Contractor Call Tracking' => <<<'HTML'
<h2>Call tracking setup and management for contractors</h2>
<p>Contractor Build helps connect your marketing sources, phone routing and job records. This is an implementation service: we review the software you already use, identify missing connections and agree on the setup before changing any numbers.</p>
<h3>How can call tracking and CRM records work together for contractors?</h3>
<p>Connect each new inquiry to a CRM lead ID, retain its original source and update that same record when an estimate or job is booked. A repeat call should add activity to the existing inquiry rather than create another acquired customer.</p>
<ul><li><strong>At the first inquiry:</strong> capture the available source, campaign, landing page, service requested and lead ID. Keep unknown sources labeled unknown.</li><li><strong>At dispatch:</strong> record whether the customer is in your service area, whether someone answered, and the outcome.</li><li><strong>At booking:</strong> attach the work order to the lead. Keep booked, canceled, completed and paid statuses separate.</li></ul>
<p>For example, a furnace-repair prospect calls twice and later pays one invoice. The report should show two calls, one customer inquiry and one paid job. Our <a href="/services/crm-integration/">contractor CRM integration service</a> covers field mapping and supported connections.</p>
<h3>What does the setup need, and what affects cost?</h3>
<p>Start with your current phone provider, website, tracking software, CRM and dispatch hours. The scope depends on the number of channels and locations, call volume, forwarding rules and available integrations. Software subscriptions, numbers and usage can be separate costs; we identify them alongside implementation and ongoing review before you approve the work.</p>
<h3>Phone clicks, answered calls and booked jobs are different</h3>
<p>A click on a phone link does not prove that a conversation happened. A connected call does not prove a sale. We reconcile call records with dispatch outcomes and keep those metrics separate. Google documents distinct <a href="https://support.google.com/google-ads/answer/6095882?hl=en">phone conversion measurement options</a>; the appropriate setup depends on the account and call source.</p>
<p><a href="/free-marketing-audit/">Request a call tracking audit</a> and include your phone provider and CRM. We will identify what can be measured with your existing systems.</p>
HTML,
		'Contractor Landing Page Design' => <<<'HTML'
<h2>What our contractor landing page service delivers</h2>
<p>We scope one page around one service, audience and next step. That includes the message, mobile layout, customer proof you can substantiate, call or estimate path, and measurement needed to review lead quality.</p>
<ol><li><strong>Brief:</strong> agree on the job type, coverage, offer, traffic source and person who handles inquiries.</li><li><strong>Copy and layout:</strong> explain the service, answer buying questions and place relevant project evidence beside the inquiry path.</li><li><strong>Build and connect:</strong> implement the agreed page, connect the existing form destination and preserve campaign attribution where available.</li><li><strong>Launch checks:</strong> check the mobile page, phone destination, required fields, success and error messages, and receipt of a controlled inquiry.</li></ol>
<h3>Landing page SEO for contractors</h3>
<p>For organic search, improve the existing service page when it already answers the same customer question. Give it a descriptive title, a clear main heading, useful service detail and links from related pages. A separate paid-campaign page needs a deliberate indexing and canonical decision; publishing another near-copy is not an SEO strategy.</p>
<p>Keep the <a href="/services/contractor-seo/">SEO service-page plan</a> and <a href="/services/google-ads/">Google Ads campaign destinations</a> aligned. For a page that already receives traffic, our <a href="/services/conversion-optimization/">contractor landing page optimization work</a> starts with the existing calls and forms.</p>
<h3>What to send for a landing page quote</h3>
<p>Send the current URL, service area, target job, approved project photos and where inquiries should go. We confirm the platform, copy, integrations, revisions and any ongoing charges in the scope. <a href="/free-marketing-audit/">Request a landing page review</a> to identify whether an existing page can do the job.</p>
HTML,
		'Contractor Website Conversion Optimization' => <<<'HTML'
<h2>Choose the fix that matches the drop-off</h2>
<ul><li><strong>Visits but few inquiries:</strong> check whether visitors want the service you offer, can confirm coverage, and can find the call or estimate action.</li><li><strong>Form starts but no accepted requests:</strong> inspect required fields, mobile errors, submission responses and delivery to the right inbox.</li><li><strong>Phone taps but few conversations:</strong> check routing, answer rate and after-hours handling before changing the headline.</li><li><strong>Inquiries but few booked estimates:</strong> review service fit and follow-up with the office. More traffic alone will not fix an unanswered inquiry.</li></ul>
<h3>What you receive from a conversion review</h3>
<p>We identify the affected URL and device, document the broken or unclear step, and prioritize changes by the inquiries they could recover. The agreed scope can cover copy, form usability, mobile calls and measurement. A full redesign is a separate decision.</p>
<h3>How to measure contractor landing page optimization</h3>
<p>Use accepted, qualified inquiries divided by relevant landing-page visits. For example, 12 qualified requests from 600 visits is 2%; this is an illustration, not a client result or industry benchmark. Compare the same channel, service and device mix, then check how many inquiries become estimates and paying customers. Small samples can move sharply from a single inquiry.</p>
<p>Use <a href="/services/call-tracking/">call tracking linked to booked jobs</a> to distinguish phone activity from customers. If you need a new campaign destination, see our <a href="/services/landing-page-design/">contractor landing page design service</a>. <a href="/free-marketing-audit/">Send us the page that gets visits but too few inquiries</a>.</p>
HTML,
		'Contractor SEO Services' => <<<'HTML'
<h2>Which SEO service does your contracting business need?</h2>
<p>This service covers your website as a whole: crawl access, query-to-page mapping, service content and organic inquiry measurement. If your main issue is your Google listing or nearby searches, see <a href="/services/local-seo/">local SEO and Google Maps for contractors</a>. If you need to explain genuine geographic coverage, see <a href="/services/service-area-seo/">service-area page planning</a>.</p>
<h3>General contractor SEO: match the project to the page</h3>
<p>Kitchen remodeling, additions and commercial build-outs have different buying questions. Improve the page that describes the actual project, show approved examples of that work and explain the consultation process. Link it from relevant project stories instead of making several pages target the same broad phrase.</p>
<p>Our <a href="/industries/general-contractor-marketing/">general contractor marketing approach</a> connects that search work to project qualification. <a href="/free-marketing-audit/">Request an SEO audit</a> with your website and the jobs you want to win.</p>
HTML,
		'Local SEO for Contractors' => <<<'HTML'
<h2>Local SEO scope: your listing, local pages and inquiries</h2>
<p>Choose local SEO when customers cannot clearly find your business, confirm your service area or reach the right team from local search. We review the relationship between your Business Profile, contact details, reviews and relevant website pages.</p>
<p>For sitewide indexing and service-content work, use our <a href="/services/contractor-seo/">contractor SEO services</a>. For distinct coverage pages, use <a href="/services/service-area-seo/">service-area SEO</a>. These services can work together, but each should address a specific problem rather than produce competing copies of the same page.</p>
<h3>What we need to evaluate your local visibility</h3>
<p>Share the profile URL, website, services, staffed hours and areas your team can realistically cover. We compare the customer-facing information and identify which listing or page needs attention first. <a href="/free-marketing-audit/">Request your local marketing audit</a>.</p>
HTML,
		'Service Area SEO' => <<<'HTML'
<h2>When a separate service-area page is useful</h2>
<p>Create a coverage page when it answers real local questions: which jobs you take, where crews travel, how scheduling works and which completed projects demonstrate that experience. If changing a city name is the only difference, improve a shared coverage page instead.</p>
<h3>Keep service and geographic intent distinct</h3>
<p>A service page explains the work. A location page explains where and how you provide it. Link between them with descriptive anchors and give each unique, useful content. Broader technical and content planning belongs in <a href="/services/contractor-seo/">contractor SEO services</a>; profile accuracy and Maps belong in <a href="/services/local-seo/">local SEO for contractors</a>.</p>
<p><a href="/free-marketing-audit/">Ask us to review your service-area pages</a> and include the markets your crews actually serve.</p>
HTML,
	);
	return $sections[ $title ] ?? '';
}
