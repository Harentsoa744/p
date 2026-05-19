<?php
echo view('_parts/header');
?>

<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  ADMIN CLIENTS (admin/clients.php)                       ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-admin-clients">
  <div class="app-wrapper">
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span> <span style="font-size:0.6rem;background:var(--accent);color:#fff;padding:2px 6px;border-radius:4px;vertical-align:middle;">Admin</span></div>
      <ul class="sidebar-nav" style="margin-top:1rem;">
        <li><a href="/admin"><i class="bi bi-speedometer2"></i> Vue d'ensemble</a></li>
        <li><a href="/admin/reservations"><i class="bi bi-bookmark-star-fill"></i> Réservations</a></li>
        <li><a href="/admin/creneaux"><i class="bi bi-calendar-week-fill"></i> Créneaux</a></li>
        <li><a href="/admin/clients" class="active"><i class="bi bi-people-fill"></i> Clients</a></li>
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
        <span class="topbar-title">Gestion des clients</span>
      </div>

      <div class="page-content">
        <div class="data-card">
          <div class="data-card-header">
            <h3>Tous les clients</h3>
            <span style="font-size:0.8rem;color:var(--muted);">31 clients</span>
          </div>
          <table class="table-custom">
            <thead>
              <tr><th>Nom complet</th><th>Email</th><th>Inscription</th><th>Réservations</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-name">Jean Dupont</td>
                <td class="td-muted">jean@email.com</td>
                <td class="td-muted">14 juin 2025</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">5 réservations</span></td>
                <td>
                  <a href="#" class="btn-sm-custom btn-edit"><i class="bi bi-eye"></i> Voir</a>
                </td>
              </tr>
              <tr>
                <td class="td-name">Marie Andria</td>
                <td class="td-muted">marie@email.com</td>
                <td class="td-muted">10 juin 2025</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">3 réservations</span></td>
                <td>
                  <a href="#" class="btn-sm-custom btn-edit"><i class="bi bi-eye"></i> Voir</a>
                </td>
              </tr>
              <tr>
                <td class="td-name">Soa Rabe</td>
                <td class="td-muted">soa@email.com</td>
                <td class="td-muted">8 juin 2025</td>
                <td><span class="badge-statut s-confirmee" style="font-size:0.68rem;">2 réservations</span></td>
                <td>
                  <a href="#" class="btn-sm-custom btn-edit"><i class="bi bi-eye"></i> Voir</a>
                </td>
              </tr>
              <tr>
                <td class="td-name">Tsiry Rako</td>
                <td class="td-muted">tsiry@email.com</td>
                <td class="td-muted">5 juin 2025</td>
                <td><span class="badge-statut s-attente" style="font-size:0.68rem;">1 réservation</span></td>
                <td>
                  <a href="#" class="btn-sm-custom btn-edit"><i class="bi bi-eye"></i> Voir</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<?php echo view('_parts/footer'); ?>
