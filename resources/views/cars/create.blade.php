@extends('layouts.rentacar')

@section('title', 'Rent a Car - Criar Carro')

@section('content')
<div id="createCarBox" class="page-card form-card">
    @isset($car)
        <h1 class="page-heading mb-4">Editar Carro {{ $car->license_plate }}</h1>
    @else
        <h1 class="page-heading mb-4">Criar Carro</h1>
    @endisset

    <form id="createCarForm" method="POST"
        action="{{ isset($car) ? route('cars.update', $car->id) : route('cars.store') }}">
        @csrf
        @isset($car)
            @method('PUT')
        @endisset

        <div class="row g-3">
            <div class="col-md-6">
                <label for="make" class="form-label">Marca do carro</label>
                <input id="make" name="make" type="text" class="form-control" placeholder="Marca do carro"
                    value="{{ old('make') == null && isset($car) ? $car->make : old('make') }}">
            </div>

            <div class="col-md-6">
                <label for="model" class="form-label">Modelo do carro</label>
                <input id="model" name="model" type="text" class="form-control" placeholder="Modelo do carro"
                    value="{{ old('model') == null && isset($car) ? $car->model : old('model') }}">
            </div>

            <div class="col-md-6">
                <label for="year" class="form-label">Ano do carro</label>
                <input id="year" name="year" type="text" class="form-control" placeholder="Ano do carro"
                    value="{{ old('year') == null && isset($car) ? $car->year : old('year') }}">
            </div>

            <div class="col-md-6">
                <label for="color" class="form-label">Cor do carro</label>
                <input id="color" name="color" type="text" class="form-control" placeholder="Cor do carro"
                    value="{{ old('color') == null && isset($car) ? $car->color : old('color') }}">
            </div>

            <div class="col-md-6">
                <label for="license_plate" class="form-label">Matricula do carro</label>
                <input id="license_plate" name="license_plate" type="text" class="form-control" placeholder="Matricula do carro"
                    value="{{ old('license_plate') == null && isset($car) ? $car->license_plate : old('license_plate') }}">
            </div>

            <div class="col-md-6">
                <label for="price_per_day" class="form-label">Preço por dia do carro</label>
                <input id="price_per_day" name="price_per_day" type="text" class="form-control" placeholder="Preço por dia do carro"
                    value="{{ old('price_per_day') == null && isset($car) ? $car->price_per_day : old('price_per_day') }}">
            </div>

            <div class="col-12">
                <label for="vclass" class="form-label">Classe do carro</label>
                <select name="vclass" id="vclass" class="form-select">
                    @foreach ($vclasses as $vclass)
                        <option value="{{ $vclass->id }}"
                            @if (isset($car) && old('vclass') == null && $car->vclass_id == $vclass->id
                                || old('vclass') == $vclass->id)
                                selected
                            @endif
                        >{{ $vclass->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label for="uploadWidgetBtn" class="form-label d-block">Imagem</label>
                <div class="image-upload-box">
                    <button type="button" class="btn btn-rac-outline-primary" id="uploadWidgetBtn">
                        Escolher Imagem
                    </button>
                </div>
                <input type="hidden" id="image" name="image" value="{{ old('image') == null && isset($car) ? $car->image : old('image') }}" required>
                <div id="editCarImage" class="image-preview-wrap">
                    <img class="car-preview-img" src="{{ old('image') == null && isset($car) ? $car->image : old('image') }}" alt="Imagem do carro">
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
            <a href="{{ route('cars.index') }}" class="btn btn-rac-secondary">
                Voltar
            </a>
            <button type="submit" class="btn btn-rac-primary">
                Gravar
            </button>
        </div>
    </form>

    @if(count($errors) > 0)
        <div class="alert alert-danger rac-errors" role="alert">
            @foreach ($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // O Laravel injeta o valor do .env diretamente aqui
    const cloudName = "{{ env('CLOUDINARY_CLOUD_NAME') }}";
    const uploadPreset = 'lojainfo_preset';

    // Verificação de segurança
    if (!cloudName || cloudName === '') {
        console.error("ERRO CRÍTICO: O CLOUDINARY_CLOUD_NAME está vazio no .env!");
        alert("Erro de configuração: Verifica se CLOUDINARY_CLOUD_NAME está definido no ficheiro .env");
        return;
    }

    console.log("Widget a inicializar com Cloud Name:", cloudName);

    const myWidget = cloudinary.createUploadWidget({
        cloudName: cloudName,
        uploadPreset: uploadPreset,
        sources: ['local', 'url'],
        clientAllowedFormats: ['jpg', 'jpeg', 'png', 'webp'],
        maxFileSize: 5000000,
        multiple: false,
        maxFiles: 1,
        cropping: false,
        showAdvancedOptions: false
    }, function (error, result) {
        if (!error && result && result.event === "success") {
            console.log("Upload bem-sucedido! URL:", result.info.secure_url);

            document.getElementById('image').value = result.info.secure_url;
            let divPreview = document.getElementById('editCarImage');
            divPreview.querySelector('img').src = result.info.secure_url;
        }

        if (error) {
            console.error("Erro no upload:", error);
            alert("Erro ao fazer upload: " + error.message);
        }
    });

    const btn = document.getElementById('uploadWidgetBtn');
    if (btn) {
        btn.addEventListener('click', function() {
            console.log("Botão clicado. A abrir widget...");
            myWidget.open();
        });
    }
});
</script>
@endpush
