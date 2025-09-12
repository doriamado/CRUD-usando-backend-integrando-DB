<?php 
// include dos arquivox
include_once './include/logado.php';
include_once './include/conexao.php';
include_once './include/header.php';
?>
  <main>

    <div id="producao" class="tela">
        <form class="crud-form" method="post" action="">
          <h2>Cadastro de Produção de Produtos</h2>
          <select>
            <option value="">Funcionário</option>
            <?php
            $sql = "SELECT Nome FROM funcionarios";
            $result = mysqli_query($conn, $sql);
            while ($row =mysqli_fetch_assoc($result)){
              echo '<option value ="">'.$row["Nome"].'</option>';
            }
            ?>
          </select>
          <select>
            <option value="">Produtos</option>
            <?php
            $sql = "SELECT Nome FROM produtos";
            $result = $conn->query($sql);
            while ($row =mysqli_fetch_assoc($result)){
              echo '<option value ="">'.$row["Nome"].'</option>';
            }
            ?>
          </select>
          <select>
            <option value="">Clientes</option>
            <?php
            $sql = "SELECT Nome FROM clientes";
            $result = $conn->query($sql);
            while ($row =mysqli_fetch_assoc($result)){
              echo '<option value ="">'.$row["Nome"].'</option>';
            }
            ?>
          </select>
          <label for="">Data da entrega</label>
          <input type="date" placeholder="Data da Entrega">
          <input type="number" placeholder="Quantidade Produzida">
          <button type="submit">Salvar</button>
        </form>
      </div>
   
  </main>
  <?php 
  // include dos arquivox
  include_once './include/footer.php';
  ?>