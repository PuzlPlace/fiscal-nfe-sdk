---
description: Data/hora no contrato do Fiscal-nfe — tudo UTC-0 `Y-m-d\TH:i:s\Z`; hora local da UF só dentro do XML/DANFE
---

# Data/hora — UTC-0 no contrato

O SDK espelha a regra do `fiscal-nfe` (`.claude/rules/datetime.md` de lá):

- **Entrada** (DTOs de criação e filtros `from`/`to`): data/hora só em UTC `AAAA-MM-DDThh:mm:ssZ`
  (`Y-m-d\TH:i:s\Z`, sem fração). Offset (`-03:00`, `+00:00`) a API recusa com 422 — o DTO valida
  com `PzMatches('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/')`. Filtros `from`/`to` são inclusivos.
- **Saída** (views, listas, webhooks): toda data/hora chega em UTC `...Z`, inclusive as fiscais
  `dh_*` (`dh_emi`, `dh_sai_ent`, `dh_cont`, `dh_recbto`, `dh_evento`, `dh_reg_evento`) e os
  prazos (`cancel_deadline`, `contingency.transmit_deadline`).
- **Data sem hora** (`d_*`): continua `AAAA-MM-DD`, sem fuso.
- Só quem exibe ao usuário (puzl-app) converte para a hora local. A hora local da UF (com offset)
  existe apenas dentro do XML/DANFE, montada pelo `fiscal-nfe` — nunca no contrato.

Ao escrever docblock, documentação ou exemplo: nada de "LITERAL", "LOCAL" ou `-03:00` em campo do
contrato; exemplos sempre com `...Z`. A regra de formato da entrada é gerada pelo
`tools/sync/generate.py` a partir do `UtcDateTime::RULE` do `NfeCreateRequest` (não edite o DTO
gerado à mão).
