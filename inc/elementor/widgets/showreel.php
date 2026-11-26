<?php
/**
 * Aanur Showreel Widget
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Showreel_Widget extends Widget_Base {

	public function get_name() {
		return 'aanur-showreel';
	}

	public function get_title() {
		return esc_html__( 'Aanur Showreel', 'aanur' );
	}

	public function get_icon() {
		return 'eicon-video-camera';
	}

	public function get_categories() {
		return array( 'aanur' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_reel',
			array(
				'label' => esc_html__( 'Showreel Video', 'aanur' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'video_url',
			array(
				'label'       => esc_html__( 'Video File URL', 'aanur' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use bundled demo video (media/reel.mp4).', 'aanur' ),
			)
		);

		$this->add_control(
			'poster_image',
			array(
				'label'   => esc_html__( 'Poster Image', 'aanur' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$this->add_control(
			'badge_text',
			array(
				'label'   => esc_html__( 'Badge Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Showreel · [0:00]',
			)
		);

		$this->add_control(
			'sound_btn_text',
			array(
				'label'   => esc_html__( 'Unmute Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Watch with sound',
			)
		);

		$this->add_control(
			'mute_btn_text',
			array(
				'label'   => esc_html__( 'Mute Button Text', 'aanur' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Mute sound',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$default_video  = AANUR_URI . '/assets/media/reel.mp4';
		$default_poster = AANUR_URI . '/assets/images/reel_poster.jpg';

		$video_src  = ! empty( $settings['video_url'] ) ? esc_url( $settings['video_url'] ) : $default_video;
		$poster_src = ! empty( $settings['poster_image']['url'] ) ? esc_url( $settings['poster_image']['url'] ) : $default_poster;
		?>
		<section aria-label="<?php esc_attr_e( 'Showreel', 'aanur' ); ?>" class="wrap aanur-showreel-section">
			<div class="aanur-video-container">
				<video
					class="aanur-lazy-video"
					data-src="<?php echo $video_src; ?>"
					poster="<?php echo $poster_src; ?>"
					muted
					loop
					playsinline
					preload="none"
					width="1280"
					height="720"
					aria-label="<?php esc_attr_e( 'Showreel of dashboards, apps and design systems by Aanur', 'aanur' ); ?>"
				></video>
				<div class="aanur-showreel-footer-bar">
					<?php if ( ! empty( $settings['badge_text'] ) ) : ?>
					<p class="aanur-showreel-pill">
						<?php echo esc_html( $settings['badge_text'] ); ?>
					</p>
					<?php endif; ?>

					<button
						type="button"
						class="aanur-sound-toggle"
						data-unmute-text="<?php echo esc_attr( $settings['sound_btn_text'] ); ?>"
						data-mute-text="<?php echo esc_attr( $settings['mute_btn_text'] ); ?>"
						aria-pressed="false"
					>
						<?php echo esc_html( $settings['sound_btn_text'] ); ?>
					</button>
				</div>
			</div>
		</section>
		<?php
	}
}
