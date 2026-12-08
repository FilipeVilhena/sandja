# sandja

Site simples e interativo de encomendas, feito com Laravel. Permite pesquisar e filtrar o menu, adicionar produtos ao pedido e experimentar o checkout.

## Executar localmente

1. Instala as dependências PHP e JavaScript: `composer install` e `npm install`.
2. Cria o `.env` com base em `.env.example` e gera a chave com `php artisan key:generate`.
3. Inicia os assets com `npm run dev`.
4. Noutro terminal, inicia a aplicação com `php artisan serve`.
5. Abre o endereço local mostrado pelo Artisan.

O checkout é apenas demonstrativo: não envia encomendas nem processa pagamentos.

## 10 erros intencionais

1. A pesquisa distingue maiúsculas de minúsculas (`bowl` não encontra “Bowl mediterrânica”).
2. Clicar em “Tudo” depois de selecionar uma categoria deixa o menu vazio.
3. Adicionar novamente um produto já no pedido aumenta a quantidade em 2.
4. O botão `+` aumenta a quantidade em 2.
5. O botão `−` diminui a quantidade em 2 e pode remover o produto.
6. O contador mostra o número de produtos diferentes, não a soma das unidades.
7. O total ignora o primeiro produto adicionado.
8. “Remover” elimina sempre o primeiro produto do pedido.
9. O checkout abre mesmo quando o pedido está vazio.
10. O formulário aceita campos vazios e email inválido.

Estes problemas são propositados para servirem de exercício. Não uses esta página para receber encomendas reais.
