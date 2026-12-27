<?php
/**
 * Everything the theme builds on first activation: the resort's details, the villas, journal posts,
 * pages, the header menu and a few sample stays so the calendar shows booked nights.
 * Edit any of it afterwards in the dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function drift_p( $paras ) {
	$out = '';
	foreach ( (array) $paras as $p ) {
		if ( 0 === strpos( $p, '## ' ) ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $p, 3 ) ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return trim( $out );
}

/** slug => title, image key, tagline, sleeps, bedrooms, baths, size, view, low, high, min nights, cleaning, featured, excerpt, body, features */
function drift_demo_villas() {
	return array(
		'sea-grape-villa'      => array(
			'Sea Grape Villa',
			'sea-grape',
			'A plunge pool above the reef',
			4,
			2,
			2,
			1450,
			'sea',
			480,
			640,
			3,
			120,
			1,
			'Two bedrooms, a plunge pool and a veranda that looks straight out over the reef.',
			array( 'Sea Grape sits on the low cliff at the east end of the cove, close enough to the water that you fall asleep to the waves. Both bedrooms open onto the veranda, and the plunge pool is shaded by the old sea grape trees that give the villa its name.', 'Breakfast is cooked in your own kitchen each morning by Marcia, who has been with the cove for twelve years. Steps lead down to a rock ladder for snorkelling straight off the reef.' ),
			"Plunge pool\nTwo king bedrooms with ocean views\nOutdoor rain shower\nBreakfast cooked in the villa\nSteps down to the reef\nSnorkel gear and kayaks\nFast WiFi and a desk\nAir conditioning and ceiling fans",
		),
		'almond-cottage'       => array(
			'Almond Cottage',
			'almond',
			'A hideaway for two in the garden',
			2,
			1,
			1,
			620,
			'garden',
			220,
			300,
			2,
			70,
			0,
			'A one-bedroom cottage for two, tucked into the garden a minute from the beach.',
			array( 'Almond Cottage is the smallest of the five and the one most couples ask for again. It hides behind a screen of heliconia and almond trees, with a hammock on the porch and an outdoor bath under the stars.', 'The beach is a minute away down a shaded path, and the main house kitchen sends breakfast to your porch at whatever time you choose.' ),
			"Outdoor bathtub\nKing bed with a canopy\nHammock porch\nBreakfast on the porch\nOne minute to the beach\nFast WiFi\nAir conditioning",
		),
		'cliff-house'          => array(
			'The Cliff House',
			'cliff-house',
			'Infinity pool, open sea, total quiet',
			6,
			3,
			3,
			2600,
			'cliff',
			780,
			1050,
			3,
			160,
			1,
			'Three bedrooms on the headland, with an infinity pool that meets the horizon.',
			array( 'The Cliff House stands alone on the headland, with nothing between the infinity pool and the open Caribbean. It is built for slow days: a long dining table on the terrace, a sunken lounge for evenings, and three suites that each have their own view.', 'A private chef can cook dinner on the terrace on request, and the villa\'s own path leads down to a cove that only the house can reach.' ),
			"Infinity pool\nThree suites, each with its own bathroom\nPrivate path to a small cove\nChef's kitchen and terrace dining\nSunken lounge with a sound system\nBreakfast cooked in the villa\nFast WiFi and a workspace\nAir conditioning throughout",
		),
		'breadfruit-treehouse' => array(
			'The Breadfruit Treehouse',
			'treehouse',
			'Up in the canopy above the river',
			3,
			1,
			1,
			540,
			'river',
			260,
			340,
			2,
			70,
			1,
			'A treehouse in an old breadfruit tree, with a rope bridge and a deck over the river.',
			array( 'Reached by a rope bridge, the Treehouse sits in the arms of a hundred-year-old breadfruit tree above the river that runs into the cove. There is a king bed, a day bed for a third guest, and a deck where you can watch kingfishers at breakfast.', 'It is the most loved of the five, and the one that books up first for the festive season.' ),
			"Rope bridge entrance\nKing bed and a day bed\nDeck over the river\nOutdoor shower in the leaves\nBreakfast on the deck\nRiver tubes and binoculars\nCeiling fans and mosquito nets",
		),
		'lagoon-house'         => array(
			'Lagoon House',
			'lagoon-house',
			'Room for the whole family',
			9,
			4,
			4,
			3400,
			'lagoon',
			920,
			1280,
			4,
			220,
			0,
			'Four bedrooms, a pool lawn and a jetty on the lagoon, for families and friends.',
			array( 'Lagoon House is the largest villa at the cove, set on the quiet lagoon side with its own jetty and a lawn that runs down to the water. Four bedrooms, including a bunk room for children, open off a wide central living room.', 'Kayaks and paddleboards wait on the jetty, and the kitchen team can cook for the whole house on request.' ),
			"Pool and lawn on the lagoon\nFour bedrooms, one with bunks\nPrivate jetty with kayaks and paddleboards\nBig family kitchen and dining room\nBreakfast cooked in the villa\nCots and high chairs on request\nFast WiFi\nAir conditioning throughout",
		),
	);
}

function drift_demo_posts() {
	return array(
		'a-week-in-portland'    => array(
			'A slow week in Portland',
			'guides',
			'raft',
			'2026-11-26',
			'Rafting, waterfalls, jerk at Boston Bay and the best swims along the coast.',
			array( 'This is an illustrative article for a concept website.', '## Day one: do nothing', 'You will want to. The cove is quiet for a reason.', '## Rafting the Rio Grande', 'Bamboo rafts drift two hours down the river with a captain who poles you through the rapids. Stop for crayfish on the bank.', '## Reach Falls', 'Go early, before the tour buses, and climb up through the pools.', '## Boston Bay', 'Jerk pork and chicken from the stands where the dish was born, then a swim to cool off.' ),
		),
		'what-to-pack'          => array(
			'What to pack for the green season',
			'tips',
			'lagoon',
			'2026-10-14',
			'Why the quieter months are our favourite, and what to bring.',
			array( 'This is an illustrative article for a concept website.', '## Showers, then sun', 'Rain in the green season tends to come in the afternoon and clear by evening, leaving the river and falls at their fullest.', '## Bring', 'A light rain jacket, reef-safe sun cream, water shoes for the falls, and a good book. We have the snorkels.' ),
		),
		'breakfast-with-marcia' => array(
			'Breakfast with Marcia',
			'guides',
			'breakfast',
			'2026-09-02',
			'Ackee, callaloo, fried dumplings and Blue Mountain coffee, cooked in your own kitchen.',
			array( 'This is an illustrative article for a concept website.', '## A Jamaican breakfast', 'Ackee and saltfish is the national dish, served with callaloo, fried dumplings and boiled green bananas.', '## Fruit from the garden', 'Mango, papaya and June plum come from the trees behind the villas when they are in season.', '## Coffee', 'Blue Mountain coffee is grown a few hours up the road. Ask Marcia about a visit to the farm.' ),
		),
	);
}

function cw_site_data() {
	$hours = array();
	foreach ( array( 'mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun' ) as $d ) {
		$hours[ $d ] = array(
			'open'   => '08:00',
			'close'  => '20:00',
			'closed' => false,
		);
	}
	$images = array(
		'hero'      => 'Driftwood Cove at sunset, with villas above a calm bay',
		'beach'     => 'The beach below the villas, with a wooden boat on the sand',
		'pool'      => 'The infinity pool at the Cliff House',
		'breakfast' => 'Breakfast of ackee, fruit and coffee on a veranda',
		'dinner'    => 'A candlelit table by the water at dusk',
		'raft'      => 'A bamboo raft on the Rio Grande',
		'lagoon'    => 'The Blue Lagoon, deep blue water ringed by forest',
	);
	$items  = array();
	foreach ( drift_demo_villas() as $slug => $v ) {
		list( $title, $img, $tag, $sleeps, $beds, $baths, $size, $view, $low, $high, $min, $clean, $featured, $excerpt, $body, $features ) = $v;
		$images[ $img . '-1' ] = $title . ' from outside';
		$images[ $img . '-2' ] = 'Inside ' . $title;
		$items[]               = array(
			'type'    => 'drift_villa',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => drift_p( $body ),
			'image'   => $img . '-1',
			'gallery' => array( $img . '-1', $img . '-2', 'beach', 'breakfast', 'dinner' ),
			'order'   => count( $items ),
			'meta'    => array(
				'tagline'    => $tag,
				'sleeps'     => $sleeps,
				'bedrooms'   => $beds,
				'baths'      => $baths,
				'size'       => $size,
				'view'       => $view,
				'rate_low'   => $low,
				'rate_high'  => $high,
				'min_nights' => $min,
				'cleaning'   => $clean,
				'features'   => $features,
				'featured'   => $featured ? '1' : '',
			),
		);
	}
	foreach ( drift_demo_posts() as $slug => $p ) {
		list( $title, $cat, $img, $date, $excerpt, $body ) = $p;
		$items[] = array(
			'type'    => 'post',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => drift_p( $body ),
			'image'   => $img,
			'date'    => $date . ' 09:00:00',
			'terms'   => array( 'category' => $cat ),
		);
	}
	return array(
		'name'     => 'Driftwood Cove',
		'tagline'  => 'Five villas on a quiet cove in Portland, Jamaica',
		'timezone' => 'America/Jamaica',
		'biz'      => array(
			'name'            => 'Driftwood Cove',
			'phone'           => '(876) 555-0147',
			'whatsapp'        => '18765550147',
			'email'           => 'stay@driftwood.example',
			'address'         => 'Fairy Hill Road',
			'city'            => 'Port Antonio',
			'country'         => 'Jamaica',
			'currency_symbol' => 'US$',
			'currency_code'   => 'USD',
			'instagram'       => 'https://instagram.com/',
			'facebook'        => 'https://facebook.com/',
			'hours'           => $hours,
			'hours_note'      => 'Reception hours. Someone is on call through the night for guests.',
		),
		'images'   => $images,
		'terms'    => array(
			'category' => array(
				'guides' => 'Portland guides',
				'tips'   => 'Travel tips',
			),
		),
		'items'    => $items,
		'pages'    => array(
			'home'        => array(
				'title'    => 'Home',
				'pattern'  => 'page-home',
				'template' => 'page-full',
				'excerpt'  => 'Five villas on a quiet cove near Port Antonio, with breakfast cooked in your villa and live availability.',
			),
			'villas'      => array(
				'title'    => 'The villas',
				'pattern'  => 'page-villas',
				'template' => 'page-full',
				'excerpt'  => 'Five villas for two to nine guests. Search your dates to see which are free and the price.',
			),
			'experiences' => array(
				'title'    => 'Experiences',
				'pattern'  => 'page-experiences',
				'template' => 'page-full',
				'excerpt'  => 'Rafting, waterfalls, private dinners and slow mornings on the cove.',
			),
			'gallery'     => array(
				'title'    => 'Gallery',
				'pattern'  => 'page-gallery',
				'template' => 'page-full',
				'excerpt'  => 'The cove, the villas, the food and Portland around us.',
			),
			'rates'       => array(
				'title'    => 'Rates',
				'pattern'  => 'page-rates',
				'template' => 'page-full',
				'excerpt'  => 'Nightly rates by season, what\'s included and how booking works.',
			),
			'enquire'     => array(
				'title'    => 'Check dates',
				'pattern'  => 'page-enquire',
				'template' => 'page-full',
				'excerpt'  => 'Choose a villa, see free dates and the full price, and send an enquiry.',
			),
			'contact'     => array(
				'title'    => 'Contact',
				'pattern'  => 'page-contact',
				'template' => 'page-full',
				'excerpt'  => 'How to find the cove, getting here from the airports, and how to reach us.',
			),
			'journal'     => array(
				'title'    => 'Journal',
				'pattern'  => 'page-journal',
				'template' => 'page-full',
				'excerpt'  => 'Notes from the cove and guides to Portland.',
			),
		),
		'front'    => 'home',
		'menu'     => array(
			array( 'Villas', 'villas' ),
			array( 'Experiences', 'experiences' ),
			array( 'Gallery', 'gallery' ),
			array( 'Rates', 'rates' ),
			array( 'Journal', 'journal' ),
			array( 'Contact', 'contact' ),
		),
	);
}

/** After setup: tidy the sample category and add sample stays, so the calendars show some booked nights. */
function cw_site_after_setup( $page_ids, $item_ids ) {
	$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && 0 === (int) $uncat->count ) {
		wp_update_term(
			$uncat->term_id,
			'category',
			array(
				'name' => 'News',
				'slug' => 'news',
			)
		);
	}
	if ( get_posts(
		array(
			'post_type'   => 'drift_enq',
			'numberposts' => 1,
			'fields'      => 'ids',
			'post_status' => 'any',
		)
	) ) {
		return;
	}
	// villa slug, days from today, nights, status, guest, adults, children, country
	$stays = array(
		array( 'sea-grape-villa', 4, 5, 'confirmed', 'Hannah Okoye', 2, 0, 'London, UK' ),
		array( 'sea-grape-villa', 16, 4, 'held', 'Daniel Reyes', 2, 1, 'Miami, USA' ),
		array( 'almond-cottage', 2, 3, 'confirmed', 'Leah Brooks', 2, 0, 'Toronto, Canada' ),
		array( 'cliff-house', 9, 7, 'confirmed', 'The Mendes family', 4, 2, 'New York, USA' ),
		array( 'breadfruit-treehouse', 1, 4, 'confirmed', 'Priya and Sam Patel', 2, 0, 'New York, USA' ),
		array( 'breadfruit-treehouse', 7, 3, 'held', 'Jonas Weber', 2, 0, 'Berlin, Germany' ),
		array( 'lagoon-house', 12, 6, 'confirmed', 'The Campbell family', 5, 3, 'Kingston, Jamaica' ),
		array( 'cliff-house', 0, 2, 'new', 'Marcus Allen', 2, 0, 'Atlanta, USA' ),
	);
	foreach ( $stays as $s ) {
		list( $slug, $from, $nights, $status, $name, $adults, $kids, $country ) = $s;
		if ( empty( $item_ids[ $slug ] ) ) {
			continue;
		}
		$villa  = (int) $item_ids[ $slug ];
		$arrive = drift_add_days( cw_today(), $from + 1 );
		$leave  = drift_add_days( $arrive, $nights );
		$total  = 0;
		for ( $d = $arrive; $d < $leave; $d = drift_add_days( $d, 1 ) ) {
			$total += drift_rate( $villa, drift_season( $d ) );
		}
		$total += drift_n( $villa, 'cleaning' );
		$total  = (int) round( $total * ( 1 + DRIFT_SERVICE ) );
		wp_insert_post(
			array(
				'post_type'   => 'drift_enq',
				'post_status' => 'publish',
				'post_title'  => $arrive . ' · ' . get_the_title( $villa ) . ' · ' . $name,
				'meta_input'  => array(
					'_cw_room'     => (string) $villa,
					'_cw_villa'    => get_the_title( $villa ),
					'_cw_arrive'   => $arrive,
					'_cw_leave'    => $leave,
					'_cw_adults'   => $adults,
					'_cw_children' => $kids,
					'_cw_nights'   => $nights,
					'_cw_total'    => $total,
					'_cw_name'     => $name,
					'_cw_email'    => sanitize_title( $name ) . '@example.com',
					'_cw_country'  => $country,
					'_cw_transfer' => $kids ? 'Yes' : '',
					'_cw_status'   => $status,
					'_cw_summary'  => 'Sample stay created with the demo content.',
				),
			)
		);
	}
}
