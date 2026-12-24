<?php
/**
 * Plugin Name:       A Tao Echo
 * Plugin URI:        https://wordpress.org/plugins/a-te/
 * Description:       A breath of wisdom in your dashboard. A small pause before the work begins. A short zen phrase appears in the top-right corner of your dashboard, follows the light of the day, and answers with another echo when you click it. An optional Today's echo box offers one passage of the Tao Te Ching or a Zen koan for the whole day.
 * Version:           2.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Sean Durnin
 * Author URI:        https://wpkaizen.life/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       a-te
 *
 * @package A_Tao_Echo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'A_TE_VERSION', '2.1.0' );

/**
 * Returns the moment of the day, following the site's own clock.
 *
 * Dawn 5–9, day 9–17, dusk 17–21, night 21–5.
 *
 * @return string One of 'dawn', 'day', 'dusk', 'night'.
 */
function a_te_period() {
	$hour = (int) current_time( 'G' );

	if ( $hour >= 5 && $hour < 9 ) {
		$period = 'dawn';
	} elseif ( $hour >= 9 && $hour < 17 ) {
		$period = 'day';
	} elseif ( $hour >= 17 && $hour < 21 ) {
		$period = 'dusk';
	} else {
		$period = 'night';
	}

	/**
	 * Filters the moment of the day used to choose the echoes.
	 *
	 * @param string $period 'dawn', 'day', 'dusk' or 'night'.
	 * @param int    $hour   Current hour on the site's clock (0–23).
	 */
	return (string) apply_filters( 'a_te_period', $period, $hour );
}

/**
 * Returns all the echoes, grouped by the moment of the day.
 *
 * Every phrase is an original line written for this plugin,
 * in the spirit of the Tao, Wu Wei and Kaizen.
 *
 * @return array<string, string[]>
 */
function a_te_all_phrases() {
	return array(
		'dawn'  => array(
			__( 'A small step, taken today, is already the path.', 'a-te' ),
			__( 'The seed does not doubt the spring.', 'a-te' ),
			__( 'Today is a good day to begin again.', 'a-te' ),
			__( 'The empty cup is the one that can be filled.', 'a-te' ),
			__( 'Breathe in. The day is still unwritten.', 'a-te' ),
			__( 'The sun does not rush to rise. It simply rises.', 'a-te' ),
			__( 'Every master was once a patient beginner.', 'a-te' ),
			__( 'Begin softly. Strength will follow.', 'a-te' ),
			__( 'Morning light asks nothing. It simply arrives.', 'a-te' ),
			__( 'Plant one seed today. The garden will follow.', 'a-te' ),
			__( 'The first step is small. That is why it is possible.', 'a-te' ),
			__( 'Fresh snow keeps no footprints of yesterday.', 'a-te' ),
		),
		'day'   => array(
			__( 'Water does not fight the stone. It simply keeps flowing.', 'a-te' ),
			__( 'Do less, and let more be done.', 'a-te' ),
			__( 'Better one thing finished than ten begun.', 'a-te' ),
			__( 'The river reaches the sea by going around.', 'a-te' ),
			__( 'Nothing in nature hurries, yet everything is done.', 'a-te' ),
			__( 'Leave the code a little better than you found it.', 'a-te' ),
			__( 'Simple is not less. Simple is enough.', 'a-te' ),
			__( 'Be like the bamboo: hollow inside, strong in the wind.', 'a-te' ),
			__( 'Soft roots split hard rocks, given time.', 'a-te' ),
			__( 'The way that can be rushed is not the way.', 'a-te' ),
			__( 'A tangled thread is undone one knot at a time.', 'a-te' ),
			__( 'Hold the brush lightly, and the line will flow.', 'a-te' ),
		),
		'dusk'  => array(
			__( 'Know yourself, and you will find your way home.', 'a-te' ),
			__( 'What you watered today will grow tonight.', 'a-te' ),
			__( 'The tree that bends is still standing after the storm.', 'a-te' ),
			__( 'Let the mud settle, and the water clears by itself.', 'a-te' ),
			__( 'The valley receives because it stays low.', 'a-te' ),
			__( 'A kind word costs nothing and travels far.', 'a-te' ),
			__( 'What was not finished today is waiting, not lost.', 'a-te' ),
			__( 'Put down what you carried. The evening holds it now.', 'a-te' ),
			__( 'The sun sets without regret and rises without pride.', 'a-te' ),
			__( 'Gratitude turns what we have into enough.', 'a-te' ),
			__( 'Even the mountain softens in the evening light.', 'a-te' ),
			__( 'The road home is always shorter than the road away.', 'a-te' ),
		),
		'night' => array(
			__( 'Stillness is not doing nothing. It is listening.', 'a-te' ),
			__( 'The moon does not compete with the sun.', 'a-te' ),
			__( 'Silence, too, is an answer.', 'a-te' ),
			__( 'When you are lost, return to your breath.', 'a-te' ),
			__( 'Even the river rests in the deep pool.', 'a-te' ),
			__( 'Breathe out. The rest can wait until morning.', 'a-te' ),
			__( 'The stars were never in a hurry.', 'a-te' ),
			__( 'Close the laptop. The Tao is still open.', 'a-te' ),
			__( 'In the dark, the lantern needs no audience.', 'a-te' ),
			__( 'Rest is not the end of the work. It is part of it.', 'a-te' ),
			__( 'The owl does not envy the lark.', 'a-te' ),
			__( 'Let tomorrow\'s worries sleep in tomorrow.', 'a-te' ),
		),
	);
}

/**
 * Returns the echoes for the current moment of the day.
 *
 * @return string[]
 */
function a_te_phrases() {
	$period  = a_te_period();
	$all     = a_te_all_phrases();
	$phrases = isset( $all[ $period ] ) ? $all[ $period ] : $all['day'];

	/**
	 * Filters the echoes shown now, so site owners can add their own.
	 *
	 * @param string[] $phrases Phrases for the current moment of the day.
	 * @param string   $period  'dawn', 'day', 'dusk' or 'night'.
	 */
	$phrases = (array) apply_filters( 'a_te_phrases', $phrases, $period );

	return array_values( array_filter( array_map( 'strval', $phrases ) ) );
}

/**
 * Loads the small stylesheet and script on admin screens.
 */
function a_te_enqueue() {
	$phrases = a_te_phrases();

	if ( empty( $phrases ) ) {
		return;
	}

	wp_enqueue_style( 'a-te', plugins_url( 'assets/a-te.css', __FILE__ ), array(), A_TE_VERSION );
	wp_enqueue_script( 'a-te', plugins_url( 'assets/a-te.js', __FILE__ ), array(), A_TE_VERSION, true );
	wp_add_inline_script( 'a-te', 'window.aTaoEcho = ' . wp_json_encode( array( 'phrases' => $phrases ) ) . ';', 'before' );
}
add_action( 'admin_enqueue_scripts', 'a_te_enqueue' );

/**
 * Prints the echo in the admin screen.
 */
function a_te_show_phrase() {
	$phrases = a_te_phrases();

	if ( empty( $phrases ) ) {
		return;
	}

	$phrase = $phrases[ array_rand( $phrases ) ];

	printf(
		'<p id="a-te" class="a-te a-te--%1$s">'
			. '<span class="a-te-symbol" aria-hidden="true" title="%2$s">&#9775;</span>'
			. '<button type="button" class="a-te-echo" title="%3$s">'
				. '<span class="screen-reader-text">%4$s </span>'
				. '<span class="a-te-text" dir="auto" aria-live="polite">%5$s</span>'
			. '</button>'
		. '</p>',
		esc_attr( a_te_period() ),
		esc_attr__( 'A small pause before the work begins.', 'a-te' ),
		esc_attr__( 'Click for another echo', 'a-te' ),
		esc_html__( 'A Tao echo for you. Activate for another one:', 'a-te' ),
		esc_html( $phrase )
	);
}
add_action( 'admin_notices', 'a_te_show_phrase' );

/**
 * Returns the passages of the Tao Te Ching used for Today's echo.
 *
 * After the public-domain translation by James Legge (1891), lightly adapted.
 * Each item is array( chapter number, passage ).
 *
 * @return array<int, array{0:int, 1:string}>
 */
function a_te_tao_passages() {
	return array(
		/* translators: Passages from the Tao Te Ching. Feel free to use a public-domain translation in your language. */
		array( 2, __( 'The sage manages affairs without doing anything, and conveys his instructions without the use of speech.', 'a-te' ) ),
		array( 7, __( 'Heaven is long-enduring and earth continues long.', 'a-te' ) ),
		array( 8, __( 'The highest excellence is like that of water.', 'a-te' ) ),
		array( 9, __( 'It is better to leave a vessel unfilled, than to attempt to carry it when it is full.', 'a-te' ) ),
		array( 15, __( 'Let it be still, and it will gradually become clear.', 'a-te' ) ),
		array( 22, __( 'The partial becomes complete; the crooked, straight; the empty, full; the worn out, new.', 'a-te' ) ),
		array( 22, __( 'He is free from self-display, and therefore he shines.', 'a-te' ) ),
		array( 23, __( 'A violent wind does not last for a whole morning; a sudden rain does not last for the whole day.', 'a-te' ) ),
		array( 24, __( 'He who stands on his tiptoes does not stand firm.', 'a-te' ) ),
		array( 27, __( 'The skilful traveller leaves no traces of his wheels or footsteps.', 'a-te' ) ),
		array( 33, __( 'He who knows other men is discerning; he who knows himself is intelligent.', 'a-te' ) ),
		array( 33, __( 'He who overcomes others is strong; he who overcomes himself is mighty.', 'a-te' ) ),
		array( 33, __( 'He who is satisfied with his lot is rich.', 'a-te' ) ),
		array( 43, __( 'The softest thing in the world dashes against and overcomes the hardest.', 'a-te' ) ),
		array( 44, __( 'Who is content needs fear no shame.', 'a-te' ) ),
		array( 45, __( 'Constant action overcomes cold; being still overcomes heat.', 'a-te' ) ),
		array( 52, __( 'The perception of what is small is the secret of clear-sightedness.', 'a-te' ) ),
		array( 56, __( 'He who knows does not speak; he who speaks does not know.', 'a-te' ) ),
		array( 60, __( 'Governing a great state is like cooking small fish.', 'a-te' ) ),
		array( 63, __( 'Anticipate things that are difficult while they are easy.', 'a-te' ) ),
		array( 64, __( 'The tree which fills the arms grew from the tiniest sprout.', 'a-te' ) ),
		array( 64, __( 'The journey of a thousand li commenced with a single step.', 'a-te' ) ),
		array( 66, __( 'Because he does not strive, no one finds it possible to strive with him.', 'a-te' ) ),
		array( 73, __( 'The meshes of the net of Heaven are large; far apart, but letting nothing escape.', 'a-te' ) ),
		array( 76, __( 'Man at his birth is supple and weak; at his death, firm and strong.', 'a-te' ) ),
		array( 78, __( 'There is nothing in the world more soft and weak than water.', 'a-te' ) ),
		array( 81, __( 'Sincere words are not fine; fine words are not sincere.', 'a-te' ) ),
		array( 81, __( 'The more that he gives to others, the more does he have himself.', 'a-te' ) ),
	);
}

/**
 * Returns the classic Zen koans used for Today's echo.
 *
 * Traditional koans, retold in plain English for this plugin.
 * Each item is array( koan, source ).
 *
 * @return array<int, array{0:string, 1:string}>
 */
function a_te_koans() {
	return array(
		/* translators: Classic Zen koans (text, then master and collection). */
		array( __( 'Two hands clap and there is a sound. What is the sound of one hand?', 'a-te' ), __( 'Hakuin', 'a-te' ) ),
		array( __( 'What was your original face, before your parents were born?', 'a-te' ), __( 'The Gateless Gate, case 23', 'a-te' ) ),
		array( __( 'Have you eaten your rice? Then go and wash your bowl.', 'a-te' ), __( 'Zhaozhou · The Gateless Gate, case 7', 'a-te' ) ),
		array( __( 'Not the wind, not the flag: it is your mind that moves.', 'a-te' ), __( 'Huineng · The Gateless Gate, case 29', 'a-te' ) ),
		array( __( 'What is the Way? Your ordinary mind is the Way.', 'a-te' ), __( 'Nanquan · The Gateless Gate, case 19', 'a-te' ) ),
		array( __( 'Bring me your restless mind, and I will set it at rest.', 'a-te' ), __( 'Bodhidharma · The Gateless Gate, case 41', 'a-te' ) ),
		array( __( 'Every day is a good day.', 'a-te' ), __( 'Yunmen · The Blue Cliff Record, case 6', 'a-te' ) ),
		array( __( 'The ten thousand things return to the One. Where does the One return?', 'a-te' ), __( 'Zhaozhou · The Blue Cliff Record, case 45', 'a-te' ) ),
		array( __( 'You stand at the top of a hundred-foot pole. How will you take one more step?', 'a-te' ), __( 'Shishuang · The Gateless Gate, case 46', 'a-te' ) ),
		array( __( 'Why did the master come from the West? The cypress tree in the courtyard.', 'a-te' ), __( 'Zhaozhou · The Gateless Gate, case 37', 'a-te' ) ),
		array( __( 'Before awakening, chop wood and carry water. After awakening, chop wood and carry water.', 'a-te' ), __( 'Zen saying', 'a-te' ) ),
		array( __( 'Empty-handed I go, and yet the spade is in my hands.', 'a-te' ), __( 'Fu Dashi', 'a-te' ) ),
		array( __( 'Who is it that hears this sound?', 'a-te' ), __( 'Zen question', 'a-te' ) ),
		array( __( 'When you cannot say a word, what will you say?', 'a-te' ), __( 'Zen question', 'a-te' ) ),
	);
}

/**
 * Returns all the echoes for Today's echo: Tao Te Ching passages and Zen koans.
 *
 * @return array<int, array{0:string, 1:string}> Each item is array( text, source ).
 */
function a_te_daily_echoes() {
	$echoes = array();

	foreach ( a_te_tao_passages() as $passage ) {
		$echoes[] = array(
			$passage[1],
			/* translators: %d: chapter number of the Tao Te Ching. */
			sprintf( __( 'Lao Tzu · Tao Te Ching, chapter %d', 'a-te' ), (int) $passage[0] ),
		);
	}

	foreach ( a_te_koans() as $koan ) {
		$echoes[] = $koan;
	}

	return $echoes;
}

/**
 * Returns the echo of the day: one passage or koan for the whole day,
 * following the site's own calendar.
 *
 * @return array{0:string, 1:string} Text and source, or an empty array.
 */
function a_te_daily_passage() {
	$echoes = a_te_daily_echoes();

	if ( empty( $echoes ) ) {
		return array();
	}

	$echo = $echoes[ absint( crc32( wp_date( 'Y-m-d' ) ) ) % count( $echoes ) ];

	/**
	 * Filters the echo of the day.
	 *
	 * @param array $echo Array of text and source.
	 */
	return (array) apply_filters( 'a_te_daily_passage', $echo );
}

/**
 * Registers the Today's echo box on the dashboard.
 */
function a_te_add_dashboard_widget() {
	wp_add_dashboard_widget(
		'a_te_daily_echo',
		esc_html__( "Today's echo", 'a-te' ),
		'a_te_render_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'a_te_add_dashboard_widget' );

/**
 * Keeps the Today's echo box hidden until the user turns it on in Screen Options.
 *
 * @param string[]  $hidden Hidden box IDs.
 * @param WP_Screen $screen Current screen.
 * @return string[]
 */
function a_te_hide_widget_by_default( $hidden, $screen ) {
	if ( $screen instanceof WP_Screen && 'dashboard' === $screen->id ) {
		$hidden[] = 'a_te_daily_echo';
	}

	return $hidden;
}
add_filter( 'default_hidden_meta_boxes', 'a_te_hide_widget_by_default', 10, 2 );

/**
 * Prints the Today's echo box.
 */
function a_te_render_dashboard_widget() {
	$passage = a_te_daily_passage();

	if ( empty( $passage[0] ) ) {
		return;
	}

	// One colour of the rainbow for each day of the week: Monday red, Sunday violet.
	$color = (int) wp_date( 'N' ) - 1;
	?>
	<figure class="a-te-daily" data-color="<?php echo esc_attr( (string) $color ); ?>">
		<?php if ( file_exists( plugin_dir_path( __FILE__ ) . 'assets/enso-echo.png' ) ) : ?>
			<span class="a-te-enso-painted" aria-hidden="true"></span>
		<?php else : ?>
		<svg class="a-te-enso" viewBox="0 0 120 120" width="76" height="76" aria-hidden="true" focusable="false">
				<defs>
					<mask id="a-te-enso-mask" maskUnits="userSpaceOnUse" x="0" y="0" width="120" height="120">
						<path class="a-te-enso-reveal" d="M83.4 26.6 L87.5 30.5 L90.9 34.9 L93.7 39.6 L96.2 44.5 L98.4 49.5 L100.4 54.8 L101.8 60.5 L102.2 66.4 L101.4 72.3 L99.2 77.8 L95.8 82.7 L91.5 86.8 L86.9 90.2 L82.1 93.1 L77.2 95.6 L72.1 97.8 L66.9 99.5 L61.3 100.5 L55.7 100.5 L50.1 99.6 L44.7 97.9 L39.6 95.5 L34.6 92.6 L30.0 89.2 L25.8 85.0 L22.4 80.2 L20.1 74.8 L19.1 69.0 L19.2 63.2 L20.2 57.6 L21.7 52.2 L23.4 47.1 L25.2 42.0 L27.4 36.9 L30.2 31.9 L33.8 27.4 L38.3 23.7 L43.5 20.9 L49.1 19.3 L54.9 18.6" fill="none" stroke="#fff" stroke-width="18" stroke-linecap="round" stroke-linejoin="round" pathLength="100" />
					</mask>
				</defs>
				<path d="M85.9 23.0 L88.6 24.7 L91.1 26.6 L93.3 28.9 L95.2 31.4 L96.8 34.1 L98.3 36.8 L99.7 39.6 L101.0 42.4 L102.2 45.3 L103.4 48.2 L104.4 51.1 L105.4 54.2 L106.1 57.3 L106.7 60.5 L107.0 63.8 L106.9 67.1 L106.6 70.4 L105.9 73.6 L104.8 76.8 L103.3 79.7 L101.5 82.5 L99.5 85.1 L97.2 87.5 L94.8 89.6 L92.3 91.6 L89.7 93.4 L87.0 95.0 L84.3 96.5 L81.6 97.9 L78.9 99.2 L76.1 100.4 L73.3 101.5 L70.4 102.4 L67.5 103.2 L64.5 103.7 L61.5 104.0 L58.4 104.1 L55.3 103.9 L52.3 103.5 L49.3 102.8 L46.4 101.9 L43.5 100.8 L40.8 99.6 L38.0 98.2 L35.4 96.6 L32.9 94.9 L30.4 93.1 L28.0 91.1 L25.8 89.0 L23.7 86.6 L21.8 84.1 L20.2 81.4 L18.9 78.6 L17.9 75.6 L17.2 72.6 L16.8 69.5 L16.8 66.4 L17.1 63.3 L17.5 60.4 L18.2 57.4 L19.0 54.6 L19.9 51.9 L20.8 49.2 L21.8 46.5 L22.8 43.9 L23.8 41.3 L25.0 38.7 L26.2 36.1 L27.6 33.5 L29.2 31.0 L31.0 28.7 L33.1 26.5 L35.3 24.5 L37.8 22.8 L40.4 21.3 L43.2 20.2 L46.0 19.3 L49.0 18.6 L51.9 18.2 L54.9 18.1 L55.0 19.1 L52.1 19.4 L49.3 20.0 L46.5 20.7 L43.8 21.7 L41.2 23.0 L38.8 24.5 L36.6 26.3 L34.5 28.3 L32.7 30.5 L31.1 32.8 L29.8 35.3 L28.6 37.8 L27.6 40.3 L26.6 42.7 L25.8 45.2 L25.0 47.7 L24.3 50.1 L23.5 52.6 L22.8 55.1 L22.2 57.7 L21.7 60.3 L21.3 63.0 L21.2 65.7 L21.3 68.5 L21.7 71.3 L22.4 74.0 L23.4 76.6 L24.7 79.0 L26.2 81.3 L28.0 83.5 L29.9 85.4 L32.0 87.2 L34.2 88.8 L36.4 90.3 L38.8 91.7 L41.1 92.9 L43.5 94.0 L45.9 94.9 L48.4 95.7 L50.9 96.4 L53.5 96.8 L56.1 97.1 L58.7 97.1 L61.2 96.9 L63.8 96.5 L66.2 95.9 L68.6 95.1 L71.0 94.2 L73.3 93.2 L75.5 92.1 L77.7 90.9 L79.8 89.7 L82.0 88.5 L84.1 87.1 L86.2 85.6 L88.2 84.0 L90.2 82.3 L92.0 80.4 L93.6 78.2 L95.0 76.0 L96.1 73.5 L96.9 71.0 L97.3 68.3 L97.5 65.7 L97.3 63.0 L96.8 60.4 L96.2 57.9 L95.4 55.5 L94.4 53.1 L93.4 50.9 L92.4 48.7 L91.3 46.6 L90.2 44.5 L89.1 42.4 L87.9 40.4 L86.6 38.4 L85.3 36.4 L83.9 34.3 L82.5 32.2 L80.9 30.1 A4.3 4.3 0 0 1 85.9 23.0 Z" fill="currentColor" mask="url(#a-te-enso-mask)" />
			</svg>
		<?php endif; ?>
		<blockquote class="a-te-daily-text" dir="auto"><?php echo esc_html( $passage[0] ); ?></blockquote>
		<?php if ( ! empty( $passage[1] ) ) : ?>
			<figcaption class="a-te-daily-sign">&mdash; <?php echo esc_html( $passage[1] ); ?></figcaption>
		<?php endif; ?>
	</figure>
	<?php
}
