<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_Footer_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_footer';
    }

    public function get_title() {
        return 'پابرگ سایت';
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'footer', 'پابرگ', 'فوتر', 'منو', 'کپی‌رایت' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    protected function register_controls() {

        /* ── برند ── */
        $this->start_controls_section(
            'brand_section',
            [ 'label' => 'برند', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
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
            'brand_tagline',
            cew_with_dynamic( [
                'label'       => 'شعار / توضیح کوتاه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => get_bloginfo( 'description' ) ?: 'طراحی وب مدرن، سریع و ماندگار برای کسب‌وکارهای فارسی‌زبان.',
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

        $this->add_control(
            'brand_link',
            cew_with_dynamic( [
                'label'       => 'لینک برند',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => home_url( '/' ) ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        /* ── ستون‌های لینک ── */
        $this->start_controls_section(
            'columns_section',
            [ 'label' => 'ستون‌های لینک', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
        );

        $link_item = new \Elementor\Repeater();
        $link_item->add_control(
            'item_label',
            cew_with_dynamic( [
                'label'       => 'عنوان لینک',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'صفحه',
                'label_block' => true,
            ] )
        );
        $link_item->add_control(
            'item_link',
            cew_with_dynamic( [
                'label'       => 'آدرس',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $column = new \Elementor\Repeater();
        $column->add_control(
            'column_title',
            cew_with_dynamic( [
                'label'       => 'عنوان ستون',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دسترسی سریع',
                'label_block' => true,
            ] )
        );
        $column->add_control(
            'column_links',
            [
                'label'       => 'لینک‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $link_item->get_controls(),
                'title_field' => '{{{ item_label }}}',
                'default'     => [
                    [ 'item_label' => 'خانه', 'item_link' => [ 'url' => home_url( '/' ) ] ],
                    [ 'item_label' => 'خدمات', 'item_link' => [ 'url' => '#' ] ],
                    [ 'item_label' => 'تماس', 'item_link' => [ 'url' => '#' ] ],
                ],
            ]
        );

        $this->add_control(
            'link_columns',
            [
                'label'       => 'ستون‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $column->get_controls(),
                'title_field' => '{{{ column_title }}}',
                'default'     => [
                    [
                        'column_title' => 'دسترسی سریع',
                        'column_links' => [
                            [ 'item_label' => 'خانه', 'item_link' => [ 'url' => home_url( '/' ) ] ],
                            [ 'item_label' => 'خدمات', 'item_link' => [ 'url' => '#' ] ],
                            [ 'item_label' => 'نمونه کارها', 'item_link' => [ 'url' => '#' ] ],
                        ],
                    ],
                    [
                        'column_title' => 'شرکت',
                        'column_links' => [
                            [ 'item_label' => 'درباره ما', 'item_link' => [ 'url' => '#' ] ],
                            [ 'item_label' => 'بلاگ', 'item_link' => [ 'url' => '#' ] ],
                            [ 'item_label' => 'فرصت‌های شغلی', 'item_link' => [ 'url' => '#' ] ],
                        ],
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        /* ── تماس ── */
        $this->start_controls_section(
            'contact_section',
            [ 'label' => 'اطلاعات تماس', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
        );

        $this->add_control(
            'show_contact',
            [
                'label'        => 'نمایش بلوک تماس',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'contact_title',
            cew_with_dynamic( [
                'label'     => 'عنوان',
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'تماس با ما',
                'condition' => [ 'show_contact' => 'yes' ],
            ] )
        );

        $this->add_control(
            'contact_email',
            cew_with_dynamic( [
                'label'       => 'ایمیل',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'hello@example.com',
                'label_block' => true,
                'condition'   => [ 'show_contact' => 'yes' ],
            ] )
        );

        $this->add_control(
            'contact_phone',
            cew_with_dynamic( [
                'label'       => 'تلفن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '۰۲۱-۱۲۳۴۵۶۷۸',
                'label_block' => true,
                'condition'   => [ 'show_contact' => 'yes' ],
            ] )
        );

        $this->add_control(
            'contact_address',
            cew_with_dynamic( [
                'label'       => 'آدرس',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'تهران، ایران',
                'label_block' => true,
                'condition'   => [ 'show_contact' => 'yes' ],
            ] )
        );

        $this->end_controls_section();

        /* ── شبکه‌های اجتماعی ── */
        $this->start_controls_section(
            'social_section',
            [ 'label' => 'شبکه‌های اجتماعی', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
        );

        $social = new \Elementor\Repeater();
        $social->add_control(
            'network',
            [
                'label'   => 'شبکه',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'instagram',
                'options' => [
                    'instagram' => 'اینستاگرام',
                    'telegram'  => 'تلگرام',
                    'linkedin'  => 'لینکدین',
                    'x'         => 'ایکس (توییتر)',
                    'youtube'   => 'یوتیوب',
                    'whatsapp'  => 'واتساپ',
                    'email'     => 'ایمیل',
                ],
            ]
        );
        $social->add_control(
            'network_url',
            cew_with_dynamic( [
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );
        $social->add_control(
            'network_label',
            cew_with_dynamic( [
                'label'       => 'برچسب دسترس‌پذیری',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => 'مثلاً اینستاگرام استودیو',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'social_items',
            [
                'label'       => 'آیتم‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $social->get_controls(),
                'title_field' => '{{{ network }}}',
                'default'     => [
                    [ 'network' => 'instagram', 'network_url' => [ 'url' => '#' ], 'network_label' => 'اینستاگرام' ],
                    [ 'network' => 'telegram', 'network_url' => [ 'url' => '#' ], 'network_label' => 'تلگرام' ],
                    [ 'network' => 'linkedin', 'network_url' => [ 'url' => '#' ], 'network_label' => 'لینکدین' ],
                ],
            ]
        );

        $this->end_controls_section();

        /* ── کپی‌رایت ── */
        $this->start_controls_section(
            'legal_section',
            [ 'label' => 'کپی‌رایت', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
        );

        $this->add_control(
            'copyright_text',
            cew_with_dynamic( [
                'label'       => 'متن کپی‌رایت',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '© {year} {site} — همه حقوق محفوظ است.',
                'description' => 'از {year} برای سال جاری و {site} برای نام سایت استفاده کنید.',
                'label_block' => true,
            ] )
        );

        $legal = new \Elementor\Repeater();
        $legal->add_control(
            'legal_label',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'حریم خصوصی',
                'label_block' => true,
            ] )
        );
        $legal->add_control(
            'legal_link',
            cew_with_dynamic( [
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'legal_links',
            [
                'label'       => 'لینک‌های حقوقی',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $legal->get_controls(),
                'title_field' => '{{{ legal_label }}}',
                'default'     => [
                    [ 'legal_label' => 'حریم خصوصی', 'legal_link' => [ 'url' => '#' ] ],
                    [ 'legal_label' => 'شرایط استفاده', 'legal_link' => [ 'url' => '#' ] ],
                ],
            ]
        );

        $this->end_controls_section();

        /* Style — Elementor GUI */
        $this->start_controls_section(
            'style_box_section',
            [ 'label' => 'جعبه', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]
        );

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ تأکید' ],
                cew_palette_color_args( '--cew-footer-accent', '{{WRAPPER}} .cew-footer', CEW_COLOR_ACCENT )
            )
        );

        $this->add_control(
            'surface_color',
            array_merge(
                [ 'label' => 'پس‌زمینه' ],
                cew_palette_color_args( '--cew-footer-bg', '{{WRAPPER}} .cew-footer', CEW_COLOR_INK )
            )
        );

        cew_register_gui_padding( $this, 'footer', '{{WRAPPER}} .cew-footer__inner' );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_text_section',
            [ 'label' => 'متن و لینک‌ها', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]
        );

        cew_register_gui_text_style( $this, 'brand', 'برند', '{{WRAPPER}} .cew-footer__brand-text', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'tagline', 'شعار', '{{WRAPPER}} .cew-footer__tagline', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'col_title', 'عنوان ستون', '{{WRAPPER}} .cew-footer__col-title', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'links', 'لینک‌ها', '{{WRAPPER}} .cew-footer__link, {{WRAPPER}} .cew-footer__contact-link, {{WRAPPER}} .cew-footer__contact-text', CEW_COLOR_SURFACE );
        cew_register_gui_text_style( $this, 'copy', 'کپی‌رایت', '{{WRAPPER}} .cew-footer__copy, {{WRAPPER}} .cew-footer__legal-link', CEW_COLOR_SURFACE );

        $this->end_controls_section();
    }

    private function network_label_fallback( $network ) {
        $map = [
            'instagram' => 'اینستاگرام',
            'telegram'  => 'تلگرام',
            'linkedin'  => 'لینکدین',
            'x'         => 'ایکس',
            'youtube'   => 'یوتیوب',
            'whatsapp'  => 'واتساپ',
            'email'     => 'ایمیل',
        ];
        return $map[ $network ] ?? $network;
    }

    private function expand_copyright( $text ) {
        $year = (string) gmdate( 'Y' );
        $site = get_bloginfo( 'name' );
        return str_replace(
            [ '{year}', '{site}' ],
            [ $year, $site ],
            $text
        );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $brand_text    = $settings['brand_text'] ?? '';
        $brand_tagline = $settings['brand_tagline'] ?? '';
        $brand_url     = ! empty( $settings['brand_link']['url'] ) ? esc_url( $settings['brand_link']['url'] ) : home_url( '/' );
        $logo_url      = ! empty( $settings['brand_logo']['url'] ) ? esc_url( $settings['brand_logo']['url'] ) : '';
        $columns       = $settings['link_columns'] ?? [];
        $show_contact  = ( $settings['show_contact'] ?? '' ) === 'yes';
        $social_items  = $settings['social_items'] ?? [];
        $legal_links   = $settings['legal_links'] ?? [];
        $copyright     = $this->expand_copyright( $settings['copyright_text'] ?? '' );

        $this->add_inline_editing_attributes( 'brand_text', 'none' );
        $this->add_inline_editing_attributes( 'brand_tagline', 'basic' );
        $this->add_inline_editing_attributes( 'contact_title', 'none' );
        $this->add_inline_editing_attributes( 'contact_email', 'none' );
        $this->add_inline_editing_attributes( 'contact_phone', 'none' );
        $this->add_inline_editing_attributes( 'contact_address', 'basic' );
        $this->add_inline_editing_attributes( 'copyright_text', 'none' );

        $this->add_render_attribute( 'brand_text', 'class', 'cew-footer__brand-text' );
        $this->add_render_attribute( 'brand_tagline', 'class', 'cew-footer__tagline' );
        $this->add_render_attribute( 'contact_title', 'class', 'cew-footer__col-title' );
        $this->add_render_attribute( 'copyright_text', 'class', 'cew-footer__copy' );
        ?>
        <footer class="cew-footer" dir="rtl">
            <div class="cew-footer__inner">
                <div class="cew-footer__grid">
                    <div class="cew-footer__brand">
                        <a class="cew-footer__brand-link" href="<?php echo $brand_url; ?>">
                            <?php if ( $logo_url ) : ?>
                                <img class="cew-footer__logo" src="<?php echo $logo_url; ?>" alt="<?php echo esc_attr( $brand_text ); ?>" width="140" height="40" />
                            <?php endif; ?>
                            <?php if ( $brand_text ) : ?>
                                <span <?php $this->print_render_attribute_string( 'brand_text' ); ?>><?php echo esc_html( $brand_text ); ?></span>
                            <?php endif; ?>
                        </a>
                        <?php if ( $brand_tagline ) : ?>
                            <p <?php $this->print_render_attribute_string( 'brand_tagline' ); ?>><?php echo esc_html( $brand_tagline ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $social_items ) ) : ?>
                            <ul class="cew-footer__social" aria-label="شبکه‌های اجتماعی">
                                <?php foreach ( $social_items as $item ) :
                                    $network = sanitize_html_class( $item['network'] ?? 'instagram' );
                                    $url     = ! empty( $item['network_url']['url'] ) ? esc_url( $item['network_url']['url'] ) : '#';
                                    $label   = ! empty( $item['network_label'] ) ? $item['network_label'] : $this->network_label_fallback( $network );
                                    ?>
                                    <li>
                                        <a class="cew-footer__social-link cew-footer__social-link--<?php echo esc_attr( $network ); ?>"
                                           href="<?php echo $url; ?>"
                                           aria-label="<?php echo esc_attr( $label ); ?>">
                                            <span class="cew-footer__social-glyph" aria-hidden="true"></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <?php foreach ( $columns as $col_index => $column ) :
                        $col_title = $column['column_title'] ?? '';
                        $links     = $column['column_links'] ?? [];
                        $title_key = 'link_columns.' . $col_index . '.column_title';
                        $this->add_inline_editing_attributes( $title_key, 'none' );
                        $this->add_render_attribute( $title_key, 'class', 'cew-footer__col-title' );
                        ?>
                        <nav class="cew-footer__col" aria-label="<?php echo esc_attr( $col_title ); ?>">
                            <?php if ( $col_title ) : ?>
                                <p <?php $this->print_render_attribute_string( $title_key ); ?>><?php echo esc_html( $col_title ); ?></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $links ) ) : ?>
                                <ul class="cew-footer__links">
                                    <?php foreach ( $links as $link_index => $link ) :
                                        $label = $link['item_label'] ?? '';
                                        $url   = ! empty( $link['item_link']['url'] ) ? esc_url( $link['item_link']['url'] ) : '#';
                                        if ( '' === $label ) {
                                            continue;
                                        }
                                        $label_key = 'link_columns.' . $col_index . '.column_links.' . $link_index . '.item_label';
                                        $this->add_inline_editing_attributes( $label_key, 'none' );
                                        ?>
                                        <li>
                                            <a class="cew-footer__link" href="<?php echo $url; ?>">
                                                <span <?php $this->print_render_attribute_string( $label_key ); ?>><?php echo esc_html( $label ); ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </nav>
                    <?php endforeach; ?>

                    <?php if ( $show_contact ) : ?>
                        <div class="cew-footer__col cew-footer__col--contact">
                            <?php if ( ! empty( $settings['contact_title'] ) ) : ?>
                                <p <?php $this->print_render_attribute_string( 'contact_title' ); ?>><?php echo esc_html( $settings['contact_title'] ); ?></p>
                            <?php endif; ?>
                            <ul class="cew-footer__contact">
                                <?php if ( ! empty( $settings['contact_email'] ) ) : ?>
                                    <li>
                                        <a class="cew-footer__contact-link" href="mailto:<?php echo esc_attr( $settings['contact_email'] ); ?>">
                                            <span <?php $this->print_render_attribute_string( 'contact_email' ); ?>><?php echo esc_html( $settings['contact_email'] ); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if ( ! empty( $settings['contact_phone'] ) ) : ?>
                                    <li>
                                        <a class="cew-footer__contact-link" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $settings['contact_phone'] ) ); ?>">
                                            <span <?php $this->print_render_attribute_string( 'contact_phone' ); ?>><?php echo esc_html( $settings['contact_phone'] ); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if ( ! empty( $settings['contact_address'] ) ) : ?>
                                    <li>
                                        <span class="cew-footer__contact-text" <?php $this->print_render_attribute_string( 'contact_address' ); ?>><?php echo esc_html( $settings['contact_address'] ); ?></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="cew-footer__bar">
                    <?php if ( $copyright ) : ?>
                        <p <?php $this->print_render_attribute_string( 'copyright_text' ); ?>><?php echo esc_html( $copyright ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $legal_links ) ) : ?>
                        <ul class="cew-footer__legal">
                            <?php foreach ( $legal_links as $legal_index => $item ) :
                                $label = $item['legal_label'] ?? '';
                                $url   = ! empty( $item['legal_link']['url'] ) ? esc_url( $item['legal_link']['url'] ) : '#';
                                if ( '' === $label ) {
                                    continue;
                                }
                                $legal_key = 'legal_links.' . $legal_index . '.legal_label';
                                $this->add_inline_editing_attributes( $legal_key, 'none' );
                                ?>
                                <li>
                                    <a class="cew-footer__legal-link" href="<?php echo $url; ?>">
                                        <span <?php $this->print_render_attribute_string( $legal_key ); ?>><?php echo esc_html( $label ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
        <?php
    }

    protected function content_template() {
        $site = esc_js( get_bloginfo( 'name' ) );
        $year = esc_js( (string) gmdate( 'Y' ) );
        ?>
        <#
        var brandUrl = ( settings.brand_link && settings.brand_link.url ) ? settings.brand_link.url : '#';
        var logoUrl = ( settings.brand_logo && settings.brand_logo.url ) ? settings.brand_logo.url : '';
        var showContact = settings.show_contact === 'yes';
        var copyright = ( settings.copyright_text || '' )
            .replace( /\{year\}/g, '<?php echo $year; ?>' )
            .replace( /\{site\}/g, '<?php echo $site; ?>' );
        var networkLabels = {
            instagram: 'اینستاگرام',
            telegram: 'تلگرام',
            linkedin: 'لینکدین',
            x: 'ایکس',
            youtube: 'یوتیوب',
            whatsapp: 'واتساپ',
            email: 'ایمیل'
        };
        view.addInlineEditingAttributes( 'brand_text', 'none' );
        view.addInlineEditingAttributes( 'brand_tagline', 'basic' );
        view.addInlineEditingAttributes( 'contact_title', 'none' );
        view.addInlineEditingAttributes( 'contact_email', 'none' );
        view.addInlineEditingAttributes( 'contact_phone', 'none' );
        view.addInlineEditingAttributes( 'contact_address', 'basic' );
        view.addInlineEditingAttributes( 'copyright_text', 'none' );
        view.addRenderAttribute( 'brand_text', 'class', 'cew-footer__brand-text' );
        view.addRenderAttribute( 'brand_tagline', 'class', 'cew-footer__tagline' );
        view.addRenderAttribute( 'contact_title', 'class', 'cew-footer__col-title' );
        view.addRenderAttribute( 'copyright_text', 'class', 'cew-footer__copy' );
        #>
        <footer class="cew-footer" dir="rtl">
            <div class="cew-footer__inner">
                <div class="cew-footer__grid">
                    <div class="cew-footer__brand">
                        <a class="cew-footer__brand-link" href="{{{ brandUrl }}}">
                            <# if ( logoUrl ) { #>
                                <img class="cew-footer__logo" src="{{{ logoUrl }}}" alt="{{ settings.brand_text }}" width="140" height="40" />
                            <# } #>
                            <# if ( settings.brand_text ) { #>
                                <span {{{ view.getRenderAttributeString( 'brand_text' ) }}}>{{{ settings.brand_text }}}</span>
                            <# } #>
                        </a>
                        <# if ( settings.brand_tagline ) { #>
                            <p {{{ view.getRenderAttributeString( 'brand_tagline' ) }}}>{{{ settings.brand_tagline }}}</p>
                        <# } #>
                        <# if ( settings.social_items && settings.social_items.length ) { #>
                            <ul class="cew-footer__social" aria-label="شبکه‌های اجتماعی">
                                <# _.each( settings.social_items, function( item ) {
                                    var network = item.network || 'instagram';
                                    var url = ( item.network_url && item.network_url.url ) ? item.network_url.url : '#';
                                    var label = item.network_label || networkLabels[ network ] || network;
                                #>
                                    <li>
                                        <a class="cew-footer__social-link cew-footer__social-link--{{{ network }}}" href="{{{ url }}}" aria-label="{{ label }}">
                                            <span class="cew-footer__social-glyph" aria-hidden="true"></span>
                                        </a>
                                    </li>
                                <# }); #>
                            </ul>
                        <# } #>
                    </div>

                    <# _.each( settings.link_columns || [], function( column, colIndex ) {
                        var titleKey = 'link_columns.' + colIndex + '.column_title';
                        view.addInlineEditingAttributes( titleKey, 'none' );
                        view.addRenderAttribute( titleKey, 'class', 'cew-footer__col-title' );
                    #>
                        <nav class="cew-footer__col" aria-label="{{ column.column_title }}">
                            <# if ( column.column_title ) { #>
                                <p {{{ view.getRenderAttributeString( titleKey ) }}}>{{{ column.column_title }}}</p>
                            <# } #>
                            <# if ( column.column_links && column.column_links.length ) { #>
                                <ul class="cew-footer__links">
                                    <# _.each( column.column_links, function( link, linkIndex ) {
                                        if ( ! link.item_label ) return;
                                        var linkUrl = ( link.item_link && link.item_link.url ) ? link.item_link.url : '#';
                                        var labelKey = 'link_columns.' + colIndex + '.column_links.' + linkIndex + '.item_label';
                                        view.addInlineEditingAttributes( labelKey, 'none' );
                                    #>
                                        <li>
                                            <a class="cew-footer__link" href="{{{ linkUrl }}}">
                                                <span {{{ view.getRenderAttributeString( labelKey ) }}}>{{{ link.item_label }}}</span>
                                            </a>
                                        </li>
                                    <# }); #>
                                </ul>
                            <# } #>
                        </nav>
                    <# }); #>

                    <# if ( showContact ) { #>
                        <div class="cew-footer__col cew-footer__col--contact">
                            <# if ( settings.contact_title ) { #>
                                <p {{{ view.getRenderAttributeString( 'contact_title' ) }}}>{{{ settings.contact_title }}}</p>
                            <# } #>
                            <ul class="cew-footer__contact">
                                <# if ( settings.contact_email ) { #>
                                    <li>
                                        <a class="cew-footer__contact-link" href="mailto:{{{ settings.contact_email }}}">
                                            <span {{{ view.getRenderAttributeString( 'contact_email' ) }}}>{{{ settings.contact_email }}}</span>
                                        </a>
                                    </li>
                                <# } #>
                                <# if ( settings.contact_phone ) { #>
                                    <li>
                                        <a class="cew-footer__contact-link" href="#">
                                            <span {{{ view.getRenderAttributeString( 'contact_phone' ) }}}>{{{ settings.contact_phone }}}</span>
                                        </a>
                                    </li>
                                <# } #>
                                <# if ( settings.contact_address ) { #>
                                    <li>
                                        <span class="cew-footer__contact-text" {{{ view.getRenderAttributeString( 'contact_address' ) }}}>{{{ settings.contact_address }}}</span>
                                    </li>
                                <# } #>
                            </ul>
                        </div>
                    <# } #>
                </div>

                <div class="cew-footer__bar">
                    <# if ( copyright ) { #>
                        <p {{{ view.getRenderAttributeString( 'copyright_text' ) }}}>{{{ copyright }}}</p>
                    <# } #>
                    <# if ( settings.legal_links && settings.legal_links.length ) { #>
                        <ul class="cew-footer__legal">
                            <# _.each( settings.legal_links, function( item, legalIndex ) {
                                if ( ! item.legal_label ) return;
                                var legalUrl = ( item.legal_link && item.legal_link.url ) ? item.legal_link.url : '#';
                                var legalKey = 'legal_links.' + legalIndex + '.legal_label';
                                view.addInlineEditingAttributes( legalKey, 'none' );
                            #>
                                <li>
                                    <a class="cew-footer__legal-link" href="{{{ legalUrl }}}">
                                        <span {{{ view.getRenderAttributeString( legalKey ) }}}>{{{ item.legal_label }}}</span>
                                    </a>
                                </li>
                            <# }); #>
                        </ul>
                    <# } #>
                </div>
            </div>
        </footer>
        <?php
    }
}
