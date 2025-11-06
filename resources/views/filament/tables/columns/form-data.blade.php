<div class="space-y-1">
    @if($getRecord()->data && is_array($getRecord()->data))
        @foreach($getRecord()->data as $field => $value)
            <div class="flex items-start gap-2 text-sm">
                <span class="font-medium text-gray-900 dark:text-gray-100 min-w-0 flex-shrink-0">
                    {{ ucfirst(str_replace('_', ' ', $field)) }}:
                </span>
                <span class="text-gray-600 dark:text-gray-400 break-words">
                    @if(is_array($value))
                        {{ implode(', ', $value) }}
                    @else
                        {{ Str::limit($value, 50) }}
                    @endif
                </span>
            </div>
        @endforeach
    @else
        <span class="text-gray-400 text-sm italic">No data available</span>
    @endif
</div>