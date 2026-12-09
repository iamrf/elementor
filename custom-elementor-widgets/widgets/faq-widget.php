<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Accessible FAQ accordion — mobile-friendly touch targets, RTL-ready.
 */
class CEW_Faq_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_faq';
    }

    public function get_title() {
        return 'پرسش‌های متداول';
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'faq', 'accordion', 'سوال', 'پرسش', 'متداول' ];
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
                'default'     => 'FAQ',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'title',
            cew_with_dynamic( [
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'پرسش‌های متداول',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'description',
            cew_with_dynamic( [
                'label'       => 'توضیح کوتاه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'پاسخ سریع به رایج‌ترین سوالات قبل از خرید.',
                'label_block' => true,
            ] )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'items_section',
            [
                'label' => 'سوال‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'question',
            cew_with_dynamic( [
                'label'       => 'سوال',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'هزینه ارسال چقدر است؟',
                'label_block' => true,
            ] )
        );

        $repeater->add_control(
            'answer',
            cew_with_dynamic( [
                'label'       => 'پاسخ',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => 'ارسال برای سفارش‌های بالای ۵ میلیون تومان رایگان است. در غیر این صورت هزینه بر اساس شهر محاسبه می‌شود.',
                'label_block' => true,
            ] )
        );

        $this->add_control(
            'items',
            [
                'label'       => 'آیتم‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'question' => 'هزینه ارسال چقدر است؟',
                        'answer'   => 'ارسال برای سفارش‌های بالای ۵ میلیون تومان رایگان است. در غیر این صورت هزینه بر اساس شهر محاسبه می‌شود.',
                    ],
                    [
                        'question' => 'آیا محصولات گارانتی دارند؟',
                        'answer'   => 'بله؛ تمام کالاهای اورجینال با گارانتی رسمی فروشنده عرضه می‌شوند و فاکتور معتبر صادر می‌گردد.',
                    ],
                    [
                        'question' => 'چطور می‌توانم مشاوره فنی بگیرم؟',
                        'answer'   => 'از طریق چت سایت، تماس تلفنی یا فرم تماس، کارشناسان ما قبل از خرید راهنمایی می‌کنند.',
                    ],
                    [
                        'question' => 'شرایط مرجوعی چیست؟',
                        'answer'   => 'تا ۷ روز پس از تحویل، در صورت سالم بودن بسته‌بندی، امکان بازگشت کالا وجود دارد.',
                    ],
                ],
                'title_field' => '{{{ question }}}',
            ]
        );

        $this->add_control(
            'open_first',
            [
                'label'        => 'باز بودن اولین سوال',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'allow_multiple',
            [
                'label'        => 'باز شدن چند سوال همزمان',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => '',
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
                cew_palette_color_args( '--cew-faq-accent', '{{WRAPPER}} .cew-faq', CEW_COLOR_ALMAS_ORANGE )
            )
        );

        $this->add_control(
            'item_bg',
            array_merge(
                [ 'label' => 'پس‌زمینه آیتم' ],
                cew_palette_color_args( '--cew-faq-item-bg', '{{WRAPPER}} .cew-faq', CEW_COLOR_WHITE )
            )
        );

        cew_register_gui_text_style( $this, 'title', 'عنوان بخش', '{{WRAPPER}} .cew-faq__title', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'question', 'سوال', '{{WRAPPER}} .cew-faq__question', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'answer', 'پاسخ', '{{WRAPPER}} .cew-faq__answer', CEW_COLOR_MUTED );
        cew_register_gui_radius( $this, 'item', '{{WRAPPER}} .cew-faq__item', 'گردی آیتم' );
        cew_register_gui_padding( $this, 'section', '{{WRAPPER}} .cew-faq' );

        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $items = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : [];
        $uid   = 'cew-faq-' . $this->get_id();

        $this->add_inline_editing_attributes( 'eyebrow', 'none' );
        $this->add_inline_editing_attributes( 'title', 'none' );
        $this->add_inline_editing_attributes( 'description', 'basic' );

        $multiple = ( ! empty( $s['allow_multiple'] ) && 'yes' === $s['allow_multiple'] ) ? 'true' : 'false';
        $open_first = ! empty( $s['open_first'] ) && 'yes' === $s['open_first'];
        ?>
        <section class="cew-faq" dir="rtl" data-cew-faq data-cew-faq-multiple="<?php echo esc_attr( $multiple ); ?>">
            <header class="cew-faq__header">
                <?php if ( ! empty( $s['eyebrow'] ) ) : ?>
                    <p class="cew-faq__eyebrow" <?php $this->print_render_attribute_string( 'eyebrow' ); ?>><?php echo esc_html( $s['eyebrow'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $s['title'] ) ) : ?>
                    <h2 class="cew-faq__title" <?php $this->print_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
                <?php endif; ?>
                <?php if ( ! empty( $s['description'] ) ) : ?>
                    <p class="cew-faq__desc" <?php $this->print_render_attribute_string( 'description' ); ?>><?php echo esc_html( $s['description'] ); ?></p>
                <?php endif; ?>
            </header>

            <?php if ( $items ) : ?>
                <div class="cew-faq__list">
                    <?php foreach ( $items as $index => $item ) :
                        $q_key = 'items.' . $index . '.question';
                        $a_key = 'items.' . $index . '.answer';
                        $this->add_inline_editing_attributes( $q_key, 'none' );
                        $this->add_inline_editing_attributes( $a_key, 'basic' );
                        $this->add_render_attribute( $q_key, 'class', 'cew-faq__question' );
                        $this->add_render_attribute( $a_key, 'class', 'cew-faq__answer' );

                        $panel_id = $uid . '-panel-' . $index;
                        $btn_id   = $uid . '-btn-' . $index;
                        $is_open  = $open_first && 0 === $index;
                        ?>
                        <div class="cew-faq__item<?php echo $is_open ? ' is-open' : ''; ?>">
                            <button
                                type="button"
                                class="cew-faq__trigger"
                                id="<?php echo esc_attr( $btn_id ); ?>"
                                aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                                aria-controls="<?php echo esc_attr( $panel_id ); ?>"
                                data-cew-faq-trigger
                            >
                                <span <?php $this->print_render_attribute_string( $q_key ); ?>><?php echo esc_html( $item['question'] ?? '' ); ?></span>
                                <span class="cew-faq__icon" aria-hidden="true"></span>
                            </button>
                            <div
                                class="cew-faq__panel"
                                id="<?php echo esc_attr( $panel_id ); ?>"
                                role="region"
                                aria-labelledby="<?php echo esc_attr( $btn_id ); ?>"
                                <?php echo $is_open ? '' : 'hidden'; ?>
                            >
                                <div class="cew-faq__panel-inner">
                                    <p <?php $this->print_render_attribute_string( $a_key ); ?>><?php echo esc_html( $item['answer'] ?? '' ); ?></p>
                                </div>
                            </div>
                        </div>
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
        var items = settings.items || [];
        var multiple = settings.allow_multiple === 'yes' ? 'true' : 'false';
        var openFirst = settings.open_first === 'yes';
        var uid = 'cew-faq-preview-' + view.getID();
        #>
        <section class="cew-faq" dir="rtl" data-cew-faq data-cew-faq-multiple="{{{ multiple }}}">
            <header class="cew-faq__header">
                <# if ( settings.eyebrow ) { #>
                    <p class="cew-faq__eyebrow" {{{ view.getRenderAttributeString( 'eyebrow' ) }}}>{{{ settings.eyebrow }}}</p>
                <# } #>
                <# if ( settings.title ) { #>
                    <h2 class="cew-faq__title" {{{ view.getRenderAttributeString( 'title' ) }}}>{{{ settings.title }}}</h2>
                <# } #>
                <# if ( settings.description ) { #>
                    <p class="cew-faq__desc" {{{ view.getRenderAttributeString( 'description' ) }}}>{{{ settings.description }}}</p>
                <# } #>
            </header>
            <# if ( items.length ) { #>
                <div class="cew-faq__list">
                    <# _.each( items, function( item, index ) {
                        var qKey = 'items.' + index + '.question';
                        var aKey = 'items.' + index + '.answer';
                        view.addInlineEditingAttributes( qKey, 'none' );
                        view.addInlineEditingAttributes( aKey, 'basic' );
                        view.addRenderAttribute( qKey, 'class', 'cew-faq__question' );
                        view.addRenderAttribute( aKey, 'class', 'cew-faq__answer' );
                        var panelId = uid + '-panel-' + index;
                        var btnId = uid + '-btn-' + index;
                        var isOpen = openFirst && index === 0;
                    #>
                        <div class="cew-faq__item<# if ( isOpen ) { #> is-open<# } #>">
                            <button
                                type="button"
                                class="cew-faq__trigger"
                                id="{{{ btnId }}}"
                                aria-expanded="<# if ( isOpen ) { #>true<# } else { #>false<# } #>"
                                aria-controls="{{{ panelId }}}"
                                data-cew-faq-trigger
                            >
                                <span {{{ view.getRenderAttributeString( qKey ) }}}>{{{ item.question }}}</span>
                                <span class="cew-faq__icon" aria-hidden="true"></span>
                            </button>
                            <div
                                class="cew-faq__panel"
                                id="{{{ panelId }}}"
                                role="region"
                                aria-labelledby="{{{ btnId }}}"
                                <# if ( ! isOpen ) { #>hidden<# } #>
                            >
                                <div class="cew-faq__panel-inner">
                                    <p {{{ view.getRenderAttributeString( aKey ) }}}>{{{ item.answer }}}</p>
                                </div>
                            </div>
                        </div>
                    <# } ); #>
                </div>
            <# } #>
        </section>
        <?php
    }
}
