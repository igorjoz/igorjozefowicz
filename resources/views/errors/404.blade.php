@php
    $locale = request()->segment(1) === 'en' ? 'en' : 'pl';
    $path = \Illuminate\Support\Str::limit('/'.ltrim(rawurldecode(request()->path()), '/'), 48);
    $host = request()->getHost();
    $t = [
        'pl' => [
            'title' => '404 — strona poszła na kawę',
            'kicker' => 'Błąd 404 · nie znaleziono strony',
            'loading' => 'wciąż się ładuje… od zawsze',
            'heading' => 'Ta strona wyszła na kawę i nie wróciła.',
            'lead' => 'Szukałem wszędzie: w bazie, w cache’u, nawet pod kanapą. Adres <code>:path</code> nie istnieje. Albo nigdy go nie było, albo przeprowadził się bez zostawienia przekierowania 301. Nieładnie.',
            'term' => [
                ['$ curl -I :host:path', 'cmd'],
                ['HTTP/1.1 404 Not Found', 'err'],
                ['$ git log --all -- :path', 'cmd'],
                ['# pusto. podejrzanie pusto.', 'dim'],
                ['$ git blame :path', 'cmd'],
                ['fatal: nie ma kogo winić 🤷', 'err'],
                ['$ sudo znajdz-strone --force', 'cmd'],
                ['sudo też nie wie, gdzie ona jest.', 'ok'],
            ],
            'excuseBtn' => 'Wylosuj wymówkę',
            'excuseIntro' => 'Oficjalne stanowisko:',
            'excuses' => [
                'U mnie lokalnie działało.',
                'To nie bug, to niezaimplementowany ficzer.',
                'Strona jest w code review od 2019 roku.',
                'Ktoś zrobił deploy w piątek o 16:59.',
                'Cache się zinwalidował. Razem ze stroną.',
                'Strona przeszła na model subskrypcyjny.',
                'Kot przeszedł po klawiaturze i wpisał rm -rf.',
                'Merge conflict. Wygrała pustka.',
                'To był tylko placeholder. Wszystko jest placeholderem.',
                'Strona jest na urlopie. Wraca w kolejnym sprincie.',
                'DNS. To zawsze jest DNS.',
                'Na produkcji to inaczej działa.',
            ],
            'bugHint' => 'Psst… po tej stronie łazi bug. Skoro już tu jesteś — złap go.',
            'caught' => 'Złapane bugi',
            'catchMsgs' => [
                'Złapany! Zostało tylko 99 w backlogu.',
                'Kolejny! Zgłoszony do Jiry jako „won’t fix”.',
                'Brawo. Ten był w produkcji od 3 lat.',
                'Szybki jesteś. QA byłby dumny.',
                'Odblokowano: Senior Bug Hunter 🏅',
            ],
            'hire' => 'Tyle bugów? Pogadajmy o współpracy →',
            'home' => 'Wróć na start',
            'projects' => 'Zobacz realizacje',
            'contact' => 'Napisz do mnie',
            'bugLabel' => 'Bug — kliknij, żeby złapać',
        ],
        'en' => [
            'title' => '404 — this page went for coffee',
            'kicker' => 'Error 404 · page not found',
            'loading' => 'still loading… since forever',
            'heading' => 'This page went out for coffee and never came back.',
            'lead' => 'I looked everywhere: the database, the cache, even under the couch. <code>:path</code> does not exist. Either it never did, or it moved out without leaving a 301 redirect. Rude.',
            'term' => [
                ['$ curl -I :host:path', 'cmd'],
                ['HTTP/1.1 404 Not Found', 'err'],
                ['$ git log --all -- :path', 'cmd'],
                ['# nothing. suspiciously nothing.', 'dim'],
                ['$ git blame :path', 'cmd'],
                ['fatal: nobody to blame 🤷', 'err'],
                ['$ sudo find-page --force', 'cmd'],
                ['sudo has no idea where it is either.', 'ok'],
            ],
            'excuseBtn' => 'Generate an excuse',
            'excuseIntro' => 'Official statement:',
            'excuses' => [
                'Works on my machine.',
                'It’s not a bug, it’s an unimplemented feature.',
                'This page has been in code review since 2019.',
                'Someone deployed on Friday at 4:59 PM.',
                'The cache got invalidated. So did the page.',
                'This page is now subscription-only.',
                'The cat walked across the keyboard and typed rm -rf.',
                'Merge conflict. The void won.',
                'It was just a placeholder. Everything is a placeholder.',
                'The page is on holiday. Back next sprint.',
                'It’s DNS. It’s always DNS.',
                'It behaves differently in production.',
            ],
            'bugHint' => 'Psst… there’s a bug crawling around this page. Since you’re here — catch it.',
            'caught' => 'Bugs caught',
            'catchMsgs' => [
                'Gotcha! Only 99 left in the backlog.',
                'Another one! Filed in Jira as “won’t fix”.',
                'Nice. That one had been in production for 3 years.',
                'You’re quick. QA would be proud.',
                'Unlocked: Senior Bug Hunter 🏅',
            ],
            'hire' => 'That many bugs? Let’s talk →',
            'home' => 'Back to start',
            'projects' => 'See my work',
            'contact' => 'Get in touch',
            'bugLabel' => 'Bug — click to catch it',
        ],
    ][$locale];
    $fill = fn (string $s) => str_replace([':host', ':path'], [$host, $path], $s);
    $gameMessages = ['excuses' => $t['excuses'], 'catchMsgs' => $t['catchMsgs']];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#101115">
    <title>{{ $t['title'] }} | Igor Józefowicz</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @endif
    <style>
        :root {
            --bg: hsl(240 10% 6%);
            --surface: hsl(240 10% 10%);
            --elev: hsl(240 8% 14%);
            --fg: hsl(220 20% 96%);
            --muted: hsl(220 8% 70%);
            --pink: hsl(330 94% 62%);
            --cyan: hsl(192 94% 44%);
            --green: hsl(150 70% 55%);
            --display: "Space Grotesk Variable", "Space Grotesk", "Inter Variable", "Inter", ui-sans-serif, system-ui, sans-serif;
            --sans: "Inter Variable", "Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            --mono: ui-monospace, "SFMono-Regular", "JetBrains Mono", Menlo, Consolas, monospace;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { font-size: 62.5%; }
        body {
            margin: 0; min-height: 100vh; overflow-x: hidden;
            font-family: var(--sans); font-size: 1.6rem; line-height: 1.6; color: var(--fg);
            background:
                radial-gradient(1000px 700px at 10% 10%, hsla(330, 94%, 62%, .12), transparent 60%),
                radial-gradient(1000px 700px at 90% 25%, hsla(192, 94%, 44%, .12), transparent 60%),
                linear-gradient(180deg, hsl(240 10% 4%), var(--bg));
        }
        body::before {
            content: ""; position: fixed; inset: 0; pointer-events: none; opacity: .35;
            background-image: linear-gradient(hsla(220, 20%, 96%, .04) 1px, transparent 1px), linear-gradient(90deg, hsla(220, 20%, 96%, .04) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(circle at 50% 30%, #000, transparent 75%);
        }
        a { color: inherit; }
        code { font-family: var(--mono); font-size: .92em; padding: .15em .45em; border-radius: 6px; background: hsla(330, 94%, 62%, .14); color: hsl(330 94% 78%); word-break: break-all; }

        .wrap { position: relative; max-width: 1080px; margin: 0 auto; padding: 4.8rem 2.4rem 6.4rem; }
        .brand { display: inline-flex; align-items: center; gap: 1rem; text-decoration: none; font-family: var(--display); font-weight: 700; font-size: 1.8rem; }
        .brand img { width: 36px; height: 36px; }

        .grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 4.8rem; align-items: center; margin-top: 5.6rem; }
        @media (max-width: 860px) { .grid { grid-template-columns: 1fr; gap: 3.2rem; margin-top: 3.2rem; } }

        .kicker { display: inline-block; font-family: var(--mono); font-size: 1.3rem; letter-spacing: .08em; text-transform: uppercase; color: var(--cyan); padding: .4rem 1.2rem; border: 1px solid hsla(192, 94%, 44%, .4); border-radius: 999px; background: hsla(192, 94%, 44%, .08); }

        .big { display: flex; align-items: center; gap: .1em; margin: 2rem 0 .4rem; font-family: var(--display); font-weight: 700; font-size: clamp(9rem, 18vw, 17rem); line-height: 1; letter-spacing: -.04em; user-select: none; }
        .four { position: relative; display: inline-block; cursor: pointer; transition: transform .25s cubic-bezier(.34, 1.56, .64, 1); }
        .four:hover { transform: rotate(-8deg) scale(1.05); }
        .four.flip { animation: flip .7s cubic-bezier(.34, 1.56, .64, 1); }
        @keyframes flip { 50% { transform: rotateY(180deg) scale(1.15); } }
        .four::before, .four::after { content: attr(data-t); position: absolute; inset: 0; pointer-events: none; }
        .four::before { color: var(--pink); mix-blend-mode: screen; animation: glitchA 3.2s infinite steps(1); }
        .four::after { color: var(--cyan); mix-blend-mode: screen; animation: glitchB 3.2s infinite steps(1); }
        @keyframes glitchA { 0%, 86%, 100% { transform: none; opacity: 0; } 88% { transform: translate(-6px, 2px); opacity: .9; clip-path: inset(10% 0 55% 0); } 92% { transform: translate(5px, -3px); opacity: .9; clip-path: inset(60% 0 8% 0); } }
        @keyframes glitchB { 0%, 87%, 100% { transform: none; opacity: 0; } 89% { transform: translate(6px, -2px); opacity: .9; clip-path: inset(40% 0 30% 0); } 93% { transform: translate(-4px, 3px); opacity: .9; clip-path: inset(5% 0 70% 0); } }

        .spinner { position: relative; width: .74em; height: .74em; margin: 0 .04em; flex: none; }
        .spinner svg { width: 100%; height: 100%; animation: spin 1.1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading { font-family: var(--mono); font-size: 1.3rem; color: var(--muted); margin: 0 0 2.4rem; }
        .loading::after { content: "▋"; margin-left: .3em; animation: blink 1s steps(1) infinite; color: var(--pink); }
        @keyframes blink { 50% { opacity: 0; } }

        h1 { font-family: var(--display); font-size: clamp(2.8rem, 4vw, 4rem); line-height: 1.15; letter-spacing: -.02em; margin: 0 0 1.6rem; }
        h1 .hl { background: linear-gradient(90deg, var(--pink), var(--cyan)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .lead { color: var(--muted); font-size: 1.75rem; max-width: 52ch; margin: 0 0 3.2rem; }

        .actions { display: flex; flex-wrap: wrap; gap: 1.2rem; }
        .btn { display: inline-flex; align-items: center; gap: .8rem; padding: 1.3rem 2.2rem; border-radius: 999px; font-weight: 600; font-size: 1.55rem; text-decoration: none; border: 1px solid hsla(220, 20%, 96%, .14); background: hsla(220, 20%, 96%, .04); transition: transform .2s, background .2s, border-color .2s, box-shadow .2s; cursor: pointer; color: var(--fg); font-family: inherit; }
        .btn:hover { transform: translateY(-2px); border-color: hsla(192, 94%, 44%, .6); background: hsla(192, 94%, 44%, .1); }
        .btn:focus-visible { outline: 2px solid var(--cyan); outline-offset: 3px; }
        .btn-primary { background: linear-gradient(135deg, var(--pink), hsl(330 94% 52%)); border-color: transparent; color: #fff; box-shadow: 0 10px 30px hsla(330, 94%, 62%, .3); }
        .btn-primary:hover { background: linear-gradient(135deg, hsl(330 94% 66%), var(--pink)); border-color: transparent; box-shadow: 0 14px 38px hsla(330, 94%, 62%, .45); }

        .term { border-radius: 16px; background: hsla(240, 10%, 8%, .85); border: 1px solid hsla(220, 20%, 96%, .1); box-shadow: 0 20px 60px rgba(0, 0, 0, .5), 0 0 0 1px hsla(330, 94%, 62%, .06); overflow: hidden; backdrop-filter: blur(8px); }
        .term-bar { display: flex; align-items: center; gap: .7rem; padding: 1.2rem 1.6rem; background: var(--elev); border-bottom: 1px solid hsla(220, 20%, 96%, .06); }
        .dot { width: 12px; height: 12px; border-radius: 50%; }
        .term-bar span:last-child { margin-left: auto; font-family: var(--mono); font-size: 1.2rem; color: var(--muted); }
        .term-body { padding: 1.8rem 2rem; font-family: var(--mono); font-size: 1.4rem; line-height: 1.75; min-height: 23rem; }
        .line { white-space: pre-wrap; word-break: break-all; }
        .line.cmd { color: var(--fg); }
        .line.err { color: hsl(0 85% 68%); }
        .line.ok { color: var(--green); }
        .line.dim { color: hsl(220 8% 55%); }
        .cursor { display: inline-block; width: .6em; height: 1.1em; vertical-align: text-bottom; background: var(--pink); animation: blink 1s steps(1) infinite; }

        .excuse { margin-top: 2rem; padding: 2rem; border-radius: 16px; background: var(--surface); border: 1px dashed hsla(330, 94%, 62%, .35); }
        .excuse p { margin: 0 0 1.4rem; min-height: 2.6em; font-size: 1.6rem; }
        .excuse small { display: block; font-family: var(--mono); font-size: 1.2rem; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: .4rem; }
        .excuse q { font-style: italic; quotes: "„" "”"; }
        html[lang="en"] .excuse q { quotes: "“" "”"; }
        .excuse q.pop { animation: pop .35s cubic-bezier(.34, 1.56, .64, 1); display: inline-block; }
        @keyframes pop { from { transform: scale(.85); opacity: 0; } }

        .hunt { margin-top: 4.8rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.2rem 2.4rem; padding: 1.6rem 2rem; border-radius: 16px; background: hsla(240, 10%, 10%, .7); border: 1px solid hsla(220, 20%, 96%, .08); }
        .hunt p { margin: 0; color: var(--muted); }
        .score { font-family: var(--mono); font-size: 1.4rem; white-space: nowrap; }
        .score b { color: var(--pink); font-size: 1.8rem; }
        .hire { display: none; color: var(--cyan); font-weight: 600; text-decoration: none; }
        .hire.show { display: inline; }

        .bug { position: fixed; left: 0; top: 0; z-index: 50; width: 44px; height: 44px; padding: 0; border: 0; background: none; cursor: crosshair; will-change: transform; filter: drop-shadow(0 4px 10px rgba(0, 0, 0, .5)); }
        .bug svg { width: 100%; height: 100%; display: block; }
        .bug .legs { animation: wiggle .18s linear infinite alternate; transform-origin: center; }
        @keyframes wiggle { to { transform: scaleX(.88); } }
        .bug.squash { pointer-events: none; animation: squash .5s forwards; }
        @keyframes squash { 40% { scale: 1.4 .4; } 100% { scale: 1.6 .1; opacity: 0; } }
        .splat { position: fixed; z-index: 49; pointer-events: none; font-family: var(--mono); font-weight: 700; font-size: 1.4rem; color: var(--pink); animation: floatUp 1.2s ease-out forwards; white-space: nowrap; }
        @keyframes floatUp { to { transform: translateY(-60px); opacity: 0; } }

        .toast { position: fixed; left: 50%; bottom: 2.4rem; z-index: 60; transform: translate(-50%, 140%); padding: 1.2rem 2rem; border-radius: 999px; background: var(--elev); border: 1px solid hsla(330, 94%, 62%, .4); box-shadow: 0 10px 40px rgba(0, 0, 0, .5); font-weight: 600; transition: transform .35s cubic-bezier(.34, 1.56, .64, 1); max-width: calc(100vw - 3.2rem); text-align: center; }
        .toast.show { transform: translate(-50%, 0); }

        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

        @media (prefers-reduced-motion: reduce) {
            .four::before, .four::after, .spinner svg, .bug .legs, .loading::after, .cursor { animation: none !important; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <a class="brand" href="/{{ $locale }}">
        <img src="{{ asset('images/logo-igorjoz-square.svg') }}" alt="" width="36" height="36">
        Igor Józefowicz
    </a>

    <main class="grid">
        <section>
            <span class="kicker">{{ $t['kicker'] }}</span>
            <div class="big" aria-hidden="true">
                <span class="four" data-t="4">4</span>
                <span class="spinner">
                    <svg viewBox="0 0 100 100">
                        <defs>
                            <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="hsl(330 94% 62%)"/>
                                <stop offset="1" stop-color="hsl(192 94% 44%)"/>
                            </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="38" fill="none" stroke="hsla(220,20%,96%,.08)" stroke-width="16"/>
                        <circle cx="50" cy="50" r="38" fill="none" stroke="url(#g)" stroke-width="16" stroke-linecap="round" stroke-dasharray="170 240"/>
                    </svg>
                </span>
                <span class="four" data-t="4">4</span>
            </div>
            <p class="loading">{{ $t['loading'] }}</p>

            <h1>{!! preg_replace('/^(.+?)\s(\S+\s\S+\.)$/u', '$1 <span class="hl">$2</span>', e($t['heading'])) !!}</h1>
            <p class="lead">{!! str_replace(':path', e($path), $t['lead']) !!}</p>

            <nav class="actions">
                <a class="btn btn-primary" href="/{{ $locale }}">← {{ $t['home'] }}</a>
                <a class="btn" href="/{{ $locale }}/projects">{{ $t['projects'] }}</a>
                <a class="btn" href="/{{ $locale }}/contact">{{ $t['contact'] }}</a>
            </nav>
        </section>

        <section>
            <div class="term" aria-label="Terminal">
                <div class="term-bar">
                    <span class="dot" style="background:#ff5f57"></span>
                    <span class="dot" style="background:#febc2e"></span>
                    <span class="dot" style="background:#28c840"></span>
                    <span>igor@{{ $host }}: ~</span>
                </div>
                <div class="term-body" id="term">
                    @foreach ($t['term'] as [$text, $kind])
                        <div class="line {{ $kind }}">{{ $fill($text) }}</div>
                    @endforeach
                </div>
            </div>

            <div class="excuse">
                <small>{{ $t['excuseIntro'] }}</small>
                <p aria-live="polite"><q id="excuse">{{ $t['excuses'][0] }}</q></p>
                <button class="btn" type="button" id="excuse-btn">🎲 {{ $t['excuseBtn'] }}</button>
            </div>
        </section>
    </main>

    <div class="hunt">
        <p>🐛 {{ $t['bugHint'] }}</p>
        <div class="score">
            {{ $t['caught'] }}: <b id="score">0</b>
            <a class="hire" id="hire" href="/{{ $locale }}/contact">&nbsp;· {{ $t['hire'] }}</a>
        </div>
    </div>
</div>

<button class="bug" id="bug" type="button" aria-label="{{ $t['bugLabel'] }}" hidden>
    <svg viewBox="0 0 64 64" aria-hidden="true">
        <g class="legs" stroke="hsl(220 20% 85%)" stroke-width="3" stroke-linecap="round" fill="none">
            <path d="M20 26 L8 20 M18 34 L5 34 M20 42 L8 50 M44 26 L56 20 M46 34 L59 34 M44 42 L56 50"/>
        </g>
        <path d="M27 14 Q24 6 18 5 M37 14 Q40 6 46 5" stroke="hsl(220 20% 85%)" stroke-width="2.5" stroke-linecap="round" fill="none"/>
        <circle cx="32" cy="18" r="8" fill="hsl(240 8% 20%)"/>
        <ellipse cx="32" cy="38" rx="15" ry="18" fill="hsl(330 94% 58%)"/>
        <path d="M32 21 V56" stroke="hsl(240 10% 8%)" stroke-width="2.5"/>
        <circle cx="25" cy="32" r="3.4" fill="hsl(240 10% 8%)"/>
        <circle cx="39" cy="32" r="3.4" fill="hsl(240 10% 8%)"/>
        <circle cx="26" cy="45" r="2.8" fill="hsl(240 10% 8%)"/>
        <circle cx="38" cy="45" r="2.8" fill="hsl(240 10% 8%)"/>
        <circle cx="29" cy="16" r="1.6" fill="#fff"/>
        <circle cx="35" cy="16" r="1.6" fill="#fff"/>
    </svg>
</button>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(() => {
    const t = @json($gameMessages);
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $ = (id) => document.getElementById(id);
    const rand = (a, b) => a + Math.random() * (b - a);

    // Terminal: retype the server-rendered lines for a bit of drama.
    const term = $('term');
    const lines = [...term.querySelectorAll('.line')].map((el) => [el.textContent, el.className]);
    if (!reduced) {
        term.innerHTML = '';
        const cursor = document.createElement('span');
        cursor.className = 'cursor';
        let i = 0;
        const next = () => {
            if (i >= lines.length) { term.appendChild(document.createTextNode('$ ')); term.appendChild(cursor); return; }
            const [text, cls] = lines[i++];
            const el = document.createElement('div');
            el.className = cls;
            term.appendChild(el);
            if (!cls.includes('cmd')) { el.textContent = text; return setTimeout(next, 380); }
            let c = 0;
            el.appendChild(cursor);
            const type = () => {
                el.textContent = text.slice(0, ++c);
                el.appendChild(cursor);
                c < text.length ? setTimeout(type, rand(18, 55)) : setTimeout(next, 260);
            };
            setTimeout(type, 300);
        };
        next();
    }

    // Excuse generator (never the same excuse twice in a row).
    let excuseIdx = 0;
    $('excuse-btn').addEventListener('click', () => {
        let n;
        do { n = Math.floor(Math.random() * t.excuses.length); } while (n === excuseIdx);
        excuseIdx = n;
        const q = $('excuse');
        q.textContent = t.excuses[n];
        q.classList.remove('pop'); void q.offsetWidth; q.classList.add('pop');
    });

    // Clicking a "4" makes it do a little flip.
    document.querySelectorAll('.four').forEach((el) => el.addEventListener('click', () => {
        el.classList.remove('flip'); void el.offsetWidth; el.classList.add('flip');
    }));

    // Toast
    let toastTimer;
    const toast = (msg) => {
        const el = $('toast');
        el.textContent = msg;
        el.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
    };

    // The bug: wanders around, gets nervous near the cursor, can be squashed.
    const bug = $('bug');
    const S = 44;
    let x, y, angle = 0, tx, ty, speed = 1.6, panic = 0, alive = false, score = 0;
    const mouse = { x: -999, y: -999 };
    const W = () => innerWidth, H = () => innerHeight;
    const pickTarget = () => { tx = rand(20, W() - S - 20); ty = rand(20, H() - S - 20); };
    const spawn = () => {
        const side = Math.floor(Math.random() * 4);
        x = side === 0 ? -S : side === 1 ? W() : rand(0, W() - S);
        y = side === 2 ? -S : side === 3 ? H() : rand(0, H() - S);
        if (side < 2) y = rand(0, H() - S);
        pickTarget();
        bug.hidden = false;
        bug.classList.remove('squash');
        alive = true;
    };
    addEventListener('pointermove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });

    const tick = () => {
        if (alive) {
            const cx = x + S / 2, cy = y + S / 2;
            const md = Math.hypot(mouse.x - cx, mouse.y - cy);
            if (md < 110 && panic <= 0 && Math.random() < 0.75) {
                // Run away from the cursor, faster with every catch.
                const a = Math.atan2(cy - mouse.y, cx - mouse.x) + rand(-0.6, 0.6);
                tx = Math.min(Math.max(cx + Math.cos(a) * 260, 10), W() - S - 10);
                ty = Math.min(Math.max(cy + Math.sin(a) * 260, 10), H() - S - 10);
                panic = 40;
            }
            const dx = tx - x, dy = ty - y, d = Math.hypot(dx, dy);
            if (d < 6) { pickTarget(); if (Math.random() < 0.3) panic = -rand(30, 90); }
            const v = panic > 0 ? speed * 3.2 : panic < 0 ? 0 : speed;
            panic += panic > 0 ? -1 : panic < 0 ? 1 : 0;
            if (v && d > 0) {
                const target = Math.atan2(dy, dx);
                let diff = target - angle;
                diff = Math.atan2(Math.sin(diff), Math.cos(diff));
                angle += diff * 0.18;
                x += Math.cos(angle) * v;
                y += Math.sin(angle) * v;
            }
            bug.style.transform = `translate(${x}px, ${y}px) rotate(${angle + Math.PI / 2}rad)`;
        }
        requestAnimationFrame(tick);
    };

    bug.addEventListener('click', (e) => {
        if (!alive) return;
        alive = false;
        score++;
        $('score').textContent = score;
        bug.classList.add('squash');
        const s = document.createElement('div');
        s.className = 'splat';
        s.textContent = '+1 🐞';
        s.style.left = (e.clientX || x + S / 2) + 'px';
        s.style.top = (e.clientY || y) + 'px';
        document.body.appendChild(s);
        setTimeout(() => s.remove(), 1200);
        toast(t.catchMsgs[Math.min(score - 1, t.catchMsgs.length - 1)]);
        if (score >= 5) $('hire').classList.add('show');
        speed = Math.min(speed + 0.5, 5);
        setTimeout(spawn, 1400);
    });

    setTimeout(() => { spawn(); requestAnimationFrame(tick); }, reduced ? 0 : 1800);
})();
</script>
</body>
</html>
