@props([
    'headers' => [],
])

<div class="overflow-x-auto rounded-xl border border-gray-100 bg-white shadow-sm shadow-slate-100/40">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-gray-100 text-left text-sm']) }}>
        <thead class="bg-slate-50/75">
            <tr>
                @foreach($headers as $header)
                    <th scope="col" class="px-6 py-4.5 text-xs font-bold uppercase tracking-wider text-gray-500">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 bg-white">
            {{ $slot }}
        </tbody>
    </table>
</div>
