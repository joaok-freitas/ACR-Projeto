@extends('layouts.rentacar')

@section('title', 'Rent a Car - Criar Carro')

@section('content')
@isset($car)
    <h1>Editar Carro {{ $car->license_plate }}</h1>
@else
    <h1>Criar Carro</h1>
@endisset
    <div id="createProductBox">
        <form id="createProductForm" method="POST"
            @isset($car)
                action={{ route('cars.update', $car->id) }}
            @else
                action={{ route('cars.store') }}
            @endisset
            >
            @csrf
            @isset($car)
                @method('PUT')
            @endisset
            <h1>Marca do carro</h1>
            <input id="make" name="make" type="text" placeholder="Marca do carro"
            value="{{  old('make')==null && isset($car)?$car->make:old('make') }}">
            <h1>Modelo do carro</h1>
            <input id="model" name="model" type="text" placeholder="Modelo do carro"
            value="{{ old('model')==null && isset($car)?$car->model:old('model') }}">
            <h1>Ano do carro</h1>
            <input id="year" name="year" type="text" placeholder="Ano do carro"
            value="{{ old('year')==null && isset($car)?$car->year:old('year') }}">
            <h1>Cor do carro</h1>
            <input id="color" name="color" type="text" placeholder="Cor do carro"
            value="{{ old('color')==null && isset($car)?$car->color:old('color') }}">
            <h1>Matricula do carro</h1>
            <input id="license_plate" name="license_plate" type="text" placeholder="Matricula do carro"
            value="{{ old('license_plate')==null && isset($car)?$car->license_plate:old('license_plate') }}">
            <h1>Preço por dia do carro</h1>
            <input id="price_per_day" name="price_per_day" type="text" placeholder="Preço por dia do carro"
            value="{{ old('price_per_day')==null && isset($car)?$car->price_per_day:old('price_per_day') }}">
            <h1>Classe do carro</h1>
                <select name="vclass" id="vclass" value="{{ old('vclass') }}">
                    @foreach ($vclasses as $vclass)
                        <option value="{{ $vclass->id }}"
                            @if (isset($car) &&old('vclass') == null && $car->vclass_id == $vclass->id
                                || old('vclass') == $vclass->id)
                                selected
                            @endif
                            >{{ $vclass->name }}</option>
                    @endforeach
                </select>
            <h1>Imagem</h1>
            <div class="image-upload-box">
                <div class="button" id="uploadWidgetBtn">
                    Escolher Imagem
                </div>
            </div>
            <input type="hidden" id="image" name="image" value="{{ old('image')==null && isset($car)?$car->image:old('image') }}" required>
        </form>
            <div id="editProductImage"><img src="" alt="Imagem do carro">
                <img src="{{ old('image')==null && isset($car)?$car->image:old('image') }}" alt="Imagem do carro">
            </div>
        <div class="createProductButtons">
            <a href="{{ route('cars.index') }}">
                <div class="button">
                    Voltar
                </div>
            </a>
        </div>
        <div class="button" onclick="submitForm('createProductForm')">
            Gravar
        </div>
        @if(count($errors) > 0)
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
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
        multiple: false,
        maxFiles: 1,
        cropping: false,
        showAdvancedOptions: false
    }, function (error, result) {
        if (!error && result && result.event === "success") {
            console.log("Upload bem-sucedido! URL:", result.info.secure_url);

            document.getElementById('image').value = result.info.secure_url;
            let divPreview =  document.getElementById('editProductImage');
            divPreview.querySelector('img').src = result.info.secure_url;
            // document.getElementById('imagePreview').style.display = 'block';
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
