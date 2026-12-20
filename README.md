# Android Studio Screen

Telas de um aplicativo Android, feitas no Android Studio, para cadastrar e listar peças de computador. O aplicativo se chama CtrlPeca. Os dados ficam em um banco MySQL, e o aplicativo conversa com ele por uma API em PHP. Foi feito na disciplina de Programação 3, no IFSC.

## Como funciona

```
aplicativo Android (Java)  ->  API (PHP)  ->  banco MySQL
```

O aplicativo envia e recebe dados em JSON, com a biblioteca Volley. Na tela de cadastro, ele busca os tipos de peça no banco, e o usuário preenche nome, marca, modelo e as medidas que fazem sentido para aquela peça. Outra tela lista o que já foi cadastrado.

## Como rodar

1. Crie o banco e suba a API ([instruções](api/README.md)).
2. Abra a pasta `app` no Android Studio e rode no emulador ([instruções](app/README.md)).

O aplicativo está configurado para o emulador. No celular, é preciso trocar o endereço da API.

## Arquivos

```
api/php/        programas da API
api/database/   tabelas em SQL e modelo do banco (MySQL Workbench)
app/            projeto do Android Studio
```

## Autor

João Emiliano Helrighel Freitas ([@JonHelrighel](https://github.com/JonHelrighel))
