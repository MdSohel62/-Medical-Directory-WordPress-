<?php

return array(
	'title'      => esc_html__( 'Single Post Settings', 'doclik' ),
	'id'         => 'single_post_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => 'single_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Single Post Source Type', 'doclik' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'doclik' ),
				'e' => esc_html__( 'Elementor', 'doclik' ),
			),
			'default' => 'd',
		),

		array(
			'id'       => 'single_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Post Default', 'doclik' ),
			'indent'   => true,
			'required' => [ 'single_source_type', '=', 'd' ],
		),
		array(
			'id'      => 'single_post_date',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Date', 'doclik' ),
			'desc'    => esc_html__( 'Enable to show post publish date on posts detail page', 'doclik' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_author',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author', 'doclik' ),
			'desc'    => esc_html__( 'Enable to show author on posts detail page', 'doclik' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_comments',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Comments', 'doclik' ),
			'desc'    => esc_html__( 'Enable to show number of comments on posts single page', 'doclik' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_share',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Social Share', 'doclik' ),
			'desc'    => esc_html__( 'Enable to show social Share options', 'doclik' ),
			'default' => false,
		),
		array(
			'id'       => 'single_social_share',
			'type'     => 'sortable',
			'title'    => esc_html__( 'Post Sharing Icons', 'doclik' ),
			'subtitle' => esc_html__( 'Select icons to activate social sharing icons in post detail page', 'doclik' ),
			'required' => array( 'blog_post_share', '=', true ),
			'mode'     => 'checkbox',
			'required' => array( 'single_post_share', '=', true ),
			'options'  => array(
				'facebook'    => esc_html__( 'Facebook', 'doclik' ),
				'twitter'     => esc_html__( 'Twitter', 'doclik' ),
				'gplus'       => esc_html__( 'Google Plus', 'doclik' ),
				'digg'        => esc_html__( 'Digg Digg', 'doclik' ),
				'reddit'      => esc_html__( 'Reddit', 'doclik' ),
				'linkedin'    => esc_html__( 'Linkedin', 'doclik' ),
				'pinterest'   => esc_html__( 'Pinterest', 'doclik' ),
				'stumbleupon' => esc_html__( 'Sumbleupon', 'doclik' ),
				'tumblr'      => esc_html__( 'Tumblr', 'doclik' ),
				'email'       => esc_html__( 'Email', 'doclik' ),
			),
		),
		array(
			'id'       => 'single_section_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'single_source_type', '=', 'd' ],
		),
	),
);





