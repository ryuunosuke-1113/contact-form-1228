<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>送信完了</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">
  <div class="max-w-2xl mx-auto px-4 py-10">
    <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
      <div class="flex items-start gap-4">
        <div class="mt-1 h-10 w-10 flex items-center justify-center rounded-full bg-green-100 text-green-700 font-bold">
          ✓
        </div>
        <div>
          <h1 class="text-2xl font-bold">送信完了</h1>
          <p class="mt-2 text-sm text-gray-700">
            お問い合わせを受け付けました。ご連絡までしばらくお待ちください。
          </p>

          <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a
              href="{{ route('contact.index') }}"
              class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
              もう一度送る
            </a>
            <a
              href="{{ route('admin.contacts.index') }}"
              class="inline-flex items-center justify-center rounded-md bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50"
            >
              管理画面へ
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
