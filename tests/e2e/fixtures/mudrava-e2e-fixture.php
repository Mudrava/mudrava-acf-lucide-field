<?php
/**
 * E2E fixture: local field group + seed posts with legacy/unknown values.
 *
 * Mirrored in the test site's wp-content/mu-plugins/. IDs are exposed via
 * REST slugs so the Playwright suite never hardcodes IDs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_block_editor_for_post_type', '__return_false' );

add_action(
	'acf/init',
	static function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'        => 'group_e2e_icons',
				'title'      => 'E2E Icons',
				'menu_order' => 0,
				'fields'     => array(
					array(
						'key'           => 'field_icon',
						'label'         => 'Feature Icon',
						'name'          => 'icon',
						'type'          => 'lucide_icon',
						'allow_null'    => 1,
						'ui'            => 1,
						'return_format' => 'name',
						'placeholder'   => 'Search icons…',
					),
					array(
						'key'           => 'field_badge',
						'label'         => 'Brand Badge',
						'name'          => 'badge',
						'type'          => 'lucide_icon',
						'allow_null'    => 1,
						'ui'            => 1,
						'return_format' => 'svg',
					),
					array(
						'key'           => 'field_strict',
						'label'         => 'Strict Icon',
						'name'          => 'strict_icon',
						'type'          => 'lucide_icon',
						'allow_null'    => 1,
						'ui'            => 1,
						'on_unknown'    => 'error',
						'return_format' => 'name',
					),
				),
				'location'   => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'post',
						),
					),
				),
			)
		);

		if ( class_exists( 'acf_field_repeater' ) && class_exists( 'acf_field_flexible_content' ) ) {
			acf_add_local_field_group(
				array(
					'key'        => 'group_e2e_pro_layouts',
					'title'      => 'E2E Pro Layouts',
					'menu_order' => 1,
					'fields'     => array(
						array(
							'key'        => 'field_repeater',
							'label'      => 'Icon Repeater',
							'name'       => 'icon_repeater',
							'type'       => 'repeater',
							'sub_fields' => array(
								array(
									'key'           => 'field_repeater_icon',
									'label'         => 'Repeater Icon',
									'name'          => 'repeater_icon',
									'type'          => 'lucide_icon',
									'allow_null'    => 1,
									'return_format' => 'name',
								),
							),
						),
						array(
							'key'      => 'field_flexible',
							'label'    => 'Icon Flexible',
							'name'     => 'icon_flexible',
							'type'     => 'flexible_content',
							'layouts'  => array(
								'icon_layout' => array(
									'key'        => 'layout_icon',
									'name'       => 'icon_layout',
									'label'      => 'Icon Layout',
									'sub_fields' => array(
										array(
											'key'           => 'field_flexible_icon',
											'label'         => 'Flexible Icon',
											'name'          => 'flexible_icon',
											'type'          => 'lucide_icon',
											'allow_null'    => 1,
											'return_format' => 'name',
										),
									),
								),
							),
						),
					),
					'location'   => array(
						array(
							array(
								'param'    => 'post_type',
								'operator' => '==',
								'value'    => 'post',
							),
						),
					),
				)
			);
		}
	}
);

add_action(
	'init',
	static function () {
		if ( ! is_blog_installed() || get_option( 'mudrava_e2e_seeded' ) ) {
			return;
		}

		$cases = array(
			'e2e-rocket'       => array( 'E2E rocket', 'rocket' ),
			'e2e-legacy-smile' => array( 'E2E legacy smile', 'smile' ),
			'e2e-legacy-history' => array( 'E2E legacy history', 'history' ),
			'e2e-simple-brand' => array( 'E2E simple brand', 'simple:facebook' ),
			'e2e-legacy-brand' => array( 'E2E legacy brand', 'youtube' ),
			'e2e-unknown'      => array( 'E2E unknown', 'totally-removed-icon' ),
			'e2e-prefixed'     => array( 'E2E prefixed', 'lucide:arrow-left' ),
		);

		foreach ( $cases as $slug => $case ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $case[0],
					'post_content' => '[lucide_icon name="' . $case[1] . '" size="32"]',
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, 'icon', $case[1] );
				update_post_meta( $post_id, '_icon', 'field_icon' );
				update_post_meta( $post_id, 'badge', 'simple:github' );
				update_post_meta( $post_id, '_badge', 'field_badge' );
			}
		}

		$strict_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => 'e2e-strict-unknown',
				'post_title'   => 'E2E strict unknown',
				'post_content' => 'strict',
			)
		);

		if ( $strict_id && ! is_wp_error( $strict_id ) ) {
			update_post_meta( $strict_id, 'icon', 'rocket' );
			update_post_meta( $strict_id, '_icon', 'field_icon' );
			update_post_meta( $strict_id, 'strict_icon', 'totally-removed-icon' );
			update_post_meta( $strict_id, '_strict_icon', 'field_strict' );
		}

		$pro_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => 'e2e-pro-layouts',
				'post_title'   => 'E2E Pro layouts',
				'post_content' => 'Pro layouts',
			)
		);

		if ( $pro_id && ! is_wp_error( $pro_id ) ) {
			update_post_meta( $pro_id, 'icon', 'rocket' );
			update_post_meta( $pro_id, '_icon', 'field_icon' );
			update_post_meta( $pro_id, 'icon_repeater', 2 );
			update_post_meta( $pro_id, '_icon_repeater', 'field_repeater' );
			update_post_meta( $pro_id, 'icon_repeater_0_repeater_icon', 'rocket' );
			update_post_meta( $pro_id, '_icon_repeater_0_repeater_icon', 'field_repeater_icon' );
			update_post_meta( $pro_id, 'icon_repeater_1_repeater_icon', 'simple:github' );
			update_post_meta( $pro_id, '_icon_repeater_1_repeater_icon', 'field_repeater_icon' );
			update_post_meta( $pro_id, 'icon_flexible', array( 'icon_layout' ) );
			update_post_meta( $pro_id, '_icon_flexible', 'field_flexible' );
			update_post_meta( $pro_id, 'icon_flexible_0_flexible_icon', 'smile' );
			update_post_meta( $pro_id, '_icon_flexible_0_flexible_icon', 'field_flexible_icon' );
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => 'e2e-shortcodes',
				'post_title'   => 'E2E Shortcodes',
				'post_content' => '<p>' .
					'[lucide_icon name="rocket" size="32" title="Launch"] ' .
					'[lucide_icon name="smile"] ' .
					'[lucide_icon name="simple:github" fill="#24292f"] ' .
					'[lucide_icon name="rocket" mode="sprite"]' .
					'</p>',
			)
		);

		update_option( 'mudrava_e2e_seeded', 1 );
	},
	30
);

add_action(
	'init',
	static function () {
		if ( ! is_blog_installed() || get_page_by_path( 'e2e-pro-layouts', OBJECT, 'post' ) ) {
			return;
		}

		$pro_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => 'e2e-pro-layouts',
				'post_title'   => 'E2E Pro layouts',
				'post_content' => 'Pro layouts',
			)
		);

		if ( ! $pro_id || is_wp_error( $pro_id ) ) {
			return;
		}

		update_post_meta( $pro_id, 'icon', 'rocket' );
		update_post_meta( $pro_id, '_icon', 'field_icon' );
		update_post_meta( $pro_id, 'icon_repeater', 2 );
		update_post_meta( $pro_id, '_icon_repeater', 'field_repeater' );
		update_post_meta( $pro_id, 'icon_repeater_0_repeater_icon', 'rocket' );
		update_post_meta( $pro_id, '_icon_repeater_0_repeater_icon', 'field_repeater_icon' );
		update_post_meta( $pro_id, 'icon_repeater_1_repeater_icon', 'simple:github' );
		update_post_meta( $pro_id, '_icon_repeater_1_repeater_icon', 'field_repeater_icon' );
		update_post_meta( $pro_id, 'icon_flexible', array( 'icon_layout' ) );
		update_post_meta( $pro_id, '_icon_flexible', 'field_flexible' );
		update_post_meta( $pro_id, 'icon_flexible_0_flexible_icon', 'smile' );
		update_post_meta( $pro_id, '_icon_flexible_0_flexible_icon', 'field_flexible_icon' );
	},
	32
);

add_action(
	'init',
	static function () {
		if ( ! is_blog_installed() || get_option( 'mudrava_e2e_demo_seeded' ) ) {
			return;
		}

		$rocket   = get_page_by_path( 'e2e-rocket', OBJECT, 'post' );
		$edit_url = $rocket ? admin_url( 'post.php?post=' . $rocket->ID . '&action=edit' ) : admin_url( 'edit.php' );
		$content  = '<h2>ACF icon fields</h2>' .
			'<p><a href="' . esc_url( $edit_url ) . '">' . ( $rocket ? 'Open ACF icon fields' : 'Open Posts' ) . '</a></p>' .
			'<p><a href="' . esc_url( home_url( '/e2e-shortcodes/' ) ) . '">Open shortcode demo</a></p>' .
			'<p><a href="' . esc_url( admin_url( 'options-general.php?page=mudrava-lucide-icons' ) ) . '">Open Custom Icons</a></p>';
		$demo     = get_page_by_path( 'e2e-acf-demo', OBJECT, 'page' );

		if ( $demo ) {
			$demo_id = wp_update_post(
				array(
					'ID'           => $demo->ID,
					'post_content' => $content,
				)
			);
		} else {
			$demo_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => 'e2e-acf-demo',
					'post_title'   => 'ACF field demo',
					'post_content' => $content,
				)
			);
		}

		if ( is_wp_error( $demo_id ) || ! $demo_id ) {
			return;
		}

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $demo_id );
		update_option( 'mudrava_e2e_demo_seeded', 1 );
	},
	31
);

add_shortcode(
	'mudrava_pro_layouts_demo',
	static function () {
		if ( ! function_exists( 'get_field' ) ) {
			return '';
		}

		$pro = get_page_by_path( 'e2e-pro-layouts', OBJECT, 'post' );

		if ( ! $pro ) {
			return '';
		}

		$repeater = get_field( 'icon_repeater', $pro->ID );
		$flexible = get_field( 'icon_flexible', $pro->ID );
		$html     = '<h2>Repeater</h2><ul>';

		foreach ( (array) $repeater as $row ) {
			$value = isset( $row['repeater_icon'] ) ? $row['repeater_icon'] : '';
			$html .= '<li>' . mudrava_get_lucide_icon( $value ) . ' <code>' . esc_html( $value ) . '</code></li>';
		}

		$html .= '</ul><h2>Flexible content</h2><ul>';

		foreach ( (array) $flexible as $row ) {
			$value = isset( $row['flexible_icon'] ) ? $row['flexible_icon'] : '';
			$html .= '<li>' . mudrava_get_lucide_icon( $value ) . ' <code>' . esc_html( $value ) . '</code></li>';
		}

		return $html . '</ul>';
	}
);

add_action(
	'init',
	static function () {
		if ( ! is_blog_installed() || get_page_by_path( 'e2e-pro-layouts-demo', OBJECT, 'page' ) ) {
			return;
		}

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => 'e2e-pro-layouts-demo',
				'post_title'   => 'Pro repeater and flexible demo',
				'post_content' => '[mudrava_pro_layouts_demo]',
			)
		);
	},
	33
);
