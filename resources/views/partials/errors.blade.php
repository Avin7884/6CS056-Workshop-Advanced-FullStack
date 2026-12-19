@if ($errors->any())
    <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700"><strong>Please correct the following:</strong><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
