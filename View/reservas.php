<?php
include_once '../Templete/header.php';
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
                    <div class="card-title">Cadastrar nova reserva</div>
                     <?php if(isset($_SESSION['reserva_cadastrado'])){?>
                     <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['reserva_cadastrado'];?>
                    </div>
                    <?php unset($_SESSION['reserva_cadastrado']); } ?>

                     <?php if(isset($_SESSION['erro_cadastro_reserva'])){?>
                    <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_cadastro_reserva'];?>
                    </div>
                    <?php unset($_SESSION['erro_cadastro_reserva']); } ?>

                    <?php if(isset($_SESSION['reserva_atualizado'])){?>
                     <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['reserva_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['reserva_atualizado']); } ?>

                     <?php if(isset($_SESSION['erro_reserva_atualizado'])){?>
                    <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_reserva_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['erro_reserva_atualizado']); } ?>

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

                     <?php if(isset($_SESSION['backup'])){?>
                     <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['backup'];?>
                    </div>
                    <?php unset($_SESSION['backup']); } ?>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <form action="../Controller/cadastrar_nova_reserva.php" method="post"  id="formularioReserva">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cliente *</label>
                          <select class="form-select" id="cliente" name="cliente">
                            
                            <option></option>
                            
                            <?php
                          include_once __DIR__. '/../Modell/class_cliente.php';
                          $cliente = new Cliente();
                          $clientes = $cliente->lista_clientes();
                          foreach ($clientes as $dados):
                            ?>
                            <option value="<?= $dados['id_cliente'];?>"><?= $dados['nome_cliente'];?></option>
                            <?php endforeach; ?>
                          </select>
                          <small id="erroClienteReserva" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Quarto *</label>
                          <select class="form-select" id="quarto" name="quarto">
                            <option></option>
                             <?php
                          include_once __DIR__. '/../Modell/class_quarto.php';
                          $quarto = new Quarto();
                          $quartos = $quarto->lista_quartos();
                          foreach ($quartos as $dados):
                            ?>
                             <option value="<?= $dados['id_quarto'];?>"><?= $dados['numero_quarto'];?></option>
                            <?php endforeach; ?>
                          </select>
                           <small id="erroQuartoReserva" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Estadia *</label>
                           <input type="text" name="tempo" id="tempo"  class="form-control" placeholder="Informa em minutos"/>
                           <small id="erroTempoReserva" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <?php 
                          date_default_timezone_set('America/Sao_Paulo');
                          $entrada = date('d-m-Y H:i:s');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="entrada" value="<?=  $entrada;?>">
                        </tr>
                      </table>
                       <br>
                          <button class="btn btn-primary col-md-4">Salvar Reserva</button>
                      </form>
                      </div>
                      </div>
                      </div>
                    <div class="row">
                      <div class="col-sm-12 col-md-12">
                        <div class="card">
                          <div class="card-header">
                            <div class="card-title">Lista de Reservas</div>
                             <br>
                      <input type="text"  id="buscar_reserva"  class="form-control" placeholder="Pesquisar reserva..."/>
                          </div>
                          <div class="card-body">
                            <table class="table table-head-bg-secondary mt-4"  id="tabela_reserva">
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
                                $minutos = $dados['tempo'];
                                $valorHora = $dados['valor_quarto'];
                                $horas = $minutos / 60;
                                $valor = $horas * $valorHora;

                                $minutosHora = $dados['tempo'];
                                $statia = $minutosHora / 60;
                                ?>
                                <td> <?=  $dados['tempo'];?> Minutos / <?= $statia;?> Hora(s)</td>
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

                         <script>
          const formulario = document.getElementById("formularioReserva");
          const inputReserva = document.getElementById("cliente");
          const erroClienteReserva = document.getElementById("erroClienteReserva");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputReserva.value.trim() === "") {
              erroClienteReserva.style.display = "inline"; // Mostra texto de erro
              inputReserva.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroClienteReserva.style.display = "none"; // Esconde o erro se estiver preenchido
              inputReserva.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

          const inputQarto = document.getElementById("quarto");
          const erroQuartoReserva = document.getElementById("erroQuartoReserva");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputQarto.value.trim() === "") {
              erroQuartoReserva.style.display = "inline"; // Mostra texto de erro
              inputQarto.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroQuartoReserva.style.display = "none"; // Esconde o erro se estiver preenchido
              inputQarto.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

          const inputTempo = document.getElementById("tempo");
          const erroTempoReserva = document.getElementById("erroTempoReserva");
          formulario.addEventListener("submit", function (e) {
            // Remove espaços do valor
            if (inputTempo.value.trim() === "") {
              erroTempoReserva.style.display = "inline"; // Mostra texto de erro
              inputTempo.style.borderColor = "red"; // Destaque visual (opcional)
              e.preventDefault(); // Impede envio do formulário

            } else {
              erroTempoReserva.style.display = "none"; // Esconde o erro se estiver preenchido
              inputTempo.style.borderColor = ""; // Remove destaque (opcional)
            }
          });

      document.getElementById('buscar_reserva').addEventListener('keyup', function() {
  const termo = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabela_reserva tbody tr');

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    linha.style.display = textoLinha.includes(termo) ? '' : 'none';
  });
});
        </script>
                      
<?php
include_once '../Templete/footer.php';
?>