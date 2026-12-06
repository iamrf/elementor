<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_Home_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_home_hero';
    }

    public function get_title() {
        return 'هیرو صفحه اصلی';
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'hero', 'banner', 'home', 'هیرو', 'بنر' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    protected function register_controls() {

        /* ── محتوا ── */
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'محتوا',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'brand',
            cew_with_dynamic( [
                'label'       => 'نام برند',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => get_bloginfo( 'name' ) ?: 'استودیو نوآ',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'headline',
            cew_with_dynamic( [
                'label'       => 'تیتر اصلی',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'تجربه‌ای تازه از طراحی وب، سریع و ماندگار',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'       => 'توضیح کوتاه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'از ایده تا انتشار، رابط‌هایی می‌سازیم که روی موبایل و دسکتاپ یکسان روان و خوانا باشند.',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'background_image',
            cew_with_dynamic( [
                'label'   => 'تصویر پس‌زمینه',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80',
                ],
            ] )
        );

        $this->end_controls_section();

        /* ── دکمه‌ها ── */
        $this->start_controls_section(
            'cta_section',
            [
                'label' => 'دکمه‌های اقدام',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'primary_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه اصلی',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'شروع پروژه',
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
                'label'        => 'نمایش دکمه فرعی',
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
                'label'     => 'متن دکمه فرعی',
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'نمونه کارها',
                'condition' => [ 'show_secondary' => 'yes' ],
            ] )
        );

        $this->add_control(
            'secondary_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه فرعی',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
                'condition'   => [ 'show_secondary' => 'yes' ],
            ] )
        );

        $this->end_controls_section();

        /* Style — Elementor GUI */
        $this->start_controls_section(
            'style_layout_section',
            [
                'label' => 'چیدمان',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'min_height',
            [
                'label'   => 'حداقل ارتفاع',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'tall',
                'options' => [
                    'compact' => 'فشرده',
                    'tall'    => 'استاندارد',
                    'full'    => 'تمام صفحه',
                ],
            ]
        );

        $this->add_control(
            'overlay_opacity',
            [
                'label'      => 'شفافیت پوشش تیره',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [
                    'px' => [ 'min' => 0.35, 'max' => 0.85, 'step' => 0.05 ],
                ],
                'default'    => [ 'size' => 0.62 ],
                'selectors'  => [
                    '{{WRAPPER}} .cew-hero' => '--cew-hero-overlay: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ تأکید' ],
                cew_palette_color_args( '--cew-hero-accent', '{{WRAPPER}} .cew-hero', CEW_COLOR_ACCENT )
            )
        );

        cew_register_gui_padding( $this, 'hero', '{{WRAPPER}} .cew-hero' );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_text_section',
            [
                'label' => 'متن و دکمه‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        cew_register_gui_text_style( $this, 'brand', 'برند', '{{WRAPPER}} .cew-hero__brand', CEW_COLOR_ACCENT );
        cew_register_gui_text_style( $this, 'headline', 'تیتر', '{{WRAPPER}} .cew-hero__title', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'description', 'توضیح', '{{WRAPPER}} .cew-hero__desc', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'primary_btn', 'دکمه اصلی', '{{WRAPPER}} .cew-hero__btn--primary', CEW_COLOR_WHITE );
        cew_register_gui_text_style( $this, 'secondary_btn', 'دکمه فرعی', '{{WRAPPER}} .cew-hero__btn--ghost', CEW_COLOR_SURFACE );
        cew_register_gui_radius( $this, 'hero_btn', '{{WRAPPER}} .cew-hero__btn', 'گردی دکمه‌ها' );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $brand       = $settings['brand'] ?? '';
        $headline    = $settings['headline'] ?? '';
        $description = $settings['description'] ?? '';
        $bg_url      = ! empty( $settings['background_image']['url'] ) ? esc_url( $settings['background_image']['url'] ) : '';
        $min_height  = sanitize_html_class( $settings['min_height'] ?? 'tall' );

        $primary_url = ! empty( $settings['primary_link']['url'] ) ? esc_url( $settings['primary_link']['url'] ) : '#';
        $primary_target = ! empty( $settings['primary_link']['is_external'] ) ? ' target="_blank"' : '';
        $primary_nofollow = ! empty( $settings['primary_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        $show_secondary = ( $settings['show_secondary'] ?? '' ) === 'yes';
        $secondary_url  = ! empty( $settings['secondary_link']['url'] ) ? esc_url( $settings['secondary_link']['url'] ) : '#';
        $secondary_target = ! empty( $settings['secondary_link']['is_external'] ) ? ' target="_blank"' : '';
        $secondary_nofollow = ! empty( $settings['secondary_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        $style_vars = $bg_url ? '--cew-hero-bg:url(' . esc_url( $bg_url ) . ');' : '';

        $this->add_inline_editing_attributes( 'brand', 'none' );
        $this->add_inline_editing_attributes( 'headline', 'basic' );
        $this->add_inline_editing_attributes( 'description', 'basic' );
        $this->add_inline_editing_attributes( 'primary_text', 'none' );
        $this->add_inline_editing_attributes( 'secondary_text', 'none' );

        $this->add_render_attribute( 'brand', 'class', 'cew-hero__brand' );
        $this->add_render_attribute( 'headline', 'class', 'cew-hero__title' );
        $this->add_render_attribute( 'description', 'class', 'cew-hero__desc' );
        ?>
        <section class="cew-hero cew-hero--<?php echo esc_attr( $min_height ); ?>" dir="rtl" style="<?php echo esc_attr( $style_vars ); ?>">
            <div class="cew-hero__media" aria-hidden="true"></div>
            <div class="cew-hero__veil" aria-hidden="true"></div>

            <div class="cew-hero__inner">
                <?php if ( $brand ) : ?>
                    <p <?php $this->print_render_attribute_string( 'brand' ); ?>><?php echo esc_html( $brand ); ?></p>
                <?php endif; ?>

                <?php if ( $headline ) : ?>
                    <h1 <?php $this->print_render_attribute_string( 'headline' ); ?>><?php echo esc_html( $headline ); ?></h1>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <div class="cew-hero__actions">
                    <?php if ( ! empty( $settings['primary_text'] ) ) : ?>
                        <a class="cew-hero__btn cew-hero__btn--primary"
                           href="<?php echo $primary_url; ?>"<?php echo $primary_target . $primary_nofollow; ?>>
                            <span <?php $this->print_render_attribute_string( 'primary_text' ); ?>><?php echo esc_html( $settings['primary_text'] ); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ( $show_secondary && ! empty( $settings['secondary_text'] ) ) : ?>
                        <a class="cew-hero__btn cew-hero__btn--ghost"
                           href="<?php echo $secondary_url; ?>"<?php echo $secondary_target . $secondary_nofollow; ?>>
                            <span <?php $this->print_render_attribute_string( 'secondary_text' ); ?>><?php echo esc_html( $settings['secondary_text'] ); ?></span>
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
        var bgUrl = ( settings.background_image && settings.background_image.url ) ? settings.background_image.url : '';
        var minHeight = settings.min_height || 'tall';
        var primaryUrl = ( settings.primary_link && settings.primary_link.url ) ? settings.primary_link.url : '#';
        var secondaryUrl = ( settings.secondary_link && settings.secondary_link.url ) ? settings.secondary_link.url : '#';
        var showSecondary = settings.show_secondary === 'yes';
        var styleVars = '';
        if ( bgUrl ) {
            styleVars += '--cew-hero-bg:url(' + bgUrl + ');';
        }
        view.addInlineEditingAttributes( 'brand', 'none' );
        view.addInlineEditingAttributes( 'headline', 'basic' );
        view.addInlineEditingAttributes( 'description', 'basic' );
        view.addInlineEditingAttributes( 'primary_text', 'none' );
        view.addInlineEditingAttributes( 'secondary_text', 'none' );
        view.addRenderAttribute( 'brand', 'class', 'cew-hero__brand' );
        view.addRenderAttribute( 'headline', 'class', 'cew-hero__title' );
        view.addRenderAttribute( 'description', 'class', 'cew-hero__desc' );
        #>
        <section class="cew-hero cew-hero--{{{ minHeight }}}" dir="rtl" style="{{{ styleVars }}}">
            <div class="cew-hero__media" aria-hidden="true"></div>
            <div class="cew-hero__veil" aria-hidden="true"></div>
            <div class="cew-hero__inner">
                <# if ( settings.brand ) { #>
                    <p {{{ view.getRenderAttributeString( 'brand' ) }}}>{{{ settings.brand }}}</p>
                <# } #>
                <# if ( settings.headline ) { #>
                    <h1 {{{ view.getRenderAttributeString( 'headline' ) }}}>{{{ settings.headline }}}</h1>
                <# } #>
                <# if ( settings.description ) { #>
                    <p {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
                <# } #>
                <div class="cew-hero__actions">
                    <# if ( settings.primary_text ) { #>
                        <a class="cew-hero__btn cew-hero__btn--primary" href="{{{ primaryUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'primary_text' ) }}}>{{{ settings.primary_text }}}</span>
                        </a>
                    <# } #>
                    <# if ( showSecondary && settings.secondary_text ) { #>
                        <a class="cew-hero__btn cew-hero__btn--ghost" href="{{{ secondaryUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'secondary_text' ) }}}>{{{ settings.secondary_text }}}</span>
                        </a>
                    <# } #>
                </div>
            </div>
        </section>
        <?php
    }
}
