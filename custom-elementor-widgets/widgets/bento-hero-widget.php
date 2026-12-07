<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Asymmetric bento hero for industrial shop homepage.
 */
class CEW_Bento_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_bento_hero';
    }

    public function get_title() {
        return 'هیرو بنتو';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'bento', 'hero', 'grid', 'بنتو', 'هیرو', 'آلماس' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    public function get_script_depends() {
        return [ 'cew-widgets-script' ];
    }

    protected function register_controls() {

        /* ── کارت راست (ویدیو) ── */
        $this->start_controls_section(
            'card_video_section',
            [
                'label' => 'کارت راست (ویدیو)',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'video_image',
            cew_with_dynamic( [
                'label'   => 'تصویر پس‌زمینه',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=900&q=80',
                ],
            ] )
        );

        $this->add_control(
            'video_url',
            cew_with_dynamic( [
                'label'       => 'آدرس ویدیو (YouTube / Vimeo / MP4)',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' ],
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'video_title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مشاهده کارخانه و خط تولید',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'video_subtitle',
            cew_with_dynamic( [
                'label'       => 'زیرعنوان',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'کیفیت صنعتی را از نزدیک ببینید',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'video_btn_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'افزودن به سبد خرید',
            ] )
        );

        $this->add_control(
            'video_btn_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        /* ── کارت بالا-چپ (محصول) ── */
        $this->start_controls_section(
            'card_product_section',
            [
                'label' => 'کارت بالا (محصول)',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'product_image',
            cew_with_dynamic( [
                'label'   => 'تصویر محصول',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=600&q=80',
                ],
            ] )
        );

        $this->add_control(
            'product_title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تابلو برق صنعتی پیشرفته',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'product_subtitle',
            cew_with_dynamic( [
                'label'       => 'توضیح',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'تجهیزات استاندارد برای پروژه‌های عمرانی و کارخانجات با گارانتی معتبر.',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'product_btn_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مشاهده محصول',
            ] )
        );

        $this->add_control(
            'product_btn_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        /* ── کارت پایین-وسط ── */
        $this->start_controls_section(
            'card_mid_section',
            [
                'label' => 'کارت پایین وسط',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'mid_title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خرید آسان تجهیزات برقی',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'mid_highlight',
            cew_with_dynamic( [
                'label'       => 'کلمه هایلایت',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آسان',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'mid_subtitle',
            cew_with_dynamic( [
                'label'       => 'زیرعنوان',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'ارسال سریع به سراسر کشور',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'mid_btn_text',
            cew_with_dynamic( [
                'label'   => 'متن دکمه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'شروع خرید',
            ] )
        );

        $this->add_control(
            'mid_btn_link',
            cew_with_dynamic( [
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        /* ── کارت پایین-چپ (تصویر) ── */
        $this->start_controls_section(
            'card_image_section',
            [
                'label' => 'کارت پایین چپ',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image_card_image',
            cew_with_dynamic( [
                'label'   => 'تصویر',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=800&q=80',
                ],
            ] )
        );

        $this->add_control(
            'image_card_title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'کابل و اتصالات صنعتی',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'image_card_highlight',
            cew_with_dynamic( [
                'label'       => 'کلمه هایلایت',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'صنعتی',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'image_card_link',
            cew_with_dynamic( [
                'label'       => 'لینک کارت',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        /* Style */
        $this->start_controls_section(
            'style_section',
            [
                'label' => 'ظاهر',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'gap',
            [
                'label'      => 'فاصله کارت‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [ 'px' => [ 'min' => 8, 'max' => 32 ] ],
                'default'    => [ 'size' => 16 ],
                'selectors'  => [
                    '{{WRAPPER}} .cew-bento' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        cew_register_gui_radius( $this, 'bento_card', '{{WRAPPER}} .cew-bento__card', 'گردی کارت‌ها' );
        cew_register_gui_text_style( $this, 'video_title', 'عنوان کارت ویدیو', '{{WRAPPER}} .cew-bento__video-title', CEW_COLOR_WHITE );
        cew_register_gui_text_style( $this, 'product_title', 'عنوان کارت محصول', '{{WRAPPER}} .cew-bento__product-title', CEW_COLOR_WHITE );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();

        $video_bg    = ! empty( $s['video_image']['url'] ) ? esc_url( $s['video_image']['url'] ) : '';
        $video_url   = ! empty( $s['video_url']['url'] ) ? esc_url( $s['video_url']['url'] ) : '';
        $product_img = ! empty( $s['product_image']['url'] ) ? esc_url( $s['product_image']['url'] ) : '';
        $image_bg    = ! empty( $s['image_card_image']['url'] ) ? esc_url( $s['image_card_image']['url'] ) : '';

        $this->add_inline_editing_attributes( 'video_title', 'none' );
        $this->add_inline_editing_attributes( 'video_subtitle', 'basic' );
        $this->add_inline_editing_attributes( 'video_btn_text', 'none' );
        $this->add_inline_editing_attributes( 'product_title', 'none' );
        $this->add_inline_editing_attributes( 'product_subtitle', 'basic' );
        $this->add_inline_editing_attributes( 'product_btn_text', 'none' );
        $this->add_inline_editing_attributes( 'mid_title', 'none' );
        $this->add_inline_editing_attributes( 'mid_subtitle', 'basic' );
        $this->add_inline_editing_attributes( 'mid_btn_text', 'none' );
        $this->add_inline_editing_attributes( 'image_card_title', 'none' );
        ?>
        <div class="cew-bento" dir="rtl">
            <article class="cew-bento__card cew-bento__card--video"<?php echo $video_bg ? ' style="--cew-bento-video-bg:url(' . esc_url( $video_bg ) . ')"' : ''; ?>>
                <div class="cew-bento__video-media" aria-hidden="true"></div>
                <div class="cew-bento__video-veil" aria-hidden="true"></div>
                <?php if ( $video_url ) : ?>
                    <button type="button"
                            class="cew-bento__play"
                            data-cew-video="<?php echo esc_url( $video_url ); ?>"
                            aria-label="<?php echo esc_attr( 'پخش ویدیو' ); ?>">
                        <?php echo cew_icon_play(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </button>
                <?php endif; ?>
                <div class="cew-bento__video-body">
                    <?php if ( ! empty( $s['video_title'] ) ) : ?>
                        <h2 class="cew-bento__video-title" <?php $this->print_render_attribute_string( 'video_title' ); ?>><?php echo esc_html( $s['video_title'] ); ?></h2>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['video_subtitle'] ) ) : ?>
                        <p class="cew-bento__video-sub" <?php $this->print_render_attribute_string( 'video_subtitle' ); ?>><?php echo esc_html( $s['video_subtitle'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['video_btn_text'] ) ) : ?>
                        <a class="cew-bento__btn cew-bento__btn--blue" <?php echo cew_link_attrs( $s['video_btn_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'video_btn_text' ); ?>><?php echo esc_html( $s['video_btn_text'] ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>

            <article class="cew-bento__card cew-bento__card--product">
                <?php if ( $product_img ) : ?>
                    <div class="cew-bento__product-media">
                        <img src="<?php echo esc_url( $product_img ); ?>" alt="" loading="lazy" decoding="async" />
                    </div>
                <?php endif; ?>
                <div class="cew-bento__product-body">
                    <?php if ( ! empty( $s['product_title'] ) ) : ?>
                        <h2 class="cew-bento__product-title" <?php $this->print_render_attribute_string( 'product_title' ); ?>><?php echo esc_html( $s['product_title'] ); ?></h2>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['product_subtitle'] ) ) : ?>
                        <p class="cew-bento__product-sub" <?php $this->print_render_attribute_string( 'product_subtitle' ); ?>><?php echo esc_html( $s['product_subtitle'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['product_btn_text'] ) ) : ?>
                        <a class="cew-bento__btn cew-bento__btn--orange" <?php echo cew_link_attrs( $s['product_btn_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'product_btn_text' ); ?>><?php echo esc_html( $s['product_btn_text'] ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>

            <article class="cew-bento__card cew-bento__card--mid">
                <?php if ( ! empty( $s['mid_title'] ) ) : ?>
                    <h3 class="cew-bento__mid-title" <?php $this->print_render_attribute_string( 'mid_title' ); ?>>
                        <?php echo cew_highlight_text( $s['mid_title'], $s['mid_highlight'] ?? '', 'cew-hl cew-hl--orange' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </h3>
                <?php endif; ?>
                <?php if ( ! empty( $s['mid_subtitle'] ) ) : ?>
                    <p class="cew-bento__mid-sub" <?php $this->print_render_attribute_string( 'mid_subtitle' ); ?>><?php echo esc_html( $s['mid_subtitle'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $s['mid_btn_text'] ) ) : ?>
                    <a class="cew-bento__btn cew-bento__btn--white" <?php echo cew_link_attrs( $s['mid_btn_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                        <span <?php $this->print_render_attribute_string( 'mid_btn_text' ); ?>><?php echo esc_html( $s['mid_btn_text'] ); ?></span>
                    </a>
                <?php endif; ?>
            </article>

            <a class="cew-bento__card cew-bento__card--image" <?php echo cew_link_attrs( $s['image_card_link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $image_bg ? ' style="--cew-bento-image-bg:url(' . esc_url( $image_bg ) . ')"' : ''; ?>>
                <div class="cew-bento__image-media" aria-hidden="true"></div>
                <div class="cew-bento__image-veil" aria-hidden="true"></div>
                <?php if ( ! empty( $s['image_card_title'] ) ) : ?>
                    <h3 class="cew-bento__image-title" <?php $this->print_render_attribute_string( 'image_card_title' ); ?>>
                        <?php echo cew_highlight_text( $s['image_card_title'], $s['image_card_highlight'] ?? '', 'cew-hl cew-hl--orange' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </h3>
                <?php endif; ?>
                <span class="cew-bento__arrow cew-bento__arrow--orange" aria-hidden="true"><?php echo cew_icon_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            </a>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var videoBg = ( settings.video_image && settings.video_image.url ) ? settings.video_image.url : '';
        var videoUrl = ( settings.video_url && settings.video_url.url ) ? settings.video_url.url : '';
        var productImg = ( settings.product_image && settings.product_image.url ) ? settings.product_image.url : '';
        var imageBg = ( settings.image_card_image && settings.image_card_image.url ) ? settings.image_card_image.url : '';
        var videoBtnUrl = ( settings.video_btn_link && settings.video_btn_link.url ) ? settings.video_btn_link.url : '#';
        var productBtnUrl = ( settings.product_btn_link && settings.product_btn_link.url ) ? settings.product_btn_link.url : '#';
        var midBtnUrl = ( settings.mid_btn_link && settings.mid_btn_link.url ) ? settings.mid_btn_link.url : '#';
        var imageCardUrl = ( settings.image_card_link && settings.image_card_link.url ) ? settings.image_card_link.url : '#';

        function highlight( title, hl ) {
            title = title || '';
            hl = ( hl || '' ).trim();
            if ( ! hl || title.indexOf( hl ) === -1 ) {
                return title;
            }
            return title.replace( hl, '<span class="cew-hl cew-hl--orange">' + hl + '</span>' );
        }

        view.addInlineEditingAttributes( 'video_title', 'none' );
        view.addInlineEditingAttributes( 'video_subtitle', 'basic' );
        view.addInlineEditingAttributes( 'video_btn_text', 'none' );
        view.addInlineEditingAttributes( 'product_title', 'none' );
        view.addInlineEditingAttributes( 'product_subtitle', 'basic' );
        view.addInlineEditingAttributes( 'product_btn_text', 'none' );
        view.addInlineEditingAttributes( 'mid_title', 'none' );
        view.addInlineEditingAttributes( 'mid_subtitle', 'basic' );
        view.addInlineEditingAttributes( 'mid_btn_text', 'none' );
        view.addInlineEditingAttributes( 'image_card_title', 'none' );

        var playSvg = '<svg class="cew-icon-play" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>';
        var arrowSvg = '<svg class="cew-icon-arrow" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>';
        #>
        <div class="cew-bento" dir="rtl">
            <article class="cew-bento__card cew-bento__card--video"<# if ( videoBg ) { #> style="--cew-bento-video-bg:url({{{ videoBg }}})"<# } #>>
                <div class="cew-bento__video-media" aria-hidden="true"></div>
                <div class="cew-bento__video-veil" aria-hidden="true"></div>
                <# if ( videoUrl ) { #>
                    <button type="button" class="cew-bento__play" data-cew-video="{{{ videoUrl }}}" aria-label="پخش ویدیو">{{{ playSvg }}}</button>
                <# } #>
                <div class="cew-bento__video-body">
                    <# if ( settings.video_title ) { #>
                        <h2 class="cew-bento__video-title" {{{ view.getRenderAttributeString( 'video_title' ) }}}>{{{ settings.video_title }}}</h2>
                    <# } #>
                    <# if ( settings.video_subtitle ) { #>
                        <p class="cew-bento__video-sub" {{{ view.getRenderAttributeString( 'video_subtitle' ) }}}>{{{ settings.video_subtitle }}}</p>
                    <# } #>
                    <# if ( settings.video_btn_text ) { #>
                        <a class="cew-bento__btn cew-bento__btn--blue" href="{{{ videoBtnUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'video_btn_text' ) }}}>{{{ settings.video_btn_text }}}</span>
                        </a>
                    <# } #>
                </div>
            </article>

            <article class="cew-bento__card cew-bento__card--product">
                <# if ( productImg ) { #>
                    <div class="cew-bento__product-media"><img src="{{{ productImg }}}" alt="" /></div>
                <# } #>
                <div class="cew-bento__product-body">
                    <# if ( settings.product_title ) { #>
                        <h2 class="cew-bento__product-title" {{{ view.getRenderAttributeString( 'product_title' ) }}}>{{{ settings.product_title }}}</h2>
                    <# } #>
                    <# if ( settings.product_subtitle ) { #>
                        <p class="cew-bento__product-sub" {{{ view.getRenderAttributeString( 'product_subtitle' ) }}}>{{{ settings.product_subtitle }}}</p>
                    <# } #>
                    <# if ( settings.product_btn_text ) { #>
                        <a class="cew-bento__btn cew-bento__btn--orange" href="{{{ productBtnUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'product_btn_text' ) }}}>{{{ settings.product_btn_text }}}</span>
                        </a>
                    <# } #>
                </div>
            </article>

            <article class="cew-bento__card cew-bento__card--mid">
                <# if ( settings.mid_title ) { #>
                    <h3 class="cew-bento__mid-title" {{{ view.getRenderAttributeString( 'mid_title' ) }}}>{{{ highlight( settings.mid_title, settings.mid_highlight ) }}}</h3>
                <# } #>
                <# if ( settings.mid_subtitle ) { #>
                    <p class="cew-bento__mid-sub" {{{ view.getRenderAttributeString( 'mid_subtitle' ) }}}>{{{ settings.mid_subtitle }}}</p>
                <# } #>
                <# if ( settings.mid_btn_text ) { #>
                    <a class="cew-bento__btn cew-bento__btn--white" href="{{{ midBtnUrl }}}">
                        <span {{{ view.getRenderAttributeString( 'mid_btn_text' ) }}}>{{{ settings.mid_btn_text }}}</span>
                    </a>
                <# } #>
            </article>

            <a class="cew-bento__card cew-bento__card--image" href="{{{ imageCardUrl }}}"<# if ( imageBg ) { #> style="--cew-bento-image-bg:url({{{ imageBg }}})"<# } #>>
                <div class="cew-bento__image-media" aria-hidden="true"></div>
                <div class="cew-bento__image-veil" aria-hidden="true"></div>
                <# if ( settings.image_card_title ) { #>
                    <h3 class="cew-bento__image-title" {{{ view.getRenderAttributeString( 'image_card_title' ) }}}>{{{ highlight( settings.image_card_title, settings.image_card_highlight ) }}}</h3>
                <# } #>
                <span class="cew-bento__arrow cew-bento__arrow--orange" aria-hidden="true">{{{ arrowSvg }}}</span>
            </a>
        </div>
        <?php
    }
}
