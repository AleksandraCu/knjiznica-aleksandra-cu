<!doctype html>
<html lang="sl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        :root, [data-theme="light"] {
            --ink: #342b23;
            --muted: #675a49;
            --paper: #f7efd9;
            --rule: #cabb94;
            --wine: #762f38;
            --wine-dark: #56212a;
            --gold: #b08a4a;
            --serif: Georgia, "Times New Roman", serif;
            --sans: "Segoe UI", Arial, sans-serif;
            --pico-font-family: var(--serif);
            --pico-font-size: 100%;
            --pico-color: var(--ink);
            --pico-h1-color: var(--ink);
            --pico-h2-color: var(--ink);
            --pico-muted-color: var(--muted);
            --pico-primary: var(--wine);
            --pico-primary-background: var(--wine);
            --pico-primary-border: var(--wine);
            --pico-primary-underline: #97565c;
            --pico-primary-hover: var(--wine-dark);
            --pico-primary-hover-underline: var(--wine-dark);
            --pico-primary-hover-background: var(--wine-dark);
            --pico-primary-hover-border: var(--wine-dark);
            --pico-form-element-background-color: #fffaeb;
            --pico-form-element-border-color: #b3a17c;
            --pico-form-element-active-border-color: var(--wine);
            --pico-form-element-focus-color: #762f3840;
            --pico-form-element-selected-background-color: var(--wine);
            --pico-border-radius: .2rem;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: clamp(.6rem, 3.2vw, 3rem);
            color: var(--ink);
            font: 1rem/1.5 var(--serif);
            background: radial-gradient(ellipse at 45% 10%, #625044, #372922 72%);
        }
        .volume {
            width: min(100%, 78rem);
            margin-inline: auto;
            padding: .55rem .65rem .95rem;
            border: 1px solid #35151c;
            border-radius: .65rem;
            background: linear-gradient(100deg, #772f36, #3e1b21 42%, #642831);
            box-shadow: inset 0 0 0 2px #52252a, inset 0 0 0 3px #a0734e, 0 1.2rem 2.5rem #1c130e80;
        }
        .spread {
            display: grid;
            grid-template-columns: minmax(12rem, 23%) minmax(0, 1fr);
            min-height: min(44rem, calc(100vh - 7rem));
            border: 1px solid #b09a71;
            background: var(--paper);
            box-shadow: 0 2px #c7b58d, 0 3px #887652, 0 5px #decca6, 0 6px #9b8864;
        }
        .flyleaf {
            position: relative;
            padding: 3.25rem clamp(1.1rem, 2.4vw, 2rem) 2rem;
            background: linear-gradient(90deg, #eaddbb, #f8efd9 14%, #f1e5c8 82%, #d7c6a1 97%, #af9874);
            border-right: 1px solid #ab946e;
        }
        .flyleaf::before {
            content: "";
            position: absolute;
            top: -.5rem;
            left: 1.6rem;
            width: 1.05rem;
            height: 2rem;
            background: linear-gradient(90deg, #6d2830, #9b4e52 16%, #84313b 30%, #67262e);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 77%, 0 100%);
        }
        .bookplate { display: block; color: var(--ink); text-align: center; text-decoration: none; }
        .bookplate:hover { color: var(--wine); }
        .bookplate-name { display: block; font-size: clamp(1.8rem, 3.2vw, 2.65rem); line-height: 1.2; letter-spacing: -.05em; }
        .book-mark { position: relative; display: block; width: 2.6rem; height: 1.7rem; margin: 0 auto .8rem; }
        .book-mark::before, .book-mark::after {
            position: absolute; top: 0; width: 50%; height: 100%; content: "";
            border: 1px solid #896835; border-bottom: 3px double #896835;
            background: repeating-linear-gradient(0deg, transparent 0 .24rem, #bca57b .25rem .28rem, transparent .29rem .36rem);
        }
        .book-mark::before { left: 0; border-radius: 2px 6px 0 2px; transform: skewY(10deg); }
        .book-mark::after { right: 0; border-radius: 6px 2px 2px 0; transform: skewY(-10deg); }
        .chapter-nav { display: grid; gap: .1rem; margin-top: 2rem; padding-block: .6rem; border-block: 3px double var(--rule); }
        .chapter-nav a { display: block; margin: 0; padding: .55rem .7rem; color: var(--muted); text-decoration: none; }
        .chapter-nav a[aria-current] { color: var(--wine); border-left: 2px solid var(--wine); background: #e8d9ba; font-weight: bold; }
        .chapter-nav a:hover { color: var(--wine); text-decoration: underline; }
        .page {
            min-width: 0;
            padding: clamp(1.35rem, 4vw, 3.5rem);
            background: linear-gradient(90deg, #d5c19a 0, #eee1c4 1.6%, #faf4e5 7%, #f9f1dd 94%, #ecdfc2);
        }
        a { color: var(--wine); text-underline-offset: .18em; }
        :focus-visible { outline: 2px solid var(--wine); outline-offset: 3px; }
        .skip { position: absolute; top: 0; left: 0; z-index: 1; padding: .6rem 1rem; background: var(--paper); transform: translateY(-110%); }
        .skip:focus { transform: none; }
        h1, h2 { margin: 0; color: var(--ink); font-family: var(--serif); font-weight: normal; overflow-wrap: anywhere; }
        h1 { font-size: clamp(2.2rem, 4.6vw, 3.75rem); line-height: 1.06; letter-spacing: -.055em; }
        h2 { margin-block: 1.65rem .6rem; font-size: 1.5rem; }
        .page-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .85rem; margin-bottom: 1.4rem; padding-bottom: 1rem; border-bottom: 3px double var(--rule); }
        .back { display: inline-block; margin-bottom: 1rem; font: .9rem var(--sans); }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .8rem; margin-block: 1.1rem 0; }
        .actions form { margin: 0; }
        button, .button, [type="submit"] {
            display: inline-block; width: auto; margin: 0; border: 1px solid var(--wine); border-radius: .2rem;
            padding: .62rem 1.05rem; background: var(--wine); color: #fff8e9; text-decoration: none;
            font: 600 .9rem/1.4 var(--sans); cursor: pointer;
        }
        :is(.button, button, [type="submit"]):hover { background: var(--wine-dark); color: #fff8e9; }
        .actions .remove { background: transparent; color: var(--wine); border-color: #ab8480; }
        .actions .remove:hover { background: #eedcd1; }
        .flash { margin: 0 0 1rem; padding: .65rem .9rem; border-left: 3px solid #69774e; background: #e3e6ce; color: #33452e; }
        table { width: 100%; margin: 0; border-collapse: collapse; }
        th, td { padding: .72rem .5rem; border: 0; border-bottom: 1px solid var(--rule); background: transparent; text-align: left; vertical-align: middle; overflow-wrap: anywhere; }
        thead th { font: 600 .79rem/1.4 var(--sans); color: var(--muted); }
        td:first-child a { font-size: 1.09rem; font-weight: 600; }
        .table-action { font: .87rem var(--sans); }
        .catalog-search { max-width: 35rem; margin: 0 0 1.25rem; }
        .search-controls { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .55rem; }
        .search-controls input[type="search"] { padding-inline-start: .7rem; background-image: none; }
        .clear-search { display: inline-block; margin-top: .5rem; font: .9rem var(--sans); }
        .slips {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 17.5rem), 1fr));
            gap: 1.1rem;
            margin: 0;
            padding: 0;
        }
        .slip, .empty-slip {
            position: relative;
            min-width: 0;
            border: 1px solid #c6b591;
            border-top: 3px double #a68169;
            border-radius: .18rem;
            background: linear-gradient(145deg, #fffdf5, #f8eed5);
            box-shadow: 1px 3px 4px #62462020;
        }
        .slip {
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 1.3rem 1rem .7rem;
            list-style: none;
        }
        .slip::before, .empty-slip::before {
            content: "";
            position: absolute;
            top: .4rem;
            left: calc(50% - .18rem);
            width: .36rem;
            height: .36rem;
            border: 1px solid #b6a37f;
            border-radius: 50%;
            background: #e8dcc2;
        }
        .slip-title { margin: 0; font-size: clamp(1.3rem, 2vw, 1.6rem); line-height: 1.18; }
        .slip-title a { text-decoration-thickness: 1px; }
        .slip-author { margin: .4rem 0 1.1rem; color: var(--muted); font-style: italic; overflow-wrap: anywhere; }
        .slip-author a { color: inherit; }
        .slip-facts {
            display: flex;
            flex-wrap: wrap;
            gap: .45rem 1rem;
            margin: auto 0 0;
            padding: .65rem 0;
            border-block: 1px solid #d5c7ac;
        }
        .slip-facts div { min-width: 0; }
        .slip-facts dd { margin: .15rem 0 0; line-height: 1.2; }
        .slip-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .25rem .8rem;
            margin-top: .45rem;
            font: .86rem/1.4 var(--sans);
        }
        .slip-actions a { display: inline-block; padding-block: .4rem; }
        .loan-status { display: inline-flex; align-items: baseline; gap: .35rem; color: var(--muted); }
        .loan-status::before { content: ""; flex: 0 0 .45rem; height: .45rem; border: 1px solid currentColor; border-radius: 50%; }
        .loan-status.available { color: #43593a; }
        .loan-status.available::before { background: currentColor; }
        .empty-slip { margin: 0; padding: 1.8rem 1.1rem 1.55rem; text-align: center; }
        .empty-slip h2 { margin: 0 0 .7rem; }
        .imprint { margin-top: 1.2rem; color: #eee1cb; text-align: center; font: .84rem var(--serif); }
        .pagination { display: flex; justify-content: center; align-items: baseline; flex-wrap: wrap; gap: .55rem 1.3rem; margin-top: 1.15rem; }
        .pagination span { color: var(--muted); font: .86rem var(--sans); }
        .details { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 11rem), 1fr)); gap: .85rem 1rem; margin: 0; }
        dt { font: .82rem var(--sans); color: var(--muted); }
        dd { margin: .18rem 0 0; overflow-wrap: anywhere; }
        .multiline { white-space: pre-line; overflow-wrap: anywhere; }
        .fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.25rem; }
        .wide { grid-column: 1 / -1; }
        label { display: block; margin-bottom: .28rem; font: 600 .93rem var(--sans); }
        input:not([type="checkbox"]):not([type="hidden"]), select, textarea {
            display: block; min-width: 0; width: 100%; margin: 0; border: 1px solid #b3a17c; border-radius: .2rem;
            padding: .58rem .7rem; background-color: #fffaeb; color: var(--ink); font: 1rem/1.45 var(--sans);
        }
        textarea { resize: vertical; }
        input[type="checkbox"] { accent-color: var(--wine); margin: 0 .4rem 0 0; }
        input[type="checkbox"]:checked { background-color: var(--wine); border-color: var(--wine); }
        input[type="checkbox"]:checked:hover { background-color: var(--wine-dark); border-color: var(--wine-dark); }
        .field-error { display: block; margin: .3rem 0 0; color: #8a2734; font: .86rem/1.4 var(--sans); }
        .fields [aria-invalid="true"] { border-color: #8a2734; }
        @media (max-width: 850px) {
            body { padding: .65rem; }
            .spread { grid-template-columns: 1fr; min-height: 0; }
            .flyleaf { display: flex; align-items: center; justify-content: space-between; gap: .8rem; flex-wrap: wrap; padding: 1.1rem 1.4rem; border-right: 0; border-bottom: 3px double var(--rule); }
            .flyleaf::before { display: none; }
            .bookplate { display: inline-flex; align-items: center; gap: .65rem; }
            .bookplate-name { font-size: 1.9rem; }
            .book-mark { width: 1.7rem; height: 1.2rem; margin: 0; }
            .chapter-nav { display: flex; margin: 0; padding: 0; border: 0; }
            .chapter-nav a { padding: .4rem .55rem; }
            .chapter-nav a[aria-current] { border-left: none; border-bottom: 2px solid var(--wine); }
            .page { padding: 1.4rem; }
        }
        @media (max-width: 620px) {
            body { padding: .35rem; }
            .volume { padding: .3rem .3rem .65rem; }
            .flyleaf, .page { padding: 1rem; }
            .fields { grid-template-columns: minmax(0, 1fr); }
            .page-heading { margin-bottom: .9rem; }
            .catalog thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
            .catalog, .catalog tbody, .catalog tr, .catalog td { display: block; width: 100%; }
            .catalog tbody tr { padding: .7rem 0; border-bottom: 1px solid var(--rule); }
            .catalog td { padding: .12rem 0; border: 0; }
            .catalog td[data-label] { display: grid; grid-template-columns: minmax(6rem, 38%) minmax(0, 1fr); gap: .4rem; }
            .catalog td[data-label]::before { content: attr(data-label); align-self: center; color: var(--muted); font: .82rem var(--sans); }
            .catalog td.table-action a { display: inline-block; padding: .3rem 0; }
        }
    </style>
</head>
<body>
    <a class="skip" href="#vsebina">Preskoči na vsebino</a>
    <div class="volume">
        <div class="spread">
            <header class="flyleaf">
                <a class="bookplate" href="{{ route('books.index') }}">
                    <span class="book-mark" aria-hidden="true"></span>
                    <span class="bookplate-name">Knjižnica</span>
                </a>
                <nav class="chapter-nav" aria-label="Glavna navigacija">
                    <a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="location" @endif>Knjige</a>
                    <a href="{{ route('authors.index') }}" @if(request()->routeIs('authors.*')) aria-current="location" @endif>Avtorji</a>
                </nav>
            </header>
            <main id="vsebina" class="page">
                @if (session('success'))
                    <p class="flash" role="status">{{ session('success') }}</p>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <footer class="imprint">Knjižnica · {{ now()->year }}</footer>
</body>
</html>
