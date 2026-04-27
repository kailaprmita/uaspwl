@extends('layouts.user')

@section('content')

    <!--  MENU SECTION -->
    <section class="menu-section text-center" style="padding-top: 120px; padding-bottom: 80px; min-height: 80vh;">
        <div class="container">
            <h4 class="text-primary-custom mb-1">Our Special Menu</h4>
            <div class="d-flex align-items-center justify-content-center mb-3">
                <hr style="width: 30px; border-top: 2px solid var(--dark);" class="me-2">
                <i class="fa-solid fa-diamond text-dark" style="font-size: 0.5rem;"></i>
                <hr style="width: 30px; border-top: 2px solid var(--dark);" class="ms-2">
            </div>
            <h2 class="font-latin fs-1 mb-5">Explore All Coffees</h2>

            <div class="row g-4 text-start">
                @forelse($menus as $menu)
                    <div class="col-md-4">
                        <div class="card menu-card border-0 shadow-sm">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->nama_menu }}" style="height: 250px; object-fit: cover; border-radius: 15px;">
                            @else
                                <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600" alt="Default Coffee">
                            @endif
                            <div class="card-body px-0 d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <h3 class="font-latin mb-1">{{ $menu->nama_menu }}</h3>
                                    <p class="text-primary-custom fw-bold mb-0">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ url('/add-to-cart/' . $menu->id) }}" class="btn-custom text-decoration-none text-center">Add To<br>Cart</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada menu tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
