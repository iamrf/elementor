<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Conversion CTA banner — dual buttons, optional media, mobile-stacked actions.
 */
class CEW_Cta_Banner_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_cta_banner';
    }

    public function get_title() {
        return 'بنر فراخوان';
    }

    public function get_icon() {
        return 'eicon-call-to-action';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'cta', 'banner', 'فراخوان', 'بنر', 'دکمه' ];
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
            'eyebrow',
            cew_with_dynamic( [
                'label'       => 'متن کوتاه بالا',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آماده همکاری',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'برای پروژه بعدی‌تان مشاوره رایگان بگیرید',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'       => 'توضیح',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'کارشناسان ما در انتخاب تجهیزات، برآورد هزینه و زمان تحویل همراه شما هستند.',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'image',
            cew_with_dynamic( [
                'label' => 'تصویر پس‌زمینه (اختیاری)',
                'type'  => \Elementor\Controls_Manager::MEDIA,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'buttons_section',
            [
                'label' => 'دکمه‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'primary_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه اصلی',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'درخواست مشاوره',
            ] )
        );

        $this->add_control(
            'primary_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه اصلی',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'show_secondary',
            [
                'label'        => 'نمایش دکمه دوم',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'secondary_text',
            cew_with_dynamic( [
                'label'     => 'متن دکمه دوم',
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'مشاهده محصولات',
                'condition' => [ 'show_secondary' => 'yes' ],
            ] )
        );

        $this->add_control(
            'secondary_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه دوم',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
                'condition'   => [ 'show_secondary' => 'yes' ],
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => 'ظاهر',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'bg_color',
            array_merge(
                [ 'label' => 'پس‌زمینه' ],
                cew_palette_color_args( '--cew-cta-bg', '{{WRAPPER}} .cew-cta', CEW_COLOR_ALMAS_NAVY )
            )
        );

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ دکمه اصلی' ],
                cew_palette_color_args( '--cew-cta-accent', '{{WRAPPER}} .cew-cta', CEW_COLOR_ALMAS_ORANGE )
            )
        );

        $this->add_control(
            'overlay_opacity',
            [
                'label'      => 'شدت پوشش تصویر',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range'      => [ '%' => [ 'min' => 40, 'max' => 95 ] ],
                'default'    => [ 'unit' => '%', 'size' => 78 ],
                'selectors'  => [
                    '{{WRAPPER}} .cew-cta' => '--cew-cta-overlay: {{SIZE}}%;',
                ],
            ]
        );

        cew_register_gui_text_style( $this, 'title', 'عنوان', '{{WRAPPER}} .cew-cta__title', CEW_COLOR_WHITE );
        cew_register_gui_text_style( $this, 'desc', 'توضیح', '{{WRAPPER}} .cew-cta__desc', CEW_COLOR_WHITE );
        cew_register_gui_radius( $this, 'banner', '{{WRAPPER}} .cew-cta', 'گردی بنر' );
        cew_register_gui_padding( $this, 'banner', '{{WRAPPER}} .cew-cta' );
        cew_register_gui_radius( $this, 'btn', '{{WRAPPER}} .cew-cta__btn', 'گردی دکمه' );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'description', 'basic' );
        $this->add_inline_editing_attributes( 'primary_text', 'none' );
        $this->add_inline_editing_attributes( 'secondary_text', 'none' );

        $img = ! empty( $s['image']['url'] ) ? esc_url( $s['image']['url'] ) : '';
        $show_secondary = ! empty( $s['show_secondary'] ) && 'yes' === $s['show_secondary'];
        ?>
        <section
            class="cew-cta<?php echo $img ? ' has-media' : ''; ?>"
            dir="rtl"
            <?php echo $img ? ' style="--cew-cta-image:url(' . esc_url( $img ) . ')"' : ''; ?>
        >
            <?php if ( $img ) : ?>
                <span class="cew-cta__media" aria-hidden="true"></span>
                <span class="cew-cta__veil" aria-hidden="true"></span>
            <?php endif; ?>

            <div class="cew-cta__inner">
                <div class="cew-cta__copy">
                    <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                        <p class="cew-cta__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['title'] ) ) : ?>
                        <h2 class="cew-cta__title" <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['description'] ) ) : ?>
                        <p class="cew-cta__desc" <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $s['description'] ); ?></p>
                    <?php endif; ?>
                </div>

                <div class="cew-cta__actions">
                    <?php if ( ! empty( $s['primary_text'] ) ) : ?>
                        <a class="cew-cta__btn cew-cta__btn--primary" <?php echo cew_link_attrs( $s['primary_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'primary_text' ); ?>><?php echo esc_html( $s['primary_text'] ); ?></span>
                            <?php echo cew_icon_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $show_secondary && ! empty( $s['secondary_text'] ) ) : ?>
                        <a class="cew-cta__btn cew-cta__btn--ghost" <?php echo cew_link_attrs( $s['secondary_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'secondary_text' ); ?>><?php echo esc_html( $s['secondary_text'] ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        view.addInlineEditingAttributes( 'eyebrow', 'none' );
        view.addInlineEditingAttributes( 'title', 'none' );
        view.addInlineEditingAttributes( 'description', 'basic' );
        view.addInlineEditingAttributes( 'primary_text', 'none' );
        view.addInlineEditingAttributes( 'secondary_text', 'none' );
        var img = ( settings.image && settings.image.url ) ? settings.image.url : '';
        var primaryUrl = ( settings.primary_link && settings.primary_link.url ) ? settings.primary_link.url : '#';
        var secondaryUrl = ( settings.secondary_link && settings.secondary_link.url ) ? settings.secondary_link.url : '#';
        var showSecondary = settings.show_secondary === 'yes';
        var arrowSvg = '<svg class="cew-icon-arrow" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>';
        #>
        <section class="cew-cta<# if ( img ) { #> has-media<# } #>" dir="rtl"<# if ( img ) { #> style="--cew-cta-image:url({{{ img }}})"<# } #>>
            <# if ( img ) { #>
                <span class="cew-cta__media" aria-hidden="true"></span>
                <span class="cew-cta__veil" aria-hidden="true"></span>
            <# } #>
            <div class="cew-cta__inner">
                <div class="cew-cta__copy">
                    <# if ( settings.eyebrow ) { #>
                        <p class="cew-cta__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
                    <# } #>
                    <# if ( settings.title ) { #>
                        <h2 class="cew-cta__title" {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h2>
                    <# } #>
                    <# if ( settings.description ) { #>
                        <p class="cew-cta__desc" {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
                    <# } #>
                </div>
                <div class="cew-cta__actions">
                    <# if ( settings.primary_text ) { #>
                        <a class="cew-cta__btn cew-cta__btn--primary" href="{{{ primaryUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'primary_text' ) }}}>{{{ settings.primary_text }}}</span>
                            {{{ arrowSvg }}}
                        </a>
                    <# } #>
                    <# if ( showSecondary && settings.secondary_text ) { #>
                        <a class="cew-cta__btn cew-cta__btn--ghost" href="{{{ secondaryUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'secondary_text' ) }}}>{{{ settings.secondary_text }}}</span>
                        </a>
                    <# } #>
                </div>
            </div>
        </section>
        <?php
    }
}
