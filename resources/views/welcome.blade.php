<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f3">
    <title>sandja — Encomendas</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <header class="topbar">
        <a class="brand" href="#" aria-label="sandja, início">
            <span class="brand-mark" aria-hidden="true">s</span>
            <span>sandja<span class="brand-dot">.</span></span>
        </a>
        <div class="topbar-note"><span class="status-dot"></span> Fresco, feito agora</div>
        <a class="cart-link" href="#encomenda">
            <span aria-hidden="true">🛍️</span>
            <span>O teu pedido</span>
            <span class="cart-count" id="cart-count" aria-live="polite">0</span>
        </a>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> COMIDA BOA, SEM COMPLICAÇÕES</p>
                <h1>Hoje sabe<br>a <span>qualquer coisa.</span></h1>
                <p class="hero-description">Escolhe os teus favoritos. Nós tratamos do resto — com ingredientes frescos e muito carinho.</p>
                <a class="hero-cta" href="#menu">Ver o menu <span aria-hidden="true">↓</span></a>
            </div>
            <div class="hero-art" aria-label="Ilustração de uma refeição">
                <div class="art-sun"></div>
                <div class="art-caption"><span>feito com</span><strong>♡ carinho</strong></div>
                <div class="food-plate">
                    <div class="plate-rim"></div>
                    <span class="food-item food-one">🥗</span>
                    <span class="food-item food-two">🍅</span>
                    <span class="food-item food-three">🥑</span>
                    <span class="food-item food-four">🍋</span>
                    <span class="food-item food-five">🫒</span>
                </div>
                <span class="art-sparkle sparkle-one">✳</span>
                <span class="art-sparkle sparkle-two">✳</span>
                <span class="art-leaf">✦</span>
            </div>
        </section>

        <section class="menu-section" id="menu">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> ESCOLHIDOS A DEDO</p>
                    <h2>O nosso menu<span class="brand-dot">.</span></h2>
                </div>
                <label class="search-box">
                    <span aria-hidden="true">⌕</span>
                    <input id="search-input" type="search" placeholder="O que te apetece?" aria-label="Pesquisar no menu">
                    <kbd>/</kbd>
                </label>
            </div>

            <div class="menu-layout">
                <div class="menu-main">
                    <div class="category-list" role="group" aria-label="Filtrar por categoria">
                        <button class="category-button active" type="button" data-category="all">Tudo <span>06</span></button>
                        <button class="category-button" type="button" data-category="Pratos">Pratos</button>
                        <button class="category-button" type="button" data-category="Bebidas">Bebidas</button>
                        <button class="category-button" type="button" data-category="Sobremesas">Sobremesas</button>
                    </div>
                    <div class="product-grid" id="product-grid" aria-live="polite"></div>
                    <p class="empty-menu" id="empty-menu" hidden>Não encontrámos nada. Tenta outra pesquisa. 🌿</p>
                    <p class="menu-footnote"><span>✦</span> Tudo preparado na hora. Prometemos.</p>
                </div>

                <aside class="order-card" id="encomenda" aria-labelledby="order-title">
                    <div class="order-card-heading">
                        <div>
                            <p class="eyebrow">A TUA ESCOLHA</p>
                            <h3 id="order-title">O teu pedido</h3>
                        </div>
                        <span class="bag-icon" aria-hidden="true">🧺</span>
                    </div>
                    <div class="order-items" id="order-items">
                        <div class="cart-empty">
                            <span aria-hidden="true">🍽️</span>
                            <p>Ainda não escolheste nada.</p>
                            <small>O teu próximo favorito está ali em cima.</small>
                        </div>
                    </div>
                    <div class="order-total">
                        <span>Total</span>
                        <strong id="order-total">0,00 €</strong>
                    </div>
                    <button class="checkout-button" id="checkout-button" type="button">
                        Continuar com o pedido <span aria-hidden="true">→</span>
                    </button>
                    <p class="checkout-note"><span aria-hidden="true">♡</span> Encomenda de demonstração — não há pagamentos.</p>
                </aside>
            </div>
        </section>
    </main>

    <footer class="footer">
        <a class="brand footer-brand" href="#"><span class="brand-mark" aria-hidden="true">s</span><span>sandja<span class="brand-dot">.</span></span></a>
        <span>Feito com carinho, servido com alegria.</span>
        <span>© 2026 sandja</span>
    </footer>

    <dialog class="checkout-dialog" id="checkout-dialog" aria-labelledby="dialog-title">
        <button class="dialog-close" type="button" id="close-dialog" aria-label="Fechar">×</button>
        <div class="dialog-icon" aria-hidden="true">✦</div>
        <p class="eyebrow">SÓ MAIS UM PASSO</p>
        <h2 id="dialog-title">Onde te encontramos?</h2>
        <p class="dialog-description">Deixa os teus dados e preparamos o teu pedido.</p>
        <form id="checkout-form" novalidate>
            <label for="customer-name">O teu nome</label>
            <input id="customer-name" name="name" type="text" placeholder="Como te chamamos?">
            <label for="customer-email">Email</label>
            <input id="customer-email" name="email" type="email" placeholder="ola@exemplo.pt">
            <button class="checkout-button dialog-submit" type="submit">Confirmar pedido <span aria-hidden="true">→</span></button>
        </form>
        <p class="success-message" id="success-message" role="status" hidden></p>
    </dialog>

    <script>
        window.menuProducts = [
            { id: 1, name: 'Bowl mediterrânica', description: 'Quinoa, abacate, tomate cherry e molho de tahini.', price: 9.50, category: 'Pratos', emoji: '🥗', tag: 'MAIS PEDIDO', color: 'mint' },
            { id: 2, name: 'Tosta de abacate', description: 'Pão de fermentação lenta, abacate e ovo a baixa temperatura.', price: 7.80, category: 'Pratos', emoji: '🥑', tag: 'VEGETARIANO', color: 'peach' },
            { id: 3, name: 'Limonada da casa', description: 'Limão acabado de espremer, hortelã e um toque de gengibre.', price: 3.20, category: 'Bebidas', emoji: '🍋', tag: 'FRESQUINHA', color: 'lemon' },
            { id: 4, name: 'Pasta do mercado', description: 'Massa fresca, pesto de manjericão e parmesão ralado na hora.', price: 11.00, category: 'Pratos', emoji: '🍝', tag: '', color: 'lavender' },
            { id: 5, name: 'Bolo de cenoura', description: 'Fofo, caseiro e com cobertura de chocolate negro.', price: 4.50, category: 'Sobremesas', emoji: '🍰', tag: 'DO DIA', color: 'pink' },
            { id: 6, name: 'Chá gelado de pêssego', description: 'Chá preto, pêssego maduro e muito gelo.', price: 3.50, category: 'Bebidas', emoji: '🧋', tag: '', color: 'blue' }
        ];
    </script>
</body>
</html>
