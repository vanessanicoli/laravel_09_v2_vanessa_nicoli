<div class="card" style="width: 18rem;">
    <div class="ratio ratio-1x1">
        <img src="{{ Storage::url($product->img) }}" class="card-img-top object-fit-cover img-fluid" alt="Immagine del prodotto">
    </div>
    
    <div class="card-body">
        <h5 class="card-title text-bl text-uppercase text-center fs-3 fw-bolder">{{ $product->name }}</h5>
        <h6 class="card-subtitle mb-2 fw-bold text-center fs-5">{{ $product->price }} €</h6>
        <div class="descr-custom">
            <p class="card-text">{{ $product->description }}</p>
        </div>
    </div>
</div>