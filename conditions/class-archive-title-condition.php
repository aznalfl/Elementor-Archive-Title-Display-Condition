<?php

namespace LukeLanza\ArchiveTitleCondition\Conditions;

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Classes\Comparator_Provider;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;
use ElementorPro\Modules\QueryControl\Module as QueryControlModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Archive_Title_Condition extends Condition_Base {

	public function get_name() {
		return 'archive_title';
	}

	public function get_group() {
		return 'archive';
	}

	public function get_label() {
		return esc_html__( 'Archive Title', 'elementor-archive-title-condition' );
	}

	public function check( $args ) : bool {
		if ( empty( $args['terms'] ) ) {
			return parent::check( $args );
		}

		$queried_object = get_queried_object();

		if ( ! ( $queried_object instanceof \WP_Term ) ) {
			// Not a term archive — "is" can never match, "is not" is always true.
			return Comparator_Provider::COMPARATOR_IS_NOT === $args['comparator'];
		}

		$selected_ids = array_map( 'intval', array_column( $args['terms'], 'id' ) );
		$is_match     = in_array( (int) $queried_object->term_id, $selected_ids, true );

		switch ( $args['comparator'] ) {
			case Comparator_Provider::COMPARATOR_IS:
				return $is_match;
			case Comparator_Provider::COMPARATOR_IS_NOT:
				return ! $is_match;
			default:
				return false;
		}
	}

	public function get_options() {
		$comparators = Comparator_Provider::get_comparators( [
			Comparator_Provider::COMPARATOR_IS,
			Comparator_Provider::COMPARATOR_IS_NOT,
		] );

		$this->add_control(
			'comparator',
			[
				'type'    => Controls_Manager::SELECT,
				'options' => $comparators,
				'default' => Comparator_Provider::COMPARATOR_IS,
			]
		);

		$public_taxonomies = array_values( get_taxonomies( [ 'publicly_queryable' => true ] ) );

		$this->add_control(
			'terms',
			[
				'type'         => QueryControlModule::QUERY_CONTROL_ID,
				'autocomplete' => [
					'object'  => QueryControlModule::QUERY_OBJECT_TAX,
					'display' => 'detailed',
					'query'   => [
						'taxonomy' => $public_taxonomies,
					],
				],
				'multiple'    => true,
				'required'    => true,
				'placeholder' => esc_html__( 'Type to search', 'elementor-archive-title-condition' ),
			]
		);
	}
}
