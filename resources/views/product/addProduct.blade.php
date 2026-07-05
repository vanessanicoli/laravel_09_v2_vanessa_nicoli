<x-layout>
    
    @if ($errors->any())
    <div class="alert alert-danger mt-5 fs-5 px-5 m-0">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <div class="row w-100 justify-content-center align-items-center my-5">
        <div class="col-12 col-md-8 d-flex justify-content-center align-items-center">
            
            <form class="box-bg shadow" method="POST" action="{{ route('submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nome del prodotto</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Prezzo</label>
                    <div class="d-flex align-items-center">
                        <input type="text" class="form-control me-2" id="price" name="price" value="{{ old('price') }}">
                        <span class="fs-4">€</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Descrizione del prodotto</label>
                    <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="img" class="form-label">Foto del prodotto</label>
                    <input type="file" class="form-control" id="img" name="img">
                </div>
                <div class="d-flex justify-content-center align-items-center">
                    <button type="submit" class="btn btn-form mt-3">Aggiungi prodotto</button>
                </div>
            </form>
            
        </div>
    </div>
    
</x-layout>