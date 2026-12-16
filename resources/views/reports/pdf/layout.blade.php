<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        @page { margin: 110px 36px 60px 36px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2a24; line-height: 1.45; }
        header { position: fixed; top: -86px; left: 0; right: 0; height: 70px; border-bottom: 2px solid #10b981; }
        footer { position: fixed; bottom: -40px; left: 0; right: 0; height: 24px; border-top: 1px solid #e3e9e6; color: #7a8a81; font-size: 8.5px; padding-top: 6px; }
        footer .pagenum:before { content: counter(page); }
        .brand { font-size: 20px; font-weight: bold; color: #047857; letter-spacing: -0.5px; }
        .brand span { color: #f97316; }
        .muted { color: #6b7a72; }
        .right { text-align: right; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        h1 { font-size: 15px; margin: 0 0 2px; text-transform: uppercase; letter-spacing: .5px; }
        h2 { font-size: 12px; margin: 18px 0 8px; color: #047857; border-left: 3px solid #10b981; padding-left: 7px; }
        table { width: 100%; border-collapse: collapse; }
        table.data th { background: #10b981; color: #fff; font-size: 9px; text-transform: uppercase; letter-spacing: .4px; padding: 6px 7px; text-align: left; }
        table.data td { padding: 6px 7px; border-bottom: 1px solid #e6ebe8; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f6faf8; }
        table.data tfoot td { background: #fff7ed; font-weight: bold; border-top: 2px solid #f97316; border-bottom: 0; }
        .summary td { width: 25%; padding: 0 4px; }
        .box { border: 1px solid #d9e5df; border-radius: 6px; padding: 8px 10px; background: #f6faf8; }
        .box .label { font-size: 8px; text-transform: uppercase; color: #6b7a72; letter-spacing: .4px; }
        .box .value { font-size: 13px; font-weight: bold; color: #047857; margin-top: 2px; }
        .pill { display: inline-block; padding: 1px 6px; border-radius: 8px; font-size: 8px; background: #e7f8f0; color: #047857; }
        .pill-gray { background: #eef2f0; color: #4b5a52; }
        .pill-orange { background: #fff1e6; color: #c2410c; }
        .info td { padding: 2px 0; }
        .signature { margin-top: 30px; }
        .empty { padding: 10px; text-align: center; color: #7a8a81; border: 1px dashed #cfdad4; border-radius: 6px; }
    </style>
</head>
<body>
<header>
    <table>
        <tr>
            <td style="vertical-align: middle">
                <div class="brand">Meal<span>Mate</span></div>
                <div class="muted">Food &amp; Meal Planner</div>
            </td>
            <td class="right" style="vertical-align: middle">
                <h1>@yield('title')</h1>
                <div class="muted">@yield('subtitle')</div>
            </td>
        </tr>
    </table>
</header>

<footer>
    <table>
        <tr>
            <td>Dicetak dari MealMate pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
            <td class="right">Halaman <span class="pagenum"></span></td>
        </tr>
    </table>
</footer>

<main>
    @yield('content')
</main>
</body>
</html>
