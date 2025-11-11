<?php include 'views/layout/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Login</h2>
    <form method="post" action="controllers/AuthController.php?action=login">
      <div class="mb-3"><label>Email</label><input required name="email" type="email" class="form-control"></div>
      <div class="mb-3"><label>Senha</label><input required name="password" type="password" class="form-control"></div>
      <button class="btn btn-primary">Entrar</button>
    </form>
  </div>
</div>
<?php include 'views/layout/footer.php'; ?>
