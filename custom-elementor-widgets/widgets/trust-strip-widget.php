<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Dark navy trust / feature strip with icon pills.
 */
class CEW_Trust_Strip_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_trust_strip';
    }

    public function get_title() {
        return 'نوار اعتماد';
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
    }

    public function get_keywords() {
        return [ 'trust', 'features', 'اعتماد', 'ویژگی' ];
    }

    public function get_style_depends() {
        return [ 'cew-widgets-style' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'آیتم‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'icon',
            [
                'label'   => 'آیکون',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-truck',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater->add_control(
            'title',
            cew_with_dynamic( [
                'label'   => 'عنوان',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'ارسال سریع',
            ] )
        );

        $repeater->add_control(
            'subtitle',
            cew_with_dynamic( [
                'label'   => 'زیرعنوان',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'تحویل در کمتر از ۴۸ ساعت',
            ] )
        );

        $this->add_control(
            'items',
            [
                'label'       => 'ویژگی‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'icon'     => [ 'value' => 'fas fa-truck', 'library' => 'fa-solid' ],
                        'title'    => 'ارسال سریع',
                        'subtitle' => 'تحویل در کمتر از ۴۸ ساعت',
                    ],
                    [
                        'icon'     => [ 'value' => 'fas fa-shield-alt', 'library' => 'fa-solid' ],
                        'title'    => 'ضمانت اصالت',
                        'subtitle' => 'کالای اورجینال با گارانتی',
                    ],
                    [
                        'icon'     => [ 'value' => 'fas fa-headset', 'library' => 'fa-solid' ],
                        'title'    => 'پشتیبانی تخصصی',
                        'subtitle' => 'مشاوره فنی قبل از خرید',
                    ],
                    [
                        'icon'     => [ 'value' => 'fas fa-undo', 'library' => 'fa-solid' ],
                        'title'    => 'مرجوعی آسان',
                        'subtitle' => '۷ روز ضمانت بازگشت',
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

        $this->add_control(
            'bar_bg',
            array_merge(
                [ 'label' => 'پس‌زمینه نوار' ],
                cew_palette_color_args( '--cew-trust-bg', '{{WRAPPER}} .cew-trust', CEW_COLOR_ALMAS_NAVY )
            )
        );

        $this->add_control(
            'pill_bg',
            array_merge(
                [ 'label' => 'پس‌زمینه باکس‌ها' ],
                cew_palette_color_args( '--cew-trust-pill', '{{WRAPPER}} .cew-trust', CEW_COLOR_WHITE )
            )
        );

        cew_register_gui_text_style( $this, 'title', 'عنوان', '{{WRAPPER}} .cew-trust__title', CEW_COLOR_ALMAS_NAVY );
        cew_register_gui_text_style( $this, 'subtitle', 'زیرعنوان', '{{WRAPPER}} .cew-trust__sub', CEW_COLOR_MUTED );
        cew_register_gui_radius( $this, 'bar', '{{WRAPPER}} .cew-trust', 'گردی نوار' );
        cew_register_gui_padding( $this, 'bar', '{{WRAPPER}} .cew-trust' );

        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $items = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : [];

        if ( ! $items ) {
            return;
        }
        ?>
        <section class="cew-trust" dir="rtl">
            <div class="cew-trust__row">
                <?php foreach ( $items as $index => $item ) :
                    $t_key = 'items.' . $index . '.title';
                    $s_key = 'items.' . $index . '.subtitle';
                    $this->add_inline_editing_attributes( $t_key, 'none' );
                    $this->add_inline_editing_attributes( $s_key, 'none' );
                    $this->add_render_attribute( $t_key, 'class', 'cew-trust__title' );
                    $this->add_render_attribute( $s_key, 'class', 'cew-trust__sub' );
                    ?>
                    <div class="cew-trust__pill">
                        <div class="cew-trust__icon" aria-hidden="true">
                            <?php \Elementor\Icons_Manager::render_icon( $item['icon'] ?? [], [ 'aria-hidden' => 'true' ] ); ?>
                        </div>
                        <div class="cew-trust__text">
                            <?php if ( ! empty( $item['title'] ) ) : ?>
                                <p <?php $this->print_render_attribute_string( $t_key ); ?>><?php echo esc_html( $item['title'] ); ?></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['subtitle'] ) ) : ?>
                                <p <?php $this->print_render_attribute_string( $s_key ); ?>><?php echo esc_html( $item['subtitle'] ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var items = settings.items || [];
        #>
        <# if ( items.length ) { #>
        <section class="cew-trust" dir="rtl">
            <div class="cew-trust__row">
                <# _.each( items, function( item, index ) {
                    var tKey = 'items.' + index + '.title';
                    var sKey = 'items.' + index + '.subtitle';
                    view.addInlineEditingAttributes( tKey, 'none' );
                    view.addInlineEditingAttributes( sKey, 'none' );
                    view.addRenderAttribute( tKey, 'class', 'cew-trust__title' );
                    view.addRenderAttribute( sKey, 'class', 'cew-trust__sub' );
                    var iconHTML = elementor.helpers.renderIcon( view, item.icon, { 'aria-hidden': true }, 'i', 'object' );
                #>
                    <div class="cew-trust__pill">
                        <div class="cew-trust__icon" aria-hidden="true">
                            <# if ( iconHTML && iconHTML.rendered ) { #>
                                {{{ iconHTML.value }}}
                            <# } #>
                        </div>
                        <div class="cew-trust__text">
                            <# if ( item.title ) { #>
                                <p {{{ view.getRenderAttributeString( tKey ) }}}>{{{ item.title }}}</p>
                            <# } #>
                            <# if ( item.subtitle ) { #>
                                <p {{{ view.getRenderAttributeString( sKey ) }}}>{{{ item.subtitle }}}</p>
                            <# } #>
                        </div>
                    </div>
                <# } ); #>
            </div>
        </section>
        <# } #>
        <?php
    }
}
