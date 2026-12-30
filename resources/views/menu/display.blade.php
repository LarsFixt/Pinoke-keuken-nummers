{{--
    Shown on a TV by a Raspberry Pi with Yodeck. Everything except the two fonts is inline, so there are no
    stylesheets or scripts to wait for. Keep the CSS and JavaScript plain: the player may run an old browser.
    1rem is 1/108 of the screen width, so 1rem = 10px on a 1080x1920 screen.
--}}
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Menu - Pinoké</title>
    <link rel="icon" href="/favicon.ico">
    @foreach ($designs->map->font()->unique() as $font)
        <link rel="preload" href="/fonts/{{ $font }}-regular.woff" as="font" type="font/woff" crossorigin>
        <link rel="preload" href="/fonts/{{ $font }}-bold.woff" as="font" type="font/woff" crossorigin>
    @endforeach
    <style>
        @foreach ($designs->map->font()->unique() as $font)
            @@font-face { font-family: {{ $font }}; font-weight: 400; src: url(/fonts/{{ $font }}-regular.woff) format("woff"); }
            @@font-face { font-family: {{ $font }}; font-weight: 700; src: url(/fonts/{{ $font }}-bold.woff) format("woff"); }
        @endforeach

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: calc(100vw / 108); background: #00257b; }
        @@media (min-aspect-ratio: 9/16) { html { font-size: calc(100vh / 192); } }
        body { overflow: hidden; line-height: 1.25; }
        .defs { position: absolute; width: 0; height: 0; overflow: hidden; }
        #logo .cls-1 { fill: none; fill: var(--logo-disc, none); }
        #logo .cls-2 { fill: currentColor; }
        .disc { fill: currentColor; }
        .shape { fill: var(--glyph, #00257b); }
        .line { fill: none; stroke: var(--glyph, #00257b); stroke-width: 1.5; stroke-linecap: round; }
        .cut { fill: none; stroke: currentColor; stroke-width: 1.3; stroke-linecap: round; }

        #stage { position: relative; width: 108rem; height: 192rem; margin: 0 auto; overflow: hidden; }
        .screen { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; flex-direction: column; visibility: hidden; }
        .screen.active { visibility: visible; }
        .header { flex: none; position: relative; }
        .content { flex: 1; min-height: 0; padding: 2rem 8.5rem; overflow: hidden; }
        .fit { font-size: 3.2rem; }
        .section { margin-bottom: 1.1em; }
        .section:last-child { margin-bottom: 0; }
        .item { position: relative; display: flex; align-items: baseline; padding: .16em 0; }
        .name { flex: 1; min-width: 0; padding-right: .8em; }
        .description { font-size: .76em; }
        .price { flex: none; white-space: nowrap; }
        .bun { font-size: .8em; margin: 0 .7em; padding-left: .7em; border-left: .12em solid; }
        .note { font-size: .76em; font-style: italic; margin-top: .2em; }
        .icons { position: absolute; right: 100%; top: .2em; margin-right: .25em; white-space: nowrap; line-height: 0; }
        .icon { width: 1.25em; height: 1.25em; }
        .allergens { display: inline-block; margin-left: .15em; }
        .allergen { width: 1em; height: 1em; vertical-align: -.14em; }
        .legend { font-size: 2rem; line-height: 1.7; }
        .legend + p { margin-top: 1rem; }
        .legend span { display: inline-block; white-space: nowrap; margin: 0 .55em; }
        .legend .allergen { width: 1.35em; height: 1.35em; margin-right: .3em; vertical-align: -.3em; }
        .footer { flex: none; padding: 0 7rem 3rem; text-align: center; font-size: 2.4rem; }
        .notice { font-weight: 700; margin-bottom: 1.4rem; }

        .highlight .content { display: flex; flex-direction: column; justify-content: center; }
        .highlight .fit { font-size: 5.4rem; text-align: center; font-weight: 700; }
        .highlight .item { display: block; padding: .4em 0; }
        .highlight .name { padding: 0; }
        .highlight .description { font-size: .56em; }
        .highlight .price { font-size: .72em; margin-top: .1em; }
        .highlight .allergens { display: block; margin: 0; font-size: .62em; line-height: 1.5; }
        .highlight .icons { position: static; margin-left: .2em; }
        .highlight .icon { width: .9em; height: .9em; vertical-align: -.12em; }

        @foreach ($designs as $design)
            @include('menu.designs.'.$design->value)
        @endforeach
    </style>
</head>

<body>
    <div class="defs" aria-hidden="true">
        <x-app-logo-icon id="logo" />
        @include('menu.allergen-icons')
        <svg viewBox="0 0 100 100" id="icon-vegetarian">
            <path fill="none" stroke="currentColor" stroke-width="11" stroke-linecap="round" d="M14 26 C32 34 42 62 47 90 C50 62 58 42 72 30" />
            <path fill="currentColor" d="M56 42 C52 18 70 6 96 8 C96 36 80 50 56 42 Z" />
        </svg>
        <svg viewBox="0 0 100 100" id="icon-new">
            <polygon points="50.0,2.0 58.1,11.9 69.5,6.1 72.9,18.4 85.7,17.9 83.8,30.5 95.7,35.2 88.8,45.9 97.7,55.0 87.1,62.1 91.6,74.0 79.0,76.1 78.2,88.8 65.9,85.6 60.0,97.0 50.0,89.0 40.0,97.0 34.1,85.6 21.8,88.8 21.0,76.1 8.4,74.0 12.9,62.1 2.3,55.0 11.2,45.9 4.3,35.2 16.2,30.5 14.3,17.9 27.1,18.4 30.5,6.1 41.9,11.9" fill="none" stroke="currentColor" stroke-width="4" />
            <text x="50" y="59" text-anchor="middle" fill="currentColor" font-family="Arial, Helvetica, sans-serif" font-weight="700" font-size="25">NEW</text>
        </svg>
    </div>

    <main id="stage">
        @forelse ($screens as $screen)
            <article class="screen design-{{ $screen->design->value }} {{ $screen->layout->value }} @if ($screen->sections->whereNotNull('name')->isEmpty()) no-headings @endif @if ($loop->first) active @endif" data-seconds="{{ $screen->duration_seconds }}" @if ($screen->design === App\MenuDesign::Cards && $screen->layout === App\MenuLayout::List && $screen->sections->count() > 1) data-columns @endif>
                <div class="header"><svg class="logo" viewBox="0 0 237.27 237.27"><use href="#logo" /></svg></div>

                <div class="content">
                    <div class="fit">
                        @if ($screen->title)
                            <h1>{{ $screen->title }}</h1>
                        @endif

                        @foreach ($screen->sections as $section)
                            <section class="section">
                                @if ($section->name)
                                    <h2>{{ $section->name }}</h2>
                                @endif

                                @foreach ($section->items as $item)
                                    @include('menu.item')
                                @endforeach

                                @if ($section->note)
                                    <p class="note">{{ $section->note }}</p>
                                @endif
                            </section>
                        @endforeach
                    </div>
                </div>

                @php($allergens = $screen->listedAllergens())
                @if ($screen->notice || $screen->footer || $allergens !== [])
                    <div class="footer">
                        @if ($screen->notice)
                            <p class="notice">{{ $screen->notice }}</p>
                        @endif
                        @if ($allergens !== [])
                            <div class="legend">
                                @foreach ($allergens as $allergen)
                                    <span><svg class="allergen allergen-{{ $allergen->value }}" viewBox="0 0 24 24"><use href="#allergen-{{ $allergen->value }}" /></svg>{{ $allergen->label('nl') }}</span>
                                @endforeach
                                @if ($screen->hasUnknownAllergens())
                                    <p>Niet bij elk gerecht staan de allergenen vermeld. Vraag het ons!</p>
                                @endif
                            </div>
                        @endif
                        @if ($screen->footer)
                            <p>{{ $screen->footer }}</p>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <article class="screen design-classic active" data-seconds="15">
                <div class="header"><svg class="logo" viewBox="0 0 237.27 237.27"><use href="#logo" /></svg></div>
            </article>
        @endforelse
    </main>

    <script>
        (function () {
            var CHECK_EVERY_MS = 15000;
            var stage = document.getElementById('stage');
            var current = 0;
            var lastHead = null;
            var lastMenu = null;

            function screens() {
                return stage.querySelectorAll('.screen');
            }

            // Make the text as large as fits, so the menu fills the screen however many items it has.
            function fit() {
                Array.prototype.forEach.call(screens(), function (screen) {
                    var scale = fitScreen(screen);

                    // Two columns only when that makes the text larger than one.
                    if (screen.hasAttribute('data-columns')) {
                        var inColumns = screen.classList.toggle('columns');

                        if (fitScreen(screen) < scale) {
                            screen.classList.toggle('columns', !inColumns);
                            fitScreen(screen);
                        }
                    }
                });
            }

            function fitScreen(screen) {
                var content = screen.querySelector('.content');
                var text = screen.querySelector('.fit');
                if (!text) { return 0; }

                text.style.fontSize = '';
                var base = parseFloat(getComputedStyle(text).fontSize);
                var style = getComputedStyle(content);
                var room = content.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
                var low = 0.3;
                var high = 1.3;

                for (var step = 0; step < 9; step++) {
                    var scale = (low + high) / 2;
                    text.style.fontSize = base * scale + 'px';
                    if (text.offsetHeight <= room && content.scrollWidth <= content.clientWidth) { low = scale; } else { high = scale; }
                }

                text.style.fontSize = base * low + 'px';

                return low;
            }

            function show(index) {
                var all = screens();
                current = index % all.length;

                Array.prototype.forEach.call(all, function (screen, position) {
                    screen.classList.toggle('active', position === current);
                });
            }

            // Runs apart from the update check, so a changed menu does not restart a screen's time.
            function rotate() {
                setTimeout(function () {
                    show(current + 1);
                    rotate();
                }, screens()[current].getAttribute('data-seconds') * 1000);
            }

            // Replace only the menu, so the TV never flashes. When the check fails, e.g. because the
            // internet is down, the menu that is on the screen stays there.
            function check() {
                fetch(location.href, { cache: 'no-cache' }).then(function (response) {
                    return response.ok ? response.text() : null;
                }).then(function (html) {
                    if (html === null) { return; }

                    var page = new DOMParser().parseFromString(html, 'text/html');
                    var menu = page.getElementById('stage');
                    if (!menu) { return; }

                    if (lastHead !== null && lastHead !== page.head.innerHTML) {
                        location.reload();
                        return;
                    }

                    lastHead = page.head.innerHTML;

                    if (lastMenu !== menu.innerHTML) {
                        lastMenu = menu.innerHTML;
                        stage.innerHTML = lastMenu;
                        fit();
                        show(current);
                    }
                }).catch(function () {}).then(function () {
                    setTimeout(check, CHECK_EVERY_MS);
                });
            }

            fit();
            rotate();
            window.addEventListener('resize', fit);
            if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fit); }
            setTimeout(check, CHECK_EVERY_MS);
        })();
    </script>
</body>

</html>
