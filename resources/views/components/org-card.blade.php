@props(['item'])

<div class="org-card-wrapper">
    <div class="org-card-line"></div>

    <div class="org-card">
        <div class="org-photo">
            <img src="{{ asset('storage/' . $item->foto) }}">
        </div>

        <div class="org-name">{{ $item->nama }}</div>
        <div class="org-position">{{ $item->jabatan }}</div>
    </div>
</div>
