<?php

return [
    'between' => [
        'numeric' => ':Attribute deve estar entre :min e :max.',
    ],
    'date' => ':Attribute não é uma data válida.',
    'email' => ':Attribute deve ser um endereço de e-mail válido.',
    'enum' => ':Attribute selecionado é inválido.',
    'exists' => ':Attribute selecionado é inválido.',
    'gt' => [
        'numeric' => ':Attribute deve ser maior que :value.',
    ],
    'integer' => ':Attribute deve ser um número inteiro.',
    'max' => [
        'numeric' => ':Attribute não pode ser maior que :max.',
        'string' => ':Attribute não pode ter mais de :max caracteres.',
    ],
    'numeric' => ':Attribute deve ser um número.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => ':Attribute deve ser um texto.',
    'unique' => 'Já existe um registro com este valor em :attribute.',

    'attributes' => [
        'account_id' => 'conta',
        'amount' => 'valor',
        'category_id' => 'categoria',
        'date' => 'data',
        'description' => 'descrição',
        'email' => 'e-mail',
        'from' => 'data inicial',
        'initial_balance' => 'saldo inicial',
        'name' => 'nome',
        'password' => 'senha',
        'to' => 'data final',
        'type' => 'tipo',
    ],
];
