<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shipments</title>
    <style>
        body { max-width: 960px; margin: 3rem auto; padding: 0 1rem; font: 16px/1.5 system-ui; color: #193247 }
        nav { display: flex; justify-content: space-between; border-bottom: 2px solid #dae6eb; padding-bottom: 1rem }
        a { color: #076963; overflow-wrap: anywhere }
        form, dl { display: grid; gap: 1rem; max-width: 620px }
        input, select, textarea, button { display: block; box-sizing: border-box; width: 100%; font: inherit; padding: .6rem; border: 1px solid #aabcc6; border-radius: 6px }
        button { background: #076963; color: white; cursor: pointer }
        table { width: 100%; border-collapse: collapse; text-align: left }
        td, th { padding: .7rem; border-bottom: 1px solid #dae6eb }
        dl { grid-template-columns: auto 1fr }
        dt { font-weight: bold }
        dd { margin: 0; white-space: pre-wrap; overflow-wrap: anywhere }
        img { max-width: 100%; width: 300px }
        [role=alert] { color: #aa2331 }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('shipments.index') }}">Shipments</a>
    <a href="{{ route('shipments.create') }}">Create New Shipment</a>
</nav>
<main>@yield('content')</main>
</body>
</html>
