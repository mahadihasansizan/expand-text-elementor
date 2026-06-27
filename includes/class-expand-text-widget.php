<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Expand_Text_Elementor_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'expand_text';
	}

	public function get_title() {
		return esc_html__( 'Expand Text', 'expand-text-elementor' );
	}

	public function get_icon() {
		return 'eicon-editor-paragraph';
	}

	public function get_categories() {
		return array( 'basic' );
	}

	public function get_style_depends() {
		return array( 'expand-text-elementor' );
	}

	public function get_script_depends() {
		return array( 'expand-text-elementor' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'expand-text-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'content',
			array(
				'label'   => esc_html__( 'Text', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Paste your text here...', 'expand-text-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'limit_type',
			array(
				'label'   => esc_html__( 'Limit Type', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'words',
				'options' => array(
					'words' => esc_html__( 'Words', 'expand-text-elementor' ),
					'chars' => esc_html__( 'Characters', 'expand-text-elementor' ),
				),
			)
		);

		$this->add_control(
			'limit_amount',
			array(
				'label' => esc_html__( 'Limit Amount', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'default' => 50,
				'min'   => 1,
				'step'  => 1,
			)
		);

		$this->add_control(
			'more_label',
			array(
				'label'   => esc_html__( '"See more" Label', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'See more', 'expand-text-elementor' ),
			)
		);

		$this->add_control(
			'less_label',
			array(
				'label'   => esc_html__( '"See less" Label', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'See less', 'expand-text-elementor' ),
			)
		);

		$this->add_control(
			'enable_see_less',
			array(
				'label'        => esc_html__( 'Enable "See less"', 'expand-text-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'expand-text-elementor' ),
				'label_off'    => esc_html__( 'No', 'expand-text-elementor' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'button_style',
			array(
				'label'   => esc_html__( 'Toggle Style', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'link',
				'options' => array(
					'link'   => esc_html__( 'Simple Link', 'expand-text-elementor' ),
					'button' => esc_html__( 'Button', 'expand-text-elementor' ),
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'   => esc_html__( 'Alignment', 'expand-text-elementor' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'expand-text-elementor' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'expand-text-elementor' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'expand-text-elementor' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .expand-text-wrap' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'expand-text-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label' => esc_html__( 'Color', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .expand-text-content' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .expand-text-content',
			)
		);

		$this->add_responsive_control(
			'text_spacing',
			array(
				'label'      => esc_html__( 'Text Bottom Spacing', 'expand-text-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'default'    => array(
					'size' => 8,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .expand-text-content' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_toggle',
			array(
				'label' => esc_html__( 'Toggle', 'expand-text-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'toggle_typography',
				'selector' => '{{WRAPPER}} .expand-text-toggle',
			)
		);

		$this->start_controls_tabs( 'toggle_tabs' );

		$this->start_controls_tab(
			'toggle_tab_normal',
			array(
				'label' => esc_html__( 'Normal', 'expand-text-elementor' ),
			)
		);

		$this->add_control(
			'toggle_color',
			array(
				'label' => esc_html__( 'Text Color', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .expand-text-toggle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_bg',
			array(
				'label' => esc_html__( 'Background', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .expand-text-toggle.is-button' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'button_style' => 'button',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'toggle_tab_hover',
			array(
				'label' => esc_html__( 'Hover', 'expand-text-elementor' ),
			)
		);

		$this->add_control(
			'toggle_color_hover',
			array(
				'label' => esc_html__( 'Text Color', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .expand-text-toggle:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_bg_hover',
			array(
				'label' => esc_html__( 'Background', 'expand-text-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .expand-text-toggle.is-button:hover' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'button_style' => 'button',
				),
			)
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'      => 'toggle_border',
				'selector'  => '{{WRAPPER}} .expand-text-toggle.is-button',
				'condition'  => array(
					'button_style' => 'button',
				),
			)
		);

		$this->add_responsive_control(
			'toggle_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'expand-text-elementor' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .expand-text-toggle.is-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'button_style' => 'button',
				),
			)
		);

		$this->add_responsive_control(
			'toggle_padding',
			array(
				'label'      => esc_html__( 'Padding', 'expand-text-elementor' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .expand-text-toggle.is-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'button_style' => 'button',
				),
			)
		);

		$this->add_responsive_control(
			'toggle_margin',
			array(
				'label'     => esc_html__( 'Margin', 'expand-text-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors' => array(
					'{{WRAPPER}} .expand-text-toggle-bottom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	private function make_excerpt( $html, $type, $limit ) {
		$plain = wp_strip_all_tags( $html, true );

		if ( 'chars' === $type ) {
			if ( mb_strlen( $plain ) <= $limit ) {
				return $plain;
			}

			return mb_substr( $plain, 0, $limit );
		}

		$words = preg_split( '/\s+/', trim( $plain ) );
		if ( ! is_array( $words ) || count( $words ) <= $limit ) {
			return $plain;
		}

		$words = array_slice( $words, 0, $limit );

		return implode( ' ', $words );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$full_html = isset( $settings['content'] ) ? wp_kses_post( $settings['content'] ) : '';
		$limit_type = ( isset( $settings['limit_type'] ) && 'chars' === $settings['limit_type'] ) ? 'chars' : 'words';
		$limit_amount = absint( $settings['limit_amount'] ?? 50 );
		$limit_amount = max( 1, $limit_amount );

		$more_label  = isset( $settings['more_label'] ) ? $settings['more_label'] : esc_html__( 'See more', 'expand-text-elementor' );
		$less_label  = isset( $settings['less_label'] ) ? $settings['less_label'] : esc_html__( 'See less', 'expand-text-elementor' );
		$enable_less = isset( $settings['enable_see_less'] ) && 'yes' === $settings['enable_see_less'];
		$is_button   = isset( $settings['button_style'] ) && 'button' === $settings['button_style'];

		$excerpt       = $this->make_excerpt( $full_html, $limit_type, $limit_amount );
		$plain_full    = wp_strip_all_tags( $full_html, true );
		$needs_toggle  = ( trim( $excerpt ) !== trim( $plain_full ) );
		$uid           = 'expand-text-' . $this->get_id();
		$button_class  = $is_button ? 'is-button' : 'is-link';
		$full_id       = $uid . '-full';
		?>
		<div
			class="expand-text-wrap"
			id="<?php echo esc_attr( $uid ); ?>"
			data-enable-less="<?php echo esc_attr( $enable_less ? '1' : '0' ); ?>"
			data-needs-toggle="<?php echo esc_attr( $needs_toggle ? '1' : '0' ); ?>"
		>
			<div class="expand-text-content">
				<?php if ( $needs_toggle ) : ?>
					<div class="expand-text-inline">
						<span class="expand-text-excerpt"><?php echo esc_html( $excerpt ); ?>&hellip;</span>
						<button
							type="button"
							class="expand-text-toggle expand-text-toggle-more <?php echo esc_attr( $button_class ); ?>"
							aria-expanded="false"
							aria-controls="<?php echo esc_attr( $full_id ); ?>"
						>
							<?php echo esc_html( $more_label ); ?>
						</button>
					</div>

					<div class="expand-text-full" id="<?php echo esc_attr( $full_id ); ?>" hidden>
						<?php echo wp_kses_post( $full_html ); ?>
					</div>

					<?php if ( $enable_less ) : ?>
						<div class="expand-text-toggle-bottom" hidden>
							<button
								type="button"
								class="expand-text-toggle expand-text-toggle-less <?php echo esc_attr( $button_class ); ?>"
								aria-expanded="true"
								aria-controls="<?php echo esc_attr( $full_id ); ?>"
							>
								<?php echo esc_html( $less_label ); ?>
							</button>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="expand-text-full"><?php echo wp_kses_post( $full_html ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
