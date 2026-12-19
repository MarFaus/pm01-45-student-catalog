<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') · Каталог студентов</title>
<style>
:root{--bg:#f3f5f9;--card:#fff;--ink:#1c2333;--muted:#667085;--line:#e3e7ef;--accent:#2f5bd3;--ok:#e3f4ea;--okink:#1d6b3c;--err:#b42318}
*{box-sizing:border-box}
body{margin:0;font:16px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink)}
.wrap{max-width:860px;margin:0 auto;padding:32px 20px}
header{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
h1{font-size:28px;margin:0}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:20px}
.btn{display:inline-block;background:var(--accent);color:#fff;border:0;border-radius:8px;padding:10px 16px;font:inherit;text-decoration:none;cursor:pointer}
.btn.ghost{background:none;color:var(--accent);padding:10px 0}
.btn:focus-visible,input:focus-visible{outline:3px solid #9db4f0;outline-offset:2px}
.flash{background:var(--ok);color:var(--okink);border-radius:8px;padding:10px 14px;margin-bottom:16px}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line)}
th{font-size:13px;color:var(--muted);font-weight:600}
tr:last-child td{border-bottom:0}
.empty{color:var(--muted);text-align:center;padding:32px 0}
label{display:block;font-weight:600;margin:14px 0 6px}
input{width:100%;padding:10px 12px;border:1px solid #c9d0dd;border-radius:8px;font:inherit}
input[aria-invalid=true]{border-color:var(--err)}
.error{color:var(--err);font-size:14px;margin-top:4px}
.actions{display:flex;gap:16px;align-items:center;margin-top:20px}
@media (max-width:600px){h1{font-size:23px}th:nth-child(3),td:nth-child(3){display:none}}
</style>
</head>
<body><div class="wrap">@yield('content')</div></body>
</html>
