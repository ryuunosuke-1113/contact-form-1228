<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>お問い合わせ管理</title>

  {{-- Breeze(Tailwind/Vite) --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900">
  <div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold">お問い合わせ一覧</h1>
        <p class="text-sm text-gray-600 mt-1">名前 / メール / 内容で検索できます</p>
      </div>

      <a href="{{ route('contact.index') }}"
         class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-900 shadow-sm ring-1 ring-gray-200 hover:bg-gray-100">
        フォームへ
      </a>
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
      <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <input
          type="text"
          name="keyword"
          value="{{ $keyword }}"
          placeholder="例）山田 / example.com / 返品"
          class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
        >

        <div class="flex gap-2">
          <button type="submit"
                  class="inline-flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
            検索
          </button>

          @if(!empty($keyword))
            <a href="{{ route('admin.contacts.index') }}"
               class="inline-flex justify-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50">
              クリア
            </a>
          @endif
        </div>
      </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">ID</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">名前</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">メール</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">内容</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">日時</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100 bg-white">
            @forelse($contacts as $c)
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-sm text-gray-700">{{ $c->id }}</td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $c->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $c->email }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 whitespace-pre-wrap max-w-xl">
                  {{ $c->message }}
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ $c->created_at }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-600">
                  データがありません
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="px-4 py-4">
        {{ $contacts->withQueryString()->links() }}
      </div>
    </div>
  </div>
</body>
</html>
