<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerUpsert\Services;

use BackedEnum;
use Closure;
use Puzl\FiscalNfeSdk\Features\IssuerFind\Gateways\FiscalNfeSdkIssuerFindGateway;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerCustomSearchDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerListFilterDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Gateways\FiscalNfeSdkIssuerListGateway;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerSeriesDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Gateways\FiscalNfeSdkIssuerCreateGateway;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Gateways\FiscalNfeSdkIssuerUpdateGateway;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer\FiscalNfeSdkIssuerViewDto;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Cria o emitente se o CNPJ/CPF ainda não está cadastrado, ou atualiza o existente — quem
 * chama não precisa saber qual dos dois.
 *
 * 1. Procura pelo `cnpj_cpf` (identidade do emitente, única na API): busca na listagem e
 *    confere a igualdade exata, porque a busca da API é por trecho (`LIKE`).
 * 2. Não achou: POST (201). Pedido com `is_active = false` vira POST + PUT, porque todo
 *    emitente nasce ativo.
 * 3. Achou: PUT (200) do cadastro atual com as mudanças por cima — o PUT da API é completo,
 *    então o SDK mescla para nada se perder:
 *    - campo não informado mantém o atual (informado como `null` no `from()` apaga); o
 *      `logo` só vai no PUT quando informado;
 *    - série casada por `tp_amb` + `serie` herda o `id` (atualiza em vez de criar), a nova é
 *      criada e a não mencionada fica como está;
 *    - `next_number` menor que o atual é descartado: a numeração não volta, e a API recusaria.
 * 4. Corrida: dois upserts do mesmo CNPJ ao mesmo tempo — o POST que perder volta 422 em
 *    `cnpj_cpf`; o serviço procura de novo e atualiza.
 */
final class FiscalNfeSdkIssuerUpsertService
{
    /** Campos do cadastro, na ordem do DTO (sem as séries, mescladas à parte). */
    private const FIELDS = [
        'external_id', 'cnpj_cpf', 'x_nome', 'x_fant', 'ie', 'iest', 'im', 'cnae', 'crt',
        'tp_regime_ibs_cbs', 'isuf_emit',
        'x_lgr', 'nro', 'x_cpl', 'x_bairro', 'c_mun', 'x_mun', 'uf', 'cep', 'c_pais', 'x_pais', 'fone',
    ];

    private const SERIES_FIELDS = ['tp_amb', 'serie', 'description', 'numbering_mode', 'next_number', 'is_active'];

    /** Página da busca por CNPJ: o mesmo trecho pode casar com mais de um documento. */
    private const SEARCH_LIMIT = 100;

    /**
     * @param  Closure(): PzRequestInterface  $requestFactory
     */
    public function __construct(
        private readonly FiscalNfeSdkConfig $config,
        private readonly Closure $requestFactory,
    ) {
    }

    public function execute(FiscalNfeSdkIssuerUpsertDto $input): FiscalNfeSdkIssuerResultDto
    {
        $errors = $input->validationErrors();
        if ($errors !== []) {
            return FiscalNfeSdkIssuerResultDto::validationFailure($errors);
        }

        $existing = $this->findByDocument((string) $input->cnpj_cpf);
        if ($existing instanceof FiscalNfeSdkResultDto && $existing->has_error) {
            return FiscalNfeSdkIssuerResultDto::failureOf($existing);
        }

        if ($existing instanceof FiscalNfeSdkIssuerResultDto && $existing->issuer !== null) {
            return $this->update($existing->issuer, $input);
        }

        $created = (new FiscalNfeSdkIssuerCreateGateway($this->config, $this->requestFactory))->execute($this->createBody($input));

        if ($created->isValidationError() && isset($created->errors['cnpj_cpf'])) {
            // Outro upsert criou o mesmo CNPJ entre a busca e o POST: agora é update.
            $existing = $this->findByDocument((string) $input->cnpj_cpf);

            return $existing instanceof FiscalNfeSdkIssuerResultDto && $existing->issuer !== null
                ? $this->update($existing->issuer, $input)
                : $created;
        }

        if ($created->isSuccess() && $input->is_active === false && $created->issuer !== null) {
            $deactivated = $this->update($created->issuer, $input);

            // Para quem chama, continua sendo uma criação.
            return $deactivated->has_error ? $deactivated : FiscalNfeSdkIssuerResultDto::from([...$deactivated->toArray(), 'http_status' => 201]);
        }

        return $created;
    }

    /**
     * O emitente com séries e certificados, ou `null` se o documento não está cadastrado.
     * Falha da API volta como resultado com erro.
     */
    private function findByDocument(string $document): FiscalNfeSdkIssuerResultDto|FiscalNfeSdkResultDto|null
    {
        $list = new FiscalNfeSdkIssuerListGateway($this->config, $this->requestFactory);
        $filter = FiscalNfeSdkIssuerListFilterDto::from([
            'limit' => self::SEARCH_LIMIT,
            'custom_search' => FiscalNfeSdkIssuerCustomSearchDto::make($document, ['issuers.cnpj_cpf']),
        ]);

        do {
            $page = $list->execute($filter);
            if ($page->has_error) {
                return $page;
            }

            foreach ($page->items as $item) {
                if ($item->cnpj_cpf === $document && $item->public_id !== null) {
                    return (new FiscalNfeSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($item->public_id);
                }
            }

            $filter->page = $page->next_page;
        } while ($page->hasNextPage());

        return null;
    }

    private function update(FiscalNfeSdkIssuerViewDto $current, FiscalNfeSdkIssuerUpsertDto $input): FiscalNfeSdkIssuerResultDto
    {
        return (new FiscalNfeSdkIssuerUpdateGateway($this->config, $this->requestFactory))
            ->execute((string) $current->public_id, $this->updateBody($current, $input));
    }

    /**
     * @return array<string, mixed>
     */
    private function createBody(FiscalNfeSdkIssuerUpsertDto $input): array
    {
        $body = $input->toPayload();
        unset($body['is_active']);
        $body['issuer_series'] ??= [];

        return $body;
    }

    /**
     * O cadastro atual com as mudanças do pedido por cima — o corpo do PUT completo.
     *
     * @return array<string, mixed>
     */
    private function updateBody(FiscalNfeSdkIssuerViewDto $current, FiscalNfeSdkIssuerUpsertDto $input): array
    {
        $body = [];
        foreach (self::FIELDS as $field) {
            $body[$field] = self::changed($input, $field) ? self::scalar($input->{$field}) : $current->{$field};
        }

        // A view não traz o logo (só o hash): fora do pedido, a API mantém o atual.
        if (self::changed($input, 'logo')) {
            $body['logo'] = $input->logo;
        }

        $body['is_active'] = $input->is_active ?? $current->is_active;
        $body['issuer_series'] = $this->mergeSeries($current, $input);

        return $body;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mergeSeries(FiscalNfeSdkIssuerViewDto $current, FiscalNfeSdkIssuerUpsertDto $input): array
    {
        $merged = [];
        foreach ($current->issuer_series as $series) {
            $merged[$series->tp_amb.'|'.$series->serie] = [
                'id' => $series->id,
                'tp_amb' => $series->tp_amb,
                'serie' => $series->serie,
                'description' => $series->description,
                'numbering_mode' => $series->numbering_mode,
                'next_number' => $series->next_number,
                'is_active' => $series->is_active,
            ];
        }

        foreach ($input->issuer_series as $series) {
            $key = self::scalar($series->tp_amb).'|'.$series->serie;
            $existing = $merged[$key] ?? null;
            $values = $existing ?? [];

            foreach (self::SERIES_FIELDS as $field) {
                if (self::changed($series, $field)) {
                    $values[$field] = self::scalar($series->{$field});
                }
            }

            // Numeração não volta: um número menor que o atual seria recusado pela API (406).
            if ($existing !== null && (int) ($values['next_number'] ?? 0) < (int) $existing['next_number']) {
                $values['next_number'] = $existing['next_number'];
            }

            $merged[$key] = $values;
        }

        return array_values(array_map(
            static fn (array $series): array => array_filter($series, static fn (mixed $value): bool => $value !== null),
            $merged,
        ));
    }

    /**
     * O campo deve sobrescrever o atual? Sim se veio no `from()` (inclusive como `null`, para
     * apagar) ou se foi preenchido por atribuição.
     */
    private static function changed(FiscalNfeSdkIssuerUpsertDto|FiscalNfeSdkIssuerSeriesDto $dto, string $field): bool
    {
        return $dto->{$field} !== null || $dto->wasProvided($field);
    }

    private static function scalar(mixed $value): mixed
    {
        return $value instanceof BackedEnum ? $value->value : $value;
    }
}
