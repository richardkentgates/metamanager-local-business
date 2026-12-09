<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MM_Local_Business_Fields {

	public const GROUPS = [
		'General'                 => [ 'mmlb_general',      'General',                 'general',                  'groups' ],
		'Professional Services'   => [ 'mmlb_professional', 'Professional Services',   'professional-services',    'businessperson' ],
		'Medical & Wellness'      => [ 'mmlb_medical',      'Medical & Wellness',      'medical-wellness',         'heart' ],
		'Home & Construction'     => [ 'mmlb_construction', 'Home & Construction',     'home-construction',        'hammer' ],
		'Food & Dining'           => [ 'mmlb_food',         'Food & Dining',           'food-dining',              'food' ],
		'Retail'                  => [ 'mmlb_retail',       'Retail',                  'retail',                   'store' ],
		'Automotive'              => [ 'mmlb_automotive',   'Automotive',              'automotive',               'car' ],
		'Beauty & Personal Care'  => [ 'mmlb_beauty',       'Beauty & Personal Care',  'beauty-personal-care',     'admin-appearance' ],
		'Education & Fitness'     => [ 'mmlb_fitness',      'Education & Fitness',     'education-fitness',        'fitness' ],
		'Lodging & Travel'        => [ 'mmlb_lodging',      'Lodging & Travel',        'lodging-travel',           'building' ],
		'Tourism & Recreation'    => [ 'mmlb_tourism',      'Tourism & Recreation',    'tourism-recreation',       'location-alt' ],
	];

	/**
	 * Business-listing CPTs (mm_localbusiness, mm_organization) — moved from the
	 * MetaManager plugin (added there 2026-11-12 for directory listings; the
	 * add-on is the exclusive owner of business listings). config: schema
	 * type, short label, rewrite slug, dashicon — same registration the
	 * plugin used, so every URL is unchanged.
	 */
	public const LISTING_CPTS = [
		'mm_localbusiness' => [ 'LocalBusiness', 'Local Businesses', 'local-businesses', 'store' ],
		'mm_organization' => [ 'Organization',  'Organizations', 'organizations', 'groups' ],
	];

	public static function listing_fields(): array {
		return [
			'mm_localbusiness' => [
				[
					'key'         => 'business_type',
					'label'       => 'Business Type',
					'type'        => 'select',
					'options'     => self::all_subtype_options(),
					'description' => 'The most specific Schema.org LocalBusiness subtype.',
				],
				[
					'key'         => 'business_email',
					'label'       => 'Email',
					'type'        => 'email',
				],
				[
					'key'         => 'business_telephone',
					'label'       => 'Telephone',
					'type'        => 'tel',
				],
				[
					'key'         => 'business_street',
					'label'       => 'Street Address',
					'type'        => 'text',
				],
				[
					'key'         => 'business_city',
					'label'       => 'City',
					'type'        => 'text',
				],
				[
					'key'         => 'business_state',
					'label'       => 'State',
					'type'        => 'text',
				],
				[
					'key'         => 'business_zip',
					'label'       => 'ZIP Code',
					'type'        => 'text',
				],
				[
					'key'         => 'business_country',
					'label'       => 'Country',
					'type'        => 'text',
				],
				[
					'key'         => 'business_lat',
					'label'       => 'Latitude',
					'type'        => 'text',
				],
				[
					'key'         => 'business_lng',
					'label'       => 'Longitude',
					'type'        => 'text',
				],
				[
					'key'         => 'business_location_type',
					'label'       => 'Location Type',
					'type'        => 'select',
					'options'     => [
											'brick_and_mortar' => 'Brick & Mortar',
											'service_area'     => 'Service Area (no exact coordinates)',
											'none'             => 'None (online only)',
										],
					'description' => 'Controls address/geo visibility in schema and detail output.',
				],
				[
					'key'         => 'business_url',
					'label'       => 'Website',
					'type'        => 'url',
				],
				[
					'key'         => 'business_price_range',
					'label'       => 'Price Range',
					'type'        => 'select',
					'options'     => [
											''    => '— Not specified —',
											'$'   => '$ — Inexpensive',
											'$$'  => '$$ — Moderate',
											'$$$' => '$$$ — Upscale',
											'$$$$' => '$$$$ — Premium',
										],
				],
				[
					'key'         => 'business_payment_accepted',
					'label'       => 'Payment Accepted',
					'type'        => 'text',
					'description' => 'Comma-separated.',
				],
				[
					'key'         => 'business_hours',
					'label'       => 'Opening Hours',
					'type'        => 'text',
					'description' => 'Schema.org openingHours syntax.',
				],
				[
					'key'         => 'business_service_areas',
					'label'       => 'Service Areas',
					'type'        => 'text',
					'description' => 'Comma-separated.',
				],
				[
					'key'         => 'business_booking_link',
					'label'       => 'Booking Link',
					'type'        => 'url',
				],
				[
					'key'         => 'business_booking_link_label',
					'label'       => 'Booking Link Label',
					'type'        => 'text',
				],
				[
					'key'         => 'business_founding_date',
					'label'       => 'Founding Date',
					'type'        => 'text',
				],
				[
					'key'         => 'business_number_of_employees',
					'label'       => 'Number of Employees',
					'type'        => 'text',
				],
				[
					'key'         => 'business_show_phone',
					'label'       => 'Show Phone',
					'type'        => 'select',
					'options'     => [],
					'description' => 'Display phone in the detail output.',
				],
				[
					'key'         => 'business_show_email',
					'label'       => 'Show Email',
					'type'        => 'select',
					'options'     => [],
					'description' => 'Display email in the detail output.',
				],
				[
					'key'         => 'business_show_vcard',
					'label'       => 'Show vCard Download',
					'type'        => 'select',
					'options'     => [],
					'description' => 'Offer .vcf download in the detail output.',
				],
				[
					'key'         => 'business_show_json',
					'label'       => 'Show JSON Download',
					'type'        => 'select',
					'options'     => [],
					'description' => 'Offer JSON download in the detail output.',
				],
				[
					'key'         => 'business_show_csv',
					'label'       => 'Show CSV Download',
					'type'        => 'select',
					'options'     => [],
					'description' => 'Offer CSV download in the detail output.',
				],
				[
					'key'         => 'business_facebook',
					'label'       => 'Facebook',
					'type'        => 'url',
				],
				[
					'key'         => 'business_instagram',
					'label'       => 'Instagram',
					'type'        => 'url',
				],
				[
					'key'         => 'business_linkedin',
					'label'       => 'LinkedIn',
					'type'        => 'url',
				],
				[
					'key'         => 'business_youtube',
					'label'       => 'YouTube',
					'type'        => 'url',
				],
				[
					'key'         => 'business_twitter',
					'label'       => 'Twitter / X',
					'type'        => 'url',
				],
				[
					'key'         => 'business_bluesky',
					'label'       => 'Bluesky',
					'type'        => 'url',
				],
				[
					'key'         => 'business_pinterest',
					'label'       => 'Pinterest',
					'type'        => 'url',
				],
			],
			'mm_organization' => [
				[
					'key'         => 'org_type',
					'label'       => 'Organization Type',
					'type'        => 'select',
					'options'     => [
											''                      => '— Organization —',
											'NGO'                   => 'NGO — Non-governmental organization',
											'GovernmentOrganization' => 'Government Organization',
											'EducationalOrganization' => 'Educational Organization',
											'MedicalOrganization'   => 'Medical Organization',
										],
					'description' => 'The most specific Schema.org Organization subtype.',
				],
				[
					'key'         => 'org_address',
					'label'       => 'Address',
					'type'        => 'text',
				],
				[
					'key'         => 'org_telephone',
					'label'       => 'Telephone',
					'type'        => 'tel',
				],
				[
					'key'         => 'org_url',
					'label'       => 'Website',
					'type'        => 'url',
				],
				[
					'key'         => 'org_area_served',
					'label'       => 'Area Served',
					'type'        => 'text',
					'description' => 'Comma-separated areas.',
				],
			],
		];
	}

	public static function listing_slugs(): array {
		return array_keys( self::LISTING_CPTS );
	}

	/** Every listing CPT this add-on owns: the 11 industries, then Businesses, then Organizations. */
	public static function all_cpts(): array {
		return array_merge( self::cpt_slugs(), self::listing_slugs() );
	}

	/** All LocalBusiness subtypes flattened — the mm_localbusiness type selector. */
	public static function all_subtype_options(): array {
		$options = [ '' => '— LocalBusiness (general) —' ];
		$types   = self::metamanager_available() ? MM_Mod_Local::get_business_types() : self::FALLBACK_TYPES;
		foreach ( $types as $members ) {
			foreach ( $members as $slug => $label ) {
				$options[ $slug ] = $label;
			}
		}
		return $options;
	}

	public static function metamanager_available(): bool {
		return class_exists( 'MM_Schema_Types' ) && class_exists( 'MM_Mod_Local' );
	}

	public const FALLBACK_TYPES = [
		'General' => [
			'LocalBusiness'    => 'Local Business (generic)',
			'Organization'     => 'Organization',
			'Corporation'      => 'Corporation',
			'NGO'              => 'Non-Profit / NGO',
		],
		'Professional Services' => [
			'LegalService'           => 'Legal Service',
			'Attorney'               => 'Attorney / Law Firm',
			'AccountingService'      => 'Accounting Service / CPA',
			'FinancialService'       => 'Financial Services',
			'InsuranceAgency'        => 'Insurance Agency',
			'RealEstateAgent'        => 'Real Estate Agent',
			'NotaryService'          => 'Notary Service',
			'EmploymentAgency'       => 'Employment / Staffing Agency',
			'ITService'              => 'IT Service / Tech Consulting',
			'MarketingAgency'        => 'Marketing Agency',
		],
		'Medical & Wellness' => [
			'MedicalBusiness'      => 'Medical Business (generic)',
			'Dentist'              => 'Dentist',
			'Physician'            => 'Physician / Doctor',
			'Optician'             => 'Optician',
			'Optometrist'          => 'Optometrist',
			'Pharmacy'             => 'Pharmacy',
			'AnimalShelter'        => 'Veterinarian / Animal Hospital',
			'Chiropractor'         => 'Chiropractor',
			'MassageTherapist'     => 'Massage Therapist',
			'Therapist'            => 'Therapist / Counselor',
		],
		'Home & Construction' => [
			'HomeAndConstructionBusiness' => 'Home & Construction (generic)',
			'Electrician'                 => 'Electrician',
			'GeneralContractor'           => 'General Contractor',
			'HousePainter'                => 'Painter',
			'HVACBusiness'                => 'HVAC',
			'Locksmith'                   => 'Locksmith',
			'MovingCompany'               => 'Moving Company',
			'Plumber'                     => 'Plumber',
			'RoofingContractor'           => 'Roofing Contractor',
			'LandscapingBusiness'         => 'Landscaping',
			'HouseCleaning'               => 'House Cleaning / Maid Service',
		],
		'Food & Dining' => [
			'FoodEstablishment'   => 'Food Establishment (generic)',
			'Bakery'              => 'Bakery',
			'BarOrPub'            => 'Bar / Pub',
			'Brewery'             => 'Brewery / Winery',
			'CafeOrCoffeeShop'    => 'Café / Coffee Shop',
			'FastFoodRestaurant'  => 'Fast Food',
			'IceCreamShop'        => 'Ice Cream Shop',
			'Restaurant'          => 'Restaurant',
			'FoodTruck'           => 'Food Truck',
		],
		'Retail' => [
			'Store'              => 'Retail Store (generic)',
			'AutoPartsStore'     => 'Auto Parts Store',
			'BookStore'          => 'Book Store',
			'ClothingStore'      => 'Clothing Store',
			'ConvenienceStore'   => 'Convenience Store',
			'FlowerShop'         => 'Florist',
			'FurnitureStore'     => 'Furniture Store',
			'GroceryStore'       => 'Grocery Store',
			'HardwareStore'      => 'Hardware Store',
			'JewelryStore'       => 'Jewelry Store',
			'PetStore'           => 'Pet Store',
		],
		'Automotive' => [
			'AutoDealer'          => 'Auto Dealer',
			'AutoBodyShop'        => 'Auto Body Shop',
			'AutoRepair'          => 'Auto Repair',
			'AutoWash'            => 'Car Wash',
		],
		'Beauty & Personal Care' => [
			'BeautySalon'     => 'Beauty Salon',
			'HairSalon'       => 'Hair Salon',
			'NailSalon'       => 'Nail Salon',
			'TattooParlor'    => 'Tattoo Parlor',
			'SpaService'      => 'Spa',
		],
		'Education & Fitness' => [
			'EducationalOrganization' => 'School / Educational Org',
			'SportsActivityLocation'  => 'Gym / Fitness Center',
			'DanceSchool'             => 'Dance School',
			'MusicSchool'             => 'Music School',
			'TutoringService'         => 'Tutoring Service',
		],
		'Lodging & Travel' => [
			'Hotel'           => 'Hotel',
			'BedAndBreakfast' => 'Bed & Breakfast',
			'TouristAttraction' => 'Tourist Attraction',
			'TravelAgency'    => 'Travel Agency',
		],
		'Tourism & Recreation' => [
			'TourismBusiness'        => 'Tourism Business (generic)',
			'BoatRental'             => 'Boat Rental',
			'BoatTour'               => 'Boat Tour',
			'FishingCharter'         => 'Fishing Charter',
			'AmusementPark'          => 'Amusement Park',
			'Museum'                 => 'Museum',
		],
	];

	public static function group_for_cpt( string $cpt ): ?string {
		foreach ( self::GROUPS as $group => $config ) {
			if ( $config[0] === $cpt ) {
				return $group;
			}
		}
		return null;
	}

	public static function cpt_slugs(): array {
		return array_map(
			static function ( $config ) {
				return $config[0];
			},
			self::GROUPS
		);
	}

	public static function subtype_options( string $group ): array {
		$options = [ '' => '— LocalBusiness (general) —' ];
		$types   = self::metamanager_available() ? MM_Mod_Local::get_business_types() : self::FALLBACK_TYPES;
		$members = $types[ $group ] ?? null;
		if ( null === $members ) {
			return $options;
		}
		foreach ( $members as $subtype_slug => $subtype_label ) {
			$options[ $subtype_slug ] = $subtype_label;
		}
		return $options;
	}

	public static function get_fields( string $cpt ): array {
		if ( isset( self::listing_fields()[ $cpt ] ) ) {
			return self::listing_fields()[ $cpt ];
		}

		$group = self::group_for_cpt( $cpt );
		if ( null === $group ) {
			return [];
		}

		return [
			[
				'key'         => 'business_type',
				'label'       => 'Business Type',
				'type'        => 'select',
				'description' => 'The most specific Schema.org LocalBusiness subtype.',
				'options'     => self::subtype_options( $group ),
			],
			[
				'key'         => 'business_email',
				'label'       => 'Email',
				'type'        => 'email',
			],
			[
				'key'         => 'business_telephone',
				'label'       => 'Telephone',
				'type'        => 'tel',
			],
			[
				'key'         => 'business_street',
				'label'       => 'Street Address',
				'type'        => 'text',
			],
			[
				'key'         => 'business_city',
				'label'       => 'City',
				'type'        => 'text',
			],
			[
				'key'         => 'business_state',
				'label'       => 'State',
				'type'        => 'text',
			],
			[
				'key'         => 'business_zip',
				'label'       => 'ZIP Code',
				'type'        => 'text',
			],
			[
				'key'         => 'business_country',
				'label'       => 'Country',
				'type'        => 'text',
			],
			[
				'key'         => 'business_lat',
				'label'       => 'Latitude',
				'type'        => 'text',
			],
			[
				'key'         => 'business_lng',
				'label'       => 'Longitude',
				'type'        => 'text',
			],
			[
				'key'         => 'business_location_type',
				'label'       => 'Location Type',
				'type'        => 'select',
				'description' => 'Controls address/geo visibility in schema and detail output.',
				'options'     => [
					'brick_and_mortar' => 'Brick & Mortar',
					'service_area'     => 'Service Area (no exact coordinates)',
					'none'             => 'None (online only)',
				],
			],
			[
				'key'         => 'business_url',
				'label'       => 'Website',
				'type'        => 'url',
			],
			[
				'key'         => 'business_price_range',
				'label'       => 'Price Range',
				'type'        => 'select',
				'options'     => [
					''     => '— Not specified —',
					'$'    => '$ — Inexpensive',
					'$$'   => '$$ — Moderate',
					'$$$'  => '$$$ — Upscale',
					'$$$$' => '$$$$ — Premium',
				],
			],
			[
				'key'         => 'business_payment_accepted',
				'label'       => 'Payment Accepted',
				'type'        => 'text',
				'description' => 'Comma-separated.',
			],
			[
				'key'         => 'business_hours',
				'label'       => 'Opening Hours',
				'type'        => 'text',
				'description' => 'Schema.org openingHours syntax.',
			],
			[
				'key'         => 'business_service_areas',
				'label'       => 'Service Areas',
				'type'        => 'text',
				'description' => 'Comma-separated.',
			],
			[
				'key'         => 'business_booking_link',
				'label'       => 'Booking Link',
				'type'        => 'url',
			],
			[
				'key'         => 'business_booking_link_label',
				'label'       => 'Booking Link Label',
				'type'        => 'text',
			],
			[
				'key'         => 'business_founding_date',
				'label'       => 'Founding Date',
				'type'        => 'text',
			],
			[
				'key'         => 'business_number_of_employees',
				'label'       => 'Number of Employees',
				'type'        => 'text',
			],
			[
				'key'         => 'business_show_phone',
				'label'       => 'Show Phone',
				'type'        => 'select',
				'description' => 'Display phone in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_email',
				'label'       => 'Show Email',
				'type'        => 'select',
				'description' => 'Display email in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_vcard',
				'label'       => 'Show vCard Download',
				'type'        => 'select',
				'description' => 'Offer .vcf download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_json',
				'label'       => 'Show JSON Download',
				'type'        => 'select',
				'description' => 'Offer JSON download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'         => 'business_show_csv',
				'label'       => 'Show CSV Download',
				'type'        => 'select',
				'description' => 'Offer CSV download in the detail output.',
				'options'     => [ '1' => 'Yes', '0' => 'No' ],
			],
			[
				'key'   => 'business_facebook',
				'label' => 'Facebook',
				'type'  => 'url',
			],
			[
				'key'   => 'business_instagram',
				'label' => 'Instagram',
				'type'  => 'url',
			],
			[
				'key'   => 'business_linkedin',
				'label' => 'LinkedIn',
				'type'  => 'url',
			],
			[
				'key'   => 'business_youtube',
				'label' => 'YouTube',
				'type'  => 'url',
			],
			[
				'key'   => 'business_twitter',
				'label' => 'Twitter / X',
				'type'  => 'url',
			],
			[
				'key'   => 'business_bluesky',
				'label' => 'Bluesky',
				'type'  => 'url',
			],
			[
				'key'   => 'business_pinterest',
				'label' => 'Pinterest',
				'type'  => 'url',
			],
		];
	}

	public static function hidden_on_display(): array {
		return [
			'business_type',
			'business_hours',
			'business_location_type',
			'business_show_phone',
			'business_show_email',
			'business_show_vcard',
			'business_show_json',
			'business_show_csv',
			'org_type',
		];
	}

	public static function is_our_cpt( string $post_type ): bool {
		return in_array( $post_type, self::all_cpts(), true );
	}
}
