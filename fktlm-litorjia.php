<?php
/**
 * Plugin Name:       FKTLM Litorjia — Alahady Maraina & Ritoaly
 * Plugin URI:        https://flm-foibe.mg/
 * Description:       Mampiseho ny votoaty ara-litorjia roa (Alahady Maraina sy Ritoaly) ao
 *                     anaty plugin tokana, miaraka amin'ny shortcode [fktlm_litorjia] izay
 *                     manana onglet eo ambony hifindrana amin'ny tsirairay.
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.2
 * Author:            Yves
 * Text Domain:        fktlm-litorjia
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Tsy azo idirana mivantana.
}

define( 'AMG_VERSION', '1.0.0' );
define( 'AMG_PLUGIN_FILE', __FILE__ );
define( 'AMG_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMG_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once AMG_PLUGIN_DIR . 'includes/content-alahady-maraina.php';
require_once AMG_PLUGIN_DIR . 'includes/content-ritoaly.php';

/**
 * Mampiditra ny CSS sy ny JS. Ampidirina ihany raha misy ny shortcode
 * iray amin'ireto telo ireto ao anaty pejy, mba tsy hanelingelina ny
 * lahatahatra hafa.
 */
function fktlm_maybe_enqueue_assets() {
	global $post;

	$shortcodes    = array( 'fktlm_litorjia', 'alahady_maraina', 'ritoaly', 'fktlm_miredo_partition' );
	$has_shortcode = false;

	if ( is_a( $post, 'WP_Post' ) ) {
		foreach ( $shortcodes as $sc ) {
			if ( has_shortcode( $post->post_content, $sc ) ) {
				$has_shortcode = true;
				break;
			}
		}
	}

	$force_load = apply_filters( 'fktlm_force_load_assets', false );

	if ( ! $has_shortcode && ! $force_load ) {
		return;
	}

	// Shell (switcher d'onglets amin'ny ambony, token navy/or iombonana).
	wp_enqueue_style( 'fktlm-shell', AMG_PLUGIN_URL . 'assets/css/shell.css', array(), AMG_VERSION );

	// Modiule Alahady Maraina.
	wp_enqueue_style( 'fktlm-alahady-maraina', AMG_PLUGIN_URL . 'assets/css/alahady-maraina.css', array( 'fktlm-shell' ), AMG_VERSION );
	wp_enqueue_script( 'fktlm-alahady-maraina', AMG_PLUGIN_URL . 'assets/js/alahady-maraina.js', array(), AMG_VERSION, true );

	// Module Ritoaly.
	wp_enqueue_style( 'fktlm-ritoaly', AMG_PLUGIN_URL . 'assets/css/ritoaly.css', array( 'fktlm-shell' ), AMG_VERSION );
	wp_enqueue_script( 'fktlm-ritoaly', AMG_PLUGIN_URL . 'assets/js/ritoaly.js', array(), AMG_VERSION, true );

	// Visualiseur MireDo : modules ES locaux, sans CDN ni service externe.
	wp_enqueue_style( 'fktlm-miredo-viewer', AMG_PLUGIN_URL . 'assets/miredo/viewer.css', array(), AMG_VERSION );
	wp_enqueue_script( 'fktlm-miredo-viewer', AMG_PLUGIN_URL . 'assets/miredo/viewer-init.js', array(), AMG_VERSION, true );

	// Switcher d'onglets (fonctionne na misy module iray na roa).
	wp_enqueue_script( 'fktlm-shell', AMG_PLUGIN_URL . 'assets/js/shell.js', array(), AMG_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fktlm_maybe_enqueue_assets' );

/**
 * Charge le point d'entrée MireDo comme module ES afin de conserver ses
 * imports locaux relatifs (viewer, modèle, notation, chronologie et audio).
 * Le filtre est compatible avec les versions WordPress prises en charge.
 */
function fktlm_miredo_module_script_tag( $tag, $handle, $src ) {
	if ( 'fktlm-miredo-viewer' !== $handle ) {
		return $tag;
	}

	return '<script type="module" src="' . esc_url( $src ) . '" id="fktlm-miredo-viewer-js"></script>';
}
add_filter( 'script_loader_tag', 'fktlm_miredo_module_script_tag', 10, 3 );

/**
 * [fktlm_miredo_partition file="ry"]
 *
 * Première intégration de test : le fichier est choisi dans une liste
 * explicite, jamais depuis un chemin fourni librement par l'utilisateur.
 */
function fktlm_render_miredo_partition_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'file' => 'ry' ),
		$atts,
		'fktlm_miredo_partition'
	);

	$partitions = array(
		'ry' => array(
			'path'  => 'assets/partitions/Ry.json',
			'label' => 'Partition Ry Andriamanitra Tompo',
		),
	);

	$key = sanitize_key( $atts['file'] );
	if ( ! isset( $partitions[ $key ] ) ) {
		return '<p class="fktlm-miredo-error">Partition MireDo non reconnue.</p>';
	}

	$file_path = AMG_PLUGIN_DIR . $partitions[ $key ]['path'];
	if ( ! is_readable( $file_path ) ) {
		return '<p class="fktlm-miredo-error">Le fichier de partition MireDo est introuvable.</p>';
	}

	$source_url = AMG_PLUGIN_URL . $partitions[ $key ]['path'];
	static $instance = 0;
	++$instance;

	return '<div class="amg-table-wrap fktlm-miredo-partition-wrap">'
		. '<div class="fktlm-miredo-mount" id="fktlm-miredo-' . esc_attr( $instance ) . '"'
		. ' data-fktlm-miredo-partition="true"'
		. ' data-mrd-source="' . esc_url( $source_url ) . '"'
		. ' role="region" aria-label="' . esc_attr( $partitions[ $key ]['label'] ) . '"></div>'
		. '</div>';
}
add_shortcode( 'fktlm_miredo_partition', 'fktlm_render_miredo_partition_shortcode' );

/**
 * [fktlm_litorjia]
 * Mamoaka ny bokin-draharaha roa (Alahady Maraina + Ritoaly) miaraka
 * amin'ny onglet eo ambony hifindrana.
 *
 * Safidy:
 *   default = "alahady" | "ritoaly"   (fizarana miseho voalohany, default: "alahady")
 */
function fktlm_render_combined_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'default' => 'alahady',
		),
		$atts,
		'fktlm_litorjia'
	);

	$default_module = in_array( $atts['default'], array( 'alahady', 'ritoaly' ), true ) ? $atts['default'] : 'alahady';

	ob_start();
	?>
	<div class="fktlm-wrap">

		<div class="fktlm-module-nav" role="tablist" aria-label="Fizarana ara-litorjia">
			<button type="button"
				class="fktlm-module-btn<?php echo 'alahady' === $default_module ? ' fktlm-active' : ''; ?>"
				data-fktlm-module="alahady" role="tab"
				aria-selected="<?php echo 'alahady' === $default_module ? 'true' : 'false'; ?>">
				Alahady Maraina
			</button>
			<button type="button"
				class="fktlm-module-btn<?php echo 'ritoaly' === $default_module ? ' fktlm-active' : ''; ?>"
				data-fktlm-module="ritoaly" role="tab"
				aria-selected="<?php echo 'ritoaly' === $default_module ? 'true' : 'false'; ?>">
				Ritoaly
			</button>
		</div>

		<div class="fktlm-module-panel<?php echo 'alahady' === $default_module ? ' fktlm-active' : ''; ?>" data-fktlm-module="alahady">
			<?php echo fktlm_render_alahady_module(); // phpcs:ignore ?>
		</div>

		<div class="fktlm-module-panel<?php echo 'ritoaly' === $default_module ? ' fktlm-active' : ''; ?>" data-fktlm-module="ritoaly">
			<?php echo fktlm_render_ritoaly_module(); // phpcs:ignore ?>
		</div>

	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fktlm_litorjia', 'fktlm_render_combined_shortcode' );

/**
 * [alahady_maraina] — mamoaka ny Alahady Maraina irery, tsy misy
 * ny switcher ambony (azo ampiasaina amin'ny pejy manokana).
 */
function fktlm_render_alahady_shortcode_standalone( $atts ) {
	return '<div class="fktlm-wrap fktlm-standalone">' . fktlm_render_alahady_module() . '</div>';
}
add_shortcode( 'alahady_maraina', 'fktlm_render_alahady_shortcode_standalone' );

/**
 * [ritoaly] — mamoaka ny Ritoaly irery, tsy misy ny switcher ambony.
 */
function fktlm_render_ritoaly_shortcode_standalone( $atts ) {
	return '<div class="fktlm-wrap fktlm-standalone">' . fktlm_render_ritoaly_module() . '</div>';
}
add_shortcode( 'ritoaly', 'fktlm_render_ritoaly_shortcode_standalone' );

/**
 * Famoahana ny HTML ho an'ny Alahady Maraina (fizarana 1 ka hatramin'ny 20).
 */
function fktlm_render_alahady_module() {
	$sections = fktlm_get_alahady_sections();

	ob_start();
	?>
	<div class="amg-app">

		<button type="button" class="amg-menu-toggle" aria-label="Sokafy ny tovana">&#9776;</button>

		<nav class="amg-sidebar">
			<div class="amg-brand">
				<div class="amg-cross" aria-hidden="true"></div>
				<div class="amg-eyebrow">Fiangonana Loterana Malagasy</div>
				<h1>Alahady Maraina</h1>
				<p>Fanompoam-Pivavahana ara-Litorjia</p>
			</div>
			<div class="amg-nav-list">
				<?php foreach ( $sections as $s ) : ?>
					<div class="amg-nav-item" data-amg-target="amg-s<?php echo esc_attr( $s['number'] ); ?>">
						<span class="amg-nav-num"><?php echo esc_html( $s['number'] ); ?></span>
						<span class="amg-nav-label"><?php echo esc_html( $s['title'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="amg-sidebar-actions">
				<button type="button" class="amg-btn" onclick="window.print()">🖶 Pirinty</button>
				<button type="button" class="amg-btn" data-amg-reset-tabs>↺ Voalohany</button>
			</div>
		</nav>

		<main class="amg-content">
			<div class="amg-page">
				<?php foreach ( $sections as $s ) : ?>
					<section class="amg-section-page" id="amg-s<?php echo esc_attr( $s['number'] ); ?>" data-amg-page="amg-s<?php echo esc_attr( $s['number'] ); ?>">
						<div class="amg-page-hero">
							<div class="amg-cross" aria-hidden="true"></div>
							<div class="amg-crumbs">Alahady Maraina</div>
							<div class="amg-doc-title"><?php echo esc_html( $s['title'] ); ?></div>
							<span class="amg-doc-id">Fizarana <?php echo esc_html( $s['number'] ); ?> / <?php echo count( $sections ); ?></span>
						</div>
						<div class="amg-section">
							<div class="amg-section-content">
								<?php echo do_shortcode( $s['content'] ); // phpcs:ignore -- HTML de confiance et shortcodes internes du plugin ?>
							</div>
						</div>
					</section>
				<?php endforeach; ?>
			</div>
		</main>

	</div>
	<?php
	return ob_get_clean();
}
