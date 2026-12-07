<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Famoahana ny tahirin-kevitra (sections) rehetra amin'ny Fanompoam-pivavahana
 * "Alahady Maraina". Ny isa ampiasaina eto dia mifanaraka amin'ny
 * nomerao ao amin'ny boky niaingana (1 -> 20, tsy misy banga), araka
 * ny sary mazava indrindra nalaina tamin'ny boky.
 *
 * Azonao ovaina mivantana eto ny lahatsoratra raha misy tsy mety na
 * raha mbola tsy feno ny fizarana ("Mbola tsy voafaritra").
 */
function fktlm_get_alahady_sections() {

	$sections = array();

	/* ============================= 1. FIANTSOANA ============================= */
	$sections[] = array(
		'number'  => 1,
		'title'   => 'Fiantsoana',
		'content' => '
			<div class="amg-dialogue">
				<span class="amg-speaker amg-pastora">Pastora</span>
				<span class="amg-line">Amin&rsquo;ny Anaran&rsquo;Andriamanitra Ray sy ny Zanaka ary ny Fanahy Masina.</span>
			</div>

			<p class="amg-rubric">Aoka hivavaka isika rehetra.</p>

			<p>Ry Andriamanitra Ray sy Zanaka ary Fanahy Masina &ocirc;, Izay Mpamorona sy Mpanavotra
			ary Mpanamasina anay! Mivory eto anatrehanao izahay, amin&rsquo;ity tranonao ity
			(<em>na amin&rsquo;ity toerana ity</em>) mba hihaino izay holazainao aminay. Andriamanitra
			&ocirc;, mangataka Aminao amin&rsquo;ny alalan&rsquo;i Jesosy Kristy izahay, mba hosokafan&rsquo;ny
			Fanahy Masina ny fonay, mba hiasan&rsquo;ny Teninao ao am-ponay hahatonga anay hibebaka
			noho ny ota nataonay, ka mba hinoanay an&rsquo;i Jesosy, na amin&rsquo;ny fiainana na amin&rsquo;ny
			fahafatesana, ary hitomboanay hihatsara isan&rsquo;andro isan&rsquo;andro amin&rsquo;ny fitondrantena
			masina. Hohenoinao anie izany, ry Andriamanitra &ocirc;, sy hotanterahinao amin&rsquo;ny
			alalan&rsquo;i Jesosy Kristy. Amena.</p>

			<p class="amg-rubric">Mamonjy ny fipetrahany ny rehetra rehefa vita ny vavaka. Ny Pastora
			manao raharahan&rsquo;alitara mitsangana manatrika ny alitara. Vohaina ny varavaran&rsquo;ny
			Trano Fiangonana.</p>
		',
	);

	/* ============================= 2. HIRA ============================= */
	$sections[] = array(
		'number'  => 2,
		'title'   => 'Hira',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra &mdash; safidio ny hira ho eken&rsquo;ny fotoana.</p>',
	);

	/* ===== 3. FIAIKEM-PAHOTANA SY FANAMBARANA FAMELAN-KELOKA ===== */
	$sections[] = array(
		'number'  => 3,
		'title'   => 'Fiaikem-pahotana sy Fanambarana Famelan-keloka',
		'content' => '
			<p class="amg-rubric">(Mihodikavanana mandrakariva ny Pastora rehefa mitodika hanatrika ny
			Fiangonana, ary mihodikavia rehefa hanatrika ny alitara, afa-tsy rehefa handohalika: ny
			ila havia misy ny fo izany no atao manakaiky ny alitara mandrakariva rehefa mihodina.)</p>

			<p><strong class="amg-who">Ny Pastora mitodika amin&rsquo;ny Fiangonana ka manao hoe:</strong></p>
			<p>Ry Fiangonana malala,</p>

			<div class="amg-tab-group" data-default="A1">
				<div class="amg-tab-nav" role="tablist">
					<button type="button" class="amg-tab-btn" data-tab="A1">a)</button>
					<button type="button" class="amg-tab-btn" data-tab="B1">b)</button>
				</div>
				<div class="amg-tab-panel" data-tab="A1">
					<p>a) &laquo; Izay manafina ny fahotany, tsy hambinina; fa izay mitsotra ka mahafoy
					azy no hahazo famindram-po &raquo; (Ohab. 28:13).</p>
				</div>
				<div class="amg-tab-panel" data-tab="B1">
					<p>b) &laquo; Avia ary hifandahatra isika, hoy Jehovah: Na dia tahaka ny jaky aza ny
					fahotanareo, dia ho fotsy tahaka ny orampanala, na dia mangatrakatraka tahaka ny sily
					aza, dia ho tahaka ny volon&rsquo;ondry fotsy &raquo; (Isa. 1:18).</p>
				</div>
			</div>

			<div class="amg-ornament"><span>&#10013;</span></div>

			<p class="amg-rubric">Manohy miteny ny Pastora hoe:</p>
			<p>&laquo; Raha miaiky ny fahotantsika isika, dia mahatoky sy marina Andriamanitra ka mamela
			ny fahotantsika sy manadio antsika ho afaka amin&rsquo;ny tsy fahamarinana rehetra &raquo;
			(1 Jao. 1:9).</p>
			<p>Noho izany &agrave;ry dia aoka hanetry tena sy hifona amin&rsquo;Andriamanitra isika noho ny
			fahotantsika.</p>

			<p class="amg-rubric">Mitodika amin&rsquo;ny Alitara ny Pastora manao ny raharahan&rsquo;alitara,
			dia mandohalika ka mifona hoe:</p>

			<p>Ry Andriamanitra Tsitoha, Mpamorona sy Mpanavotra anay &ocirc;! Masina Ianao ka
			mankahala ny ratsy rehetra. Indreto izahay mpanota mahantra, manetry tena sy miaiky ny
			fahadisoanay sy ny helokay rehetra eto anatrehanao. Nandova ota sy heloka izahay, sady
			nanota taminao tamin&rsquo;ny hevitra sy ny teny ary ny asa, ka tokony ho very sy hohelohina
			mandrakizay. Nefa noho ny fahasoavanao sy ny famindramponao lehibe sy mahagaga, dia
			mifona Aminao amin&rsquo;ny anaran&rsquo;i Jesosy Kristy izahay.</p>

			<div class="amg-ornament"><span>&#10013;</span></div>

			<p class="amg-rubric">Pastora sy ny Fiangonana miaraka mivavaka hoe:</p>
			<p>Ry Andriamanitra Ray be famindrampo &ocirc;! Izay nanolotra ny Zanakao Lahy Tokana ho
			faty hisolo anay, mamindr&agrave; fo aminay, ary noho ny anarany dia mamel&agrave; ny fahotanay
			rehetra, ary ampitomboy amin&rsquo;ny alalan&rsquo;ny Fanahinao Masina ny fahalalanay marina
			Anao sy ny sitraponao, ary ny fanovana marina ny Teninao, mba ho tonga amin&rsquo;ny
			fahasambarana mandrakizay izahay, noho ny fahasoavanao, amin&rsquo;ny alalan&rsquo;i Jesosy
			Kristy Tomponay. <em>Amena.</em></p>

			<p class="amg-rubric">Ny Fiangonana mivavaka an-kira hoe:</p>
			<div class="amg-table-wrap">
			<table class="amg-notation">
				<caption>Do dia E&#9837; &nbsp; 4/4</caption>
				<tbody>
					<tr class="amg-notes">
						<td>d.d</td><td>d : d</td><td>r : r.r</td><td>r : r</td><td>d : d.d</td><td>r : r.r</td><td>m&#770;</td><td>m.m</td><td>m : r</td><td>r : di</td><td>r : &ndash;</td><td>&ndash;</td>
					</tr>
					<tr class="amg-notes">
						<td>l,.l,</td><td>s, : s,</td><td>t, : t,.t,</td><td>t, : t,</td><td>l, : l,.l,</td><td>l, : l,.l,</td><td>t,</td><td>si,.l,</td><td>d : l,.ta,</td><td>l, : l,</td><td>l, : &ndash;</td><td>&ndash;</td>
					</tr>
					<tr class="amg-notes">
						<td>f.f</td><td>s : m</td><td>s : s.s</td><td>s : f</td><td>m : m.m</td><td>f : l.l</td><td>si</td><td>m.m</td><td>m : f</td><td>m : m</td><td>f : &ndash;</td><td>&ndash;</td>
					</tr>
					<tr class="amg-notes">
						<td>f.f</td><td>m : d</td><td>s, : s,.s,</td><td>s, : s,</td><td>l, : l,.s,</td><td>f, : f.f</td><td>m</td><td>m.d</td><td>l, : f,.s,</td><td>l, : l,</td><td>r : &ndash;</td><td>&ndash;</td>
					</tr>
				</tbody>
			</table>
			</div>

			<div class="amg-dialogue">
				<span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span>
				<span class="amg-line amg-sung">Ry Andri-a-ma-nitra Tompo Ray ao an-da-nitra &ocirc;! Mamindr&agrave; fo a-mi-nay!<br>
				Ry Jeso-sy Tompo Mpamonjy i-zao tonto-lo i-zao! Mamindr&agrave; fo a-mi-nay!<br>
				Ry Fana-hy Ma-sina To-mpo-nay mpampionona &ocirc;! Mamindr&agrave; fo a-mi-nay!</span>
			</div>

			<div class="amg-ornament"><span>&#10013;</span></div>

			<p class="amg-rubric">Mitsangana ny Pastora ary mitodika amin&rsquo;ny Fiangonana ka manao hoe:</p>

			<div class="amg-tab-group" data-default="A2">
				<div class="amg-tab-nav" role="tablist">
					<button type="button" class="amg-tab-btn" data-tab="A2">a)</button>
					<button type="button" class="amg-tab-btn" data-tab="B2">b)</button>
					<button type="button" class="amg-tab-btn" data-tab="D2">d)</button>
				</div>
				<div class="amg-tab-panel" data-tab="A2">
					<p>a) Misaotra ny Ray, Izay nampahamendrika antsika hanana anjara amin&rsquo;ny
					lovan&rsquo;ny olona masina eo amin&rsquo;ny mazava, sady nahafaka antsika tamin&rsquo;ny
					fahefan&rsquo;ny maizina ka namindra antsika ho amin&rsquo;ny fanjakan&rsquo;ny Zanany
					malalany, Izay ananantsika fanavotana, dia ny famelana ny helotsika. (Kol. 1:12-14)</p>
				</div>
				<div class="amg-tab-panel" data-tab="B2">
					<p>b) Izaho efa handevona ny fahadisoanao tahaka ny fandevona zavona, ary ny
					fahotanao tahaka ny rahona; koa miverena Amiko, fa efa nanavotra anao Aho.
					(Isa. 44:22)</p>
				</div>
				<div class="amg-tab-panel" data-tab="D2">
					<p>d) Matokia anaka, voavela ny helokao (Mat. 9:2). Fa toy izao no nitiavan&rsquo;
					Andriamanitra izao tontolo izao: nomeny ny Zananilahy Tokana, mba tsy ho very izay
					rehetra mino Azy fa hanana fiainana mandrakizay (Jao. 3:16). Minoa an&rsquo;i Jesosy
					Tompo, dia hovonjena ianao sy ny ankohonanao (Asa. 16:31).</p>
				</div>
			</div>

			<div class="amg-dialogue">
				<span class="amg-speaker amg-fiangonana">Fiangonana</span>
				<span class="amg-line"><em>A &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; men!</em></span>
			</div>
		',
	);

	/* ============================= 4. FANKALAZANA (Gloria) ============================= */
	$sections[] = array(
		'number'  => 4,
		'title'   => 'Fankalazana (Gloria)',
		'content' => '
			<p class="amg-rubric">Ny Pastora mihira hoe:</p>
			<div class="amg-table-wrap">
			<table class="amg-notation">
				<caption>Do dia A&#9837; &nbsp; 4/4</caption>
				<tbody>
					<tr class="amg-notes">
						<td>s,.s, : s,</td><td>s,.s, : l,.l,</td><td>t,.t,.t, : d</td><td>d.d : d</td><td>&ndash;.d : m</td><td>m.m:m.m</td><td>r : &ndash;.d</td><td>d : &ndash;</td>
					</tr>
					<tr class="amg-lyrics">
						<td colspan="8">Voni-na-hitra any amin&rsquo;ny a-vo i-ndri-ndrahoan&rsquo;Andri-a-ma-ni-tra!</td>
					</tr>
				</tbody>
			</table>
			</div>

			<p class="amg-rubric">Ny Fiangonana mihira hoe:</p>
			<p class="amg-sung">Ary Fiadanana ho ety ambonin&rsquo;ny tany, amin&rsquo;ny olona ankasitrahany.</p>
		',
	);

	/* ============================= 5. VAVAKA ============================= */
	$sections[] = array(
		'number'  => 5,
		'title'   => 'Vavaka',
		'content' => '
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Ho aminareo anie ny Tompo!</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Ary ho amin&rsquo;ny fanahinao.</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Aoka hivavaka isika rehetra!</span></div>
		',
	);

	/* ============================= 6. LEKSIONA SY EPISTILY ============================= */
	$sections[] = array(
		'number'  => 6,
		'title'   => 'Leksiona sy Epistily',
		'content' => '
			<p>Aoka ho rentsika ny tenin&rsquo;Andriamanitra ao amin&rsquo;ny &hellip;.</p>
			<p>&hellip;. Toy izao ny fivaky ny teny amin&rsquo;ny anaran&rsquo;i Jesosy.</p>
		',
	);

	/* ============================= 7. HIRA FFPM ============================= */
	$sections[] = array(
		'number'  => 7,
		'title'   => 'Hira FFPM',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra &mdash; safidio ny hira ho eken&rsquo;ny fotoana.</p>',
	);

	/* ============================= 8. FILAZANTSARA ============================= */
	$sections[] = array(
		'number'  => 8,
		'title'   => 'Filazantsara',
		'content' => '
			<p>Aoka ho rentsika ny tenin&rsquo;Andriamanitra ao amin&rsquo;ny &hellip;.</p>
			<p>&hellip;. Toy izao ny fivaky ny teny amin&rsquo;ny anaran&rsquo;i Jesosy.</p>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Isaorana anie ny Tompo noho ny Filazantsara.</span></div>
		',
	);

	/* ============================= 9. FANEKEM-PINOANA ============================= */
	$sections[] = array(
		'number'  => 9,
		'title'   => 'Fanekem-pinoana',
		'content' => '
			<div class="amg-dialogue">
				<span class="amg-speaker amg-pastora">Pastora</span>
				<span class="amg-line">Aoka isika hanambara ny finoana izay iombonantsika amin&rsquo;ny Fiangonana
				Kristiana rehetra manerana izao tontolo izao. Araka ny Fanekem-pinoana:</span>
			</div>

			<div class="amg-tab-group" data-default="Apostolika">
				<div class="amg-tab-nav" role="tablist">
					<button type="button" class="amg-tab-btn" data-tab="Apostolika">Fanekem-pinoana Apostolika</button>
					<button type="button" class="amg-tab-btn" data-tab="Nisena">Fanekem-pinoana Nisena</button>
				</div>
				<div class="amg-tab-panel" data-tab="Apostolika">
					<p>Mino an&rsquo;Andriamanitra Ray Tsitoha, Mpanao ny lanitra sy ny tany aho. Ary mino
					an&rsquo;i Jesosy Kristy Zananilahy Tokana Tompontsika, izay notorontoronina tamin&rsquo;ny
					Fanahy Masina, naterak&rsquo;i Maria Virjiny, nijaly raha nanapaka i Pontio Pilato,
					nohomboana tamin&rsquo;ny hazo fijaliana, maty ka nalevina, nidina tany amin&rsquo;ny
					fiainan-tsy hita, nitsangana tamin&rsquo;ny maty tamin&rsquo;ny andro fahatelo, niakatra ho
					any an-danitra, mipetraka eo an-kavanan&rsquo;Andriamanitra Ray Tsitoha, avy any no
					hiaviany hitsara ny velona sy ny maty. Mino ny Fanahy Masina aho, ny Fiangonana
					Masina manerana izao tontolo izao, ny fiombonan&rsquo;ny olona masina, ny famelan-keloka,
					ny fitsanganan&rsquo;ny tena amin&rsquo;ny maty ary ny fiainana mandrakizay. Amen.</p>
				</div>
				<div class="amg-tab-panel" data-tab="Nisena">
					<p>Izaho mino an&rsquo;Andriamanitra Tokana, Ray tsitoha, Mpanao ny lanitra sy ny tany ary
					ny zavatra rehetra, na ny hita na ny tsy hita.</p>
					<p>Izaho mino an&rsquo;i Jesosy Kristy Tompo Tokana, Zanak&rsquo;Andriamanitra Lahitokana;
					nateraky ny Ray talohan&rsquo;ny fotoana rehetra; Andriamanitra avy amin&rsquo;Andriamanitra;
					fahazavana avy amin&rsquo;ny fahazavana, Andriamanitra marina avy amin&rsquo;Andriamanitra
					marina; nateraka fa tsy noharina; miray Sobstansa (izay maha-Izy Azy) amin&rsquo;ny Ray;
					amin&rsquo;ny alalany no nahariana ny zavatra rehetra. Noho isika olombelona sy ny
					famonjena antsika no nidinany avy any an-danitra, ary tonga nofo notorontoronin&rsquo;ny
					Fanahy Masina tao an-kibon&rsquo;i Maria virijina ka natao olombelona; nohomboana
					tamin&rsquo;ny hazo fijaliana koa hisolo antsika fony nanapaka Pontio Pilato; nijaly ary
					nalevina; ary nitsangana indray tamin&rsquo;ny andro fahatelo araka ny Soratra Masina;
					niakatra ho any an-danitra; mipetraka eo ankavanan&rsquo;ny Ray, ary ho avy indray
					amim-boninahitra hitsara ny velona sy ny maty, ary tsy hanam-pahataperana ny
					fanjakany.</p>
					<p>Izaho mino ny Fanahy Masina, Izay Tompo sady Mpamelona; Izay avy amin&rsquo;ny Ray sy
					ny Zanaka; Izay itsaohana sy omem-boninahitra miaraka amin&rsquo;ny Ray sy ny Zanaka;
					Izay niteny tamin&rsquo;ny alalan&rsquo;ny mpaminany; sady mino koa ny Fiangonana tokana,
					masina, apostolika, manerana izao tontolo izao. Izaho manaiky ny batisa iray ho
					famelan-keloka, ary miandry ny fitsanganan&rsquo;ny maty sy ny fiainana mandrakizay.
					Amen.</p>
				</div>
			</div>
		',
	);

	/* ============================= 10. HIRA MIALOHA NY TORITENY ============================= */
	$sections[] = array(
		'number'  => 10,
		'title'   => 'Hira mialoha ny Toriteny',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra.</p>',
	);

	/* ============================= 11. TORITENY ============================= */
	$sections[] = array(
		'number'  => 11,
		'title'   => 'Toriteny',
		'content' => '
			<ol class="amg-order-list">
				<li>Mivavaka.</li>
				<li>Toy izao ny fivaky ny teny amin&rsquo;ny anaran&rsquo;i Jesosy.</li>
				<li>Ry Ray masina &ocirc;! Manamasina anay amin&rsquo;ny fahamarinana, ny teninao no
				fahamarinana (Jaona 17:7). Amen.</li>
				<li>Ry Fiangonana Malala! Ho aminareo anie ny fahasoavana sy ny Fiadanana avy
				amin&rsquo;Andriamanitra Rayintsika sy Jesosy Kristy Tompo (Efes. 1:2). Amen.</li>
				<li>Voninahitra anie ho an&rsquo;Andriamanitra Ray sy Zanaka ary Fanahy Masina, Izay
				hatramin&rsquo;ny taloha indrindra ka ho mandrakizay.</li>
				<li>Raiso ny fitahiana!</li>
				<li>Ho aminareo anie ny fahasoavan&rsquo;i Jesosy Kristy Tompo sy ny fitiavan&rsquo;Andriamanitra
				Ray ary ny firaisana amin&rsquo;ny Fanahy Masina (2 Kor. 13:14). Amena!</li>
			</ol>
		',
	);

	/* ============================= 12. HIRA MANARAKA NY TORITENY ============================= */
	$sections[] = array(
		'number'  => 12,
		'title'   => 'Hira manaraka ny Toriteny',
		'content' => '<p>Azo atao na Hira FFPM na Antokom-pihira.</p>',
	);

	/* ============================= 13. VAVAKA MANARAKA NY TORITENY ============================= */
	$sections[] = array(
		'number'  => 13,
		'title'   => 'Vavaka manaraka ny Toriteny',
		'content' => '
			<div class="amg-tab-group" data-default="VavakaA">
				<div class="amg-tab-nav" role="tablist">
					<button type="button" class="amg-tab-btn" data-tab="VavakaA">Vavaka A</button>
					<button type="button" class="amg-tab-btn" data-tab="VavakaB">Vavaka B</button>
					<button type="button" class="amg-tab-btn" data-tab="VavakaD">Vavaka D</button>
				</div>

				<div class="amg-tab-panel" data-tab="VavakaA">
					<p>Ry Andriamanitra Tsitoha sady Ray mandrakizay! Midera sy mankalaza ny Anaranao
					masina izahay fa tsara Ianao ary ny famindram-ponao maharitra mandrakizay. Ianao no
					efa nahary anay sady manohana anay. Ianao no efa nanavotra anay sady manamasina
					anay. Hoderaina mandrakizay anie Ianao!</p>
					<p>Ry Andriamanitra &ocirc;! Jereo amin&rsquo;ny fahasoavanao ny Fiangonana kristiana.
					Ampikambano sy hatanjaho izy. Fohazy izay matory fanahy, ampivereno izay efa niala,
					ampidiro amin&rsquo;ny Fiangonanao ny jentilisa sy izay sisa amin&rsquo;ny Zanak&rsquo;Isiraely.
					Aoka handroso aminay anie ny zava-mahasoa rehetra ary sakano ny sain-dratsy sy ny asa
					ratsy rehetra. Tahio ny Mpitondra Fanjakana rehetra isan&rsquo;ambaratonga eto
					Madagasikara hipetrahanay miadana amin&rsquo;ny toe-panahy araka Anao sy ny
					fahamaotinana rehetra. Tariho amin&rsquo;ny Fanahin&rsquo;ny fahendrenao ary tehirizo ao
					Aminao ny firenena rehetra eran-tany sy ny mpitondra azy mba hanjakan&rsquo;ny fihavanana
					sy fandriampahalemana. Ary izy rehetra anie mba samy hahafantatra tanteraka sy
					hanaiky ny sitraponao, Andriamanitra Ray Mpiahy, antoky ny fiadanan&rsquo;ny olombelona
					eto an-tany.</p>
					<p>Omeo fo hendry ny ray aman-dreny hitaizany ny zanany araka ny fomba kristiana.
					Anjakao amin&rsquo;ny Fanahinao ny sekoly, ary tahio ny konfirmanda sy ny katekomena izay
					miomana hatao batisa.</p>
					<p>Ny fitahianao anie hampahavokatra ny tany sy hanasoa ny fivelomana marina, mbamin&rsquo;ny
					asam-panahy tsara rehetra. Vokiso amin&rsquo;ny hanina isan&rsquo;andro ny mahantra sy ny
					noana, ary tahio izay rehetra manome sy miantra amin&rsquo;ny fifaliana. Ampionony sy ampio
					ny mpitondratena sy ny kamboty, mbamin&rsquo;ny marary sy malahelo ary izay miady farany
					amin&rsquo;ny fahafatesana. Mamindr&agrave; fo amin&rsquo;ny olona rehetra, ry Tompo!</p>
					<p>Midera sy mankalaza ny Anaranao masina izahay noho ny mpanomponao rehetra izay efa
					naharitra tamin&rsquo;ny finoana Anao mandra-pahafatiny, ka efa finaritra ao Aminao
					ankehitriny amin&rsquo;ny fifalian&rsquo;ny lanitra. Ampio koa izahay mba hanahafanay ireo, ka
					ho velona ao Aminao sy ho faty ao Aminao, hahatraranay ny fitsanganan&rsquo;ny tena amin&rsquo;ny
					maty ho fahasambarana mandrakizay.</p>
				</div>

				<div class="amg-tab-panel" data-tab="VavakaB">
					<p>Misaotra Anao izahay Andriamanitra Ray &ocirc;, noho ny fanomezanao anay an&rsquo;i Jesosy
					Kristy Zanakao Lahitokana, mba tsy ho very izay rehetra mino Azy fa hanana fiainana
					mandrakizay.</p>
					<p>Misaotra Anao izahay ry Jesosy Kristy &ocirc;, noho ny nitondranao ny fahotanay rehetra
					tamin&rsquo;ny Tenanao Masina sy ny nanesoranao ny fahadisoanay rehetra tamin&rsquo;ny r&agrave;nao.</p>
					<p>Misaotra Anao izahay ry Fanahy Masina &ocirc;, noho ny nanomezanao anay izany finoana
					izany ao am-ponay, dia ny tsy ahafantaranay na inona na inona ho famonjena afa-tsy
					Jesosy Kristy Izay voahombo tamin&rsquo;ny hazofijaliana.</p>
					<p>Andriamanitra &ocirc;, omeo anay ny fahasoavanao mba hinoanay tokoa ny famelana ny
					helokay rehetra noho ny fijalian&rsquo;i Jesosy Kristy sy ny fahafatesany, ary hazavao
					amin&rsquo;ny Fanahy Masina ny fonay mba hialanay isan&rsquo;andro amin&rsquo;ny fahotana noho ny
					herin&rsquo;ny fitsanganan&rsquo;i Jesosy tamin&rsquo;ny maty, ary mba tsy hampialanay an&rsquo;i Jesosy
					amin&rsquo;ny fonay ambara-pahitanay Azy amin&rsquo;ny fiainana mandrakizay&hellip;</p>
					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">A &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; men.</span></div>
				</div>

				<div class="amg-tab-panel" data-tab="VavakaD">
					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Aoka isika hisaotra sy hivavaka!</span></div>
					<p>Ry Andriamanitra Tompo &ocirc;, misaotra sy midera Anao izahay noho ny soa rehetra
					raisinay Aminao. Omeo hanina isan&rsquo;andro izahay sy fifaliana ary ny zava-tsoa rehetra:
					efa nomenao anay ny Teninao masina, sady tezainao amin&rsquo;ny fahoariana sy ny hazo
					fijaliana koa izahay, mba hanananay anjara amin&rsquo;ny Fanjakanao ety an-tany ary
					hiara-monina Aminao mandrakizay.</p>

					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Hode-rai-na ny a-na-ra-nao ry A-ndri-a-ma-ni-tr&rsquo;o!</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Ry Andriamanitra Mpamindro fo &ocirc;, mangataka Aminao amin&rsquo;ny anaran&rsquo;i Jesosy
					Tompo izahay, jereo amin&rsquo;ny fahasoavanao ny Fiangonana Kristiana, ka arovy sy hamasino
					amin&rsquo;ny fahamarinanao izy. Aoka ny Teninao anie hotorina marina sy madio ary aoka hatao
					amin&rsquo;ny fitandremana marina araka ny Teninao ny Sakramenta. Omeo mpanompo mahatoky
					izay marina sy tsara fitondrantena ny Fiagonana. Mampandehana mpiasa hamory ny
					vokatrao, ary vohay ny varavaram-pinoana ho an&rsquo;ny jentilisa rehetra sy ny Israely
					olonao. Tsarovy amin&rsquo;ny famindramponao koa ny fahavalon&rsquo;ny Fiangonana, ka omeo azy
					ny fibebahana ho fiainana &hellip;</span></div>

					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Tompo be fa-ha-so-a-va-na, mba he-noy ny va-va-kay!</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Ahinjiro ny t&agrave;nanao hiaro ny Fireneny sy Tanindrazanay. Aoka handroso tsara
					aminay anie ny zava-mahasoa rehetra, ary sakano ny sain-dratsy sy ny asa ratsy rehetra.
					Tahio ny mpitondra fanjakana isan&rsquo;ambaratonga eto Madagasikara hipetrahanay miadana
					amin&rsquo;ny toe-panahy araka Anao sy ny fahamaotinana rehetra. Tariho amin&rsquo;ny fahendrenao
					ary tehirizo ao Aminao ny Firenena rehetra eran-tany sy ny mpitondra azy mba hanjakan&rsquo;ny
					fihavanana sy ny fandriampahalemana. Ary izy rehetra anie hahafantatra tanteraka sy
					hanaiky ny sitraponao, Andriamanitra Ray Mpiahy, antoky ny fiadanan&rsquo;ny olombelona eto
					an-tany&hellip;</span></div>

					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Ry Mpanja-kan&rsquo;ny mpanja-ka &ocirc;! Raiso ny fi-fo-na-nay.</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Andriamanitra &ocirc;, aoka Ianao no ho kiadin&rsquo;ny mpitondrantena sy ho rain&rsquo;ny
					kamboty, ary tsarovy ny manana alahelo sy ny fo torotoro, indrindra fa izay marary efa
					ho faty, mba samy hahazo fiononam-po sy toky avy amin&rsquo;ny Teninao; ary aoka Ianao no
					ho herin&rsquo;ny mitondra fahoriana noho ny anaran&rsquo;i Jesosy. Manampia anay mba hiasanay
					marina sy hifanarahanay tsara amin&rsquo;ny raharaha rehetra. Omeo toam-panjina sy fifaliana
					amin&rsquo;ny fanomezanao izahay&hellip;</span></div>

					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">O, ry To-mpo, Mpa-mpi-o-no-na, mba he-noy ny va-vakay.</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Mba tsarovy indrindra anie ity Fiangonanao ity. Arovy amin&rsquo;ny fahatafintohinana
					rehetra izahay, ary ampikambano amin&rsquo;ny fitiavanao masina&hellip; <em>(atao eto ny vavaka ho
					an&rsquo;ny olona na ny toe-javatra manokana ao amin&rsquo;ny firenena)</em>. Aoka ny zaza madinika
					batisa amin&rsquo;ny anaranao, hitombo amin&rsquo;ny fahatahorana sy ny fitiavana Anao, ary tahio
					ny katekomena izay miomana hatao batisa. Ampio ny tanora izay hanavao ny fanekena
					tamin&rsquo;ny nanovana batisa azy, mba hananany finoana sy fo marina hahafoizany ny ratsy
					sy hiraiketany amin&rsquo;ny tsara. Omeo fiadanam-panahy sy fiainana mandrakizay ny
					mpandray izay manatona ny tabatrao&hellip;</span></div>

					<div class="amg-ornament"><span>&#10013;</span></div>
					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Mihai-noa ny va-va-kay! Mihai-noa ny va-va-kay!</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Ry Andriamanitro &ocirc;! Mamindr&agrave; fo amin&rsquo;ny olona rehetra araka ny hoben&rsquo;ny
					fitiavanao, eo amin&rsquo;i Jesosy Kristy Tomponay. Ary raha avy ny fotoana hialanay amin&rsquo;ity
					fiainana ity, dia omeo anay ny fahasoavanao mba hialanay aina amin&rsquo;ny fifaliana sy ny
					fahatokiana an&rsquo;i Jesosy, ary amin&rsquo;ny andro farany mba hatsangano amin&rsquo;ny voninahitra
					izahay.</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora sy Fiangonana</span><span class="amg-line">Rainay Izay any an-danitra! Hohamasinina anie ny anaranao. Ho tonga anie ny
					Fanjakanao. Hatao anie ny sitraponao ety an-tany tahaka ny an-danitra. Omeo anay anio
					izay hanina sahaza ho anay. Ary mamel&agrave; ny helokay tahaka ny namelanay izay meloka
					taminay. Ary aza mitondra anay amin&rsquo;ny fakam-panahy fa manafaha anay amin&rsquo;ny ratsy.
					Fa Anao ny fanjakana sy ny hery ary ny voninahitra mandrakizay. Amen.</span></div>

					<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Tompo tia sy mpamindra fo! Mihai-noa ny anay. A-men.</span></div>

					<p class="amg-empty" style="margin-top:14px;">
					Aorian&rsquo;ny vavaka manaraka ny toriteny no anaovana Batisa, konfirmasiona, Fanokanana
					mpiasa, Diakona, Komity, mpampianatra SA. Manaraka ny ritoaly mifanandrify amin&rsquo;izany
					no anaovana azy. Aorian&rsquo;ny fanolorana ny rakitra no anatanterahana ny Asa sy
					fampaherezana, ny fandraisana ny Fanasan&rsquo;ny Tompo, fanokanana Mpiandry.</p>
				</div>
			</div>
		',
	);

	/* ============================= 14. FILAZAN-DRAHARAHA ============================= */
	$sections[] = array(
		'number'  => 14,
		'title'   => 'Filazan-draharaha sy Fandatsahan-drakitra',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra.</p>',
	);

	/* ============================= 15. FANDRAISANA NY FANASAN&rsquo;NY TOMPO ============================= */
	$sections[] = array(
		'number'  => 15,
		'title'   => 'Fandraisana ny Fanasan\'ny Tompo',
		'content' => '
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Asandrato ny fonareo ho any amin&rsquo;ny Tompo!</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana (mitsangana) <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">A-san-dra-tray ny fo-nay ho-any a-min&rsquo;ny To-mpo!</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Aoka ho deraintsika ny Tompo Andriamanitra.</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana (mitsangana, hiraina) <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Me-ndrika ho-de-rai-na i- - - -zy!</span></div>

			<p>Eny, mendrika ho deraina tokoa Ianao, ry Tompo Masina &ocirc;! Sady Rainay Tsitoha
			Andriamanitra mandrakizay amin&rsquo;ny alalan&rsquo;i Jesosy Kristy Tomponay, izay tia anay sy
			nanolo-tena nisolo anay. Amin&rsquo;ny alalany koa no ankalazan&rsquo;ny anjely ny fiandriananao, sy
			iarahan&rsquo;ny fiangonana any an-danitra sy ety an-tany midera ny Anaranao amin&rsquo;ny fihobiana;
			ary izahay koa izao miara-manandratra ny feonay aminy ka amin&rsquo;ny fanajana lehibe no
			iderainay hoe:</p>

			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana (mitsangana, hiraina) <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">
				Ma-si-na, ma-si-na, ma-si-na; Za-na-ha-ry To-mpo-nay,<br>
				Ny ta-ny re-hetra dia fe-no ny la-za-ny.<br>
				Ho-sa-na a-ny a-min&rsquo;ny a-vo! Isao-ra-na a-ni-e Ilay a-vy<br>
				Ta-min&rsquo;ny a-na-ra-ny. Ho-sa-na a-ny a-min&rsquo;ny a-vo!
			</span></div>

			<p><strong class="amg-who">Fiangonana (mipetraka)</strong></p>

			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Ry Kristiana malala, aoka isika hahatsiaro an&rsquo;i Jesosy Izay maty nisolo antsika
			sy nitsangana ho antsika, ary aoka isika hiara-misaotra sy mivavaka! <em>(mivavaka ny
			Pastora)</em></span></div>

			<p>Misaotra anao izahay, ry Jesosy Kristy Tompo &ocirc;! Midera ny anaranao izahay, ry
			Zanak&rsquo;Andriamanitra Lahy Tokana, Mpamonjy anay, ankalazainay Ianao noho ny fitiavanao
			izay mahery noho ny fahafatesana. Azy izahay izay tonga eto amin&rsquo;ny latabatrao handray ny
			Tenanao sy ny Ranao, dia mangataka mba hataonao manatrika Anao amin&rsquo;ny fo manetry tena
			sy marina. Ampiraiso Aminao ohatry ny sampana amin&rsquo;ny voaloboka izahay. Ampianaro
			hifankatia tahaka ny nitiavanao izahay. Ary aoka hiara-manana amin&rsquo;ny Fiangonana masina
			manontolo ny fiononana sy ny fifaliana Aminao. Ry Zanak&rsquo;ondrin&rsquo;Andriamanitra nitondra ny
			fahotan&rsquo;izao tontolo izao &ocirc;! Iantrao izahay! Ry Zanak&rsquo;ondrin&rsquo;Andriamanitra nitondra ny
			fahotan&rsquo;izao tontolo izao &ocirc;! Omeo anay ny fiadananao!</p>

			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana</span><span class="amg-line">A &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; men!</span></div>

			<h4 class="amg-subhead">Vavaka Nampianarin&rsquo;ny Tompo</h4>
			<p><span class="amg-note">&#9834;</span> Rainay Izay any an-danitra, Hohamasinina anie ny
			anaranao.<br>
			Ho tonga anie ny fanjakanao. Hatao anie ny sitraponao ety an-tany tahaka ny any
			an-danitra.<br>
			Omeo anay anio izay hanina sahaza ho anay.<br>
			Ary mamel&agrave; ny helokay, tahaka ny namelanay izay meloka taminay.<br>
			Ary aza mitondra anay amin&rsquo;ny fakam-panahy, fa manafaha anay amin&rsquo;ny ratsy.<br>
			Fa Anao ny fanjakana sy ny hery, ary ny voninahitra mandrakizay. Amena.
			<span class="amg-sung">(Mt 6:9-13)</span></p>

			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Jesosy Kristy Tompontsika, tamin&rsquo;ny alina iny izay namadihana Azy, dia nandray
			ny mofo, ary nony efa nisaotra Izy dia novakiny ka natolony ny Mpianany, ary hoy Izy: Raiso
			ka hano, ity no tenako izay omena ho anareo; izao no ataovy ho fahatsiarovana Ahy. Ary toy
			izany koa ny nandraisany ny kapoaka rehefa nisakafo, ka nony efa nisaotra Izy dia natolony
			azy, ary hoy Izy: Misotroa amin&rsquo;ity ianareo rehetra; ity kapoaka ity no fanekena vaovao
			amin&rsquo;ny rako izay alatsaka ho anareo ho famelan-keloka. Koa na oviana na oviana no misotro
			hianareo, dia izao no ataovy ho fahatsiarovana Ahy.</span></div>
		',
	);

	/* ============================= 16. HIRA FISAORANA ============================= */
	$sections[] = array(
		'number'  => 16,
		'title'   => 'Hira Fisaorana noho ny Fandraisana',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra.</p>',
	);

	/* ============================= 17. VAVAKA NOHO NY SAKRAMENTA ============================= */
	$sections[] = array(
		'number'  => 17,
		'title'   => 'Vavaka noho ny Sakramentan\'ny Fanasan\'ny Tompo',
		'content' => '
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora</span><span class="amg-line">Aoka isika hivavaka:</span></div>
			<p>Andriamanitra Tsitoha &ocirc;, izay hatramin&rsquo;ny taloha indrindra ka ho mandrakizay,
			misaotra Anao izahay noho ny namahananao anay tamin&rsquo;ireny zava-tsoa nomenao ireny. Ary
			mangataka aminao izahay noho ny famindramponao, mba hohasoavinao ireny zava-tsoa nomenao
			ireny hampahery ny finoanay Anao, sy hampifankatia anay indrindra, amin&rsquo;ny alalan&rsquo;i Jesosy
			Kristy Tomponay.</p>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana</span><span class="amg-line">A &ndash; &ndash; &ndash; &ndash; &ndash; &ndash; men.</span></div>
		',
	);

	/* ============================= 18. TSODRANO ARONIKA ============================= */
	$sections[] = array(
		'number'  => 18,
		'title'   => 'Tsodrano Aronika',
		'content' => '
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Ho aminareo anie ny Tompo.</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana">Fiangonana <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Ary ho amin&rsquo;ny fanahinao.</span></div>
			<div class="amg-dialogue"><span class="amg-speaker amg-pastora">Pastora <span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Hitahy anareo anie ny Tompo! ka hiaro anareo.</span></div>
			<p>Hampamirapiratra ny tavany aminareo anie Tompoko, ka hiaro anareo.</p>
			<p>Hanandratra ny tavany aminareo anie ny Tompo, ka hanome anareo Fiadanana.</p>
			<div class="amg-dialogue"><span class="amg-speaker amg-fiangonana"><span class="amg-note">&#9834;</span></span><span class="amg-line amg-sung">Amen (&times;3) &mdash; Haleloia (&times;10) &mdash; Amen!</span></div>
		',
	);

	/* ============================= 19. HIRA FARANY ============================= */
	$sections[] = array(
		'number'  => 19,
		'title'   => 'Hira Farany',
		'content' => '<p class="amg-empty">Mbola tsy voafaritra.</p>',
	);

	/* ============================= 20. VAVAKA FARANY ============================= */
	$sections[] = array(
		'number'  => 20,
		'title'   => 'Vavaka Farany',
		'content' => '
			<p>Tompo &ocirc;! Misaotra Anao amin&rsquo;ny fonay tokoa izahay, fa efa nampianarinao anay izay
			sitrakao hataonay. Andriamanitra &ocirc;, ampio izahay ankehitriny amin&rsquo;ny alalan&rsquo;i Jesosy
			Kristy, noho ny Fanahinao Masina, mba hitehirizanay ny teninao amin&rsquo;ny fo madio,
			hitomboanay amin&rsquo;ny finoana, mba hihatsara isan&rsquo;andro izahay amin&rsquo;ny fitondratena masina,
			ary ny teninao anie no hitokianay na amin&rsquo;ny fiainana na amin&rsquo;ny fahafatesana. Amena.</p>
		',
	);

	return apply_filters( 'fktlm_alahady_sections', $sections );
}
