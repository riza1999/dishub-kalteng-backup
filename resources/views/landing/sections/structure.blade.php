<div>
    <section id="structure" class="scroll-mt-14 py-20 bg-white">
    <div class="container mx-auto">
      <h2 class="text-3xl font-bold text-center mb-10">Struktur Organisasi</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @forelse($structures as $item)
          <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-lg font-semibold text-center">{{ $item->name }}</h3>
            <p class="text-sm text-gray-500 text-center">{{ $item->position }}</p>
          </div>
        @empty
          <p class="text-center text-gray-500">Belum ada data struktur.</p>
        @endforelse
      </div>
    </div>
  </section>
</div>
