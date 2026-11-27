<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="LeanTech mechanical keyboards, switches, keycaps, and custom keyboard builds."
    >

    <title>LeanTech</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>
<body>
    {{-- ╭─[ LEANTECH : DYNAMIC ISLAND ]─────────────────────────╮ --}}
    {{-- ╰───────────────────────────────────────────────────────╯ --}}

    <header class="floating-nav">

        <nav class="nav-island">


            {{-- └─ Brand --}}

            <a
                href="/"
                class="nav-brand"
            >

                <span class="brand-mark"></span>

                <span>
                    LeanTech
                </span>

            </a>

            {{-- └─ Navigation Links --}}

            <div class="nav-links">

                <a href="#shop">
                    Shop
                </a>

                <a href="#customize">
                    Customize
                </a>

                <a href="#sound-lab">
                    Sound Lab
                </a>

                <a href="#about">
                    About
                </a>

            </div>

            @auth
                <a href="{{ route('dashboard') }}" class="pos-shortcut" title="Open POS dashboard">POS</a>
            @else
                <a href="{{ route('login') }}" class="pos-shortcut" title="Staff POS login">POS</a>
            @endauth

            {{-- └─ Shopping Cart --}}

            <a
                href="#cart"
                class="cart-button"
                aria-label="Shopping cart"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >

                    <circle
                        cx="9"
                        cy="20"
                        r="1"
                    ></circle>

                    <circle
                        cx="19"
                        cy="20"
                        r="1"
                    ></circle>

                    <path
                        d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"
                    ></path>

                </svg>

                <span class="cart-count">
                    0
                </span>
            </a>
        </nav>
    </header>

    {{-- ╭─[ LEANTECH : MAIN CONTENT ]───────────────────────────╮ --}}
    {{-- ╰───────────────────────────────────────────────────────╯ --}}
    <main>

        {{-- ╭─[ LEANTECH : HERO ]───────────────────────────────────╮ --}}
        {{-- ╰───────────────────────────────────────────────────────╯ --}}

        <section class="hero">

            <div class="container hero-content">


                {{-- └─ Eyebrow --}}

                <p class="eyebrow">
                    Mechanical keyboards, made personal.
                </p>


                {{-- └─ Main Heading --}}

                <h1>

                    Build something

                    <span class="gradient-text">
                        worth typing on.
                    </span>

                </h1>

                {{-- └─ Description --}}

                <p class="hero-description">
                    Discover keyboards, switches, keycaps,
                    and everything you need to create a board
                    that looks, feels, and sounds like yours.
                </p>
            </div>
        </section>

        {{-- ╭─[ LEANTECH : KEYBOARD TRANSITION ]──────────────────────╮ --}}
        {{-- ╰─────────────────────────────────────────────────────────╯ --}}

        <section class="keyboard-transition-section">

            <div class="keyboard-label">
                <span>LT / 001</span>
                <span>ENGINEERED FOR TOUCH</span>
            </div>

            <x-keyboard />

        </section>

        {{-- ╭─[ LEANTECH : COMPONENTS ]───────────────────────────────╮ --}}
        {{-- ╰─────────────────────────────────────────────────────────╯ --}}

        <section
            class="components-section"
            id="shop"
        >

            <div class="container components-container">


                {{-- └─ Section Header --}}

                <div class="components-header">

                    <div class="section-index">
                        <span>01</span>
                        <span>/</span>
                        <span>COMPONENTS</span>
                    </div>

                    <p class="section-code">
                        LT / BUILD—001
                    </p>

                </div>


                {{-- └─ Editorial Heading --}}

                <div class="components-intro">

                    <h2>
                        EVERY KEY
                        <span>STARTS WITH</span>
                        A CHOICE.
                    </h2>

                    <p>
                        Shape the way your keyboard looks,
                        feels, and sounds — one component
                        at a time.
                    </p>

                </div>


                {{-- └─ Component Categories --}}

                <div class="component-list">


                    {{-- └─ Keyboards --}}

                    <a
                        href="#product-catalog"
                        class="component-item"
                    >

                        <div class="component-number">
                            01
                        </div>

                        <div class="component-name">

                            <span class="component-label">
                                FOUNDATION
                            </span>

                            <h3>
                                Keyboards
                            </h3>

                        </div>

                        <div class="component-description">
                            60% / 65% / 75% / TKL
                        </div>

                        <div class="component-arrow">
                            ↗
                        </div>

                    </a>


                    {{-- └─ Switches --}}

                    <a
                        href="#product-catalog"
                        class="component-item"
                    >

                        <div class="component-number">
                            02
                        </div>

                        <div class="component-name">

                            <span class="component-label">
                                FEEL + SOUND
                            </span>

                            <h3>
                                Switches
                            </h3>

                        </div>

                        <div class="component-description">
                            LINEAR / TACTILE / CLICKY
                        </div>

                        <div class="component-arrow">
                            ↗
                        </div>

                    </a>


                    {{-- └─ Keycaps --}}

                    <a
                        href="#product-catalog"
                        class="component-item"
                    >

                        <div class="component-number">
                            03
                        </div>

                        <div class="component-name">

                            <span class="component-label">
                                FORM + CHARACTER
                            </span>

                            <h3>
                                Keycaps
                            </h3>

                        </div>

                        <div class="component-description">
                            CHERRY / MOA / XDA / OEM
                        </div>

                        <div class="component-arrow">
                            ↗
                        </div>
                    </a>
                </div>

                <div class="catalog" id="product-catalog">
                    <div class="catalog-toolbar">
                        <div>
                            <p class="catalog-kicker">CURATED FOR YOUR NEXT BUILD</p>
                            <h3>Shop the collection.</h3>
                        </div>
                        <div class="catalog-filters" aria-label="Filter products">
                            <button class="is-active" data-filter="all">All</button>
                            <button data-filter="keyboard">Keyboards</button>
                            <button data-filter="switch">Switches</button>
                            <button data-filter="keycap">Keycaps</button>
                        </div>
                    </div>

                    <div class="product-grid">
                        <article class="product-card" data-category="keyboard">
                            <div class="product-visual board-visual"><span>LT75</span><div class="mini-keys"></div></div>
                            <div class="product-meta"><span>75% / HOT-SWAP</span><span>12 IN STOCK</span></div>
                            <h4>LT75 Mechanical Keyboard</h4>
                            <div class="product-buy"><strong>&#8369;6,499</strong><button data-add-cart data-id="lt75" data-name="LT75 Mechanical Keyboard" data-price="6499">Add to cart</button></div>
                        </article>
                        <article class="product-card" data-category="keyboard">
                            <div class="product-visual board-visual compact"><span>LT65</span><div class="mini-keys"></div></div>
                            <div class="product-meta"><span>65% / WIRELESS</span><span>8 IN STOCK</span></div>
                            <h4>LT65 Studio Board</h4>
                            <div class="product-buy"><strong>&#8369;5,899</strong><button data-add-cart data-id="lt65" data-name="LT65 Studio Board" data-price="5899">Add to cart</button></div>
                        </article>
                        <article class="product-card" data-category="switch">
                            <div class="product-visual switch-visual linear"><span></span></div>
                            <div class="product-meta"><span>LINEAR / 45G</span><span>35 IN STOCK</span></div>
                            <h4>Aurora Linear Switches</h4>
                            <div class="product-buy"><strong>&#8369;1,299</strong><button data-add-cart data-id="aurora" data-name="Aurora Linear Switches" data-price="1299">Add to cart</button></div>
                        </article>
                        <article class="product-card" data-category="switch">
                            <div class="product-visual switch-visual tactile"><span></span></div>
                            <div class="product-meta"><span>TACTILE / 55G</span><span>21 IN STOCK</span></div>
                            <h4>Tempo Tactile Switches</h4>
                            <div class="product-buy"><strong>&#8369;1,449</strong><button data-add-cart data-id="tempo" data-name="Tempo Tactile Switches" data-price="1449">Add to cart</button></div>
                        </article>
                        <article class="product-card" data-category="keycap">
                            <div class="product-visual caps-visual lavender"><span>A</span><span>S</span><span>D</span></div>
                            <div class="product-meta"><span>CHERRY / PBT</span><span>18 IN STOCK</span></div>
                            <h4>Lavender PBT Keycaps</h4>
                            <div class="product-buy"><strong>&#8369;2,199</strong><button data-add-cart data-id="lavender-caps" data-name="Lavender PBT Keycaps" data-price="2199">Add to cart</button></div>
                        </article>
                        <article class="product-card" data-category="keycap">
                            <div class="product-visual caps-visual slate"><span>J</span><span>K</span><span>L</span></div>
                            <div class="product-meta"><span>MOA / PBT</span><span>14 IN STOCK</span></div>
                            <h4>Slate MOA Keycaps</h4>
                            <div class="product-buy"><strong>&#8369;2,399</strong><button data-add-cart data-id="slate-caps" data-name="Slate MOA Keycaps" data-price="2399">Add to cart</button></div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="customize-section" id="customize">
            <div class="container">
                <div class="components-header">
                    <div class="section-index"><span>02</span><span>/</span><span>CUSTOMIZE</span></div>
                    <p class="section-code">LT / CONFIG—001</p>
                </div>
                <div class="customizer-layout">
                    <div class="customizer-copy">
                        <p class="catalog-kicker">BUILD YOUR SIGNATURE BOARD</p>
                        <h2>Make it unmistakably yours.</h2>
                        <p>Choose a layout, switch feel, and keycap color. Your preview and build price update instantly.</p>
                        <div class="customizer-controls">
                            <fieldset><legend>Layout</legend><div class="option-row"><button class="is-active" data-custom-option="layout" data-value="65" data-price="4899">65%</button><button data-custom-option="layout" data-value="75" data-price="5499">75%</button><button data-custom-option="layout" data-value="tkl" data-price="5999">TKL</button></div></fieldset>
                            <fieldset><legend>Switch</legend><div class="option-row"><button class="is-active" data-custom-option="switch" data-value="Linear" data-price="0">Linear</button><button data-custom-option="switch" data-value="Tactile" data-price="250">Tactile</button><button data-custom-option="switch" data-value="Clicky" data-price="150">Clicky</button></div></fieldset>
                            <fieldset><legend>Keycaps</legend><div class="option-row swatches"><button class="is-active" data-custom-option="color" data-value="Lavender" data-price="0" style="--swatch:#8c82a8" aria-label="Lavender"></button><button data-custom-option="color" data-value="Slate" data-price="200" style="--swatch:#59677e" aria-label="Slate"></button><button data-custom-option="color" data-value="Cream" data-price="350" style="--swatch:#d6cbb9" aria-label="Cream"></button></div></fieldset>
                        </div>
                    </div>
                    <div class="customizer-stage">
                        <div class="custom-board color-lavender" data-custom-board><div class="custom-board-screen">LT / <span data-layout-label>65</span></div><div class="custom-board-keys" data-custom-keys></div></div>
                        <div class="build-summary"><div><span data-build-name>LT65 / Linear / Lavender</span><strong data-build-price>&#8369;4,899</strong></div><button data-add-custom>Add custom build</button></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ╭─[ LEANTECH : SOUND LAB TEASER ]───────────────────────╮ --}}
        {{-- ╰───────────────────────────────────────────────────────╯ --}}

        <section
            class="sound-teaser"
            id="sound-lab"
        >

            <div class="container">


                {{-- └─ Section Header --}}

                <div class="components-header">

                    <div class="section-index">

                        <span>03</span>
                        <span>/</span>
                        <span>SOUND LAB</span>

                    </div>

                    <p class="section-code">
                        LT / AUDIO—001
                    </p>

                </div>


                {{-- └─ Sound Lab Content --}}

                <div class="sound-teaser-content">


                    {{-- └─ Editorial Copy --}}

                    <div class="sound-teaser-copy">

                        <h2>
                            HEAR IT
                            <span>BEFORE YOU</span>
                            BUILD IT.
                        </h2>

                        <p>
                            Every switch has a character.
                            Explore how different switches sound
                            before choosing what belongs in your build.
                        </p>

                        <div class="sound-selector" aria-label="Choose switch sound">
                            <button class="is-active" data-sound-type="linear"><span></span>Linear</button>
                            <button data-sound-type="tactile"><span></span>Tactile</button>
                            <button data-sound-type="clicky"><span></span>Clicky</button>
                        </div>

                    </div>


                    {{-- └─ Interactive Preview --}}

                    <div class="sound-preview">

                        <p class="sound-preview-label">
                            TRY YOUR KEYBOARD
                        </p>


                        <div class="preview-keyboard">

                            <div class="preview-row">

                                <button
                                    class="preview-key"
                                    data-preview-key="KeyQ"
                                >
                                    Q
                                </button>

                                <button
                                    class="preview-key"
                                    data-preview-key="KeyW"
                                >
                                    W
                                </button>

                                <button
                                    class="preview-key"
                                    data-preview-key="KeyE"
                                >
                                    E
                                </button>

                            </div>


                            <div class="preview-row preview-row-offset">

                                <button
                                    class="preview-key"
                                    data-preview-key="KeyA"
                                >
                                    A
                                </button>

                                <button
                                    class="preview-key"
                                    data-preview-key="KeyS"
                                >
                                    S
                                </button>

                            </div>

                        </div>


                        <div class="sound-preview-status">

                            <span class="status-light"></span>

                            <span>
                                PRESS Q / W / E / A / S
                            </span>

                        </div>

                    </div>


                </div>

            </div>

        </section>

        <section class="about-section" id="about">
            <div class="container">
                <div class="components-header">
                    <div class="section-index"><span>04</span><span>/</span><span>ABOUT</span></div>
                    <p class="section-code">LT / MANILA—2026</p>
                </div>
                <div class="about-grid">
                    <div><p class="catalog-kicker">ENGINEERED FOR TOUCH</p><h2>We build better daily rituals.</h2></div>
                    <div class="about-copy"><p>LeanTech is an independent mechanical keyboard studio built around one idea: the tools you use every day should feel personal. We curate dependable components and make custom builds approachable for first-timers and enthusiasts alike.</p><div class="about-stats"><div><strong>3</strong><span>LAYOUTS</span></div><div><strong>9</strong><span>BUILD COMBINATIONS</span></div><div><strong>1</strong><span>OBSESSION</span></div></div></div>
                </div>
                <footer class="site-footer"><a href="/" class="nav-brand"><span class="brand-mark"></span><span>LeanTech</span></a><p>Mechanical keyboards, made personal.</p><div><a href="mailto:hello@leantech.test">hello@leantech.test</a><a href="{{ route('login') }}">Staff POS</a></div><span>&copy; {{ date('Y') }} LeanTech</span></footer>
            </div>
        </section>
    </main>

    <div class="cart-backdrop" data-cart-close></div>
    <aside class="cart-drawer" id="cart" aria-hidden="true" aria-label="Shopping cart">
        <div class="cart-header"><div><p class="catalog-kicker">YOUR SELECTION</p><h2>Cart</h2></div><button data-cart-close aria-label="Close cart">&times;</button></div>
        <div class="cart-items" data-cart-items><p class="cart-empty">Your cart is waiting for something good.</p></div>
        <div class="cart-footer"><div><span>Estimated total</span><strong data-cart-total>&#8369;0.00</strong></div><button data-copy-order>Copy order summary</button><p data-cart-message>Prices exclude shipping. Send your copied order to our team.</p></div>
    </aside>
    <div class="toast" data-toast role="status"></div>
</body>
</html>
