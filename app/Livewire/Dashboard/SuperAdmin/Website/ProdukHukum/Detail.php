<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum;

use Livewire\Component;
use App\Models\ProdukHukum;

class Detail extends Component
{
    public ProdukHukum $produk_hukum;
        // eager load relasi supaya rapi & hemat query

   public function mount(ProdukHukum $produk_hukum)
    {
        $this->produk_hukum = $produk_hukum;
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.produk-hukum.detail');
    }
}
