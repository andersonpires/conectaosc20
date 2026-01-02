<!DOCTYPE html>
<html lang="en">

<head>
  <?php //include 'importacoes.php'; ?>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <?php include 'header.php' ?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->


      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <?php include 'menu.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-6">
              <div class="card">
                <div class="card-body">
                  <h4 class=""><b>Cadastro de Projeto</b></h4>
                  <p class="card-description">
                    preencha todos os campos.
                  </p>
                  <?php
                  if(isset($_GET['msg'])){ ?>
                  <div class="alert alert-success" role="alert">
                    Cadastro realizado com sucesso!
                  </div>
                  <?php }

                  ?>
                  <form class="forms-sample" action="inserir_projeto.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                      <?php $codigo = rand(1111,9999); ?>
                      <div class="mb-3">
                        <label for="formFile" class="form-label">Título</label>
                        <input class="form-control" type="text" name="titulo" required autocomplete="off">
                        <input class="form-control" type="number" name="codigo" value="<?php echo $codigo ?>"
                          style='display: none'>
                      </div>
                    </div>
                    <div class="form-group">
                      <select class="form-select" aria-label="Default select example" name="empresa">
                        <option selected>Selecione uma Empresa</option>
                        <?php
                      include 'conexao.php';
                      $sql = "SELECT * FROM t_solucoes";
                      $busca = mysqli_query($conexao,$sql);
                      while($dados = mysqli_fetch_array($busca)) {
                      $id = $dados['IdSol'];
                      $empresa = $dados['NomeSol'];

                      ?>
                        <option value="<?php echo $id ?>">
                          <?php echo $empresa ?>
                        </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail1">Descrição do Serviço</label>
                      <textarea class="form-control" name="descricao" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                      <label for="exampleInputEmail1">Tarefas</label>
                      <br>
                      <div style="text-align: left;">
                        <a class="btn btn-primary btn-sm" href="javascript:void(0)" id="addInput">Adicionar</a>
                      </div>

                      <br />
                      <div id="dynamicDiv">
                        <p>
                          <input type="text" id="inputeste" class="form-control" name="tarefa[]" size="70px" value="" required/>
                        
                          <a class="btn btn-dark btn-sm" style="margin-top:3px!important" href="javascript:void(0)" id="remInput">
                        
                        Remover
                        </a>
                      
                        </p>
                      </div>




                    </div>



                    <div class="form-group">
                      <div class="mb-3">
                        <label for="formFile" class="form-label">Contrato</label>
                        <input class="form-control" type="file" name="contrato" id="formFile">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword1">Data de Conclusão</label>
                      <input type="date" class="form-control" name="dataconclusao" required autocomplete="off">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword1">Valor R$</label>
                      <input type="text" class="form-control input1" id="money" name='valor' required autocomplete="off"
                        onchange="tiraMascara(this)">



                      <input type="number" class="form-control total" name="var_est_sem_mask" value=""
                        style="display: none">
                    </div>

                    <div class="form-group">
                      <table>
                        <tbody>

                          <tr name="condicao-pag" id="condicao-pag">

                            <td>
                              <label for="exampleInputPassword1">Pagamento</label>
                              <select class="form-select" name="pagamento" />

                              <option>Selecione</option>
                              <option value=1>Número de parcelas</option>

                              </select>
                            </td>
                          </tr>
                          <tr id="parcelamento" style="display:none">

                            <td>
                              <select id="n-parcelas" class="form-select" name="nroparcela">
                                <option value="1" selected>1x</option>
                                <option value="2">2x</option>
                                <option value="3">3x</option>
                                <option value="4">4x</option>
                                <option value="5">5x</option>
                                <option value="6">6x</option>
                                <option value="7">7x</option>
                                <option value="8">8x</option>
                                <option value="9">9x</option>
                                <option value="10">10x</option>
                                <option value="11">11x</option>
                                <option value="12">12x</option>
                              </select>
                              <br>
                            </td>
                          </tr>

                          <tr id="parcelas" style="display:none">


                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Cadastrar</button>
                    <button type="reset" class="btn btn-light">Cancelar</button>
                  </form>

                </div>
              </div>
            </div>

          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php include 'footer.php'?>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/chart.js/Chart.min.js"></script>
  <script src="vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
  <script src="vendors/progressbar.js/progressbar.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <script src="js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
<?php $busca->close(); ?>
</body>

</html>
<!-- Importação do Jquery Mask -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.12/jquery.mask.min.js"></script>
<script type="text/javascript">
  $("#telefone, #celular").mask("(00) 00000-0000"); //000 000 0000 eua
  $('.date').mask('00/00/0000');
  $('.time').mask('00:00:00');
  $('.date_time').mask('00/00/0000 00:00:00');
  $('.cep').mask('00000-000');
  $('.phone').mask('0000-0000');
  $('.phone_with_ddd').mask('(00) 0000-0000');
  $('.phone_us').mask('(000) 000-0000');
  $('.mixed').mask('AAA 000-S0S');
  $('.cpf').mask('000.000.000-00', { reverse: true });
  $('.cnpj').mask('00.000.000/0000-00', { reverse: true });
  $('#money').mask('000.000.000.000.000,00', { reverse: true });
  $('.money2').mask("#.##0,00", { reverse: true });
  $('.ip_address').mask('0ZZ.0ZZ.0ZZ.0ZZ', {
    translation: {
      'Z': {
        pattern: /[0-9]/, optional: true
      }
    }
  });
  $('.ip_address').mask('099.099.099.099');
  $('.percent').mask('##0,00%', { reverse: true });
  $('.clear-if-not-match').mask("00/00/0000", { clearIfNotMatch: true });
  $('.placeholder').mask("00/00/0000", { placeholder: "__/__/____" });
  $('.fallback').mask("00r00r0000", {
    translation: {
      'r': {
        pattern: /[\/]/,
        fallback: '/'
      },
      placeholder: "__/__/____"
    }
  });
  $('.selectonfocus').mask("00/00/0000", { selectOnFocus: true });
</script>


<script type="text/javascript">
  $("#cpfcnpj").keydown(function () {
    try {
      $("#cpfcnpj").unmask();
    } catch (e) { }

    var tamanho = $("#cpfcnpj").val().length;

    if (tamanho < 11) {
      $("#cpfcnpj").mask("999.999.999-99");
    } else {
      $("#cpfcnpj").mask("99.999.999/9999-99");
    }

    // ajustando foco
    var elem = this;
    setTimeout(function () {
      // mudo a posição do seletor
      elem.selectionStart = elem.selectionEnd = 10000;
    }, 0);
    // reaplico o valor para mudar o foco
    var currentValue = $(this).val();
    $(this).val('');
    $(this).val(currentValue);
  });
</script>


<script type="text/javascript">
  //Funcao para atualizar as parcelas e seus valores
  function atualizaValores() {
    // pegando a quantidade de parcelas
    var valor = $("#n-parcelas").val();

    //variavel que recebe os inputs(HTML)
    var geraInputs = "";

    //Calculando o valor de cada parcela
    var valorParcela = parseFloat($(".total").val() / valor).toFixed(2);

    //gerando os inputs com os valores de cada parcela
    for (var i = 0; i < valor; i++) {
      geraInputs += "<input type='text' class='form-control' name='parcela[]' value='" + valorParcela + "'> <input type='date' class='form-control' name='datapagamento[]' value=''><br>";
    }

    // inserindo as parcelas 
    $("#parcelas").html(geraInputs);
  }

  $(document).ready(function (e) {
    $(".total").on('change keyup keydown keypress', function () {
      // ao alterar o valor total, chama a funcao para alterar as parcelas
      atualizaValores();


    });
    $('#condicao-pag').on('change', 'select', function () {
      // ao alterar a condicao de pagamento,chama a funcao para alterar as parcelas
      atualizaValores();
      if ($(this).val() == 1) {
        $('#parcelamento').show();
        /*Calcular valor das parcelas (2x, 3x, 4x) e preencher inputs*/
        $('#parcelas').show();
      }
      else {
        $('#parcelamento').hide();
        $('#parcelas').hide();
        $("input[name='parcela[]']").val('');
      }
    })

    $('#n-parcelas').on('change', function () {
      /*Calcular valor das parcelas (2x, 3x, 4x) e preencher inputs*/
      //Ao alterar a quantidade e parcelas chama a funcao para alterar as parcelas
      atualizaValores();
    });



  });
</script>
<script type="text/javascript">
  $('.input1').keyup(function () {
    $('#input2').val($(this).val());
  });
</script>
<script type="text/javascript">
  function removeMaskMoney(x) {
    x = "" + x;
    if ((x.replace(",", ".") != x)) {
      if (x.replace(".", "") != x) {
        aux = x;
        x = x.replace(".", "");
      }
      else {
        aux = x;
      }
      if (x.replace(",", ".") != x) {
        x = x.replace(",", ".")
      } else {
        x = aux;
      }
    }
    if (isNaN(parseFloat(x))) {
      x = 0;
    } else {
      x = parseFloat(x)
    }
    return x;
  }

  function tiraMascara(e) {
    value = removeMaskMoney($(e).val());
    $("[name=var_est_sem_mask]").val(value)
  }
</script>

<script>
  $(function () {
    var scntDiv = $('#dynamicDiv');

    $(document).on('click', '#addInput', function () {
      $('<p>' +
        '<input type="text" id="inputeste" class="form-control" name="tarefa[]" size="70px" value="" required /> ' +
        '<a class="btn btn-dark btn-sm" style="margin-top:3px!important;text-align:right!important" href="javascript:void(0)" id="remInput">'  +
        'Remover' +
        '</a>' +
        '</p>').appendTo(scntDiv);
      return false;
    });

    $(document).on('click', '#remInput', function () {
      $(this).parents('p').remove();
      return false;
    });
  });
</script>
