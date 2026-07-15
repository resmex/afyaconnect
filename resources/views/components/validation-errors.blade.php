{{-- Validation error summary --}}
@if ($errors->any())
    <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:14px 16px; margin-bottom:18px;">
        <p style="font-size:13.5px; font-weight:600; color:#b91c1c; margin-bottom:8px;">
            Please fix the following errors:
        </p>
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li style="font-size:13px; color:#b91c1c; margin-bottom:3px;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
