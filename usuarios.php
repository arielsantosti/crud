<?php

include_once 'view/header.php';

verificaPerfil();

if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
  $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert' style='width:80%'>
            <strong><center>Usuário criado com sucesso!</center></strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
if (isset($_GET['msg']) && $_GET['msg'] == 'deletado') {
  $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert' style='width:80%'>
            <strong><center>Usuário deletado com sucesso!</center></strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

if (isset($_GET['msg']) && $_GET['msg'] == 'erro') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
            <strong><center>Não foi possível criar o usuário!</center></strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

if (isset($_GET['msg']) && $_GET['msg'] == 'erroRemover') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
            <strong><center>Não foi possível remover o usuário!</center></strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

if (isset($_GET['msg']) && $_GET['msg'] == 'erroRemoverAdmin') {
  $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:80%'>
            <strong><center>Não foi possível remover o usuário administrador!</center></strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}

?>

<main id="main" class="main">
  <h4><?= @$msg ?></h4>

  <div class="pagetitle">
    <h1>Usuários</h1><br>

  </div>

  <section class="section">

    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body" style="overflow-y: auto;">
            <h5 class="card-title">Listagem</h5> <button type="button" class="btn btn-sm btn-success" onclick="window.location.href='cadastrar-usuario.php'" style="float: right; display: inline-block; margin-top: -50px;">Novo Usuário</button>

            <!-- Table with hoverable rows -->
            <table class="table table-striped table-hover datatable" id="tabela-usuarios">
              <thead>
                <tr>
                  <th scope="col">Usuário</th>
                  <th scope="col">Nome</th>
                  <th scope="col">Perfil</th>
                  <th scope="col">Ações</th>

                </tr>
              </thead>
              <tbody>

                <?php
                $usuarios = buscaTodosUsuarios($conn);

                foreach ($usuarios as $u) {

                  $id_usuario = $u['id_usuario'];
                  $id_perfil = $u['perfil_usuario'];
                  $login_usuario = $u['login_usuario'];
                  $nome_usuario = $u['nome_usuario'];
                  $perfil_usuario = $u['perfil_usuario'];
                  $email_usuario = $u['email_usuario'];
                  $troca_senha_usuario = $u['troca_senha_usuario'];
                  $senha_usuario = $u['senha_usuario'];
                  $ativo_usuario = $u['ativo_usuario'];

                ?>

                  <tr>
                    <td> <?= $login_usuario ?> </td>
                    <td> <?= $nome_usuario ?> </td>
                    <td> <?= $perfil_usuario ?></td>
                    <td> <a class="btn btn-sm btn-primary" href="edita-usuario.php?id=<?= $id_usuario ?>"><i class="bi bi-pencil"></i></a>
                      <a href="controller/deletar-usuario.php?id=<?= $id_usuario; ?>" class="btn btn-sm btn-danger" onclick="return confirm('O usuário será excluído permanentemente!')"><i class="bi bi-trash"></i></a>
                    </td>
                  </tr>

                <?php } ?>

              </tbody>
            </table>
            <div style="margin-top: 10px;">

              <!-- Opção Excel em contrução, aguarde... -->
              <a type="button" class="btn btn-sm btn-success" href="relatorios/usuarios_excel.php" target="_blank" style="float: right; display: inline-block; margin-top: -10px; margin-left: 5px;">Excel</a>
              
              <a type="button" class="btn btn-sm btn-danger" href="relatorios/usuarios_pdf.php" target="_blank" style="float: right; display: inline-block; margin-top: -10px;">PDF</a>
            </div>
          </div>
        </div>

      </div>
    </div>

  </section>

</main><!-- End #main -->

<?php include_once 'view/footer.php'; ?>