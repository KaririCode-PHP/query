<?php

declare(strict_types=1);

namespace KaririCode\Query\Database\Dialect\Trait;

trait QueryStructureTrait
{
    public function compileSelect(
        array $fields = [],
        bool $distinct = false,
        ?array $distinctOn = null
    ): string {
        // Se não houver campos, use *
        if (empty($fields)) {
            $fields = ['*'];
        }

        // Compila a cláusula inicial do SELECT
        $sql = 'SELECT ';

        // Adiciona DISTINCT se necessário, delegando para o método específico do dialect
        if ($distinct) {
            $sql .= $this->compileDistinct($distinctOn ?: []) . ' ';
        }

        // Compila os campos
        $sql .= $this->compileFields($fields);

        return $sql;
    }

    public function compileOrderBy(
        string $field,
        string $direction = 'ASC',
        ?string $nulls = null
    ): string {
        // Normaliza a direção
        $direction = strtoupper($direction);

        // Valida a direção
        if (!in_array($direction, ['ASC', 'DESC'])) {
            $direction = 'ASC';
        }

        // Se o campo já for uma expressão SQL completa ou função
        if (str_contains($field, '(') || str_contains($field, ' ')) {
            $quotedField = $field;
        } else {
            $quotedField = $this->quoteIdentifier($field);
        }

        $sql = $quotedField . ' ' . $direction;

        // NULLS FIRST/LAST é suportado apenas em alguns bancos
        if (null !== $nulls && $this->supportsNullsOrderBy()) {
            $nulls = strtoupper($nulls);
            if (in_array($nulls, ['FIRST', 'LAST'])) {
                $sql .= " NULLS $nulls";
            }
        }

        return $sql;
    }

    protected function compileFields(array $fields): string
    {
        return implode(', ', array_map(function ($field, $alias = null) {
            // Se o campo já for uma expressão SQL completa
            if (str_contains($field, ' AS ') || '*' === $field) {
                return $field;
            }

            // Se for um array [campo => alias]
            if (is_array($field)) {
                $alias = current($field);
                $field = key($field);
            }

            $quotedField = $this->quoteIdentifier($field);

            return $alias ? $this->alias($quotedField, $alias) : $quotedField;
        }, $fields));
    }
}
