# CtrlPeca — API (PHP + MySQL)

Back-end simples em PHP puro (sem framework), usando `mysqli`, que dá suporte
ao aplicativo Android em [`../app`](../app).

## ⚠️ Aviso de segurança

O `conexao.php` original (público no repositório antigo `CtrlPecaApi`) tinha
host, usuário e senha de um banco MySQL na nuvem (Aiven) gravados direto no
código. **Essa credencial precisa ser trocada no painel da Aiven**, já que
ficou exposta publicamente por um tempo. Por isso, aqui só existe um arquivo
de exemplo, sem segredos: `php/conexao.example.php`.

## Estrutura

```
api/
├── php/
│   ├── conexao.example.php   → modelo de configuração de conexão (copie para conexao.php)
│   ├── conTipoPeca.php       → GET: lista os tipos de peça (idTipoPeca, nmTipoPeca)
│   ├── conPeca.php           → GET: lista todas as peças cadastradas
│   └── cadComputador.php     → POST: cadastra uma nova peça
└── database/
    ├── tipopeca_tipopeca.sql → dump da tabela "tipopeca"
    ├── tipopeca_peca.sql     → dump da tabela "peca"
    └── Banco De dados.mwb    → modelo do banco no MySQL Workbench
```

## Modelo de dados

- **tipopeca** (`idTipoPeca`, `nmTipoPeca`) — categorias de peça (ex: SSD,
  Placa de vídeo, Mouse...).
- **peca** (`idPeca`, `nmPeca`, `deMarca`, `vlPotencia`, `deModelo`,
  `vlCapacidade`, `idTipoPeca`, `vlPolegadas`, `vlDpi`) — peças cadastradas,
  com chave estrangeira para `tipopeca`. Os campos `vlPotencia`,
  `vlCapacidade`, `vlPolegadas` e `vlDpi` são opcionais (fazem sentido
  dependendo do tipo de peça: fonte, SSD, monitor, mouse etc.).

## Como rodar localmente

1. Suba um MySQL (local ou em nuvem) e importe os dois arquivos `.sql` de
   `database/`, na ordem: `tipopeca_tipopeca.sql` primeiro (por causa da
   chave estrangeira), depois `tipopeca_peca.sql`.
2. Copie `php/conexao.example.php` para `php/conexao.php` e preencha com os
   dados do seu banco (ou exporte as variáveis de ambiente `DB_HOST`,
   `DB_PORT`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`).
3. Coloque a pasta `php/` para ser servida por um Apache/Nginx com PHP (ou
   rode `php -S 0.0.0.0:80 -t php` para um teste rápido).
4. Ajuste, no app Android, a URL base para onde a API está rodando (veja
   [`../app/README.md`](../app/README.md)).

## Endpoints

| Método | Arquivo               | Descrição                              |
|--------|-----------------------|-----------------------------------------|
| GET    | `conTipoPeca.php`     | Lista os tipos de peça                  |
| GET    | `conPeca.php`         | Lista todas as peças cadastradas        |
| POST   | `cadComputador.php`   | Cadastra uma peça nova (JSON no body)   |

`cadComputador.php` espera um JSON como:

```json
{
  "nmPeca": "SSD Kingston NV2 1TB",
  "deMarca": "Kingston",
  "deModelo": "NV2",
  "idTipoPeca": 1,
  "vlCapacidade": 1000
}
```
