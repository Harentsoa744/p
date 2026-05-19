<?php
echo view('_parts/header');
?>

<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  CONNEXION (auth/login.php)                              ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-login" style="background:var(--surface);">
  <nav class="nav-public">
    <a href="/" class="brand">Fit<span>Space</span></a>
  </nav>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-logo">Fit<span>Space</span></div>
      <div class="auth-subtitle">Bienvenue ! Connectez-vous à votre espace.</div>

      <?php if(session()->getFlashdata('error')): ?>
      <div class="flash-message flash-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <?php echo session()->getFlashdata('error'); ?>
      </div>
      <?php endif; ?>

      <form action="/auth/authenticate" method="post">
        <?php echo csrf_field(); ?>
        
        <div class="form-group mb-3">
          <label class="form-label">Adresse email</label>
          <input type="email" name="email" class="form-control" placeholder="votre@email.com" value="<?php echo old('email'); ?>" />
        </div>
        <div class="form-group mb-4">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" />
        </div>
        <button type="submit" class="btn-primary-custom">Se connecter</button>
      </form>

      <hr class="auth-divider" />
      <div class="auth-footer">Pas encore de compte ? <a href="/inscription">Créer un compte</a></div>
    </div>
  </div>
</section>

<?php echo view('_parts/footer'); ?>
