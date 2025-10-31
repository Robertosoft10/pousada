<?php
include_once '../Templete/header.php';
?>
<div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Quartos</h3>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Cadastrar novo quarto</div>
                     <?php if(isset($_SESSION['quarto_cadastrado'])){?>
                          <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['quarto_cadastrado'];?>
                    </div>
                    <?php unset($_SESSION['quarto_cadastrado']); } ?>

                      <?php if(isset($_SESSION['erro_cadastro_quarto'])){?>
                   <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_cadastro_quarto'];?>
                    </div>
                    <?php unset($_SESSION['erro_cadastro_quarto']); } ?>

                     <?php if(isset($_SESSION['quarto_atualizado'])){?>
                    <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['quarto_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['quarto_atualizado']); } ?>

                    <?php if(isset($_SESSION['erro_quarto_atualizado'])){?>
                    <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_quarto_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['erro_quarto_atualizado']); } ?>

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
                     <form action="../Controller/cadastrar_novo_quarto.php" method="post" id="formularioQuarto">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Número do Quarto *</label>
                          <input type="number" name="numero_quarto" id="numero_quarto"  class="form-control" />
                           <small id="erroNum_quarto" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Valor da Hora *</label>
                         <input type="number" name="valor_quarto" id="valor_quarto"  class="form-control" />
                          <small id="erroValor_quarto" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                      </tr>
                          <tr>
                          <td colspan="2">
                           <div class="form-group">
                        <label for="exampleInputEmail1">Descrição: </label>
                        <textarea type="text" class="form-control" name="descricao_quarto"></textarea>
                        </div>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $cadastro_quarto  =date('d-m-Y H:i:s');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="cadastro_quarto" value="<?=  $cadastro_quarto ;?>">
                        </tr>
                      </table>
                      <br>
                          <button class="btn btn-primary col-md-4">Salvar Quarto</button>
                      </form>
                      </div>
                      </div>
                      </div>
                  <div class="row">
                    <div class="col-sm-12 col-md-12">
                      <div class="card">
                        <div class="card-header">
                          <div class="card-title">Lista de Quartos</div>
                        <br>
                      <input type="text"  id="buscar_quarto"  class="form-control" placeholder="Pesquisar quarto..."/>
                        </div>
                        <div class="card-body">
                          <table class="table table-head-bg-warning mt-4" id="tabela_quarto">
                            <thead>
                              <tr>
                          <th>ID</th>
                          <th>Quarto</th>
                          <th>Valor / Hora</th>
                          <th>Data / Cadastro</th>
                           <th>Descrição</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        include_once __DIR__. '/../Modell/class_quarto.php';
                        $quarto = new Quarto();
                        $quartos = $quarto->lista_quartos();
                        foreach ($quartos as $dados):
                          ?>
                        <tr>
                          <th><?= $dados['id_quarto'];?></th>
                          <td><?= $dados['numero_quarto'];?></td>
                          <td><?= $dados['valor_quarto'];?></td>
                          <td><?= $dados['cadastro_quarto'];?></td>
                          <td><?= $dados['descricao_quarto'];?></td>
                          <td id="btn-tabela">
                            <a class="btn btn-warning" href="editar_quarto.php?id_quarto=<?= $dados['id_quarto'];?>">Editar</a>
                              <a class="btn btn-danger" href="../Controller/excluir_quarto.php?id_quarto=<?= $dados['id_quarto'];?>">Excluir</a>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
        <script>
    const formulario = document.getElementById("formularioQuarto");
    const inputQuarto = document.getElementById("numero_quarto");
    const erroNum_quarto = document.getElementById("erroNum_quarto");
    formulario.addEventListener("submit", function (e) {
      // Remove espaços do valor
      if (inputQuarto.value.trim() === "") {
        erroNum_quarto.style.display = "inline"; // Mostra texto de erro
        inputQuarto.style.borderColor = "red"; // Destaque visual (opcional)
        e.preventDefault(); // Impede envio do formulário

      } else {
        erroNum_quarto.style.display = "none"; // Esconde o erro se estiver preenchido
        inputQuarto.style.borderColor = ""; // Remove destaque (opcional)
      }
    });

    const inputValor = document.getElementById("valor_quarto");
    const erroValor_quarto = document.getElementById("erroValor_quarto");
    formulario.addEventListener("submit", function (e) {
      // Remove espaços do valor
      if (inputValor.value.trim() === "") {
        erroValor_quarto.style.display = "inline"; // Mostra texto de erro
        inputValor.style.borderColor = "red"; // Destaque visual (opcional)
        e.preventDefault(); // Impede envio do formulário

      } else {
        erroValor_quarto.style.display = "none"; // Esconde o erro se estiver preenchido
        inputValor.style.borderColor = ""; // Remove destaque (opcional)
      }
    });

    document.getElementById('buscar_quarto').addEventListener('keyup', function() {
  const termo = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabela_quarto tbody tr');

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    linha.style.display = textoLinha.includes(termo) ? '' : 'none';
  });
});
  </script>
<?php
include_once '../Templete/footer.php';
?>