<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/fonctions.php';

$jeux = chargerJeux();
$prixTotal = 0;
foreach ($jeux as $jeu) {
    $prixTotal += (float)$jeu['prix'];
}
$noteMoyenne = count($jeux) > 0 ? array_sum(array_column($jeux, 'note')) / count($jeux) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediaBox — Jeux Vidéo</title>
    <style>
        :root {
            --bg: #0f1115;
            --surface: #171a21;
            --surface-2: #1f242e;
            --border: #2a313e;
            --text: #eef1f5;
            --muted: #98a2b3;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --green: #22c55e;
            --amber: #f59e0b;
            --red: #ef4444;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: rgba(15, 17, 21, 0.94);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .brand { font-size: 20px; font-weight: 700; color: var(--text); text-decoration: none; }
        .brand span { color: var(--accent); }
        nav { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        nav button, nav a {
            background: transparent;
            border: 1px solid transparent;
            color: var(--muted);
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        nav button:hover, nav a:hover { color: var(--text); background: var(--surface-2); }
        nav button.active { color: var(--text); background: var(--surface-2); border-color: var(--border); }
        nav a.btn-add { background: var(--accent); color: #fff; font-weight: 600; margin-left: 6px; }
        nav a.btn-add:hover { background: var(--accent-hover); }

        .container { max-width: 1200px; margin: 26px auto; padding: 0 20px; }

        .msg {
            background: rgba(34, 197, 94, 0.14);
            border: 1px solid rgba(34, 197, 94, 0.4);
            color: #86efac;
            padding: 11px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 16px;
        }
        .stat-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; }
        .stat-value { font-size: 22px; font-weight: 700; margin-top: 2px; }

        .toolbar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 22px;
        }
        .toolbar-top { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .toolbar input[type="text"], .toolbar select {
            background: var(--bg);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 9px 12px;
            font-size: 13.5px;
            outline: none;
        }
        .toolbar input[type="text"] { flex: 1; min-width: 200px; }
        .toolbar input[type="text"]:focus, .toolbar select:focus { border-color: var(--accent); }
        .check-wrap { display: flex; align-items: center; gap: 6px; font-size: 13.5px; color: var(--muted); cursor: pointer; }
        .btn-reset {
            background: var(--surface-2);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 9px 13px;
            font-size: 13px;
            cursor: pointer;
        }
        .cats {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }
        .cat-btn {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12.5px;
            cursor: pointer;
        }
        .cat-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        .section-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px; }
        .section-head h2 { font-size: 18px; font-weight: 600; }
        .section-head span { font-size: 13px; color: var(--muted); }

        .grille { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 18px; }
        .carte {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.15s ease, border-color 0.15s ease;
        }
        .carte:hover { transform: translateY(-3px); border-color: #3f4a5e; }
        .thumb { position: relative; height: 170px; background: #0b0d11; }
        .thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .note-badge {
            position: absolute; top: 10px; right: 10px;
            background: rgba(15, 17, 21, 0.85);
            border: 1px solid rgba(255,255,255,0.12);
            color: #fff; font-size: 12.5px; font-weight: 700;
            padding: 3px 8px; border-radius: 5px;
        }
        .statut-badge {
            position: absolute; bottom: 10px; left: 10px;
            font-size: 11.5px; font-weight: 600;
            padding: 3px 8px; border-radius: 4px;
            background: rgba(15, 17, 21, 0.85);
        }
        .st-termine { color: var(--green); border: 1px solid rgba(34,197,94,0.4); }
        .st-encours { color: var(--amber); border: 1px solid rgba(245,158,11,0.4); }
        .st-afaire { color: #cbd5e1; border: 1px solid rgba(203,213,225,0.3); }

        .carte-body { padding: 15px; display: flex; flex-direction: column; flex: 1; gap: 8px; }
        .meta-line { display: flex; justify-content: space-between; font-size: 12px; color: var(--muted); }
        .cat-pill { color: #93c5fd; font-weight: 600; }
        .carte h3 { font-size: 16.5px; font-weight: 600; color: var(--text); }
        .desc { font-size: 13px; color: var(--muted); flex: 1; }
        .prix { font-size: 17px; font-weight: 700; color: var(--text); }
        .prix.free { color: var(--green); }

        .actions { display: flex; gap: 6px; padding-top: 12px; border-top: 1px solid var(--border); margin-top: 4px; }
        .actions a, .actions button {
            flex: 1; padding: 7px 8px; border-radius: 6px;
            font-size: 12.5px; font-weight: 500; text-align: center;
            text-decoration: none; cursor: pointer;
            border: 1px solid var(--border);
            background: var(--surface-2); color: var(--text);
        }
        .actions button:hover, .actions a:hover { background: #2a313e; }
        .btn-fav.saved { background: rgba(59, 130, 246, 0.18); border-color: var(--accent); color: #93c5fd; }
        .btn-del:hover { background: rgba(239, 68, 68, 0.16); border-color: var(--red); color: #fca5a5; }

        .pagination { margin-top: 26px; display: flex; justify-content: center; gap: 6px; }
        .pagination button {
            background: var(--surface); color: var(--text);
            border: 1px solid var(--border);
            padding: 7px 13px; border-radius: 6px; font-size: 13px; cursor: pointer;
        }
        .pagination button.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .pagination button:disabled { opacity: 0.4; cursor: default; }

        .vide {
            text-align: center; padding: 40px 20px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 8px; color: var(--muted); display: none;
        }
        footer {
            margin-top: 50px; border-top: 1px solid var(--border);
            padding: 20px; text-align: center; font-size: 12.5px; color: var(--muted);
        }
    </style>
</head>
<body>

<header>
    <div class="nav-inner">
        <a href="index.php" class="brand">Media<span>Box</span></a>
        <nav>
            <button type="button" class="active" data-vue="tous" onclick="changerVue('tous', this)">Catalogue</button>
            <button type="button" data-vue="top" onclick="changerVue('top', this)">Top Notes</button>
            <button type="button" data-vue="gratuits" onclick="changerVue('gratuits', this)">Gratuits</button>
            <button type="button" data-vue="favoris" onclick="changerVue('favoris', this)">Ma Liste (<span id="nbFav">0</span>)</button>
            <a href="ajouter.php" class="btn-add">+ Ajouter</a>
        </nav>
    </div>
</header>

<main class="container">

    <?php if (isset($_GET['msg'])): ?>
        <div class="msg">
            <?php
                if ($_GET['msg'] === 'ajoute') echo 'Jeu ajouté à la bibliothèque.';
                elseif ($_GET['msg'] === 'modifie') echo 'Jeu modifié avec succès.';
                elseif ($_GET['msg'] === 'supprime') echo 'Jeu supprimé de la bibliothèque.';
            ?>
        </div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Jeux affichés</div>
            <div class="stat-value"><span id="nbAffiches"><?= count($jeux) ?></span> / <?= count($jeux) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Note moyenne</div>
            <div class="stat-value"><?= number_format($noteMoyenne, 1, ',', ' ') ?>/20</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Valeur collection</div>
            <div class="stat-value"><?= number_format($prixTotal, 2, ',', ' ') ?> €</div>
        </div>
    </div>

    <div class="toolbar">
        <div class="toolbar-top">
            <input type="text" id="recherche" placeholder="Rechercher un titre...">
            <select id="plateforme">
                <option value="">Toutes plateformes</option>
                <option value="PC">PC</option>
                <option value="PS5">PS5</option>
                <option value="Xbox">Xbox</option>
                <option value="Switch">Switch</option>
            </select>
            <select id="statut">
                <option value="">Tous statuts</option>
                <option value="À faire">À faire</option>
                <option value="En cours">En cours</option>
                <option value="Terminé">Terminé</option>
            </select>
            <select id="tri">
                <option value="defaut">Tri par défaut</option>
                <option value="prix-asc">Prix croissant</option>
                <option value="prix-desc">Prix décroissant</option>
                <option value="note-desc">Meilleure note</option>
                <option value="nom-asc">Nom (A-Z)</option>
            </select>
            <label class="check-wrap">
                <input type="checkbox" id="gratuit"> Gratuits
            </label>
            <button type="button" class="btn-reset" onclick="resetFiltres()">Réinitialiser</button>
        </div>

        <div class="cats">
            <button type="button" class="cat-btn active" data-cat="">Tous</button>
            <button type="button" class="cat-btn" data-cat="Action / Aventure">Action / Aventure</button>
            <button type="button" class="cat-btn" data-cat="RPG">RPG</button>
            <button type="button" class="cat-btn" data-cat="FPS">FPS</button>
            <button type="button" class="cat-btn" data-cat="Sport">Sport</button>
            <button type="button" class="cat-btn" data-cat="Stratégie">Stratégie</button>
            <button type="button" class="cat-btn" data-cat="Autre">Autre</button>
        </div>
    </div>

    <div class="section-head">
        <h2 id="titreListe">Catalogue complet</h2>
        <span id="infoPage">Page 1</span>
    </div>

    <div class="vide" id="aucunJeu">Aucun jeu ne correspond à ta recherche.</div>

    <div class="grille" id="grille">
        <?php foreach ($jeux as $i => $jeu):
            $stClass = 'st-afaire';
            if ($jeu['statut'] === 'Terminé') $stClass = 'st-termine';
            elseif ($jeu['statut'] === 'En cours') $stClass = 'st-encours';
            $img = !empty($jeu['image']) ? $jeu['image'] : 'https://placehold.co/600x300/171a21/98a2b3?text=Jeu';
        ?>
            <article class="carte"
                 data-id="<?= (int)$jeu['id'] ?>"
                 data-ordre="<?= $i ?>"
                 data-nom="<?= e(strtolower($jeu['nom'])) ?>"
                 data-categorie="<?= e($jeu['categorie']) ?>"
                 data-plateforme="<?= e($jeu['plateforme']) ?>"
                 data-statut="<?= e($jeu['statut']) ?>"
                 data-prix="<?= (float)$jeu['prix'] ?>"
                 data-note="<?= (int)$jeu['note'] ?>">

                <div class="thumb">
                    <img src="<?= e($img) ?>" alt="<?= e($jeu['nom']) ?>" onerror="this.onerror=null; this.src='https://placehold.co/600x300/171a21/98a2b3?text=' + encodeURIComponent(this.alt);">
                    <span class="note-badge"><?= (int)$jeu['note'] ?>/20</span>
                    <span class="statut-badge <?= $stClass ?>"><?= e($jeu['statut']) ?></span>
                </div>

                <div class="carte-body">
                    <div class="meta-line">
                        <span class="cat-pill"><?= e($jeu['categorie']) ?></span>
                        <span><?= e($jeu['plateforme']) ?></span>
                    </div>
                    <h3><?= e($jeu['nom']) ?></h3>
                    <?php if (!empty($jeu['description'])): ?>
                        <p class="desc"><?= e($jeu['description']) ?></p>
                    <?php endif; ?>
                    <span class="prix <?= $jeu['prix'] == 0 ? 'free' : '' ?>">
                        <?= $jeu['prix'] == 0 ? 'Gratuit' : number_format((float)$jeu['prix'], 2, ',', ' ') . ' €' ?>
                    </span>
                    <div class="actions">
                        <button type="button" class="btn-fav" data-fav="<?= (int)$jeu['id'] ?>" onclick="toggleFav(<?= (int)$jeu['id'] ?>)">Favori</button>
                        <a href="modifier.php?id=<?= (int)$jeu['id'] ?>">Modifier</a>
                        <a href="supprimer.php?id=<?= (int)$jeu['id'] ?>" class="btn-del" onclick="return confirm('Supprimer ce jeu ?');">Supprimer</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="pagination" id="pagination"></div>
</main>

<footer>MediaBox — Bibliothèque de jeux vidéo</footer>

<script>
    const PAR_PAGE = 6;
    let page = 1;
    let vue = 'tous';
    let catActive = '';
    let favoris = JSON.parse(localStorage.getItem('gz_fav') || '[]');

    const elRecherche = document.getElementById('recherche');
    const elPlat = document.getElementById('plateforme');
    const elStatut = document.getElementById('statut');
    const elTri = document.getElementById('tri');
    const elGratuit = document.getElementById('gratuit');
    const grille = document.getElementById('grille');

    function majFavoris() {
        document.getElementById('nbFav').textContent = favoris.length;
        document.querySelectorAll('.btn-fav').forEach(btn => {
            const id = parseInt(btn.dataset.fav);
            if (favoris.includes(id)) {
                btn.classList.add('saved');
                btn.textContent = 'Sauvegardé';
            } else {
                btn.classList.remove('saved');
                btn.textContent = 'Favori';
            }
        });
    }

    function toggleFav(id) {
        favoris = favoris.includes(id) ? favoris.filter(x => x !== id) : [...favoris, id];
        localStorage.setItem('gz_fav', JSON.stringify(favoris));
        majFavoris();
        if (vue === 'favoris') filtrer();
    }

    function changerVue(nouvelleVue, btn) {
        vue = nouvelleVue;
        page = 1;
        document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        const titres = { tous: 'Catalogue complet', top: 'Top Notes (18/20 et +)', gratuits: 'Jeux gratuits', favoris: 'Ma Liste' };
        document.getElementById('titreListe').textContent = titres[vue];
        elGratuit.checked = (vue === 'gratuits');
        filtrer();
    }

    function filtrer() {
        const txt = elRecherche.value.trim().toLowerCase();
        const plat = elPlat.value.toLowerCase();
        const stat = elStatut.value;
        const gratuitOnly = elGratuit.checked;
        const tri = elTri.value;

        const cartes = Array.from(grille.querySelectorAll('.carte'));
        cartes.sort((a, b) => {
            if (tri === 'prix-asc') return parseFloat(a.dataset.prix) - parseFloat(b.dataset.prix);
            if (tri === 'prix-desc') return parseFloat(b.dataset.prix) - parseFloat(a.dataset.prix);
            if (tri === 'note-desc') return parseInt(b.dataset.note) - parseInt(a.dataset.note);
            if (tri === 'nom-asc') return a.dataset.nom.localeCompare(b.dataset.nom);
            return parseInt(a.dataset.ordre) - parseInt(b.dataset.ordre);
        });

        const okList = [];
        cartes.forEach(c => {
            grille.appendChild(c);
            c.style.display = 'none';
            const id = parseInt(c.dataset.id);
            const prix = parseFloat(c.dataset.prix);
            const note = parseInt(c.dataset.note);

            let ok = true;
            if (vue === 'top' && note < 18) ok = false;
            if (vue === 'gratuits' && prix > 0) ok = false;
            if (vue === 'favoris' && !favoris.includes(id)) ok = false;
            if (txt !== '' && !c.dataset.nom.includes(txt)) ok = false;
            if (catActive !== '' && c.dataset.categorie !== catActive) ok = false;
            if (plat !== '' && !c.dataset.plateforme.toLowerCase().includes(plat)) ok = false;
            if (stat !== '' && c.dataset.statut !== stat) ok = false;
            if (gratuitOnly && prix > 0) ok = false;
            if (ok) okList.push(c);
        });

        const nbPages = Math.max(1, Math.ceil(okList.length / PAR_PAGE));
        if (page > nbPages) page = nbPages;
        const debut = (page - 1) * PAR_PAGE;
        okList.slice(debut, debut + PAR_PAGE).forEach(c => c.style.display = 'flex');

        document.getElementById('nbAffiches').textContent = okList.length;
        document.getElementById('infoPage').textContent = 'Page ' + page + ' / ' + nbPages;
        document.getElementById('aucunJeu').style.display = okList.length === 0 ? 'block' : 'none';
        afficherPages(nbPages);
    }

    function afficherPages(nbPages) {
        const div = document.getElementById('pagination');
        div.innerHTML = '';
        if (nbPages <= 1) return;

        const prev = document.createElement('button');
        prev.textContent = 'Précédent';
        prev.disabled = (page === 1);
        prev.onclick = () => { page--; filtrer(); window.scrollTo({ top: 0, behavior: 'smooth' }); };
        div.appendChild(prev);

        for (let i = 1; i <= nbPages; i++) {
            const b = document.createElement('button');
            b.textContent = i;
            if (i === page) b.classList.add('active');
            b.onclick = () => { page = i; filtrer(); window.scrollTo({ top: 0, behavior: 'smooth' }); };
            div.appendChild(b);
        }

        const next = document.createElement('button');
        next.textContent = 'Suivant';
        next.disabled = (page === nbPages);
        next.onclick = () => { page++; filtrer(); window.scrollTo({ top: 0, behavior: 'smooth' }); };
        div.appendChild(next);
    }

    elRecherche.addEventListener('input', () => { page = 1; filtrer(); });
    elPlat.addEventListener('change', () => { page = 1; filtrer(); });
    elStatut.addEventListener('change', () => { page = 1; filtrer(); });
    elTri.addEventListener('change', () => { page = 1; filtrer(); });
    elGratuit.addEventListener('change', () => { page = 1; filtrer(); });

    document.querySelectorAll('.cat-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            catActive = this.dataset.cat;
            page = 1;
            filtrer();
        });
    });

    function resetFiltres() {
        elRecherche.value = '';
        elPlat.value = '';
        elStatut.value = '';
        elTri.value = 'defaut';
        elGratuit.checked = false;
        catActive = '';
        page = 1;
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('.cat-btn[data-cat=""]').classList.add('active');
        changerVue('tous', document.querySelector('nav button[data-vue="tous"]'));
    }

    majFavoris();
    filtrer();
</script>
</body>
</html>