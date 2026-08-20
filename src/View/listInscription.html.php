<?php
    $inscriptions = $inscriptions ?? [];
    $classes = $classes ?? [];
    $statut = $statut ?? [];
    $nbr = $nbr ?? count($inscriptions);
    $filters = $filters ?? new FilterSearch(0, 0, '');
    $page = $page ?? 1;
    $totalPages = $totalPages ?? 1;

    // Conserve les filtres actifs dans les liens de pagination
    $baseParams = [
        'classe_id' => $filters->classe_id,
        'statut_id' => $filters->statut_id,
        'search'    => $filters->search
    ] ?? [];

    //  $anne = $anne;
    // var_dump($anne); die;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Élèves & Inscriptions - École Primaire Al Amal</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- FontAwesome CDN pour les icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Font: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#f8faf9] text-gray-800 min-h-screen">

  <!-- TOPBAR -->
  <header class="bg-white border-b border-gray-100 px-8 py-3 flex items-center justify-between text-xs text-gray-500 font-semibold tracking-wide uppercase">
    <div>
      <span>École Primaire Al Amal</span>
    </div>
    <div class="flex items-center space-x-4 normal-case">
      <!-- Badge Année -->
      <span class="flex items-center bg-gray-50 border border-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-medium">
        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span>
        <?=$anne->getAnneeInterval()?>
      </span>

      <!-- Cloche Notifications -->
      <button type="button" class="p-2 border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50">
        <i class="fa-regular fa-bell"></i>
      </button>

      <!-- Profil Utilisateur -->
      <div class="flex items-center space-x-3 pl-2">
        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">
          FF
        </div>
        <div class="text-left leading-tight">
          <p class="font-bold text-gray-900 text-xs"><?=$user?></p>
          <p class="text-[10px] text-gray-400 font-normal">Administrateur d'établissement</p>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENU PRINCIPAL -->
  <main class="max-w-7xl mx-auto px-8 py-6">

    <!-- HEADER DE PAGE -->
    <div class="mb-6">
      <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-700">Scolarité</span>
      <div class="flex items-center justify-between mt-1">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Élèves & inscriptions</h1>
          <p class="text-xs text-gray-500 mt-1">Gérez le dossier de l'élève de son admission jusqu'à sa sortie de l'établissement.</p>
        </div>
        <a href="#" class="bg-[#0b5c38] hover:bg-[#08482c] text-white px-4 py-2.5 rounded-lg text-xs font-semibold flex items-center space-x-2 shadow-sm transition">
          <i class="fa-solid fa-plus"></i>
          <span>Inscrire un élève</span>
        </a>
      </div>
    </div>

    <!-- CARTES D'ACTIONS RAPIDES -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <!-- Inscription -->
      <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center justify-between shadow-sm hover:shadow transition cursor-pointer">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-gray-900">Inscription</h4>
            <p class="text-[11px] text-gray-400">Créer un nouveau dossier</p>
          </div>
        </div>
        <i class="fa-solid fa-arrow-right text-gray-300 text-xs"></i>
      </div>

      <!-- Réinscription -->
      <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center justify-between shadow-sm hover:shadow transition cursor-pointer">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
            <i class="fa-solid fa-file-signature"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-gray-900">Réinscription</h4>
            <p class="text-[11px] text-gray-400">Passage à la nouvelle année</p>
          </div>
        </div>
        <i class="fa-solid fa-arrow-right text-gray-300 text-xs"></i>
      </div>

      <!-- Transfert entrant -->
      <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center justify-between shadow-sm hover:shadow transition cursor-pointer">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
            <i class="fa-solid fa-right-to-bracket"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-gray-900">Transfert entrant</h4>
            <p class="text-[11px] text-gray-400">Élève venant d'une autre école</p>
          </div>
        </div>
        <i class="fa-solid fa-arrow-right text-gray-300 text-xs"></i>
      </div>

      <!-- Transfert sortant -->
      <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center justify-between shadow-sm hover:shadow transition cursor-pointer">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
            <i class="fa-solid fa-right-from-bracket"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-gray-900">Transfert sortant</h4>
            <p class="text-[11px] text-gray-400">Archiver un départ</p>
          </div>
        </div>
        <i class="fa-solid fa-arrow-right text-gray-300 text-xs"></i>
      </div>
    </div>

    <!-- RECHERCHE ET FILTRES (FORMULAIRE UNIQUE DE SOUMISSION) -->
    <form action="<?=WEB_ROUTE?>" method="GET" class="mb-4">
      <div class="flex flex-col lg:flex-row items-center justify-between gap-3">
        
        <!-- Input Recherche Texte -->
        <div class="relative w-full lg:w-1/2">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs">
            <i class="fa-solid fa-magnifying-glass"></i>
          </span>
          <input 
            type="text" 
            name="search" 
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
            placeholder="Nom, matricule ou responsable..." 
            class="w-full pl-9 pr-4 py-2 bg-white border border-gray-200 rounded-lg text-xs placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-emerald-600 shadow-sm"
          >
        </div>

        <!-- Filtres Selects & Boutons -->
        <div class="flex flex-wrap items-center space-x-2 w-full lg:w-auto justify-end">
          
          <!-- Select Classe -->
          <select name="classe_id" class="bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 focus:outline-none shadow-sm">
            <option value="">Toutes les classes</option>
            <?php foreach ($classes as $classe): ?>
              <option value="<?= $classe->getId() ?>" <?= (($_GET['classe_id'] ?? '') == $classe->getId()) ? 'selected' : '' ?>>
                <?= $classe->getNomNiveau() ?>
              </option>
            <?php endforeach; ?>
          </select>

          <!-- Select Statut -->
          <select name="statut_id" class="bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 focus:outline-none shadow-sm">
            <option value="">Tous les statuts</option>
            <?php foreach ($statut as $stat): ?>
              <option value="<?= $stat->getId() ?>" <?= (($_GET['statut_id'] ?? '') == $stat->getId()) ? 'selected' : '' ?>>
                <?= $stat->getNom() ?>
              </option>
            <?php endforeach; ?>
          </select>

          <!-- Bouton Soumettre / Filtrer -->
          <button type="submit" class="bg-[#0b5c38] hover:bg-[#08482c] text-white px-3 py-2 rounded-lg text-xs font-semibold flex items-center space-x-1 shadow-sm transition">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Filtrer</span>
          </button>

          <!-- Bouton Réinitialiser -->
          <a href="<?=WEB_ROUTE?>" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded-lg text-xs font-semibold transition">
            <i class="fa-solid fa-rotate-left text-[10px]"></i>
          </a>

          <!-- Compteur -->
          <span class="text-xs text-gray-500 font-medium pl-2"><?= $nbr ?> élève(s)</span>
        </div>

      </div>
    </form>

    <!-- TABLEAU DES ÉLÈVES -->
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 text-[10px] font-extrabold uppercase text-gray-400 bg-gray-50/50">
            <th class="py-3 px-4">Élève</th>
            <th class="py-3 px-4">Matricule</th>
            <th class="py-3 px-4">Classe</th>
            <th class="py-3 px-4">Établissement</th>
            <th class="py-3 px-4">Responsable</th>
            <th class="py-3 px-4">Statut</th>
            <th class="py-3 px-4 text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-xs">

        <?php if (!empty($inscriptions)): ?>
          <?php foreach ($inscriptions as $inscription): 
            $prenom = $inscription->getEleve()->getPrenom();
            $nom = $inscription->getEleve()->getNom();
            $initiales = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
            
            // Gestion de la couleur dynamique selon le statut
            $statutNom = mb_strtolower($inscription->getStatut()->getNom());
            $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-100 dot-emerald-500';
            $dotColor = 'bg-emerald-500';
            
            if (str_contains($statutNom, 'attente')) {
                $badgeColor = 'bg-amber-50 text-amber-700 border-amber-100';
                $dotColor = 'bg-amber-500';
            } elseif (str_contains($statutNom, 'non') || str_contains($statutNom, 'refus')) {
                $badgeColor = 'bg-red-50 text-red-600 border-red-100';
                $dotColor = 'bg-red-500';
            }
          ?>
            <tr class="hover:bg-gray-50/50">
              <td class="py-3 px-4">
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 rounded-md bg-emerald-50 text-emerald-800 font-bold flex items-center justify-center text-xs">
                    <?= $initiales ?>
                  </div>
                  <div>
                    <p class="font-bold text-gray-900"><?= htmlspecialchars($prenom . " " . $nom) ?></p>
                    <p class="text-[10px] text-gray-400">
                      Né(e) le <?= $inscription->getEleve()->getDateNaiss() ? $inscription->getEleve()->getDateNaiss()->format('Y-m-d') : 'N/A' ?>
                    </p>
                  </div>
                </div>
              </td>
              <td class="py-3 px-4 text-gray-500 font-medium"><?= htmlspecialchars($inscription->getEleve()->getMatricule()) ?></td>
              <td class="py-3 px-4">
                <p class="font-bold text-gray-900"><?= htmlspecialchars($inscription->getClasse()->getNomClasse()) ?></p>
                <p class="text-[10px] text-gray-400"><?= htmlspecialchars($inscription->getClasse()->getNomNiveau()) ?></p>
              </td>
              <td class="py-3 px-4 text-gray-500 font-medium"><?= htmlspecialchars($inscription->getEtablissement()->getNom()) ?></td>
              <td class="py-3 px-4">
                <p class="font-bold text-gray-900"><?= htmlspecialchars($inscription->getEleve()->getTuteur()->getNom()) ?></p>
                <p class="text-[10px] text-gray-400"><?= htmlspecialchars($inscription->getEleve()->getTuteur()->getTelephone()) ?></p>
              </td>
              <td class="py-3 px-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border <?= $badgeColor ?>">
                  <span class="w-1.5 h-1.5 <?= $dotColor ?> rounded-full mr-1.5"></span>
                  <?= htmlspecialchars($inscription->getStatut()->getNom()) ?>
                </span>
              </td>
              <td class="py-3 px-4 text-right">
                <a href="#" class="w-7 h-7 rounded-full bg-gray-50 hover:bg-gray-100 inline-flex items-center justify-center text-gray-500 ml-auto transition">
                  <i class="fa-regular fa-eye text-xs"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="py-6 text-center text-gray-400">
              Aucun élève trouvé pour ces critères.
            </td>
          </tr>
        <?php endif; ?>

        </tbody>
      </table>
    </div>

    <!-- FOOTER DU TABLEAU -->
    <div class="flex items-center justify-between mt-4">
      <p class="text-[11px] text-gray-400 font-medium">Dossiers synchronisés et sauvegardés</p>
      
      <!-- Pagination -->
      <div class="flex items-center space-x-1">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(array_merge($baseParams, ['page' => $page - 1])) ?>"
             class="w-7 h-7 bg-white border border-gray-200 text-gray-500 rounded-md text-xs font-bold flex items-center justify-center hover:bg-gray-50 transition">
            <i class="fa-solid fa-chevron-left"></i>
          </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php if ($i === $page): ?>
            <span class="w-7 h-7 bg-[#0b5c38] text-white rounded-md text-xs font-bold flex items-center justify-center shadow-sm">
              <?= $i ?>
            </span>
          <?php else: ?>
            <a href="?<?= http_build_query(array_merge($baseParams, ['page' => $i])) ?>"
               class="w-7 h-7 bg-white border border-gray-200 text-gray-600 rounded-md text-xs font-bold flex items-center justify-center hover:bg-gray-50 transition">
              <?= $i ?>
            </a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <a href="?<?= http_build_query(array_merge($baseParams, ['page' => $page + 1])) ?>"
             class="w-7 h-7 bg-white border border-gray-200 text-gray-500 rounded-md text-xs font-bold flex items-center justify-center hover:bg-gray-50 transition">
            <i class="fa-solid fa-chevron-right"></i>
          </a>
        <?php endif; ?>
      </div>
    </div>

  </main>

</body>
</html>