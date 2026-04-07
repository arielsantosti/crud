<?php

include_once 'view/header.php';

verificaPerfil();

$id_usuario = $_GET['id'];
$usuario = buscaUsuarioPerfil($conn, $id_usuario);
foreach ($usuario as $u) {

  $id_usuario = $u['id_usuario'];
  $id_perfil = $u['perfil_usuario'];
  $login_usuario = $u['login_usuario'];
  $nome_usuario = $u['nome_usuario'];
  $perfil_usuario = $u['perfil_usuario'];
  $email_usuario = $u['email_usuario'];
  $troca_senha_usuario = $u['troca_senha_usuario'];
  $senha_usuario = $u['senha_usuario'];
  $ativo_usuario = $u['ativo_usuario'];

}

//var_dump($resultado);
if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
  $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert' style='width:80%'>
              <strong><center>Alterado com sucesso!</center></strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
if (isset($_GET['msg']) && $_GET['msg'] == 'erro') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
              <strong><center>Erro ao alterar!</center></strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

if (isset($_GET['msg']) && $_GET['msg'] == 'erroPerfilAdmin') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
              <strong><center>O usuário administrador deve permanecer ativo e com perfil de administrador!</center></strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

if(isset($_GET['msg']) && $_GET['msg'] == 'erroDuplicidade') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
              <strong><center>Erro ao alterar, login ou e-mail já existente!</center></strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

?>

<main id="main" class="main">
  <h4><?= @$msg ?></h4>

  <div class="pagetitle">
    <h1>Editar Usuário</h1><br>

  </div><!-- End Page Title -->

  <section class="section profile">
    <div class="row">

      <div class="col-xl-8">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
            <ul class="nav nav-tabs nav-tabs-bordered">

              <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-overview">Visualizar</button>
              </li>

              <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-edit">Editar</button>
              </li>

            </ul>
            <div class="tab-content pt-2">

              <div class="tab-pane fade profile-overview" id="profile-overview">

                <h5 class="card-title">Detalhes do perfil</h5>

                <div class="row">
                  <div class="col-lg-2 col-md-4 label ">Nome</div>
                  <div class="col-lg-9 col-md-8"><?= $nome_usuario ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-2 col-md-4 label">Login</div>
                  <div class="col-lg-9 col-md-8"><?= $login_usuario ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-2 col-md-4 label">E-mail</div>
                  <div class="col-lg-9 col-md-8"><?= $email_usuario ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-2 col-md-4 label">Perfil</div>
                  <div class="col-lg-9 col-md-8"><?= $perfil_usuario ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-2 col-md-4 label">Ativo</div>
                  <div class="col-lg-9 col-md-8"><?php if ($ativo_usuario == 1) {
                                                    echo '<i class="bi bi-check-lg text-success"></i>';
                                                    $checked = 'checked';
                                                  } else {
                                                    echo '<i class="bi bi-x-lg text-danger"></i>';
                                                  } ?></div>
                </div>

              </div>

              <div class="tab-pane fade show active profile-edit pt-3" id="profile-edit">

                <!-- Profile Edit Form -->
                <form action="controller/altera-perfil.php" method="POST">

                  <input name="id_usuario" type="hidden" class="form-control bg-light" id="id_usuario" value="<?= $id_usuario ?>" readonly>

                  <div class="row mb-3">
                    <label for="nome" class="col-md-4 col-lg-2 col-form-label">Nome</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="nome_usuario" type="text" class="form-control" id="nome" value="<?= $nome_usuario ?>">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="login" class="col-md-4 col-lg-2 col-form-label">Login</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="login_usuario" type="text" class="form-control" id="login" value="<?= $login_usuario ?>">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="email" class="col-md-4 col-lg-2 col-form-label">E-mail</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="email_usuario" type="text" class="form-control" id="email" value="<?= $email_usuario ?>">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label class="col-sm-4 col-lg-2 form-check-label" for="gridCheck1">Ativo</label>
                    <div class="col-md-8 col-lg-9">

                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="gridCheck1" name="ativo_usuario" <?= @$checked ?>>
                      </div>

                    </div>
                  </div>

                  <div class="row mb-3">
                    <label class="col-sm-4 col-lg-2 form-check-label">Perfil</label>
                    <div class="col-md-8 col-lg-9">
                      <select class="form-select" aria-label="" name="perfil_usuario">
                        <option selected><?= $perfil_usuario ?></option>
                        <option value="1">ADMINISTRADOR</option>
                        <option value="2">COMUM</option>
                      </select>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="senha" class="col-md-4 col-lg-2 col-form-label">Senha</label>
                    <div class="col-md-8 col-lg-9">
                      <input type="password" class="form-control" id="senha" name="senha_usuario" placeholder="****" minlength="3" >
                    <i id="olho" style="float:right ; margin-top:-30px; width: 25px; cursor: pointer;" class="bi bi-eye olho"></i>
                    </div>
                  </div>

                  <br>

                  <center><a href="usuarios.php" class="btn btn-light btn-sm btn-acoes-y">Voltar</a> <button type="submit" class="btn btn-acoes btn-sm">Salvar Alterações</button></center>
              </div>
              </form><!-- End Profile Edit Form -->

            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>

</main><!-- End #main -->

<?php include_once 'view/footer.php'; ?>

<script>
  document.getElementById('olho').addEventListener('mousedown', function() {
    document.getElementById('senha').type = 'text';
  });

  document.getElementById('olho').addEventListener('mouseup', function() {
    document.getElementById('senha').type = 'password';
  });

  // Para que o password não fique exposto apos mover a imagem.
  document.getElementById('olho').addEventListener('mousemove', function() {
    document.getElementById('senha').type = 'password';
  });
</script>