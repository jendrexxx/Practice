<!-- resources/views/components/card.blade.php -->
<div class="card">
    <div class="card-header">
        {{ $header }}  <!-- This will render the 'header' named slot -->
    </div>
    <div class="card-body">
        {{ $slot }}  <!-- This renders the default slot -->
    </div>
</div>
