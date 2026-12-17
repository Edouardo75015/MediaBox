<?php
require_once __DIR__ . '/includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jeux = chargerJeux();
    $nouveau = [
        'id' => prochainId($jeux),
        'nom' => trim($_POST['nom']),
        'categorie' => trim($_POST['categorie']),
        'plateforme' => trim($_POST['plateforme']),
        'prix' => (float)$_POST['prix'],
        'note' => (int)$_POST['note'],
        'statut' => trim($_POST['statut']),
        'image' => trim($_POST['image']),
        'description' => trim($_POST['description'])
    ];
    $jeux[] = $nouveau;
    sauvegarderJeux($jeux);
    header('Location: index.php?msg=ajoute');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un jeu — MediaBox</title>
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
        <h1>Ajouter un jeu</h1>
        <form method="POST">
            <label>Nom du jeu</label>
            <input type="text" name="nom" required>

            <div class="row">
                <div>
                    <label>Catégorie</label>
                    <select name="categorie">
                        <option value="Action / Aventure">Action / Aventure</option>
                        <option value="RPG">RPG</option>
                        <option value="FPS">FPS</option>
                        <option value="Sport">Sport</option>
                        <option value="Stratégie">Stratégie</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div>
                    <label>Statut</label>
                    <select name="statut">
                        <option value="À faire">À faire</option>
                        <option value="En cours">En cours</option>
                        <option value="Terminé">Terminé</option>
                    </select>
                </div>
            </div>

            <label>Plateforme (ex: PC / PS5 / Xbox)</label>
            <input type="text" name="plateforme" required>

            <div class="row">
                <div>
                    <label>Prix (€) — 0 pour gratuit</label>
                    <input type="number" step="0.01" min="0" name="prix" value="0" required>
                </div>
                <div>
                    <label>Note (/20)</label>
                    <input type="number" min="0" max="20" name="note" value="15" required>
                </div>
            </div>

            <label>URL de l'image (optionnel)</label>
            <input type="url" name="image" placeholder="https://...">

            <label>Description</label>
            <textarea name="description" rows="3"></textarea>

            <div class="btns">
                <a href="index.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Ajouter le jeu</button>
            </div>
        </form>
    </div>
</body>
</html>