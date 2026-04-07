<!-- Modal -->
<div class="modal fade" id="ModalPerfil" tabindex="-1" aria-labelledby="ModalPerfilUsuario" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="ModalPerfilUsuario">Perfil do Usuário</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="card">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Visualizar</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Editar senha</button>
                            </li>

                        </ul>
                        <div class="tab-content pt-2">

                            <div class="tab-pane fade show active profile-overview" id="profile-overview">

                                <h5 class="card-title">Detalhes do perfil</h5>

                                <div class="row">
                                    <div class="col-lg-2 col-md-4 label">Nome</div>
                                    <div class="col-lg-9 col-md-8"><?= $nome ?></div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-2 col-md-4 label">Perfil</div>
                                    <div class="col-lg-9 col-md-8"><?= $perfil ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-2 col-md-4 label">Login</div>
                                    <div class="col-lg-9 col-md-8"><?= $login ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-2 col-md-4 label">E-mail</div>
                                    <div class="col-lg-9 col-md-8"><?= $email ?></div>
                                </div>

                                <!--
                  <div class="row">
                    <div class="col-lg-2 col-md-4 label">Unidade</div>
                    <div class="col-lg-9 col-md-8"><?= @$unidade ?></div>
                  </div> -->

                                <div class="row">
                                    <div class="col-lg-2 col-md-4 label">Ativo</div>
                                    <div class="col-lg-9 col-md-8">
                                        <?php if ($ativo == 1) {
                                            echo '<i class="bi bi-check-lg text-success"></i>';
                                        } else {
                                            echo '<i class="bi bi-x-lg text-danger"></i>';
                                        } ?></div>
                                </div>

                            </div>

                            <div class="tab-pane fade pt-3" id="profile-change-password">

                                <!-- Change Password Form -->

                                <form class="row g-3" action="controller/altera-senha.php" method="POST" style="margin-top: -140px;">

                                    <input type="text" name="login" class="form-control invisible" id="login" value=<?= $login ?>>

                                    <input type="text" name="pagina" class="form-control invisible" id="pagina" value=<?= $pagina ?>>

                                    <div class="col-auto">
                                        <h5 class="card-title">Nova senha</h5><br>
                                        <div style="margin-top: -40px;">
                                            <input type="password" class="form-control" id="senha" name="senha" placeholder="****" minlength="3" required>
                                            <i id="olho" style="margin-left:180px; margin-top:-30px; width: 25px; cursor: pointer; position: absolute;" class="bi bi-eye olho"></i>

                                            <input type="text" name="pagina" class="form-control invisible" id="pagina" value=<?= $pagina ?>>
                                            <button type="submit" class="btn btn-primary" style="margin-top:-30px;">Alterar senha</button>
                                        </div>
                                    </div>

                                </form>

                                <!-- End Change Password Form -->

                            </div>

                        </div><!-- End Bordered Tabs -->

                    </div>
                </div>

            </div>
            <!--
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
            -->
        </div>
    </div>
</div>