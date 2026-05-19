<?php
echo view('_parts/header');
?>

<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  PROFIL CLIENT (client/profile.php)                      ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-profil">
  <div class="app-wrapper">
    <aside class="sidebar">
      <div class="sidebar-logo">Fit<span>Space</span></div>
      <ul class="sidebar-nav" style="margin-top:1rem;">
        <li><a href="/dashboard"><i class="bi bi-grid-1x2-fill"></i> Tableau de bord</a></li>
        <li><a href="/creneaux"><i class="bi bi-calendar3"></i> Voir les créneaux</a></li>
        <li><a href="/reservations"><i class="bi bi-bookmark-check-fill"></i> Mes réservations</a></li>
        <li><a href="/profile" class="active"><i class="bi bi-person-fill"></i> Mon profil</a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="avatar"><?php echo strtoupper(substr(session('user')['firstname'] ?? 'U', 0, 1) . substr(session('user')['lastname'] ?? 'U', 0, 1)); ?></div>
          <div class="user-info">
            <div class="name"><?php echo session('user')['firstname'] . ' ' . session('user')['lastname']; ?></div>
            <div class="role">Client</div>
          </div>
        </div>
      </div>
    </aside>

    <div class="main-content">
      <div class="topbar">
        <span class="topbar-title">Mon profil</span>
      </div>
      <div class="page-content">
        
        <?php if(session()->getFlashdata('success')): ?>
        <div class="flash-message flash-success">
          <i class="bi bi-check-circle-fill"></i>
          <?php echo session()->getFlashdata('success'); ?>
        </div>
        <?php endif; ?>

        <div class="form-section">
          <h3>Mes informations</h3>
          <form action="/profile/update" method="post">
            <?php echo csrf_field(); ?>
            
            <div class="form-grid-2 mb-3">
              <div class="form-group">
                <label class="form-label">Prénom</label>
                <input type="text" name="firstname" class="form-control" value="<?php echo session('user')['firstname'] ?? ''; ?>" />
              </div>
              <div class="form-group">
                <label class="form-label">Nom</label>
                <input type="text" name="lastname" class="form-control" value="<?php echo session('user')['lastname'] ?? ''; ?>" />
              </div>
            </div>
            <div class="form-group mb-4">
              <label class="form-label">Adresse email</label>
              <input type="email" name="email" class="form-control" value="<?php echo session('user')['email'] ?? ''; ?>" />
            </div>
            <button type="submit" class="btn-submit"><i class="bi bi-check"></i> Enregistrer les modifications</button>
          </form>
        </div>

        <hr style="margin:2rem 0;border:none;border-top:1px solid var(--border);">

        <div class="form-section">
          <h3>Changer le mot de passe</h3>
          <form action="/profile/change-password" method="post">
            <?php echo csrf_field(); ?>
            
            <div class="form-group mb-3">
              <label class="form-label">Mot de passe actuel</label>
              <input type="password" name="current_password" class="form-control" />
            </div>
            <div class="form-group mb-3">
              <label class="form-label">Nouveau mot de passe</label>
              <input type="password" name="new_password" class="form-control" />
            </div>
            <div class="form-group mb-4">
              <label class="form-label">Confirmer le nouveau mot de passe</label>
              <input type="password" name="new_password_confirm" class="form-control" />
            </div>
            <button type="submit" class="btn-submit"><i class="bi bi-lock"></i> Changer le mot de passe</button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<?php echo view('_parts/footer'); ?>
