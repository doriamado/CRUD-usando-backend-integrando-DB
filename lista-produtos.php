<?php 
// include dos arquivox
include_once './include/logado.php';
include_once './include/conexao.php';
include_once './include/header.php';
?>

<main>

  <div class="container">
      <h1>Lista de Produtos</h1>
      <a href="./salvar-produtos.php" class="btn btn-add">Incluir</a> 
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
        <?php
            $sql = "SELECT p.ProdutoID,
                          p.Nome AS 'produtos',
                          p.Preco AS 'preco',
                          c.Nome AS 'categorias'
            FROM produtos AS p
            JOIN categorias AS c ON p.CategoriaID = c.CategoriaID";

            $result = mysqli_query($conn, $sql); 

            while($row = mysqli_fetch_assoc($result)){
              echo '<tr>
              <td>'.$row["ProdutoID"].'</td>
              <td>'.$row["produtos"].'</td>
              <td>'.$row["categorias"].'</td>
              <td>'.$row["preco"].'</td>
              <td>Ações</td>
              <td>
                <a href="salvar-cargos.php?id=" class="btn btn-edit">Editar</a>
                <a href="action/produtos.php?id='.$row['ProdutoID'].'&acao=excluir" class="btn btn-delete">Excluir</a>
              </td>
              </tr>';
  
            }
            ?>
        </tbody>
      </table>
    </div>

<?php 
  // include dos arquivox
  include_once './include/footer.php';
  ?>