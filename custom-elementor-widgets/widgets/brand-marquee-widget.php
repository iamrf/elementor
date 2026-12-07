<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Brand logo marquee with eyebrow + highlighted Persian heading.
 */
class CEW_Brand_Marquee_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_brand_marquee';
    }

    public function get_title() {
        return 'مارکی برندها';
    }

    public function get_icon() {
        return 'eicon-carousel';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'brand', 'logo', 'marquee', 'برند', 'لوگو' ];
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
                'label'       => 'متن انگلیسی بالای تیتر',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Trusted partners',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'heading',
            cew_with_dynamic( [
                'label'       => 'تیتر فارسی',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'همکار برندهای معتبر صنعتی',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'highlight',
            cew_with_dynamic( [
                'label'       => 'کلمه هایلایت (آبی)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'معتبر',
                'label_block' => true,
            ] )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'logo',
            cew_with_dynamic( [
                'label' => 'لوگو',
                'type'  => \Elementor\Controls_Manager::MEDIA,
            ] )
        );

        $repeater->add_control(
            'logo_url',
            cew_with_dynamic( [
                'label'       => 'لینک (اختیاری)',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '' ],
                'label_block' => true,
            ] )
        );

        $repeater->add_control(
            'logo_alt',
            cew_with_dynamic( [
                'label'   => 'متن جایگزین',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'برند',
            ] )
        );

        $this->add_control(
            'logos',
            [
                'label'       => 'لوگوهای برند',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Google_2015_logo.svg/320px-Google_2015_logo.svg.png' ], 'logo_alt' => 'Google' ],
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/Amazon_logo.svg/320px-Amazon_logo.svg.png' ], 'logo_alt' => 'Amazon' ],
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Cisco_logo_blue_2016.svg/320px-Cisco_logo_blue_2016.svg.png' ], 'logo_alt' => 'Cisco' ],
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/IBM_logo.svg/320px-IBM_logo.svg.png' ], 'logo_alt' => 'IBM' ],
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Microsoft_logo.svg/320px-Microsoft_logo.svg.png' ], 'logo_alt' => 'Microsoft' ],
                    [ 'logo' => [ 'url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Siemens_AG_logo.svg/320px-Siemens_AG_logo.svg.png' ], 'logo_alt' => 'Siemens' ],
                ],
                'title_field' => '{{{ logo_alt }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => 'ظاهر',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        cew_register_gui_text_style( $this, 'eyebrow', 'Eyebrow', '{{WRAPPER}} .cew-marquee__eyebrow', CEW_COLOR_MUTED );
        cew_register_gui_text_style( $this, 'heading', 'تیتر', '{{WRAPPER}} .cew-marquee__heading', CEW_COLOR_ALMAS_NAVY );

        $this->add_control(
            'highlight_color',
            array_merge(
                [ 'label' => 'رنگ هایلایت' ],
                cew_palette_color_args( '--cew-marquee-hl', '{{WRAPPER}} .cew-marquee', CEW_COLOR_ALMAS_BLUE )
            )
        );

        $this->add_control(
            'speed',
            [
                'label'      => 'سرعت اسکرول (ثانیه)',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [ 'px' => [ 'min' => 10, 'max' => 60 ] ],
                'default'    => [ 'size' => 28 ],
                'selectors'  => [
                    '{{WRAPPER}} .cew-marquee__track' => 'animation-duration: {{SIZE}}s;',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $logos = ! empty( $s['logos'] ) && is_array( $s['logos'] ) ? $s['logos'] : [];

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'heading', 'none' );

        $items_html = '';
        foreach ( $logos as $item ) {
            $url = ! empty( $item['logo']['url'] ) ? esc_url( $item['logo']['url'] ) : '';
            if ( ! $url ) {
                continue;
            }
            $alt  = ! empty( $item['logo_alt'] ) ? $item['logo_alt'] : '';
            $link = ! empty( $item['logo_url']['url'] ) ? $item['logo_url'] : [];
            $img  = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async" />';

            if ( ! empty( $link['url'] ) ) {
                $items_html .= '<a class="cew-marquee__item" ' . cew_link_attrs( $link ) . '>' . $img . '</a>';
            } else {
                $items_html .= '<span class="cew-marquee__item">' . $img . '</span>';
            }
        }
        ?>
        <section class="cew-marquee" dir="rtl">
            <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                <p class="cew-marquee__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $s['heading'] ) ) : ?>
                <h2 class="cew-marquee__heading" <?php $this->print_render_attribute_string( 'heading' ); ?>>
                    <?php echo cew_highlight_text( $s['heading'], $s['highlight'] ?? '', 'cew-hl cew-hl--blue' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </h2>
            <?php endif; ?>

            <?php if ( $items_html ) : ?>
                <div class="cew-marquee__viewport" aria-hidden="false">
                    <div class="cew-marquee__track">
                        <div class="cew-marquee__group"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                        <div class="cew-marquee__group" aria-hidden="true"><?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        view.addInlineEditingAttributes( 'eyebrow', 'none' );
        view.addInlineEditingAttributes( 'heading', 'none' );

        function highlight( title, hl ) {
            title = title || '';
            hl = ( hl || '' ).trim();
            if ( ! hl || title.indexOf( hl ) === -1 ) return title;
            return title.replace( hl, '<span class="cew-hl cew-hl--blue">' + hl + '</span>' );
        }

        var logos = settings.logos || [];
        #>
        <section class="cew-marquee" dir="rtl">
            <# if ( settings.eyebrow ) { #>
                <p class="cew-marquee__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
            <# } #>
            <# if ( settings.heading ) { #>
                <h2 class="cew-marquee__heading" {{{ view.getRenderAttributeString( 'heading' ) }}}>{{{ highlight( settings.heading, settings.highlight ) }}}</h2>
            <# } #>
            <# if ( logos.length ) { #>
                <div class="cew-marquee__viewport">
                    <div class="cew-marquee__track">
                        <div class="cew-marquee__group">
                            <# _.each( logos, function( item ) {
                                if ( ! item.logo || ! item.logo.url ) return;
                                var href = ( item.logo_url && item.logo_url.url ) ? item.logo_url.url : '';
                                var alt = item.logo_alt || '';
                            #>
                                <# if ( href ) { #>
                                    <a class="cew-marquee__item" href="{{{ href }}}"><img src="{{{ item.logo.url }}}" alt="{{{ alt }}}" /></a>
                                <# } else { #>
                                    <span class="cew-marquee__item"><img src="{{{ item.logo.url }}}" alt="{{{ alt }}}" /></span>
                                <# } #>
                            <# } ); #>
                        </div>
                        <div class="cew-marquee__group" aria-hidden="true">
                            <# _.each( logos, function( item ) {
                                if ( ! item.logo || ! item.logo.url ) return;
                            #>
                                <span class="cew-marquee__item"><img src="{{{ item.logo.url }}}" alt="" /></span>
                            <# } ); #>
                        </div>
                    </div>
                </div>
            <# } #>
        </section>
        <?php
    }
}
