<?php
include('cabecalho.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Controle de Estoque</title>
    </head>
    <body>        
        <p><div id="formulario" style="font-family: verdana;font-size: 11px;padding:20px; vertical-align: top"> 
            <h3>
                Lojas<br><br>
                <a href="movimento/list.php">Cadastro de Movimento Diário</a><br><br>
                <a href="troca/list.php">Troca de Produtos</a><br><br>
                <a href="danificado/list.php">Baixa de Produtos Danificados</a><br><br>
                <a href="relatorio/estoque-geral.php">Relatório de Estoque Geral</a><br><br>
                <?php 
                    if($perfil == 'GERENTE' || $perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                        echo "<br>Gerentes<br><br>";
                		echo "<a href='entrada/list.php'>Entrada de Produtos</a><br><br>";
                        echo "<a href='transferencia/list.php'>Transferência de Produtos</a><br><br>";
                        echo "<a href='contagem/list.php'>Contagem de Estoque</a><br><br>";
                    }
                    if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                        echo "<br>Supervisores<br><br>";
                        echo "<a href='fornecedor/list.php'>Cadastro de Fornecedores</a><br><br>";
                		echo "<a href='categoria/list.php'>Cadastro de Categorias</a><br><br>";
                        echo "<a href='produto/list.php'>Cadastro de Produtos</a><br><br>";
                        echo "<a href='relatorio/movimentos.php'>Relatório de Movimentos</a><br><br>";
                        echo "<a href='relatorio/entradas.php'>Relatório de Entradas</a><br><br>";
                        echo "<a href='relatorio/transferencias.php'>Relatório de Transferências</a><br><br>";
                        echo "<a href='relatorio/contagens.php'>Relatório de Contagens</a><br><br>";
                        echo "<a href='relatorio/danificados.php'>Relatório de Produtos Danificados</a><br><br>";
                    }
                    if($perfil == 'ADMINISTRADOR') {
                        echo "<br>Administradores<br><br>";
                        echo "<a href='relatorio/resumo-mensal.php'>Relatório de Resumo Mensal</a><br><br>";
                        echo "<a href='relatorio/resumo-mensal-loja.php'>Relatório de Resumo Mensal por Loja</a><br><br>";
                        echo "<a href='relatorio/cartoes.php'>Relatório de Cartões de Crédito/Débito</a><br><br>";
                        echo "<a href='relatorio/cartoes-loja.php'>Relatório de Cartões de Crédito/Débito por Loja</a><br><br>";
                        echo "<a href='usuario/list.php'>Cadastro de Usuários</a><br><br>"; 
                        echo "<a href='usuario/acessos.php'>Histórico de Acessos dos Usuários</a><br><br>"; 
                    }
                ?>
            </h3>
        </div>
    </body>
</html>
