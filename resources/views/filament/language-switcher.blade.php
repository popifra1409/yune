<div class="flex items-center gap-2 mr-4" x-data="{ locale: '{{ request()->cookie('locale', 'en') }}' }">
    <button
        @click="fetch('{{ route('language.switch') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ locale: 'fr' })
        }).then(() => {
            document.cookie = 'locale=fr; path=/; max-age=31536000';
            window.location.href = window.location.href.split('?')[0] + '?t=' + Date.now();
        })"
        :class="locale === 'fr' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-700 hover:bg-gray-300'"
        class="px-2 py-1 text-xs rounded">
        🇫🇷 FR
    </button>
    <button
        @click="fetch('{{ route('language.switch') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ locale: 'en' })
        }).then(() => {
            document.cookie = 'locale=en; path=/; max-age=31536000';
            window.location.href = window.location.href.split('?')[0] + '?t=' + Date.now();
        })"
        :class="locale === 'en' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-700 hover:bg-gray-300'"
        class="px-2 py-1 text-xs rounded">
        🇬🇧 EN
    </button>
</div>
