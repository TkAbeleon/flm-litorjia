=== FKTLM Litorjia — Alahady Maraina & Ritoaly ===
Contributors: yves
Tags: litorjia, fiangonana, FLM, FKTLM, ritoaly
Requires at least: 5.6
Tested up to: 6.6
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later

Mampiseho ny votoaty ara-litorjia roa — Alahady Maraina sy Ritoaly — ao anaty
plugin WordPress tokana, miaraka amin'ny onglet eo ambony hifindrana.

== Fampiasana ==

Shortcode lehibe, mampiseho ny roa miaraka amin'ny onglet:

   [fktlm_litorjia]

Safidy: default="ritoaly" raha tianao ho ilay miseho voalohany ny Ritoaly
(default="alahady" raha tsy voafaritra).

Azo ampiasaina tsirairay koa, tsy misy ny onglet switcher, raha misy pejy
manokana:

   [alahady_maraina]
   [ritoaly]

== Firafitry ny rakitra ==

   fktlm-litorjia/
   ├── fktlm-litorjia.php              -> fametahana shortcode + enqueue
   ├── includes/
   │   ├── content-alahady-maraina.php -> lahatsoratra Alahady Maraina (fizarana 1-20)
   │   ├── content-ritoaly.php         -> famoahana ny Ritoaly (JSON -> accordion)
   │   └── data-ritoaly.json           -> (TSY MBOLA ATO) rakitra tahirin-kevitry ny Ritoaly
   └── assets/
       ├── css/shell.css               -> token navy/or + onglet ambony
       ├── css/alahady-maraina.css     -> endriky ny fizarana tsirairay + tabilao sol-fa
       ├── css/ritoaly.css             -> endriky ny accordion + placeholder
       ├── js/shell.js                 -> switcher onglet ambony
       ├── js/alahady-maraina.js       -> tabs (a/b/d, Apostolika/Nisena...) + jump nav
       └── js/ritoaly.js               -> accordion (manokatra singa iray isaky ny fotoana)

== Mahakasika ny Ritoaly ==

Ny tabilao "Ritoaly" dia feno votoaty, araka ny rakitra ritoaly.html tany
am-boalohany: tovana (sidebar) misy "tome" (A, B, C...), sy-fizarana
(sous_sections) ary ny litorjia miandalana (Zoma Masina sns), miaraka amin'ny
fikarohana an-tsoratra, ny zoom-tsoratra (+/-) ary ny menio mifanaraka amin'ny
finday. Ny tahirin-kevitra dia hita ao amin'ny:

   includes/data-ritoaly.json

Raha te hanampy fizarana vaovao na hanova ny efa misy ianao, dia ovay io
rakitra JSON io araka ny firafiny: RITOALY.sections (misy sous_sections
hatramin'ny ambaratonga 3) ary litorjia.<Anarana>.sections (misy numero,
titre, description, fampiasana mitohy toy ny fotoam-pivavahana tokana).
Tsy mila mikasika ny PHP na ny JS ianao raha fizarana mitovy firafitra
ihany no ovaina na ampiana.

== Changelog ==

= 1.0.0 =
* Fampiraisana ny plugin Alahady Maraina (efa vita) sy ny Ritoaly (tovana
  arborescente feno votoaty, nalaina avy amin'ny ritoaly.html tany
  am-boalohany) ao anaty plugin tokana, miaraka amin'ny onglet switcher
  eo ambony.


== Intégration MireDo ==

La section 3 d'Alahady Maraina utilise maintenant le visualiseur en lecture seule de MireDo v2, avec écoute audio. La première partition de test est stockée localement dans assets/partitions/Ry.json.

Le visualiseur réutilise les modules de MireDo v2 vendus dans assets/miredo/src/. Il n'utilise ni CDN ni service distant. Le shortcode peut aussi être appelé directement :

[fktlm_miredo_partition file="ry"]

Les noms de voix sont masqués par défaut. L'accolade reste visible. La partition de test contient quatre voix et six mesures, en Mi bémol et 4/4. Elle ne comporte pas encore de paroles saisies.
