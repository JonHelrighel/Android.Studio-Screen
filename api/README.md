# API

Três programas em PHP, sem framework, que leem e gravam no MySQL.

| Método | Arquivo | O que faz |
|---|---|---|
| GET | `conTipoPeca.php` | Lista os tipos de peça |
| GET | `conPeca.php` | Lista as peças cadastradas |
| POST | `cadComputador.php` | Cadastra uma peça |

## Como rodar

1. No MySQL, importe `database/tipopeca_tipopeca.sql` e depois `database/tipopeca_peca.sql`. Os arquivos criam o banco `tipopeca`. A ordem importa, porque a segunda tabela usa a primeira.
2. Copie `php/conexao.example.php` para `php/conexao.php` e preencha com os dados do seu banco. O `conexao.php` está no `.gitignore`, para a senha não ir ao GitHub.
3. Copie a pasta `php` para dentro do servidor (Apache com PHP, por exemplo) com o nome `tp`. O aplicativo procura a API em `http://localhost/tp/`.

## Cadastro

O `cadComputador.php` recebe um JSON:

```json
{
  "nmPeca": "SSD Kingston NV2 1TB",
  "deMarca": "Kingston",
  "deModelo": "NV2",
  "idTipoPeca": 1,
  "vlCapacidade": 1000
}
```

Nome, marca, modelo e tipo são obrigatórios. `vlPotencia`, `vlCapacidade`, `vlPolegadas` e `vlDpi` são opcionais, porque dependem da peça: potência para fonte, polegadas para monitor, DPI para mouse.
