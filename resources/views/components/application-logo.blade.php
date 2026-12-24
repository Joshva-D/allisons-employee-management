<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-2']) }}>
    <div style="width: 56px; height: 56px; border-radius: 12px; background-color: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px; letter-spacing: 0.04em; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);">
        EMS
    </div>
    <span style="font-size: 18px; font-weight: 700; color: #1e293b;">
        {{ config('app.name', 'Employee Management') }}
    </span>
</div>
