<section class="org-wrapper">
    <h2 class="org-title">Struktur Organisasi</h2>

    <!-- SVG UNTUK SEMUA GARIS -->
    <svg id="org-lines"></svg>

    <!-- RENDER CARD -->
    @foreach ($struktur as $level => $items)
        <div class="org-level" data-level="{{ $level }}">
            @foreach ($items as $item)
                <div class="org-card" data-level="{{ $level }}">
                    <div class="photo">
                        <img src="{{ asset('storage/'.$item->foto) }}">
                    </div>
                    <div class="name">{{ $item->nama }}</div>
                    <div class="jabatan">{{ $item->jabatan }}</div>
                </div>
            @endforeach
        </div>
    @endforeach
</section>

<style>
/* ================= WRAPPER ================= */
.org-wrapper {
    position: relative;
    padding: 80px 40px 240px;
    background: #0b0b0b;
    color: white;
}

.org-title {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 120px;
}

/* ================= LEVEL ================= */
.org-level {
    display: flex;
    justify-content: center;
    gap: 90px;
    margin-bottom: 180px;
    position: relative;
}

/* ================= CARD ================= */
.org-card {
    position: relative;
    width: 200px;
    background: #111;
    border: 2px solid #e5e7eb;
    border-radius: 16px;
    padding: 60px 16px 22px;
    text-align: center;
    z-index: 2;
}

.photo {
    position: absolute;
    top: -34px;
    left: 50%;
    transform: translateX(-50%);
    width: 68px;
    height: 68px;
    border-radius: 50%;
    border: 2px solid #e5e7eb;
    background: #111;
    overflow: hidden;
}

.photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.name {
    font-weight: 600;
    font-size: 14px;
}

.jabatan {
    font-size: 12px;
    color: #cbd5e1;
    margin-top: 2px;
}

/* ================= SVG ================= */
#org-lines {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const wrapper = document.querySelector('.org-wrapper');
    const svg = document.getElementById('org-lines');
    const w = wrapper.getBoundingClientRect();

    svg.setAttribute('width', w.width);
    svg.setAttribute('height', w.height);

    const cards = [...document.querySelectorAll('.org-card')];

    function box(el) {
        const r = el.getBoundingClientRect();
        return {
            x: r.left - w.left + r.width / 2,
            top: r.top - w.top,
            bottom: r.bottom - w.top
        };
    }

    function line(x1, y1, x2, y2) {
        const l = document.createElementNS("http://www.w3.org/2000/svg", "line");
        l.setAttribute("x1", x1);
        l.setAttribute("y1", y1);
        l.setAttribute("x2", x2);
        l.setAttribute("y2", y2);
        l.setAttribute("stroke", "#e5e7eb");
        l.setAttribute("stroke-width", "2");
        svg.appendChild(l);
    }

    /* GROUP BY LEVEL */
    const levels = {};
    cards.forEach(c => {
        const lvl = c.dataset.level;
        if (!levels[lvl]) levels[lvl] = [];
        levels[lvl].push(c);
    });

    const order = Object.keys(levels).sort((a,b)=>a-b);
    const spineX = w.width / 2;

    order.forEach((lvl, i) => {
        const group = levels[lvl].map(box);

        /* BUS HORIZONTAL */
        const busY = Math.min(...group.map(g => g.top)) - 40;
        const minX = Math.min(...group.map(g => g.x));
        const maxX = Math.max(...group.map(g => g.x));

        line(minX, busY, maxX, busY);

        /* CABANG KE CARD */
        group.forEach(g => {
            line(g.x, busY, g.x, g.top);
        });

        /* SAMBUNG BUS KE SPINE */
        if (spineX < minX || spineX > maxX) {
            line(spineX, busY, (minX + maxX) / 2, busY);
        }

        /* SPINE KE LEVEL BAWAH */
        if (order[i+1]) {
            const nextGroup = levels[order[i+1]].map(box);
            const nextBusY = Math.min(...nextGroup.map(g => g.top)) - 40;
            line(spineX, busY, spineX, nextBusY);
        }
    });
});
</script>
