@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
        {{ session($type) }}
    </div>
@endif 