<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_Navbar_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_navbar';
    }

    public function get_title() {
        return 'نوار ناوبری';
    }

    public function get_icon() {
        return 'eicon-nav-menu';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'navbar', 'menu', 'header', 'منو', 'ناوبری' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    public function get_script_depends() {
        return [ 'cew-widgets-script' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'brand_section',
            [
                'label' => 'برند',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'brand_text',
            cew_with_dynamic( [
                'label'       => 'نام برند',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => get_bloginfo( 'name' ) ?: 'استودیو نوآ',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'brand_link',
            cew_with_dynamic( [
                'label'       => 'لینک برند',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => home_url( '/' ) ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'brand_logo',
            cew_with_dynamic( [
                'label' => 'لوگو (اختیاری)',
                'type'  => \Elementor\Controls_Manager::MEDIA,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'menu_section',
            [
                'label' => 'آیتم‌های منو',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_label',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'صفحه',
                'label_block' => true,
            ] )
        );

        $repeater->add_control(
            'item_link',
            cew_with_dynamic( [
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'menu_items',
            [
                'label'       => 'منو',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'item_label' => 'خانه', 'item_link' => [ 'url' => '#' ] ],
                    [ 'item_label' => 'خدمات', 'item_link' => [ 'url' => '#' ] ],
                    [ 'item_label' => 'نمونه کارها', 'item_link' => [ 'url' => '#' ] ],
                    [ 'item_label' => 'تماس', 'item_link' => [ 'url' => '#' ] ],
                ],
                'title_field' => '{{{ item_label }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'cta_section',
            [
                'label' => 'دکمه اقدام',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_cta',
            [
                'label'        => 'نمایش دکمه',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'cta_text',
            cew_with_dynamic( [
                'label'     => 'متن دکمه',
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'شروع پروژه',
                'condition' => [ 'show_cta' => 'yes' ],
            ] )
        );

        $this->add_control(
            'cta_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
                'condition'   => [ 'show_cta' => 'yes' ],
            ] )
        );

        $this->end_controls_section();

        /* Style — Elementor GUI */
        $this->start_controls_section(
            'style_bar_section',
            [
                'label' => 'نوار',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'sticky',
            [
                'label'        => 'چسبان به بالا',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ تأکید' ],
                cew_palette_color_args( '--cew-nav-accent', '{{WRAPPER}} .cew-nav', CEW_COLOR_ACCENT )
            )
        );

        $this->add_control(
            'bar_bg_color',
            array_merge(
                [ 'label' => 'پس‌زمینه' ],
                cew_palette_color_args( '--cew-nav-bg', '{{WRAPPER}} .cew-nav', CEW_COLOR_WHITE )
            )
        );

        cew_register_gui_padding( $this, 'nav_bar', '{{WRAPPER}} .cew-nav__bar' );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_text_section',
            [
                'label' => 'متن و دکمه',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        cew_register_gui_text_style( $this, 'brand', 'برند', '{{WRAPPER}} .cew-nav__brand-text', CEW_COLOR_INK );
        cew_register_gui_text_style( $this, 'links', 'لینک‌های منو', '{{WRAPPER}} .cew-nav__link', CEW_COLOR_MUTED );
        cew_register_gui_text_style( $this, 'cta', 'دکمه اقدام', '{{WRAPPER}} .cew-nav__cta', CEW_COLOR_WHITE );
        cew_register_gui_radius( $this, 'cta', '{{WRAPPER}} .cew-nav__cta', 'گردی دکمه' );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $uid      = 'cew-nav-' . $this->get_id();

        $brand_text = $settings['brand_text'] ?? '';
        $brand_url  = ! empty( $settings['brand_link']['url'] ) ? esc_url( $settings['brand_link']['url'] ) : home_url( '/' );
        $logo_url   = ! empty( $settings['brand_logo']['url'] ) ? esc_url( $settings['brand_logo']['url'] ) : '';
        $sticky     = ( $settings['sticky'] ?? '' ) === 'yes' ? ' cew-nav--sticky' : '';
        $show_cta   = ( $settings['show_cta'] ?? '' ) === 'yes';
        $cta_url    = ! empty( $settings['cta_link']['url'] ) ? esc_url( $settings['cta_link']['url'] ) : '#';
        $menu_items = $settings['menu_items'] ?? [];

        $this->add_inline_editing_attributes( 'brand_text', 'none' );
        $this->add_inline_editing_attributes( 'cta_text', 'none' );
        $this->add_render_attribute( 'brand_text', 'class', 'cew-nav__brand-text' );
        ?>
        <header class="cew-nav<?php echo esc_attr( $sticky ); ?>" dir="rtl" data-cew-nav>
            <div class="cew-nav__bar">
                <a class="cew-nav__brand" href="<?php echo $brand_url; ?>">
                    <?php if ( $logo_url ) : ?>
                        <img class="cew-nav__logo" src="<?php echo $logo_url; ?>" alt="<?php echo esc_attr( $brand_text ); ?>" width="120" height="36" />
                    <?php endif; ?>
                    <?php if ( $brand_text ) : ?>
                        <span <?php $this->print_render_attribute_string( 'brand_text' ); ?>><?php echo esc_html( $brand_text ); ?></span>
                    <?php endif; ?>
                </a>

                <button
                    class="cew-nav__toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="<?php echo esc_attr( $uid ); ?>"
                    aria-label="باز و بسته کردن منو"
                >
                    <span class="cew-nav__toggle-lines" aria-hidden="true"></span>
                </button>

                <div class="cew-nav__panel" id="<?php echo esc_attr( $uid ); ?>">
                    <?php if ( ! empty( $menu_items ) ) : ?>
                        <ul class="cew-nav__links">
                            <?php foreach ( $menu_items as $index => $item ) :
                                $label = $item['item_label'] ?? '';
                                $url   = ! empty( $item['item_link']['url'] ) ? esc_url( $item['item_link']['url'] ) : '#';
                                if ( '' === $label ) {
                                    continue;
                                }
                                $item_key = 'menu_items.' . $index . '.item_label';
                                $this->add_inline_editing_attributes( $item_key, 'none' );
                                ?>
                                <li class="cew-nav__item">
                                    <a class="cew-nav__link" href="<?php echo $url; ?>">
                                        <span <?php $this->print_render_attribute_string( $item_key ); ?>><?php echo esc_html( $label ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ( $show_cta && ! empty( $settings['cta_text'] ) ) : ?>
                        <a class="cew-nav__cta" href="<?php echo $cta_url; ?>">
                            <span <?php $this->print_render_attribute_string( 'cta_text' ); ?>><?php echo esc_html( $settings['cta_text'] ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>
        <?php
    }

    /**
     * Live editor preview (Underscore template) with inline editing.
     */
    protected function content_template() {
        ?>
        <#
        var uid = 'cew-nav-editor-' + view.getID();
        var brandUrl = ( settings.brand_link && settings.brand_link.url ) ? settings.brand_link.url : '#';
        var logoUrl = ( settings.brand_logo && settings.brand_logo.url ) ? settings.brand_logo.url : '';
        var sticky = settings.sticky === 'yes' ? ' cew-nav--sticky' : '';
        var showCta = settings.show_cta === 'yes';
        var ctaUrl = ( settings.cta_link && settings.cta_link.url ) ? settings.cta_link.url : '#';
        view.addInlineEditingAttributes( 'brand_text', 'none' );
        view.addInlineEditingAttributes( 'cta_text', 'none' );
        view.addRenderAttribute( 'brand_text', 'class', 'cew-nav__brand-text' );
        #>
        <header class="cew-nav{{{ sticky }}}" dir="rtl" data-cew-nav>
            <div class="cew-nav__bar">
                <a class="cew-nav__brand" href="{{{ brandUrl }}}">
                    <# if ( logoUrl ) { #>
                        <img class="cew-nav__logo" src="{{{ logoUrl }}}" alt="{{ settings.brand_text }}" width="120" height="36" />
                    <# } #>
                    <# if ( settings.brand_text ) { #>
                        <span {{{ view.getRenderAttributeString( 'brand_text' ) }}}>{{{ settings.brand_text }}}</span>
                    <# } #>
                </a>

                <button class="cew-nav__toggle" type="button" aria-expanded="false" aria-controls="{{{ uid }}}" aria-label="باز و بسته کردن منو">
                    <span class="cew-nav__toggle-lines" aria-hidden="true"></span>
                </button>

                <div class="cew-nav__panel" id="{{{ uid }}}">
                    <# if ( settings.menu_items && settings.menu_items.length ) { #>
                        <ul class="cew-nav__links">
                            <# _.each( settings.menu_items, function( item, index ) {
                                if ( ! item.item_label ) return;
                                var itemUrl = ( item.item_link && item.item_link.url ) ? item.item_link.url : '#';
                                var itemKey = 'menu_items.' + index + '.item_label';
                                view.addInlineEditingAttributes( itemKey, 'none' );
                            #>
                                <li class="cew-nav__item">
                                    <a class="cew-nav__link" href="{{{ itemUrl }}}">
                                        <span {{{ view.getRenderAttributeString( itemKey ) }}}>{{{ item.item_label }}}</span>
                                    </a>
                                </li>
                            <# }); #>
                        </ul>
                    <# } #>

                    <# if ( showCta && settings.cta_text ) { #>
                        <a class="cew-nav__cta" href="{{{ ctaUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'cta_text' ) }}}>{{{ settings.cta_text }}}</span>
                        </a>
                    <# } #>
                </div>
            </div>
        </header>
        <?php
    }
}
