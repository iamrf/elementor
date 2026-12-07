<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Category grid with notch arrow CTAs.
 */
class CEW_Category_Cards_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_category_cards';
    }

    public function get_title() {
        return 'کارت‌های دسته‌بندی';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'category', 'cards', 'دسته', 'دسته‌بندی' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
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
                'label'       => 'متن انگلیسی',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Categories',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'       => 'عنوان فارسی',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دسته‌بندی محصولات',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'       => 'توضیح کوتاه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'انتخاب سریع از میان پرفروش‌ترین گروه‌های تجهیزات الکتریکی.',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'link_text',
            cew_with_dynamic( [
                'label'   => 'متن لینک',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مشاهده همه',
            ] )
        );

        $this->add_control(
            'link',
            cew_with_dynamic( [
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#' ],
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'categories_section',
            [
                'label' => 'دسته‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            cew_with_dynamic( [
                'label'   => 'تصویر',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=600&q=80',
                ],
            ] )
        );

        $repeater->add_control(
            'title',
            cew_with_dynamic( [
                'label'   => 'عنوان دسته',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'کلید و پریز',
            ] )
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
            'categories',
            [
                'label'       => 'کارت‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title' => 'تابلو برق',
                        'image' => [ 'url' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=600&q=80' ],
                    ],
                    [
                        'title' => 'کابل و سیم',
                        'image' => [ 'url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=600&q=80' ],
                    ],
                    [
                        'title' => 'روشنایی صنعتی',
                        'image' => [ 'url' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=600&q=80' ],
                    ],
                    [
                        'title' => 'اتوماسیون',
                        'image' => [ 'url' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=600&q=80' ],
                    ],
                    [
                        'title' => 'ابزار اندازه‌گیری',
                        'image' => [ 'url' => 'https://images.unsplash.com/photo-1581092162384-89877c1daf66?auto=format&fit=crop&w=600&q=80' ],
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

        cew_register_gui_text_style( $this, 'title', 'عنوان', '{{WRAPPER}} .cew-cats__title', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'card_title', 'عنوان کارت', '{{WRAPPER}} .cew-cats__card-title', CEW_COLOR_WHITE );
        cew_register_gui_radius( $this, 'card', '{{WRAPPER}} .cew-cats__card', 'گردی کارت' );

        $this->add_control(
            'arrow_color',
            array_merge(
                [ 'label' => 'رنگ دکمه فلش' ],
                cew_palette_color_args( '--cew-cats-arrow', '{{WRAPPER}} .cew-cats', CEW_COLOR_ALMAS_ORANGE )
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $s    = $this->get_settings_for_display();
        $cats = ! empty( $s['categories'] ) && is_array( $s['categories'] ) ? $s['categories'] : [];

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'description', 'basic' );
        $this->add_inline_editing_attributes( 'link_text', 'none' );
        ?>
        <section class="cew-cats" dir="rtl">
            <header class="cew-cats__header">
                <div class="cew-cats__header-start">
                    <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                        <p class="cew-cats__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['title'] ) ) : ?>
                        <h2 class="cew-cats__title" <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
                    <?php endif; ?>
                </div>
                <div class="cew-cats__header-end">
                    <?php if ( ! empty( $s['description'] ) ) : ?>
                        <p class="cew-cats__desc" <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $s['description'] ); ?></p>
                    <?php endif; ?>
                    <?php if ( ! empty( $s['link_text'] ) ) : ?>
                        <a class="cew-cats__more" <?php echo cew_link_attrs( $s['link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span <?php $this->print_render_attribute_string( 'link_text' ); ?>><?php echo esc_html( $s['link_text'] ); ?></span>
                            <?php echo cew_icon_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    <?php endif; ?>
                </div>
            </header>

            <?php if ( $cats ) : ?>
                <div class="cew-cats__grid">
                    <?php foreach ( $cats as $index => $cat ) :
                        $img = ! empty( $cat['image']['url'] ) ? esc_url( $cat['image']['url'] ) : '';
                        $title_key = 'categories.' . $index . '.title';
                        $this->add_render_attribute( $title_key, 'class', 'cew-cats__card-title' );
                        $this->add_inline_editing_attributes( $title_key, 'none' );
                        ?>
                        <a class="cew-cats__card" <?php echo cew_link_attrs( $cat['link'] ?? [] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $img ? ' style="--cew-cats-bg:url(' . esc_url( $img ) . ')"' : ''; ?>>
                            <span class="cew-cats__card-media" aria-hidden="true"></span>
                            <span class="cew-cats__card-veil" aria-hidden="true"></span>
                            <?php if ( ! empty( $cat['title'] ) ) : ?>
                                <span <?php $this->print_render_attribute_string( $title_key ); ?>><?php echo esc_html( $cat['title'] ); ?></span>
                            <?php endif; ?>
                            <span class="cew-cats__notch" aria-hidden="true">
                                <span class="cew-cats__arrow"><?php echo cew_icon_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                            </span>
                        </a>
                    <?php endforeach; ?>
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
        view.addInlineEditingAttributes( 'link_text', 'none' );
        var moreUrl = ( settings.link && settings.link.url ) ? settings.link.url : '#';
        var cats = settings.categories || [];
        var arrowSvg = '<svg class="cew-icon-arrow" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>';
        #>
        <section class="cew-cats" dir="rtl">
            <header class="cew-cats__header">
                <div class="cew-cats__header-start">
                    <# if ( settings.eyebrow ) { #>
                        <p class="cew-cats__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
                    <# } #>
                    <# if ( settings.title ) { #>
                        <h2 class="cew-cats__title" {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h2>
                    <# } #>
                </div>
                <div class="cew-cats__header-end">
                    <# if ( settings.description ) { #>
                        <p class="cew-cats__desc" {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
                    <# } #>
                    <# if ( settings.link_text ) { #>
                        <a class="cew-cats__more" href="{{{ moreUrl }}}">
                            <span {{{ view.getRenderAttributeString( 'link_text' ) }}}>{{{ settings.link_text }}}</span>
                            {{{ arrowSvg }}}
                        </a>
                    <# } #>
                </div>
            </header>
            <# if ( cats.length ) { #>
                <div class="cew-cats__grid">
                    <# _.each( cats, function( cat, index ) {
                        var img = ( cat.image && cat.image.url ) ? cat.image.url : '';
                        var href = ( cat.link && cat.link.url ) ? cat.link.url : '#';
                        var titleKey = 'categories.' + index + '.title';
                        view.addRenderAttribute( titleKey, 'class', 'cew-cats__card-title' );
                        view.addInlineEditingAttributes( titleKey, 'none' );
                    #>
                        <a class="cew-cats__card" href="{{{ href }}}"<# if ( img ) { #> style="--cew-cats-bg:url({{{ img }}})"<# } #>>
                            <span class="cew-cats__card-media" aria-hidden="true"></span>
                            <span class="cew-cats__card-veil" aria-hidden="true"></span>
                            <# if ( cat.title ) { #>
                                <span {{{ view.getRenderAttributeString( titleKey ) }}}>{{{ cat.title }}}</span>
                            <# } #>
                            <span class="cew-cats__notch" aria-hidden="true"><span class="cew-cats__arrow">{{{ arrowSvg }}}</span></span>
                        </a>
                    <# } ); #>
                </div>
            <# } #>
        </section>
        <?php
    }
}
