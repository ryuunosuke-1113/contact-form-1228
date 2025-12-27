<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>お問い合わせ</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">
  <div class="max-w-2xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold">お問い合わせ</h1>
        <p class="mt-1 text-sm text-gray-600">内容を入力して「確認へ」へ進んでください。</p>
      </div>
      <a href="{{ route('admin.contacts.index') }}"
         class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-900 shadow-sm ring-1 ring-gray-200 hover:bg-gray-100">
        管理画面
      </a>
    </div>

    @if ($errors->any())
      <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4">
        <p class="font-semibold text-red-700">入力内容を確認してください</p>
        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="mt-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
      <form method="POST" action="{{ route('contact.confirm') }}" class="space-y-5">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700">お名前</label>
          <input
            name="name"
            value="{{ old('name') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="例）山田 太郎"
          >
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">メールアドレス</label>
          <input
            name="email"
            value="{{ old('email') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="例）taro@example.com"
          >
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">お問い合わせ内容</label>
          <textarea
            name="message"
            rows="7"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="ご用件をご記入ください"
          >{{ old('message') }}</textarea>
          <p class="mt-2 text-xs text-gray-500">2000文字まで</p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <button
            type="submit"
            class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
          >
            確認へ
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
