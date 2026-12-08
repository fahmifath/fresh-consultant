<?php
/**
 * Training repository contract.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defines read operations for training programs regardless of data source.
 */
interface Fresh_Training_Repository {
	/**
	 * Finds a single training program by its URL slug.
	 *
	 * @param string $slug Training slug.
	 * @return Fresh_Training|null
	 */
	public function find_by_slug( string $slug ): ?Fresh_Training;

	/**
	 * Searches and paginates trainings matching the given criteria.
	 *
	 * @param array $criteria Filter keys: q, category, delivery_method, certification_type, location, sort.
	 * @param int   $page     1-based page number.
	 * @param int   $per_page Items per page.
	 * @return array{items: Fresh_Training[], total: int}
	 */
	public function search( array $criteria, int $page, int $per_page ): array;

	/**
	 * Returns trainings related to a given training program.
	 *
	 * @param Fresh_Training $training Reference training.
	 * @param int            $limit    Maximum number of related trainings to return.
	 * @return Fresh_Training[]
	 */
	public function get_related( Fresh_Training $training, int $limit ): array;

	/**
	 * Returns available filter options derived from the dataset.
	 *
	 * @return array{categories: string[], delivery_methods: array<string, string>, certification_types: array<string, string>, locations: string[]}
	 */
	public function get_filter_options(): array;
}
