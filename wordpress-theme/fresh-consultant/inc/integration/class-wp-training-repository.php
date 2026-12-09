<?php
/**
 * Integration stub for WordPress-backed Fresh_Training_Repository.
 *
 * NOT LOADED in default mock configuration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * WordPress database implementation stub of Fresh_Training_Repository.
 *
 * Planned mapping from criteria to WP_Query:
 * - q                  => 's'
 * - category           => tax_query on 'training_category'
 * - certification_type => tax_query on 'training_certification'
 * - delivery_method    => meta_query on 'delivery_method'
 * - location           => meta_query on 'location'
 * - sort = 'latest'    => orderby 'meta_value', meta_key 'start_date', order 'DESC'
 * - sort = 'title'     => orderby 'title', order 'ASC'
 * - pagination         => 'paged' and 'posts_per_page' (12), total from $query->found_posts
 */
class Fresh_WP_Training_Repository implements Fresh_Training_Repository {
	/**
	 * Finds a training post by post_name slug.
	 *
	 * @param string $slug Training slug.
	 * @return Fresh_Training|null
	 * @throws LogicException Until WordPress repository is implemented.
	 */
	public function find_by_slug( string $slug ): ?Fresh_Training {
		throw new LogicException( 'Not implemented' );
	}

	/**
	 * Searches training posts via WP_Query and maps them to Fresh_Training entities.
	 *
	 * @param array $criteria Filter criteria.
	 * @param int   $page     1-based page number.
	 * @param int   $per_page Items per page.
	 * @return array{items: Fresh_Training[], total: int}
	 * @throws LogicException Until WordPress repository is implemented.
	 */
	public function search( array $criteria, int $page, int $per_page ): array {
		throw new LogicException( 'Not implemented' );
	}

	/**
	 * Queries related trainings excluding the current training post ID.
	 *
	 * @param Fresh_Training $training Reference training.
	 * @param int            $limit    Maximum number of items.
	 * @return Fresh_Training[]
	 * @throws LogicException Until WordPress repository is implemented.
	 */
	public function get_related( Fresh_Training $training, int $limit ): array {
		throw new LogicException( 'Not implemented' );
	}

	/**
	 * Reads available filter terms and distinct meta values from WordPress.
	 *
	 * @return array{categories: string[], delivery_methods: array<string, string>, certification_types: array<string, string>, locations: string[]}
	 * @throws LogicException Until WordPress repository is implemented.
	 */
	public function get_filter_options(): array {
		throw new LogicException( 'Not implemented' );
	}
}
