@props(['headers' => []])
<div class="overflow-hidden rounded-2xl border border-theme bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-50/80">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="sticky top-0 bg-indigo-50/90 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-indigo-800">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white [&>tr:nth-child(odd)]:bg-gray-50/55 [&>tr:hover]:bg-indigo-50/55">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
