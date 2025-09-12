<?php 
// include dos arquivox
include_once './include/logado.php';
include_once './include/conexao.php';
include_once './include/header.php';
?>
  <main>

    <div class="container">
        <h1>Lista de Produções</h1>
        <a href="./salvar-producao.php" class="btn btn-add">Incluir</a> 
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Produto</th>
              <th>Funcionário</th>
              <th>Cliente</th>
              <th>Data</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $sql = "SELECT p.ProducaoID,
                             pr.Nome AS 'Produto',
                             p.DataProducao AS 'Data',
                             f.Nome AS 'Funcionario',
                             c.Nome AS 'Cliente'

             FROM producao AS p             
             JOIN produtos AS pr ON p.ProdutoID = pr.ProdutoID  
             JOIN funcionarios AS f ON p.FuncionarioID = f.FuncionarioID
             JOIN clientes AS c ON p.ClienteID = c.ClienteID        
            ";
              $result = mysqli_query($conn, $sql);

              while($row = mysqli_fetch_assoc($result)){
                echo '<tr>
               <td>'.$row["ProducaoID"].'</td>
               <td>'.$row["Produto"].'</td>
               <td>'.$row["Funcionario"].'</td>
               <td>'.$row["Cliente"].'</td>
               <td>'.$row["Data"].'</td>
               <td>
                <a href="#" class="btn btn-edit">Editar</a>
                <a href="action/producao.php?id='.$row['ProducaoID'].'&acao=excluir" class="btn btn-delete">Excluir</a>
               </td>
                     </tr>';
              }
            ?>
          </tbody>
        </table>
      </div>


   
  </main>

  <?php 
  // include dos arquivox
  include_once './include/footer.php';
  ?>