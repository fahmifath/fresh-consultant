<?php
/**
 * In-memory mock implementation of Fresh_Training_Repository.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serves training programs from deterministic in-memory mock data.
 */
class Fresh_Mock_Training_Repository implements Fresh_Training_Repository {
	/**
	 * Finds a single training program by slug.
	 *
	 * @param string $slug Training slug.
	 * @return Fresh_Training|null
	 */
	public function find_by_slug( string $slug ): ?Fresh_Training {
		$target = trim( $slug );
		if ( '' === $target ) {
			return null;
		}

		foreach ( fresh_get_mock_trainings() as $training ) {
			if ( $training->slug === $target ) {
				return $training;
			}
		}

		return null;
	}

	/**
	 * Filters, sorts, and paginates trainings in memory.
	 *
	 * @param array $criteria Filter keys: q, category, delivery_method, certification_type, location, sort.
	 * @param int   $page     1-based page number.
	 * @param int   $per_page Items per page.
	 * @return array{items: Fresh_Training[], total: int}
	 */
	public function search( array $criteria, int $page, int $per_page ): array {
		$q                  = trim( (string) ( $criteria['q'] ?? '' ) );
		$category           = trim( (string) ( $criteria['category'] ?? '' ) );
		$delivery_method    = trim( (string) ( $criteria['delivery_method'] ?? '' ) );
		$certification_type = trim( (string) ( $criteria['certification_type'] ?? '' ) );
		$location           = trim( (string) ( $criteria['location'] ?? '' ) );
		$sort               = trim( (string) ( $criteria['sort'] ?? 'latest' ) );

		$filtered = array_filter(
			fresh_get_mock_trainings(),
			static function ( Fresh_Training $training ) use ( $q, $category, $delivery_method, $certification_type, $location ): bool {
				if ( '' !== $certification_type && $training->certification_type !== $certification_type ) {
					return false;
				}
				if ( '' !== $category && $training->category !== $category ) {
					return false;
				}
				if ( '' !== $delivery_method && $training->delivery_method !== $delivery_method ) {
					return false;
				}
				if ( '' !== $location && $training->location !== $location ) {
					return false;
				}
				if ( '' !== $q ) {
					$haystack_title    = false !== stripos( $training->title, $q );
					$haystack_category = false !== stripos( $training->category, $q );
					if ( ! $haystack_title && ! $haystack_category ) {
						return false;
					}
				}
				return true;
			}
		);

		$filtered = array_values( $filtered );

		if ( 'title' === $sort ) {
			usort(
				$filtered,
				static function ( Fresh_Training $a, Fresh_Training $b ): int {
					$cmp = strcasecmp( $a->title, $b->title );
					if ( 0 !== $cmp ) {
						return $cmp;
					}
					return strcmp( $a->id, $b->id );
				}
			);
		} elseif ( 'latest' === $sort ) {
			usort(
				$filtered,
				static function ( Fresh_Training $a, Fresh_Training $b ): int {
					$cmp = strcmp( $b->start_date, $a->start_date );
					if ( 0 !== $cmp ) {
						return $cmp;
					}
					return strcmp( $a->id, $b->id );
				}
			);
		}

		$total    = count( $filtered );
		$page     = max( 1, $page );
		$per_page = max( 1, $per_page );
		$offset   = ( $page - 1 ) * $per_page;
		$items    = array_slice( $filtered, $offset, $per_page );

		return array(
			'items' => $items,
			'total' => $total,
		);
	}

	/**
	 * Returns related trainings excluding the reference training.
	 *
	 * @param Fresh_Training $training Reference training.
	 * @param int            $limit    Maximum number of items.
	 * @return Fresh_Training[]
	 */
	public function get_related( Fresh_Training $training, int $limit ): array {
		$limit     = max( 0, $limit );
		$preferred = array();
		$fallback  = array();

		foreach ( fresh_get_mock_trainings() as $candidate ) {
			if ( $candidate->slug === $training->slug ) {
				continue;
			}

			if ( $candidate->certification_type === $training->certification_type && $candidate->category === $training->category ) {
				$preferred[] = $candidate;
			} else {
				$fallback[] = $candidate;
			}
		}

		$merged = array_merge( $preferred, $fallback );

		return array_slice( $merged, 0, $limit );
	}

	/**
	 * Returns distinct filter options derived from the mock dataset.
	 *
	 * @return array{categories: string[], delivery_methods: array<string, string>, certification_types: array<string, string>, locations: string[]}
	 */
	public function get_filter_options(): array {
		$categories = array();
		$locations  = array();

		foreach ( fresh_get_mock_trainings() as $training ) {
			if ( '' !== $training->category && ! in_array( $training->category, $categories, true ) ) {
				$categories[] = $training->category;
			}
			if ( '' !== $training->location && ! in_array( $training->location, $locations, true ) ) {
				$locations[] = $training->location;
			}
		}

		sort( $categories );
		sort( $locations );

		return array(
			'categories'          => $categories,
			'delivery_methods'    => array(
				'online'  => __( 'Online', 'fresh-consultant' ),
				'offline' => __( 'Offline', 'fresh-consultant' ),
				'hybrid'  => __( 'Hybrid', 'fresh-consultant' ),
			),
			'certification_types' => array(
				'certified'     => __( 'Sertifikasi', 'fresh-consultant' ),
				'non_certified' => __( 'Non Sertifikasi', 'fresh-consultant' ),
			),
			'locations'           => $locations,
		);
	}
}
