<?php
include_once '../Templete/header.php';
 include_once __DIR__. '/../App/conexao_pdo.php';
 $id_reserva = $_GET['id_reserva'];
  $sql = "SELECT * FROM tbl_reservas R JOIN tbl_clientes C ON R.cliente = C.id_cliente JOIN tbl_quartos Q ON R.quarto = Q.id_quarto WHERE id_reserva = '$id_reserva'";
  $lista = $conexao->query($sql);
  $dado = $lista->fetch(PDO::FETCH_ASSOC);
?>
<div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Reservas</h3>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Editar dados da reserva</div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                     <form action="../Controller/atualizar_reserva.php" method="post">
                   <input type="hidden" class="form-control" name="id_reserva" value="<?= $dado['id_reserva'];?>">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cliente </label>
                          <select class="form-select" id="exampleFormControlSelect1" name="cliente">
                           <option  value="<?= $dado['id_cliente'];?>"><?= $dado['nome_cliente'];?></option>
                            <?php
                          include_once __DIR__. '/../Modell/class_cliente.php';
                          $cliente = new Cliente();
                          $clientes = $cliente->lista_clientes();
                          foreach ($clientes as $dados):
                            ?>
                            <option value="<?= $dados['id_cliente'];?>"><?= $dados['nome_cliente'];?></option>
                            <?php endforeach; ?>
                          </select>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Quarto </label>
                          <select class="form-select" id="exampleFormControlSelect1" name="quarto">
                             <option  value="<?= $dado['id_quarto'];?>"><?= $dado['numero_quarto'];?></option>
                             <?php
                          include_once __DIR__. '/../Modell/class_quarto.php';
                          $quarto = new Quarto();
                          $quartos = $quarto->lista_quartos();
                          foreach ($quartos as $dados):
                            ?>
                             <option name="" value="<?= $dados['id_quarto'];?>"><?= $dados['numero_quarto'];?></option>
                            <?php endforeach; ?>
                          </select>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Estadia </label>
                           <input type="text" name="tempo"   class="form-control" value="<?= $dado['tempo'];?>"/>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $entrada = date('H:i:s m-d-Y');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="entrada" value="<?=  $entrada;?>">
                        </tr>
                      </table>
                          <button class="btn btn-primary col-md-4">Salvar Alterações</button>
                      </form>
                      </div>
                      </div>
                      </div>
                    <div class="row">
                      <div class="col-sm-12 col-md-12">
                        <div class="card">
                          <div class="card-header">
                            <div class="card-title">Lista de Reservas</div>
                          </div>
                          <div class="card-body">
                            <table class="table table-head-bg-secondary mt-4">
                              <thead>
                                <tr>
                                  <th scope="col">ID</th>
                                  <th scope="col">Cliente</th>
                                  <th scope="col">Quarto</th>
                                  <th scope="col">Entrada</th>
                                  <th scope="col">Estadia</th>
                                  <th scope="col">Valor</th>
                                  <th scope="col"></th>
                                </tr>
                              </thead>
                              <tbody>
                              <?php
                              include_once __DIR__. '/../App/conexao_pdo.php';
                              $sql = "SELECT * FROM tbl_reservas R JOIN tbl_clientes C ON R.cliente = C.id_cliente JOIN tbl_quartos Q ON R.quarto = Q.id_quarto";
                              $lista = $conexao->query($sql);
                              while($dados = $lista->fetch(PDO::FETCH_ASSOC)):
                                ?>
                              <tr>
                                <th><?= $dados['id_reserva'];?></th>
                                <td><?= $dados['nome_cliente'];?></td>
                                <td><?= $dados['numero_quarto'];?></td>
                                <td><?= $dados['entrada'];?></td>
                                <?php
                                $data_base =  $dados['tempo'];
                                $stadia = date('H:i:s', strtotime($data_base));
                                @$valor = $dados['valor_quarto'] * $stadia;
                                ?>
                                <td><?= $stadia;?></td>
                                <td>R$ <?= number_format($valor, 2, '.', '.');?></td>
                                <td id="btn-tabela">
                                  <a class="btn btn-warning" href="editar_reserva.php?id_reserva=<?= $dados['id_reserva'];?>">Editar</a>
                                  <a class="btn btn-danger" href="../Controller/excluir_reserva.php?id_reserva=<?= $dados['id_reserva'];?>">Excluir</a>
                                </td>
                              </tr>
                              <?php endwhile; ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
<?php
include_once '../Templete/footer.php';
?>