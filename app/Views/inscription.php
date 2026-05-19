<?php
echo view('_parts/header');
?>

<!-- ╔══════════════════════════════════════════════════════════╗ -->
<!-- ║  INSCRIPTION (auth/register.php)                         ║ -->
<!-- ╚══════════════════════════════════════════════════════════╝ -->

<section id="page-inscription" style="background:var(--surface);">
  <nav class="nav-public">
    <a href="/" class="brand">Fit<span>Space</span></a>
  </nav>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-logo">Fit<span>Space</span></div>
      <div class="auth-subtitle">Créez votre compte client gratuitement.</div>

      <?php if(isset($validation)): ?>
        <div class="flash-message flash-error">
          <i class="bi bi-exclamation-circle-fill"></i>
          <?php echo $validation->listErrors(); ?>
        </div>
      <?php endif; ?>

      <form action="/auth/register" method="post">
        <?php echo csrf_field(); ?>
        
        <div class="form-grid-2 mb-3">
          <div class="form-group">
            <label class="form-label">Prénom</label>
            <input type="text" name="firstname" class="form-control" placeholder="Jean" value="<?php echo old('firstname'); ?>" />
          </div>
          <div class="form-group">
            <label class="form-label">Nom</label>
            <input type="text" name="lastname" class="form-control" placeholder="Dupont" value="<?php echo old('lastname'); ?>" />
          </div>
        </div>
        <div class="form-group mb-3">
          <label class="form-label">Adresse email</label>
          <input type="email" name="email" class="form-control" placeholder="jean.dupont@email.com" value="<?php echo old('email'); ?>" />
          <?php if(isset($validation) && $validation->hasError('email')): ?>
            <small style="color:var(--accent);font-size:0.78rem;margin-top:3px;"><?php echo $validation->getError('email'); ?></small>
          <?php endif; ?>
        </div>
        <div class="form-group mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="8 caractères minimum" />
          <?php if(isset($validation) && $validation->hasError('password')): ?>
            <small style="color:var(--accent);font-size:0.78rem;margin-top:3px;"><?php echo $validation->getError('password'); ?></small>
          <?php endif; ?>
        </div>
        <div class="form-group mb-4">
          <label class="form-label">Confirmer le mot de passe</label>
          <input type="password" name="password_confirm" class="form-control" placeholder="Retapez votre mot de passe" />
        </div>
        <button type="submit" class="btn-primary-custom">Créer mon compte</button>
      </form>

      <hr class="auth-divider" />
      <div class="auth-footer">Déjà inscrit ? <a href="/login">Se connecter</a></div>
    </div>
  </div>
</section>

<?php echo view('_parts/footer'); ?>
