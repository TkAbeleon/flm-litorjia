<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Module "Ritoaly" — visionneuse arborescente (RITOALY.sections + litorjia)
 * portée depuis le fichier ritoaly.html d'origine. L'arbre, la recherche,
 * le zoom de texte et le rendu des pages sont construits côté client par
 * assets/js/ritoaly.js à partir du JSON embarqué ci-dessous ; ce fichier
 * PHP ne fait que lire includes/data-ritoaly.json et imprimer le gabarit.
 */
function fktlm_render_ritoaly_module() {

	$json_path = AMG_PLUGIN_DIR . 'includes/data-ritoaly.json';

	if ( ! file_exists( $json_path ) ) {
		ob_start();
		?>
		<div class="rty-wrap">
			<div class="rty-placeholder">
				<div class="amg-cross" aria-hidden="true"></div>
				<h3>Ritoaly</h3>
				<p>
					Tsy hita ny rakitra includes/data-ritoaly.json. Alefaso amin&rsquo;i Yves
					ilay rakitra tany am-boalohany mba hampidirina eto izy.
				</p>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	$json_raw = file_get_contents( $json_path ); // phpcs:ignore

	// Sécurité : on revalide que c'est bien du JSON avant de l'imprimer tel quel.
	$decoded = json_decode( $json_raw );
	if ( null === $decoded ) {
		return '<div class="rty-wrap"><div class="rty-placeholder"><p>Rakitra data-ritoaly.json simba (JSON tsy mety).</p></div></div>';
	}

	// Ré-encodage sûr pour impression dans un <script type="application/json">.
	$json_safe = wp_json_encode( $decoded );
	$json_safe = str_replace( '</script', '<\/script', $json_safe ); // phpcs:ignore -- anti-XSS si jamais "</script" apparaît dans un texte

	$uid = 'rty-' . substr( md5( wp_rand() . microtime() ), 0, 8 );

	ob_start();
	?>
	<div class="rty-app" id="<?php echo esc_attr( $uid ); ?>">

		<button type="button" class="rty-menu-toggle" aria-label="Sokafy ny tovana">&#9776;</button>
		<div class="rty-text-size-ctrl">
			<button type="button" class="rty-decrease" aria-label="Hakelezo ny soratra" title="Hakelezo ny soratra">&minus;</button>
			<button type="button" class="rty-increase" aria-label="Halehibiazo ny soratra" title="Halehibiazo ny soratra">&plus;</button>
		</div>

		<nav class="rty-sidebar">
			<div class="rty-brand">
				<div class="amg-cross" aria-hidden="true"></div>
				<div class="rty-eyebrow">Fiangonana Loterana Malagasy</div>
				<h1>RITOALY</h1>
				<p>Fitandreman&rsquo;ny Fiangonana &mdash; FKTLM</p>
			</div>
			<div class="rty-search-wrap">
				<input type="text" class="rty-search-box" placeholder="Karohy ny ritoaly&hellip;">
			</div>
			<div class="rty-tree"></div>
		</nav>

		<main class="rty-content">
			<div class="rty-page">
				<div class="rty-welcome">
					<div class="rty-page-hero">
						<div class="amg-cross" aria-hidden="true"></div>
						<div class="rty-eyebrow">Fiangonana Loterana Malagasy</div>
						<h2>Bokin&rsquo;ny Ritoaly</h2>
						<h3>Fitandreman&rsquo;ny Fiangonana &mdash; FKTLM</h3>
					</div>
					<div class="rty-section">
						<p>Ity no fitehirizana ny fombam-pivavahana sy ny ritoaly ampiasain&rsquo;ny FKTLM &mdash; batisa, konfirmasiona, fanambadiana, fanokanana mpiasa, fandevenana ary ny litorjian&rsquo;ny andro lehibe.</p>
						<p>Safidio ao amin&rsquo;ny tovana eo an-kavia ny ritoaly tianao hovakina.</p>
						<div class="rty-hint">&larr; Sokafy ny lohateny iray hahitanao ny ritoaly ao anatiny</div>
					</div>
				</div>
			</div>
		</main>

		<script type="application/json" class="rty-data"><?php echo $json_safe; // phpcs:ignore ?></script>
	</div>
	<?php
	return ob_get_clean();
}
