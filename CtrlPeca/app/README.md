# CtrlPeca — App Android (CtrlComputador)

Aplicativo Android nativo (Java), feito no Android Studio, que consome a
API PHP em [`../api`](../api) para cadastrar e listar peças de computador.

## Estrutura principal

```
app/
├── app/src/main/java/.../ctrlcomputador/
│   ├── MainActivity.java              → activity única, com bottom navigation
│   ├── model/
│   │   ├── Peca.java                  → modelo de uma peça
│   │   └── TipoPeca.java              → modelo de um tipo de peça
│   └── ui/
│       ├── home, dashboard, notifications  → telas base geradas pelo template do Android Studio
│       └── tipopeca/
│           ├── ContipopecaFragment.java        → lista as peças (GET conPeca.php)
│           ├── CadTipopecaFragment.java        → cadastra peça/tipo (POST cadComputador.php, GET conTipoPeca.php)
│           └── tipopecaRecyclerViewAdapter.java → adapter da lista de peças
└── app/src/main/res/...                → layouts XML, ícones, strings
```

## Tecnologias

- Java, Android SDK (minSdk 30, target/compileSdk 34)
- **Volley** para as chamadas HTTP à API
- Navigation Component + ViewModel/LiveData (parte disso ainda é o
  boilerplate padrão do template "Bottom Navigation Activity" do Android
  Studio, não totalmente aproveitado pelo app)

## Conectando com a API

As URLs da API estão fixas (hardcoded) nos fragments dentro de
`ui/tipopeca/`:

```
http://10.0.2.2/tp/conTipoPeca.php
http://10.0.2.2/tp/cadComputador.php
http://10.0.2.2/tp/conPeca.php
```

`10.0.2.2` é o endereço especial que o **emulador Android** usa para
enxergar o `localhost` da sua máquina — ou seja, essas URLs só funcionam
rodando a API localmente e testando no emulador. Para usar num celular
físico ou apontar para a API hospedada na nuvem, essas três URLs precisam
ser trocadas pelo domínio/IP real da API (o ideal é centralizar isso numa
única constante, em vez de repetir a URL em cada fragment).

## Como rodar

1. Abra a pasta `app/` no Android Studio.
2. Suba a API (veja [`../api/README.md`](../api/README.md)).
3. Ajuste as URLs citadas acima, se necessário.
4. Rode num emulador ou dispositivo físico (é preciso permissão de
   internet, já declarada no `AndroidManifest.xml`, e tráfego HTTP não
   criptografado, já habilitado via `usesCleartextTraffic="true"`).
