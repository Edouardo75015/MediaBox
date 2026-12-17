<?php
require_once __DIR__ . '/includes/fonctions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$jeu = trouverJeuParId($id);

if (!$jeu) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jeux = chargerJeux();
    foreach ($jeux as &$item) {
        if ((int)$item['id'] === $id) {
            $item['nom'] = trim($_POST['nom']);
            $item['categorie'] = trim($_POST['categorie']);
            $item['plateforme'] = trim($_POST['plateforme']);
            $item['prix'] = (float)$_POST['prix'];
            $item['note'] = (int)$_POST['note'];
            $item['statut'] = trim($_POST['statut']);
            $item['image'] = trim($_POST['image']);
            $item['description'] = trim($_POST['description']);
            break;
        }
    }
    unset($item);
    sauvegarderJeux($jeux);
    header('Location: index.php?msg=modifie');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un jeu — MediaBox</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #0f1115; color: #eef1f5; padding: 40px 20px;
        }
        .card {
            max-width: 560px; margin: 0 auto;
            background: #171a21; border: 1px solid #2a313e;
            border-radius: 10px; padding: 26px;
        }
        h1 { font-size: 21px; margin-bottom: 18px; }
        label { display: block; font-size: 13px; color: #98a2b3; margin-top: 12px; margin-bottom: 5px; }
        input, select, textarea {
            width: 100%; background: #0f1115; color: #eef1f5;
            border: 1px solid #2a313e; border-radius: 6px;
            padding: 10px 12px; font-size: 14px; outline: none;
        }
        input:focus, select:focus, textarea:focus { border-color: #3b82f6; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .btns { display: flex; gap: 10px; margin-top: 22px; }
        .btn {
            flex: 1; padding: 11px; border-radius: 6px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            text-align: center; text-decoration: none; border: none;
        }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-primary:hover { background: #2563eb; }
        .btn-secondary { background: #1f242e; color: #eef1f5; border: 1px solid #2a313e; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Modifier : <?= e($jeu['nom']) ?></h1>
        <form method="POST">
            <label>Nom du jeu</label>
            <input type="text" name="nom" value="<?= e($jeu['nom']) ?>" required>

            <div class="row">
                <div>
                    <label>Catégorie</label>
                    <select name="categorie">
                        <?php foreach (['Action / Aventure', 'RPG', 'FPS', 'Sport', 'Stratégie', 'Autre'] as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= $jeu['categorie'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Statut</label>
                    <select name="statut">
                        <?php foreach (['À faire', 'En cours', 'Terminé'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $jeu['statut'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label>Plateforme</label>
            <input type="text" name="plateforme" value="<?= e($jeu['plateforme']) ?>" required>

            <div class="row">
                <div>
                    <label>Prix (€)</label>
                    <input type="number" step="0.01" min="0" name="prix" value="<?= (float)$jeu['prix'] ?>" required>
                </div>
                <div>
                    <label>Note (/20)</label>
                    <input type="number" min="0" max="20" name="note" value="<?= (int)$jeu['note'] ?>" required>
                </div>
            </div>

            <label>URL de l'image</label>
            <input type="url" name="image" value="<?= e($jeu['image']) ?>">

            <label>Description</label>
            <textarea name="description" rows="3"><?= e($jeu['description']) ?></textarea>

            <div class="btns">
                <a href="index.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</body>
</html>