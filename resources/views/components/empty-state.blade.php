@props(['message' => 'Nothing here yet.', 'action' => null, 'actionUrl' => '#'])

<div style="text-align:center; padding:40px 24px; color:#6b7280;">
    <p style="font-size:14.5px; margin-bottom:{{ $action ? '18px' : '0' }};">{{ $message }}</p>
    @if ($action)
        <a href="{{ $actionUrl }}" class="btn-primary" style="display:inline-block; text-decoration:none;">{{ $action }}</a>
    @endif
</div>
