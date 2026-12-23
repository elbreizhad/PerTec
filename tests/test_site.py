"""Tests du site Pertec : python3 tests/test_site.py
Données dans un dossier temporaire, faux serveur SMTP local : aucun e-mail ne part, rien n'est lu en production."""
import base64, concurrent.futures, datetime, email, email.policy, hashlib, hmac, http.cookiejar, json, os, re, shutil
import socket, subprocess, tempfile, threading, time, unittest, urllib.error, urllib.parse, urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SITE = ROOT / "site-html"
SECRET = "secret-de-test-long"


def port_libre():
    with socket.socket() as s:
        s.bind(("127.0.0.1", 0))
        return s.getsockname()[1]


class FauxSmtp:
    def __init__(self):
        self.messages, self.commandes = [], []
        self.s = socket.create_server(("127.0.0.1", 0))
        self.port = self.s.getsockname()[1]
        threading.Thread(target=self.boucle, daemon=True).start()

    def boucle(self):
        while True:
            c, _ = self.s.accept()
            threading.Thread(target=self.client, args=(c,), daemon=True).start()

    def client(self, c):
        f = c.makefile("rwb")
        def dire(x): f.write(x + b"\r\n"); f.flush()
        dire(b"220 test"); auth = 0; dest = ""
        while ligne := f.readline():
            l = ligne.rstrip(b"\r\n"); u = l.upper(); self.commandes.append(l.decode(errors="replace"))
            if auth: auth -= 1; dire(b"334 x" if auth else b"235 ok")
            elif u.startswith(b"AUTH"): auth = 2; dire(b"334 x")
            elif u.startswith(b"RCPT"):
                dest = l.decode().split("<")[1].rstrip(">")
                dire(b"550 inconnu" if dest.startswith("refus") else b"250 ok")
            elif u.startswith(b"DATA"):
                dire(b"354 go"); brut = b""
                while (l := f.readline()) != b".\r\n": brut += l[1:] if l.startswith(b"..") else l
                self.messages.append((dest, email.message_from_bytes(brut, policy=email.policy.default))); dire(b"250 ok")
            elif u.startswith(b"QUIT"): dire(b"221 bye"); break
            else: dire(b"250 ok")
        c.close()


class PasDeRedirection(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a): return None


class Navigateur:
    def __init__(self, base):
        self.base, self.jar = base, http.cookiejar.CookieJar()
        self.o = urllib.request.build_opener(PasDeRedirection, urllib.request.HTTPCookieProcessor(self.jar))

    def __call__(self, chemin, data=None, headers={}):
        if isinstance(data, dict): data = urllib.parse.urlencode(data).encode()
        try: r = self.o.open(urllib.request.Request(self.base + chemin, data, headers), timeout=60)
        except urllib.error.HTTPError as e: r = e
        self.headers = r.headers
        return r.status, r.read().decode(errors="replace")

    def session(self): return next((c.value for c in self.jar if c.name == "PHPSESSID"), None)


class TestSite(unittest.TestCase):
    MDP = "mot-de-passe-de-test"

    def setUp(self):
        self.smtp = FauxSmtp()
        self.tmp = Path(tempfile.mkdtemp()); self.data = self.tmp / "data"; self.data.mkdir()
        self.ecrire("settings.json", {"site_name": "Pertec", "site_url": "https://pertec.fr", "contact_email": "contact@test.invalid",
            "smtp_host": "127.0.0.1", "smtp_port": str(self.smtp.port), "smtp_user": "u", "smtp_pass": "p", "smtp_from": "contact@test.invalid", "smtp_from_name": "Pertec"})
        (self.data / "config.local.php").write_text(f"<?php define('ADMIN_USER','admin'); define('ADMIN_PASS','{self.MDP}');")
        self.env = {**os.environ, "PERTEC_DATA_DIR": str(self.data), "PHP_CLI_SERVER_WORKERS": "6", "DEPLOY_SECRET": SECRET}
        port = port_libre(); self.base = f"http://127.0.0.1:{port}"
        self.php = subprocess.Popen(["php", "-d", "sendmail_path=/bin/true", "-S", f"127.0.0.1:{port}", str(ROOT / "tests/router.php")],
            cwd=SITE, env=self.env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, start_new_session=True)
        for _ in range(100):
            try: socket.create_connection(("127.0.0.1", port), 1).close(); break
            except OSError: time.sleep(.05)

    def tearDown(self):
        os.killpg(self.php.pid, 15); self.php.wait(); shutil.rmtree(self.tmp)

    def ecrire(self, nom, d): (self.data / nom).parent.mkdir(exist_ok=True); (self.data / nom).write_text(json.dumps(d))
    def lire(self, nom): return json.loads((self.data / nom).read_text())

    def executer(self, code):
        r = subprocess.run(["php", "-d", "sendmail_path=/bin/true", "-r", code], cwd=SITE, env=self.env, capture_output=True, text=True, timeout=60)
        self.assertEqual(r.returncode, 0, r.stdout + r.stderr)
        return r.stdout

    def admin(self):
        n = Navigateur(self.base); n("/admin/index.php"); avant = n.session()
        self.assertEqual(n("/admin/index.php", {"username": "admin", "password": self.MDP})[0], 302)
        self.assertNotEqual(avant, n.session(), "l'identifiant de session doit changer à la connexion")
        return n

    def contact(self, **champs):
        n = Navigateur(self.base); html = n("/contact")[1]
        jeton = re.search(r'name="csrf_token" value="([^"]+)"', html)[1]
        return n("/contact-handler.php", {"csrf_token": jeton, "nom": "Test", "email": "visiteur@test.invalid", "telephone": "0600000000", **champs})

    # --- E-mails
    def test_contact_sans_injection(self):
        piege = "bonjour\r\n.\r\nMAIL FROM:<x@test.invalid>\r\nRCPT TO:<tiers@test.invalid>\r\nDATA\r\nSubject: injecté\r\n\r\nx\r\n.\r\nfin"
        code, r = self.contact(message=piege, nom="Zoé\r\nBcc: tiers@test.invalid")
        self.assertEqual(code, 200, r)
        self.assertEqual([d for d, _ in self.smtp.messages], ["contact@test.invalid", "visiteur@test.invalid"])
        m = self.smtp.messages[0][1]
        self.assertIsNone(m["Bcc"]); self.assertIn("fin", m.get_content()); self.assertIn("Zoé", str(m["Reply-To"]))
        self.assertTrue(m["Message-ID"])

    def test_piece_jointe_et_html(self):
        self.executer("require 'admin/mailer.php'; require 'includes/data.php'; exit((new PertecMailer(pertec_settings()))->send('a@test.invalid','Devis é','Bonjour é','b@test.invalid','<p>é</p>',[['nom'=>'d.pdf','type'=>'application/pdf','contenu'=>'%PDF']]) ? 0 : 1);")
        m = self.smtp.messages[0][1]
        self.assertEqual(m["Subject"], "Devis é")
        self.assertEqual(m.get_body(("plain",)).get_content().strip(), "Bonjour é")
        self.assertEqual(next(m.iter_attachments()).get_content(), b"%PDF")

    def test_prospection(self):
        code = """require 'includes/prospection.php'; $s=pertec_settings();
            $p=['code'=>'pabc234','email'=>'%s','etape'=>'todo','envois'=>[],'historique'=>[]];
            $id=prospection_envoyer_mail($p,'Votre site','Voir pertec.fr/devis',true,$s,$err); if(!$id){echo $err;exit;}
            prospection_noter_envoi($p,$id,'Votre site','x',true,'admin',false);
            prospection_envoyer_mail($p,'Re: Votre site','relance',true,$s,$err);"""
        self.executer(code % "ok@test.invalid")
        a, b = (m for _, m in self.smtp.messages)
        self.assertEqual(b["In-Reply-To"], a["Message-ID"]); self.assertIn("mailto:contact@test.invalid", a["List-Unsubscribe"])
        # Adresse refusée : échec avec la raison, pas de second canal
        self.assertIn("550", self.executer(code % "refus@test.invalid"))

    # --- Données
    def test_messages_simultanes_et_encodage(self):
        vieux = (datetime.date.today() - datetime.timedelta(days=4 * 365)).strftime("%d/%m/%Y 10:00")
        self.ecrire("messages.json", [{"date": vieux, "nom": "Ancien"}, {"date": "?", "nom": "Sans date"}])
        with concurrent.futures.ThreadPoolExecutor(8) as ex:
            rs = list(ex.map(lambda i: self.contact(nom=f"N{i}", message=b"\xff\xfe" if i == 3 else "ok")[0], range(8)))
        self.assertEqual(rs, [200] * 8)
        noms = [m["nom"] for m in self.lire("messages.json")]
        self.assertEqual(sorted(noms), sorted(["Sans date"] + [f"N{i}" for i in range(8)]))
        self.assertNotIn("ip", self.lire("messages.json")[-1])

    # --- Admin
    def test_connexion_limitee(self):
        n = Navigateur(self.base)
        codes = [n("/admin/index.php", {"username": "admin", "password": "faux"})[0] for _ in range(6)]
        self.assertEqual(codes, [200] * 5 + [429])
        self.assertEqual(n("/admin/index.php", {"username": "admin", "password": self.MDP})[0], 429)

    def test_cookie(self):
        n = Navigateur(self.base); n("/admin/index.php"); c = n.headers["Set-Cookie"].lower()
        self.assertIn("httponly", c); self.assertIn("samesite=lax", c)

    def test_pages_et_jeton(self):
        n = self.admin()
        for p in ["dashboard", "stats", "visiteurs", "prospection", "prospection.php?vue=envois", "articles", "messages", "devis", "estimations", "outils-pro", "assistant", "settings", "mot-de-passe"]:
            code, html = n("/admin/" + (p if ".php" in p else p + ".php"))
            self.assertEqual(code, 200, p); self.assertNotRegex(html, r"<b>(Warning|Fatal error|Deprecated|Notice)</b>", p)
        avant = self.lire("settings.json")
        self.assertEqual(n("/admin/settings.php", {"contact_email": "pirate@test.invalid"})[0], 403)
        self.assertEqual(self.lire("settings.json"), avant)
        html = n("/admin/settings.php")[1]; jeton = re.search(r'name="jeton" value="(\w+)"', html)[1]
        self.assertEqual(n("/admin/settings.php", {"jeton": jeton, "contact_email": "neuf@test.invalid"})[0], 200)
        self.assertEqual(self.lire("settings.json")["contact_email"], "neuf@test.invalid")

    def test_suppression(self):
        for page, fic in [("messages", "messages.json"), ("estimations", "estimations.json")]:
            self.ecrire(fic, [{"date": "01/12/2026 10:00", "nom": x, "email": x, "creation": 1, "mensuel": 1, "telephone": ""} for x in "ABC"])
            n = self.admin(); n(f"/admin/{page}.php?delete=0"); self.assertEqual(len(self.lire(fic)), 3)
            html = n(f"/admin/{page}.php?view=1")[1]; self.assertTrue(self.lire(fic)[1]["read"])
            d = {k: re.search(rf'name="{k}" value="(\w+)"', html)[1] for k in ("jeton", "action", "empreinte")}
            self.assertEqual(n(f"/admin/{page}.php", d)[0], 302)
            self.assertEqual([m["nom"] for m in self.lire(fic)], ["A", "C"])

    def test_mot_de_passe_origine(self):
        (self.data / "config.local.php").unlink(); n = Navigateur(self.base)
        n("/admin/index.php", {"username": "admin", "password": "pertec2024"})
        n("/admin/dashboard.php"); self.assertEqual(n.headers["Location"], "mot-de-passe.php")
        jeton = re.search(r'name="jeton" value="(\w+)"', n("/admin/mot-de-passe.php")[1])[1]
        r = n("/admin/mot-de-passe.php", {"jeton": jeton, "actuel": "pertec2024", "nouveau": "un-nouveau-long", "confirmation": "un-nouveau-long"})[1]
        self.assertIn("Mot de passe changé", r); self.assertEqual(n("/admin/dashboard.php")[0], 200)
        m = Navigateur(self.base)
        self.assertEqual(m("/admin/index.php", {"username": "admin", "password": "pertec2024"})[0], 200)
        self.assertEqual(m("/admin/index.php", {"username": "admin", "password": "un-nouveau-long"})[0], 302)

    # --- Déploiement (refus et ping seulement)
    def test_deploiement(self):
        if (SITE / "deploy.config.php").exists(): self.skipTest("configuration locale présente")
        n = Navigateur(self.base); corps = b'{"zen":"x"}'
        signe = "sha256=" + hmac.new(SECRET.encode(), corps, hashlib.sha256).hexdigest()
        h = {"X-GitHub-Event": "ping", "Content-Type": "application/json"}
        self.assertEqual(n("/deploy.php")[0], 403); self.assertEqual(n("/deploy.php?secret=CHANGEZ_MOI")[0], 403)
        self.assertEqual(n("/deploy.php", corps, {**h, "X-Hub-Signature-256": "sha256=0"})[0], 403)
        self.assertEqual(n("/deploy.php", corps, {**h, "X-Hub-Signature-256": signe}), (200, "pong"))

    # --- Pages publiques
    def test_telephone(self):
        n = Navigateur(self.base)
        for page in ("/", "/contact", "/mentions-legales", "/tarifs", "/devis", "/politique-confidentialite"):
            self.assertIn('href="tel:+33637104052"', n(page)[1], page)
        self.assertRegex(n("/")[1], r'(?s)class="barre-mobile".*?tel:\+33637104052.*?href="/devis".*?href="/contact"')
        self.assertIn('"telephone": "+33637104052"', n("/")[1])
        self.assertIn("06 37 10 40 52", n("/llms")[1])
        self.assertEqual(self.contact(message="Bonjour")[0], 200)
        self.assertIn("06 37 10 40 52", dict(self.smtp.messages)["visiteur@test.invalid"].get_content())

    def test_devis_immediat(self):
        """Le prix s'affiche en ligne : aucun texte visible ne doit annoncer un devis « sous 24 h »."""
        fautes = []
        for f in SITE.rglob("*.php"):
            if "vendor" in f.parts or "admin" in f.parts:
                continue
            for l in f.read_text(encoding="utf-8").split("\n"):
                if "$pageDescription" not in l and "$pageTitle" not in l and re.search(r"(?i)devis gratuit (sous |en )?24 ?h", l):
                    fautes.append(f.name)
        self.assertEqual(fautes, [])

    def test_liens_vers_devis(self):
        code = ("require 'includes/suivi.php'; echo json_encode([array_map('suivi_vers_devis', "
                "['/devis','/devis?x=1','/devis-detaille','/contact#a','tel:','/tarifs','/devis-exemple']), "
                "array_map('suivi_saisie_contact', ['db-form','devis-form','contact-form','recherche'])]);")
        r = subprocess.run(["php", "-r", code], cwd=SITE, capture_output=True, text=True, check=True)
        self.assertEqual(json.loads(r.stdout), [[True] * 5 + [False] * 2, [True] * 3 + [False]])

    def test_pages_publiques(self):
        n = Navigateur(self.base); plan = n("/sitemap.php")[1]
        urls = re.findall(r"<loc>https://pertec\.fr([^<]*)</loc>", plan); self.assertGreater(len(urls), 50)
        def verifier(u):
            code, html = Navigateur(self.base)(u or "/")
            return u, code, bool(re.search(r"<b>(Warning|Fatal error|Deprecated|Notice)</b>", html))
        with concurrent.futures.ThreadPoolExecutor(6) as ex:
            self.assertEqual([r for r in ex.map(verifier, urls) if r[1] != 200 or r[2]], [])


if __name__ == "__main__":
    unittest.main()
