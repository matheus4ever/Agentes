<?php

class Agente
{

    //Atributos
    private int $id;
    private string $nome;
    private string $funcao;
    private string $pais;
    private string $ultimate;
    private int $dificuldade;

    //Métodos
    public function __construct(
        string $nome,
        string $funcao,
        string $pais,
        string $ultimate,
        int $dificuldade
    ) {
        $this->nome = $nome;
        $this->funcao = $funcao;
        $this->pais = $pais;
        $this->ultimate = $ultimate;
        $this->dificuldade = $dificuldade;
    }

    public function __toString()
    {
        $dados = sprintf(
            "%d | %s | %s | %s | ult: %s | dificuldade: %d",
            $this->id,
            $this->nome,
            $this->funcao,
            $this->pais,
            $this->ultimate,
            $this->dificuldade
        );
        return $dados;
    }

    //GETs e SETs
    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    public function getFuncao(): string
    {
        return $this->funcao;
    }

    public function setFuncao(string $funcao): self
    {
        $this->funcao = $funcao;

        return $this;
    }

    public function getPais(): string
    {
        return $this->pais;
    }

    public function setPais(string $pais): self
    {
        $this->pais = $pais;

        return $this;
    }

    public function getUltimate(): string
    {
        return $this->ultimate;
    }

    public function setUltimate(string $ultimate): self
    {
        $this->ultimate = $ultimate;

        return $this;
    }

    public function getDificuldade(): int
    {
        return $this->dificuldade;
    }

    public function setDificuldade(int $dificuldade): self
    {
        $this->dificuldade = $dificuldade;

        return $this;
    }
}
