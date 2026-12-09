<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Customer testimonials — grid on desktop, snap-scroll on mobile.
 */
class CEW_Testimonials_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_testimonials';
    }

    public function get_title() {
        return 'نظرات مشتریان';
    }

    public function get_icon() {
        return 'eicon-testimonial-carousel';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'testimonial', 'review', 'نظر', 'مشتری', 'رضایت' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    public function get_script_depends() {
        return [ 'cew-widgets-script' ];
    }

    protected function register_controls() {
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
                'label'       => 'متن کوتاه بالا',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Reviews',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نظر خریداران واقعی',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'       => 'توضیح کوتاه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'تجربه همکاران پروژه و خریداران از کیفیت و پشتیبانی.',
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'items_section',
            [
                'label' => 'نظرات',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'quote',
            cew_with_dynamic( [
                'label'       => 'متن نظر',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => 'کیفیت کالا و سرعت ارسال عالی بود. پشتیبانی فنی هم قبل از خرید خیلی کمک کرد.',
                'label_block' => true,
            ] )
        );

        $repeater->add_control(
            'name',
            cew_with_dynamic( [
                'label'   => 'نام',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'علی رضایی',
            ] )
        );

        $repeater->add_control(
            'role',
            cew_with_dynamic( [
                'label'   => 'سمت / شرکت',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مجری پروژه‌های صنعتی',
            ] )
        );

        $repeater->add_control(
            'avatar',
            cew_with_dynamic( [
                'label' => 'تصویر پروفایل',
                'type'  => \Elementor\Controls_Manager::MEDIA,
            ] )
        );

        $repeater->add_control(
            'rating',
            [
                'label'   => 'امتیاز (۱ تا ۵)',
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 0,
                'max'     => 5,
                'step'    => 1,
                'default' => 5,
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => 'کارت‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'quote'  => 'کیفیت کالا و سرعت ارسال عالی بود. پشتیبانی فنی هم قبل از خرید خیلی کمک کرد.',
                        'name'   => 'علی رضایی',
                        'role'   => 'مجری پروژه‌های صنعتی',
                        'rating' => 5,
                    ],
                    [
                        'quote'  => 'تابلو برق سفارشی را دقیق و به‌موقع تحویل گرفتیم. بسته‌بندی حرفه‌ای بود.',
                        'name'   => 'مریم احمدی',
                        'role'   => 'مدیر خرید، کارخانه فولاد',
                        'rating' => 5,
                    ],
                    [
                        'quote'  => 'از تنوع برندها راضی‌ام؛ قیمت‌ها شفاف و فاکتور رسمی صادر می‌شود.',
                        'name'   => 'حسین کریمی',
                        'role'   => 'تکنسین برق ساختمان',
                        'rating' => 4,
                    ],
                ],
                'title_field' => '{{{ name }}}',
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

        $this->add_control(
            'accent_color',
            array_merge(
                [ 'label' => 'رنگ تأکید' ],
                cew_palette_color_args( '--cew-tmon-accent', '{{WRAPPER}} .cew-tmon', CEW_COLOR_ALMAS_ORANGE )
            )
        );

        $this->add_control(
            'card_bg',
            array_merge(
                [ 'label' => 'پس‌زمینه کارت' ],
                cew_palette_color_args( '--cew-tmon-card', '{{WRAPPER}} .cew-tmon', CEW_COLOR_WHITE )
            )
        );

        cew_register_gui_text_style( $this, 'title', 'عنوان بخش', '{{WRAPPER}} .cew-tmon__title', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'quote', 'متن نظر', '{{WRAPPER}} .cew-tmon__quote', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'name', 'نام', '{{WRAPPER}} .cew-tmon__name', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_radius( $this, 'card', '{{WRAPPER}} .cew-tmon__card', 'گردی کارت' );
        cew_register_gui_padding( $this, 'section', '{{WRAPPER}} .cew-tmon' );

        $this->end_controls_section();
    }

    /**
     * Render star rating markup (0–5).
     *
     * @param int $rating Rating value.
     * @return string
     */
    private function render_stars( $rating ) {
        $rating = max( 0, min( 5, (int) $rating ) );
        if ( $rating < 1 ) {
            return '';
        }

        $html = '<div class="cew-tmon__stars" aria-label="' . esc_attr( sprintf( 'امتیاز %d از ۵', $rating ) ) . '">';
        for ( $i = 1; $i <= 5; $i++ ) {
            $filled = $i <= $rating ? ' is-filled' : '';
            $html  .= '<span class="cew-tmon__star' . $filled . '" aria-hidden="true"></span>';
        }
        $html .= '</div>';
        return $html;
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $items = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : [];

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'description', 'basic' );
        ?>
        <section class="cew-tmon" dir="rtl" data-cew-tmon>
            <header class="cew-tmon__header">
                <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                    <p class="cew-tmon__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $s['title'] ) ) : ?>
                    <h2 class="cew-tmon__title" <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
                <?php endif; ?>
                <?php if ( ! empty( $s['description'] ) ) : ?>
                    <p class="cew-tmon__desc" <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $s['description'] ); ?></p>
                <?php endif; ?>
            </header>

            <?php if ( $items ) : ?>
                <div class="cew-tmon__track" data-cew-tmon-track tabindex="0" role="list">
                    <?php foreach ( $items as $index => $item ) :
                        $q_key = 'items.' . $index . '.quote';
                        $n_key = 'items.' . $index . '.name';
                        $r_key = 'items.' . $index . '.role';
                        $this->add_inline_editing_attributes( $q_key, 'basic' );
                        $this->add_inline_editing_attributes( $n_key, 'none' );
                        $this->add_inline_editing_attributes( $r_key, 'none' );
                        $this->add_render_attribute( $q_key, 'class', 'cew-tmon__quote' );
                        $this->add_render_attribute( $n_key, 'class', 'cew-tmon__name' );
                        $this->add_render_attribute( $r_key, 'class', 'cew-tmon__role' );

                        $avatar = ! empty( $item['avatar']['url'] ) ? esc_url( $item['avatar']['url'] ) : '';
                        $initial = '';
                        if ( ! empty( $item['name'] ) ) {
                            $initial = function_exists( 'mb_substr' )
                                ? mb_substr( $item['name'], 0, 1 )
                                : substr( $item['name'], 0, 1 );
                        }
                        ?>
                        <article class="cew-tmon__card" role="listitem">
                            <div class="cew-tmon__mark" aria-hidden="true"></div>
                            <?php echo $this->render_stars( $item['rating'] ?? 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php if ( ! empty( $item['quote'] ) ) : ?>
                                <blockquote <?php $this->print_render_attribute_string( $q_key ); ?>><?php echo esc_html( $item['quote'] ); ?></blockquote>
                            <?php endif; ?>
                            <footer class="cew-tmon__person">
                                <span class="cew-tmon__avatar" aria-hidden="true">
                                    <?php if ( $avatar ) : ?>
                                        <img src="<?php echo esc_url( $avatar ); ?>" alt="" loading="lazy" width="48" height="48" />
                                    <?php else : ?>
                                        <span class="cew-tmon__initial"><?php echo esc_html( $initial ); ?></span>
                                    <?php endif; ?>
                                </span>
                                <span class="cew-tmon__meta">
                                    <?php if ( ! empty( $item['name'] ) ) : ?>
                                        <span <?php $this->print_render_attribute_string( $n_key ); ?>><?php echo esc_html( $item['name'] ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $item['role'] ) ) : ?>
                                        <span <?php $this->print_render_attribute_string( $r_key ); ?>><?php echo esc_html( $item['role'] ); ?></span>
                                    <?php endif; ?>
                                </span>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="cew-tmon__nav">
                    <button type="button" class="cew-tmon__btn" data-cew-tmon-prev aria-label="قبلی"></button>
                    <button type="button" class="cew-tmon__btn" data-cew-tmon-next aria-label="بعدی"></button>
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
        view.addInlineEditingAttributes( 'description', 'basic' );
        var items = settings.items || [];
        #>
        <section class="cew-tmon" dir="rtl" data-cew-tmon>
            <header class="cew-tmon__header">
                <# if ( settings.eyebrow ) { #>
                    <p class="cew-tmon__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
                <# } #>
                <# if ( settings.title ) { #>
                    <h2 class="cew-tmon__title" {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h2>
                <# } #>
                <# if ( settings.description ) { #>
                    <p class="cew-tmon__desc" {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
                <# } #>
            </header>
            <# if ( items.length ) { #>
                <div class="cew-tmon__track" data-cew-tmon-track tabindex="0" role="list">
                    <# _.each( items, function( item, index ) {
                        var qKey = 'items.' + index + '.quote';
                        var nKey = 'items.' + index + '.name';
                        var rKey = 'items.' + index + '.role';
                        view.addInlineEditingAttributes( qKey, 'basic' );
                        view.addInlineEditingAttributes( nKey, 'none' );
                        view.addInlineEditingAttributes( rKey, 'none' );
                        view.addRenderAttribute( qKey, 'class', 'cew-tmon__quote' );
                        view.addRenderAttribute( nKey, 'class', 'cew-tmon__name' );
                        view.addRenderAttribute( rKey, 'class', 'cew-tmon__role' );
                        var avatar = ( item.avatar && item.avatar.url ) ? item.avatar.url : '';
                        var initial = item.name ? String( item.name ).charAt( 0 ) : '';
                        var rating = parseInt( item.rating, 10 ) || 0;
                        if ( rating < 0 ) rating = 0;
                        if ( rating > 5 ) rating = 5;
                    #>
                        <article class="cew-tmon__card" role="listitem">
                            <div class="cew-tmon__mark" aria-hidden="true"></div>
                            <# if ( rating >= 1 ) { #>
                                <div class="cew-tmon__stars" aria-label="امتیاز {{{ rating }}} از ۵">
                                    <# for ( var i = 1; i <= 5; i++ ) { #>
                                        <span class="cew-tmon__star<# if ( i <= rating ) { #> is-filled<# } #>" aria-hidden="true"></span>
                                    <# } #>
                                </div>
                            <# } #>
                            <# if ( item.quote ) { #>
                                <blockquote {{{ view.getRenderAttributeString( qKey ) }}}>{{{ item.quote }}}</blockquote>
                            <# } #>
                            <footer class="cew-tmon__person">
                                <span class="cew-tmon__avatar" aria-hidden="true">
                                    <# if ( avatar ) { #>
                                        <img src="{{{ avatar }}}" alt="" width="48" height="48" />
                                    <# } else { #>
                                        <span class="cew-tmon__initial">{{{ initial }}}</span>
                                    <# } #>
                                </span>
                                <span class="cew-tmon__meta">
                                    <# if ( item.name ) { #>
                                        <span {{{ view.getRenderAttributeString( nKey ) }}}>{{{ item.name }}}</span>
                                    <# } #>
                                    <# if ( item.role ) { #>
                                        <span {{{ view.getRenderAttributeString( rKey ) }}}>{{{ item.role }}}</span>
                                    <# } #>
                                </span>
                            </footer>
                        </article>
                    <# } ); #>
                </div>
                <div class="cew-tmon__nav">
                    <button type="button" class="cew-tmon__btn" data-cew-tmon-prev aria-label="قبلی"></button>
                    <button type="button" class="cew-tmon__btn" data-cew-tmon-next aria-label="بعدی"></button>
                </div>
            <# } #>
        </section>
        <?php
    }
}
