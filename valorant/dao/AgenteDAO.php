<?php

require_once("modelo/Agente.php");

class AgenteDAO
{
    public function inserir(Agente $agente)
    {

        $sql = "INSERT INTO
            agente (nome, funcao, pais, ultimate, dificuldade)
            VALUES (?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(
            [
                $agente->getNome(),
                $agente->getFuncao(),
                $agente->getPais(),
                $agente->getUltimate(),
                $agente->getDificuldade(),
            ]
        );
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM agente";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $agentes = $this->mapear($dados);

        return $agentes;
    }

    public function buscarId($id): ?Agente
    {
        $sql = "SELECT * FROM agente WHERE id = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute([$id]);

        $dados = $stm->fetchAll();

        if (count($dados) == 0) {
            return null;
        }

        $agentes = $this->mapear($dados);
        return $agentes[0];
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM agente WHERE id = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute([$id]);
    }

    private function mapear(array $dados): array
    {

        $agentes = [];

        foreach ($dados as $d) {
            $agente = new Agente(
                $d["nome"],
                $d["funcao"],
                $d["pais"],
                $d["ultimate"],
                $d["dificuldade"]
            );
            $agente->setId($d["id"]);

            array_push($agentes, $agente);
        }

        return $agentes;
    }
}
