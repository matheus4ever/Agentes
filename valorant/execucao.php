<?php

require_once "util/Conexao.php";
require_once "modelo/Agente.php";
require_once "dao/AgenteDAO.php";

$agenteDAO = new AgenteDAO();

do {
    echo "\n\n---VALORANT - AGENTES----\n";
    echo "1- Cadastrar agente\n";
    echo "2- Listar\n";
    echo "3- Buscar\n";
    echo "4- Excluir\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");

    switch ($opcao) {

        case 1:
            //inserir agente
            $nome = readline("Informe o nome do agente: ");

            echo "\n Funções: Duelista, Iniciador, Controlador, Sentinela\n";
            $funcao = readline("Informe a função do agente: ");

            $pais = readline("Informe o país de origem do agente: ");

            $ultimate = readline("Informe o nome da ultimate: ");

            $dificuldade = readline("Informe a dificuldade do agente (1 a 3): ");
            if ($dificuldade < 1 or $dificuldade > 3) {

                echo "\n\n a dificuldade deve ser de 1 a 3.\n";
                break;
            }

            $agente = new Agente($nome, $funcao, $pais, $ultimate, (int) $dificuldade);

            $agenteDAO->inserir($agente);

            echo "Agente cadastrado com sucesso!\n";

            break;

        case 2:
            //listar agentes

            $agentes = $agenteDAO->listar();
            foreach ($agentes as $a) {
                echo "\n" . $a . "\n";
            }

            break;

        case 3:
            //buscar agente
            $id = readline("Informe o ID do agente: ");

            $agente = $agenteDAO->buscarId((int) $id);

            if ($agente) {
                echo "\n" . $agente . "\n";
            } else {
                echo "Agente não encontrado!\n";
            }
            break;

        case 4:
            //excluir agente
            $id = readline("Informe o ID do agente: ");

            $agente = $agenteDAO->buscarId((int) $id);
            if ($agente != null) {

                $agenteDAO->excluir((int) $id);

                echo "Agente excluído com sucesso!\n";
            } else
                echo "Agente não encontrado!\n";

            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!\n";
    }
} while ($opcao != 0);
