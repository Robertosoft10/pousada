<?php
include_once '../Templete/header.php';
?>
<div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Usuários</h3>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Cadastrar novo usuário</div>
                     <?php if(isset($_SESSION['usuario_cadastrado'])){?>
                          <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['usuario_cadastrado'];?>
                    </div>
                    <?php unset($_SESSION['usuario_cadastrado']); } ?>

                      <?php if(isset($_SESSION['erro_cadastro_usuario'])){?>
                   <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_cadastro_usuario'];?>
                    </div>
                    <?php unset($_SESSION['erro_cadastro_usuario']); } ?>

                     <?php if(isset($_SESSION['usuario_atualizado'])){?>
                    <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['usuario_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['usuario_atualizado']); } ?>

                    <?php if(isset($_SESSION['erro_usuario_atualizado'])){?>
                    <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_usuario_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['erro_usuario_atualizado']); } ?>

                        <?php if(isset($_SESSION['registro_removido'])){?>
                          <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['registro_removido'];?>
                    </div>
                    <?php unset($_SESSION['registro_removido']); } ?>

                      <?php if(isset($_SESSION['erro_registro_removido'])){?>
                   <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_registro_removido'];?>
                    </div>
                    <?php unset($_SESSION['erro_registro_removido']); } ?>
                  </div>
                  <div class="card-body">
                    <div class="row">
                     <form action="../Controller/cadastrar_novo_usuario.php" method="post" id="formularioUsuario">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Nome de Usuário *</label>
                          <input type="text" name="nome_usuario"id="nome_usuario"  class="form-control" />
                           <small id="erroNome_usuario" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">E-mail *</label>
                         <input type="email" name="email_usuario" id="email_usuario"  class="form-control" />
                          <small id="erroEmail" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Senha *</label>
                           <input type="password" name="senha_usuario" id="senha_usuario"  class="form-control"/>
                            <small id="erroSenha" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $cadastro_usuario  = date('d-m-Y H:i:s');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="cadastro_usuario" value="<?=  $cadastro_usuario ;?>">
                        </tr>
                      </table>
                      <br>
                          <button class="btn btn-primary col-md-4">Salvar Usuário</button>
                      </form>
                      </div>
                      </div>
                      </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Lista de Usuários</div>
                   <br>
                      <input type="text"  id="buscar_usuario"  class="form-control" placeholder="Pesquisar usuário..."/>
                  </div>
                  <div class="card-body">
                    <table class="table table-head-bg-info mt-4" id="tabela_usuario">
                      <thead>
                         <tr>
                        <th>ID</th>
                        <th>Usuário</th>
                        <th>E-mail</th>
                        <th>Data / Cadastro</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      include_once __DIR__. '/../Modell/class_usuario.php';
                      $usuario = new Usuario();
                      $usuarios = $usuario->lista_usuarios();
                      foreach ($usuarios as $dados):
                        ?>
                      <tr>
                        <th><?= $dados['id_usuario'];?></th>
                        <td><?= $dados['nome_usuario'];?></td>
                        <td><?= $dados['email_usuario'];?></td>
                        <td><?= $dados['cadastro_usuario'];?></td>
                        <td id="btn-tabela">
                          <a class="btn btn-warning" href="editar_usuario.php?id_usuario=<?= $dados['id_usuario'];?>">Editar</a>
                          <a class="btn btn-danger" href="../Controller/excluir_usuario.php?id_usuario=<?= $dados['id_usuario'];?>">Excluir</a>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
        <script>
          const formulario = document.getElementById("formularioUsuario");
          const inputNomeUsuario = document.getElementById("nome_usuario");
          const erroNome_usuario = document.getElementById("erroNome_usuario");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputNomeUsuario.value.trim() === "") {
              erroNome_usuario.style.display = "inline"; // Mostra texto de erro
              inputNomeUsuario.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroNome_usuario.style.display = "none"; // Esconde o erro se estiver preenchido
              inputNomeUsuario.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

          const inputEmail = document.getElementById("email_usuario");
          const erroEmail = document.getElementById("erroEmail");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputEmail.value.trim() === "") {
              erroEmail.style.display = "inline"; // Mostra texto de erro
              inputEmail.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroEmail.style.display = "none"; // Esconde o erro se estiver preenchido
              inputEmail.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

          const inputSenha = document.getElementById("senha_usuario");
          const erroSenha = document.getElementById("erroSenha");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputSenha.value.trim() === "") {
              erroSenha.style.display = "inline"; // Mostra texto de erro
              inputSenha.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroSenha.style.display = "none"; // Esconde o erro se estiver preenchido
              inputSenha.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

          
document.getElementById('buscar_usuario').addEventListener('keyup', function() {
  const termo = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabela_usuario tbody tr');

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    linha.style.display = textoLinha.includes(termo) ? '' : 'none';
  });
});
        </script>
<?php
include_once '../Templete/footer.php';
?>