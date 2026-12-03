<?php
/**
 * Page copy and FAQs (CONTENT_SPEC 3-4). Answer-first, keyword-led but written
 * for people: each service page targets its own search terms ("PPF in
 * Hyderabad", "sun film for car", "rat mesh for car"...) in headings, the
 * direct answer and the FAQs. No numbers or claims the client has not
 * confirmed: price, duration, brand and warranty questions point to a quote
 * until AT_SITE / AT_PRICES are filled in. Every FAQ set is unique to its page.
 *
 * Services (owner's list, 2026-11-04): PPF, sun film, ceramic coating,
 * graphene coating, exterior and interior detailing, rat mesh, alloy painting,
 * caliper painting (split from alloy 2026-11-07). Paint correction is part of
 * exterior detailing now. 'kw' = the exact search phrase the page targets; it is
 * the link text wherever the site links to that page.
 */

const AT_SERVICES_BASE = array(
	'ppf'       => array(
		'name'    => 'Paint protection film (PPF)',
		'short'   => 'PPF',
		'anchor'  => 'ppf',
		'kw'      => 'best PPF in Hyderabad',
		'benefit' => 'Clear, self-healing film that takes stone chips and scratches instead of your paint.',
		'answer'  => 'Paint protection film (PPF) is a clear, flexible urethane film fitted over your car\'s paint to shield it from stone chips, scratches, bird droppings and swirl marks. Good films heal light swirls with heat and keep the factory paint looking new.',
		'who'     => 'New-car owners, cars that do highway kilometres, and anyone who wants the factory paint kept as it is.',
		'steps'   => array(
			'Inspect the paint and agree the coverage: full body, front end or selected panels.',
			'Wash and decontaminate the paint so nothing is trapped under the film.',
			'Polish out defects first where needed, because the film keeps whatever is beneath it.',
			'Fit the film panel by panel, with edges wrapped where the panel allows.',
			'Let the film settle, inspect it under studio lights and hand over care instructions.',
		),
	),
	'sunfilm'   => array(
		'name'    => 'Sun control films',
		'short'   => 'Sun Control Films',
		'anchor'  => 'sun-film',
		'kw'      => 'best sun film for car in Hyderabad',
		'benefit' => 'Heat and UV-rejecting sun protection films for a cooler cabin and less glare.',
		'answer'  => 'Sun control films (also called sun protection films, sun film or window film) are thin, sun-protective films fitted to the inside of your car\'s glass to cut heat, block UV rays and reduce glare, so the cabin stays cooler, the AC works less and the dashboard and seats fade more slowly.',
		'who'     => 'Anyone who parks in the Hyderabad sun, drives long daytime hours, or wants to protect leather and the dashboard from UV.',
		'steps'   => array(
			'Check your glass and explain the film options and their light-transmission (VLT) ratings.',
			'Clean the glass inside and out and remove any old film and glue.',
			'Cut the film to the exact shape of each window.',
			'Heat-form the film to the curve of the glass and fit it from the inside.',
			'Squeegee out the water, check every edge and tell you how long to keep the windows up.',
		),
	),
	'ceramic'   => array(
		'name'    => 'Ceramic coating',
		'short'   => 'Ceramic',
		'anchor'  => 'ceramic-coating',
		'kw'      => 'best ceramic coating in Hyderabad',
		'benefit' => 'Deep gloss and a water-repelling surface that is far easier to wash.',
		'answer'  => 'Ceramic coating is a liquid layer that bonds to your car\'s clear coat and hardens into a glossy, water-repelling shell, so the car stays cleaner, washes faster and is better protected from UV fading and chemical stains.',
		'who'     => 'Owners who want lasting gloss and easy washing. It does not stop stone chips; pair it with PPF for that.',
		'steps'   => array(
			'Wash and decontaminate the paint (iron and tar removal).',
			'Machine-polish the paint, because the coating locks in the finish beneath it.',
			'Wipe the panels down so the coating bonds to bare clear coat.',
			'Apply and level the coating panel by panel.',
			'Let it cure indoors, inspect under lights and hand over care instructions.',
		),
	),
	'graphene'  => array(
		'name'    => 'Graphene coating',
		'short'   => 'Graphene',
		'anchor'  => 'graphene-coating',
		'kw'      => 'best graphene coating in Hyderabad',
		'benefit' => 'A ceramic-type coating with graphene added for extra slickness and fewer water spots.',
		'answer'  => 'Graphene coating is a paint coating that adds graphene (usually graphene oxide) to a ceramic-type formula. Like ceramic coating it bonds to the clear coat for gloss and easy washing; makers add graphene for a slicker finish, less water spotting and better resistance to heat.',
		'who'     => 'Owners who want the newest generation of coating, cars parked in strong sun, and dark colours that show water spots easily.',
		'steps'   => array(
			'Wash and decontaminate the paint, wheels and glass.',
			'Machine-polish the paint so the coating seals a clean, glossy finish.',
			'Wipe every panel down to remove polishing oils.',
			'Apply the graphene coating panel by panel and level it by hand.',
			'Let it cure indoors, inspect under lights and hand over care instructions.',
		),
	),
	'detailing' => array(
		'name'    => 'Exterior and interior detailing',
		'short'   => 'Detailing',
		'anchor'  => 'car-detailing',
		'kw'      => 'best exterior and interior car detailing in Hyderabad',
		'benefit' => 'Foam wash, paint polishing and a deep cabin clean that bring the whole car back.',
		'answer'  => 'Exterior and interior detailing is a deep clean and restoration of the whole car: foam wash, decontamination and machine polishing (paint correction) outside, and vacuuming, steam cleaning, stain removal and leather care inside.',
		'who'     => 'Cars that look dull or swirled, cabins with stains or smells, used cars you have just bought, and cars due for PPF or a coating.',
		'steps'   => array(
			'Inspect the car with you and agree exactly what is included.',
			'Exterior: foam wash, decontaminate, and clean wheels, arches and door shuts.',
			'Machine-polish the paint to remove swirls and haze and bring back gloss.',
			'Interior: vacuum, steam-clean seats and carpets, treat stains, condition leather and clean trim and glass.',
			'Protect, inspect under studio lights and hand over.',
		),
	),
	'ratmesh'   => array(
		'name'    => 'Rat mesh installation',
		'short'   => 'Rat Mesh',
		'anchor'  => 'rat-mesh',
		'kw'      => 'car rat mesh in Hyderabad',
		'benefit' => 'Metal mesh over the entry points rats use, so they cannot reach your wiring.',
		'answer'  => 'Rat mesh installation (anti-rat or rodent protection mesh) closes the openings rats use to get into your car\'s engine bay and air intakes with a fine, rust-resistant metal mesh, so they cannot nest under the bonnet or chew through wiring and pipes.',
		'who'     => 'Cars parked outdoors or in shared basements, cars that stand unused for days, and anyone who has already had a rat bite a wire.',
		'steps'   => array(
			'Inspect the engine bay and underbody for entry points, nests and existing damage.',
			'Clean the area so the mesh sits flush.',
			'Cut and shape the mesh to each opening of your model.',
			'Fit it with clips, ties and existing fixings, keeping airflow and moving parts clear.',
			'Check the result with you and point out any damage that needs a mechanic.',
		),
	),
	'alloy'     => array(
		'name'    => 'Alloy wheel painting',
		'short'   => 'Alloy Paint',
		'anchor'  => 'alloy-paint',
		'kw'      => 'best alloy paint in Hyderabad',
		'benefit' => 'Faded or scuffed alloys repainted in gloss black, gunmetal or your own colour.',
		'answer'  => 'Alloy wheel painting gives your wheels a new colour or a fresh finish. Each wheel is cleaned, keyed, primed and painted in the colour and finish you choose, from gloss black to gunmetal or bronze, then sealed with a protective clear coat.',
		'who'     => 'Owners who want a new look for their wheels, and wheels with faded, chipped or peeling paint or light kerb scuffs.',
		'steps'   => array(
			'Agree the colour and finish and check each wheel for kerb damage and corrosion.',
			'Take the wheels off, then deep-clean and degrease them.',
			'Smooth light scuffs, key the surface and mask the tyre and valve.',
			'Apply primer, colour coats and a protective clear coat.',
			'Cure, refit and tighten the wheels, and check everything before handover.',
		),
	),
	'caliper'   => array(
		'name'    => 'Brake caliper painting',
		'short'   => 'Caliper Painting',
		'anchor'  => 'caliper-painting',
		'kw'      => 'best caliper painting in Hyderabad',
		'benefit' => 'Red, yellow or any colour on your brake calipers, in heat-resistant paint.',
		'answer'  => 'Brake caliper painting gives your calipers a bold colour behind the wheel spokes. Calipers are cleaned, degreased and masked, then painted with high-temperature caliper paint made for brakes, so the colour lasts and the brakes work exactly as before.',
		'who'     => 'Owners who want a sportier look, and calipers that have rusted or discoloured from brake heat and dust.',
		'steps'   => array(
			'Agree the colour and check the calipers for corrosion and damage.',
			'Take the wheels off, then deep-clean and degrease the calipers.',
			'Mask the pads, rotors, rubber seals, brake lines and sensors.',
			'Apply heat-resistant caliper paint in thin, even coats.',
			'Cure, refit and tighten the wheels, and check everything before handover.',
		),
	),
);

/*
 * One page per service (templates/service.php). photo = assets/img/photos/<photo>.webp
 * with its credit in AT_PHOTOS; demo = optional drag-to-compare illustration
 * (parts/demo.php); compare = AT_COMPARE table key; pair = related services.
 * intro, benefits and options carry the page's long-tail keywords.
 */
const AT_SERVICE_PAGES_BASE = array(
	'ppf'       => array(
		'h1'       => 'Paint Protection Film (PPF) in Hyderabad',
		'photo'    => 'ppf',
		'alt'      => 'Installer squeegeeing clear paint protection film onto a car bonnet',
		'how_h'    => 'How paint protection film works',
		'how'      => array(
			'PPF is a thin, clear layer of thermoplastic polyurethane (TPU). It flexes and absorbs the impact of grit and small stones that would otherwise chip the paint, and on films with a self-healing top coat, light swirl marks fade with warmth from the sun or warm water.',
			'It can be gloss, to keep the factory shine, or matte, to give gloss paint a satin look. Full-body PPF covers every painted panel; a front-end kit covers the bumper, bonnet, fenders and mirrors, which take most of the hits on Hyderabad roads and the ORR.',
		),
		'benefits' => array(
			array( 'Stops stone chips', 'The film takes the impact of grit, gravel and road debris instead of your paint.' ),
			array( 'Self-healing finish', 'Light swirls and wash marks fade with heat on self-healing films.' ),
			array( 'Keeps resale value', 'Original, unchipped factory paint is worth more when you sell.' ),
			array( 'UV and stain protection', 'Bird droppings, tree sap and sun are kept off the clear coat.' ),
		),
		'options_h' => 'PPF coverage options',
		'options'  => array(
			array( 'Full-body PPF', 'Every painted panel wrapped, for complete protection of a new car.' ),
			array( 'Front-end PPF', 'Bumper, bonnet, fenders and mirrors: the areas that chip first.' ),
			array( 'Matte PPF', 'Turns gloss paint satin, or protects factory matte paint.' ),
			array( 'High-impact areas', 'Door edges, door-handle cups, sills and the boot loading lip.' ),
		),
		'brands'   => 'filmBrands',
		'demo'     => 'ppf',
		'factors'  => array( 'Car size: hatchback, sedan or SUV', 'Film grade and finish (gloss or matte)', 'Coverage: full body, front end or selected panels', 'Condition of the paint today' ),
		'care'     => array( 'Hand wash with a pH-neutral car shampoo and a soft microfibre mitt.', 'Keep pressure-washer jets at a distance and away from film edges.', 'Remove bird droppings and tree sap soon, before they bake in the sun.', 'Skip abrasive polishes and automatic brush washes.' ),
		'compare'  => 'ppf-ceramic',
		'pair'     => array( 'ceramic', 'graphene', 'sunfilm' ),
	),
	'sunfilm'   => array(
		'h1'       => 'Sun Control Films',
		'photo'    => 'sunfilm',
		'alt'      => 'Side windows of a green car fitted with window film',
		'how_h'    => 'How sun control films work',
		'how'      => array(
			'Sunlight brings in heat (infrared), UV rays and glare through the glass. A sun control film reflects or absorbs a share of each before it reaches the cabin, which is why these films are also called sun protection films. Better films, such as ceramic and other heat-rejection films, cut infrared heat while staying light, so you keep a clear view out.',
			'Indian rules set minimum visible-light levels for car glass, so darker is not always allowed. We help you choose a film that keeps within the limits and show you its visible light transmission (VLT) rating before we fit it.',
		),
		'benefits' => array(
			array( 'Cooler cabin', 'Less heat comes through the glass, so the car cools down faster.' ),
			array( 'UV protection', 'Blocks most UV rays that fade the dashboard and seats and burn skin.' ),
			array( 'Less glare', 'Easier daytime driving, with less squinting at the screen and road.' ),
			array( 'Safer glass', 'The film helps hold shattered glass together in an accident.' ),
		),
		'options_h' => 'Types of sun control films',
		'options'  => array(
			array( 'Clear heat-rejection film', 'Cuts heat and UV with almost no change to how the glass looks.' ),
			array( 'Ceramic window film', 'High heat rejection without metal, so phone and GPS signals stay strong.' ),
			array( 'Windscreen film', 'A clear, high-VLT film for the windscreen to cut heat on the dashboard.' ),
			array( 'Sunroof film', 'Takes the heat out of the panoramic roof on the hottest days.' ),
		),
		'brands'   => 'sunfilmBrands',
		'demo'     => null,
		'factors'  => array( 'Number of windows and size of the glass', 'Film type: clear, ceramic or standard', 'Windscreen and sunroof included or not', 'Removal of any old film' ),
		'care'     => array( 'Keep the windows rolled up for the first few days while the film dries.', 'Small water haze under the film is normal and clears as it cures.', 'Clean the glass with a soft cloth and an ammonia-free cleaner.', 'Avoid sharp objects, stickers and scrapers on the film side.' ),
		'compare'  => false,
		'pair'     => array( 'ppf', 'ceramic', 'detailing' ),
	),
	'ceramic'   => array(
		'h1'       => 'Ceramic Coating in Hyderabad',
		'photo'    => 'ceramic',
		'alt'      => 'Front of a glossy black sedan with deep reflections in the paint',
		'how_h'    => 'How ceramic coating works',
		'how'      => array(
			'A ceramic coating (often based on silicon dioxide, SiO2) bonds chemically to the clear coat and cures into a hard, slick layer. Water beads and runs off, taking dirt with it, so the car stays cleaner between washes.',
			'The coating also adds depth to the colour and helps guard the paint against UV fading, bird droppings and chemical stains. It is not a shield against stone chips; that is what PPF is for. Ceramic coating can also go on top of PPF, wheels and glass.',
		),
		'benefits' => array(
			array( 'Deep, lasting gloss', 'Polished paint sealed in, with a wet-look shine that lasts.' ),
			array( 'Easy washing', 'Water and dirt slide off, so washing takes a fraction of the time.' ),
			array( 'UV and stain protection', 'Guards against sun fading, bird droppings and hard-water marks.' ),
			array( 'No more waxing', 'One coating replaces regular wax and sealant jobs.' ),
		),
		'options_h' => 'What we can coat',
		'options'  => array(
			array( 'Paint', 'All painted panels, polished first for the best finish.' ),
			array( 'Over PPF', 'Coating on top of the film for gloss and easier washing.' ),
			array( 'Wheels and calipers', 'Brake dust and grime wash off far more easily.' ),
			array( 'Glass and trim', 'Rain beads off the glass; plastic trim stays dark.' ),
		),
		'brands'   => 'coatingBrands',
		'demo'     => 'ceramic',
		'factors'  => array( 'Car size: hatchback, sedan or SUV', 'The coating you choose', 'How much polishing the paint needs first', 'Condition of the paint today' ),
		'care'     => array( 'Wash every week or two using the two-bucket method and a pH-neutral shampoo.', 'Dry with a clean, plush microfibre towel to avoid water spots.', 'Avoid automatic brush washes and harsh detergents.', 'Come back for a check-up so we can top up the coating when it needs it.' ),
		'compare'  => 'ppf-ceramic',
		'pair'     => array( 'graphene', 'ppf', 'detailing' ),
	),
	'graphene'  => array(
		'h1'       => 'Graphene Coating in Hyderabad',
		'photo'    => 'graphene',
		'alt'      => 'Close-up of a glossy blue car bonnet with sharp reflections',
		'how_h'    => 'How graphene coating works',
		'how'      => array(
			'Graphene is a sheet of carbon one atom thick. In car coatings it is added, usually as graphene oxide, to a ceramic-type base. The coating bonds to the clear coat just like a ceramic coating and cures into a hard, glossy, water-repelling layer.',
			'Coating makers add graphene for a slicker surface, less water spotting and better heat resistance, which suits cars parked in the Hyderabad sun and dark colours that show marks. As with any coating, it does not stop stone chips; combine it with PPF for that.',
		),
		'benefits' => array(
			array( 'Fewer water spots', 'Water sheets off rather than drying in beads that leave marks.' ),
			array( 'Very slick finish', 'Dust and dirt struggle to stick, so the car stays cleaner.' ),
			array( 'Rich gloss', 'Deep, glassy shine, especially on black and dark colours.' ),
			array( 'Built for heat', 'Made to cope with strong sun and high panel temperatures.' ),
		),
		'options_h' => 'Graphene coating options',
		'options'  => array(
			array( 'Paint coating', 'Full graphene coating of every painted panel after polishing.' ),
			array( 'Over PPF', 'Graphene on top of the film for gloss and easy cleaning.' ),
			array( 'Wheels', 'Helps brake dust rinse off the wheel faces.' ),
			array( 'Maintenance top-up', 'A check-up and top coat to keep the finish at its best.' ),
		),
		'brands'   => 'coatingBrands',
		'demo'     => null,
		'factors'  => array( 'Car size: hatchback, sedan or SUV', 'The graphene coating you choose', 'How much polishing the paint needs first', 'Extra areas: wheels, glass, over PPF' ),
		'care'     => array( 'Keep the car dry and unwashed for the first few days while the coating cures.', 'Wash with a pH-neutral shampoo and the two-bucket method.', 'Dry with a clean microfibre towel; never wipe dust off dry paint.', 'Avoid automatic brush washes and strong degreasers.' ),
		'compare'  => 'ceramic-graphene',
		'pair'     => array( 'ceramic', 'ppf', 'detailing' ),
	),
	'detailing' => array(
		'h1'       => 'Exterior and Interior Car Detailing in Hyderabad',
		'photo'    => 'detailing',
		'alt'      => 'Detailer hand-polishing the bonnet of a race car',
		'how_h'    => 'What exterior and interior detailing covers',
		'how'      => array(
			'Exterior detailing goes far beyond a car wash. A snow-foam pre-wash lifts grit before anything touches the paint, then iron and tar removers and a clay bar take out what washing leaves behind. Machine polishing (paint correction) removes swirl marks, haze and light scratches so the paint reflects clearly again.',
			'Interior detailing works into the seat fabric, carpet pile, leather grain, vents and seams, where dust, sweat, spills and smells settle. Steam loosens dirt and helps kill odour-causing bacteria, and the right cleaner for each surface keeps leather soft and plastics from fading.',
		),
		'benefits' => array(
			array( 'Swirl and scratch removal', 'Paint correction takes out swirl marks, haze and light scratches.' ),
			array( 'A fresh, clean cabin', 'Stains, dust, smells and sticky surfaces deep-cleaned away.' ),
			array( 'Better resale value', 'A detailed car looks cared for and sells faster.' ),
			array( 'Ready for protection', 'The ideal base for PPF, ceramic or graphene coating.' ),
		),
		'options_h' => 'Detailing packages',
		'options'  => array(
			array( 'Exterior detailing', 'Foam wash, decontamination, clay bar, wheels and arches, plus polish.' ),
			array( 'Paint correction', 'One-step polish or multi-stage machine correction for swirled paint.' ),
			array( 'Interior detailing', 'Vacuum, steam cleaning, stain and odour treatment, leather care.' ),
			array( 'Full car detailing', 'Everything outside and inside in one visit.' ),
		),
		'brands'   => null,
		'demo'     => 'detailing',
		'factors'  => array( 'Car size: hatchback, sedan or SUV', 'Condition of the paint and the cabin', 'Polish level: one step or multi-stage', 'Fabric or leather seats, and stain level' ),
		'care'     => array( 'Wash with the two-bucket method so you do not put swirls back in.', 'Use soft microfibre mitts and towels, never a household cloth.', 'Vacuum the cabin and blot spills straight away.', 'Protect the corrected paint with a ceramic or graphene coating, or PPF.' ),
		'compare'  => false,
		'pair'     => array( 'ceramic', 'graphene', 'ppf' ),
	),
	'ratmesh'   => array(
		'h1'       => 'Rat Mesh Installation for Cars in Hyderabad',
		'photo'    => 'ratmesh',
		'alt'      => 'Open engine bay of a sedan showing the engine cover and wiring',
		'how_h'    => 'How rat mesh protects your car',
		'how'      => array(
			'Rats climb into engine bays for warmth and shelter, especially in cars parked outside or in basements, and chew wiring, rubber pipes and insulation. Some wire coatings make it worse, and one bite can leave a car that will not start, a warning light, or an expensive wiring harness repair.',
			'A rat mesh closes the gaps rats use to get in: openings under the bonnet, around the air intake and the cabin-air (blower) intake, and gaps at the underbody. The mesh is fine enough to stop rats and lets air through, so cooling and the AC keep working normally.',
		),
		'benefits' => array(
			array( 'Saves costly repairs', 'Chewed wiring harnesses and sensors cost far more than prevention.' ),
			array( 'No nests or smells', 'Rats cannot nest on the engine or in the AC intake.' ),
			array( 'Airflow stays open', 'Fine mesh keeps rats out while air passes freely.' ),
			array( 'Rust-resistant metal', 'Made to last in heat, rain and engine-bay conditions.' ),
		),
		'options_h' => 'Rat protection options',
		'options'  => array(
			array( 'Engine bay mesh', 'Mesh across the openings that lead under the bonnet.' ),
			array( 'Air intake guard', 'Mesh over the engine and cabin-air intakes, where rats often nest.' ),
			array( 'Underbody mesh', 'Gaps at the underbody and wheel arches closed off.' ),
			array( 'Wiring protection', 'Exposed wiring wrapped where the mesh cannot reach.' ),
		),
		'brands'   => null,
		'demo'     => null,
		'factors'  => array( 'Your car model and its engine-bay layout', 'Number of openings to close', 'Underbody mesh included or not', 'Any cleaning of an existing nest' ),
		'care'     => array( 'Open the bonnet now and then and look for droppings or nesting material.', 'Keep food and wrappers out of the car and the parking spot.', 'Tell any mechanic about the mesh before they work on the car.', 'If a warning light comes on, have the wiring checked straight away.' ),
		'compare'  => false,
		'pair'     => array( 'detailing', 'sunfilm', 'ppf' ),
	),
	'alloy'     => array(
		'h1'       => 'Alloy Wheel Painting in Hyderabad',
		'photo'    => 'alloy',
		'alt'      => 'Painted alloy wheel with a red brake caliper behind the spokes',
		'how_h'    => 'How alloy wheel painting works',
		'how'      => array(
			'Paint only lasts if the surface under it is clean and keyed. We take the wheels off, deep-clean and degrease them, remove loose paint and corrosion, smooth light kerb scuffs and mask the tyre and valve so only the wheel takes paint.',
			'Each wheel then gets primer, colour coats and a protective clear coat, and cures before it goes back on the car. That is why our customers call it the best alloy paint in Hyderabad: the finish is built in layers, not sprayed on the car.',
		),
		'benefits' => array(
			array( 'Fresh wheels', 'Faded, chipped or peeling alloy paint made new.' ),
			array( 'A new look', 'Gloss black, gunmetal or bronze wheels change the whole car.' ),
			array( 'Kerb scuffs smoothed', 'Light kerb rash is smoothed during preparation.' ),
			array( 'Your colour, your finish', 'Gloss, satin or matte, matched to the car or in contrast.' ),
		),
		'options_h' => 'Wheel colours and finishes',
		'options'  => array(
			array( 'Gloss black alloys', 'The most asked-for wheel colour change.' ),
			array( 'Gunmetal and bronze', 'Darker metallic shades that hide brake dust.' ),
			array( 'Body-matched colour', 'Wheels painted to match or contrast with the car.' ),
			array( 'Two-tone wheels', 'Contrasting colours for the face and the inner barrel.' ),
		),
		'brands'   => null,
		'demo'     => null,
		'factors'  => array( 'Wheel size and number of wheels', 'Colour and finish', 'Two-tone or single colour', 'Condition: kerb damage or corrosion' ),
		'care'     => array( 'Give the paint a few days to harden fully before any pressure wash.', 'Wash wheels with a pH-neutral wheel cleaner, not acid-based ones.', 'Use a soft brush for the wheel faces and a separate mitt from the paint.', 'A ceramic coating on the wheels makes brake dust easier to rinse off.' ),
		'compare'  => false,
		'pair'     => array( 'caliper', 'ceramic', 'detailing' ),
	),
	'caliper'   => array(
		'h1'       => 'Brake Caliper Painting in Hyderabad',
		'photo'    => 'alloy',
		'alt'      => 'Red painted brake caliper behind a white alloy wheel',
		'how_h'    => 'How brake caliper painting works',
		'how'      => array(
			'We take the wheels off so the calipers can be done properly, not sprayed through the spokes. Each caliper is deep-cleaned and degreased, loose rust is removed, and the pads, rotors, rubber seals, brake lines and sensors are masked.',
			'Calipers get high-temperature paint made for brakes, in thin even coats. Caliper painting is cosmetic: it does not change how the brakes work, and we never paint the parts that touch the rotor. Done this way, it is the best caliper painting in Hyderabad for a colour that stays bright.',
		),
		'benefits' => array(
			array( 'A sportier look', 'Red, yellow or blue calipers behind the spokes change the whole car.' ),
			array( 'Rust covered up', 'Corroded calipers cleaned up and sealed in heat-resistant paint.' ),
			array( 'Made for brake heat', 'High-temperature paint that does not fade or peel from braking.' ),
			array( 'Brakes untouched', 'Pads, rotors and seals are masked, so braking stays exactly the same.' ),
		),
		'options_h' => 'Caliper colours',
		'options'  => array(
			array( 'Classic red', 'The most asked-for caliper colour, with black or gunmetal wheels.' ),
			array( 'Yellow and orange', 'Bright colours that show through any spoke design.' ),
			array( 'Blue and green', 'Cooler shades, often matched to the body or interior stitching.' ),
			array( 'Your own colour', 'Any colour you choose, in gloss or satin.' ),
		),
		'brands'   => null,
		'demo'     => null,
		'factors'  => array( 'Number of calipers (front only or all four)', 'Caliper size and design', 'Colour', 'Condition: rust or old paint to remove' ),
		'care'     => array( 'Give the paint a few days to harden fully before any pressure wash.', 'Wash with a pH-neutral wheel cleaner, not acid-based ones.', 'Rinse brake dust off often so it does not bake onto the paint.', 'Pair with alloy wheel painting for a matched look.' ),
		'compare'  => false,
		'pair'     => array( 'alloy', 'ceramic', 'detailing' ),
	),
);

/*
 * Photos (theme assets/img/photos/<key>.webp), openly licensed from
 * Wikimedia Commons; credit shown in each figure caption. They show the type
 * of work, not Autortist (Auto-R-tist) cars: the gallery is the only place for our own work.
 * Each: author, licence, source page.
 */
const AT_PHOTOS = array(
	'ppf'       => array( 'Dmitry757', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:%D0%A3%D1%81%D1%82%D0%B0%D0%BD%D0%BE%D0%B2%D0%BA%D0%B0_%D0%B0%D0%BD%D1%82%D0%B8%D0%B3%D1%80%D0%B0%D0%B2%D0%B8%D0%B9%D0%BD%D0%BE%D0%B9_%D0%BF%D0%BB%D0%B5%D0%BD%D0%BA%D0%B8_%D0%BD%D0%B0_%D0%BA%D0%B0%D0%BF%D0%BE%D1%82.jpg' ),
	'sunfilm'   => array( 'Steevven1', 'CC BY 2.5', 'https://commons.wikimedia.org/wiki/File:Window_tint_car.jpg' ),
	'ceramic'   => array( 'William Stitt', 'CC0', 'https://commons.wikimedia.org/wiki/File:Front_of_new_black_Mercedes-Benz_(Unsplash).jpg' ),
	'graphene'  => array( 'Ryan Pouncy', 'CC0', 'https://commons.wikimedia.org/wiki/File:Close-up_classic_car_(Unsplash).jpg' ),
	'detailing' => array( 'Peter Castleton', 'CC BY 2.0', 'https://commons.wikimedia.org/wiki/File:Polish_(9293658561)_(2).jpg' ),
	'ratmesh'   => array( 'Magnus Bäck', 'Public domain', 'https://commons.wikimedia.org/wiki/File:BMW_Alpina_B5_E60_(2005)_engine_bay_(resized).jpg' ),
	'alloy'     => array( 'Adam Russell', 'CC BY-SA 2.0', 'https://commons.wikimedia.org/wiki/File:Red_Hot_Brakes_(5893323749).jpg' ),
);

/*
 * Home page "Which service do I need?" picker. General advice, true for any car.
 * Each: situation, answer, service keys to link.
 */
const AT_FINDER_BASE = array(
	array( 'My car is new', 'Protect the factory paint before it picks up chips and swirls. PPF stops stone chips; a ceramic or graphene coating adds gloss and easy washing. Many owners do both.', array( 'ppf', 'ceramic' ) ),
	array( 'I drive a lot on highways', 'Highway grit and stones chip bumpers, bonnets and mirrors first. PPF on the front end takes those hits instead of your paint.', array( 'ppf' ) ),
	array( 'The cabin gets too hot', 'A heat-rejection sun film cuts the heat and UV coming through the glass, so the cabin stays cooler and the AC works less.', array( 'sunfilm' ) ),
	array( 'I want gloss and easy washing', 'A ceramic or graphene coating seals polished paint in a slick, water-repelling layer. Graphene is the newer option and resists water spots.', array( 'ceramic', 'graphene' ) ),
	array( 'The paint is dull or the cabin is dirty', 'Exterior and interior detailing polishes out swirls and haze and deep-cleans the cabin in one visit.', array( 'detailing' ) ),
	array( 'Rats got into my engine', 'Rat mesh closes the openings rats use to reach the engine bay and air intakes, before they chew a wire.', array( 'ratmesh' ) ),
	array( 'I want my wheels to stand out', 'Painted calipers and recoloured alloys change the look of the whole car.', array( 'alloy', 'caliper' ) ),
);

// Comparison tables (parts/compare.php). General facts, no lifespans.
const AT_COMPARE = array(
	'ppf-ceramic'      => array(
		'caption' => 'PPF vs ceramic coating at a glance',
		'h2'      => 'PPF vs ceramic coating',
		'lead'    => 'PPF protects against chips and scratches; ceramic coating gives gloss and easy washing. Many owners combine them.',
		'head'    => array( '', 'PPF', 'Ceramic coating' ),
		'rows'    => array(
			array( 'What it is', 'A clear urethane film', 'A liquid coating that hardens on the paint' ),
			array( 'Stone chips and scratches', array( 'yes', 'Protects' ), array( 'no', 'Does not stop chips' ) ),
			array( 'Self-heals light swirls', array( 'yes', 'Yes, on films with a self-healing top coat' ), array( 'no', 'No' ) ),
			array( 'Gloss and water beading', array( 'yes', 'Good' ), array( 'yes', 'Best' ) ),
			array( 'UV fading and chemical stains', array( 'yes', 'Protects' ), array( 'yes', 'Protects' ) ),
			array( 'Ease of washing', array( 'yes', 'Good' ), array( 'yes', 'Best' ) ),
			array( 'Cost', 'Higher', 'Lower' ),
			array( 'Lifespan and warranty', 'Depends on the film; ask for its terms', 'Depends on the coating; ask for its terms' ),
		),
	),
	'ceramic-graphene' => array(
		'caption' => 'Graphene coating vs ceramic coating at a glance',
		'h2'      => 'Graphene coating vs ceramic coating',
		'lead'    => 'Both bond to the paint for gloss and easy washing. Graphene is the newer formula, made to reduce water spotting and cope with heat.',
		'head'    => array( '', 'Graphene coating', 'Ceramic coating' ),
		'rows'    => array(
			array( 'What it is', 'A ceramic-type coating with graphene added', 'A silica (SiO2) based coating' ),
			array( 'Gloss and slickness', array( 'yes', 'Very high' ), array( 'yes', 'High' ) ),
			array( 'Water spotting', array( 'yes', 'Less, as water sheets off' ), array( 'yes', 'Some, as water beads' ) ),
			array( 'UV and chemical stains', array( 'yes', 'Protects' ), array( 'yes', 'Protects' ) ),
			array( 'Stone chips', array( 'no', 'Does not stop chips' ), array( 'no', 'Does not stop chips' ) ),
			array( 'Cost', 'Usually higher', 'Usually lower' ),
			array( 'Lifespan and warranty', 'Depends on the coating; ask for its terms', 'Depends on the coating; ask for its terms' ),
		),
	),
);

const AT_WHY_BASE = array(
	array( 'One studio, every service', 'PPF, sun film, ceramic and graphene coating, detailing, rat mesh, alloy painting and caliper painting under one roof in Kollur.' ),
	array( 'Straight advice', 'We tell you whether your car needs PPF, a coating, both, or just a good polish.' ),
	array( 'Quotes on WhatsApp', 'Send your car model and the service you want and get a price without a visit.' ),
	array( 'Rated 4.9 on Google', 'Read what car owners say about us on Google, and see reels of our jobs on Instagram.' ),
);

/*
 * Nano Coating hub (templates/nano.php, client request 2026-11-09): the parent of
 * ceramic and graphene coating in the menu, plus interior nano coating.
 */
const AT_NANO_BASE = array(
	'h1'       => 'Nano Coating in Hyderabad',
	'answer'   => 'Nano coating is a liquid coating made of nano-sized particles that bonds to a surface and leaves a thin, hard, water-repelling layer. On the outside of the car it is ceramic coating or graphene coating for the paint; inside, nano coatings protect seats, dashboards and plastic trims from stains, spills and sun fading.',
	'alt'      => 'Front of a black car with glossy coated paint',
	'ext_h'    => 'Exterior nano coating: ceramic or graphene',
	'ext'      => 'Both are applied to polished paint, and can also go on glass, wheels and exterior trim. They add gloss, keep UV, bird droppings and tree sap off the clear coat and make washing far easier. Pick the coating that suits how you use the car.',
	'int_h'    => 'Interior nano coating',
	'int'      => 'A nano coating made for cabin materials, applied after a deep interior clean. It leaves a protective layer you cannot see or feel, so spills bead up and wipe off instead of soaking in.',
	'surfaces' => array(
		array( 'Seats', 'Leather and fabric seats resist coffee, food and dye stains, and leather is protected from drying out in the sun.' ),
		array( 'Dashboard', 'Less UV fading on the dashboard, and dust wipes off more easily.' ),
		array( 'Plastic trims', 'Door panels, the centre console and pillar trims stay easy to clean and keep their original finish.' ),
		array( 'Other surfaces', 'Steering wheel, gear knob and floor mats, where the material allows. We check each surface before coating it.' ),
	),
);

const AT_FAQS_BASE = array(
	'nano'      => array(
		array( 'What is nano coating for cars?', 'A liquid coating of nano-sized particles that bonds to a surface and leaves a thin, hard, water-repelling layer. Outside, it is a ceramic or graphene coating on the paint; inside, it protects seats, dashboards and trims from stains and fading.' ),
		array( 'Ceramic or graphene: which nano coating should I choose?', 'Both give gloss, UV protection and easy washing. Graphene coating is the newer formula and is made to reduce water spotting; ceramic coating is the proven choice and usually costs less. We recommend one after seeing your car and how you use it.' ),
		array( 'Can nano coating be used inside the car?', 'Yes. Interior nano coatings are made for leather and fabric seats, the dashboard, plastic trims, the steering wheel and floor mats. Spills bead up and wipe off instead of soaking in, and the surfaces fade less in the sun.' ),
		array( 'Is interior nano coating safe for leather seats?', 'Yes, when the coating is made for leather. It does not change how the leather looks or feels, and we test it on a hidden spot first.' ),
		array( 'Does nano coating stop scratches and stone chips?', 'No. A nano coating resists light wash marks, but it does not stop stone chips or deeper scratches. For that you need paint protection film (PPF), and many owners put a coating on top of the film.' ),
		array( 'How do I look after a nano-coated car?', 'Hand wash the outside with a pH-neutral shampoo and a soft mitt, and avoid automatic brush washes. Inside, wipe the coated surfaces with a damp microfibre cloth instead of strong cleaners.' ),
	),
	'home'      => array(
		array( 'Which is the best car detailing studio in Hyderabad?', 'The best studio is one that shows you its own work and is clear about the film, coating and warranty it uses. At Autortist (Auto-R-tist) in Kollur you can see our finished cars in the gallery and ask for the exact product and terms for your car before you book.' ),
		array( 'Why is Autortist (Auto-R-tist) called the best car detailing studio in Hyderabad?', 'Car owners pick Autortist (Auto-R-tist) in Kollur because every job is done by hand in our own studio: PPF fitted panel by panel, paint corrected before any coating, and the exact film or coating named in your quote. You can see real cars in our gallery and read our Google reviews before you book.' ),
		array( 'What services does Autortist (Auto-R-tist) offer?', 'Paint protection film (PPF), sun film, ceramic coating, graphene coating, exterior and interior detailing, rat mesh installation, alloy wheel painting and brake caliper painting, all at our studio in Kollur, Hyderabad.' ),
		array( 'How much does PPF cost in Hyderabad?', 'PPF price depends on the size of the car, the film you choose and how much of the car is covered. Send us your car model on WhatsApp and we will give you a price.' ),
		array( 'PPF or ceramic coating: which is better?', 'PPF is better for physical protection because it takes stone chips and scratches. Ceramic coating is better for gloss and easy washing but does not stop chips. Many owners put a ceramic or graphene coating on top of PPF to get both.' ),
		array( 'Sun film vs PPF: what is the difference?', 'They protect different parts of the car. Sun film goes on the glass and cuts heat, glare and UV inside the cabin. PPF is a thick, clear film on the paint that takes stone chips and scratches. They do not replace each other, so many owners in Hyderabad get both: PPF on the body and sun film on the windows.', 'what-is-paint-protection-film-ppf-and-how-does-it-work' ),
		array( 'Ceramic coating vs wax: which is better?', 'Wax gives a warm shine but wears off in weeks and has to be re-applied. A ceramic coating bonds to the paint, lasts far longer, resists UV and bird droppings better and makes washing easier. Wax is cheaper on day one; a coating is less work and better protection over time.', 'ceramic-coating-vs-wax-whats-better-for-your-car' ),
		array( 'Paint correction vs ceramic coating: what does my car need?', 'Paint correction removes swirls and light scratches by polishing the clear coat. A ceramic coating then seals that finish in. If your paint is dull or swirled, you need correction first, because a coating locks in whatever is underneath it. On new paint in good condition, a light polish and the coating are often enough.', 'paint-correction-vs-ceramic-coating-what-does-your-car-need' ),
		array( 'Glossy or matte PPF: which finish is best?', 'Both protect the paint in the same way; the difference is the look. Glossy PPF keeps or boosts the factory shine and suits most cars. Matte (satin) PPF turns gloss paint into a satin finish, or protects factory matte paint without making it shiny. Matte film should never be waxed or polished.', 'mahindra-xev-9s-ppf-glossy-vs-matte' ),
		array( 'DIY or professional car detailing: which is better?', 'A careful DIY wash keeps a car clean between visits. Machine polishing, paint correction, coatings and deep interior cleaning need the right tools, products and lighting, and mistakes such as holograms or burnt-through clear coat are expensive to fix. Do the weekly wash yourself and leave the restoration to a studio.', 'diy-vs-professional-car-detailing-whats-best-for-your-vehicle' ),
		array( 'Where is the studio and which areas do you serve?', 'The studio is at H.No 13-1/192/A/A/1, Plot No 9, Osman Nagar, Kollur, Hyderabad 500075, close to Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda and the Financial District. We work on cars from across Hyderabad.' ),
		array( 'Which brands does Autortist (Auto-R-tist) work with?', 'For film we fit LLumar, Garware and Saint-Gobain paint protection film, and LLumar and Garware sun film. For care products and consumables we work with brands including 3M, Norton (Saint-Gobain), Würth, Bardahl, Asian Paints PPG, Blue-Point and Puris. Your quote names the exact product for your car.' ),
		array( 'Is there a good car detailing studio near me in Hyderabad?', 'If you live in Kollur, Osman Nagar, Tellapur, Nallagandla, Gachibowli, Kokapet or the Financial District, Autortist (Auto-R-tist) is a short drive away, and owners come to us from across Hyderabad. Open the contact page and tap Get Directions to see the route from where you are.' ),
	),
	'services'  => array(
		array( 'Which car detailing service does my car need?', 'It depends on what bothers you most. Chips and scratches: PPF. Dull or swirled paint: detailing with paint correction. Gloss and easy washing: ceramic or graphene coating. A hot cabin: sun film. Rats in your parking: rat mesh. Not sure? Send photos of your car on WhatsApp and Autortist (Auto-R-tist) will tell you what it needs.' ),
		array( 'What should I do first on a new car in Hyderabad?', 'Protect the paint before the first stone chip. Most new-car owners in Hyderabad start with PPF on the front end or full body, sun film on the glass, and a ceramic or graphene coating on top, all in one visit to our Kollur studio.' ),
		array( 'Can I combine PPF and ceramic coating?', 'Yes, and it is the most popular setup. PPF goes on the areas that take chips, such as the bonnet, bumper and mirrors, and a ceramic or graphene coating goes over the film and the rest of the car for gloss and easy washing.' ),
		array( 'PPF, ceramic or graphene: which is best for Hyderabad roads?', 'PPF, if you want protection from stone chips, gravel and scratches on busy roads like the ORR. Ceramic and graphene coatings add gloss, UV protection and easy washing, but they do not stop chips. For full protection, choose PPF with a coating on top.' ),
		array( 'Can I book several services in one visit?', 'Yes. Detailing, coating, sun film, rat mesh and caliper painting are often done together, which saves a second trip. We plan the order of work so each step suits the next: paint correction first, then film, then coating.' ),
		array( 'Do you offer pick-up and drop in Hyderabad?', 'Ask us on WhatsApp with your location. We tell you what we can arrange for your car, especially from Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda and the Financial District, which are close to the studio.' ),
		array( 'How do I get a quote?', 'Send your car model and the service you want through the enquiry form or on WhatsApp. Autortist (Auto-R-tist) replies with a quote for your car, the exact product and its warranty terms.' ),
	),
	'ppf'       => array(
		array( 'How much does PPF cost by car size?', 'A hatchback costs less than a sedan, and a sedan less than an SUV, because the price follows the amount of film and labour. The film grade and coverage (full body or front end) also change the price. Send your car model for an exact figure.' ),
		array( 'How long does PPF installation take?', 'It depends on the car and the coverage: a front-end kit is quicker than full body, and the film needs time to settle before handover. We confirm the time with your quote.', 'how-long-does-ppf-installation-take' ),
		array( 'What warranty do I get on PPF?', 'The warranty comes from the film brand and grade you choose. We share the warranty terms of your film with your quote, before any work starts.' ),
		array( 'Is self-healing PPF really self-healing?', 'On films with a self-healing top coat, light swirls and fine scratches fade when the film is warmed by the sun or warm water. Deep cuts through the film do not heal and the panel may need re-filming.', 'self-healing-ppf-how-it-works' ),
		array( 'Does PPF turn yellow?', 'Good modern TPU films use UV-stable top coats and resist yellowing far better than older films. Low-grade film, strong sun and poor care can still discolour it, which is why the film choice matters.', 'why-does-ppf-turn-yellow' ),
		array( 'Glossy or matte PPF: which finish is best?', 'Both protect the paint in the same way; the difference is the look. Glossy PPF keeps or boosts the factory shine and suits most cars. Matte (satin) PPF turns gloss paint into a satin finish, or protects factory matte paint without making it shiny. Matte film should never be waxed or polished.', 'mahindra-xev-9s-ppf-glossy-vs-matte' ),
		array( 'PPF edge wrapping vs edge trimming: which is better?', 'Wrapping folds the film around the panel edges, so no film line shows and the edges are less likely to lift. Trimming cuts the film just short of the edge, which is quicker and easier to replace later. We tell you which panels on your car suit wrapping.', 'ppf-edge-wrapping-vs-edge-trimming' ),
		array( 'Saint-Gobain or Garware PPF: which is better?', 'Both are well-known PPF makers sold in India, and each has several grades. Compare the exact grade rather than the brand: film thickness, top coat, self-healing, stain resistance and the written warranty. We show you the grades we can fit with your quote.', 'saint-gobain-vs-garware-ppf' ),
		array( 'How thick should PPF be?', 'Thicker film soaks up more impact, but very thick film is harder to fit around curves and edges. The quality of the film and its top coat matters as much as the thickness. We tell you the thickness and grade of the film in your quote.', 'ppf-thickness-explained-more-micron-better-protection' ),
		array( 'How long does PPF last?', 'A good-quality PPF lasts for years with normal care: regular safe washing, no harsh chemicals and no pressure washer close to the edges. The written warranty from the film brand tells you exactly how long it is covered.', 'how-long-does-ppf-last-2' ),
		array( 'Can PPF be removed without damaging the paint?', 'Yes. PPF is removed with gentle heat so the adhesive lets go. On factory paint in good condition it comes off cleanly. Repainted or damaged panels can lift paint, so we check them first.', 'when-should-you-remove-or-replace-ppf' ),
		array( 'How do I choose the right PPF for my car?', 'Decide on coverage first (front end or full body), then the finish (gloss or matte), then the film grade: TPU film with a self-healing top coat and a written warranty. Then pick the studio by its finished work, not only the price.', 'how-to-choose-the-right-ppf-for-your-car' ),
		array( 'Do you fit PPF on bikes in Hyderabad?', 'Yes. We fit PPF on motorcycles and scooters as well as cars: the tank, fairings, side panels and other painted parts that take scratches from riding gear, keys and stones. The film is cut to the bike model and the price depends on how many panels you cover.', 'qj-motor-bike-ppf-installation-hyderabad' ),
		array( 'Sun film vs PPF: what is the difference?', 'They protect different parts of the car. Sun film goes on the glass and cuts heat, glare and UV inside the cabin. PPF is a thick, clear film on the paint that takes stone chips and scratches. They do not replace each other, so many owners in Hyderabad get both: PPF on the body and sun film on the windows.', 'what-is-paint-protection-film-ppf-and-how-does-it-work' ),
		array( 'Which PPF brands do you fit?', 'We fit LLumar, Garware and Saint-Gobain paint protection film. Each brand makes several grades, so your quote names the exact film, its finish (gloss or matte) and its warranty before we start.' ),
		array( 'Do you have affordable PPF options?', 'Yes. PPF price depends on the film grade and how much of the car is covered, so an affordable start is a front-end kit (bumper, bonnet, fenders and mirrors) in a standard grade, with full-body PPF in a premium grade at the top. Send us your car model on WhatsApp and we quote two or three options.' ),
		array( 'Where can I get PPF near Gachibowli?', 'At our studio in Kollur, a short drive from Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda and the Financial District. Every car is fitted indoors at the studio, not at your parking spot, so the film goes on dust-free.' ),
		array( 'Do you fit PPF on the Hyundai Creta Electric?', 'Yes. We fit PPF on the Creta Electric as on any car, either front end or full body, in gloss or matte. The guide below shows a Creta Electric PPF job from start to finish.', 'hyundai-creta-electric-ppf-installation-hyderabad' ),
		array( 'Is PPF worth it for a new car in Hyderabad?', 'Yes, if you want the paint to stay in showroom condition. New paint can pick up stone chips and swirl marks quickly on busy roads like the ORR, and PPF takes those hits instead. The best time is before the car has any marks, so book PPF in the first weeks after delivery.' ),
		array( 'Does PPF protect against stone chips?', 'Yes. PPF is made for exactly this: a stone that would chip the paint hits the film instead, and light scratches on films with a self-healing top coat fade away. Coatings do not do this. A very sharp or hard impact can still cut the film, which is why the grade of film matters.' ),
		array( 'What is TPU PPF, and how is it different from TPH?', 'TPU (thermoplastic polyurethane) is the material most good-quality PPF is made from: it is flexible, stretches around curves and, on many grades, self-heals light scratches. TPH (thermoplastic hydrocarbon) films are generally cheaper and less elastic. Your quote names the film material and grade.' ),
		array( 'My PPF has bubbles, lifted edges or is peeling: what should I do?', 'Tiny water bubbles after fitting are normal and clear on their own as the film dries and settles. Lifted edges, peeling corners or bubbles that stay need a look. Send us photos on WhatsApp and we tell you whether an edge can be re-tucked or the film on that panel needs replacing. Keep pressure washers away from edges and do not pick at a lifted corner.' ),
		array( 'How do I maintain matte PPF?', 'Wash matte PPF by hand with a pH-neutral, matte-safe shampoo and a soft mitt, and blot it dry. Never wax, polish or use gloss-boosting sprays, because they leave shiny patches that cannot be removed. Avoid automatic brush washes and wipe off bird droppings quickly.' ),
		array( 'Do you fit PPF on SUVs, hatchbacks and luxury cars?', 'Yes, on every body type: hatchbacks such as the Swift and Baleno, sedans, compact SUVs such as the Brezza, Nexon and Creta, larger SUVs such as the Thar, XUV700 and Fortuner, and luxury cars. The film is cut for your exact model, and you can choose front-end or full-body coverage.' ),
		array( 'How much does full body PPF cost in Hyderabad?', 'Full-body PPF costs more than a front-end kit because it covers every painted panel, and the price rises with car size and film grade. Send your car model on WhatsApp and we quote full body and front end side by side, with the exact film and warranty named.' ),
		array( 'Which are the best PPF brands in India?', 'LLumar, Garware and Saint-Gobain are PPF makers sold in India, and we fit all three. The brand matters less than the exact grade, so compare thickness, top coat, self-healing, stain resistance and the written warranty. Your quote shows the grades we can fit.', 'saint-gobain-vs-garware-ppf' ),
		array( 'Can damaged or old PPF be replaced?', 'Yes. A damaged panel can be re-filmed without redoing the whole car, and old or yellowed film can be removed with gentle heat and replaced. We check the paint under the film first, and repainted panels get extra care because paint can lift.', 'when-should-you-remove-or-replace-ppf' ),
	),
	'sunfilm'   => array(
		array( 'Is sun film legal for cars in Hyderabad?', 'Only light films within the legal limits. Indian rules (CMVR Rule 100) require at least 70% visible light through the windscreen and rear glass and 50% through the side windows, and Hyderabad traffic police fine dark black films. We fit clear and light heat-rejection films that stay within these limits and show you the rating before fitting.' ),
		array( 'Does sun film really reduce heat in Hyderabad summers?', 'Yes. A good heat-rejection film blocks a large share of the infrared heat and almost all UV coming through the glass, so the cabin heats up less when parked in the sun and the AC cools it faster. The exact figure depends on the film you choose.', 'mahindra-be6-sun-film-hyderabad' ),
		array( 'Clear sun film or dark sun film: which is better?', 'Clear or light ceramic film is better for most cars. It can reject heat as well as darker films because it works on infrared, not darkness, it stays legal, and it keeps night driving safe. Dark films are not allowed on Indian roads.' ),
		array( 'What is the best sun film for a car?', 'A clear or light ceramic (nano-ceramic) heat-rejection film. It gives strong heat and UV rejection, low glare, good visibility at night and no effect on phone, GPS or FASTag signals.', 'bmw-sun-film-installation-hyderabad' ),
		array( 'Sun film vs PPF: what is the difference?', 'They protect different parts of the car. Sun film goes on the glass and cuts heat, glare and UV inside the cabin. PPF is a thick, clear film on the paint that takes stone chips and scratches. They do not replace each other, so many owners in Hyderabad get both.', 'what-is-paint-protection-film-ppf-and-how-does-it-work' ),
		array( 'How much does car sun film cost in Hyderabad?', 'The price depends on the number and size of the windows, the film type and whether the windscreen and sunroof are included. Send us your car model on WhatsApp for a price.' ),
		array( 'How long before I can roll the windows down?', 'Keep the windows up for the first few days while the film dries and bonds to the glass. Small water haze under new film is normal and clears on its own. We tell you the exact time for the film we fit.' ),
		array( 'Do you fit LLumar and Garware sun film?', 'Yes. We fit LLumar and Garware sun control films, in clear heat-rejection, ceramic and standard grades. We show you the visible light (VLT) rating of the film before fitting, so it stays within the legal limits.' ),
		array( 'Is there an affordable sun film that still cuts heat?', 'Yes. Standard sun protection films are the affordable choice and still block most UV; ceramic films cost more and reject more heat without darkening the glass. Tell us your car on WhatsApp and we quote both, so you can choose for your budget.' ),
		array( 'What is IR heat rejection film for cars?', 'IR (infrared) heat rejection film blocks the infrared part of sunlight, which is a large part of the heat you feel, along with most UV. Good IR films do this while staying clear or light, so the glass is not darkened. We show you the infrared and visible light (VLT) ratings of the film before fitting.' ),
		array( 'Does sun film protect against UV rays?', 'Yes. Quality car films block almost all UV, which protects your skin on long drives and slows the fading of leather, the dashboard and trims. We confirm the UV rating of the film you choose.' ),
		array( 'Does sun film reduce glare while driving?', 'Yes. Film cuts bright sun glare, so long daytime drives are easier on the eyes. Choose a light or clear film so night visibility stays good and the glass stays within the legal VLT limits.' ),
		array( 'Can sun film go on the windscreen?', 'Yes, but only a clear film that lets through at least 70% of visible light, the CMVR Rule 100 limit for the windscreen. A clear windscreen film cuts heat and UV on the dashboard without affecting visibility. We show you the rating before fitting.' ),
		array( 'Why is my car cabin so hot in summer, and how do I cool it?', 'The glass lets the sun\'s heat in and the closed cabin traps it, so seats and the dashboard get very hot. Sun film on the glass cuts a large part of that heat. Add a windscreen sunshade and shade parking, and the car cools faster once the AC is on. Film also helps while you are driving.' ),
	),
	'ceramic'   => array(
		array( 'Is ceramic coating worth it in Hyderabad?', 'Yes, for most cars parked outdoors. Strong sun, dust and bird droppings dull paint quickly in Hyderabad. A ceramic coating adds UV protection, makes dust and grime wash off easily and keeps the gloss, so the car looks newer for longer with less effort.' ),
		array( 'How much does ceramic coating cost by car size?', 'The price depends on the size of the car, how much polishing the paint needs first and the coating you choose. Send your car model on WhatsApp for an exact price.' ),
		array( 'Can ceramic coating be done on a new car?', 'Yes, and a new car is the best time. New cars often pick up light marks in transport and at the showroom, so we check the paint and polish it first if needed, then coat it.' ),
		array( 'How long does ceramic coating last?', 'It depends on the coating, how often the car is washed and how it is washed. We give you the expected life and warranty of the coating you choose with your quote, and a maintenance wash keeps it performing.', 'how-often-should-you-get-ceramic-coating-done' ),
		array( 'Does ceramic coating stop scratches and stone chips?', 'No. A ceramic coating resists light wash marks and makes the paint easier to clean, but it is a thin layer and does not stop stone chips or deep scratches. For that you need PPF, which can be coated on top.' ),
		array( 'Ceramic coating vs wax: which is better?', 'Ceramic coating, for anyone who does not want to wax every few weeks. Wax gives a warm shine but wears off quickly. A coating bonds to the paint, lasts far longer, resists UV and bird droppings better and makes washing easier.', 'ceramic-coating-vs-wax-whats-better-for-your-car' ),
		array( 'Paint correction vs ceramic coating: what does my car need?', 'Usually both, in that order. Paint correction removes swirls and light scratches by polishing the clear coat, and the coating then seals that finish in. A coating on swirled paint locks the swirls in.', 'paint-correction-vs-ceramic-coating-what-does-your-car-need' ),
		array( 'How do I maintain a ceramic coating?', 'Wash every week or two with a pH-neutral shampoo using the two-bucket method, dry with a clean microfibre towel, and avoid automatic brush washes and harsh detergents. We give you aftercare instructions at handover.' ),
		array( 'Is there an affordable ceramic coating option?', 'Yes. The price depends on the coating, the number of layers and how much polishing the paint needs first. A single-layer coating after a one-step polish is the affordable option; multi-layer coatings after full paint correction last longer. We quote both on WhatsApp.' ),
		array( 'PPF vs ceramic coating: which should I choose?', 'Choose PPF to stop stone chips and scratches, and ceramic coating for gloss, UV protection and easy washing. They do different jobs, so many owners put PPF on the front end and a ceramic coating over the whole car, film included. If you can only pick one, PPF protects the paint better, and a coating is usually the more affordable start.' ),
		array( 'What does 9H mean for a ceramic coating?', '9H is the pencil-hardness grade that some coating makers quote. It describes how hard the cured coating is, not how scratch-proof your car will be. A coating of any hardness still does not stop stone chips or deep scratches, so judge a coating by its written warranty and the preparation behind it, not the number.' ),
		array( 'What does hydrophobic ceramic coating mean?', 'Hydrophobic means water-repelling. On a coated car, water forms tight beads and rolls off, taking dust and dirt with it, so the paint stays cleaner and washes faster. The effect lasts as long as the coating is looked after.' ),
		array( 'Is ceramic coating good for black cars?', 'Yes. Black and dark paint shows every swirl and water spot, so these cars gain the most from correction and a coating. We polish out the swirls first, then coat, which gives the deepest gloss. Dark cars still need safe washing.' ),
		array( 'Does ceramic coating protect against water spots and bird droppings?', 'It helps, but it does not remove marks already on the paint. Light spots are polished out during paint correction; the coating then makes new spots and droppings wipe off more easily and slows them from etching in. Wash bird droppings off soon, because they can mark even coated paint.' ),
		array( 'Will ceramic coating stop my paint fading in the Hyderabad sun?', 'It helps. A coating adds a UV-resistant layer that slows fading and oxidation, which is why it suits cars parked outdoors. Paint that is already faded or oxidised needs correction first; the coating then protects the restored finish.' ),
	),
	'graphene'  => array(
		array( 'Is graphene coating better than ceramic coating?', 'It can be, depending on what you want. Graphene coating is a ceramic-type formula with graphene added; its makers claim more slickness, less water spotting and better heat resistance. Both give strong gloss and easy washing. We explain the difference for your car and budget before you choose.' ),
		array( 'Is graphene coating good for Hyderabad weather?', 'Yes. Its main selling points, less water spotting and good heat resistance, suit cars parked in strong sun and washed with hard water, which is common in Hyderabad.' ),
		array( 'Can graphene coating go on top of PPF?', 'Yes. A graphene coating over PPF adds gloss, makes the film easier to wash and protects the film\'s top surface from stains.' ),
		array( 'Does graphene coating stop scratches and stone chips?', 'No coating stops stone chips. Graphene coating resists light wash marks better than bare paint, but for chips and deeper scratches you need PPF.' ),
		array( 'How much does graphene coating cost in Hyderabad?', 'The price depends on the size of the car, how much polishing the paint needs and the coating you choose. It usually costs a little more than a standard ceramic coating. Send your car model for an exact price.' ),
		array( 'How long does graphene coating last?', 'It depends on the product, how the car is used and how it is washed. We give you the expected life and warranty of your coating with the quote.' ),
		array( 'Is graphene coating affordable?', 'Graphene coating usually costs a little more than a comparable ceramic coating, and both come in grades from affordable to premium. We quote ceramic and graphene side by side for your car, so you can see the difference before you choose.' ),
		array( 'What is graphene coating for cars?', 'A graphene coating is a ceramic-type paint coating with graphene added. It bonds to the paint and forms a hard, slick, water-repelling layer that adds gloss and UV protection and, its makers say, resists water spots better. Like any coating, it does not stop stone chips.' ),
		array( 'Is graphene coating hydrophobic?', 'Yes. Water beads and rolls off a graphene-coated car, which keeps dust and dirt from sticking and makes washing quicker.' ),
	),
	'detailing' => array(
		array( 'What is the difference between a car wash and car detailing?', 'A car wash cleans the surface; detailing deep-cleans and restores. Detailing includes decontamination, clay bar and machine polishing outside, and steam cleaning, stain removal and leather care inside.', 'car-detailing-vs-car-wash-complete-guide-to-car-care' ),
		array( 'Can paint correction remove all scratches?', 'It removes swirl marks, haze and light scratches in the clear coat. A scratch that catches your fingernail has usually gone through the clear coat; polishing can soften it but not always remove it. We check every scratch before we start.', 'why-regular-paint-correction-keeps-your-car-looking-new' ),
		array( 'How do I get rid of dust and AC smell inside my car?', 'With a full interior detail: vacuuming and steam cleaning of seats, carpets, roof lining and vents, which is where dust and smells settle. In Hyderabad\'s dusty months this makes the biggest difference to how the cabin feels.', 'interior-detailing-tips-for-a-fresh-and-healthy-car-cabin' ),
		array( 'Should I detail my car after the monsoon?', 'Yes, it is one of the best times. Monsoon leaves mud in the underbody and wheel arches, water spots on the paint and damp, musty smells in carpets. A post-monsoon detail cleans and dries all of it before it causes rust or mould.' ),
		array( 'How often should a car be detailed?', 'Once or twice a year for most cars, with regular safe washes in between. Before selling, after buying a used car, after the monsoon and before PPF or coating are always good times.' ),
		array( 'DIY or professional car detailing: which is better?', 'Do the weekly wash yourself; leave restoration to a studio. Machine polishing, paint correction and deep interior cleaning need the right tools, products and lighting, and mistakes such as holograms or burnt-through clear coat are expensive to fix.', 'diy-vs-professional-car-detailing-whats-best-for-your-vehicle' ),
		array( 'How much does car detailing cost in Hyderabad?', 'The price depends on car size, the condition of the paint and cabin, and whether you want exterior, interior or both. Send us a few photos on WhatsApp for a quote.' ),
		array( 'What is included in interior car detailing?', 'Interior detailing includes vacuuming, steam cleaning of seats, carpets and roof lining, stain and odour treatment, leather care, and cleaning of trim, vents and glass. We confirm what your cabin needs when we inspect it.', 'interior-detailing-tips-for-a-fresh-and-healthy-car-cabin' ),
		array( 'How do I remove stains and bad smell from my car seats?', 'Stains and smells settle deep in the fabric or leather grain, so surface wiping rarely removes them. Steam cleaning and a stain treatment lift them out, and a deep interior clean also clears the dust and sweat residue behind many smells. Send us a photo of the stain on WhatsApp and we tell you what can be done.' ),
		array( 'How do I remove swirl marks, water spots and bird dropping marks from car paint?', 'These marks sit in the clear coat, so washing will not remove them. Machine polishing (paint correction) levels the surface and takes them out, and a coating or PPF afterwards helps keep new ones off. Marks that have gone through the clear coat can only be softened.', 'why-regular-paint-correction-keeps-your-car-looking-new' ),
		array( 'What is car rubbing and polishing, and is it safe for my paint?', 'Rubbing and polishing is the everyday name for machine polishing: a polisher and abrasive compound remove a very thin layer of clear coat to take out scratches and dullness. It is safe when the paint thickness is checked and the right pad and polish are used. Too much, too often thins the paint, so we correct only what the paint needs.' ),
		array( 'Why does my car paint lose its shine, and how do I bring it back?', 'Sun, dust, hard water and automatic brush washes dull the clear coat with fine swirls and oxidation. Paint correction polishes that layer back to a clean surface, and a ceramic or graphene coating then protects the gloss. Regular safe washing keeps it there.' ),
		array( 'How can I protect my dashboard from fading?', 'Sun film on the glass cuts the UV that fades dashboards, and an interior nano coating gives the dashboard and trims a protective layer that makes them easier to clean. Wipe with a damp microfibre cloth and use a sunshade when parked.' ),
	),
	'ratmesh'   => array(
		array( 'Why are rats such a problem for cars in Hyderabad?', 'Cars parked in open plots, apartment cellars and near drains are easy shelter for rats, especially in the monsoon. They climb into the warm engine bay to nest and chew wiring, rubber pipes and insulation, which can lead to costly sensor and wiring repairs.', 'rat-protection-for-cars-in-hyderabad' ),
		array( 'Does rat mesh really stop rats in cars?', 'Yes, it stops most entry. The mesh closes the openings rats normally use to reach the engine bay and air intakes. No method is perfect for every car, so we also show you the signs of rats to check for.', 'rat-protection-for-cars-in-hyderabad' ),
		array( 'Rat mesh or rat repellent spray: which is better?', 'Mesh, for lasting protection. Repellent sprays and ultrasonic devices wear off or rats get used to them. A metal mesh is a physical barrier that stays in place; some owners use a repellent as well for extra protection.' ),
		array( 'Will rat mesh affect engine cooling or the AC?', 'No. The mesh is fine enough to stop rats but lets air through, and we keep it clear of fans, belts and hot parts.' ),
		array( 'What are the signs of rats in my car?', 'Chewed wires or pipes, droppings or nesting material such as paper and leaves in the engine bay, a burning or foul smell from the vents, and warning lights after the car has been parked. If you see any of these, get the wiring checked and the car meshed.' ),
		array( 'Is rat bite damage covered by car insurance?', 'Sometimes. Some policies and add-ons cover rodent damage and some do not, so check your policy. Preventing the damage with mesh usually costs less than the repair or the claim.' ),
		array( 'How much does rat mesh installation cost?', 'It depends on your car model, how many openings need covering and whether underbody mesh is included. Send us your car model on WhatsApp for a price.' ),
		array( 'How do I stop rats from entering my car engine?', 'Close the ways in and remove the reasons to come. Rat mesh blocks the openings to the engine bay and air intakes. Also keep food and wrappers out of the car, avoid parking next to bins or drains when you can, and check under the bonnet regularly. The mesh is the part that keeps working while the car is parked.', 'rat-protection-for-cars-in-hyderabad' ),
		array( 'Rats damaged my car wiring: what should I do?', 'Do not keep driving if you see chewed wires, since a short circuit can cause bigger damage. Have the harness checked and repaired by a qualified auto electrician, then get rat mesh fitted so it does not happen again. Check your insurance policy for rodent cover as well.' ),
		array( 'Does rat mesh protect wiring and AC pipes?', 'The mesh keeps rats from reaching the engine bay, so they cannot get to the wiring and the rubber and AC pipes there. Where wiring is exposed and the mesh cannot reach it, we wrap it for extra protection.' ),
	),
	'alloy'     => array(
		array( 'Which colours can I choose for my alloys?', 'Almost any: gloss black, gunmetal, bronze, white, silver or a colour matched to the body, in gloss, satin or matte. Black or gunmetal alloys with red calipers are the most asked-for look at our Kollur studio.' ),
		array( 'Can you repair kerb rash before painting?', 'Light scuffs and kerb rash are smoothed during preparation. Bent or cracked wheels need a wheel specialist first, and we will tell you if that is the case.' ),
		array( 'Do you take the wheels off to paint them?', 'Yes. Each wheel comes off the car so it can be cleaned, keyed, masked and painted evenly, including the edges of the spokes.' ),
		array( 'Will painted alloys chip?', 'Painted alloys are sealed with a protective clear coat. Like factory paint they can still chip from kerbs or stones, and touch-ups are possible. Wash them with a pH-neutral wheel cleaner to keep the finish.' ),
		array( 'How much does alloy wheel painting cost in Hyderabad?', 'The price depends on wheel size, the number of wheels, the finish and any repairs needed. Send us your car model and wheel size on WhatsApp for a price.' ),
		array( 'Can I change the colour of my alloy wheels?', 'Yes. Alloy wheel colour change is a full repaint: we clean, key, paint and clear-coat each wheel in your chosen colour and finish. Wheel size, the number of wheels and any repairs decide the price, so send your car model and wheel size on WhatsApp.' ),
		array( 'Can old or damaged alloys be restored instead of replaced?', 'Often, yes. Faded, peeling or scuffed paint and light kerb rash can be smoothed and the wheel repainted so it looks new. Bent, cracked or structurally damaged wheels need a wheel specialist first.' ),
	),
	'caliper'   => array(
		array( 'Is brake caliper painting safe?', 'Yes, when it is done properly. We use high-temperature caliper paint and mask the pads, rotors, seals and sensors, so nothing changes in how the brakes work.' ),
		array( 'Which colours can I choose for my calipers?', 'Almost any: red, yellow, blue, orange, green or a colour you choose, in gloss or satin. Red calipers with black or gunmetal alloys are the most asked-for look.' ),
		array( 'Will caliper paint fade or peel from brake heat?', 'Not when the right paint is used. Caliper paint is made for high temperatures, and we degrease and key the caliper first so the paint bonds properly. Avoid harsh wheel acids when washing to keep the colour.' ),
		array( 'Do you take the wheels off to paint the calipers?', 'Yes. The wheels come off so the calipers can be cleaned, masked and painted properly, instead of being sprayed through the spokes.' ),
		array( 'How much does caliper painting cost in Hyderabad?', 'The price depends on how many calipers, their size and their condition. Send us your car model on WhatsApp for a price.' ),
		array( 'Can I get red brake calipers painted on any car?', 'On most cars, yes. We paint calipers red or any other colour as long as the pads, rotors and sensors can be masked. Send your car model and wheel size on WhatsApp and we confirm.' ),
		array( 'How long does brake caliper paint last?', 'It lasts as long as the preparation and paint hold up: a degreased, keyed caliper, heat-resistant paint and gentle wheel cleaners. Harsh acidic wheel cleaners and very hard driving shorten it.' ),
	),
	'gallery'   => array(
		array( 'Are these real cars from your studio?', 'Yes. Every case study is a car worked on at the Autortist (Auto-R-tist) studio in Kollur, Hyderabad, with what we did and the film or coating we used. Some pictures are illustrated graphics rather than photographs of the finished car. For the newest photos, see @auto_r_tist on Instagram.' ),
		array( 'Can I see work on my car model?', 'Yes. Message us your car model on WhatsApp. If we have worked on the same or a similar car, we will send you the photos.' ),
		array( 'How long does a typical job take?', 'It depends on the service and the car: a sun film or detail is quicker than full-body PPF with a coating. Each case study says what the job involved, and we confirm the time with your quote.' ),
		array( 'Do you share progress photos while my car is with you?', 'Yes, ask for it when you book and we will send updates on WhatsApp while we work.' ),
		array( 'How do I get the same result on my car?', 'Send your car model and the case study you liked on WhatsApp. We tell you what your car needs for the same finish and give you a quote.' ),
	),
	'testimonials' => array(
		array( 'What do customers say about Autortist (Auto-R-tist)?', 'Read it in their own words: the customer videos and our Google reviews, with the overall rating, are on this page, and every review is on our Google Business Profile.' ),
		array( 'Are these reviews real?', 'Yes. The reviews on this page come straight from our Google Business Profile, and the videos are from car owners we have worked for.' ),
		array( 'How can I leave a review?', 'Tap Write a review on this page. It opens our Google Business Profile, where you can rate the studio and describe your job.' ),
		array( 'Can I send a video about my car?', 'Yes. Send it to us on WhatsApp and, with your permission, we will add it to this page.' ),
	),
	'about'     => array(
		array( 'Who runs Autortist (Auto-R-tist)?', 'Autortist (Auto-R-tist) is run by its own detailing team from the studio in Osman Nagar, Kollur, Hyderabad. Visit or message us to talk to the people who will work on your car.' ),
		array( 'Is Autortist the same as Auto-R-tist?', 'Yes. Autortist and Auto-R-tist are the same car detailing studio in Kollur, Hyderabad. People search for us both ways.' ),
		array( 'Where is Autortist (Auto-R-tist) located?', 'In Osman Nagar, Kollur, Hyderabad 500075, a short drive from Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda and the Financial District. Car owners come to us from across Hyderabad.' ),
		array( 'What makes Autortist (Auto-R-tist) different from other detailing studios?', 'Every job is done by hand in our own studio: the paint is inspected and corrected before any film or coating, PPF is fitted panel by panel, and the exact product and warranty are named in your quote before work starts.' ),
		array( 'What brands and materials do you use?', 'It depends on the service and your budget. We name the exact film or coating for your car with your quote, so you know what goes on it.' ),
		array( 'What warranty do you give?', 'Warranty depends on the product and the service. You get the written warranty terms for your job with your quote.' ),
	),
	'areas'     => array(
		array( 'Do you do car detailing in Gachibowli?', 'Yes. Cars from Gachibowli are detailed at our studio in Kollur, a short drive away on the Outer Ring Road side. All work is done at the studio, where we have the lights, space and dust control that PPF, coatings and paint correction need.' ),
		array( 'Which areas near the studio do you serve?', 'Car owners come to us from Kollur, Osman Nagar, Tellapur, Nallagandla, Gachibowli, the Financial District, Kokapet, Narsingi and Manikonda, and from across Hyderabad.' ),
		array( 'Do you offer pick-up and drop from Tellapur or Gachibowli?', 'Ask us on WhatsApp with your location and the service you want. We tell you what we can arrange for your car.' ),
		array( 'Which films and coatings do you use?', 'We fit LLumar, Garware and Saint-Gobain paint protection film, and LLumar and Garware sun film. Your quote names the exact film or coating, with affordable and premium options where they exist.' ),
		array( 'Do you do car detailing near Patancheru, Lingampally and HITEC City?', 'Yes. Car owners from Patancheru, Lingampally and HITEC City bring their cars to our studio in Kollur for detailing, PPF, sun film and coatings, and all work is done at the studio. Send your location on WhatsApp and we tell you how to get here and what we can arrange.' ),
		array( 'Do you do car detailing and PPF in Osman Nagar and Kollur?', 'Yes. The studio is in Osman Nagar, Kollur, so if you live here it is right on your doorstep. Visit us by appointment for detailing, PPF, ceramic coating and sun film.' ),
		array( 'Do you fit PPF and ceramic coating near Nanakramguda and the Financial District?', 'Yes. Cars from Nanakramguda and the Financial District come to our studio in Kollur, a short drive along the Outer Ring Road side, for PPF, ceramic and graphene coating, sun film and detailing.' ),
	),
	'contact'   => array(
		array( 'How do I book car detailing at Autortist (Auto-R-tist)?', 'Call or WhatsApp +91 99122 99883, or fill in the enquiry form on this page with your car model and the service you want. We reply with a quote and a time for your car.' ),
		array( 'Where exactly is the studio?', 'H.No 13-1/192/A/A/1, Plot No 9, Osman Nagar, Kollur, Hyderabad 500075. Tap Get Directions on this page to open the route in Google Maps.' ),
		array( 'How far is the studio from Gachibowli?', 'It is a short drive from Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda and the Financial District, via the Outer Ring Road side of Kollur.' ),
		array( 'Do I need an appointment?', 'Yes, please book ahead. That way the bay and the right person are free when you arrive. Call or WhatsApp before you visit and we will confirm a time.' ),
		array( 'How fast do you reply on WhatsApp?', 'As soon as the team is free. Messages sent outside working hours are answered the next working day.' ),
		array( 'Can I request a callback?', 'Yes. Fill in the enquiry form with your name and phone number and we will call you back.' ),
	),
);

/*
 * Logos from the old site (2026-07 uploads, pages "Brands We Deal" #445 and
 * "Clients" #447), cleaned onto transparent backgrounds in assets/img/brands/.
 * Each: file slug => name. Car makes are shown as cars we work on, not as
 * endorsements by the manufacturers.
 */
const AT_BRANDS_USED = array(
	'3m'               => '3M',
	'3m-car-care'      => '3M Car Care',
	'norton'           => 'Norton (Saint-Gobain)',
	'wurth'            => 'Würth',
	'bardahl'          => 'Bardahl',
	'asian-paints-ppg' => 'Asian Paints PPG',
	'blue-point'       => 'Blue-Point',
	'puris'            => 'Puris',
);
const AT_CAR_MAKES = array(
	'porsche'       => 'Porsche',
	'bmw'           => 'BMW',
	'mercedes-benz' => 'Mercedes-Benz',
	'audi'          => 'Audi',
	'jaguar'        => 'Jaguar',
	'volkswagen'    => 'Volkswagen',
	'toyota'        => 'Toyota',
	'mahindra'      => 'Mahindra',
	'tata'          => 'Tata',
	'kia'           => 'Kia',
	'mg'            => 'MG',
	'ford'          => 'Ford',
	'nissan'        => 'Nissan',
);

// "Our process" (parts/process.php). Photos from the old site's process grid, assets/img/process/.
const AT_PROCESS_BASE = array(
	array( 'inspect', 'Inspect', 'We check the paint under studio lights, note every swirl, chip and scratch, and agree the work and price with you.' ),
	array( 'prepare', 'Prepare', 'Foam wash, decontamination and machine polishing in a clean, lit bay, so nothing is trapped under film or coating.' ),
	array( 'protect', 'Protect', 'PPF, sun film, ceramic or graphene coating, fitted and applied panel by panel by hand.' ),
	array( 'finish', 'Check and hand over', 'A final inspection under the lights, then aftercare instructions and the warranty for your product.' ),
);


foreach ( array( 'AT_SERVICES', 'AT_SERVICE_PAGES', 'AT_FINDER', 'AT_WHY', 'AT_FAQS', 'AT_PROCESS', 'AT_NANO' ) as $c ) {
	at_editable( $c );
}
