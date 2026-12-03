<?php
/**
 * SINGLE SOURCE OF TRUTH for the studio's facts (TRD 3). Header, footer,
 * contact page, fact box, JSON-LD and llms.txt all read from here.
 *
 * Contact details and address are the ones live on auto-r-tist.com (owner
 * confirmed, 2026-10-28). null = not yet confirmed by the client: the theme
 * hides that line instead of printing a guess (CONTENT_SPEC 5).
 */

const AT_SITE_BASE = array(
	'name'        => 'Autortist (Auto-R-tist)',
	'altName'     => 'Autortist',
	'phone'       => '+91 99122 99883',
	'tel'         => '+919912299883',
	'whatsapp'    => '919912299883', // digits only, for wa.me
	'email'       => 'autortisthyd@gmail.com',
	'logo'        => 'https://auto-r-tist.com/wp-content/uploads/2026/11/Auto-R-Tist-New-logo.png', // media #1904
	'address'     => array(
		'street'     => 'H.No 13-1/192/A/A/1, Plot No 9, Osman Nagar',
		'locality'   => 'Kollur',
		'city'       => 'Hyderabad',
		'region'     => 'Telangana',
		'postalCode' => '500075',
	),
	'geo'         => null, // [lat, lng] from the Google Business Profile
	'hours'       => null, // e.g. array( 'Mo-Sa 10:00-19:00' )
	'hoursText'   => null, // e.g. 'Monday to Saturday, 10 am to 7 pm'
	'areasServed' => array( 'Hyderabad' ), // CLIENT: list for "Areas we serve"
	'social'      => array(
		'instagram' => 'https://www.instagram.com/auto_r_tist/',
		'facebook'  => 'https://www.facebook.com/profile.php?id=61593655572488',
		'x'         => 'https://x.com/AutoRtist',
		'youtube'   => 'https://www.youtube.com/@Auto-R-tist',
	),
	'placeId'     => 'ChIJ3ckLz9ntyzsRZHQInDrkss8', // Google Business Profile place ID (from the Trustindex connection)
	'googleReviews' => null, // CLIENT: Google review link from the Business Profile
	// CLIENT: home hero video, a 10-20 s muted loop from the studio. Files go in
	// assets/video/: hero.mp4 (H.264, 1920 wide, under ~4 MB) + hero.jpg (first frame).
	// null = the type-only hero. Set to true once both files are in place.
	// Now: a PLACEHOLDER loop from Mixkit stock clips 47829, 47831, 47830, 47585 (Mixkit free licence, no credit needed). Replace with the studio's own footage.
	'heroVideo'     => true,
	// Optional plugin shortcodes, e.g. '[trustindex no-registration=google]' or '[instagram-feed feed=1]'.
	// Used only when AT_REVIEWS / AT_REELS below are empty.
	'reviewsShortcode'   => '', // not used: reviews are drawn by the theme from Trustindex's synced data (at_reviews())
	'instagramShortcode' => '',
	// About page fact box (CONTENT_SPEC 3). Unconfirmed rows stay hidden.
	'yearStarted'    => null,
	'filmBrands'     => 'LLumar, Garware and Saint-Gobain', // PPF (owner confirmed 2026-11-12)
	'sunfilmBrands'  => 'LLumar and Garware', // sun film (owner confirmed 2026-11-12)
	'coatingBrands'  => null,
	'warranty'       => null,
	'certifications' => null,
	'team'           => null,
);

/*
 * Google reviews shown on the home page, copied by hand from the Business
 * Profile with the client's permission (TRD 6.2). Each: name, stars, date, text.
 * Empty = the reviews strip is not shown.
 */
const AT_REVIEWS = array();

/*
 * Instagram reels: id (from instagram.com/reel/<id>/), thumb (uploaded cover
 * image URL), caption. Empty = an Instagram follow card is shown instead.
 */
const AT_REELS = array();

/*
 * Instagram reels for the home page and gallery (parts/instagram.php). Instagram's
 * embeds hit a login wall for this account, so each reel is shown as the theme's
 * own card: save a 9:16 screenshot of the reel as assets/img/reels/<shortcode>.webp
 * (e.g. DfUgf8Pv2Z_.webp). Links without a cover are skipped; none = follow panel.
 */
const AT_INSTA_POSTS = array(
	'https://www.instagram.com/reel/DfUgf8Pv2Z_/',
	'https://www.instagram.com/reel/DfR7Y5VPK9S/',
	'https://www.instagram.com/reel/DfPUuPipgdT/',
	'https://www.instagram.com/reel/DfKJthGMP1_/',
);

/*
 * Prices by car size (CLIENT). Each service: array( 'Hatchback' => 'From Rs. ...', ... ).
 * null = the price table is replaced by "what affects the price" + quote CTA.
 */
const AT_PRICES = array(
	'ppf'     => null,
	'ceramic' => null,
);

at_editable( 'AT_SITE' );
