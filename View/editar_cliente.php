<?php
include_once '../Templete/header.php';
include_once __DIR__. '/../Modell/class_cliente.php';
$id_cliente = $_GET['id_cliente'];
$cliente = new Cliente();
$dados = $cliente->busca_cliente($id_cliente);
?>
<div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Clientes</h3>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Editar dados do cliente</div>
                     
                  </div>
                  <div class="card-body">
                    <div class="row">
                     <form  action="../Controller/atualizar_cliente.php" method="post">
                      <input type="hidden" class="form-control" name="id_cliente" value="<?= $dados['id_cliente'];?>">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cliente </label>
                          <input type="text" name="nome_cliente"   class="form-control"  value="<?= $dados['nome_cliente'];?>"/>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cpf </label>
                         <input type="text" name="cpf_cliente"  class="form-control" value="<?= $dados['cpf_cliente'];?>"/>

                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">E-mail</label>
                           <input type="email" name="email_cliente"   class="form-control" value="<?= $dados['email_cliente'];?>"/>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $cadastro_cliente  = date('H:i:s m-d-Y');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="cadastro_cliente" value="<?=  $cadastro_cliente ;?>">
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
                    <div class="card-title">Lista de Clientes</div>
                   
                  </div>
                  <div class="card-body">
                    <table class="table table-head-bg-primary mt-4">
                      <thead>
                         <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Cpf</th>
                        <th>E-mail</th>
                          <th>Data / Cadastro</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      include_once __DIR__. '/../Modell/class_cliente.php';
                      $cliente = new Cliente();
                      $clientes = $cliente->lista_clientes();
                      foreach ($clientes as $dados):
                        ?>
                      <tr>
                        <th><?= $dados['id_cliente'];?></th>
                        <td><?= $dados['nome_cliente'];?></td>
                        <td><?= $dados['cpf_cliente'];?></td>
                        <td><?= $dados['email_cliente'];?></td>
                        <td><?= $dados['cadastro_cliente'];?></td>
                        <td id="btn-tabela">
                          <a class="btn btn-warning" href="editar_cliente.php?id_cliente=<?= $dados['id_cliente'];?>">Editar</a>
                          <a class="btn btn-danger" href="../Controller/excluir_cliente.php?id_cliente=<?= $dados['id_cliente'];?>">Excluir</a>
                        </td>
                      </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
<?php
include_once '../Templete/footer.php';
?>