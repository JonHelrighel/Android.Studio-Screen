Here, we basicaly have an Android screen that connects to a database, created so we can learn how to use PHP and Java in the Programming 3 course.


# CtrlPeca

Sistema de cadastro e consulta de peças de computador, desenvolvido como
trabalho acadêmico. O projeto é dividido em duas partes, que antes viviam em
repositórios separados (`CtrlPecaApi` e `CtrlPecaApp`) e agora estão reunidas
neste único repositório:

```
CtrlPeca/
├── api/    → Back-end em PHP + MySQL (recebe e serve os dados das peças)
└── app/    → Aplicativo Android (Java) que consome a API
```

## Como as duas partes se conversam

O app Android (em `app/`) faz requisições HTTP com a biblioteca **Volley**
para os scripts PHP (em `api/`), que por sua vez leem e gravam num banco
**MySQL**. Resumo do fluxo:

1. App monta um JSON (ex: nome, marca, modelo da peça) e envia via POST.
2. O script PHP correspondente (`api/php/*.php`) recebe, valida, executa a
   query no MySQL e devolve uma resposta em JSON.
3. O app lê a resposta e atualiza a tela (lista de peças, tipos de peça etc.).

## Onde começar

- Para mexer no back-end / banco de dados → veja [`api/README.md`](api/README.md)
- Para mexer no aplicativo Android → veja [`app/README.md`](app/README.md)

## Status / pontos de atenção herdados dos repositórios originais

- Eu removi o arquivo `conexao.php` original (do repositório da API) porque tinha a senha do
  banco de dados em texto puro e público no GitHub. Ela **foi removida** desta
  cópia, veja o aviso de segurança em [`api/README.md`](api/README.md).
- O app aponta para `http://10.0.2.2/...`, que só funciona no **emulador**
  Android (é o alias para `localhost` da máquina host). Para rodar em celular
  físico é preciso trocar pelo IP/domínio real da API.
- Havia uma pasta duplicada (`Control_Api_Emiliano/`) com uma versão mais
  antiga dos mesmos scripts PHP, apontando para um MySQL local
  (`127.0.0.1`/`root`/`aluno`). Ela foi descartada nesta reorganização — o
  código válido é o que estava em `tp-php/` (versão mais nova, com banco na
  nuvem). Os dumps SQL e o modelo do MySQL Workbench dessa pasta foram
  mantidos em `api/database/`.
