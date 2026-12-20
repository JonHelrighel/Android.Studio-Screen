# Aplicativo

Projeto do Android Studio em Java, para Android 11 (API 30) ou mais novo.

## Como rodar

1. Suba a [API](../api/README.md).
2. Abra esta pasta no Android Studio e rode em um emulador.

O aplicativo usa o endereço `http://10.0.2.2/tp/`, que é como o emulador enxerga o `localhost` do computador. Para usar em um celular, troque `10.0.2.2` pelo IP do computador em `ContipopecaFragment.java` (uma vez) e em `CadTipopecaFragment.java` (duas vezes).

## Código

As telas do projeto ficam em `ui/tipopeca`:

| Arquivo | O que faz |
|---|---|
| `CadTipopecaFragment.java` | Tela de cadastro |
| `ContipopecaFragment.java` | Tela com a lista de peças |
| `tipopecaRecyclerViewAdapter.java` | Monta cada linha da lista |
| `model/Peca.java` e `model/TipoPeca.java` | Dados da peça e do tipo |

As telas `home`, `dashboard` e `notifications` vieram do modelo do Android Studio e não têm função no aplicativo.
