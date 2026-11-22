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
                        href="#"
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
                        href="#"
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
                        href="#"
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

                        <span>02</span>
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

                        <a
                            href="/sound-lab"
                            class="sound-lab-link"
                        >
                            <span>ENTER SOUND LAB</span>
                            <span>↗</span>
                        </a>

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
    </main>
</body>
</html>