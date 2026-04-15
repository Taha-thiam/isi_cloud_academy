@if(session('success'))
    <div style="margin: 1rem 1.75rem 0; padding: 12px 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--rs); color: #166534; font-size: 13px; display: flex; align-items: center; gap: 8px;">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div style="margin: 1rem 1.75rem 0; padding: 12px 16px; background: #fff5f5; border: 1px solid #fecaca; border-radius: var(--rs); color: #991b1b; font-size: 13px; display: flex; align-items: center; gap: 8px;">
        <span>⚠️</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div style="margin: 1rem 1.75rem 0; padding: 12px 16px; background: #fff5f5; border: 1px solid #fecaca; border-radius: var(--rs); color: #991b1b; font-size: 13px;">
        <ul style="margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
