<?php
/**
 * Read-only training entity value object.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Immutable representation of a training program.
 */
class Fresh_Training {
	public readonly string $id;
	public readonly string $slug;
	public readonly string $title;
	public readonly string $category;
	public readonly string $delivery_method;
	public readonly string $certification_type;
	public readonly string $location;
	public readonly string $start_date;
	public readonly string $end_date;
	public readonly string $thumbnail_url;
	public readonly string $hero_image_url;
	public readonly string $certification_note;
	public readonly string $about;
	public readonly array $modules;
	public readonly array $requirements;
	public readonly array $facilities;
	public readonly array $training_methods;
	public readonly array $schedules;

	/**
	 * Initializes a training entity from an associative array.
	 *
	 * @param array $data Raw training attributes.
	 */
	public function __construct( array $data ) {
		$this->id                 = (string) ( $data['id'] ?? '' );
		$this->slug               = (string) ( $data['slug'] ?? '' );
		$this->title              = (string) ( $data['title'] ?? '' );
		$this->category           = (string) ( $data['category'] ?? '' );
		$this->delivery_method    = (string) ( $data['delivery_method'] ?? 'online' );
		$this->certification_type = (string) ( $data['certification_type'] ?? 'certified' );
		$this->location           = (string) ( $data['location'] ?? '' );
		$this->start_date         = (string) ( $data['start_date'] ?? '' );
		$this->end_date           = (string) ( $data['end_date'] ?? '' );
		$this->thumbnail_url      = (string) ( $data['thumbnail_url'] ?? '' );
		$this->hero_image_url     = (string) ( $data['hero_image_url'] ?? '' );
		$this->certification_note = (string) ( $data['certification_note'] ?? '' );
		$this->about              = (string) ( $data['about'] ?? '' );
		$this->modules            = is_array( $data['modules'] ?? null ) ? $data['modules'] : array();
		$this->requirements       = is_array( $data['requirements'] ?? null ) ? $data['requirements'] : array();
		$this->facilities         = is_array( $data['facilities'] ?? null ) ? $data['facilities'] : array();
		$this->training_methods   = is_array( $data['training_methods'] ?? null ) ? $data['training_methods'] : array();
		$this->schedules          = is_array( $data['schedules'] ?? null ) ? $data['schedules'] : array();
	}
}
