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
            <a type="button" class="btn btn-sm btn-danger" href="relatorios/usuarios_pdf.php" target="_blank" style="float: right; display: inline-block; margin-top: -10px;">PDF</a>


            <button onclick="carregarUsuarios()">Atualizar Lista</button>

            <table class="table table-hover">
              <thead>
                <tr>
                  <th scope="col">Usuário</th>
                  <th scope="col">Nome</th>
                  <th scope="col">Perfil</th>
                  <th scope="col">Ações</th>

                </tr>
              </thead>
              <tbody id="tabelaUsuarios">
                <tr>
                  <td colspan="3">Carregando...</td>
                </tr>
              </tbody>
            </table>

            <script>
              async function carregarUsuarios() {
                const tabela = document.getElementById("tabelaUsuarios");

                try {
                  const r = await fetch("api/lista_usuarios.php", {
                    cache: "no-store"
                  });
                  const data = await r.json();

                  if (!data.sucesso) {
                    tabela.innerHTML = `<tr><td colspan="3">Erro ao carregar.</td></tr>`;
                    return;
                  }

                  if (data.usuarios.length === 0) {
                    tabela.innerHTML = `<tr><td colspan="3">Nenhum usuário encontrado.</td></tr>`;
                    return;
                  }

                  tabela.innerHTML = data.usuarios.map(u => `
            <tr>
                <td>${u.id_usuario}</td>
                <td>${u.nome_usuario}</td>
                <td>${u.perfil_usuario}</td>
                <td> <a class="btn btn-sm btn-primary" href="edita-usuario.php?id=${u.id_usuario}"><i class="bi bi-pencil"></i></a>
                      <button onclick="deletarUsuario('${u.id_usuario}','${u.nome_usuario}')">Excluir</button</i></a>
                </td>
            </tr>
        `).join("");

                } catch (e) {
                  tabela.innerHTML = `<tr><td colspan="3">Erro na requisição.</td></tr>`;
                  console.error(e);
                }
              }

              // Carrega automaticamente ao abrir
              carregarUsuarios();
            </script>


            <script>
              async function deletarUsuario(id,nome) {
                if (!confirm(`Confirma a exclusão do usuário ${nome}?`)) return;

                const resp = await fetch('./api/deleta_usuario.php', {
                  method: 'POST',
                  cache: 'no-store',
                  headers: {
                    'Content-Type': 'application/json'
                  },
                  body: JSON.stringify({
                    id
                  })
                });
                const data = await resp.json();
                if (resp.ok && data.sucesso) {
                  alert('Usuário deletado!');
                  if (typeof carregarUsuarios === 'function') carregarUsuarios();
                } else {
                  alert(data.mensagem || `Falha (HTTP ${resp.status})`);
                }
              }
            </script>

          </div>
        </div>

      </div>
    </div>

  </section>

</main><!-- End #main -->

<?php include_once 'view/footer.php'; ?>