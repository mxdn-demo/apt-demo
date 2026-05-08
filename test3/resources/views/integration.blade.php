<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Добавить метрику
                </h1>

            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-md p-6
               ">
                    <p class="font-semibold text-gray-700 mb-4">
                        Вставьте этот код в конец страницы
                    </p>
                    <div class="relative h-[200px] w-full">
                        <textarea rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white shadow-sm
                    focus:outline-none focus:ring-2 focus:ring-blue-500"><script>fetch('https://apt2.borunoff.ru/metrica');</script></textarea>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
