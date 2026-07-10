<?php
include('../config.php');

$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$contexto = substr($request_uri, 0, strpos($request_uri, '/', 1) ?: 0);
$username = $_COOKIE["usuario"] ?? '';
$perfil = $_COOKIE["perfil"] ?? '';

// verifica se usuario esta logado no sistema
if($username === '') {
  header("Location: $contexto/login.php");
  exit;
}

$sql = "SELECT PRODUTO.CODIGO, PRODUTO.DESCRICAO, ESTOQUE.QUANTIDADE, FORNECEDOR.NOME AS FORNECEDOR";
$sql = $sql . " FROM PRODUTO, ESTOQUE, LOJA, FORNECEDOR, CATEGORIA";
$sql = $sql . " WHERE PRODUTO.ID = ESTOQUE.ID_PRODUTO";
$sql = $sql . " AND LOJA.ID = ESTOQUE.ID_LOJA";
$sql = $sql . " AND FORNECEDOR.ID = PRODUTO.ID_FORNECEDOR";
$sql = $sql . " AND CATEGORIA.ID = PRODUTO.ID_CATEGORIA";

$post_categoria = $_POST['CATEGORIA'] ?? '';
$post_fornecedor = $_POST['FORNECEDOR'] ?? '';
$post_descricao = $_POST['DESCRICAO'] ?? '';
$post_codigo = $_POST['CODIGO'] ?? '';
$post_ativo = $_POST['ATIVO'] ?? '';

$sql = $sql . " AND CATEGORIA.NOME LIKE '%{$post_categoria}%'";
$sql = $sql . " AND FORNECEDOR.NOME LIKE '%{$post_fornecedor}%'";
$sql = $sql . " AND PRODUTO.DESCRICAO LIKE '%{$post_descricao}%'";
$sql = $sql . " AND PRODUTO.CODIGO LIKE '%{$post_codigo}%'";
if($post_ativo != '') {
    $ATIVO = $post_ativo == 'Sim' ? true : false;
    if($ATIVO) {
        $sql = $sql . " AND PRODUTO.ATIVO = 1";
    } else {
        $sql = $sql . " AND PRODUTO.ATIVO = 0";
    }
} else {
    $sql = $sql . " AND PRODUTO.ATIVO = 1";
}
$sql = $sql . " ORDER BY FORNECEDOR.ORDEM, PRODUTO.CODIGO, LOJA.ORDEM";
$result = executeQuery($sql);
$nbrows = mysqli_num_rows($result);

header("Pragma: no-cache");
header("Content-type: application/vnd.ms-excel");
header("Content-type: application/x-msexcel");
header("Content-Disposition: attachment; filename=ESTOQUE_GERAL_".date("d-m-Y").".xls");

echo '
<table border="1" style="font-family: verdana; font-size: 11px">
    <tr style="font-weight: bold;">
        <td style="background-color: rgb(192,192,192); width: 100px;text-align: center;">Codigo</td>
        <td style="background-color: rgb(192,192,192); width: 350px">Descricao</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">QG</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">Beiramar</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">Itaguacu</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">Mueller</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">Mueller Deposito</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">Total</td>
    </tr>';
    
    $tot = array(0,0,0,0,0);
    $totLinha = 0;
    $codigo = null;
    $fornecedor = null;
    if($nbrows>0){
        while($rec = mysqli_fetch_array($result)){
            $fornecedorNovo = $rec['FORNECEDOR'];
            $codigoNovo = $rec['CODIGO'];
            if($codigo != $codigoNovo) {
                $contador = 0;
                if($codigo != 0){
                    echo "<td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;'>$totLinha</td></tr>";
                }
                if($fornecedor != $fornecedorNovo) {
                    echo "</tr><tr><td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;' colspan=8>$fornecedorNovo</td></tr>";
                    $fornecedor = $fornecedorNovo;    
                }
                $totLinha = 0;
                $codigo = $codigoNovo;
                echo "<tr><td style='text-align: center;'>$codigo</td>\n";
                echo "<td nowrap>{$rec['DESCRICAO']}</td>\n";
                echo "<td style='text-align: center;'>{$rec['QUANTIDADE']}</td>\n";
            } else {
                echo "<td style='text-align: center;'>{$rec['QUANTIDADE']}</td>\n";
            }
            $totLinha = $totLinha + $rec['QUANTIDADE'];
            $tot[$contador] = $tot[$contador] + $rec['QUANTIDADE'];
            $contador++;
        }
        echo "<td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;'>$totLinha</td></tr>";
    }

    echo '
        <tr style="font-weight: bold;">
        <td style="background-color: rgb(192,192,192); width: 350px" colspan="2">TOTAL</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.$tot[0].'</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.$tot[1].'</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.$tot[2].'</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.$tot[3].'</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.$tot[4].'</td>
        <td style="background-color: rgb(192,192,192); width: 80px; text-align: center;">'.($tot[0] + $tot[1] + $tot[2] + $tot[3] + $tot[4]).'</td>
    </tr>
</table>
</div>';