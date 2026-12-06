<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_Hero_Card_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_hero_card';
    }

    public function get_title() {
        return 'کارت معرفی اختصاصی';
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'محتوا',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'   => 'عنوان',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'طراحی وب مدرن و سریع',
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'   => 'توضیحات',
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'توضیح کوتاه درباره سرویس یا محصول شما در این بخش قرار می‌گیرد.',
            ] )
        );

        $this->add_control(
            'button_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مشاهده جزئیات',
            ] )
        );

        $this->add_control(
            'button_link',
            cew_with_dynamic( [
                'label'   => 'لینک دکمه',
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ] )
        );

        $this->end_controls_section();

        /* Style — Elementor GUI */
        $this->start_controls_section(
            'style_box_section',
            [
                'label' => 'جعبه',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'surface_color',
            array_merge(
                [ 'label' => 'پس‌زمینه' ],
                cew_palette_color_args( '--cew-card-bg', '{{WRAPPER}} .cew-card', CEW_COLOR_SOFT )
            )
        );

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ تأکید دکمه' ],
                cew_palette_color_args( '--cew-card-accent', '{{WRAPPER}} .cew-card', CEW_COLOR_ACCENT )
            )
        );

        cew_register_gui_padding( $this, 'card', '{{WRAPPER}} .cew-card' );
        cew_register_gui_radius( $this, 'card', '{{WRAPPER}} .cew-card' );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_text_section',
            [
                'label' => 'متن و دکمه',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        cew_register_gui_text_style( $this, 'title', 'عنوان', '{{WRAPPER}} .cew-card__title', CEW_COLOR_NAVY );
        cew_register_gui_text_style( $this, 'description', 'توضیحات', '{{WRAPPER}} .cew-card__desc', CEW_COLOR_MUTED );
        cew_register_gui_text_style( $this, 'button', 'دکمه', '{{WRAPPER}} .cew-card__btn', CEW_COLOR_WHITE );
        cew_register_gui_radius( $this, 'button', '{{WRAPPER}} .cew-card__btn', 'گردی دکمه' );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $url      = ! empty( $settings['button_link']['url'] ) ? esc_url( $settings['button_link']['url'] ) : '#';

        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'description', 'basic' );
        $this->add_inline_editing_attributes( 'button_text', 'none' );

        $this->add_render_attribute( 'title', 'class', 'cew-card__title' );
        $this->add_render_attribute( 'description', 'class', 'cew-card__desc' );
        ?>
        <div class="cew-card" dir="rtl">
            <h3 <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $settings['title'] ); ?></h3>
            <p <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $settings['description'] ); ?></p>
            <a href="<?php echo $url; ?>" class="cew-card__btn">
                <span <?php $this->print_render_attribute_string( 'button_text' ); ?>><?php echo esc_html( $settings['button_text'] ); ?></span>
            </a>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var url = ( settings.button_link && settings.button_link.url ) ? settings.button_link.url : '#';
        view.addInlineEditingAttributes( 'title', 'none' );
        view.addInlineEditingAttributes( 'description', 'basic' );
        view.addInlineEditingAttributes( 'button_text', 'none' );
        view.addRenderAttribute( 'title', 'class', 'cew-card__title' );
        view.addRenderAttribute( 'description', 'class', 'cew-card__desc' );
        #>
        <div class="cew-card" dir="rtl">
            <h3 {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h3>
            <p {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
            <a href="{{{ url }}}" class="cew-card__btn">
                <span {{{ view.getRenderAttributeString( 'button_text' ) }}}>{{{ settings.button_text }}}</span>
            </a>
        </div>
        <?php
    }
}
