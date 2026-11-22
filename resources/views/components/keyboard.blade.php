{{-- ╭─[ LEANTECH : MECHANICAL KEYBOARD ]──────────────────────╮ --}}
{{-- ╰─────────────────────────────────────────────────────────╯ --}}

<div class="keyboard-transition">

    {{-- └─ Ambient Light --}}

    <div class="keyboard-ambient"></div>


    {{-- └─ Keyboard Chassis --}}

    <div class="mechanical-keyboard">   

        {{-- └─ Case Header --}}

        <div class="keyboard-case-header">

            <span>
                LEANTECH / 12033
            </span>

            <span class="keyboard-case-status">
                <span class="status-light"></span>
                KeysMo.Co Mechanical Keyboard
            </span>

        </div>


        {{-- └─ Keyboard Plate --}}

        <div class="keyboard-plate">


            {{-- ╭─[ NUMBER ROW ]────────────────────────────────────╮ --}}
            {{-- ╰───────────────────────────────────────────────────╯ --}}

            <div class="keyboard-row">

                <button class="key key-accent" data-key="Escape">
                    <span class="key-top">ESC</span>
                </button>

                <button class="key" data-key="Digit1">
                    <span class="key-top">
                        <small>!</small>
                        <span>1</span>
                    </span>
                </button>

                <button class="key" data-key="Digit2">
                    <span class="key-top">
                        <small>@</small>
                        <span>2</span>
                    </span>
                </button>

                <button class="key" data-key="Digit3">
                    <span class="key-top">
                        <small>#</small>
                        <span>3</span>
                    </span>
                </button>

                <button class="key" data-key="Digit4">
                    <span class="key-top">
                        <small>$</small>
                        <span>4</span>
                    </span>
                </button>

                <button class="key" data-key="Digit5">
                    <span class="key-top">
                        <small>%</small>
                        <span>5</span>
                    </span>
                </button>

                <button class="key" data-key="Digit6">
                    <span class="key-top">
                        <small>^</small>
                        <span>6</span>
                    </span>
                </button>

                <button class="key" data-key="Digit7">
                    <span class="key-top">
                        <small>&amp;</small>
                        <span>7</span>
                    </span>
                </button>

                <button class="key" data-key="Digit8">
                    <span class="key-top">
                        <small>*</small>
                        <span>8</span>
                    </span>
                </button>

                <button class="key" data-key="Digit9">
                    <span class="key-top">
                        <small>(</small>
                        <span>9</span>
                    </span>
                </button>

                <button class="key" data-key="Digit0">
                    <span class="key-top">
                        <small>)</small>
                        <span>0</span>
                    </span>
                </button>

                <button class="key" data-key="Minus">
                    <span class="key-top">
                        <small>_</small>
                        <span>-</span>
                    </span>
                </button>

                <button class="key" data-key="Equal">
                    <span class="key-top">
                        <small>+</small>
                        <span>=</span>
                    </span>
                </button>

                <button class="key key-2u key-modifier" data-key="Backspace">
                    <span class="key-top">BACKSPACE</span>
                </button>

                <button class="key key-modifier" data-key="Delete">
                    <span class="key-top">DEL</span>
                </button>

                <button
                    class="keyboard-knob"
                    type="button"
                    aria-label="Volume"
                >
                    <span class="knob-indicator"></span>
                </button>

            </div>


            {{-- ╭─[ QWERTY ROW ]────────────────────────────────────╮ --}}
            {{-- ╰───────────────────────────────────────────────────╯ --}}

            <div class="keyboard-row">

                <button class="key key-15u key-modifier" data-key="Tab">
                    <span class="key-top">TAB</span>
                </button>

                @foreach (['Q','W','E','R','T','Y','U','I','O','P'] as $letter)

                    <button
                        class="key"
                        data-key="Key{{ $letter }}"
                    >
                        <span class="key-top">
                            {{ $letter }}
                        </span>
                    </button>

                @endforeach

                <button class="key" data-key="BracketLeft">
                    <span class="key-top">[</span>
                </button>

                <button class="key" data-key="BracketRight">
                    <span class="key-top">]</span>
                </button>

                <button class="key key-15u key-modifier" data-key="Backslash">
                    <span class="key-top">\</span>
                </button>

                <button class="key key-modifier" data-key="PageUp">
                    <span class="key-top">PGUP</span>
                </button>

            </div>


            {{-- ╭─[ HOME ROW ]──────────────────────────────────────╮ --}}
            {{-- ╰───────────────────────────────────────────────────╯ --}}

            <div class="keyboard-row">

                <button class="key key-175u key-modifier" data-key="CapsLock">
                    <span class="key-top">CAPS</span>
                </button>

                @foreach (['A','S','D','F','G','H','J','K','L'] as $letter)

                    <button
                        class="key"
                        data-key="Key{{ $letter }}"
                    >
                        <span class="key-top">
                            {{ $letter }}
                        </span>
                    </button>

                @endforeach

                <button class="key" data-key="Semicolon">
                    <span class="key-top">;</span>
                </button>

                <button class="key" data-key="Quote">
                    <span class="key-top">'</span>
                </button>

                <button class="key key-225u key-accent" data-key="Enter">
                    <span class="key-top">ENTER</span>
                </button>

                <button class="key key-modifier" data-key="PageDown">
                    <span class="key-top">PGDN</span>
                </button>

            </div>


            {{-- ╭─[ SHIFT ROW ]─────────────────────────────────────╮ --}}
            {{-- ╰───────────────────────────────────────────────────╯ --}}

            <div class="keyboard-row">

                <button class="key key-225u key-modifier" data-key="ShiftLeft">
                    <span class="key-top">SHIFT</span>
                </button>

                @foreach (['Z','X','C','V','B','N','M'] as $letter)

                    <button
                        class="key"
                        data-key="Key{{ $letter }}"
                    >
                        <span class="key-top">
                            {{ $letter }}
                        </span>
                    </button>

                @endforeach

                <button class="key" data-key="Comma">
                    <span class="key-top">
                        <small>&lt;</small>
                        <span>,</span>
                    </span>
                </button>

                <button class="key" data-key="Period">
                    <span class="key-top">
                        <small>&gt;</small>
                        <span>.</span>
                    </span>
                </button>

                <button class="key" data-key="Slash">
                    <span class="key-top">
                        <small>?</small>
                        <span>/</span>
                    </span>
                </button>

                <button class="key key-175u key-modifier" data-key="ShiftRight">
                    <span class="key-top">SHIFT</span>
                </button>

                <div class="arrow-placeholder"></div>

                <button class="key key-modifier" data-key="ArrowUp">
                    <span class="key-top">↑</span>
                </button>

                <div class="arrow-placeholder"></div>

            </div>


            {{-- ╭─[ BOTTOM ROW ]─────────────────────────────────────╮ --}}
            {{-- ╰───────────────────────────────────────────────────╯ --}}

            <div class="keyboard-row">

                <button class="key key-125u key-modifier" data-key="ControlLeft">
                    <span class="key-top">CTRL</span>
                </button>

                <button class="key key-125u key-modifier" data-key="MetaLeft">
                    <span class="key-top">WIN</span>
                </button>

                <button class="key key-125u key-modifier" data-key="AltLeft">
                    <span class="key-top">ALT</span>
                </button>

                <button class="key key-space" data-key="Space">
                    <span class="key-top"></span>
                </button>

                <button class="key key-125u key-modifier" data-key="AltRight">
                    <span class="key-top">ALT</span>
                </button>

                <button class="key key-125u key-modifier">
                    <span class="key-top">FN</span>
                </button>

                <button class="key key-125u key-modifier" data-key="ControlRight">
                    <span class="key-top">CTRL</span>
                </button>

                <button class="key key-modifier" data-key="ArrowLeft">
                    <span class="key-top">←</span>
                </button>

                <button class="key key-modifier" data-key="ArrowDown">
                    <span class="key-top">↓</span>
                </button>

                <button class="key key-modifier" data-key="ArrowRight">
                    <span class="key-top">→</span>
                </button>

            </div>


        </div>


        {{-- └─ Case Details --}}

        <span class="case-screw case-screw-left"></span>
        <span class="case-screw case-screw-right"></span>

    </div>

</div>