<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Horizontal product slider — manual repeater or WooCommerce latest products.
 */
class CEW_Product_Slider_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_product_slider';
    }

    public function get_title() {
        return 'اسلایدر محصولات';
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'product', 'slider', 'woo', 'محصول', 'اسلایدر' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    public function get_script_depends() {
        return [ 'cew-widgets-script' ];
    }

    protected function register_controls() {
        $woo_active = class_exists( 'WooCommerce' );

        $this->start_controls_section(
            'header_section',
            [
                'label' => 'هدر بخش',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'eyebrow',
            cew_with_dynamic( [
                'label'       => 'متن انگلیسی',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Best sellers',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'محصولات پرفروش',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'view_all_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه مشاهده همه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مشاهده همه',
            ] )
        );

        $this->add_control(
            'view_all_link',
            cew_with_dynamic( [
                'label'       => 'لینک مشاهده همه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'source_section',
            [
                'label' => 'منبع محصولات',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $source_options = [
            'manual' => 'دستی (Repeater)',
        ];
        if ( $woo_active ) {
            $source_options['woo'] = 'ووکامرس — آخرین محصولات';
        }

        $this->add_control(
            'source',
            [
                'label'   => 'منبع داده',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'manual',
                'options' => $source_options,
            ]
        );

        if ( $woo_active ) {
            $this->add_control(
                'woo_count',
                [
                    'label'     => 'تعداد محصولات ووکامرس',
                    'type'      => \Elementor\Controls_Manager::NUMBER,
                    'default'   => 8,
                    'min'       => 1,
                    'max'       => 24,
                    'condition' => [ 'source' => 'woo' ],
                ]
            );
        } else {
            $this->add_control(
                'woo_notice',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => '<p style="margin:0">ووکامرس فعال نیست — از Repeater دستی استفاده کنید.</p>',
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                ]
            );
        }

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            cew_with_dynamic( [
                'label'   => 'تصویر',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=500&q=80',
                ],
            ] )
        );

        $repeater->add_control(
            'title',
            cew_with_dynamic( [
                'label'   => 'عنوان',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'کلید مینیاتوری سه فاز',
            ] )
        );

        $repeater->add_control(
            'spec',
            cew_with_dynamic( [
                'label'   => 'مشخصه کوتاه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '۳۲ آمپر · برند اصل',
            ] )
        );

        $repeater->add_control(
            'price',
            cew_with_dynamic( [
                'label'   => 'قیمت',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '۱٬۲۵۰٬۰۰۰ تومان',
            ] )
        );

        $repeater->add_control(
            'accent',
            [
                'label'   => 'رنگ تأکید کارت',
                'type'    => \Elementor\Controls_Manager::COLOR,
                'default' => CEW_COLOR_ALMAS_ORANGE,
                'global'  => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'link',
            cew_with_dynamic( [
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'products',
            [
                'label'       => 'محصولات دستی',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'condition'   => [ 'source' => 'manual' ],
                'default'     => [
                    [
                        'title'  => 'کلید مینیاتوری سه فاز',
                        'spec'   => '۳۲ آمپر · برند اصل',
                        'price'  => '۱٬۲۵۰٬۰۰۰ تومان',
                        'accent' => CEW_COLOR_ALMAS_ORANGE,
                        'image'  => [ 'url' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=500&q=80' ],
                    ],
                    [
                        'title'  => 'کابل افشان ۱×۲٫۵',
                        'spec'   => '۱۰۰ متر · مسی',
                        'price'  => '۸۹۰٬۰۰۰ تومان',
                        'accent' => CEW_COLOR_ALMAS_BLUE,
                        'image'  => [ 'url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=500&q=80' ],
                    ],
                    [
                        'title'  => 'چراغ صنعتی LED',
                        'spec'   => '۱۰۰ وات · IP65',
                        'price'  => '۲٬۴۰۰٬۰۰۰ تومان',
                        'accent' => '#16A34A',
                        'image'  => [ 'url' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=500&q=80' ],
                    ],
                    [
                        'title'  => 'ترانس ایزوله',
                        'spec'   => '۵ kVA · تک فاز',
                        'price'  => '۴٬۱۵۰٬۰۰۰ تومان',
                        'accent' => '#7C3AED',
                        'image'  => [ 'url' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=500&q=80' ],
                    ],
                ],
                'title_field' => '{{{ title }}}',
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

        cew_register_gui_text_style( $this, 'title', 'عنوان بخش', '{{WRAPPER}} .cew-pslider__title', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'name', 'نام محصول', '{{WRAPPER}} .cew-pslider__name', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'price', 'قیمت', '{{WRAPPER}} .cew-pslider__price', CEW_COLOR_ALMAS_ORANGE );
        cew_register_gui_radius( $this, 'card', '{{WRAPPER}} .cew-pslider__card', 'گردی کارت' );

        $this->add_control(
            'card_surface',
            array_merge(
                [ 'label' => 'پس‌زمینه کارت' ],
                cew_palette_color_args( '--cew-pslider-card-bg', '{{WRAPPER}} .cew-pslider', CEW_COLOR_WHITE )
            )
        );

        $this->end_controls_section();
    }

    /**
     * Normalize product cards from settings or WooCommerce.
     *
     * @param array $settings Widget settings.
     * @return array<int,array<string,string>>
     */
    private function get_products( array $settings ) {
        $source = $settings['source'] ?? 'manual';

        if ( 'woo' === $source && class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) {
            $count = max( 1, (int) ( $settings['woo_count'] ?? 8 ) );
            $woo_products = wc_get_products( [
                'status'  => 'publish',
                'limit'   => $count,
                'orderby' => 'date',
                'order'   => 'DESC',
            ] );

            $out = [];
            $accents = [
                CEW_COLOR_ALMAS_ORANGE,
                CEW_COLOR_ALMAS_BLUE,
                '#16A34A',
                '#7C3AED',
            ];
            foreach ( $woo_products as $i => $product ) {
                $image_id  = $product->get_image_id();
                $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : wc_placeholder_img_src( 'medium' );
                $out[]     = [
                    'image'  => $image_url ? $image_url : '',
                    'title'  => $product->get_name(),
                    'spec'   => wp_strip_all_tags( $product->get_short_description() ?: $product->get_sku() ),
                    'price'  => wp_strip_all_tags( $product->get_price_html() ),
                    'accent' => $accents[ $i % count( $accents ) ],
                    'url'    => $product->get_permalink(),
                ];
            }

            if ( $out ) {
                return $out;
            }
        }

        $items = ! empty( $settings['products'] ) && is_array( $settings['products'] ) ? $settings['products'] : [];
        $out   = [];
        foreach ( $items as $item ) {
            $out[] = [
                'image'  => ! empty( $item['image']['url'] ) ? $item['image']['url'] : '',
                'title'  => $item['title'] ?? '',
                'spec'   => $item['spec'] ?? '',
                'price'  => $item['price'] ?? '',
                'accent' => ! empty( $item['accent'] ) ? $item['accent'] : CEW_COLOR_ALMAS_ORANGE,
                'url'    => ! empty( $item['link']['url'] ) ? $item['link']['url'] : '#',
                'link'   => $item['link'] ?? [],
            ];
        }
        return $out;
    }

    protected function render() {
        $s        = $this->get_settings_for_display();
        $products = $this->get_products( $s );

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'view_all_text', 'none' );

        $arrow = cew_icon_arrow();
        ?>
        <section class="cew-pslider" dir="rtl" data-cew-pslider>
            <header class="cew-pslider__header">
                <div class="cew-pslider__header-start">
                    <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                        <p class="cew-pslider__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['title'] ) ) : ?>
                        <h2 class="cew-pslider__title" <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
                    <?php endif; ?>
                </div>
                <div class="cew-pslider__header-end">
                    <?php if ( ! empty( $s['view_all_text'] ) ) : ?>
                        <a class="cew-pslider__view-all" <?php echo cew_link_attrs( $s['view_all_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'view_all_text' ); ?>><?php echo esc_html( $s['view_all_text'] ); ?></span>
                        </a>
                    <?php endif; ?>
                    <div class="cew-pslider__nav">
                        <button type="button" class="cew-pslider__nav-btn" data-cew-pslider-prev aria-label="<?php echo esc_attr( 'قبلی' ); ?>">
                            <?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </button>
                        <button type="button" class="cew-pslider__nav-btn cew-pslider__nav-btn--next" data-cew-pslider-next aria-label="<?php echo esc_attr( 'بعدی' ); ?>">
                            <?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </button>
                    </div>
                </div>
            </header>

            <?php if ( $products ) : ?>
                <div class="cew-pslider__viewport">
                    <div class="cew-pslider__track" data-cew-pslider-track>
                        <?php foreach ( $products as $index => $p ) :
                            $accent = sanitize_hex_color( $p['accent'] ) ?: CEW_COLOR_ALMAS_ORANGE;
                            $href   = ! empty( $p['link'] ) ? cew_link_attrs( $p['link'] ) : 'href="' . esc_url( $p['url'] ) . '"';
                            $is_manual = ( $s['source'] ?? 'manual' ) === 'manual';
                            ?>
                            <article class="cew-pslider__card" style="--cew-pslider-accent:<?php echo esc_attr( $accent ); ?>">
                                <a class="cew-pslider__card-link" <?php echo $href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                    <div class="cew-pslider__media">
                                        <span class="cew-pslider__media-wash" aria-hidden="true"></span>
                                        <?php if ( ! empty( $p['image'] ) ) : ?>
                                            <img src="<?php echo esc_url( $p['image'] ); ?>" alt="" loading="lazy" decoding="async" />
                                        <?php endif; ?>
                                        <span class="cew-pslider__accent" aria-hidden="true"></span>
                                    </div>
                                    <div class="cew-pslider__body">
                                        <?php if ( $is_manual ) :
                                            $t_key = 'products.' . $index . '.title';
                                            $s_key = 'products.' . $index . '.spec';
                                            $p_key = 'products.' . $index . '.price';
                                            $this->add_inline_editing_attributes( $t_key, 'none' );
                                            $this->add_inline_editing_attributes( $s_key, 'none' );
                                            $this->add_inline_editing_attributes( $p_key, 'none' );
                                            $this->add_render_attribute( $t_key, 'class', 'cew-pslider__name' );
                                            $this->add_render_attribute( $s_key, 'class', 'cew-pslider__spec' );
                                            $this->add_render_attribute( $p_key, 'class', 'cew-pslider__price' );
                                            ?>
                                            <?php if ( $p['title'] ) : ?>
                                                <h3 <?php $this->print_render_attribute_string( $t_key ); ?>><?php echo esc_html( $p['title'] ); ?></h3>
                                            <?php endif; ?>
                                            <?php if ( $p['spec'] ) : ?>
                                                <p <?php $this->print_render_attribute_string( $s_key ); ?>><?php echo esc_html( $p['spec'] ); ?></p>
                                            <?php endif; ?>
                                            <div class="cew-pslider__meta">
                                                <?php if ( $p['price'] ) : ?>
                                                    <p <?php $this->print_render_attribute_string( $p_key ); ?>><?php echo esc_html( $p['price'] ); ?></p>
                                                <?php else : ?>
                                                    <span class="cew-pslider__price-spacer" aria-hidden="true"></span>
                                                <?php endif; ?>
                                                <span class="cew-pslider__go" aria-hidden="true"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                            </div>
                                        <?php else : ?>
                                            <?php if ( $p['title'] ) : ?>
                                                <h3 class="cew-pslider__name"><?php echo esc_html( $p['title'] ); ?></h3>
                                            <?php endif; ?>
                                            <?php if ( $p['spec'] ) : ?>
                                                <p class="cew-pslider__spec"><?php echo esc_html( $p['spec'] ); ?></p>
                                            <?php endif; ?>
                                            <div class="cew-pslider__meta">
                                                <?php if ( $p['price'] ) : ?>
                                                    <p class="cew-pslider__price"><?php echo esc_html( $p['price'] ); ?></p>
                                                <?php else : ?>
                                                    <span class="cew-pslider__price-spacer" aria-hidden="true"></span>
                                                <?php endif; ?>
                                                <span class="cew-pslider__go" aria-hidden="true"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </article>
                        <?php endforeach; ?>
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
        view.addInlineEditingAttributes( 'title', 'none' );
        view.addInlineEditingAttributes( 'view_all_text', 'none' );
        var viewAll = ( settings.view_all_link && settings.view_all_link.url ) ? settings.view_all_link.url : '#';
        var products = settings.products || [];
        var source = settings.source || 'manual';
        var arrowSvg = '<svg class="cew-icon-arrow" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>';
        #>
        <section class="cew-pslider" dir="rtl" data-cew-pslider>
            <header class="cew-pslider__header">
                <div class="cew-pslider__header-start">
                    <# if ( settings.eyebrow ) { #>
                        <p class="cew-pslider__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
                    <# } #>
                    <# if ( settings.title ) { #>
                        <h2 class="cew-pslider__title" {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h2>
                    <# } #>
                </div>
                <div class="cew-pslider__header-end">
                    <# if ( settings.view_all_text ) { #>
                        <a class="cew-pslider__view-all" href="{{{ viewAll }}}">
                            <span {{{ view.getRenderAttributeString( 'view_all_text' ) }}}>{{{ settings.view_all_text }}}</span>
                        </a>
                    <# } #>
                    <div class="cew-pslider__nav">
                        <button type="button" class="cew-pslider__nav-btn" data-cew-pslider-prev aria-label="قبلی">{{{ arrowSvg }}}</button>
                        <button type="button" class="cew-pslider__nav-btn cew-pslider__nav-btn--next" data-cew-pslider-next aria-label="بعدی">{{{ arrowSvg }}}</button>
                    </div>
                </div>
            </header>
            <# if ( source === 'manual' && products.length ) { #>
                <div class="cew-pslider__viewport">
                    <div class="cew-pslider__track" data-cew-pslider-track>
                        <# _.each( products, function( p, index ) {
                            var img = ( p.image && p.image.url ) ? p.image.url : '';
                            var href = ( p.link && p.link.url ) ? p.link.url : '#';
                            var accent = p.accent || '<?php echo esc_js( CEW_COLOR_ALMAS_ORANGE ); ?>';
                            var tKey = 'products.' + index + '.title';
                            var sKey = 'products.' + index + '.spec';
                            var pKey = 'products.' + index + '.price';
                            view.addInlineEditingAttributes( tKey, 'none' );
                            view.addInlineEditingAttributes( sKey, 'none' );
                            view.addInlineEditingAttributes( pKey, 'none' );
                            view.addRenderAttribute( tKey, 'class', 'cew-pslider__name' );
                            view.addRenderAttribute( sKey, 'class', 'cew-pslider__spec' );
                            view.addRenderAttribute( pKey, 'class', 'cew-pslider__price' );
                        #>
                            <article class="cew-pslider__card" style="--cew-pslider-accent:{{{ accent }}}">
                                <a class="cew-pslider__card-link" href="{{{ href }}}">
                                    <div class="cew-pslider__media">
                                        <span class="cew-pslider__media-wash" aria-hidden="true"></span>
                                        <# if ( img ) { #><img src="{{{ img }}}" alt="" /><# } #>
                                        <span class="cew-pslider__accent" aria-hidden="true"></span>
                                    </div>
                                    <div class="cew-pslider__body">
                                        <# if ( p.title ) { #><h3 {{{ view.getRenderAttributeString( tKey ) }}}>{{{ p.title }}}</h3><# } #>
                                        <# if ( p.spec ) { #><p {{{ view.getRenderAttributeString( sKey ) }}}>{{{ p.spec }}}</p><# } #>
                                        <div class="cew-pslider__meta">
                                            <# if ( p.price ) { #>
                                                <p {{{ view.getRenderAttributeString( pKey ) }}}>{{{ p.price }}}</p>
                                            <# } else { #>
                                                <span class="cew-pslider__price-spacer" aria-hidden="true"></span>
                                            <# } #>
                                            <span class="cew-pslider__go" aria-hidden="true">{{{ arrowSvg }}}</span>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        <# } ); #>
                    </div>
                </div>
            <# } else if ( source === 'woo' ) { #>
                <p class="cew-pslider__editor-note">پیش‌نمایش ووکامرس در ادیتور محدود است — در فرانت‌اند محصولات واقعی نمایش داده می‌شوند.</p>
            <# } #>
        </section>
        <?php
    }
}
