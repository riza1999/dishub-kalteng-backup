<section class="org-wrapper scroll-mt-14 py-20" id="structure">

    <!-- ================= SCROLL & SCALE WRAPPER ================= -->
    <div class="org-scroll">
        <div class="org-scale">

            <!-- ================= HEADER ================= -->
            <div class="text-center mb-20">
                <div
                    class="inline-flex items-center gap-2 px-5 py-2 bg-indigo-50 border-2 border-indigo-200 rounded-full text-sm font-bold mb-6">
                    Struktur Organisasi
                </div>

                <h2 class="text-5xl md:text-6xl font-black mb-5">
                    Struktur Organisasi
                </h2>

                <p class="text-lg max-w-3xl mx-auto opacity-80">
                    Dinas Perhubungan Provinsi Kalimantan Tengah
                </p>
            </div>

            <!-- ================= SVG LINES ================= -->
            <svg id="org-lines"></svg>

            <!-- ================= DATA FROM DB ================= -->
            @foreach ($struktur as $level => $items)
                <div class="org-level" data-level="{{ $level }}">
                    @foreach ($items as $item)
                        <div class="org-card" data-level="{{ $level }}">

                            <div class="photo-frame">
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     alt="{{ $item->nama }}"
                                     class="photo">
                            </div>

                            <div class="card-content">
                                <h3 class="name">{{ $item->nama }}</h3>
                                <p class="position">{{ $item->jabatan }}</p>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endforeach

        </div>
    </div>

</section>

<style>
/* ================= BASE ================= */
.org-wrapper {
    position: relative;
    padding: 80px 40px;
}

/* ================= SCROLL ================= */
.org-scroll {
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

/* ================= SCALE ================= */
.org-scale {
    transform-origin: top center;
}

/* ================= LEVEL ================= */
.org-level {
    display: flex;
    justify-content: center;
    gap: 80px;
    margin-bottom: 120px;
    flex-wrap: wrap;
}

/* ================= CARD ================= */
.org-card {
    width: 300px;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 50px rgba(0,0,0,.15);
}

/* ================= PHOTO ================= */
.photo-frame {
    height: 300px;
    overflow: hidden;
}

.photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ================= CONTENT ================= */
.card-content {
    padding: 20px;
    text-align: center;
}

.name {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 6px;
}

.position {
    font-size: 14px;
    font-weight: 600;
    opacity: .75;
}

/* ================= SVG ================= */
#org-lines {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

/* ================= RESPONSIVE SCALE (TIDAK HIDE) ================= */
@media (max-width: 1024px) {
    .org-scale {
        transform: scale(0.8);
    }
}

@media (max-width: 640px) {
    .org-scale {
        transform: scale(0.65);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const wrapper = document.querySelector('.org-scale');
    const svg = document.getElementById('org-lines');
    if (!wrapper || !svg) return;

    const rect = wrapper.getBoundingClientRect();
    svg.setAttribute('width', rect.width);
    svg.setAttribute('height', rect.height);

    const cards = [...document.querySelectorAll('.org-card')];

    function box(el) {
        const r = el.getBoundingClientRect();
        return {
            x: r.left - rect.left + r.width / 2,
            top: r.top - rect.top
        };
    }

    function line(x1, y1, x2, y2) {
        const l = document.createElementNS("http://www.w3.org/2000/svg", "line");
        l.setAttribute("x1", x1);
        l.setAttribute("y1", y1);
        l.setAttribute("x2", x2);
        l.setAttribute("y2", y2);
        l.setAttribute("stroke", "#6366f1");
        l.setAttribute("stroke-width", "2.5");
        l.setAttribute("stroke-linecap", "round");
        svg.appendChild(l);
    }

    const levels = {};
    cards.forEach(c => {
        const lvl = c.dataset.level;
        if (!levels[lvl]) levels[lvl] = [];
        levels[lvl].push(c);
    });

    Object.values(levels).forEach(group => {
        const g = group.map(box);
        const y = Math.min(...g.map(v => v.top)) - 50;
        const minX = Math.min(...g.map(v => v.x));
        const maxX = Math.max(...g.map(v => v.x));

        if (g.length > 1) line(minX, y, maxX, y);
        g.forEach(v => line(v.x, y, v.x, v.top));
    });

});
</script>
