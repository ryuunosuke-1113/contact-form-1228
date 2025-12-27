<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>確認</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">
  <div class="max-w-2xl mx-auto px-4 py-10">
    <div>
      <h1 class="text-2xl font-bold">確認</h1>
      <p class="mt-1 text-sm text-gray-600">内容に問題なければ「送信」してください。</p>
    </div>

    <div class="mt-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
      <dl class="space-y-4">
        <div class="border-b border-gray-100 pb-4">
          <dt class="text-sm font-medium text-gray-700">お名前</dt>
          <dd class="mt-1 text-sm text-gray-900">{{ $data['name'] }}</dd>
        </div>

        <div class="border-b border-gray-100 pb-4">
          <dt class="text-sm font-medium text-gray-700">メールアドレス</dt>
          <dd class="mt-1 text-sm text-gray-900">{{ $data['email'] }}</dd>
        </div>

        <div>
          <dt class="text-sm font-medium text-gray-700">お問い合わせ内容</dt>
          <dd class="mt-2 whitespace-pre-wrap rounded-lg bg-gray-50 p-4 text-sm text-gray-900 ring-1 ring-gray-200">
            {{ $data['message'] }}
          </dd>
        </div>
      </dl>

      <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a
          href="{{ route('contact.index') }}"
          class="inline-flex items-center justify-center rounded-md bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50"
        >
          戻る
        </a>

        <form method="POST" action="{{ route('contact.send') }}">
          @csrf
          <input type="hidden" name="name" value="{{ $data['name'] }}">
          <input type="hidden" name="email" value="{{ $data['email'] }}">
          <input type="hidden" name="message" value="{{ $data['message'] }}">
          <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
          >
            送信
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
