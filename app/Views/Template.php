<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FitSpace — Gestionnaire de réservations</title>
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet" /> -->
</head>
<body>

<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 1 — ACCUEIL PUBLIC (index.php)                     ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-accueil">

  <!-- NAV -->
  <nav class="nav-public">
    <a href="#" class="brand">Fit<span>Space</span></a>
    <div class="nav-links">
      <a href="#">Nos créneaux</a>
      <a href="#">Tarifs</a>
      <a href="#page-login">Connexion</a>
      <a href="#page-inscription" class="btn-nav-primary">S'inscrire</a>
    </div>
  </nav>

  <!-- HERO -->
  <div class="hero">
    <div class="hero-eyebrow"><i class="bi bi-lightning-charge-fill"></i> Réservation en ligne</div>
    <h1>Votre espace bien-être,<br><em>réservé en 30 secondes.</em></h1>
    <p>Cours collectifs, salles et terrains disponibles 7j/7. Créez un compte gratuit et réservez votre prochain créneau.</p>
    <div class="hero-ctas">
      <a href="#page-creneaux" class="btn-hero btn-hero-primary">Voir les créneaux disponibles</a>
      <a href="#page-inscription" class="btn-hero btn-hero-outline">Créer mon compte</a>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-band">
    <div class="stat-item"><div class="num">12</div><div class="lbl">Créneaux / semaine</div></div>
    <div class="stat-item"><div class="num">3</div><div class="lbl">Types de ressources</div></div>
    <div class="stat-item"><div class="num">48h</div><div class="lbl">Délai d'annulation</div></div>
    <div class="stat-item"><div class="num">100%</div><div class="lbl">Gratuit à l'inscription</div></div>
  </div>

</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 2 — LISTE DES CRÉNEAUX (client/creneaux.php)       ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-creneaux" style="padding-top:1rem;">

  <nav class="nav-public">
    <a href="#" class="brand">Fit<span>Space</span></a>
    <div class="nav-links">
      <a href="#page-dashboard-client">Mon espace</a>
      <a href="#">Déconnexion</a>
    </div>
  </nav>

  <div class="page-section">
    <div class="section-head">
      <h2>Créneaux disponibles</h2>
      <span class="count">8 créneaux trouvés</span>
    </div>

    <!-- Filtres -->
    <div class="filter-bar">
      <button class="filter-pill active">Tous</button>
      <button class="filter-pill"><i class="bi bi-people-fill"></i> Cours collectifs</button>
      <button class="filter-pill"><i class="bi bi-door-open-fill"></i> Salles</button>
      <button class="filter-pill"><i class="bi bi-dribbble"></i> Terrains</button>
    </div>

    <!-- Grille créneaux -->
    <div class="creneaux-grid">

      <!-- Créneau 1 — disponible -->
      <div class="creneau-card">
        <div class="creneau-header">
          <span class="creneau-type type-cours"><i class="bi bi-people-fill"></i> Cours</span>
          <span style="font-size:0.75rem;color:var(--muted);">Lun 16 juin</span>
        </div>
        <p class="creneau-title">Yoga Détente</p>
        <div class="creneau-meta">
          <div class="meta-row"><i class="bi bi-clock"></i> 08h00 — 09h30</div>
          <div class="meta-row"><i class="bi bi-geo-alt"></i> Salle Zen · 2e étage</div>
        </div>
        <div>
          <div class="places-bar"><div class="places-fill" style="width:40%"></div></div>
          <div class="places-label">6 places restantes sur 10</div>
        </div>
        <a href="#" class="btn-reserver">Réserver ce créneau</a>
      </div>

      <!-- Créneau 2 — complet -->
      <div class="creneau-card full">
        <div class="creneau-header">
          <span class="creneau-type type-cours"><i class="bi bi-people-fill"></i> Cours</span>
          <span style="font-size:0.75rem;color:var(--muted);">Lun 16 juin</span>
        </div>
        <p class="creneau-title">CrossFit Intensif</p>
        <div class="creneau-meta">
          <div class="meta-row"><i class="bi bi-clock"></i> 18h00 — 19h30</div>
          <div class="meta-row"><i class="bi bi-geo-alt"></i> Salle Cross · RDC</div>
        </div>
        <div>
          <div class="places-bar"><div class="places-fill" style="width:100%;background:var(--muted)"></div></div>
          <div class="places-label">Complet — 0 place restante</div>
        </div>
        <button class="btn-reserver disabled" disabled>Complet</button>
      </div>

      <!-- Créneau 3 — salle -->
      <div class="creneau-card">
        <div class="creneau-header">
          <span class="creneau-type type-salle"><i class="bi bi-door-open-fill"></i> Salle</span>
          <span style="font-size:0.75rem;color:var(--muted);">Mar 17 juin</span>
        </div>
        <p class="creneau-title">Salle de musculation</p>
        <div class="creneau-meta">
          <div class="meta-row"><i class="bi bi-clock"></i> 10h00 — 12h00</div>
          <div class="meta-row"><i class="bi bi-geo-alt"></i> Bloc Muscu · RDC</div>
        </div>
        <div>
          <div class="places-bar"><div class="places-fill" style="width:25%"></div></div>
          <div class="places-label">3 places restantes sur 4</div>
        </div>
        <a href="#" class="btn-reserver">Réserver ce créneau</a>
      </div>

      <!-- Créneau 4 — terrain -->
      <div class="creneau-card">
        <div class="creneau-header">
          <span class="creneau-type type-terrain"><i class="bi bi-dribbble"></i> Terrain</span>
          <span style="font-size:0.75rem;color:var(--muted);">Mer 18 juin</span>
        </div>
        <p class="creneau-title">Terrain de squash</p>
        <div class="creneau-meta">
          <div class="meta-row"><i class="bi bi-clock"></i> 14h00 — 15h00</div>
          <div class="meta-row"><i class="bi bi-geo-alt"></i> Court A</div>
        </div>
        <div>
          <div class="places-bar"><div class="places-fill" style="width:50%"></div></div>
          <div class="places-label">1 place restante sur 2</div>
        </div>
        <a href="#" class="btn-reserver">Réserver ce créneau</a>
      </div>

    </div>
  </div>

  <div class="footer-public">FitSpace &copy; 2025 — Projet CodeIgniter 4 · Tous droits <span>réservés</span></div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 3 — CONNEXION (auth/login.php)                     ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-login" style="background:var(--surface);">
  <nav class="nav-public">
    <a href="#" class="brand">Fit<span>Space</span></a>
  </nav>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-logo">Fit<span>Space</span></div>
      <div class="auth-subtitle">Bienvenue ! Connectez-vous à votre espace.</div>

      <!-- Flashdata erreur CI4 -->
      <div class="flash-message flash-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        Email ou mot de passe incorrect.
      </div>

      <form>
        <div class="form-group mb-3">
          <label class="form-label">Adresse email</label>
          <input type="email" class="form-control" placeholder="votre@email.com" />
        </div>
        <div class="form-group mb-4">
          <label class="form-label">Mot de passe</label>
          <input type="password" class="form-control" placeholder="••••••••" />
        </div>
        <button type="submit" class="btn-primary-custom">Se connecter</button>
      </form>

      <hr class="auth-divider" />
      <div class="auth-footer">Pas encore de compte ? <a href="#page-inscription">Créer un compte</a></div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 4 — INSCRIPTION (auth/register.php)                ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-inscription" style="background:var(--surface);">
  <nav class="nav-public">
    <a href="#" class="brand">Fit<span>Space</span></a>
  </nav>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-logo">Fit<span>Space</span></div>
      <div class="auth-subtitle">Créez votre compte client gratuitement.</div>

      <form>
        <div class="form-grid-2 mb-3">
          <div class="form-group">
            <label class="form-label">Prénom</label>
            <input type="text" class="form-control" placeholder="Jean" />
          </div>
          <div class="form-group">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" placeholder="Dupont" />
          </div>
        </div>
        <div class="form-group mb-3">
          <label class="form-label">Adresse email</label>
          <input type="email" class="form-control" placeholder="jean.dupont@email.com" />
          <!-- Erreur de validation CI4 -->
          <small style="color:var(--accent);font-size:0.78rem;margin-top:3px;">Cet email est déjà utilisé.</small>
        </div>
        <div class="form-group mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" class="form-control" placeholder="8 caractères minimum" />
        </div>
        <div class="form-group mb-4">
          <label class="form-label">Confirmer le mot de passe</label>
          <input type="password" class="form-control" placeholder="Retapez votre mot de passe" />
        </div>
        <button type="submit" class="btn-primary-custom">Créer mon compte</button>
      </form>

      <hr class="auth-divider" />
      <div class="auth-footer">Déjà inscrit ? <a href="#page-login">Se connecter</a></div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 5 — DASHBOARD CLIENT (client/dashboard.php)        ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-dashboard-client">
  <div class="app-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span></div>

      <div class="sidebar-section">Menu</div>
      <ul class="sidebar-nav">
        <li><a href="#page-dashboard-client" class="active"><i class="bi bi-grid-1x2-fill"></i> Tableau de bord</a></li>
        <li><a href="#page-creneaux"><i class="bi bi-calendar3"></i> Voir les créneaux</a></li>
        <li>
          <a href="#page-mes-reservations">
            <i class="bi bi-bookmark-check-fill"></i> Mes réservations
            <span class="sidebar-badge urgent">2</span>
          </a>
        </li>
        <li><a href="#page-profil"><i class="bi bi-person-fill"></i> Mon profil</a></li>
      </ul>

      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar">JD</div>
          <div class="user-info">
            <div class="name">Jean Dupont</div>
            <div class="role">Client</div>
          </div>
          <a href="#page-login" style="margin-left:auto;color:rgba(255,255,255,0.3);font-size:1.1rem;" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
        </div>
      </div>
    </aside>

    <!-- CONTENU -->
    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Tableau de bord</span>
        <div class="topbar-actions">
          <a href="#page-creneaux" class="icon-btn" title="Voir les créneaux"><i class="bi bi-plus-lg"></i></a>
        </div>
      </div>

      <div class="page-content">

        <!-- Flash success -->
        <div class="flash-message flash-success">
          <i class="bi bi-check-circle-fill"></i>
          Votre réservation a bien été enregistrée. Elle est en attente de confirmation.
        </div>

        <!-- Métriques -->
        <div class="metrics-row">
          <div class="metric-card">
            <div class="metric-icon yellow"><i class="bi bi-hourglass-split"></i></div>
            <div class="metric-value">2</div>
            <div class="metric-label">En attente</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="metric-value">5</div>
            <div class="metric-label">Confirmées</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon red"><i class="bi bi-x-circle-fill"></i></div>
            <div class="metric-value">1</div>
            <div class="metric-label">Annulées</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon blue"><i class="bi bi-calendar-check"></i></div>
            <div class="metric-value">3</div>
            <div class="metric-label">À venir</div>
          </div>
        </div>

        <!-- Prochains créneaux réservés -->
        <div class="data-card">
          <div class="data-card-header">
            <h3>Mes prochaines réservations</h3>
            <a href="#page-mes-reservations" style="font-size:0.8rem;color:var(--accent);text-decoration:none;">Voir tout →</a>
          </div>
          <table class="table-custom">
            <thead>
              <tr>
                <th>Créneau</th>
                <th>Date</th>
                <th>Horaire</th>
                <th>Statut</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-name">Yoga Détente</td>
                <td class="td-muted">Lun 16 juin 2025</td>
                <td class="td-muted">08h00 – 09h30</td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td>
                  <button class="btn-sm-custom btn-cancel"><i class="bi bi-x"></i> Annuler</button>
                </td>
              </tr>
              <tr>
                <td class="td-name">Salle musculation</td>
                <td class="td-muted">Mar 17 juin 2025</td>
                <td class="td-muted">10h00 – 12h00</td>
                <td><span class="badge-statut s-confirmee">confirmée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 6 — MES RÉSERVATIONS (client/reservations.php)     ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-mes-reservations">
  <div class="app-wrapper">
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span></div>
      <ul class="sidebar-nav" style="margin-top:1rem;">
        <li><a href="#page-dashboard-client"><i class="bi bi-grid-1x2-fill"></i> Tableau de bord</a></li>
        <li><a href="#page-creneaux"><i class="bi bi-calendar3"></i> Voir les créneaux</a></li>
        <li><a href="#page-mes-reservations" class="active"><i class="bi bi-bookmark-check-fill"></i> Mes réservations</a></li>
        <li><a href="#page-profil"><i class="bi bi-person-fill"></i> Mon profil</a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar">JD</div>
          <div class="user-info"><div class="name">Jean Dupont</div><div class="role">Client</div></div>
        </div>
      </div>
    </aside>

    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Mes réservations</span>
      </div>
      <div class="page-content">
        <div class="data-card">
          <div class="data-card-header">
            <h3>Toutes mes réservations</h3>
          </div>
          <table class="table-custom">
            <thead>
              <tr><th>Ressource</th><th>Date</th><th>Horaire</th><th>Type</th><th>Statut</th><th>Action</th></tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-name">Yoga Détente</td>
                <td class="td-muted">16 juin 2025</td>
                <td class="td-muted">08h00 – 09h30</td>
                <td><span class="creneau-type type-cours" style="font-size:0.68rem;">Cours</span></td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td><button class="btn-sm-custom btn-cancel"><i class="bi bi-x"></i> Annuler</button></td>
              </tr>
              <tr>
                <td class="td-name">Salle musculation</td>
                <td class="td-muted">17 juin 2025</td>
                <td class="td-muted">10h00 – 12h00</td>
                <td><span class="creneau-type type-salle" style="font-size:0.68rem;">Salle</span></td>
                <td><span class="badge-statut s-confirmee">confirmée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
              <tr>
                <td class="td-name">CrossFit Intensif</td>
                <td class="td-muted">10 juin 2025</td>
                <td class="td-muted">18h00 – 19h30</td>
                <td><span class="creneau-type type-cours" style="font-size:0.68rem;">Cours</span></td>
                <td><span class="badge-statut s-annulee">annulée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
              <tr>
                <td class="td-name">Terrain de squash</td>
                <td class="td-muted">18 juin 2025</td>
                <td class="td-muted">14h00 – 15h00</td>
                <td><span class="creneau-type type-terrain" style="font-size:0.68rem;">Terrain</span></td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td><button class="btn-sm-custom btn-cancel"><i class="bi bi-x"></i> Annuler</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 7 — DASHBOARD ADMIN (admin/dashboard.php)          ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-dashboard-admin">
  <div class="app-wrapper">

    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span> <span style="font-size:0.6rem;background:var(--accent);color:#fff;padding:2px 6px;border-radius:4px;vertical-align:middle;">Admin</span></div>
      <div class="sidebar-section">Gestion</div>
      <ul class="sidebar-nav">
        <li><a href="#page-dashboard-admin" class="active"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a></li>
        <li>
          <a href="#page-admin-reservations">
            <i class="bi bi-bookmark-star-fill"></i> Réservations
            <span class="sidebar-badge urgent">4</span>
          </a>
        </li>
        <li><a href="#page-admin-creneaux"><i class="bi bi-calendar-week-fill"></i> Créneaux</a></li>
        <li><a href="#page-admin-clients"><i class="bi bi-people-fill"></i> Clients</a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar" style="background:#0f3460;">AD</div>
          <div class="user-info"><div class="name">Admin</div><div class="role">Administrateur</div></div>
          <a href="#page-login" style="margin-left:auto;color:rgba(255,255,255,0.3);font-size:1.1rem;"><i class="bi bi-box-arrow-right"></i></a>
        </div>
      </div>
    </aside>

    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Vue d'ensemble</span>
        <div class="topbar-actions">
          <a href="#page-admin-creneaux" class="icon-btn" title="Ajouter un créneau"><i class="bi bi-plus-lg"></i></a>
        </div>
      </div>

      <div class="page-content">

        <div class="metrics-row">
          <div class="metric-card">
            <div class="metric-icon yellow"><i class="bi bi-hourglass-split"></i></div>
            <div class="metric-value">4</div>
            <div class="metric-label">En attente</div>
            <div class="metric-trend up"><i class="bi bi-arrow-up-short"></i> +2 aujourd'hui</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="metric-value">18</div>
            <div class="metric-label">Confirmées ce mois</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon blue"><i class="bi bi-calendar-check"></i></div>
            <div class="metric-value">6</div>
            <div class="metric-label">Créneaux actifs</div>
          </div>
          <div class="metric-card">
            <div class="metric-icon red"><i class="bi bi-people-fill"></i></div>
            <div class="metric-value">31</div>
            <div class="metric-label">Clients inscrits</div>
            <div class="metric-trend up"><i class="bi bi-arrow-up-short"></i> +3 cette semaine</div>
          </div>
        </div>

        <!-- Réservations récentes -->
        <div class="data-card">
          <div class="data-card-header">
            <h3>Réservations récentes</h3>
            <a href="#page-admin-reservations" style="font-size:0.8rem;color:var(--accent);text-decoration:none;">Tout voir →</a>
          </div>
          <table class="table-custom">
            <thead>
              <tr><th>Client</th><th>Créneau</th><th>Date</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;">JD</div><span class="td-name">Jean Dupont</span></div></td>
                <td class="td-muted">Yoga Détente</td>
                <td class="td-muted">16 juin · 08h00</td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-confirm"><i class="bi bi-check"></i> Confirmer</button>
                    <button class="btn-sm-custom btn-refuse"><i class="bi bi-x"></i> Refuser</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;background:#0f3460;">MA</div><span class="td-name">Marie Andria</span></div></td>
                <td class="td-muted">CrossFit Intensif</td>
                <td class="td-muted">16 juin · 18h00</td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-confirm"><i class="bi bi-check"></i> Confirmer</button>
                    <button class="btn-sm-custom btn-refuse"><i class="bi bi-x"></i> Refuser</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;background:#1a6b39;">SR</div><span class="td-name">Soa Rabe</span></div></td>
                <td class="td-muted">Terrain squash</td>
                <td class="td-muted">18 juin · 14h00</td>
                <td><span class="badge-statut s-confirmee">confirmée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 8 — ADMIN CRÉNEAUX (admin/creneaux.php)            ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-admin-creneaux">
  <div class="app-wrapper">
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span> <span style="font-size:0.6rem;background:var(--accent);color:#fff;padding:2px 6px;border-radius:4px;vertical-align:middle;">Admin</span></div>
      <ul class="sidebar-nav" style="margin-top:1rem;">
        <li><a href="#page-dashboard-admin"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a></li>
        <li><a href="#page-admin-reservations"><i class="bi bi-bookmark-star-fill"></i> Réservations</a></li>
        <li><a href="#page-admin-creneaux" class="active"><i class="bi bi-calendar-week-fill"></i> Créneaux</a></li>
        <li><a href="#page-admin-clients"><i class="bi bi-people-fill"></i> Clients</a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar" style="background:#0f3460;">AD</div>
          <div class="user-info"><div class="name">Admin</div><div class="role">Administrateur</div></div>
        </div>
      </div>
    </aside>

    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Gestion des créneaux</span>
      </div>

      <div class="page-content">

        <!-- Flash info -->
        <div class="flash-message flash-info">
          <i class="bi bi-info-circle-fill"></i>
          Créneau mis à jour avec succès.
        </div>

        <!-- Formulaire ajout créneau -->
        <div class="form-section">
          <h3><i class="bi bi-plus-circle" style="color:var(--accent);margin-right:6px;"></i>Ajouter un créneau</h3>
          <form>
            <div class="form-grid-2" style="margin-bottom:1rem;">
              <div class="form-group">
                <label class="form-label">Ressource</label>
                <select class="select-custom">
                  <option>Salle Zen</option>
                  <option>Salle Cross</option>
                  <option>Terrain squash A</option>
                  <option>Bloc Muscu</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Nombre de places</label>
                <input type="number" class="form-control" value="10" min="1" />
              </div>
              <div class="form-group">
                <label class="form-label">Date et heure de début</label>
                <input type="datetime-local" class="form-control" value="2025-06-16T08:00" />
              </div>
              <div class="form-group">
                <label class="form-label">Date et heure de fin</label>
                <input type="datetime-local" class="form-control" value="2025-06-16T09:30" />
              </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
              <button type="submit" class="btn-submit"><i class="bi bi-plus"></i> Ajouter le créneau</button>
              <button type="reset" class="btn-secondary-custom">Réinitialiser</button>
            </div>
          </form>
        </div>

        <!-- Liste des créneaux -->
        <div class="data-card">
          <div class="data-card-header">
            <h3>Tous les créneaux</h3>
            <span style="font-size:0.8rem;color:var(--muted);">6 créneaux</span>
          </div>
          <table class="table-custom">
            <thead>
              <tr><th>Ressource</th><th>Date début</th><th>Date fin</th><th>Places dispo</th><th>Actif</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-name">Yoga Détente <span class="creneau-type type-cours" style="font-size:0.65rem;margin-left:5px;">Cours</span></td>
                <td class="td-muted">16 juin · 08h00</td>
                <td class="td-muted">16 juin · 09h30</td>
                <td>6 / 10</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">Oui</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-edit"><i class="bi bi-pencil"></i> Éditer</button>
                    <button class="btn-sm-custom btn-del"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="td-name">CrossFit Intensif <span class="creneau-type type-cours" style="font-size:0.65rem;margin-left:5px;">Cours</span></td>
                <td class="td-muted">16 juin · 18h00</td>
                <td class="td-muted">16 juin · 19h30</td>
                <td>0 / 15</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">Oui</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-edit"><i class="bi bi-pencil"></i> Éditer</button>
                    <button class="btn-sm-custom btn-del"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="td-name">Terrain squash A <span class="creneau-type type-terrain" style="font-size:0.65rem;margin-left:5px;">Terrain</span></td>
                <td class="td-muted">18 juin · 14h00</td>
                <td class="td-muted">18 juin · 15h00</td>
                <td>1 / 2</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">Oui</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-edit"><i class="bi bi-pencil"></i> Éditer</button>
                    <button class="btn-sm-custom btn-del"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PAGE 9 — ADMIN RÉSERVATIONS (admin/reservations.php)    ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-admin-reservations">
  <div class="app-wrapper">
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span> <span style="font-size:0.6rem;background:var(--accent);color:#fff;padding:2px 6px;border-radius:4px;vertical-align:middle;">Admin</span></div>
      <ul class="sidebar-nav" style="margin-top:1rem;">
        <li><a href="#page-dashboard-admin"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a></li>
        <li><a href="#page-admin-reservations" class="active"><i class="bi bi-bookmark-star-fill"></i> Réservations</a></li>
        <li><a href="#page-admin-creneaux"><i class="bi bi-calendar-week-fill"></i> Créneaux</a></li>
        <li><a href="#page-admin-clients"><i class="bi bi-people-fill"></i> Clients</a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar" style="background:#0f3460;">AD</div>
          <div class="user-info"><div class="name">Admin</div><div class="role">Administrateur</div></div>
        </div>
      </div>
    </aside>

    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Toutes les réservations</span>
      </div>

      <div class="page-content">
        <div class="data-card">
          <div class="data-card-header">
            <h3>Réservations</h3>
            <div style="display:flex;gap:8px;">
              <select class="select-custom" style="font-size:0.8rem;padding:6px 10px;">
                <option>Tous les statuts</option>
                <option>En attente</option>
                <option>Confirmée</option>
                <option>Annulée</option>
                <option>Refusée</option>
              </select>
            </div>
          </div>
          <table class="table-custom">
            <thead>
              <tr><th>Client</th><th>Créneau</th><th>Date réservation</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;">JD</div><div><div style="font-weight:600;font-size:0.875rem;">Jean Dupont</div><div style="font-size:0.75rem;color:var(--muted);">jean@email.com</div></div></div></td>
                <td><div style="font-weight:500;font-size:0.875rem;">Yoga Détente</div><div style="font-size:0.75rem;color:var(--muted);">16 juin · 08h00 – 09h30</div></td>
                <td class="td-muted">14 juin 2025 à 10h23</td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-confirm"><i class="bi bi-check"></i> Confirmer</button>
                    <button class="btn-sm-custom btn-refuse"><i class="bi bi-x"></i> Refuser</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;background:#0f3460;">MA</div><div><div style="font-weight:600;font-size:0.875rem;">Marie Andria</div><div style="font-size:0.75rem;color:var(--muted);">marie@email.com</div></div></div></td>
                <td><div style="font-weight:500;font-size:0.875rem;">CrossFit Intensif</div><div style="font-size:0.75rem;color:var(--muted);">16 juin · 18h00 – 19h30</div></td>
                <td class="td-muted">14 juin 2025 à 14h05</td>
                <td><span class="badge-statut s-attente">en attente</span></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-sm-custom btn-confirm"><i class="bi bi-check"></i> Confirmer</button>
                    <button class="btn-sm-custom btn-refuse"><i class="bi bi-x"></i> Refuser</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;background:#1a6b39;">SR</div><div><div style="font-weight:600;font-size:0.875rem;">Soa Rabe</div><div style="font-size:0.75rem;color:var(--muted);">soa@email.com</div></div></div></td>
                <td><div style="font-weight:500;font-size:0.875rem;">Terrain squash</div><div style="font-size:0.75rem;color:var(--muted);">18 juin · 14h00 – 15h00</div></td>
                <td class="td-muted">13 juin 2025 à 09h12</td>
                <td><span class="badge-statut s-confirmee">confirmée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px;"><div class="avatar" style="width:28px;height:28px;font-size:0.65rem;background:#534AB7;">TR</div><div><div style="font-weight:600;font-size:0.875rem;">Tsiry Rako</div><div style="font-size:0.75rem;color:var(--muted);">tsiry@email.com</div></div></div></td>
                <td><div style="font-weight:500;font-size:0.875rem;">Salle musculation</div><div style="font-size:0.75rem;color:var(--muted);">17 juin · 10h00 – 12h00</div></td>
                <td class="td-muted">12 juin 2025 à 16h48</td>
                <td><span class="badge-statut s-refusee">refusée</span></td>
                <td><span style="font-size:0.75rem;color:var(--muted);">—</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navigation demo entre sections -->
<script>
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
  document.querySelectorAll('.filter-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
    });
  });
</script>
</body>
</html>
