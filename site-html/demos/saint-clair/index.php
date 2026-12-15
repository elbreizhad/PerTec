<?php
// Page démo de prospection : les visites (lien personnel ?r=…) sont rattachées à la fiche du prospect
require_once __DIR__ . '/../../includes/stats.php';
stats_track_pageview();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Proposition Cabinet Saint Clair | Pertec.fr</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Schibsted+Grotesk:wght@400;500;600;700&display=swap">
<style>
/* VOICE work: a proposal to a client, calm and exact
   IDEA the case file closed: evidence (old site), method (new site and direction), verdict (Complet)
   PICTURE the live homepage mockup with the loupe sharpening the headline
   COLOUR white, ink #111418, signal green #2fd28a (text #12804f), grey panels, red only for what fails today
   TYPE Instrument Serif display + Schibsted Grotesk text
   LAYOUT laptop: title and ask on one row, mockup full width; phone: title, ask, mockup, sections stacked */
:root{color-scheme:light;--bg:#fff;--panel:#f3f4f2;--ink:#111418;--soft:#5b636d;--line:#e0e3e0;--green:#2fd28a;--green-t:#12804f;--red:#b3261e;--red-bg:#fbeeed}
*{box-sizing:border-box;min-width:0}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 "Schibsted Grotesk",system-ui,sans-serif;overflow-x:clip}
.band{padding-block:clamp(28px,4vw,60px);padding-left:max(5vw,16px,env(safe-area-inset-left,0px));padding-right:max(5vw,16px,env(safe-area-inset-right,0px))}
.wrap{max-width:1200px;margin:0 auto}
.tint{background:var(--panel)}
h1{font-family:"Instrument Serif",Georgia,serif;font-weight:400;font-size:clamp(40px,5.4vw,64px);line-height:1.02;letter-spacing:-.02em;margin:0 0 12px}
h2{font-family:"Instrument Serif",Georgia,serif;font-weight:400;font-size:clamp(30px,3.4vw,42px);line-height:1.05;margin:0 0 10px}
h3{font-size:18px;margin:0 0 6px}
p{margin:0 0 12px}
.soft{color:var(--soft)}
.small{font-size:14px;color:var(--soft)}
.head{max-width:70ch;margin-bottom:22px}
.head p{color:var(--soft)}
.top{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr);gap:28px;align-items:end}
.logo{display:flex;align-items:center;gap:10px;margin-bottom:22px}
.logo svg{width:40px;height:40px}
.logo b{font-family:"Instrument Serif",serif;font-weight:400;font-size:28px;line-height:1}
.logo small{display:block;font-size:12px;color:var(--soft)}
.mk{--dot:var(--green);color:var(--ink)}
.ask{border-left:4px solid var(--green);padding:6px 0 6px 18px}
.ask strong{display:block;font-size:19px}
/* mockup */
.stage{position:relative;margin-top:28px;padding-bottom:30px}
.browser{border-radius:14px;overflow:hidden;border:1px solid #d5d9d5;background:#fff;margin-right:200px;box-shadow:0 30px 60px -34px rgba(17,20,24,.45)}
.bar{display:flex;gap:6px;align-items:center;padding:9px 12px;background:#eef0ed;border-bottom:1px solid #dde0dc}
.bar i{width:10px;height:10px;border-radius:50%;background:#c9cdc8}
.bar span{margin-left:10px;flex:1;background:#fff;border-radius:6px;padding:3px 10px;font-size:12px;color:var(--soft);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.browser iframe{display:block;width:100%;height:min(78vh,760px);border:0}
.phone{position:absolute;right:0;bottom:0;width:230px;border-radius:34px;background:#111418;padding:10px;box-shadow:0 30px 50px -24px rgba(17,20,24,.55)}
.ph{border-radius:25px;overflow:hidden;background:#fff;width:210px;height:440px}
.ph iframe{display:block;width:390px;height:817px;border:0;transform:scale(.5385);transform-origin:0 0}
.open{display:inline-flex;gap:8px;align-items:center;font-weight:700;color:var(--ink);border-bottom:2px solid var(--green);text-decoration:none}
.idea{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:26px}
.idea div{border-top:3px solid var(--ink);padding-top:12px}
.idea b{display:block;font-size:17px;margin-bottom:4px}
.idea span{font-size:15px;color:var(--soft)}
.note{font-size:13px;color:var(--soft);margin-top:14px}
/* compare */
.scroll{overflow-x:auto}
.cmp{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;font-size:15px}
.cmp th,.cmp td{padding:14px 16px;text-align:left;vertical-align:top;border-bottom:1px solid var(--line)}
.cmp thead th{background:var(--panel);font-size:14px}
.cmp td:first-child{font-weight:600;width:22%}
.cmp .old{background:var(--red-bg)}
.cmp .old b{color:var(--red)}
.cmp .new b{color:var(--green-t)}
.cmp tr:last-child td{border-bottom:0}
/* perf */
.perf{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);gap:24px;align-items:start}
.down{border:1px solid var(--line);border-radius:14px;background:#fff;overflow:hidden}
.down{margin:0}.down img{display:block;width:100%;height:auto;max-height:520px;object-fit:cover;object-position:top}
.bad{color:var(--red)}
.meter .goal s{color:var(--red);font-size:22px}
.down .cap{padding:14px 18px;font-size:14px;color:var(--soft);border-top:1px solid var(--line)}
.meters{display:grid;gap:14px}
.meter{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px 18px;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:baseline}
.meter b{font-size:16px}
.meter .goal{font-family:"Instrument Serif",serif;font-size:32px;line-height:1;white-space:nowrap}
.meter .goal i{font-style:normal;font-size:15px;color:var(--soft);font-family:"Schibsted Grotesk"}
.meter span{font-size:14px;color:var(--soft);grid-column:1/-1}
.track{grid-column:1/-1;height:8px;border-radius:4px;background:linear-gradient(90deg,var(--green) 0 var(--g),#f1c84b var(--g) var(--m),#e8766e var(--m) 100%);position:relative;margin:6px 0 2px}
.track::after{content:"";position:absolute;left:var(--p);top:-5px;width:4px;height:18px;border-radius:2px;background:var(--ink)}
/* direction */
.axes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.axe{border-top:3px solid var(--green);padding-top:14px}
.axe ul{margin:8px 0 0;padding-left:18px;font-size:15px}
.axe li{margin-bottom:6px}
.q{display:inline-block;background:#e6f6ee;color:var(--green-t);border-radius:6px;padding:2px 8px;font-size:14px;margin:3px 4px 3px 0}
.tree{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:26px}
.col{border-radius:12px;padding:16px;border:1px solid var(--line);background:#fff}
.col.plus{border:2px solid var(--green)}
.col h3{display:flex;justify-content:space-between;gap:8px}
.col h3 small{font-size:13px;color:var(--soft);font-weight:500;white-space:nowrap}
.pg{display:grid;grid-template-columns:26px minmax(0,1fr);gap:8px;padding:8px 0;border-top:1px solid var(--line);font-size:15px}
.pg em{font-style:normal;font-weight:700;color:var(--soft);font-variant-numeric:tabular-nums}
.col.plus .pg em{color:var(--green-t)}
.pg span{display:block;font-size:13px;color:var(--soft)}
/* price */
.why{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.why div{background:#fff;border:1px solid var(--line);border-radius:12px;padding:18px}
.why b{display:block;font-size:16px;margin-bottom:4px}
.why p{font-size:14px;color:var(--soft);margin:0}
.math{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:18px;margin-top:22px}
.sum{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px}
.sum.win{border:2px solid var(--green)}
.row{display:flex;justify-content:space-between;gap:12px;padding:6px 0;border-bottom:1px dashed var(--line);font-size:15px}
.row span:last-child{white-space:nowrap;font-variant-numeric:tabular-nums}
.row.tot{border-bottom:0;font-weight:700;font-size:18px;padding-top:10px}
.offer{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:18px;margin-top:28px;align-items:start}
.plan{border:1px solid var(--line);border-radius:14px;padding:22px;background:#fff;position:relative}
.plan.best{border:2px solid var(--ink)}
.stamp{position:absolute;top:-13px;left:20px;background:var(--green);color:var(--ink);font-size:13px;font-weight:700;padding:3px 10px;border-radius:4px}
.price{font-family:"Instrument Serif",serif;font-size:clamp(44px,5vw,58px);line-height:1}
.price small{font-family:"Schibsted Grotesk";font-size:16px;color:var(--soft)}
.check{list-style:none;padding:0;margin:12px 0 0;font-size:15px}
.check li{padding:5px 0 5px 26px;position:relative}
.check li::before{content:"";position:absolute;left:2px;top:12px;width:12px;height:7px;border-left:2px solid var(--green-t);border-bottom:2px solid var(--green-t);transform:rotate(-45deg)}
.check li.no{color:var(--soft)}
.check li.no::before{border:0;width:12px;height:2px;background:#aab0b6;transform:none;top:15px}
.steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
.step i{display:block;font-style:normal;font-family:"Instrument Serif",serif;font-size:40px;color:var(--green-t);line-height:1;margin-bottom:6px}
.step b{display:block;font-size:17px}
.step span{font-size:15px;color:var(--soft)}
.contact{background:var(--ink);color:#fff}
.contact p{color:#c3c9cf}
.contact a{color:#fff}
@media(max-width:1000px){.why{grid-template-columns:repeat(2,minmax(0,1fr))}.axes{grid-template-columns:minmax(0,1fr)}.tree{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.tree .plus{grid-column:1/-1}.steps{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:820px){.top,.perf,.math,.offer{grid-template-columns:minmax(0,1fr)}.browser{margin-right:0}.phone{display:none}.stage{padding-bottom:0}.idea{grid-template-columns:minmax(0,1fr)}}
@media(max-width:600px){.why,.tree,.steps{grid-template-columns:minmax(0,1fr)}.cmp{font-size:14px}.cmp thead{display:none}.cmp tr{display:grid;border-bottom:1px solid var(--line)}.cmp td{border-bottom:0;width:auto!important}.cmp td.old::before{content:"Ancien site";display:block;font-size:12px;font-weight:700;color:var(--red)}.cmp td.new::before{content:"Nouveau site";display:block;font-size:12px;font-weight:700;color:var(--green-t)}}
.notice{display:grid;grid-template-columns:auto minmax(0,1fr);gap:14px;align-items:start;background:#fff8e1;border:1px solid #f1d27a;border-radius:12px;padding:16px 18px;margin-bottom:26px}
.notice i{font-style:normal;font-weight:800;font-size:13px;background:var(--ink);color:#fff;border-radius:6px;padding:4px 9px;white-space:nowrap}
.notice p{margin:0;font-size:15px}
.tag{display:inline-block;font-size:13px;font-weight:700;background:#fff8e1;border:1px solid #f1d27a;border-radius:999px;padding:4px 12px;margin:26px 0 10px}
.plans{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;font-size:15px}
.plans th,.plans td{padding:13px 16px;border-bottom:1px solid var(--line);text-align:center;vertical-align:middle}
.plans th:first-child,.plans td:first-child{text-align:left}
.plans thead th{font-size:18px;padding-top:26px;position:relative}
.plans .pr td{font-size:15px;color:var(--soft)}
.plans .pr b{display:block;white-space:nowrap;font-family:"Instrument Serif",serif;font-weight:400;font-size:44px;line-height:1;color:var(--ink)}
.plans .rec{background:#eefaf3}
.plans .flag{position:absolute;top:6px;left:50%;transform:translateX(-50%);white-space:nowrap;background:var(--green);color:var(--ink);font-size:12px;font-weight:700;padding:2px 9px;border-radius:4px}
.plans td.y{color:var(--green-t);font-weight:700}
.plans td.n{color:#9aa1a8}
.plans tbody tr:last-child td{border-bottom:0}
.reason{margin-top:22px;border-left:4px solid var(--green);padding:6px 0 6px 18px;max-width:80ch}
.reason b{display:block;font-size:18px;margin-bottom:4px}
.reason p{margin:0}
.facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:24px}
.facts div{background:#fff;border:1px solid var(--line);border-radius:12px;padding:18px}
.facts b{display:block;font-size:16px;margin-bottom:4px}
.facts p{font-size:15px;color:#3c434c;margin:0}
@media(max-width:820px){.facts{grid-template-columns:minmax(0,1fr)}}
@media(max-width:600px){.plans{font-size:14px}.plans th,.plans td{padding:11px 8px}.plans .pr b{font-size:30px}.plans thead th{font-size:15px}}
.goal{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin-top:30px;border:2px solid var(--ink);border-radius:16px;overflow:hidden;background:#fff}
.goal>div{padding:22px 22px 20px;border-right:1px solid var(--line);position:relative}
.goal>div:last-child{border-right:0;background:#eefaf3}
.goal i{display:block;font-style:normal;font-family:"Instrument Serif",serif;font-size:54px;line-height:.9;color:var(--green-t)}
.goal b{display:block;font-size:20px;margin:6px 0 6px}
.goal p{font-size:15px;color:#3c434c;margin:0}
.goal>div:not(:last-child)::after{content:"";position:absolute;right:-12px;top:50%;width:22px;height:22px;margin-top:-11px;background:#fff;border-top:1px solid var(--line);border-right:1px solid var(--line);transform:rotate(45deg);z-index:1}
.kicker{display:inline-block;font-size:13px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:var(--green-t);margin-bottom:8px}
.brakes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.brake{background:#fff;border:1px solid var(--line);border-left:4px solid var(--red);border-radius:12px;padding:18px}
.brake b{display:block;font-size:17px;margin-bottom:4px}
.brake p{font-size:15px;color:#3c434c;margin:0}
.brake p em{font-style:normal;color:var(--green-t);font-weight:700}
.seo-line{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:28px}
.seo-line div{border-top:3px solid var(--green);padding-top:10px;font-size:15px}
.seo-line b{display:block;font-size:16px}
@media(max-width:820px){.goal,.brakes,.seo-line{grid-template-columns:minmax(0,1fr)}.goal>div{border-right:0;border-bottom:1px solid var(--line)}.goal>div:not(:last-child)::after{display:none}}
.wish{margin-top:22px;background:var(--ink);color:#fff;border-radius:14px;padding:22px 24px;display:grid;grid-template-columns:minmax(0,auto) minmax(0,1fr);gap:8px 24px;align-items:center}
.wish b{font-family:"Instrument Serif",serif;font-weight:400;font-size:clamp(26px,3vw,34px);line-height:1.05;color:var(--green)}
.wish p{margin:0;color:#d3d8dc}
@media(max-width:820px){.wish{grid-template-columns:minmax(0,1fr)}}
</style>
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="mark" viewBox="0 0 64 64">
    <circle cx="26" cy="26" r="18" fill="none" stroke="currentColor" stroke-width="6"/>
    <path d="M40 40 L56 56" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
    <circle cx="30" cy="22" r="5.5" style="fill:var(--dot,#2fd28a)"/>
  </symbol>
</svg>

<header class="band">
  <div class="wrap">
    <div class="logo mk"><svg><use href="#mark"/></svg><div><small>Cabinet</small><b>Saint Clair</b></div></div>
    <div class="notice"><i>À lire d'abord</i><p><b>La maquette présentée ici est une démonstration.</b> Elle sert uniquement à vous proposer un style. Rien n'est figé : le design, les couleurs, le logo, les textes et la liste des pages se décident ensemble, et je les adapte à vos retours avant toute mise en ligne.</p></div>
    <span class="kicker">L'objectif n°1</span>
    <h1>Un site qui vous amène de nouveaux clients</h1>
    <p class="soft" style="font-size:18px;max-width:62ch">Un beau site ne suffit pas. Pour qu'une personne qui cherche un détective devienne votre client, il faut trois choses : qu'elle vous trouve, qu'elle vous fasse confiance, et qu'elle vous appelle. Le nouveau site est pensé pour ces trois étapes.</p>
    <p class="small">Proposition préparée pour M. Antoine Vignolet par Pertec, le 11 décembre 2026</p>
    <div class="goal">
      <div><i>1</i><b>Être trouvé</b><p>Une page par type d'enquête et une page par ville (Le Havre, Rouen, Caen, Deauville, Paris), écrites avec les mots que vos futurs clients tapent sur Google.</p></div>
      <div><i>2</i><b>Inspirer confiance</b><p>Plus de 30 ans d'expérience, vos autorisations CNAPS, vos témoignages clients et un site sécurisé : de quoi rassurer avant un sujet aussi personnel.</p></div>
      <div><i>3</i><b>Faire appeler</b><p>Bouton d'appel toujours visible sur téléphone et rappel discret au moment choisi par le client. Chaque page mène au contact.</p></div>
    </div>
  </div>
</header>

<section class="band tint">
  <div class="wrap">
    <div class="head"><h2>Le style proposé</h2><p>Un site qui ne ressemble pas à celui des autres cabinets, pour qu'on se souvienne de vous.</p></div>
    <span class="tag">Démo de style · rien n'est figé</span>
    <div class="stage">
      <div class="browser">
        <div class="bar"><i></i><i></i><i></i><span>https://cabinet-saint-clair.fr</span></div>
        <iframe src="maquette/accueil.html" title="Maquette du nouveau site, version ordinateur" loading="eager"></iframe>
      </div>
      <div class="phone" aria-label="Maquette sur téléphone">
        <div class="ph"><iframe src="maquette/accueil.html" title="Maquette du nouveau site, version téléphone" tabindex="-1"></iframe></div>
      </div>
    </div>
    <p class="note">Maquette interactive : faites défiler la page dans la fenêtre, passez la souris sur le titre, cliquez sur les fiches du mur. <a class="open" href="maquette/accueil.html" target="_blank" rel="noopener">Ouvrir la maquette en plein écran</a></p>

  </div>
</section>

<section class="band">
  <div class="wrap">
    <div class="head"><h2>Ce qui vous fait perdre des clients aujourd'hui</h2><p>Ce que j'ai constaté sur www.cabinet-saint-clair.fr le 11 décembre 2026.</p></div>
    <div class="brakes">
      <div class="brake"><b>Il est lent sur téléphone</b><p>Score de 43/100 avec l'outil de Google : 13,2 secondes avant l'affichage du contenu principal. Un visiteur pressé repart chez un concurrent. <em>Nouveau site : objectif dans le vert.</em></p></div>
      <div class="brake"><b>Le navigateur affiche « Non sécurisé »</b><p>Le site n'a pas de HTTPS. Pour quelqu'un qui vient confier une affaire privée, c'est un mauvais premier signal. <em>Nouveau site : sécurisé partout.</em></p></div>
      <div class="brake"><b>Il semble arrêté en 2016</b><p>« 25 années au service de la preuve » alors que vous exercez depuis 1993, copyright 2016-2017, témoignages de 2016. <em>Nouveau site : à jour, modifié sous 48 h.</em></p></div>
      <div class="brake"><b>Une adresse sur deux tombe en erreur</b><p>Sans « www », cabinet-saint-clair.fr affiche une erreur au lieu de votre site. <em>Nouveau site : les deux adresses fonctionnent.</em></p></div>
    </div>
    <div class="seo-line">
      <div><b>Vos pages actuelles conservées</b>Les anciennes adresses sont redirigées vers les nouvelles pages : vous gardez ce que Google connaît déjà.</div>
      <div><b>Plus de villes</b>Caen et Paris s'ajoutent au Havre, à Rouen et au Calvados, d'après la zone affichée sur votre site.</div>
      <div><b>Un résultat mesuré</b>Je vous remets la mesure de rapidité de Google à la livraison.</div>
    </div>
  </div>
</section>

<section class="band tint" id="formules">
  <div class="wrap">
    <div class="head">
      <h2>Les formules possibles</h2>
      <p>Deux formules conviennent à votre cabinet. Dans les deux cas, vous payez un prix fixe par mois, qui comprend la création du site, l'hébergement, la sécurité et les modifications.</p>
    </div>

    <div class="scroll">
      <table class="plans">
        <thead>
          <tr><th></th><th>Site Pro</th><th class="rec"><span class="flag">Conseillé</span>Site Complet</th></tr>
          <tr class="pr"><td>Prix par mois</td><td><b>99 €</b></td><td class="rec"><b>139 €</b></td></tr>
        </thead>
        <tbody>
          <tr><td>Nouveau logo et design sur mesure</td><td class="y">Oui</td><td class="y rec">Oui</td></tr>
          <tr><td>Nombre de pages</td><td>10</td><td class="rec">15</td></tr>
          <tr><td>Une page par type d'enquête, textes écrits pour Google</td><td class="y">Oui</td><td class="y rec">Oui</td></tr>
          <tr><td>Sortie rapide et rappel discret</td><td class="y">Oui</td><td class="y rec">Oui</td></tr>
          <tr><td>Hébergement, sécurité, sauvegardes, modifications</td><td class="y">Oui</td><td class="y rec">Oui</td></tr>
          <tr><td>Pages villes : Le Havre, Rouen, Caen, Deauville, Paris</td><td class="n">Non</td><td class="y rec">Oui</td></tr>
          <tr><td>Vos témoignages clients et une FAQ</td><td class="n">Non</td><td class="y rec">Oui</td></tr>
          <tr><td>Bouton d'appel toujours visible sur téléphone</td><td class="n">Non</td><td class="y rec">Oui</td></tr>
        </tbody>
      </table>
    </div>

    <div class="reason">
      <b>Pourquoi je vous conseille le Site Complet</b>
      <p>Votre site actuel a déjà des pages pour Le Havre, Rouen et le Calvados. Le Site Pro n'a pas de pages villes : en le choisissant, ces pages disparaîtraient, avec la place qu'elles ont sur Google. Il faudrait alors ajouter au Pro l'option Zones d'intervention (19 € par mois) ; le Complet les inclut, avec en plus la page recrutement, les avis Google et la FAQ.</p>
    </div>

    <div class="facts">
      <div><b>Engagement</b><p>24 mois. Ensuite, l'abonnement continue au même prix, sans engagement, avec un mois de préavis. Si vous arrêtez, le site vous est transféré gratuitement.</p></div>
      <div><b>En option</b><p>Suivi Google renforcé : 39 € par mois de plus. Je suis vos positions sur Google et vous envoie un rapport chaque mois.</p></div>
      <div><b>Vous préférez acheter ?</b><p>C'est possible : 2 090 € pour le Pro ou 2 890 € pour le Complet, payés une fois. S'ajoute une maintenance dès 19 € par mois (39 € avec 1 h de modifications par mois), pendant 12 mois minimum.</p></div>
    </div>
    <p class="note">Prix HT, TVA non applicable (article 293 B du CGI).</p>
    <div class="wish"><b>Vous avez d'autres souhaits ?</b><p>Une fonctionnalité, une page, une idée que vous avez en tête : on peut la développer ensemble. Ces formules sont une base, le site s'adapte à votre cabinet.</p></div>
  </div>
</section>

<section class="band">
  <div class="wrap">
    <div class="head"><h2>Les prochaines étapes</h2></div>
    <div class="steps">
      <div class="step"><i>1</i><b>Un échange</b><span>Par téléphone ou en visio : vos enquêtes, vos clients, les villes de votre zone.</span></div>
      <div class="step"><i>2</i><b>La maquette</b><span>Accueil et une page d'enquête. Vous validez le design et le logo.</span></div>
      <div class="step"><i>3</i><b>La rédaction</b><span>J'écris toutes les pages, vous relisez et corrigez.</span></div>
      <div class="step"><i>4</i><b>La mise en ligne</b><span>En 3 à 4 semaines, mesure de performance et fiche Google reliée.</span></div>
    </div>
  </div>
</section>

<footer class="band contact">
  <div class="wrap">
    <h2>On en parle ?</h2>
    <p>Dites-moi ce qui vous plaît, ce que vous changeriez et ce que vous aimeriez ajouter : on construit le site ensemble. Répondez simplement à mon e-mail, ou écrivez à contact@pertec.fr.</p>
    <p>Fabien Perrin · Pertec, développeur web à Évreux · <a href="https://pertec.fr">pertec.fr</a></p>
  </div>
</footer>

<?php if (!empty($GLOBALS['suiviPv'])): ?>
<script src="/js/suivi.js?v=<?= (int) @filemtime(__DIR__ . '/../../js/suivi.js') ?>" data-pv="<?= $GLOBALS['suiviPv'] ?>" defer></script>
<?php endif; ?>
</body>
</html>
