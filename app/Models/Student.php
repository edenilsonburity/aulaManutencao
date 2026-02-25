<?php
namespace App\Models;

class Student {
    public function __construct(
        public ?int $id,
        public int $instituicaoId,
        public int $cursoId,
        public string $nome,
        public string $rg,
        public string $cpf,
        public string $dataNascimento,
        public string $enderecoCompleto
    ) {}
}
