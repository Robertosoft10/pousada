<?php
include_once '../Templete/header.php';
include_once __DIR__. '/../Modell/class_usuario.php';
$id_usuario = $_GET['id_usuario'];
$usuario = new Usuario();
$dados = $usuario->busca_usuario($id_usuario);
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
                    <div class="card-title">Editar dados do usuário</div>
                    
                  </div>
                  <div class="card-body">
                    <div class="row">
                     <form  action="../Controller/atualizar_usuario.php" method="post" id="formularioAtualizaUsuario">
                     <input type="hidden" class="form-control" name="id_usuario" value="<?= $dados['id_usuario'];?>">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Nome de Usuário </label>
                          <input type="text" name="nome_usuario"id="nome_usuario"  class="form-control" value="<?= $dados['nome_usuario'];?>"/>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">E-mail *</label>
                         <input type="email" name="email_usuario" id="email_usuario"  class="form-control" value="<?= $dados['email_usuario'];?>"/>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Senha *</label>
                           <input type="password" name="senha_usuario" id="senha_usuario"  class="form-control"/>
                           <small id="erroSenha" style="color: red; display: none;">Senha obrigatória.</small>
                          </td>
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
                   
                  </div>
                  <div class="card-body">
                    <table class="table table-head-bg-info mt-4">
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
        const formulario = document.getElementById("formularioAtualizaUsuario");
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
      </script>
<?php
include_once '../Templete/footer.php';
?>