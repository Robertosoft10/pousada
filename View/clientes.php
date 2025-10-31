<?php
include_once '../Templete/header.php';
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
                    <div class="card-title">Cadastrar novo cliente</div>
                     <?php if(isset($_SESSION['cliente_cadastrado'])){?>
                          <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['cliente_cadastrado'];?>
                    </div>
                    <?php unset($_SESSION['cliente_cadastrado']); } ?>

                      <?php if(isset($_SESSION['cliente_cadastrado_erro'])){?>
                   <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['cliente_cadastrado_erro'];?>
                    </div>
                    <?php unset($_SESSION['cliente_cadastrado_erro']); } ?>

                     <?php if(isset($_SESSION['cliente_atualizado'])){?>
                    <div class="alert alert-success" role="alert" id="alerta-acerto">
                    <?= $_SESSION['cliente_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['cliente_atualizado']); } ?>

                    <?php if(isset($_SESSION['erro_cliente_atualizado'])){?>
                    <div class="alert alert-danger" role="alert" id="alerta-erro">
                    <?= $_SESSION['erro_cliente_atualizado'];?>
                    </div>
                    <?php unset($_SESSION['erro_cliente_atualizado']); } ?>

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
                     <form action="../Controller/cadastrar_novo_cliente.php" method="post" id="formularioCliente">
                      <table id="tabela-form-reserva">
                        <tr>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cliente *</label>
                          <input type="text" name="nome_cliente"id="nome_cliente"  class="form-control" />
                           <small id="erroNome_cliente" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">Cpf *</label>
                         <input type="text" name="cpf_cliente" id="cpf_cliente"  class="form-control" maxlength="14" OnKeyPress="formatar('###.###.###-##',this)"/>
                          <small id="erroCpf_cliente" style="color: red; display: none;">Este campo é obrigatório.</small>
                          </td>
                          <td class="col-md-4">
                          <label for="exampleFormControlSelect1">E-mail</label>
                           <input type="email" name="email_cliente" id="errorInput"  class="form-control"/>
                          </td>
                          <?php 
                        date_default_timezone_set('America/Sao_Paulo');
                          $cadastro_cliente  = date('d-m-Y H:i:s');
                          ?>
                        <input type="hidden" id="inputPassword" class="form-control"  name="cadastro_cliente" value="<?=  $cadastro_cliente ;?>">
                        </tr>
                      </table>
                      <br>
                          <button class="btn btn-primary col-md-4">Salvar Cliente</button>
                      </form>
                      </div>
                      </div>
                      </div>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Lista de Clientes</div>
                     <br>
                      <input type="text"  id="buscar_cliente"  class="form-control" placeholder="Pesquisar cliente..."/>
                   
                  </div>
                  <div class="card-body">
                    <table class="table table-head-bg-primary mt-4" id="tabela_cliente">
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

document.getElementById('buscar_cliente').addEventListener('keyup', function() {
  const termo = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabela_cliente tbody tr');

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    linha.style.display = textoLinha.includes(termo) ? '' : 'none';
  });
});

function formatar(mascara, documento) {
    let i = documento.value.length;
    let saida = '#';
    let texto = mascara.substring(i);
    while (texto.substring(0, 1) != saida && texto.length ) {
      documento.value += texto.substring(0, 1);
      i++;
      texto = mascara.substring(i);
    }
  }
</script>
<?php
include_once '../Templete/footer.php';
?>