<?php
include_once '../Templete/header.php';
include_once __DIR__. '/../Modell/class_quarto.php';
$id_quarto = $_GET['id_quarto'];
$quarto = new Quarto();
$dados = $quarto->busca_quarto($id_quarto);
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
                    <div class="card-title">Editar dados do quarto</div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                     <form  action="../Controller/atualizar_quarto.php" method="post">
                     <input type="hidden" class="form-control" name="id_quarto" value="<?= $dados['id_quarto'];?>">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Número do Quarto </label>
                          <input type="number" name="numero_quarto" id="numero_quarto"  class="form-control" value="<?= $dados['numero_quarto'];?>"/>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Valor da Hora </label>
                         <input type="number" name="valor_quarto" id="cpf_cliente"  class="form-control" value="<?= $dados['valor_quarto'];?>"/>
                          </td>
                      </tr>
                          <tr>
                          <td colspan="2">
                           <div class="form-group">
                        <label for="exampleInputEmail1">Descrição: </label>
                        <textarea type="text" class="form-control" name="descricao_quarto"><?= $dados['descricao_quarto'];?></textarea>
                        </div>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $cadastro_quarto  = date('H:i:s m-d-Y');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="cadastro_quarto" value="<?=  $cadastro_quarto ;?>">
                        </tr>
                      </table>
                      <br>
                          <button class="btn btn-primary col-md-4">Salvar Alterações</button>
                      </form>
                      </div>
                      </div>
                      </div>
                  <div class="row">
                    <div class="col-sm-12 col-md-12">
                      <div class="card">
                        <div class="card-header">
                          <div class="card-title">Lista de Quartos</div>
                        
                        </div>
                        <div class="card-body">
                          <table class="table table-head-bg-warning mt-4">
                            <thead>
                              <tr>
                          <th>ID</th>
                          <th>Quarto</th>
                          <th>Valor / Hora</th>
                          <th>Data / Cadastro</th>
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
    const formulario = document.getElementById("formularioCliente");
    const inputNomeCliente = document.getElementById("nome_cliente");
    const erroNome_cliente = document.getElementById("erroNome_cliente");
    formulario.addEventListener("submit", function (e) {
      // Remove espaços do valor
      if (inputNomeCliente.value.trim() === "") {
        erroNome_cliente.style.display = "inline"; // Mostra texto de erro
        inputNomeCliente.style.borderColor = "red"; // Destaque visual (opcional)
        e.preventDefault(); // Impede envio do formulário

      } else {
        erroNome_cliente.style.display = "none"; // Esconde o erro se estiver preenchido
        inputNomeCliente.style.borderColor = ""; // Remove destaque (opcional)
      }
    });

    const inputCpfCliente = document.getElementById("cpf_cliente");
    const erroCpf_cliente = document.getElementById("erroCpf_cliente");
    formulario.addEventListener("submit", function (e) {
      // Remove espaços do valor
      if (inputCpfCliente.value.trim() === "") {
        erroCpf_cliente.style.display = "inline"; // Mostra texto de erro
        inputCpfCliente.style.borderColor = "red"; // Destaque visual (opcional)
        e.preventDefault(); // Impede envio do formulário

      } else {
        erroCpf_cliente.style.display = "none"; // Esconde o erro se estiver preenchido
        inputCpfCliente.style.borderColor = ""; // Remove destaque (opcional)
      }
    });
  </script>
<?php
include_once '../Templete/footer.php';
?>