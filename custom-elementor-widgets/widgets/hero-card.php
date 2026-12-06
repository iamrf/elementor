<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_Hero_Card_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cew_hero_card';
    }

    public function get_title() {
        return 'کارت معرفی اختصاصی';
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return [ 'custom-rtl-widgets' ];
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
            'title',
            [
                'label'   => 'عنوان',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'طراحی وب مدرن و سریع',
            ]
        );

        $this->add_control(
            'description',
            [
                'label'   => 'توضیحات',
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'توضیح کوتاه درباره سرویس یا محصول شما در این بخش قرار می‌گیرد.',
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'   => 'متن دکمه',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مشاهده جزئیات',
            ]
        );

        $this->add_control(
            'button_link',
            [
                'label'   => 'لینک دکمه',
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $url      = ! empty( $settings['button_link']['url'] ) ? esc_url( $settings['button_link']['url'] ) : '#';
        ?>
        <div class="cew-card" dir="rtl">
            <h3 class="cew-card__title"><?php echo esc_html( $settings['title'] ); ?></h3>
            <p class="cew-card__desc"><?php echo esc_html( $settings['description'] ); ?></p>
            <a href="<?php echo $url; ?>" class="cew-card__btn">
                <?php echo esc_html( $settings['button_text'] ); ?>
            </a>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var url = ( settings.button_link && settings.button_link.url ) ? settings.button_link.url : '#';
        #>
        <div class="cew-card" dir="rtl">
            <h3 class="cew-card__title">{{{ settings.title }}}</h3>
            <p class="cew-card__desc">{{{ settings.description }}}</p>
            <a href="{{{ url }}}" class="cew-card__btn">{{{ settings.button_text }}}</a>
        </div>
        <?php
    }
}
