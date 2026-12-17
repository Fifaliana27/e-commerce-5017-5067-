<?php
$nomProduit   = htmlspecialchars((string) ($produit['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
$descProduit  = nl2br(htmlspecialchars((string) ($produit['description'] ?? ''), ENT_QUOTES, 'UTF-8'));
$prixFlottant = (float) ($produit['prix'] ?? 0);
$prixFormate  = '$' . number_format($prixFlottant, 2, '.', '');
$categorieId  = (int) ($produit['categorie_id'] ?? 0);
$categorieNom = htmlspecialchars((string) ($produit['categorie_nom'] ?? 'Collection'), ENT_QUOTES, 'UTF-8');

$photoBrute   = (string) ($produit['photo'] ?? $produit['image'] ?? 'assets/images/men-02.jpg');
$photoUrl     = str_starts_with($photoBrute, '/') || str_starts_with($photoBrute, 'assets/')
    ? '/' . ltrim($photoBrute, '/')
    : '/assets/images/' . ltrim($photoBrute, '/');
$photoEscapee = htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8');
?>

<section class="conteneur" style="padding-top:32px;padding-bottom:16px">
    <nav aria-label="Fil d'Ariane" style="font-size:14px;color:var(--texte-2)">
        <a href="/">Accueil</a>
        <span> / </span>
        <a href="/produits">Produits</a>
        <span> / </span>
        <span><?= $nomProduit ?></span>
    </nav>
</section>

<section class="conteneur" style="padding-top:24px;padding-bottom:72px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(420px,100%),1fr));gap:48px;align-items:start">
    <div>
        <img src="<?= $photoEscapee ?>" alt="<?= $nomProduit ?>" style="width:100%;aspect-ratio:4/5;object-fit:cover;border-radius:6px">
    </div>

    <div style="display:flex;flex-direction:column;gap:20px">
        <?php if ($categorieId > 0): ?>
            <a href="/categorie/<?= $categorieId ?>" style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);font-weight:700;align-self:flex-start">
                <?= $categorieNom ?>
            </a>
        <?php else: ?>
            <span style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);font-weight:700">
                <?= $categorieNom ?>
            </span>
        <?php endif; ?>

        <h1 class="titre-section" style="font-size:44px"><?= $nomProduit ?></h1>

        <div style="font-size:24px;font-weight:700"><?= htmlspecialchars($prixFormate, ENT_QUOTES, 'UTF-8') ?></div>

        <p style="margin:0;color:var(--texte-2);line-height:1.6"><?= $descProduit ?></p>

        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:16px;padding-top:12px;border-top:1.5px solid var(--texte)">
            <div style="display:inline-flex;align-items:center;border:1.5px solid var(--texte);border-radius:999px;overflow:hidden">
                <button type="button" id="btn-moins" aria-label="Diminuer la quantité" style="width:42px;height:42px;border:0;background:transparent;font:inherit;font-weight:700;cursor:pointer">−</button>
                <input type="text" id="quantite" value="1" readonly style="width:44px;text-align:center;border:0;background:transparent;font:inherit;font-weight:700">
                <button type="button" id="btn-plus" aria-label="Augmenter la quantité" style="width:42px;height:42px;border:0;background:transparent;font:inherit;font-weight:700;cursor:pointer">+</button>
            </div>

            <div>
                <span>Total : </span>
                <strong id="total-prix"><?= htmlspecialchars($prixFormate, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        </div>
    </div>
</section>

<section class="conteneur" style="padding-top:48px;padding-bottom:96px;border-top:1.5px solid var(--texte)">
    <h2 class="titre-section" style="margin-bottom:40px">Vous aimerez aussi</h2>

    <div class="grille--4">
        <?php foreach ($autres as $autre): ?>
            <?php
            $autreId     = (int) ($autre['id'] ?? 0);
            $autreNom    = htmlspecialchars((string) ($autre['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
            $autrePrix   = '$' . number_format((float) ($autre['prix'] ?? 0), 2, '.', '');
            $autrePhoto  = (string) ($autre['photo'] ?? $autre['image'] ?? 'assets/images/men-01.jpg');
            $autreImgUrl = str_starts_with($autrePhoto, '/') || str_starts_with($autrePhoto, 'assets/')
                ? '/' . ltrim($autrePhoto, '/')
                : '/assets/images/' . ltrim($autrePhoto, '/');
            ?>
            <a href="/produit/<?= $autreId ?>" class="carte-produit">
                <img src="<?= htmlspecialchars($autreImgUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $autreNom ?>">
                <span class="carte-produit__infos">
                    <span class="carte-produit__titre"><?= $autreNom ?></span>
                    <span class="carte-produit__prix"><?= htmlspecialchars($autrePrix, ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<script>
(function () {
    var q = 1, price = <?= (float) $produit['prix'] ?>;
    var inputQte = document.getElementById('quantite');
    var totalEl = document.getElementById('total-prix');
    var btnMoins = document.getElementById('btn-moins');
    var btnPlus = document.getElementById('btn-plus');

    function majAffichage() {
        if (inputQte) {
            inputQte.value = q;
        }
        if (totalEl) {
            totalEl.textContent = '$' + (q * price).toFixed(2);
        }
    }

    if (btnMoins) {
        btnMoins.addEventListener('click', function () {
            if (q > 1) {
                q--;
                majAffichage();
            }
        });
    }

    if (btnPlus) {
        btnPlus.addEventListener('click', function () {
            q++;
            majAffichage();
        });
    }

    majAffichage();
})();
</script>