<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Aanur_Orbix_Video_Widget extends Widget_Base {
	public function get_name() { return 'aanur-orbix-video'; }
	public function get_title() { return esc_html__( 'Orbix: Video Showreel', 'aanur' ); }
	public function get_icon() { return 'eicon-play-o'; }
	public function get_categories() { return array( 'aanur-orbix', 'aanur' ); }

	protected function register_controls() {
		$this->start_controls_section( 'sec_vid', array( 'label' => esc_html__( 'Video Settings', 'aanur' ) ) );
		$this->add_control( 'poster', array(
			'label' => esc_html__( 'Poster Thumbnail', 'aanur' ),
			'type' => Controls_Manager::MEDIA,
		) );
		$this->add_control( 'video_url', array(
			'label' => esc_html__( 'Video Embed / Player URL', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'https://player.vimeo.com/video/1172844179?autoplay=1&muted=1&loop=1&background=1&controls=0&title=0&byline=0&portrait=0',
		) );
		$this->add_control( 'btn_label', array(
			'label' => esc_html__( 'Button Hover Label', 'aanur' ),
			'type' => Controls_Manager::TEXT,
			'default' => 'View Showreel',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$thumb = ! empty( $s['poster']['url'] ) ? esc_url( $s['poster']['url'] ) : 'https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a4dff084c4983d9c0ee61cc_f1923b7322ea61971fa2bb8dde258ec2_home-page-thumb.webp';
		$vid_url = ! empty( $s['video_url'] ) ? esc_url( $s['video_url'] ) : 'https://player.vimeo.com/video/1172844179?autoplay=1&muted=1&loop=1&background=1&controls=0&title=0&byline=0&portrait=0';
		$btn_lbl = ! empty( $s['btn_label'] ) ? esc_html( $s['btn_label'] ) : 'View Showreel';
		?>
		<section data-w-id="7e862836-54a4-e3ff-e895-19c8a5db5594" class="video-section"><div class="home-video-wrap"><div style="opacity:0" class="view-work"><div class="nm-text"><?php echo $btn_lbl; ?></div></div><a href="#" class="showreel-video w-inline-block w-lightbox"><img class="showreel-image" src="<?php echo $thumb; ?>" width="1340" height="750" alt="Showreel Image " sizes="(max-width: 1439px) 100vw, 1340px" Cache-Control="public" max-age="86400" fetchpriority="high" srcset="https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a4dff084c4983d9c0ee61cc_f1923b7322ea61971fa2bb8dde258ec2_home-page-thumb-p-500.webp 500w, https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a4dff084c4983d9c0ee61cc_f1923b7322ea61971fa2bb8dde258ec2_home-page-thumb-p-800.webp 800w, https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a4dff084c4983d9c0ee61cc_f1923b7322ea61971fa2bb8dde258ec2_home-page-thumb-p-1080.webp 1080w, https://cdn.prod.website-files.com/67449b182ce17a6b86b1d726/6a4dff084c4983d9c0ee61cc_f1923b7322ea61971fa2bb8dde258ec2_home-page-thumb-p-1600.webp 1600w, <?php echo $thumb; ?> 1920w"/><script type="application/json" class="w-json">{
  "items": [
    {
      "url": "<?php echo $vid_url; ?>",
      "originalUrl": "<?php echo $vid_url; ?>",
      "width": 940,
      "height": 529,
      "thumbnailUrl": "https://i.vimeocdn.com/video/2132813853-aba79d7dd89951d4dc5f3badbcffd6ad3770114a966cb965df1b1eb1e3e05ed4-d_1280?region=us",
      "html": "<iframe class=\"embedly-embed\" src=\"//cdn.embedly.com/widgets/media.html?src=https%3A%2F%2Fplayer.vimeo.com%2Fvideo%2F1172844179%3Fapp_id%3D122963&dntp=1&display_name=Vimeo&url=https%3A%2F%2Fplayer.vimeo.com%2Fvideo%2F1172844179&image=https%3A%2F%2Fi.vimeocdn.com%2Fvideo%2F2132813853-aba79d7dd89951d4dc5f3badbcffd6ad3770114a966cb965df1b1eb1e3e05ed4-d_1280%3Fregion%3Dus&autoplay=1&type=text%2Fhtml&schema=vimeo\" width=\"940\" height=\"529\" scrolling=\"no\" title=\"Vimeo embed\" frameborder=\"0\" allow=\"autoplay; fullscreen; encrypted-media; picture-in-picture;\" allowfullscreen=\"true\"></iframe>",
      "type": "video"
    }
  ],
  "group": ""
}</script></a></div></section>
		<?php
	}
}
