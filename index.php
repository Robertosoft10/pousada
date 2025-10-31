<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-bt">
    
<head>
        <title>Sistema Pousada</title><meta charset="UTF-8" />
 <link
      rel="icon"
      href="Bootstrap/assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="Bootstrap/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["Bootstrap/assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="Bootstrap/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="Bootstrap/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="Bootstrap/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="Bootstrap/assets/css/demo.css" />
    <link rel="stylesheet" href="Bootstrap/style.css" />
    </head>
    <body>
        <!-- Section: Design Block -->
<section class="">
  <!-- Jumbotron -->
  <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%)">
    <div class="container">
      <div class="row gx-lg-5 align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <h1 class="my-5 display-3 fw-bold ls-tight">
            Sistema <br />
            <span class="text-primary">Pousada</span>
          </h1>
        </div>

        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="card">
            <div class="card-body py-5 px-md-5">
              <form action="App/login.php" method="post" id="formularioLogin">
                <!-- 2 column grid layout with text inputs for the first and last names -->
                <div class="row">
                  <div class="col-md-12 mb-4">
                    <h1>Login</h1>
                     <?php if(isset($_SESSION['login_erro'])){?>
                     <div class="alert alert-danger" role="alert" id="alerta-erro">
                     <?= $_SESSION['login_erro'];?>
                    </div>
                    <?php unset($_SESSION['login_erro']); } ?>

                     <?php if(isset($_SESSION['usuario_cadastrado'])){?>
                     <div class="alert alert-success" role="alert" id="alerta-acerto">
                     <?= $_SESSION['usuario_cadastrado'];?>
                    </div>
                    <?php unset($_SESSION['usuario_cadastrado']); } ?>
                  </div>
                </div>
                <!-- Email input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="nome_usuario" class="form-control" placeholder="Usuário" name="nome_usuario" />
                  <small id="erroUsuario" style="color: red; display: none;">Este campo é obrigatório.</small>
                </div>
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="senha_usuario" class="form-control" placeholder="Senha" name="senha_usuario" />
                  <small id="erroSenha" style="color: red; display: none;">Este campo é obrigatório.</small>
                </div>

                <!-- Submit button -->
                <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">
                  Acessar Sistema
                </button>

                <!-- Register buttons -->
                <div class="text-center">
                  <p><a href="View/cadastrar_usuario_inicial.php">Cadastrar</a> </p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Jumbotron -->
</section>
<script>
          const formulario = document.getElementById("formularioLogin");
          const inputNomeUsuario = document.getElementById("nome_usuario");
          const erroUsuario = document.getElementById("erroUsuario");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputNomeUsuario.value.trim() === "") {
              erroUsuario.style.display = "inline"; // Mostra texto de erro
              inputNomeUsuario.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroUsuario.style.display = "none"; // Esconde o erro se estiver preenchido
              inputNomeUsuario.style.borderColor = ""; // Remove destaque (opcional)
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
          </script>
<!-- Section: Design Block -->
    </body>

</html>
